<?php
require_once 'includes/db.php';

// 1. This page only accepts a form that was sent (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// 2. Small helper: remove spaces and HTML tags from a text
function clean($value)
{
    if (!is_string($value)) {
        return '';
    }
    return trim(strip_tags($value));
}

$errors = [];

// 3. Read the data sent by the form
$lastName    = clean($_POST['last_name'] ?? '');
$firstName   = clean($_POST['first_name'] ?? '');
$email       = clean($_POST['email'] ?? '');
$phone       = clean($_POST['phone'] ?? '');
$institution = clean($_POST['institution'] ?? '');
$category    = $_POST['category'] ?? '';
$termsOk     = isset($_POST['terms']);

$sessionIds = $_POST['sessions'] ?? [];
if (!is_array($sessionIds)) {
    $sessionIds = [];
}
$sessionIds = array_unique(array_map('intval', $sessionIds));

// 4. Check every field
if (mb_strlen($lastName) < 2 || mb_strlen($lastName) > 100) {
    $errors[] = 'Last name must have 2 to 100 characters.';
}

if (mb_strlen($firstName) < 2 || mb_strlen($firstName) > 100) {
    $errors[] = 'First name must have 2 to 100 characters.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    $errors[] = 'Enter a valid email address.';
}

if (!preg_match('/^[0-9+ ]{8,15}$/', $phone)) {
    $errors[] = 'Phone must have 8 to 15 characters: digits, spaces or +.';
}

if (mb_strlen($institution) < 2 || mb_strlen($institution) > 150) {
    $errors[] = 'Organization must have 2 to 150 characters.';
}

if (!in_array($category, ['Student', 'Professional', 'Academic'], true)) {
    $errors[] = 'Choose a valid category.';
}

if (!$termsOk) {
    $errors[] = 'You must accept the terms and conditions.';
}

// 5. Check the chosen sessions really exist
if (count($sessionIds) === 0) {
    $errors[] = 'Choose at least one session.';
} else {
    $validIds = array_map('intval', $pdo->query('SELECT id FROM talks')->fetchAll(PDO::FETCH_COLUMN));
    foreach ($sessionIds as $id) {
        if (!in_array($id, $validIds, true)) {
            $errors[] = 'One of the chosen sessions does not exist.';
            break;
        }
    }
}

// 6. Check the certificate (only students need one)
// 6. Check the certificate (optional, only for students)
$certificateTmp = null;
$certificateExt = null;

if ($category === 'Student') {
    $file = $_FILES['certificate'] ?? null;

    // Only check it if the student really sent a file
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The certificate could not be uploaded. Try again.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'The certificate is too big (maximum 2 MB).';
        } else {
            // Look INSIDE the file to find its real type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);

            $allowed = [
                'application/pdf' => 'pdf',
                'image/jpeg'      => 'jpg',
                'image/png'       => 'png',
            ];

            if (!isset($allowed[$mime])) {
                $errors[] = 'The certificate must be a real PDF, JPG or PNG file.';
            } else {
                $certificateTmp = $file['tmp_name'];
                $certificateExt = $allowed[$mime];
            }
        }
    }
}

// 7. If everything is valid, save
$destination = null;

if (empty($errors)) {
    try {
        $pdo->beginTransaction();

        // Lock the conference row, so two visitors cannot take the last place together
        $capacity = (int) $pdo->query('SELECT capacity FROM conference_info LIMIT 1 FOR UPDATE')->fetchColumn();
        $taken    = (int) $pdo->query(
            "SELECT COUNT(*) FROM participants WHERE status IN ('pending', 'confirmed')"
        )->fetchColumn();

        if ($taken >= $capacity) {
            $pdo->rollBack();
            $errors[] = 'Sorry, the conference is now full.';
        } else {
            $certificatePath = null;

            if ($certificateTmp !== null) {
                $newName     = bin2hex(random_bytes(16)) . '.' . $certificateExt;
                $destination = __DIR__ . '/uploads/certificates/' . $newName;

                if (!move_uploaded_file($certificateTmp, $destination)) {
                    throw new Exception('Could not store the file.');
                }
                $certificatePath = 'uploads/certificates/' . $newName;
            }

            $stmt = $pdo->prepare(
                'INSERT INTO participants
                 (last_name, first_name, email, phone, institution, category, status, certificate_path)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $lastName, $firstName, $email, $phone,
                $institution, $category, 'pending', $certificatePath
            ]);

            $participantId = $pdo->lastInsertId();

            $link = $pdo->prepare(
                'INSERT INTO registration_sessions (participant_id, talk_id) VALUES (?, ?)'
            );
            foreach ($sessionIds as $talkId) {
                $link->execute([$participantId, $talkId]);
            }

            $pdo->commit();
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($destination !== null && file_exists($destination)) {
            unlink($destination);
        }

        if ($e instanceof PDOException && isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
            $errors[] = 'This email is already registered.';
        } else {
            $errors[] = 'Something went wrong. Please try again later.';
        }
    }
}

// 8. Success: go back to the form page with a confirmation
if (empty($errors)) {
    header('Location: register.php?success=1');
    exit;
}

// 9. Problems: show them
$pageTitle = 'Registration problem';
require 'includes/header.php';
?>

<h1>Your registration was not saved</h1>

<div class="error-box">
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<p>Use the <strong>Back</strong> button of your browser to return to the form with your data still filled in, or <a href="register.php">start again</a>.</p>

<?php require 'includes/footer.php'; ?>
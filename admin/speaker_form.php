<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

$id           = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$currentPhoto = null;
$form         = ['full_name' => '', 'institution' => '', 'bio' => ''];
$errors       = [];

// Editing: load the existing speaker
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM speakers WHERE id = ?');
    $stmt->execute([$id]);
    $speaker = $stmt->fetch();

    if (!$speaker) {
        header('Location: speakers.php');
        exit;
    }
    $form         = $speaker;
    $currentPhoto = $speaker['photo'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_check($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $form['full_name']   = clean($_POST['full_name'] ?? '');
    $form['institution'] = clean($_POST['institution'] ?? '');
    $form['bio']         = clean($_POST['bio'] ?? '');

    if (mb_strlen($form['full_name']) < 2 || mb_strlen($form['full_name']) > 100) {
        $errors[] = 'The name must have 2 to 100 characters.';
    }
    if (mb_strlen($form['institution']) > 150) {
        $errors[] = 'The institution is too long (maximum 150 characters).';
    }
    if (mb_strlen($form['bio']) > 2000) {
        $errors[] = 'The biography is too long (maximum 2000 characters).';
    }

    if (empty($errors)) {
        $newPhoto = store_photo($_FILES['photo'] ?? null, $photoError);

        if ($photoError !== '') {
            $errors[] = $photoError;
        } else {
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE speakers SET full_name = ?, institution = ?, bio = ?, photo = ? WHERE id = ?'
                );
                $stmt->execute([
                    $form['full_name'], $form['institution'], $form['bio'],
                    $newPhoto ?? $currentPhoto, $id
                ]);
                if ($newPhoto !== null) {
                    delete_photo($currentPhoto); // remove the old photo file
                }
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO speakers (full_name, institution, bio, photo) VALUES (?, ?, ?, ?)'
                );
                $stmt->execute([$form['full_name'], $form['institution'], $form['bio'], $newPhoto]);
            }

            header('Location: speakers.php?saved=1');
            exit;
        }
    }
}

$pageTitle = $id > 0 ? 'Edit speaker' : 'Add a speaker';
require '../includes/admin_header.php';
?>

<h1><?php echo $id > 0 ? 'Edit speaker' : 'Add a speaker'; ?></h1>

<?php if (!empty($errors)): ?>
    <div class="error-box">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="speaker_form.php" method="post" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="form-group">
        <label for="full_name">Full name</label>
        <input type="text" id="full_name" name="full_name" required maxlength="100"
               value="<?php echo htmlspecialchars($form['full_name']); ?>">
    </div>

    <div class="form-group">
        <label for="institution">Institution</label>
        <input type="text" id="institution" name="institution" maxlength="150"
               value="<?php echo htmlspecialchars((string) $form['institution']); ?>">
    </div>

    <div class="form-group">
        <label for="bio">Biography</label>
        <textarea id="bio" name="bio" rows="5" maxlength="2000"><?php echo htmlspecialchars((string) $form['bio']); ?></textarea>
    </div>

    <div class="form-group">
        <label for="photo">Photo (optional, JPG or PNG, max 2 MB)</label>
        <?php if (!empty($currentPhoto)): ?>
            <p><img src="../<?php echo htmlspecialchars($currentPhoto); ?>" class="thumb" alt="Current photo"><br>
               Current photo. Choose a file only to replace it.</p>
        <?php endif; ?>
        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png">
    </div>

    <button type="submit" class="btn-submit">Save</button>
    <a href="speakers.php">Cancel</a>
</form>

<?php require '../includes/admin_footer.php'; ?>
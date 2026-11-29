<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM participants WHERE id = ?');
$stmt->execute([$id]);
$person = $stmt->fetch();

if (!$person) {
    header('Location: registrations.php');
    exit;
}

$statuses   = ['pending', 'confirmed', 'rejected'];
$categories = ['Student', 'Professional', 'Academic'];

$form   = $person;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_check($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $form['last_name']   = clean($_POST['last_name'] ?? '');
    $form['first_name']  = clean($_POST['first_name'] ?? '');
    $form['phone']       = clean($_POST['phone'] ?? '');
    $form['institution'] = clean($_POST['institution'] ?? '');
    $form['category']    = $_POST['category'] ?? '';
    $form['status']      = $_POST['status'] ?? '';

    if (mb_strlen($form['last_name']) < 2 || mb_strlen($form['last_name']) > 100) {
        $errors[] = 'Last name must have 2 to 100 characters.';
    }
    if (mb_strlen($form['first_name']) < 2 || mb_strlen($form['first_name']) > 100) {
        $errors[] = 'First name must have 2 to 100 characters.';
    }
    if (!preg_match('/^[0-9+ ]{8,15}$/', $form['phone'])) {
        $errors[] = 'Phone must have 8 to 15 characters: digits, spaces or +.';
    }
    if (mb_strlen($form['institution']) < 2 || mb_strlen($form['institution']) > 150) {
        $errors[] = 'Institution must have 2 to 150 characters.';
    }
    if (!in_array($form['category'], $categories, true)) {
        $errors[] = 'Choose a valid category.';
    }
    if (!in_array($form['status'], $statuses, true)) {
        $errors[] = 'Choose a valid status.';
    }

    // Change the status first (it can be refused if the conference is full)
    if (empty($errors) && $form['status'] !== $person['status']) {
        if (!change_status($pdo, $id, $form['status'], $statusError)) {
            $errors[] = $statusError;
        }
    }

    if (empty($errors)) {
        $update = $pdo->prepare(
            'UPDATE participants SET last_name = ?, first_name = ?, phone = ?, institution = ?, category = ?
             WHERE id = ?'
        );
        $update->execute([
            $form['last_name'], $form['first_name'], $form['phone'],
            $form['institution'], $form['category'], $id
        ]);

        header('Location: registrations.php?saved=1');
        exit;
    }
}

// The sessions this person chose (shown only, not editable)
$sessionStmt = $pdo->prepare(
    'SELECT t.title, t.talk_date, t.start_time
     FROM registration_sessions rs
     JOIN talks t ON rs.talk_id = t.id
     WHERE rs.participant_id = ?
     ORDER BY t.talk_date, t.start_time'
);
$sessionStmt->execute([$id]);
$chosen = $sessionStmt->fetchAll();

$pageTitle = 'Edit registration';
require '../includes/admin_header.php';
?>

<h1>Edit registration</h1>

<?php if (!empty($errors)): ?>
    <div class="error-box">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="registration_edit.php" method="post" class="admin-form">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="form-group">
        <label>Email (cannot be changed)</label>
        <p><?php echo htmlspecialchars($person['email']); ?></p>
    </div>

    <div class="form-group">
        <label for="last_name">Last name</label>
        <input type="text" id="last_name" name="last_name" required maxlength="100"
               value="<?php echo htmlspecialchars($form['last_name']); ?>">
    </div>

    <div class="form-group">
        <label for="first_name">First name</label>
        <input type="text" id="first_name" name="first_name" required maxlength="100"
               value="<?php echo htmlspecialchars($form['first_name']); ?>">
    </div>

    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" required pattern="[0-9+ ]{8,15}"
               value="<?php echo htmlspecialchars((string) $form['phone']); ?>">
    </div>

    <div class="form-group">
        <label for="institution">Organization / institution</label>
        <input type="text" id="institution" name="institution" required maxlength="150"
               value="<?php echo htmlspecialchars((string) $form['institution']); ?>">
    </div>

    <div class="form-group">
        <label for="category">Category</label>
        <select id="category" name="category">
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c; ?>" <?php echo $form['category'] === $c ? 'selected' : ''; ?>>
                    <?php echo $c; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <?php foreach ($statuses as $s): ?>
                <option value="<?php echo $s; ?>" <?php echo $form['status'] === $s ? 'selected' : ''; ?>>
                    <?php echo ucfirst($s); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Chosen sessions (cannot be changed)</label>
        <?php if (empty($chosen)): ?>
            <p>None.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($chosen as $c): ?>
                    <li>
                        <?php echo htmlspecialchars($c['talk_date']); ?>
                        <?php echo substr($c['start_time'], 0, 5); ?>
                        - <?php echo htmlspecialchars($c['title']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <?php if (!empty($person['certificate_path'])): ?>
        <div class="form-group">
            <label>Certificate</label>
            <a href="certificate.php?id=<?php echo $id; ?>" target="_blank" rel="noopener">View the certificate</a>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn-submit">Save</button>
    <a href="registrations.php">Cancel</a>
</form>

<?php require '../includes/admin_footer.php'; ?>
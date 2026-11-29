<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

// Read the current information (the table has one single row)
$info = $pdo->query('SELECT * FROM conference_info LIMIT 1')->fetch();

if (!$info) {
    die('No conference information found in the database.');
}

$form   = $info;
$errors = [];

// Check that a text is a real date written like 2027-01-15
function valid_date($value)
{
    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_check($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please try again.';
    }

    // Read what the organizer typed
    $form['title']       = clean($_POST['title'] ?? '');
    $form['theme']       = clean($_POST['theme'] ?? '');
    $form['description'] = clean($_POST['description'] ?? '');
    $form['start_date']  = clean($_POST['start_date'] ?? '');
    $form['end_date']    = clean($_POST['end_date'] ?? '');
    $form['venue_name']  = clean($_POST['venue_name'] ?? '');
    $form['address']     = clean($_POST['address'] ?? '');
    $form['capacity']    = clean($_POST['capacity'] ?? '');
    $form['latitude']    = clean($_POST['latitude'] ?? '');
    $form['longitude']   = clean($_POST['longitude'] ?? '');
    $form['context']     = clean($_POST['context'] ?? '');
    $form['objectives']  = clean($_POST['objectives'] ?? '');
    $form['audience']    = clean($_POST['audience'] ?? '');
    $form['topics']      = clean($_POST['topics'] ?? '');

    // Check every field
    if (mb_strlen($form['title']) < 3 || mb_strlen($form['title']) > 200) {
        $errors[] = 'The title must have 3 to 200 characters.';
    }

    if (mb_strlen($form['theme']) > 200) {
        $errors[] = 'The theme is too long (maximum 200 characters).';
    }

    if (!valid_date($form['start_date']) || !valid_date($form['end_date'])) {
        $errors[] = 'Enter a valid start date and end date.';
    } elseif ($form['end_date'] < $form['start_date']) {
        $errors[] = 'The end date cannot be before the start date.';
    }

    if (mb_strlen($form['venue_name']) > 150) {
        $errors[] = 'The venue name is too long (maximum 150 characters).';
    }

    if (mb_strlen($form['address']) > 255) {
        $errors[] = 'The address is too long (maximum 255 characters).';
    }

    // Capacity must be a whole number, and not smaller than the places already taken
    $taken = (int) $pdo->query(
        "SELECT COUNT(*) FROM participants WHERE status IN ('pending', 'confirmed')"
    )->fetchColumn();

    if (!ctype_digit($form['capacity']) || (int) $form['capacity'] < 1 || (int) $form['capacity'] > 100000) {
        $errors[] = 'The capacity must be a whole number, at least 1.';
    } elseif ((int) $form['capacity'] < $taken) {
        $errors[] = 'The capacity cannot be lower than the ' . $taken . ' places already taken.';
    }

    // Map coordinates are optional
    if ($form['latitude'] !== '' &&
        (!is_numeric($form['latitude']) || $form['latitude'] < -90 || $form['latitude'] > 90)) {
        $errors[] = 'The latitude must be a number between -90 and 90.';
    }

    if ($form['longitude'] !== '' &&
        (!is_numeric($form['longitude']) || $form['longitude'] < -180 || $form['longitude'] > 180)) {
        $errors[] = 'The longitude must be a number between -180 and 180.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE conference_info SET
                title = ?, theme = ?, description = ?, start_date = ?, end_date = ?,
                venue_name = ?, address = ?, capacity = ?, latitude = ?, longitude = ?,
                context = ?, objectives = ?, audience = ?, topics = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $form['title'],
            $form['theme'],
            $form['description'],
            $form['start_date'],
            $form['end_date'],
            $form['venue_name'],
            $form['address'],
            (int) $form['capacity'],
            $form['latitude'] === '' ? null : $form['latitude'],
            $form['longitude'] === '' ? null : $form['longitude'],
            $form['context'],
            $form['objectives'],
            $form['audience'],
            $form['topics'],
            $info['id'],
        ]);

        header('Location: conference.php?saved=1');
        exit;
    }
}

// Small shortcut: prints a value safely
$v = function ($key) use ($form) {
    return htmlspecialchars((string) ($form[$key] ?? ''));
};

$pageTitle = 'Conference information';
require '../includes/admin_header.php';
?>

<h1>Conference information</h1>

<?php if (isset($_GET['saved'])): ?>
    <div class="success-box">The information was saved.</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="error-box">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="conference.php" method="post" class="admin-form">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" required maxlength="200" value="<?php echo $v('title'); ?>">
    </div>

    <div class="form-group">
        <label for="theme">Theme</label>
        <input type="text" id="theme" name="theme" maxlength="200" value="<?php echo $v('theme'); ?>">
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5"><?php echo $v('description'); ?></textarea>
    </div>

    <div class="form-group">
        <label for="start_date">Start date</label>
        <input type="date" id="start_date" name="start_date" required value="<?php echo $v('start_date'); ?>">
    </div>

    <div class="form-group">
        <label for="end_date">End date</label>
        <input type="date" id="end_date" name="end_date" required value="<?php echo $v('end_date'); ?>">
    </div>

    <div class="form-group">
        <label for="venue_name">Venue name</label>
        <input type="text" id="venue_name" name="venue_name" maxlength="150" value="<?php echo $v('venue_name'); ?>">
    </div>

    <div class="form-group">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" maxlength="255" value="<?php echo $v('address'); ?>">
    </div>

    <div class="form-group">
        <label for="capacity">Capacity (number of places)</label>
        <input type="number" id="capacity" name="capacity" required min="1" value="<?php echo $v('capacity'); ?>">
    </div>

    <div class="form-group">
        <label for="latitude">Map latitude (optional)</label>
        <input type="text" id="latitude" name="latitude" value="<?php echo $v('latitude'); ?>">
    </div>

    <div class="form-group">
        <label for="longitude">Map longitude (optional)</label>
        <input type="text" id="longitude" name="longitude" value="<?php echo $v('longitude'); ?>">
    </div>

    <div class="form-group">
        <label for="context">Context</label>
        <textarea id="context" name="context" rows="5"><?php echo $v('context'); ?></textarea>
    </div>

    <div class="form-group">
        <label for="objectives">Objectives</label>
        <textarea id="objectives" name="objectives" rows="5"><?php echo $v('objectives'); ?></textarea>
    </div>

    <div class="form-group">
        <label for="audience">Target audience</label>
        <textarea id="audience" name="audience" rows="4"><?php echo $v('audience'); ?></textarea>
    </div>

    <div class="form-group">
        <label for="topics">Topics</label>
        <textarea id="topics" name="topics" rows="4"><?php echo $v('topics'); ?></textarea>
    </div>

    <button type="submit" class="btn-submit">Save</button>
</form>

<?php require '../includes/admin_footer.php'; ?>
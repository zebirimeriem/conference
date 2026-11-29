<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

// Check that a text is a real date like 2027-01-15
function valid_date($value)
{
    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
}

$id   = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$form = [
    'title' => '', 'description' => '', 'speaker_id' => '',
    'talk_date' => '', 'start_time' => '', 'end_time' => '', 'room' => '',
];
$errors = [];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM talks WHERE id = ?');
    $stmt->execute([$id]);
    $talk = $stmt->fetch();

    if (!$talk) {
        header('Location: talks.php');
        exit;
    }
    $form               = $talk;
    $form['start_time'] = substr($talk['start_time'], 0, 5);
    $form['end_time']   = substr($talk['end_time'], 0, 5);
}

$speakerList = $pdo->query('SELECT id, full_name FROM speakers ORDER BY full_name')->fetchAll();
$conf        = $pdo->query('SELECT start_date, end_date FROM conference_info LIMIT 1')->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_check($_POST['csrf'] ?? '')) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $form['title']       = clean($_POST['title'] ?? '');
    $form['description'] = clean($_POST['description'] ?? '');
    $form['speaker_id']  = (int) ($_POST['speaker_id'] ?? 0);
    $form['talk_date']   = clean($_POST['talk_date'] ?? '');
    $form['start_time']  = clean($_POST['start_time'] ?? '');
    $form['end_time']    = clean($_POST['end_time'] ?? '');
    $form['room']        = clean($_POST['room'] ?? '');

    if (mb_strlen($form['title']) < 3 || mb_strlen($form['title']) > 200) {
        $errors[] = 'The title must have 3 to 200 characters.';
    }
    if (mb_strlen($form['description']) > 2000) {
        $errors[] = 'The description is too long (maximum 2000 characters).';
    }

    // The speaker must really exist
    $exists = $pdo->prepare('SELECT COUNT(*) FROM speakers WHERE id = ?');
    $exists->execute([$form['speaker_id']]);
    if ((int) $exists->fetchColumn() === 0) {
        $errors[] = 'Choose a speaker from the list.';
    }

    if (!valid_date($form['talk_date'])) {
        $errors[] = 'Enter a valid date.';
    } elseif ($conf && ($form['talk_date'] < $conf['start_date'] || $form['talk_date'] > $conf['end_date'])) {
        $errors[] = 'The date must be during the conference (' . $conf['start_date'] . ' to ' . $conf['end_date'] . ').';
    }

    $timePattern = '/^([01]\d|2[0-3]):[0-5]\d$/';
    if (!preg_match($timePattern, $form['start_time']) || !preg_match($timePattern, $form['end_time'])) {
        $errors[] = 'Enter a valid start time and end time.';
    } elseif ($form['end_time'] <= $form['start_time']) {
        $errors[] = 'The end time must be after the start time.';
    }

    if (mb_strlen($form['room']) > 50) {
        $errors[] = 'The room name is too long (maximum 50 characters).';
    }

    if (empty($errors)) {
        $values = [
            $form['title'], $form['description'], $form['speaker_id'], $form['talk_date'],
            $form['start_time'] . ':00', $form['end_time'] . ':00', $form['room'],
        ];

        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE talks SET title = ?, description = ?, speaker_id = ?, talk_date = ?,
                 start_time = ?, end_time = ?, room = ? WHERE id = ?'
            );
            $values[] = $id;
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO talks (title, description, speaker_id, talk_date, start_time, end_time, room)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
        }
        $stmt->execute($values);

        header('Location: talks.php?saved=1');
        exit;
    }
}

$pageTitle = $id > 0 ? 'Edit session' : 'Add a session';
require '../includes/admin_header.php';
?>

<h1><?php echo $id > 0 ? 'Edit session' : 'Add a session'; ?></h1>

<?php if (!empty($errors)): ?>
    <div class="error-box">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="talk_form.php" method="post" class="admin-form">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" required maxlength="200"
               value="<?php echo htmlspecialchars($form['title']); ?>">
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" maxlength="2000"><?php echo htmlspecialchars((string) $form['description']); ?></textarea>
    </div>

    <div class="form-group">
        <label for="speaker_id">Speaker</label>
        <select id="speaker_id" name="speaker_id" required>
            <option value="">-- Choose a speaker --</option>
            <?php foreach ($speakerList as $sp): ?>
                <option value="<?php echo (int) $sp['id']; ?>"
                    <?php echo ((int) $form['speaker_id'] === (int) $sp['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($sp['full_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="talk_date">Date</label>
        <input type="date" id="talk_date" name="talk_date" required
               value="<?php echo htmlspecialchars($form['talk_date']); ?>">
    </div>

    <div class="form-group">
        <label for="start_time">Start time</label>
        <input type="time" id="start_time" name="start_time" required
               value="<?php echo htmlspecialchars($form['start_time']); ?>">
    </div>

    <div class="form-group">
        <label for="end_time">End time</label>
        <input type="time" id="end_time" name="end_time" required
               value="<?php echo htmlspecialchars($form['end_time']); ?>">
    </div>

    <div class="form-group">
        <label for="room">Room</label>
        <input type="text" id="room" name="room" maxlength="50"
               value="<?php echo htmlspecialchars((string) $form['room']); ?>">
    </div>

    <button type="submit" class="btn-submit">Save</button>
    <a href="talks.php">Cancel</a>
</form>

<?php require '../includes/admin_footer.php'; ?>
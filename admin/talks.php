<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Your session expired. Please try again.';
    } else {
        $del = $pdo->prepare('DELETE FROM talks WHERE id = ?');
        $del->execute([(int) ($_POST['id'] ?? 0)]);
        header('Location: talks.php?deleted=1');
        exit;
    }
}

$talks = $pdo->query(
    'SELECT t.*, s.full_name AS speaker_name
     FROM talks t JOIN speakers s ON t.speaker_id = s.id
     ORDER BY t.talk_date, t.start_time'
)->fetchAll();

$pageTitle = 'Sessions';
require '../includes/admin_header.php';
?>

<h1>Sessions</h1>

<?php if (isset($_GET['saved'])): ?><div class="success-box">The session was saved.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="success-box">The session was deleted.</div><?php endif; ?>
<?php if ($error !== ''): ?><div class="error-box"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<p><a href="talk_form.php" class="btn-submit">+ Add a session</a></p>

<table class="admin-table">
    <tr>
        <th>Date</th><th>Time</th><th>Title</th><th>Speaker</th><th>Room</th><th>Actions</th>
    </tr>
    <?php foreach ($talks as $t): ?>
        <tr>
            <td><?php echo htmlspecialchars($t['talk_date']); ?></td>
            <td><?php echo substr($t['start_time'], 0, 5) . ' - ' . substr($t['end_time'], 0, 5); ?></td>
            <td><?php echo htmlspecialchars($t['title']); ?></td>
            <td><?php echo htmlspecialchars($t['speaker_name']); ?></td>
            <td><?php echo htmlspecialchars((string) $t['room']); ?></td>
            <td>
                <a href="talk_form.php?id=<?php echo (int) $t['id']; ?>">Edit</a>
                <form action="talks.php" method="post" class="inline-form"
                      onsubmit="return confirm('Delete this session? Registrations that chose it will lose it.');">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int) $t['id']; ?>">
                    <button type="submit" class="link-button">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require '../includes/admin_footer.php'; ?>
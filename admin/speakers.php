<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

$error = '';

// Delete (sent by a button, with the secret CSRF code)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Your session expired. Please try again.';
    } else {
        $id   = (int) ($_POST['id'] ?? 0);
        $find = $pdo->prepare('SELECT photo FROM speakers WHERE id = ?');
        $find->execute([$id]);
        $row = $find->fetch();

        if ($row) {
            try {
                $del = $pdo->prepare('DELETE FROM speakers WHERE id = ?');
                $del->execute([$id]);
                delete_photo($row['photo']);
                header('Location: speakers.php?deleted=1');
                exit;
            } catch (PDOException $e) {
                $error = 'This speaker still has sessions. Delete those sessions first.';
            }
        }
    }
}

$speakers = $pdo->query(
    'SELECT s.*, (SELECT COUNT(*) FROM talks WHERE speaker_id = s.id) AS talk_count
     FROM speakers s ORDER BY s.full_name'
)->fetchAll();

$pageTitle = 'Speakers';
require '../includes/admin_header.php';
?>

<h1>Speakers</h1>

<?php if (isset($_GET['saved'])): ?><div class="success-box">The speaker was saved.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="success-box">The speaker was deleted.</div><?php endif; ?>
<?php if ($error !== ''): ?><div class="error-box"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<p><a href="speaker_form.php" class="btn-submit">+ Add a speaker</a></p>

<table class="admin-table">
    <tr>
        <th>Photo</th><th>Name</th><th>Institution</th><th>Sessions</th><th>Actions</th>
    </tr>
    <?php foreach ($speakers as $s): ?>
        <tr>
            <td>
                <?php if (!empty($s['photo'])): ?>
                    <img src="../<?php echo htmlspecialchars($s['photo']); ?>" class="thumb" alt="">
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($s['full_name']); ?></td>
            <td><?php echo htmlspecialchars((string) $s['institution']); ?></td>
            <td><?php echo (int) $s['talk_count']; ?></td>
            <td>
                <a href="speaker_form.php?id=<?php echo (int) $s['id']; ?>">Edit</a>
                <form action="speakers.php" method="post" class="inline-form"
                      onsubmit="return confirm('Delete this speaker?');">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int) $s['id']; ?>">
                    <button type="submit" class="link-button">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require '../includes/admin_footer.php'; ?>
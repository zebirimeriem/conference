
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
        $id   = (int) ($_POST['id'] ?? 0);
        $find = $pdo->prepare('SELECT photo FROM team_members WHERE id = ?');
        $find->execute([$id]);
        $row = $find->fetch();

        if ($row) {
            $del = $pdo->prepare('DELETE FROM team_members WHERE id = ?');
            $del->execute([$id]);
            delete_photo($row['photo']);
            header('Location: team.php?deleted=1');
            exit;
        }
    }
}

$members = $pdo->query('SELECT * FROM team_members ORDER BY id')->fetchAll();

$pageTitle = 'Team';
require '../includes/admin_header.php';
?>

<h1>Organizing team</h1>

<?php if (isset($_GET['saved'])): ?><div class="success-box">The team member was saved.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="success-box">The team member was deleted.</div><?php endif; ?>
<?php if ($error !== ''): ?><div class="error-box"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<p><a href="team_form.php" class="btn-submit">+ Add a team member</a></p>

<table class="admin-table">
    <tr>
        <th>Photo</th><th>Name</th><th>Role</th><th>Institution</th><th>Actions</th>
    </tr>
    <?php foreach ($members as $m): ?>
        <tr>
            <td>
                <?php if (!empty($m['photo'])): ?>
                    <img src="../<?php echo htmlspecialchars($m['photo']); ?>" class="thumb" alt="">
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($m['full_name']); ?></td>
            <td><?php echo htmlspecialchars((string) $m['role']); ?></td>
            <td><?php echo htmlspecialchars((string) $m['institution']); ?></td>
            <td>
                <a href="team_form.php?id=<?php echo (int) $m['id']; ?>">Edit</a>
                <form action="team.php" method="post" class="inline-form"
                      onsubmit="return confirm('Delete this team member?');">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int) $m['id']; ?>">
                    <button type="submit" class="link-button">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require '../includes/admin_footer.php'; ?>
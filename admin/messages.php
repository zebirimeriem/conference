<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

// Get all messages, newest first
$messages = $pdo->query(
    'SELECT id, name, email, subject, message, created_at, is_read
     FROM messages_contact ORDER BY created_at DESC, id DESC'
)->fetchAll();

$pageTitle = 'Messages';
require '../includes/admin_header.php';
?>

<h1>Contact messages</h1>

<?php if (empty($messages)): ?>
    <p>No message yet.</p>
<?php else: ?>
    <table class="admin-table">
        <tr><th>From</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th></tr>
        <?php foreach ($messages as $m): ?>
            <tr>
                <td>
                    <?php echo htmlspecialchars($m['name']); ?><br>
                    <?php echo htmlspecialchars($m['email']); ?>
                </td>
                <td><?php echo htmlspecialchars($m['subject']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($m['message'])); ?></td>
                <td><?php echo htmlspecialchars(substr($m['created_at'], 0, 16)); ?></td>
                <td><?php echo $m['is_read'] ? 'read' : 'new'; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require '../includes/admin_footer.php'; ?>
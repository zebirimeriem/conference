<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

$capacity = (int) $pdo->query('SELECT capacity FROM conference_info LIMIT 1')->fetchColumn();

// One query gives the count for each status, like ['pending' => 3, 'confirmed' => 2]
$counts = $pdo->query('SELECT status, COUNT(*) FROM participants GROUP BY status')
              ->fetchAll(PDO::FETCH_KEY_PAIR);

$confirmed = (int) ($counts['confirmed'] ?? 0);
$pending   = (int) ($counts['pending'] ?? 0);
$rejected  = (int) ($counts['rejected'] ?? 0);
$total     = $confirmed + $pending + $rejected;
$remaining = max(0, $capacity - ($confirmed + $pending));
// How many contact messages are not read yet
$newMessages = (int) $pdo->query('SELECT COUNT(*) FROM messages_contact WHERE is_read = 0')->fetchColumn();

$latest = $pdo->query(
    'SELECT id, last_name, first_name, category, status, registered_at
     FROM participants ORDER BY registered_at DESC, id DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Dashboard';
require '../includes/admin_header.php';
?>

<h1>Organizer dashboard</h1>

<p>You are logged in as <strong><?php echo htmlspecialchars($_SESSION['admin_email']); ?></strong>.</p>

<div class="stats">
    <div class="stat"><span class="stat-number"><?php echo $total; ?></span>Total registrations</div>
    <div class="stat"><span class="stat-number"><?php echo $confirmed; ?></span>Confirmed</div>
    <div class="stat"><span class="stat-number"><?php echo $pending; ?></span>Pending</div>
    <div class="stat"><span class="stat-number"><?php echo $rejected; ?></span>Rejected</div>
    <div class="stat"><span class="stat-number"><?php echo $remaining; ?> / <?php echo $capacity; ?></span>Places remaining</div>
    <a class="stat" href="messages.php" style="text-decoration:none; color:inherit;"><span class="stat-number"><?php echo $newMessages; ?></span>New messages</a>
</div>

<h2>Latest registrations</h2>

<?php if (empty($latest)): ?>
    <p>No registration yet.</p>
<?php else: ?>
    <table class="admin-table">
        <tr><th>Name</th><th>Category</th><th>Status</th><th>Date</th><th></th></tr>
        <?php foreach ($latest as $p): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['last_name'] . ' ' . $p['first_name']); ?></td>
                <td><?php echo htmlspecialchars($p['category']); ?></td>
                <td>
                    <span class="badge badge-<?php echo htmlspecialchars($p['status']); ?>">
                        <?php echo htmlspecialchars($p['status']); ?>
                    </span>
                </td>
                <td><?php echo htmlspecialchars(substr($p['registered_at'], 0, 16)); ?></td>
                <td><a href="registration_edit.php?id=<?php echo (int) $p['id']; ?>">Edit</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<p><a href="registrations.php">See all registrations</a></p>

<?php require '../includes/admin_footer.php'; ?>
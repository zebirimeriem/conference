<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_admin();

$pageTitle = 'Dashboard';
require '../includes/admin_header.php';
?>

<h1>Organizer dashboard</h1>

<p>You are logged in as <strong><?php echo htmlspecialchars($_SESSION['admin_email']); ?></strong>.</p>

<p>The management tools arrive on Days 10 and 11.</p>

<?php require '../includes/admin_footer.php'; ?>
<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Organizer area'); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin">

<header class="site-header">
    <nav>
        <?php if (is_admin_logged_in()): ?>
            <a href="index.php">Dashboard</a>
            <a href="registrations.php">Registrations</a>
            <a href="conference.php">Conference</a>
            <a href="speakers.php">Speakers</a>
            <a href="talks.php">Sessions</a>
            <a href="team.php">Team</a>
            <a href="../index.php" target="_blank" rel="noopener">View site</a>
            <form action="logout.php" method="post" class="logout-form">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
                <button type="submit" class="link-button">
                    Log out (<?php echo htmlspecialchars($_SESSION['admin_email'] ?? ''); ?>)
                </button>
            </form>
        <?php else: ?>
            <a href="../index.php">Back to the public site</a>
        <?php endif; ?>
    </nav>
</header>

<main>
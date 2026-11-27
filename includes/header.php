
<?php require_once __DIR__ . '/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Conference'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <nav>
        <a href="index.php">Home</a>
        <a href="program.php">Program</a>
        <a href="speakers.php">Speakers</a>
        <a href="venue.php">Venue</a>
        <a href="faq.php">FAQ</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php">Contact</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<main>
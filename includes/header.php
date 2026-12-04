
<?php require_once __DIR__ . '/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Conference'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bungee&family=DM+Sans:wght@400;500;700&family=Fraunces:ital,wght@1,400&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/design.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a class="logo" href="index.php">TechSec<span>27</span></a>

        <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false">&#9776;</button>

        <nav class="site-nav">
            <a href="index.php">Home</a>
            <a href="program.php">Program</a>
            <a href="speakers.php">Speakers</a>
            <a href="venue.php">Venue</a>
            <a href="faq.php">FAQ</a>
            <a href="contact.php">Contact</a>
            <a class="btn btn-sm nav-cta" href="register.php"><span class="btn-edge"><span class="btn-face">Register <span>&rarr;</span></span></span></a>
        </nav>
    </div>
</header>

<main class="<?php echo htmlspecialchars($mainClass ?? 'page'); ?>">
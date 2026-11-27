<?php
$pageTitle = 'Home';
require 'includes/header.php';

$stmt = $pdo->query('SELECT * FROM conference_info LIMIT 1');
$conf = $stmt->fetch();
?>

<h1><?php echo htmlspecialchars($conf['title']); ?></h1>
<h2><?php echo htmlspecialchars($conf['theme']); ?></h2>

<p>
    <strong>Dates:</strong>
    <?php echo date('d F Y', strtotime($conf['start_date'])); ?>
    to
    <?php echo date('d F Y', strtotime($conf['end_date'])); ?>
</p>

<p>
    <strong>Venue:</strong>
    <?php echo htmlspecialchars($conf['venue_name']); ?>,
    <?php echo htmlspecialchars($conf['address']); ?>
</p>

<p><?php echo nl2br(htmlspecialchars($conf['description'])); ?></p>

<?php require 'includes/footer.php'; ?>
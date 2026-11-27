<?php
$pageTitle = 'Speakers';
require 'includes/header.php';

$speakers = $pdo->query('SELECT * FROM speakers ORDER BY full_name')->fetchAll();

$talkStmt = $pdo->prepare(
    'SELECT title FROM talks WHERE speaker_id = ? ORDER BY talk_date, start_time'
);
?>

<h1>Speakers</h1>

<div class="speaker-grid">

<?php foreach ($speakers as $speaker): ?>
    <?php
    $talkStmt->execute([$speaker['id']]);
    $topics = $talkStmt->fetchAll();
    ?>

    <article class="speaker-card">

        <?php if (!empty($speaker['photo'])): ?>
            <img src="<?php echo htmlspecialchars($speaker['photo']); ?>"
                 alt="Photo of <?php echo htmlspecialchars($speaker['full_name']); ?>">
        <?php else: ?>
            <div class="speaker-placeholder">&#128100;</div>
        <?php endif; ?>

        <h2><?php echo htmlspecialchars($speaker['full_name']); ?></h2>
        <p class="speaker-institution">
            <?php echo htmlspecialchars($speaker['institution']); ?>
        </p>
        <p><?php echo htmlspecialchars($speaker['bio']); ?></p>

        <?php if (count($topics) > 0): ?>
            <p><strong>Talk topic:</strong></p>
            <ul>
                <?php foreach ($topics as $topic): ?>
                    <li><?php echo htmlspecialchars($topic['title']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

    </article>
<?php endforeach; ?>

</div>

<?php require 'includes/footer.php'; ?>
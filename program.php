<?php
$pageTitle = 'Program';
require 'includes/header.php';

$stmt = $pdo->query('
    SELECT talks.title, talks.description, talks.talk_date,
           talks.start_time, talks.end_time, talks.room,
           speakers.full_name
    FROM talks
    JOIN speakers ON talks.speaker_id = speakers.id
    ORDER BY talks.talk_date, talks.start_time
');
$talks = $stmt->fetchAll();
$currentDay = '';
?>

<h1>Program</h1>

<?php if (count($talks) === 0): ?>
    <p>The program will be announced soon.</p>
<?php endif; ?>

<?php foreach ($talks as $talk): ?>

    <?php if ($talk['talk_date'] !== $currentDay): ?>
        <?php $currentDay = $talk['talk_date']; ?>
        <h2 class="day-title">
            <?php echo date('l, d F Y', strtotime($currentDay)); ?>
        </h2>
    <?php endif; ?>

    <article class="talk">
        <p class="talk-time">
            <?php echo substr($talk['start_time'], 0, 5); ?>
            -
            <?php echo substr($talk['end_time'], 0, 5); ?>
        </p>
        <div>
            <h3><?php echo htmlspecialchars($talk['title']); ?></h3>
            <p>
                <strong>Speaker:</strong>
                <?php echo htmlspecialchars($talk['full_name']); ?>
                |
                <strong>Room:</strong>
                <?php echo htmlspecialchars($talk['room']); ?>
            </p>
            <p><?php echo htmlspecialchars($talk['description']); ?></p>
        </div>
    </article>

<?php endforeach; ?>

<?php require 'includes/footer.php'; ?>
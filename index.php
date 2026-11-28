<?php
$pageTitle = 'Home';
require 'includes/header.php';

$conf = $pdo->query('SELECT * FROM conference_info LIMIT 1')->fetch();
$team = $pdo->query('SELECT * FROM team_members ORDER BY id')->fetchAll();

$startMoment = $conf['start_date'] . 'T09:00:00';

function textToList($text)
{
    $lines = preg_split('/\r\n|\r|\n/', trim((string) $text));
    return array_filter(array_map('trim', $lines));
}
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

<section class="countdown-section">
    <h2>Time left before the conference</h2>
    <div id="countdown" data-start="<?php echo htmlspecialchars($startMoment); ?>">
        <div class="cd-box"><span id="cd-days">0</span><small>days</small></div>
        <div class="cd-box"><span id="cd-hours">0</span><small>hours</small></div>
        <div class="cd-box"><span id="cd-minutes">0</span><small>minutes</small></div>
        <div class="cd-box"><span id="cd-seconds">0</span><small>seconds</small></div>
    </div>
</section>

<section>
    <h2>About the conference</h2>
    <p><?php echo nl2br(htmlspecialchars($conf['description'])); ?></p>
</section>

<section>
    <h2>Context</h2>
    <p><?php echo nl2br(htmlspecialchars($conf['context'])); ?></p>
</section>

<section>
    <h2>Objectives</h2>
    <ul>
        <?php foreach (textToList($conf['objectives']) as $item): ?>
            <li><?php echo htmlspecialchars($item); ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<section>
    <h2>Target audience</h2>
    <p><?php echo nl2br(htmlspecialchars($conf['audience'])); ?></p>
</section>

<section>
    <h2>Topics</h2>
    <ul>
        <?php foreach (textToList($conf['topics']) as $item): ?>
            <li><?php echo htmlspecialchars($item); ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<section>
    <h2>Organizing team</h2>
    <div class="team-grid">
        <?php foreach ($team as $member): ?>
            <article class="team-card">
                <?php if (!empty($member['photo'])): ?>
                    <img src="<?php echo htmlspecialchars($member['photo']); ?>"
                         alt="Photo of <?php echo htmlspecialchars($member['full_name']); ?>">
                <?php else: ?>
                    <div class="team-placeholder">&#128100;</div>
                <?php endif; ?>
                <h3><?php echo htmlspecialchars($member['full_name']); ?></h3>
                <p class="team-role"><?php echo htmlspecialchars($member['role']); ?></p>
                <p><?php echo htmlspecialchars($member['institution']); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
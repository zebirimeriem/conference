<?php
$pageTitle = 'Home';
$mainClass = 'home';
require 'includes/header.php';

$conf = $pdo->query('SELECT * FROM conference_info LIMIT 1')->fetch();
$team = $pdo->query('SELECT * FROM team_members ORDER BY id')->fetchAll();

$startMoment = $conf['start_date'] . 'T09:00:00';

function textToList($text)
{
    $lines = preg_split('/\r\n|\r|\n/', trim((string) $text));
    return array_filter(array_map('trim', $lines));
}

// One card per conference day (maximum 7), with the number of talks
$days    = [];
$cursor  = new DateTime($conf['start_date']);
$last    = new DateTime($conf['end_date']);
$counter = $pdo->prepare('SELECT COUNT(*) FROM talks WHERE talk_date = ?');

while ($cursor <= $last && count($days) < 7) {
    $counter->execute([$cursor->format('Y-m-d')]);
    $days[] = [
        'weekday' => $cursor->format('l'),
        'num'     => $cursor->format('j'),
        'month'   => $cursor->format('F'),
        'talks'   => (int) $counter->fetchColumn(),
    ];
    $cursor->modify('+1 day');
}

$cardColors = ['c-orange', 'c-lime', 'c-pink', 'c-sky'];
?>

<section class="hero">

    <svg class="deco deco-1" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 1C12.8 8 16 11.2 23 12C16 12.8 12.8 16 12 23C11.2 16 8 12.8 1 12C8 11.2 11.2 8 12 1Z"/></svg>
    <svg class="deco deco-2" viewBox="0 0 100 100" aria-hidden="true"><polygon fill="currentColor" stroke="#2A1B1B" stroke-width="4" stroke-linejoin="round" points="50,2 59,28 84,12 74,38 98,46 74,56 88,82 62,72 56,98 44,74 20,92 28,64 2,54 26,44 12,18 38,30"/></svg>
    <svg class="deco deco-3" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 1C12.8 8 16 11.2 23 12C16 12.8 12.8 16 12 23C11.2 16 8 12.8 1 12C8 11.2 11.2 8 12 1Z"/></svg>

    <div class="hero-inner">

        <span class="hero-tag">&#128205; Constantine</span>

        <h1 class="hero-title"><?php echo htmlspecialchars($conf['title']); ?></h1>
        <p class="hero-theme"><?php echo htmlspecialchars($conf['theme']); ?></p>

        <p class="hero-meta">
            <?php echo date('j M', strtotime($conf['start_date'])); ?>
            &ndash;
            <?php echo date('j M Y', strtotime($conf['end_date'])); ?>
            &middot; <?php echo htmlspecialchars($conf['venue_name']); ?>
        </p>

        <a class="btn" href="register.php">
            Book your seat <span class="btn-arrow">&rarr;</span>
        </a>

        <div id="countdown" class="countdown" data-start="<?php echo htmlspecialchars($startMoment); ?>">
            <div class="cd-big">
                <span id="cd-days" class="cd-days">0</span>

                <svg class="hourglass" viewBox="0 0 60 90" aria-hidden="true">
                    <defs>
                        <clipPath id="glass">
                            <path d="M12 10H48C48 38 36 42 36 45C36 48 48 52 48 80H12C12 52 24 48 24 45C24 42 12 38 12 10Z"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#glass)">
                        <rect class="sand sand-top"    x="10" y="10" width="40" height="35"/>
                        <rect class="sand sand-bottom" x="10" y="45" width="40" height="35"/>
                    </g>
                    <path d="M12 10H48C48 38 36 42 36 45C36 48 48 52 48 80H12C12 52 24 48 24 45C24 42 12 38 12 10Z"
                          fill="none" stroke="#2A1B1B" stroke-width="3" stroke-linejoin="round"/>
                    <path d="M6 8H54M6 82H54" stroke="#2A1B1B" stroke-width="5" stroke-linecap="round"/>
                </svg>
            </div>

            <p class="cd-label">days left</p>
            <p class="cd-small">
                <span id="cd-hours">0</span>h
                <span id="cd-minutes">0</span>m
                <span id="cd-seconds">0</span>s
            </p>
        </div>

        <div class="days">
            <?php foreach ($days as $i => $d): ?>
                <article class="day-card <?php echo $cardColors[$i % 4]; ?><?php echo $i === 0 ? ' is-active' : ''; ?>"
                         style="--i: <?php echo $i; ?>">
                    <div class="day-name"><?php echo htmlspecialchars($d['weekday']); ?></div>
                    <div class="day-body">
                        <span class="day-num"><?php echo (int) $d['num']; ?></span>
                        <span class="day-month"><?php echo htmlspecialchars($d['month']); ?></span>
                        <small><?php echo $d['talks']; ?> talk<?php echo $d['talks'] === 1 ? '' : 's'; ?></small>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<div class="container">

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

</div>

<?php require 'includes/footer.php'; ?>
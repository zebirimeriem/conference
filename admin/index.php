<?php
$pageTitle = 'Home';
$mainClass = 'home';
require 'includes/header.php';
require_once 'includes/decor.php';
require_once 'includes/gallery_data.php';

$conf = $pdo->query('SELECT * FROM conference_info LIMIT 1')->fetch();
$team = $pdo->query('SELECT * FROM team_members ORDER BY id')->fetchAll();

$startMoment = $conf['start_date'] . 'T09:00:00';

// Turns a text into a list: one line = one item
function textToList($text)
{
    $lines = preg_split('/\r\n|\r|\n/', trim((string) $text));
    return array_filter(array_map('trim', $lines));
}

// Two letters for a team member without a photo ("Dr. Samir Belkacem" -> "SB")
function initials($name)
{
    $out = '';
    foreach (preg_split('/\s+/', trim((string) $name)) as $part) {
        if (preg_match('/^(dr|prof|mr|ms|mrs)\.?$/i', $part)) {
            continue;
        }
        $out .= mb_strtoupper(mb_substr($part, 0, 1));
        if (mb_strlen($out) >= 2) {
            break;
        }
    }
    return $out;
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

$cardColors  = ['c-orange', 'c-lime', 'c-pink', 'c-sky'];
$frameColors = ['c-orange', 'c-cream', 'c-lime', 'c-blue'];
$chipColors  = ['c-orange', 'c-lime', 'c-pink', 'c-sky', 'c-cream'];
$personColors = ['c-pink', 'c-sky', 'c-orange', 'c-cream'];
?>

<!-- ================= HERO ================= -->
<section class="hero">

    <?php echo sparkle('deco-1'); ?>
    <?php echo burst('deco-2'); ?>
    <?php echo sparkle('deco-3'); ?>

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

<?php echo wave('cream', 'pink'); ?>

<!-- ================= GALLERY (moving strip) ================= -->
<section class="band band-pink gallery-band">
    <?php echo burst('deco-tl deco-orange'); ?>
    <?php echo sparkle('deco-br deco-green'); ?>

    <div class="band-inner">
        <p class="kicker">Gallery</p>
        <h2 class="band-title">Moments</h2>
    </div>

    <div class="marquee">
        <div class="marquee-track">
            <?php for ($copy = 0; $copy < 2; $copy++): ?>
                <?php foreach ($photos as $i => $photo): ?>
                    <figure class="photo-card <?php echo $frameColors[$i % 4]; ?>"<?php echo $copy === 1 ? ' aria-hidden="true"' : ''; ?>>
                        <?php if (file_exists(__DIR__ . '/assets/images/gallery/' . $photo['file'])): ?>
                            <img src="assets/images/gallery/<?php echo htmlspecialchars($photo['file']); ?>"
                                 alt="<?php echo htmlspecialchars($photo['caption']); ?>">
                        <?php else: ?>
                            <div class="photo-missing">Image missing</div>
                        <?php endif; ?>
                        <figcaption><?php echo htmlspecialchars($photo['caption']); ?></figcaption>
                    </figure>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>

    <div class="band-inner" style="text-align:center">
        <a class="btn" href="gallery.php">See all photos <span class="btn-arrow">&rarr;</span></a>
    </div>
</section>

<?php echo wave('pink', 'green'); ?>

<!-- ================= ABOUT (green) ================= -->
<section class="band band-green">
    <?php echo sparkle('deco-tr deco-lime'); ?>

    <div class="band-inner about-grid">
        <div>
            <p class="kicker">About</p>
            <h2 class="band-title">About the conference</h2>
            <p class="lead"><?php echo nl2br(htmlspecialchars($conf['description'])); ?></p>
        </div>

        <aside class="note-card">
            <h3>Context</h3>
            <p><?php echo nl2br(htmlspecialchars($conf['context'])); ?></p>
        </aside>
    </div>
</section>

<?php echo wave('green', 'sky'); ?>

<!-- ================= OBJECTIVES + AUDIENCE (sky) ================= -->
<section class="band band-sky">
    <?php echo sparkle('deco-tl deco-orange'); ?>

    <div class="band-inner">
        <p class="kicker">Why join</p>
        <h2 class="band-title">Objectives</h2>

        <div class="goal-grid">
            <?php $n = 0; foreach (textToList($conf['objectives']) as $item): ?>
                <article class="goal-card <?php echo ['c-pink', 'c-lime', 'c-orange'][$n % 3]; ?>">
                    <span class="goal-num"><?php echo ++$n; ?></span>
                    <p><?php echo htmlspecialchars($item); ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="audience-note">
            <?php echo burst('deco-inline deco-orange'); ?>
            <h3>Who is it for?</h3>
            <p><?php echo nl2br(htmlspecialchars($conf['audience'])); ?></p>
        </div>
    </div>
</section>

<?php echo wave('sky', 'cream'); ?>

<!-- ================= TOPICS (cream) ================= -->
<section class="band band-cream">
    <?php echo sparkle('deco-tr deco-blue'); ?>

    <div class="band-inner">
        <p class="kicker">On the program</p>
        <h2 class="band-title">Topics</h2>

        <ul class="chips">
            <?php $n = 0; foreach (textToList($conf['topics']) as $item): ?>
                <li class="chip <?php echo $chipColors[$n++ % 5]; ?>"><?php echo htmlspecialchars($item); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php echo wave('cream', 'lime'); ?>

<!-- ================= TEAM (lime) ================= -->
<section class="band band-lime">
    <?php echo burst('deco-tr deco-pink'); ?>
    <?php echo sparkle('deco-bl deco-green'); ?>

    <div class="band-inner">
        <p class="kicker">The people behind it</p>
        <h2 class="band-title">Organizing team</h2>

        <div class="people-grid">
            <?php foreach ($team as $i => $member): ?>
                <article class="person">
                    <div class="person-photo <?php echo $personColors[$i % 4]; ?>">
                        <?php if (!empty($member['photo'])): ?>
                            <img src="<?php echo htmlspecialchars($member['photo']); ?>"
                                 alt="Photo of <?php echo htmlspecialchars($member['full_name']); ?>">
                        <?php else: ?>
                            <span class="person-initials"><?php echo htmlspecialchars(initials($member['full_name'])); ?></span>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo htmlspecialchars($member['full_name']); ?></h3>
                    <p class="person-role"><?php echo htmlspecialchars($member['role']); ?></p>
                    <p class="person-inst"><?php echo htmlspecialchars($member['institution']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php echo wave('lime', 'ink'); ?>

<?php require 'includes/footer.php'; ?>
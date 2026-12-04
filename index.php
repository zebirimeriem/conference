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

// Calendar: 2 days before, the conference days, 1 day after
$days    = [];
$from    = (new DateTime($conf['start_date']))->modify('-2 days');
$to      = (new DateTime($conf['end_date']))->modify('+1 day');
$counter = $pdo->prepare('SELECT COUNT(*) FROM talks WHERE talk_date = ?');

for ($d = clone $from; $d <= $to && count($days) < 10; $d->modify('+1 day')) {
    $iso    = $d->format('Y-m-d');
    $isMain = ($iso >= $conf['start_date'] && $iso <= $conf['end_date']);
    $talks  = 0;

    if ($isMain) {
        $counter->execute([$iso]);
        $talks = (int) $counter->fetchColumn();
    }

    $days[] = [
        'weekday' => $d->format('l'),
        'short'   => $d->format('D'),
        'num'     => $d->format('j'),
        'month'   => $d->format('M'),
        'main'    => $isMain,
        'talks'   => $talks,
    ];
}

$captionColors = ['c-lime', 'c-orange', 'c-cream', 'c-sky'];
$goalColors    = ['c-pink', 'c-lime', 'c-orange'];
$chipColors    = ['c-orange', 'c-lime', 'c-pink', 'c-sky', 'c-cream'];
$personColors  = ['c-lime', 'c-sky', 'c-orange', 'c-pink'];
?>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-inner">

        <h1 class="hero-title">
            <?php echo htmlspecialchars($conf['title']); ?>
            <?php echo star8('star-title'); ?>
            <span class="loc-tag">
                <svg viewBox="0 0 12 16" aria-hidden="true"><path d="M6 0C2.7 0 0 2.6 0 5.8 0 10 6 16 6 16s6-6 6-10.2C12 2.6 9.3 0 6 0zm0 8a2.2 2.2 0 110-4.4A2.2 2.2 0 016 8z"/></svg>
                Constantine
            </span>
        </h1>

        <p class="hero-theme"><?php echo htmlspecialchars($conf['theme']); ?></p>

        <p class="hero-meta">
            <?php echo date('j M', strtotime($conf['start_date'])); ?>
            &ndash;
            <?php echo date('j M Y', strtotime($conf['end_date'])); ?>
            &middot; <?php echo htmlspecialchars($conf['venue_name']); ?>
        </p>

        <?php echo btn('register.php', 'Book your seat'); ?>

        <div id="countdown" class="countdown" data-start="<?php echo htmlspecialchars($startMoment); ?>">
            <div class="cd-stage">
                <?php echo sparkle('plus-l'); ?>
                <?php echo sparkle('plus-l2'); ?>
                <div id="cd-days" class="cd-days" role="img" aria-label="days left"></div>
                <?php echo sparkle('plus-r'); ?>
                <?php echo pixel_hourglass(); ?>
            </div>

            <p class="cd-label">days left</p>
            <p class="cd-small">
                <span id="cd-hours">0</span>H
                <span id="cd-minutes">0</span>M
                <span id="cd-seconds">0</span>S
            </p>
        </div>

        <div class="calendar">
            <?php foreach ($days as $day): ?>
                <article class="cal-day <?php echo $day['main'] ? 'is-main c-orange' : 'c-sky'; ?>">
                    <div class="cal-head">
                        <span class="full"><?php echo htmlspecialchars($day['weekday']); ?></span>
                        <span class="abbr"><?php echo htmlspecialchars($day['short']); ?></span>
                    </div>
                    <div class="cal-body">
                        <span class="cal-num"><?php echo (int) $day['num']; ?></span>
                        <span class="cal-month"><?php echo htmlspecialchars($day['month']); ?></span>
                        <?php if ($day['main']): ?>
                            <span class="cal-talks"><?php echo $day['talks']; ?> talk<?php echo $day['talks'] === 1 ? '' : 's'; ?></span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ================= GALLERY (moving strip) ================= -->
<section class="gallery">
    <div class="marquee">
        <?php echo star8(); ?>
        <span class="sticker c-lime">Moments</span>

        <div class="marquee-track">
            <?php for ($copy = 0; $copy < 2; $copy++): ?>
                <?php foreach ($photos as $i => $photo): ?>
                    <figure class="photo-card p<?php echo $i % 6; ?>"<?php echo $copy === 1 ? ' aria-hidden="true"' : ''; ?>>
                        <?php if (file_exists(__DIR__ . '/assets/images/gallery/' . $photo['file'])): ?>
                            <img src="assets/images/gallery/<?php echo htmlspecialchars($photo['file']); ?>"
                                 alt="<?php echo htmlspecialchars($photo['caption']); ?>">
                        <?php else: ?>
                            <div class="photo-missing">Image missing</div>
                        <?php endif; ?>
                        <figcaption class="<?php echo $captionColors[$i % 4]; ?>"><?php echo htmlspecialchars($photo['caption']); ?></figcaption>
                    </figure>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>

    <div class="gallery-foot">
        <?php echo btn('gallery.php', 'See all photos', 'cream'); ?>
    </div>
</section>

<?php echo wave('green', 'sky'); ?>

<!-- ================= ABOUT (sky) ================= -->
<section class="band band-sky">
    <div class="band-inner about-grid">
        <div>
            <div class="band-head">
                <h2 class="band-title">About the conference</h2>
                <span class="sticker c-lime">Who we are</span>
            </div>
            <p class="lead"><?php echo nl2br(htmlspecialchars($conf['description'])); ?></p>
        </div>

        <aside class="note-card">
            <h3>Context</h3>
            <p><?php echo nl2br(htmlspecialchars($conf['context'])); ?></p>
        </aside>
    </div>
</section>

<!-- ================= OBJECTIVES (cream) ================= -->
<section class="band band-cream">
    <div class="band-inner">
        <div class="band-head">
            <h2 class="band-title">Objectives</h2>
            <span class="sticker c-pink">Why join</span>
        </div>

        <div class="goal-grid">
            <?php $n = 0; foreach (textToList($conf['objectives']) as $item): ?>
                <article class="goal-card <?php echo $goalColors[$n % 3]; ?>">
                    <span class="goal-num">0<?php echo ++$n; ?></span>
                    <p><?php echo htmlspecialchars($item); ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="audience-note">
            <h3>Who is it for?</h3>
            <p><?php echo nl2br(htmlspecialchars($conf['audience'])); ?></p>
        </div>
    </div>
</section>

<!-- ================= TOPICS (green) ================= -->
<section class="band band-green">
    <div class="band-inner">
        <div class="band-head">
            <h2 class="band-title">Topics</h2>
            <span class="sticker c-orange">On the program</span>
        </div>

        <ul class="chips">
            <?php $n = 0; foreach (textToList($conf['topics']) as $item): ?>
                <li class="chip <?php echo $chipColors[$n++ % 5]; ?>"><?php echo htmlspecialchars($item); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- ================= TEAM (pink) ================= -->
<section class="band band-pink">
    <div class="band-inner">
        <div class="band-head">
            <h2 class="band-title">Organizing team</h2>
            <span class="sticker c-sky">The people</span>
        </div>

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

<?php require 'includes/footer.php'; ?>

<?php
$pageTitle = 'Venue';
require 'includes/header.php';

$conf = $pdo->query('SELECT * FROM conference_info LIMIT 1')->fetch();

$lat = (float) $conf['latitude'];
$lng = (float) $conf['longitude'];

$bbox = ($lng - 0.006) . ',' . ($lat - 0.004) . ',' .
        ($lng + 0.006) . ',' . ($lat + 0.004);
?>

<h1>Venue</h1>

<h2><?php echo htmlspecialchars($conf['venue_name']); ?></h2>
<p><strong>Address:</strong> <?php echo htmlspecialchars($conf['address']); ?></p>

<iframe class="map"
    src="https://www.openstreetmap.org/export/embed.html?bbox=<?php echo $bbox; ?>&amp;layer=mapnik&amp;marker=<?php echo $lat; ?>%2C<?php echo $lng; ?>"
    title="Map of the conference venue"></iframe>

<p>
    <a href="https://www.openstreetmap.org/?mlat=<?php echo $lat; ?>&amp;mlon=<?php echo $lng; ?>#map=16/<?php echo $lat; ?>/<?php echo $lng; ?>"
       target="_blank" rel="noopener">Open a larger map</a>
</p>

<?php require 'includes/footer.php'; ?>
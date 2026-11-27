<?php
$pageTitle = 'Gallery';
require 'includes/header.php';

$photos = [
    ['file' => 'photo1.jpg', 'caption' => 'Opening ceremony'],
    ['file' => 'photo2.jpg', 'caption' => 'Keynote talk'],
    ['file' => 'photo3.jpg', 'caption' => 'Panel discussion'],
    ['file' => 'photo4.jpg', 'caption' => 'Networking break'],
    ['file' => 'photo5.jpg', 'caption' => 'Workshop session'],
    ['file' => 'photo6.jpg', 'caption' => 'Closing remarks'],
];
?>

<h1>Gallery</h1>

<div class="gallery-grid">
<?php foreach ($photos as $photo): ?>
    <figure class="gallery-item">
        <?php if (file_exists(__DIR__ . '/assets/images/gallery/' . $photo['file'])): ?>
            <img src="assets/images/gallery/<?php echo htmlspecialchars($photo['file']); ?>"
                 alt="<?php echo htmlspecialchars($photo['caption']); ?>">
        <?php else: ?>
            <div class="gallery-missing">Image missing</div>
        <?php endif; ?>
        <figcaption><?php echo htmlspecialchars($photo['caption']); ?></figcaption>
    </figure>
<?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>
<?php
$pageTitle = 'Gallery';
require 'includes/header.php';

require_once __DIR__ . '/includes/gallery_data.php';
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
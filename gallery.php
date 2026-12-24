<?php
$page_title = 'Gallery';
include 'includes/header.php';
?>

<section class="gallery-page-hero">
    <div class="gallery-page-hero-bg"></div>
    <div class="container gallery-page-hero-content">
        <span class="section-label light">TUBATA GALLERY</span>
        <h1>Inside <em>TUBATA</em></h1>
        <p>A curated look at our dining, cocktails, interiors and unforgettable nights.</p>
    </div>
</section>

<section class="gallery gallery-page section-pad bg-cream" id="gallery">
    
    <?php
    $gallery_files = glob(__DIR__ . '/images/*.jpg');
    $gallery_files = array_values(array_filter($gallery_files, function($file) {
        return basename($file) !== 'logo.jpg';
    }));
    natsort($gallery_files);
    ?>
    <div class="gallery-masonry gallery-all-images" data-aos="fade-up">
        <?php foreach ($gallery_files as $file):
            $name = pathinfo($file, PATHINFO_FILENAME);
            $alt = ucwords(str_replace(['-', '_'], ' ', $name)) . ' at TUBATA';
        ?>
        <button class="gallery-item" type="button" aria-label="View <?php echo htmlspecialchars($alt); ?>">
            <img src="images/<?php echo htmlspecialchars(basename($file)); ?>" alt="<?php echo htmlspecialchars($alt); ?>" loading="lazy">
            <span class="gallery-hover"><i class="fas fa-expand"></i></span>
        </button>
        <?php endforeach; ?>
    </div>
</section>

<div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lightbox-close" id="lightboxClose" type="button" aria-label="Close gallery"><i class="fas fa-times"></i></button>
    <button class="lightbox-prev" id="lightboxPrev" type="button" aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
    <button class="lightbox-next" id="lightboxNext" type="button" aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
    <div class="lightbox-img-wrap"><img src="" alt="TUBATA Gallery" id="lightboxImg"></div>
</div>

<?php include 'includes/footer.php'; ?>

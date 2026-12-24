<?php
$page_title = 'Menu';
include 'includes/header.php';

$menu_page_count = 34;
?>

<section class="page-hero" style="background-image:url('images/main.jpg')">
    
    <div class="page-hero-content" data-aos="fade-up">
        <span class="section-label light">Taste the World</span>
        <h1>Our <em>Menu</em></h1>
        <p>Bold flavours, refined experiences</p>
    </div>
</section>

<section class="menu-page menu-slider-page section-pad" id="menu-grid">
    <div class="container">
        <div class="menu-slider-shell" data-aos="fade-up">
            <div class="menu-slider-topline">
                <div>
                    <span class="menu-pdf-kicker">THE COMPLETE MENU</span>
                    <strong>TUBATA Menu 2026</strong>
                </div>
                <div class="menu-slider-actions">
                    <span class="menu-slider-count" aria-live="polite"><b id="menuCurrentPage">1</b> / <?= $menu_page_count ?></span>
                    <a class="btn btn-gold menu-pdf-open" href="TUBATA-Menu-2026.pdf" target="_blank" rel="noopener">
                        <i class="fa-solid fa-expand" aria-hidden="true"></i> Open Full Menu
                    </a>
                </div>
            </div>

            <div class="menu-slider" id="menuSlider" aria-label="TUBATA 2026 menu pages">
                <div class="menu-slider-track" id="menuSliderTrack">
                    <?php for ($i = 1; $i <= $menu_page_count; $i++): ?>
                        <div class="menu-slide<?= $i === 1 ? ' active' : '' ?>" data-page="<?= $i ?>">
                            <img
                                src="menu-pages/page-<?= str_pad((string)$i, 2, '0', STR_PAD_LEFT) ?>.jpg"
                                alt="TUBATA Menu 2026 — page <?= $i ?>"
                                loading="<?= $i <= 2 ? 'eager' : 'lazy' ?>"
                                draggable="false">
                        </div>
                    <?php endfor; ?>
                </div>

                <button class="menu-slider-arrow menu-slider-prev" id="menuPrev" type="button" aria-label="Previous menu page">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button class="menu-slider-arrow menu-slider-next" id="menuNext" type="button" aria-label="Next menu page">
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>

                <div class="menu-slider-hint" aria-hidden="true">
                    <i class="fa-solid fa-arrow-right"></i>
                    <span>Swipe or use arrows</span>
                </div>
            </div>

            <div class="menu-slider-bottom">
                <div class="menu-slider-progress" aria-hidden="true">
                    <span id="menuSliderProgress"></span>
                </div>
                <div class="menu-slider-controls">
                    <button type="button" id="menuAutoPlay" class="menu-slider-play" aria-label="Pause menu animation" aria-pressed="true">
                        <i class="fa-solid fa-pause" aria-hidden="true"></i>
                    </button>
                    <span>Page <b id="menuCurrentPageBottom">1</b> of <?= $menu_page_count ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="js/menu-slider.js"></script>
<?php include 'includes/footer.php'; ?>

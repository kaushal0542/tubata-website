<?php
$page_title = 'Events & Parties';

$weekly_events = [
    ['day'=>'Monday','short'=>'MON','title'=>'Candle Light Dinner','tag'=>'Candle Light Dinner','video'=>'video/event/monday.mp4','image'=>'images/party5.jpg','icon'=>'fa-music'],
    ['day'=>'Tuesday','short'=>'TUE','title'=>'Romantic Night','tag'=>'Romantic Night','video'=>'video/video1.mp4','image'=>'images/party3.jpg','icon'=>'fa-heart'],
    ['day'=>'Wednesday','short'=>'WED','title'=>'Sham E Sufiyana','tag'=>'Sham E Sufiyana','video'=>'video/event/wednesday.mp4','image'=>'images/party2.jpg','icon'=>'fa-microphone-lines'],
   // ['day'=>'Thursday','short'=>'THU','title'=>'Bollywood','tag'=>'Bollywood','video'=>'video/video2.mp4','image'=>'images/main2.jpg','icon'=>'fa-star'],
    ['day'=>'Friday','short'=>'FRI','title'=>'Friday Party Night','tag'=>'Party Night','video'=>'video/event/Friday.mp4','image'=>'images/main8.jpg','icon'=>'fa-champagne-glasses'],
    ['day'=>'Saturday','short'=>'SAT','title'=>'Saturday Club Night','tag'=>'Club Night','video'=>'video/event/saturday.mp4','image'=>'images/party4.jpg','icon'=>'fa-headphones'],
    ['day'=>'Sunday','short'=>'SUN','title'=>'Sunday Dinner','tag'=>'Dinner','video'=>'video/event/sunday.mp4','image'=>'images/tubata5.jpg','icon'=>'fa-sun'],
];

// Seasonal events are shown before the weekly schedule and automatically hide after their date.
$today = new DateTime('today');
$upcoming_events = [
    ['date'=>'2026-10-29','short'=>'29 OCT','title'=>'Karwa Chauth Night','tag'=>'Karwa Chauth','video'=>'gallary/event/video/dandiya.mp4','image'=>'images/main2.jpg','icon'=>'fa-gift'],
    ['date'=>'2026-10-31','short'=>'31 OCT','title'=>'Halloween Night','tag'=>'Halloween','video'=>'gallary/event/video/halloween.mp4','image'=>'gallary/event/img/halloween.jpeg','icon'=>'fa-ghost'],
    ['date'=>'2026-12-25','short'=>'25 DEC','title'=>'Christmas Night','tag'=>'Christmas','video'=>'video/event/christmas.mp4','image'=>'images/main5.jpg','icon'=>'fa-gift'],
    ['date'=>'2026-12-31','short'=>'31 DEC','title'=>'New Year 2027','tag'=>'New Year','video'=>'video/event/upcoming-new-year.mp4','image'=>'images/main4.jpg','icon'=>'fa-champagne-glasses'],
];
$upcoming_events = array_values(array_filter($upcoming_events, static function ($event) use ($today) {
    return new DateTime($event['date']) >= $today;
}));



include 'includes/header.php';
?>



<section class="events-compact-hero">
    <div class="events-compact-hero-bg" aria-hidden="true">
        <img src="images/main2.jpg" alt="TUBATA events" loading="eager">
        
    </div>
    <div class="events-compact-hero-content">
        <img src="images/tubata-logo-gold.png" alt="TUBATA" class="events-compact-logo">
        <span class="section-label light">WEEKLY EVENTS</span>
        <h1>Every Day. <em>A Different Night.</em></h1>
        <p>Monday to Sunday — choose your night at TUBATA.</p>
    </div>
</section>

<section class="upcoming-events" id="upcoming-events">
    <div class="container">
        <div class="upcoming-events-heading">
            <div>
                <span class="section-label">COMING UP</span>
                <h2 class="section-title">Upcoming at <em>TUBATA</em></h2>
                <p>Celebrate the biggest nights of the season with us.</p>
            </div>
        </div>

        <?php if (!empty($upcoming_events)): ?>
            <div class="upcoming-events-grid">
                <?php foreach ($upcoming_events as $event): ?>
                    <?php $is_booking_event = !empty($event['booking']); ?>
                    <?php if ($is_booking_event): ?>
                    <a class="weekly-event-card upcoming-event-card upcoming-booking-card" href="<?php echo htmlspecialchars($event['booking']); ?>" aria-label="Book <?php echo htmlspecialchars($event['title']); ?>">
                    <?php else: ?>
                    <article class="weekly-event-card upcoming-event-card" data-event-video="<?php echo htmlspecialchars($event['video']); ?>" data-event-title="<?php echo htmlspecialchars($event['title']); ?>" tabindex="0" role="button" aria-label="Play <?php echo htmlspecialchars($event['title']); ?> video">
                    <?php endif; ?>
                        <div class="weekly-event-media upcoming-event-media">
                            <img class="weekly-event-image" src="<?php echo htmlspecialchars($event['image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" loading="lazy">
                            <div class="weekly-event-shade"></div>
                            <div class="upcoming-date-badge"><?php echo htmlspecialchars($event['short']); ?></div>
                            <div class="upcoming-play"><i class="fas <?php echo $is_booking_event ? 'fa-arrow-up-right-from-square' : 'fa-play'; ?>"></i><span><?php echo $is_booking_event ? 'BOOK EVENT' : 'VIDEO'; ?></span></div>
                        </div>
                        <div class="weekly-event-content upcoming-event-content">
                            <span class="weekly-event-tag"><i class="fas <?php echo htmlspecialchars($event['icon']); ?>"></i> <?php echo htmlspecialchars($event['tag']); ?></span>
                            <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                            <span class="upcoming-event-date"><?php echo (new DateTime($event['date']))->format('l, d F Y'); ?></span>
                        </div>
                    <?php if ($is_booking_event): ?>
                    </a>
                    <?php else: ?>
                    </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="weekly-events compact-weekly" id="weekly-events">
    <div class="container">
        <div class="compact-events-heading">
            <div>
                <span class="section-label">MONDAY — SUNDAY</span>
                <h2 class="section-title">This Week at <em>TUBATA</em></h2>
            </div>
           
        </div>

        <div class="weekly-events-grid compact-events-grid">
            <?php foreach ($weekly_events as $i => $event): ?>
                <article class="weekly-event-card compact-event-card" data-day-index="<?php echo $i; ?>" data-event-video="<?php echo htmlspecialchars($event['video']); ?>" data-event-title="<?php echo htmlspecialchars($event['title']); ?>" tabindex="0" role="button" aria-label="Play <?php echo htmlspecialchars($event['title']); ?> video">
                    <div class="weekly-event-media">
                        <img    class="weekly-event-image"  src="<?php echo htmlspecialchars($event['image']); ?>"  alt="<?php echo htmlspecialchars($event['title']); ?>"  loading="lazy">
                        <div class="weekly-event-shade"></div>
                        <div class="compact-day-badge"><?php echo htmlspecialchars($event['short']); ?></div>
                        <span class="weekly-event-today">TODAY</span>
                    </div>
                    <div class="weekly-event-content compact-event-content">
                        <span class="weekly-event-tag"><i class="fas <?php echo htmlspecialchars($event['icon']); ?>"></i> <?php echo htmlspecialchars($event['tag']); ?></span>
                        <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                        <span class="compact-event-day"><?php echo htmlspecialchars($event['day']); ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const day = new Date().getDay();
    const index = day === 0 ? 6 : day - 1;
    const modal = document.getElementById('eventVideoModal');
    const video = document.getElementById('eventVideoPlayer');
    const close = document.getElementById('eventVideoClose');

    document.querySelectorAll('.compact-event-card').forEach((card, i) => {
        if (i === index) card.classList.add('today-card');
    });

    document.querySelectorAll('.compact-event-card, .upcoming-event-card').forEach((card) => {
        const open = () => {
            if (!modal || !video) return;
            const src = card.dataset.eventVideo || '';
           video.pause();
            video.removeAttribute('src');
            video.removeAttribute('poster');

            video.src = src;
            video.muted = false;
            video.autoplay = false;
            video.load();
            modal.classList.add('active');
            modal.setAttribute('aria-hidden','false');
            document.body.style.overflow = 'hidden';
            const start = () => { video.currentTime = 0; video.play().catch(()=>{}); };
            if (video.readyState >= 2) start(); else video.addEventListener('loadeddata', start, {once:true});
        };
        card.addEventListener('click', open);
        card.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); }
        });
    });

    const shut = () => {
        if (!modal || !video) return;
        video.pause();
        video.removeAttribute('src');
        video.load();
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden','true');
        document.body.style.overflow = '';
    };
    if (close) close.addEventListener('click', shut);
    if (modal) modal.addEventListener('click', e => { if (e.target === modal) shut(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal && modal.classList.contains('active')) shut(); });
});
</script>

<!-- Event Video Popup -->
<div class="video-modal event-video-modal" id="eventVideoModal" aria-hidden="true">
    <div class="video-modal-inner">
        <button class="modal-close" id="eventVideoClose" type="button" aria-label="Close video"><i class="fas fa-times"></i></button>
        <div class="video-responsive event-video-responsive">
            <video id="eventVideoPlayer" controls playsinline preload="none"></video>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

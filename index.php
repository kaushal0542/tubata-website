<?php
$page_title = 'Home';
include 'includes/header.php';
?>

<!-- ═══════════════════════════════════════
     HERO SECTION – Full-screen video
═══════════════════════════════════════ -->
<section class="hero" id="hero">
    <div class="hero-video-wrap" aria-hidden="true">
        <div class="hero-video-slider" id="heroVideoSlider">
            <div class="hero-video-slide active">
                <video class="hero-video" autoplay muted loop playsinline preload="metadata">
                    <source src="video/event/christmas.mp4" type="video/mp4">
                </video>
            </div>
            <div class="hero-video-slide">
                <video class="hero-video" autoplay muted loop playsinline preload="metadata">
                    <source src="video/video1.mp4" type="video/mp4">
                </video>
            </div>
            <div class="hero-video-slide">
                <video class="hero-video" muted loop playsinline preload="metadata">
                    <source src="video/video2.mp4" type="video/mp4">
                </video>
            </div>
        </div>
        

        <button class="hero-video-mute" id="heroVideoMute" type="button"
                aria-label="Unmute video" aria-pressed="false">
            <i class="fas fa-volume-mute" aria-hidden="true"></i>
        </button>

        <div class="hero-video-dots" id="heroVideoDots" aria-label="Video slides">
            <button class="hero-video-dot active" type="button" data-slide="0" aria-label="Show video 1"></button>
            <button class="hero-video-dot" type="button" data-slide="1" aria-label="Show video 2"></button>
        </div>
    </div>

    <div class="hero-content">
        <p class="hero-eyebrow" data-aos="fade-down" data-aos-delay="200">Welcome to</p>
        <h1 class="hero-title" data-aos="fade-up" data-aos-delay="400">
            <span><strong>TUBATA</strong></span>
        </h1>
        <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="600">
            BOLD FLAVOURS, REFINED EXPERIENCES
        </p>
        <div class="hero-buttons" data-aos="fade-up" data-aos-delay="800">
            <a href="reservations.php" class="btn btn-primary">Reserve a Table</a>
        </div>
    </div>

    <div class="hero-scroll-hint">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>


<!-- ═══════════════════════════════════════
     UPCOMING EVENTS – HIGHLIGHTED MARQUEE
     Added without changing existing homepage logic/design.
═══════════════════════════════════════ -->
<div class="home-upcoming-marquee" aria-label="Upcoming TUBATA events">
    <div class="home-upcoming-marquee-glow" aria-hidden="true"></div>
    <div class="home-upcoming-marquee-track">
        <div class="home-upcoming-marquee-line">
           
            <a class="home-upcoming-event" href="events.php" aria-label="Book Halloween Night">
                <i class="fas fa-ghost" aria-hidden="true"></i><b>HALLOWEEN NIGHT</b><small>31 OCTOBER</small><span class="home-upcoming-arrow">↗</span>
            </a>
            <a class="home-upcoming-event" href="events.php" aria-label="Book Christmas Night">
                <i class="fas fa-gift" aria-hidden="true"></i><b>CHRISTMAS NIGHT</b><small>25 DECEMBER</small><span class="home-upcoming-arrow">↗</span>
            </a>
            <a class="home-upcoming-event" href="events.php" aria-label="Book New Year 2027">
                <i class="fas fa-champagne-glasses" aria-hidden="true"></i><b>NEW YEAR 2027</b><small>31 DECEMBER</small><span class="home-upcoming-arrow">↗</span>
            </a>
        </div>
        <div class="home-upcoming-marquee-line" aria-hidden="true">
            
            <a class="home-upcoming-event" href="events.php" tabindex="-1" aria-hidden="true">
                <i class="fas fa-ghost" aria-hidden="true"></i><b>HALLOWEEN NIGHT</b><small>31 OCTOBER</small><span class="home-upcoming-arrow">↗</span>
            </a>
            <a class="home-upcoming-event" href="events.php" tabindex="-1" aria-hidden="true">
                <i class="fas fa-gift" aria-hidden="true"></i><b>CHRISTMAS NIGHT</b><small>25 DECEMBER</small><span class="home-upcoming-arrow">↗</span>
            </a>
            <a class="home-upcoming-event" href="events.php" tabindex="-1" aria-hidden="true">
                <i class="fas fa-champagne-glasses" aria-hidden="true"></i><b>NEW YEAR 2027</b><small>31 DECEMBER</small><span class="home-upcoming-arrow">↗</span>
            </a>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════
     WEEKLY EVENTS
═══════════════════════════════════════ -->
<?php
// Homepage shows only today's event. The full Monday-Sunday schedule remains on events.php.
$todayKey = date('l');
$todayEvents = [
    'Monday'    => ['short'=>'MON','title'=>'Candle Light Dinner','tag'=>'Candle Light Dinner','video'=>'video/event/monday.mp4','image'=>'images/party5.jpg','icon'=>'fa-music'],
    'Tuesday'   => ['short'=>'TUE','title'=>'Romantic Night','tag'=>'Romantic Night','video'=>'video/video1.mp4','image'=>'images/party3.jpg','icon'=>'fa-heart'],
    'Wednesday' => ['short'=>'WED','title'=>'Sham E Sufiyana','tag'=>'Sham E Sufiyana','video'=>'video/event/wednesday.mp4','image'=>'images/party2.jpg','icon'=>'fa-microphone-lines'],
    //'Thursday'  => ['short'=>'THU','title'=>'Bollywood','tag'=>'Bollywood','video'=>'video/video2.mp4','image'=>'images/main2.jpg','icon'=>'fa-star'],
    'Friday'    => ['short'=>'FRI','title'=>'Friday Party Night','tag'=>'Party Night','video'=>'video/event/Friday.mp4','image'=>'images/main8.jpg','icon'=>'fa-champagne-glasses'],
    'Saturday'  => ['short'=>'SAT','title'=>'Saturday Club Night','tag'=>'Club Night','video'=>'video/event/saturday.mp4','image'=>'images/party4.jpg','icon'=>'fa-headphones'],
    'Sunday'    => ['short'=>'SUN','title'=>'Sunday Dinner','tag'=>'Dinner','video'=>'video/event/sunday.mp4','image'=>'images/tubata5.jpg','icon'=>'fa-sun'],
];
$todayEvent = $todayEvents[$todayKey] ?? $todayEvents['Monday'];
?>
<section class="home-events section-pad" id="events">
    <div class="home-events-bg" aria-hidden="true">
        <video id="homeEventsBackgroundVideo" autoplay muted loop playsinline preload="auto" poster="<?php echo htmlspecialchars($todayEvent['image']); ?>">
            <source src="<?php echo htmlspecialchars($todayEvent['video']); ?>" type="video/mp4">
        </video>
        <div class="home-events-overlay"></div>
    </div>
    <div class="container home-events-inner">
        <div class="section-header center" data-aos="fade-up">
            <div class="home-events-logo"><img src="images/tubata-logo-gold.png" alt="TUBATA"></div>
            <h2 class="section-title light">A Different <em>Night</em> Every Day</h2>
            <p class="section-desc light-desc">Tonight at TUBATA Events — discover today's music, dance and party experience.</p>
        </div>
        <div class="home-today-event" data-aos="fade-up" data-aos-delay="100">
            <article class="weekly-event-card home-current-event-card today-card" data-home-current-event data-event-video="<?php echo htmlspecialchars($todayEvent['video']); ?>" tabindex="0" role="button" aria-label="Play <?php echo htmlspecialchars($todayEvent['title']); ?> video">
                <div class="weekly-event-media">
                    <video class="weekly-event-video" muted loop playsinline preload="none" poster="<?php echo htmlspecialchars($todayEvent['image']); ?>">
                        <source src="<?php echo htmlspecialchars($todayEvent['video']); ?>" type="video/mp4">
                    </video>
                    <div class="weekly-event-shade"></div>
                    <div class="compact-day-badge"><?php echo htmlspecialchars($todayEvent['short']); ?></div>
                    <span class="weekly-event-today" style="display:block;">TODAY</span>
                </div>
                <div class="weekly-event-content compact-event-content">
                    <span class="weekly-event-tag"><i class="fas <?php echo htmlspecialchars($todayEvent['icon']); ?>"></i> <?php echo htmlspecialchars($todayEvent['tag']); ?></span>
                    <h3><?php echo htmlspecialchars($todayEvent['title']); ?></h3>
                    <span class="compact-event-day"><?php echo htmlspecialchars($todayKey); ?> • TONIGHT AT TUBATA</span>
                </div>
            </article>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function(){
            const bgVideo = document.getElementById('homeEventsBackgroundVideo');
            if (bgVideo) {
                bgVideo.muted = true;
                bgVideo.playsInline = true;
                bgVideo.play().catch(function(){
                    const retry = function(){ bgVideo.play().catch(function(){}); };
                    document.addEventListener('touchstart', retry, {once:true, passive:true});
                    document.addEventListener('pointerdown', retry, {once:true, passive:true});
                });
            }
            const card=document.querySelector('[data-home-current-event]');
            const modal=document.getElementById('eventVideoModal');
            const video=document.getElementById('eventVideoPlayer');
            const close=document.getElementById('eventVideoClose');
            if(!card||!modal||!video) return;
            const open=()=>{
                const src = card.dataset.eventVideo || '';
                const media = card.querySelector('video');
                video.pause();
                video.removeAttribute('src');
                while (video.firstChild) video.removeChild(video.firstChild);
                if (media && media.getAttribute('poster')) video.setAttribute('poster', media.getAttribute('poster'));
                video.src = src;
                video.muted = true;
                video.autoplay = true;
                video.load();
                modal.classList.add('active');
                modal.setAttribute('aria-hidden','false');
                document.body.style.overflow='hidden';
                const start = () => { video.currentTime=0; video.play().catch(()=>{}); };
                if (video.readyState >= 2) start(); else video.addEventListener('loadeddata', start, {once:true});
            };
            const shut=()=>{
                video.pause();
                video.removeAttribute('src');
                video.load();
                modal.classList.remove('active');
                modal.setAttribute('aria-hidden','true');
                document.body.style.overflow='';
            };
            card.addEventListener('click',open);
            card.addEventListener('keydown',e=>{ if(e.key==='Enter'||e.key===' '){e.preventDefault();open();} });
            if(close) close.addEventListener('click',shut);
            modal.addEventListener('click',e=>{if(e.target===modal) shut();});
            document.addEventListener('keydown',e=>{if(e.key==='Escape'&&modal.classList.contains('active')) shut();});
        });
        </script>
        <div class="home-events-cta" data-aos="zoom-in" data-aos-delay="180">
            <a href="events.php" class="btn btn-gold">Full Week Events <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════
     HOMEPAGE MENU PREVIEW
═══════════════════════════════════════ -->
<section class="home-menu section-pad" id="menu-preview">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <span class="section-label">Taste TUBATA</span>
            <h2 class="section-title">Explore Our <em>Menu</em></h2>
            <p class="section-desc">A visual taste of our signature dishes, cocktails and dining experience.</p>
        </div>
        <div class="home-menu-grid" data-aos="fade-up" data-aos-delay="100">
            <a class="home-menu-card" href="menu.php">
                <img src="images/menu1.jpg" alt="TUBATA signature food" loading="lazy">
                
            </a>
            <a class="home-menu-card" href="menu.php">
                <img src="images/menu4.jpg" alt="TUBATA cocktails" loading="lazy">
              
            </a>
            <a class="home-menu-card" href="menu.php">
                <img src="images/menu2.jpg" alt="TUBATA dining" loading="lazy">
               
            </a>
            <a class="home-menu-card featured" href="menu.php">
                <img src="images/menu3.jpg" alt="TUBATA dining experience" loading="lazy">
               
            </a>
        </div>
        <div class="home-menu-cta" data-aos="fade-up">
            <a href="menu.php" class="btn btn-gold">View Full Menu</a>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     HOMEPAGE GALLERY PREVIEW
═══════════════════════════════════════ -->
<section class="home-gallery section-pad" id="gallery-preview">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <span class="section-label">Gallery</span>
            <h2 class="section-title">A Inside <em>TUBATA</em></h2>
            <p class="section-desc">A few moments from the dining room, cocktails and signature TUBATA experience.</p>
        </div>
        <div class="home-gallery-grid" data-aos="fade-up" data-aos-delay="100">
            <a class="home-gallery-item" href="gallery.php"><img src="images/tubata1.jpg" alt="TUBATA dining interior" loading="lazy"></a>
            <a class="home-gallery-item" href="gallery.php"><img src="images/main.jpg" alt="TUBATA restaurant interior" loading="lazy"></a>
            <a class="home-gallery-item" href="gallery.php"><img src="images/main5.jpg" alt="TUBATA dining experience" loading="lazy"></a>
            <a class="home-gallery-item" href="gallery.php"><img src="images/tubata5.jpg" alt="TUBATA signature dish" loading="lazy"></a>
            <a class="home-gallery-item" href="gallery.php"><img src="images/tubata2.jpg" alt="TUBATA cocktail" loading="lazy"></a>
            <a class="home-gallery-item" href="gallery.php"><img src="images/menu8.jpg" alt="TUBATA ambience" loading="lazy"></a>
        </div>
        <div class="home-gallery-cta"><a href="gallery.php" class="btn btn-gold">View Gallery <i class="fas fa-arrow-right"></i></a></div>
    </div>
</section>

<!-- Current Event Video Modal -->
<div class="video-modal event-video-modal" id="eventVideoModal" aria-hidden="true">
    <div class="video-modal-inner">
        <button class="modal-close" id="eventVideoClose" type="button" aria-label="Close video"><i class="fas fa-times"></i></button>
        <div class="video-responsive event-video-responsive">
            <video id="eventVideoPlayer" controls playsinline preload="metadata"></video>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════
     TESTIMONIALS
═══════════════════════════════════════ -->
<section class="testimonials section-pad bg-dark" id="testimonials">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <span class="section-label light">Guest Reviews</span>
            <h2 class="section-title light">What Our Guests <em>Say</em></h2>
        </div>

        <div class="testimonials-slider" data-aos="fade-up" data-aos-delay="100">
            <div class="testimonial-track" id="testimonialTrack">
                <?php
                $reviews = [
                    ['name'=>'Komal Kaur','city'=>'Gurugram','stars'=>5,'text'=>'TUBATA is simply extraordinary. The food, the music, the atmosphere — everything was beyond our expectations. We celebrated our anniversary here and it was absolutely magical.'],
                    ['name'=>'Rajesh Goel','city'=>'Delhi','stars'=>5,'text'=>'Great food and beautiful ambience! Music was engaging and the volume was not too high, so it was easy to have a conversation. Food presentation was quite creative, tasted delicious and quantity was apt. In all had a great time at the restaurant and will definitely come back!'],
                    ['name'=>'Janvi','city'=>'Noida','stars'=>5,'text'=>'The Saturday brunch at TUBATA is unmissable. The energy, the food variety, the live DJ — it is an experience like no other. Booked already for next month!'],
                    ['name'=>'Ankit','city'=>'New Delhi','stars'=>5,'text'=>'Stunning interior, world-class cuisine, and service that makes you feel like royalty. TUBATA is in a league of its own. The black cod miso was heavenly.'],
                    ['name'=>'Priya S.','city'=>'Mumbai','stars'=>5,'text'=>'A feast for all the senses! Every detail has been crafted with care — from the lighting to the plating. Our table loved the tuna tataki and the chocolate sphere dessert.'],
                ];
                foreach($reviews as $i => $r): ?>
                <div class="testimonial-item">
                    <div class="stars">
                        <?php for($s=0;$s<$r['stars'];$s++) echo '<i class="fas fa-star"></i>'; ?>
                    </div>
                    <p class="review-text">"<?php echo $r['text']; ?>"</p>
                    <div class="reviewer">
                        <strong><?php echo $r['name']; ?></strong>
                        <span><?php echo $r['city']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="slider-dots" id="sliderDots"></div>
            <div class="slider-controls">
                <button id="prevSlide"><i class="fas fa-chevron-left"></i></button>
                <button id="nextSlide"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     GET IN TOUCH
═══════════════════════════════════════ -->
<section class="home-get-touch section-pad" id="get-in-touch">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <span class="section-label">Contact Us</span>
            <h2 class="section-title">We’re Here to <em>Welcome You</em></h2>
            <p class="section-desc">Reservations, directions and general enquiries — reach TUBATA directly.</p>
        </div>
        <div class="home-contact-grid" data-aos="fade-up" data-aos-delay="100">
            <div class="home-contact-card">
                <div class="home-contact-icon"><i class="fas fa-location-dot"></i></div>
                <h4>Our Location</h4>
                <p>Metro Station Pitampura, Vats Market,<br>Harsh Vihar, Pitampura, Delhi – 110034</p>
                <a href="https://maps.app.goo.gl/XNjQWaoDdQiyshGy7" target="_blank" rel="noopener">Get Directions</a>
            </div>
            <div class="home-contact-card">
                <div class="home-contact-icon"><i class="fas fa-phone-volume"></i></div>
                <h4>Call Us</h4>
                <p>Reservations &amp; General<br><a href="tel:+919211262620">92112 62620</a></p>
                <p>Events &amp; Private Dining<br><a href="tel:+919211262640">92112 62640</a></p>
            </div>
            <div class="home-contact-card">
                <div class="home-contact-icon"><i class="fas fa-envelope-open-text"></i></div>
                <h4>Email Us</h4>
                <p><a href="mailto:tubatadelhi@gmail.com">tubatadelhi@gmail.com</a></p>
            </div>
            <div class="home-contact-card">
                <div class="home-contact-icon"><i class="fas fa-clock"></i></div>
                <h4>Opening Hours</h4>
                <p>Monday – Sunday<br>12:00 Noon – 02:00 AM</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

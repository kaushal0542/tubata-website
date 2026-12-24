<?php
$page_title = 'Contact';

$success = false;
$errors  = [];


include 'includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero" style="background-image:url('images/tubata1.jpg');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content" data-aos="fade-up">
        <span class="section-label light">We'd Love to Hear From You</span>
        <h1>Get in <em>Touch</em></h1>
        
    </div>
</section>

<!-- Contact Info Cards -->
<section class="contact-cards-section section-pad">
    <div class="container">
        <div class="contact-cards-grid">
            <div class="contact-card" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-card-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h4>Our Location</h4>
                <p>Metro Station Pitampura, Vats Market, Harsh Vihar, Pitampura, Delhi, 110034</p>
                <a href="https://maps.app.goo.gl/XNjQWaoDdQiyshGy7" target="_blank" rel="noopener">Get Directions</a>
            </div>
            <div class="contact-card" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-card-icon"><i class="fas fa-phone-volume"></i></div>
                <h4>Call Us</h4>
                <p>Reservations & General<br><a href="tel:9211262620">9211262620</a></p>
                <p>Events & Private Dining<br><a href="tel:9211262640">9211262640</a></p>
            </div>
            <div class="contact-card" data-aos="fade-up" data-aos-delay="300">
                <div class="contact-card-icon"><i class="fas fa-envelope-open-text"></i></div>
                <h4>Email Us</h4>
                <p><a href="tubatadelhi@gmail.com">tubatadelhi@gmail.com</a></p>
               
            </div>
            <div class="contact-card" data-aos="fade-up" data-aos-delay="400">
                <div class="contact-card-icon"><i class="fas fa-clock"></i></div>
                <h4>Opening Hours</h4>
                <p>Monday – Sunday<br>12:00 Noon – 02:00 AM</p>
                
            </div>
        </div>
    </div>
</section>

<!-- Map + Form -->
<section class="contact-main section-pad" style="background:#0b0b0d; padding:60px 0 80px;">
    <div class="container" style="max-width:1520px; margin:0 auto; padding:0 20px;">
        <div class="section-header center" data-aos="fade-up" style="text-align:center; margin-bottom:38px;">
            <h2 class="section-title" style="margin:0; color:#f5f1e8; font-size:44px; line-height:1.2;">
                Find Us on <em style="color:#c9a746; font-style:normal;">Google</em>
            </h2>
        </div>

        <div class="map-embed" data-aos="fade-up"
             style="width:100%; overflow:hidden; border-radius:28px; box-shadow:0 8px 30px rgba(0,0,0,.35);">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3326.396586959991!2d77.12972022550339!3d28.703060675626283!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d030005ecf059%3A0xf5d6d7cb85152b88!2sTUBATA!5e1!3m2!1sen!2sin!4v1789215876332!5m2!1sen!2sin"
                width="100%"
                height="565"
                style="border:0; display:block;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>
        </div>
    </div>
</section>


<!-- Social Links -->
<section class="social-section section-pad">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <span class="section-label">Stay Connected</span>
            <h2 class="section-title">Follow Our <em>Journey</em></h2>
            <p class="section-desc">Join the TUBATA family and stay updated with our latest events, menus, and stories.</p>
        </div>
        <div class="social-links-grid"  target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="100">
            <a href="https://www.instagram.com/tubata.india" class="social-big instagram">
                <i class="fab fa-instagram"></i>
                <span>Instagram</span>
                <small>@tubata.india</small>
            </a>
            <a href="https://www.facebook.com/tubata.india" class="social-big facebook">
                <i class="fab fa-facebook-f"></i>
                <span>Facebook</span>
                <small>@Tubata.india</small>
            </a>
           
            <a href="https://wa.me/919211262620" 
               class="social-big whatsapp" 
               target="_blank" rel="noopener noreferrer"> 
               <i class="fab fa-whatsapp"></i>
               <span>WhatsApp</span>
               <small>Tubata</small>
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<?php
// Compact, page-specific local SEO context. Kept small so it supports search
// relevance without creating a large visible SEO block in the footer.
$seo_copy = [
    'index.php' => [
        'Related to TUBATA, Pitampura',
        'Restaurants in New Delhi, Pitampura restaurants, North Delhi restaurants, casual dining in Delhi NCR, bar in Delhi NCR, restaurants near Pitampura Metro Station.',
        'Restaurants around Pitampura: Netaji Subhash Place, Prashant Vihar, Shalimar Bagh and Wazirpur restaurants.',
        'Popular searches: restaurants in Pitampura, best restaurants in Pitampura, family restaurants in Pitampura, romantic restaurants in North Delhi, luxury restaurants in Delhi, candle light dinner in Pitampura.'
    ],
    'menu.php' => [
        'Related to TUBATA Menu, Pitampura',
        'TUBATA menu, TUBATA Pitampura menu, TUBATA New Delhi menu, restaurants in Pitampura, best restaurants in North Delhi, casual dining in Pitampura, bar and dining in Pitampura.',
        'Nearby dining: Netaji Subhash Place restaurants, Prashant Vihar restaurants, Shalimar Bagh restaurants and Wazirpur restaurants.',
        'Popular searches: TUBATA menu, restaurants near Pitampura, restaurants near Pitampura Metro Station, veg restaurants in Rohini and Pitampura, best Pan Asian restaurants in Delhi, best restaurants in Pitampura.'
    ],
    'reservations.php' => [
        'Dining & Reservations at TUBATA, Pitampura',
        'Restaurant reservations in Pitampura, table booking in North Delhi, dining reservations near Pitampura Metro Station and casual dining in Delhi NCR.',
        'For celebrations: birthday party places in Pitampura, anniversary dinner in Pitampura, romantic dinner in North Delhi and candle light dinner near Pitampura.',
        'Nearby areas: Netaji Subhash Place, Prashant Vihar, Shalimar Bagh, Wazirpur and Rohini–Pitampura.'
    ],
    'events.php' => [
        'TUBATA Events & Parties, Pitampura',
        'Private parties, birthday celebrations, corporate events and event dining at TUBATA in Pitampura, Delhi.',
        'Plan an event with curated menus, drinks, music and a party atmosphere near Pitampura Metro Station.',
        'Popular searches: party venue in Pitampura, birthday party venue in North Delhi, corporate events in Pitampura and private dining in Delhi.',
    ],
    'contact.php' => [
        'TUBATA Restaurant, Pitampura, New Delhi',
        'TUBATA contact, restaurant in Pitampura, bar in Pitampura, casual dining in North Delhi and dining near Pitampura Metro Station.',
        'Nearby locations: Netaji Subhash Place, Prashant Vihar, Shalimar Bagh, Wazirpur and Rohini.',
        'Popular searches: restaurants near Pitampura, restaurants near Pitampura Metro Station, best restaurants in North Delhi, best restaurants in Pitampura and luxury restaurant in Delhi.'
    ],
];
$seo = $seo_copy[$current_page] ?? $seo_copy['index.php'];
?>



<!-- Footer -->


<footer class="footer">
    <div class="footer-top">
        <div class="footer-container">
            <!-- Brand -->
            <div class="footer-brand">
                <h2 class="footer-logo"><img src="images/tubata-logo-gold.png" alt="TUBATA"></h2>
                <p class="footer-tagline">BOLD FLAVOURS, REFINED EXPERIENCES</p>
                <p class="footer-desc">Immerse yourself in extraordinary cuisine, crafted from the finest ingredients and inspired by the world's most vibrant culinary traditions.</p>
                <div class="footer-social">
                    <a href="https://www.instagram.com/tubata.india" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.facebook.com/Tubata.india" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://wa.me/919211262620" aria-label="WhatsApp"> <i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4>Explore</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php">Our Menu</a></li>
                    <li><a href="events.php">Events & Parties</a></li>
                    <li><a href="reservations.php">Reservations</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <!-- Hours -->
            <div class="footer-col">
                <h4>Opening Hours</h4>
                <ul class="hours-list">
                    <li><span>Mon - Sun</span><span>12:00 Noon – 02:00 AM</span></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-col">
                <h4>Visit Us</h4>
                <ul class="contact-list">
                    <li><i class="fas fa-map-marker-alt"></i> Metro Station Pitampura, Vats Market, Harsh Vihar, Pitampura, Delhi – 110034</li>
                    <li><i class="fas fa-phone"></i> <a href="tel:+919211262620">+91 92112 62620</a></li>
                    <li><i class="fas fa-phone"></i> <a href="tel:+919211262640">+91 92112 62640</a></li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:tubatadelhi@gmail.com">tubatadelhi@gmail.com</a></li>
                    <!--<li><i class="fas fa-file-invoice"></i> GST: 07AAKFL9870D1ZZ</li>
                    <li><i class="fas fa-building"></i> LOTUSLEAF HOSPITALITY LLP</li>-->
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-container">
            <p>&copy; <?php echo date('Y'); ?> TUBATA . All rights reserved.</p>
            <p>Designed by XCL Software</p>
        </div>
    </div>

    <div class="footer-seo-note" aria-label="TUBATA local search information">
    <div class="footer-container">
        <p><strong><?php echo htmlspecialchars($seo[0]); ?></strong> — <?php echo htmlspecialchars($seo[1]); ?></p>
        <p><?php echo htmlspecialchars($seo[2]); ?></p>
        <p><?php echo htmlspecialchars($seo[3]); ?></p>
    </div>
    </div>  
</footer>



<!-- Back to Top -->
<button id="backToTop" aria-label="Back to top"><i class="fas fa-chevron-up"></i></button>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="js/main.js"></script>
</body>
</html>

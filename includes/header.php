<?php
$current_page = basename($_SERVER['PHP_SELF']);

// Visitor tracking
require_once __DIR__ . '/config.php';

$visitor_id = $_COOKIE['tubata_visitor_id'] ?? '';

if (!preg_match('/^[a-f0-9]{32}$/', $visitor_id)) {
    $visitor_id = bin2hex(random_bytes(16));

    setcookie('tubata_visitor_id', $visitor_id, [
        'expires' => time() + 31536000,
        'path' => '/',
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
}

// Track page visit without blocking page rendering
register_shutdown_function(function () use ($server, $username, $password, $dbname, $visitor_id) {

    $conn = @mysqli_connect($server, $username, $password, $dbname);
    if (!$conn) return;

    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');

    if (in_array($host, ['tubata.in', 'www.tubata.in'], true)) {

       $page = $_SERVER['REQUEST_URI'] ?? '';
        $ref = 'https://' . $host . $page;
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

        $stmt = mysqli_prepare($conn, "INSERT INTO website_visits (visitor_id, page_url, referrer, ip_address, user_agent, sysdate) VALUES (?, ?, ?, ?, ?, NOW())");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sssss', $visitor_id, $page, $ref, $ip, $ua);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($conn);
});

$seo_pages=[
'index.php'=>['title'=>'TUBATA Delhi | Restaurant, Bar & Nightlife in Pitampura','description'=>'Visit TUBATA at RCube Mall near Pitampura Metro Station for dining, drinks, entertainment and celebrations in North Delhi.'],
'menu.php'=>['title'=>'TUBATA Menu | Restaurant & Bar in Pitampura, Delhi','description'=>'Explore the TUBATA food and drinks menu at RCube Mall near Pitampura Metro Station, Delhi.'],
'events.php'=>['title'=>'Events & Parties at TUBATA | Pitampura, Delhi','description'=>'Celebrate birthdays, parties, special occasions and events at TUBATA in Pitampura, Delhi near Pitampura Metro Station.'],
'gallery.php'=>['title'=>'TUBATA Gallery | Food, Restaurant & Nightlife in Pitampura','description'=>'Explore TUBATA restaurant interiors, food, drinks, celebrations and nightlife through our gallery in Pitampura, Delhi.'],
'contact.php'=>['title'=>'Contact TUBATA | Restaurant in Pitampura, Delhi','description'=>'Contact TUBATA restaurant and bar at RCube Mall, Pitampura, Delhi. Find our address, phone number, email and opening hours.'],
'reservations.php'=>['title'=>'Reserve a Table at TUBATA | Pitampura, Delhi','description'=>'Book a table at TUBATA in Pitampura, Delhi for dining, celebrations, romantic dinners, parties and special occasions.']
];

$seo=$seo_pages[$current_page]??$seo_pages['index.php'];
$seo_title=$seo['title'];
$seo_description=$seo['description'];
$canonical_url=$current_page==='index.php'?'https://tubata.in/':'https://tubata.in/'.$current_page;
$og_image='https://tubata.in/images/main.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?=htmlspecialchars($seo_title)?></title>
<meta name="google-site-verification" content="sSQ4oKSykQDC0yE2U7YOSP7EUjNRG_LMIHJYyh0G0F0"/>
<meta name="description" content="<?=htmlspecialchars($seo_description)?>">
<meta name="author" content="TUBATA Delhi">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta name="theme-color" content="#000">
<link rel="canonical" href="<?=htmlspecialchars($canonical_url)?>">

<meta property="og:type" content="website">
<meta property="og:title" content="<?=htmlspecialchars($seo_title)?>">
<meta property="og:description" content="<?=htmlspecialchars($seo_description)?>">
<meta property="og:url" content="<?=htmlspecialchars($canonical_url)?>">
<meta property="og:image" content="<?=$og_image?>">
<meta property="og:image:alt" content="TUBATA Restaurant and Bar in Pitampura Delhi">
<meta property="og:site_name" content="TUBATA Delhi">
<meta property="og:locale" content="en_IN">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?=htmlspecialchars($seo_title)?>">
<meta name="twitter:description" content="<?=htmlspecialchars($seo_description)?>">
<meta name="twitter:image" content="<?=$og_image?>">

<!-- Google Tag Manager -->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';
j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M6R5CFGB');
</script>
<!-- End Google Tag Manager -->

<script type="application/ld+json">
<?=json_encode([
"@context"=>"https://schema.org",
"@type"=>"Restaurant",
"@id"=>"https://tubata.in/#restaurant",
"name"=>"TUBATA",
"url"=>"https://tubata.in/",
"image"=>["https://tubata.in/images/main.jpg"],
"telephone"=>"+91-9211262620",
"email"=>"tubatadelhi@gmail.com",
"priceRange"=>"$$",
"servesCuisine"=>["Indian","Continental"],
"address"=>[
"@type"=>"PostalAddress",
"streetAddress"=>"TUBATA-CS-401 and CS-402, Fourth Floor, Commercial Complex, RCube Mall, Metro Station Pitampura, Vats Market, Harsh Vihar, Pitampura",
"addressLocality"=>"Delhi",
"postalCode"=>"110034",
"addressCountry"=>"IN"],
"openingHoursSpecification"=>[[
"@type"=>"OpeningHoursSpecification",
"dayOfWeek"=>["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
"opens"=>"12:00","closes"=>"02:00"]],
"hasMap"=>"https://www.google.com/maps/?cid=17701620588213377928",
"sameAs"=>["https://www.instagram.com/tubata.india/"],
"menu"=>"https://tubata.in/menu.php",
"acceptsReservations"=>true,
"description"=>"TUBATA is a restaurant, bar and nightlife destination in Pitampura, Delhi near Pitampura Metro Station, offering dining, drinks, entertainment, celebrations and special occasions."
],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)?>
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
<link rel="icon" type="image/x-icon" href="images/logo.png">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<noscript>
<iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M6R5CFGB"
height="0" width="0"
style="display:none;visibility:hidden"></iframe>
</noscript>

<div id="preloader"><div class="preloader-inner"><div class="preloader-brand" aria-label="TUBATA">
<img class="preloader-mark" src="images/tubata-brand-mark.png" alt="TUBATA logo">
<img class="preloader-wordmark" src="images/tubata-logo-gold.png" alt="TUBATA">
</div><div class="preloader-bar"><span></span></div></div></div>

<nav id="navbar" class="navbar">
<div class="nav-container">
<a href="index.php" class="nav-logo" aria-label="TUBATA Home">
<img class="nav-brand-mark" src="images/tubata-brand-mark.png" alt="TUBATA logo">
<img class="logo-image" src="images/tubata-logo-gold.png" alt="TUBATA">
</a>

<a class="nav-instagram" href="https://www.instagram.com/tubata.india/" target="_blank" rel="noopener noreferrer" aria-label="TUBATA on Instagram">
<i class="fab fa-instagram" aria-hidden="true"></i><span>Instagram</span>
</a>

<ul class="nav-links" id="navLinks">
<li><a href="index.php" class="<?=$current_page=='index.php'?'active':''?>">Home</a></li>
<li><a href="menu.php" class="<?=$current_page=='menu.php'?'active':''?>">Menu</a></li>
<li><a href="events.php" class="<?=$current_page=='events.php'?'active':''?>">Events</a></li>
<li><a href="gallery.php" class="<?=$current_page=='gallery.php'?'active':''?>">Gallery</a></li>
<li><a href="contact.php" class="<?=$current_page=='contact.php'?'active':''?>">Contact</a></li>
</ul>

<a href="reservations.php" class="nav-reserve nav-reserve-header <?=$current_page=='reservations.php'?'active':''?>">Reserve Table</a>

<button class="hamburger" id="hamburger" type="button" aria-label="Open navigation menu" aria-controls="navLinks" aria-expanded="false">
<span></span><span></span><span></span>
</button>
</div>
</nav>
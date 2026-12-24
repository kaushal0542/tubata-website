
<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
if(!isset($_SESSION['username'])){header('Location:index.php');exit;}
include('config.php');
$conn=mysqli_connect($server,$username,$password,$dbname);
if(!$conn)die('Connection Failed: '.mysqli_connect_error());
mysqli_set_charset($conn,'utf8mb4');

$fromDate=$_GET['fromdate']??date('Y-m-d');
$toDate=$_GET['todate']??date('Y-m-d');
foreach([$fromDate,$toDate] as $d){
    $dt=DateTime::createFromFormat('!Y-m-d',$d);
    if(!$dt||$dt->format('Y-m-d')!==$d)die('Invalid date format');
}

$websql="SELECT bookingdate,cust_name,cust_email,cust_mobile,no_of_guest,reservation_time,occasion,remarks,sysdate FROM web_booking WHERE bookingdate BETWEEN ? AND ? ORDER BY bookingdate DESC";
$stmt=mysqli_prepare($conn,$websql);
if(!$stmt)die('Booking query failed');
mysqli_stmt_bind_param($stmt,'ss',$fromDate,$toDate);
mysqli_stmt_execute($stmt);
$webresult=mysqli_stmt_get_result($stmt);

$websiteresult=mysqli_query($conn,"SELECT COUNT(Sno) AS visitcount FROM website_visits");
$websitecount=$websiteresult?mysqli_fetch_assoc($websiteresult):['visitcount'=>0];

$visitcustsql="SELECT r.Name,r.MobileNo FROM reservation_visit_site r WHERE NOT EXISTS(SELECT 1 FROM web_booking w WHERE w.cust_mobile=r.MobileNo) ORDER BY r.Name ASC";
$visitcusteresult=mysqli_query($conn,$visitcustsql);
$visitcustcount=$visitcusteresult?mysqli_num_rows($visitcusteresult):0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>lotusleaf - Website Booking Report</title>
<link rel="icon" href="assets/img/logo.png" type="image/png">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Inter:wght@300;400;500;600;700;800;900&family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">
<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="assets/vendor/aos/aos.css" rel="stylesheet">
<link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
<link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
<link href="assets/css/main.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>
html,body{min-height:100%;margin:0}
body{min-height:100vh;display:flex;flex-direction:column;background:#f5f5f5}
.main{flex:1;min-height:0}
.page-wrapper{width:100%;padding:12px}
.card{overflow:hidden}
.punch-header{display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:10px 14px;background:#8a5b4d;border-radius:6px 6px 0 0}
.punch-title{font-size:1.2rem;font-weight:700;color:#fff;margin:0}
.date-row{display:flex;flex-wrap:wrap;gap:8px;margin-left:auto;align-items:center}
.date-row label{color:#fff;font-size:.9rem;font-weight:600;margin:0}
.date-row input{border:none;border-radius:5px;padding:5px 10px}
.punch-table-wrap{max-height:560px;overflow:auto;padding:0 12px}
.grid-table{font-size:.85rem;min-width:1000px;margin-bottom:0;border-collapse:separate;border-spacing:0}
.grid-table thead tr,.grid-table tbody tr{height:40px}
.grid-table th,.grid-table td{white-space:nowrap;text-align:center;vertical-align:middle;height:40px;box-sizing:border-box;padding:5px 8px;line-height:20px}
.grid-table thead th{position:sticky;top:0;z-index:5;background:#212529;color:#fff}
.reservation-date{background:#198754!important;color:#fff!important;font-weight:bold}
.punch-table-wrap::-webkit-scrollbar,.visit-cust-table-wrap::-webkit-scrollbar{width:8px;height:8px}
.punch-table-wrap::-webkit-scrollbar-thumb,.visit-cust-table-wrap::-webkit-scrollbar-thumb{background:#999;border-radius:10px}
.visit-count-footer{text-align:center;padding:5px 10px;background:#f8f9fa;border-top:1px solid #ddd;color:#999;font-size:11px;font-weight:500;letter-spacing:.5px}
.footer{margin-top:auto}

/* Compact Incomplete Bookings Popup */
.visit-cust-modal .modal-dialog{max-width:450px}
.visit-cust-modal .modal-content{border:0;border-radius:8px;overflow:hidden}
.visit-cust-modal .modal-header{display:flex;align-items:center;gap:8px;background:#8a5b4d;color:#fff;padding:8px 12px}
.visit-cust-modal .modal-title{font-family:Inter,Arial,sans-serif;font-size:14px;font-weight:600}
.visit-cust-modal .modal-header .btn{font-size:12px;padding:4px 8px;white-space:nowrap}
.visit-cust-modal .modal-header .btn-close{margin:0 0 0 4px;font-size:11px;flex-shrink:0}
.visit-cust-modal .modal-body{padding:10px}
.visit-cust-table-wrap{max-height:350px;overflow:auto}
.visit-cust-table{font-size:12px;margin:0}
.visit-cust-table th,.visit-cust-table td{padding:6px;text-align:center;vertical-align:middle;line-height:20px}
.visit-cust-table thead th{position:sticky;top:0;background:#212529;color:#fff;z-index:2}
.visit-cust-modal .modal-footer{padding:7px 12px;background:#f8f9fa}
.visit-cust-modal .modal-footer span{font-size:12px}
@media(max-width:768px){
.page-wrapper{padding:6px}
.punch-header{flex-direction:column;align-items:flex-start}
.date-row{margin-left:0;width:100%}
.date-row input{width:100%}
}
@media(max-width:576px){
.visit-cust-modal .modal-dialog{max-width:95%;margin:10px auto}
}
</style>
</head>
<body class="index-page">
<?php include('include/header.php'); ?>
<main class="main">
<div class="page-wrapper">
<div class="card shadow">
<div class="punch-header">
<p class="punch-title">Website Booking Report</p>
<button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#visitCustModal">
<i class="bi bi-person-x-fill"></i> Site tour <span class="badge bg-dark"><?= $visitcustcount ?></span>
</button>
<form method="GET" class="date-row">
<label for="fromdate">From</label>
<input type="date" id="fromdate" name="fromdate" value="<?= htmlspecialchars($fromDate,ENT_QUOTES,'UTF-8') ?>" required>
<label for="todate">To</label>
<input type="date" id="todate" name="todate" value="<?= htmlspecialchars($toDate,ENT_QUOTES,'UTF-8') ?>" required>
<button type="submit" class="btn btn-danger btn-sm">Generate</button>
<a href="web_booking_report_export.php?fromdate=<?= urlencode($fromDate) ?>&amp;todate=<?= urlencode($toDate) ?>" class="btn btn-success btn-sm" title="Export Booking Report"><i class="bi bi-file-earmark-excel"></i></a>
</form>
</div>

<div class="punch-table-wrap" id="bookingTableWrap">
<table class="table table-bordered table-striped grid-table">
<thead class="table-dark">
<tr><th>S.No</th><th>Entry Date</th><th>Reservation Date</th><th>Reservation Time</th><th>Cust Name</th><th>Cust Email</th><th>Cust Mobile</th><th>No of Guests</th><th>Occasion</th><th>Remarks</th></tr>
</thead>
<tbody>
<?php $i=1;while($row=mysqli_fetch_assoc($webresult)): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= !empty($row['sysdate'])?date('d-m-Y h:i A',strtotime($row['sysdate'])):'' ?></td>
<td class="reservation-date"><?= !empty($row['bookingdate'])?date('d-m-Y',strtotime($row['bookingdate'])):'' ?></td>
<td><?= htmlspecialchars($row['reservation_time']??'',ENT_QUOTES,'UTF-8') ?></td>
<td><?= htmlspecialchars($row['cust_name']??'',ENT_QUOTES,'UTF-8') ?></td>
<td><?= htmlspecialchars($row['cust_email']??'',ENT_QUOTES,'UTF-8') ?></td>
<td><?= htmlspecialchars($row['cust_mobile']??'',ENT_QUOTES,'UTF-8') ?></td>
<td><?= htmlspecialchars((string)($row['no_of_guest']??''),ENT_QUOTES,'UTF-8') ?></td>
<td><?= htmlspecialchars($row['occasion']??'',ENT_QUOTES,'UTF-8') ?></td>
<td><?= htmlspecialchars($row['remarks']??'',ENT_QUOTES,'UTF-8') ?></td>
</tr>
<?php endwhile; ?>
<?php if($i==1): ?>
<tr><td colspan="10" class="text-center text-muted">No booking records found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
<div class="visit-count-footer">Website Visit Counts: <?= number_format((int)($websitecount['visitcount']??0)) ?></div>
</div>
</div>
</main>

<!-- Incomplete Bookings Popup -->
<div class="modal fade visit-cust-modal" id="visitCustModal" tabindex="-1" aria-labelledby="visitCustModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="visitCustModalLabel"><i class="bi bi-person-x-fill me-2"></i>Site tour</h5>
<div class="d-flex align-items-center gap-2 ms-auto">
<a href="incomplete_booking_export.php" class="btn btn-success btn-sm" title="Export to Excel"><i class="bi bi-file-earmark-excel"></i> Export</a>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
</div>
<div class="modal-body">
<div class="visit-cust-table-wrap">
<table class="table table-bordered table-striped visit-cust-table">
<thead><tr><th style="width:15%">S.No</th><th style="width:45%">Customer Name</th><th style="width:40%">Mobile Number</th></tr></thead>
<tbody>
<?php $j=1;if($visitcusteresult):while($visitrow=mysqli_fetch_assoc($visitcusteresult)): ?>
<tr>
<td><?= $j++ ?></td>
<td><?= htmlspecialchars($visitrow['Name']??'',ENT_QUOTES,'UTF-8') ?></td>
<td><?= htmlspecialchars($visitrow['MobileNo']??'',ENT_QUOTES,'UTF-8') ?></td>
</tr>
<?php endwhile;endif; ?>
<?php if($j==1): ?>
<tr><td colspan="3" class="text-center text-muted">No records found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
<div class="modal-footer">
<span class="me-auto fw-bold"><i class="bi bi-people"></i> Total Customers: <?= $visitcustcount ?></span>
<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
</div>
</div>
</div>
</div>

<footer class="footer bg-dark text-white py-3">
<div class="container text-center">
<p class="mb-0">&copy; 2026 <strong class="px-1 sitename">lotusleaf</strong> All Rights Reserved</p>
</div>
</footer>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php mysqli_stmt_close($stmt);mysqli_close($conn); ?>

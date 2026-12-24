<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: index.php");

}

include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {

    die("Connection failed: " . mysqli_connect_error());

}

$selectedDate = date('Y-m-d');

if (isset($_GET['date'])) {

    $requestedDate = $_GET['date'];

    $dateObject = DateTime::createFromFormat('!Y-m-d', $requestedDate);

    if ($dateObject && $dateObject->format('Y-m-d') === $requestedDate) {

        $selectedDate = $requestedDate;

    }

}

$FromDate = $selectedDate;

$ToDate   = $selectedDate;

$Dinningsql = "CALL GetSalePunchData('Dinning', '$selectedDate')";

$partysql   = "CALL GetSalePunchData('Party', '$selectedDate')";

$Homesql    = "CALL GetSalePunchData('HomeDelivery', '$selectedDate')";

$i=1;

$dine = []; $party = []; $home = [];

$dineDayTotal = 0; $dineMTDTotal = 0;

$partyDayTotal = 0; $partyMTDTotal = 0;

$homeDayTotal = 0; $homeMTDTotal = 0;

$dinetotalCash = 0; $partytotalCash = 0; $hometotalCash = 0;

// Dinning

$result = mysqli_query($conn, $Dinningsql);

while($row = mysqli_fetch_assoc($result)){

    $dine[] = $row;

    $dineDayTotal += $row['Amount'];

    $dineMTDTotal += $row['NetAmount'];

    if($row['Particular'] == 'CASH'){

        $dinetotalCash += $row['Amount'];

    }

}

mysqli_free_result($result);

while(mysqli_next_result($conn)){;}

// Party

$result = mysqli_query($conn, $partysql);

while($row = mysqli_fetch_assoc($result)){

    $party[] = $row;

    $partyDayTotal += $row['Amount'];

    $partyMTDTotal += $row['NetAmount'];

    if($row['Particular'] == 'CASH'){

        $partytotalCash += $row['Amount'];

    }

}

mysqli_free_result($result);

while(mysqli_next_result($conn)){;}

// Home

$result = mysqli_query($conn, $Homesql);

while($row = mysqli_fetch_assoc($result)){

    $home[] = $row;

    $homeDayTotal += $row['Amount'];

    $homeMTDTotal += $row['NetAmount'];

    if($row['Particular'] == 'CASH'){

        $hometotalCash += $row['Amount'];

    }

}

mysqli_free_result($result);

while(mysqli_next_result($conn)){;}

$maxRows = max(count($dine),count($party),count($home));

mysqli_close($conn);

$totalSale = $dineDayTotal + $partyDayTotal + $homeDayTotal;

$totalMTD  = $dineMTDTotal + $partyMTDTotal + $homeMTDTotal;

$MTD = $totalMTD;

$SaleDay = date('d', strtotime($selectedDate));

$DaySale = $MTD/$SaleDay;

$totalCash = $dinetotalCash + $partyDayTotal + $hometotalCash;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>lotusleaf</title>

    <meta name="description" content="">

    <meta name="keywords" content="">

    <link rel="icon" href="assets/img/logo.png" type="image/png">

    <link href="https\://fonts.googleapis.com" rel="preconnect">

    <link href="https\://fonts.gstatic.com" rel="preconnect" crossorigin>

    <link href="https\://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Inter:wght@300;400;500;600;700;800;900&family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <link href="assets/vendor/aos/aos.css" rel="stylesheet">

    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <link href="https\://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https\://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link href="assets/css/main.css" rel="stylesheet">

    <link href="assets/css/style.css" rel="stylesheet">

    <style>

        .header-sale th { background: #9458cd; font-size: 14px; }

        .header-date th { background: #d8dee2; font-size: 16px; }

        /* Outer card */

        .report-card {

            width: 70%;

            max-width: 1000px;

            margin: 10px auto;

        }

        /* Compact Project Summary header */
        .report-card-header {
            background: #d6a3a3;
            font-size: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 15px;
            text-align: left;
        }
        .project-summary-title { white-space: nowrap; }
        .report-card-header .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            margin-left: auto;
        }
        .date-generate-form { display: flex; align-items: center; gap: 5px; margin: 0; }
        .header-actions > a.export-btn {
            display: inline-flex; align-items: center; justify-content: center;
            flex: 0 0 auto; gap: 5px; min-width: 66px; height: 30px;
            padding: 4px 7px; border: 1px solid #16803c; border-radius: 5px;
            background: #fff; color: #16803c !important; font-size: 11px;
            font-weight: 600; text-decoration: none; white-space: nowrap;
            visibility: visible; opacity: 1;
        }
        .header-actions > a.export-btn i {
            color: #16803c !important; font-size: 15px !important;
            display: inline-block !important;
        }
        .header-actions > a.export-btn:hover { background: #eaf7ee; }

        .header-actions > a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 28px;
            width: 28px;
            height: 30px;
            text-decoration: none;
            border: 1px solid #c9d0d5;
            border-radius: 5px;
            background: #fff;
        }
        .header-actions > a i {
            color: #16803c !important;
            font-size: 17px !important;
            line-height: 1;
        }
        .date-label { font-size: 12px; font-weight: 600; margin: 0; white-space: nowrap; }
        .date-generate-form input[type="date"] {
            border: 1px solid #d7dce1; border-radius: 5px; background: #fff; color: #222;
            padding: 4px 6px; font-size: 12px; height: 30px; width: 135px; min-width: 0;
        }
        .generate-btn {
            border: 0; border-radius: 5px; background: #0785a0; color: #fff;
            font-size: 12px; font-weight: 600; padding: 5px 9px; height: 30px;
            cursor: pointer; white-space: nowrap;
        }
        .generate-btn:hover { background: #da1212; }

        /* Table */

        .mis-table {

            font-size: 14px;

            min-width: 700px;

        }

        .mis-table th,

        .mis-table td {

            padding: 6px 8px;

            vertical-align: middle;

        }

        /* Responsive layout */
        @media (max-width: 768px) {
            .report-card { width: 100%; }
            .report-card-header { font-size: 16px; padding: 9px 10px; gap: 6px; }
            .report-card-header .header-actions { gap: 5px; flex-shrink: 0; }
            .date-generate-form { gap: 4px; flex-wrap: nowrap; }
            .date-generate-form input[type="date"] { width: 125px; font-size: 11px; padding: 4px; }
            .generate-btn { font-size: 11px; padding: 5px 7px; }
            .mis-table { font-size: 12px; }
            .mis-table th, .mis-table td { padding: 4px 5px; }
        }
        @media (max-width: 360px) {
            .report-card-header { flex-wrap: wrap; }
            .report-card-header .header-actions { width: 100%; margin-left: 0; justify-content: flex-end; }
        }
        @media (max-width: 480px) {
            .report-card-header { font-size: 13px; padding: 8px; gap: 4px; }
            .report-card-header .header-actions { gap: 4px; flex-shrink: 0; }
            .date-label { font-size: 10px; }
            .date-generate-form input[type="date"] { width: 108px; font-size: 10px; }
            .generate-btn { height: 28px; font-size: 10px; padding: 4px 6px; }
            .header-actions a i { font-size: 16px !important; }
            .mis-table { font-size: 11px; }
        }
    </style>

</head>

<body class="index-page">

<?php include("include/header.php"); ?>

<main class="main">

    <div class="card shadow report-card">

        <div class="card shadow">

            <!-- Header -->

            <div class="report-card-header">
                <span class="project-summary-title">PROJECT SUMMARY</span>
                <div class="header-actions">
                    <form method="get" action="" class="date-generate-form">
                        <label for="reportDate" class="date-label">Date</label>
                        <input type="date" id="reportDate" name="date"
                               value="<?= htmlspecialchars($selectedDate, ENT_QUOTES, 'UTF-8'); ?>"
                               max="<?= date('Y-m-d'); ?>" required>
                        <button type="submit" class="generate-btn">Generate</button>
                    </form>
                    <a class="export-btn"
                       href="mis_report_export.php?Date=<?= urlencode($selectedDate); ?>"
                       title="Export to Excel" aria-label="Export to Excel">
                        <i class="fa-solid fa-file-excel" aria-hidden="true"></i>
                        <span>Export</span>
                    </a>
                </div>
            </div>

            <div class="card-body p-0">

                <!-- Responsive Table -->

                <div class="table-responsive">

                    <table class="table table-bordered text-center mis-table mb-0">

                        <tr>

                            <th colspan="3" style="background:#0785a0;">DINE IN</th>

                            <th colspan="3">PARTY</th>

                            <th colspan="3" style="background:#d6a3a3;">HOME DELIVERY</th>

                        </tr>

                        <tr class="header-sale">

                            <th>PARTICULAR</th><th>DAY SALE</th><th>MTD</th>

                            <th>PARTICULAR</th><th>DAY SALE</th><th>MTD</th>

                            <th>PARTICULAR</th><th>DAY SALE</th><th>MTD</th>

                        </tr>

                        <?php for($i = 0; $i < $maxRows; $i++): ?>

                        <tr>

                            <td style="background:#bcdcf5;font-weight:bold;"><?= $dine[$i]['Particular']  ?? '' ?></td>

                            <td style="background:#bcdcf5;"><?= $dine[$i]['Amount']     ?? '' ?></td>

                            <td style="background:#bcdcf5;"><?= $dine[$i]['NetAmount']  ?? '' ?></td>

                            <td style="background:#90e86a;font-weight:bold;"><?= $party[$i]['Particular'] ?? '' ?></td>

                            <td style="background:#90e86a;"><?= $party[$i]['Amount']    ?? '' ?></td>

                            <td style="background:#90e86a;"><?= $party[$i]['NetAmount'] ?? '' ?></td>

                            <td style="background:#b9a4f0;font-weight:bold;"><?= $home[$i]['Particular']  ?? '' ?></td>

                            <td style="background:#b9a4f0;"><?= $home[$i]['Amount']     ?? '' ?></td>

                            <td style="background:#b9a4f0;"><?= $home[$i]['NetAmount']  ?? '' ?></td>

                        </tr>

                        <?php endfor; ?>

                        <tr>

                            <td style="background:#bcdcf5;" colspan="3"></td>

                            <td style="background:#90e86a;" colspan="3"></td>

                            <td style="background:#b9a4f0;" colspan="3"></td>

                        </tr>

                        <tr style="font-weight:bold;font-size:15px;">

                            <td style="background:#bcdcf5;">TOTAL</td>

                            <td style="background:#bcdcf5;"><?= number_format($dineDayTotal) ?></td>

                            <td style="background:#bcdcf5;"><?= number_format($dineMTDTotal) ?></td>

                            <td style="background:#90e86a;">TOTAL</td>

                            <td style="background:#90e86a;"><?= number_format($partyDayTotal) ?></td>

                            <td style="background:#90e86a;"><?= number_format($partyMTDTotal) ?></td>

                            <td style="background:#b9a4f0;">TOTAL</td>

                            <td style="background:#b9a4f0;"><?= number_format($homeDayTotal) ?></td>

                            <td style="background:#b9a4f0;"><?= number_format($homeMTDTotal) ?></td>

                        </tr>

                        <tr style="font-weight:bold;font-size:15px;">

                            <td style="background:#d6a3a3;">DINE IN</td>

                            <td style="background:#d6a3a3;">FOOD</td>

                            <td style="background:#d6a3a3;">LIQUOR</td>

                            <td>PARTY</td><td>FOOD</td><td>LIQUOR</td>

                            <td style="background:#b9a4f0;" colspan="3"></td>

                        </tr>

                        <tr>

                            <td style="background:#bcdcf5;" colspan="3"></td>

                            <td style="background:#90e86a;" colspan="3"></td>

                            <td style="background:#b9a4f0;" colspan="3"></td>

                        </tr>

                        <tr style="font-weight:bold;font-size:15px;">

                            <td colspan="3" style="background:#58abea;">TOTAL SALE</td>

                            <td colspan="6" style="background:#d6a3a3;"><?= number_format($totalSale) ?></td>

                        </tr>

                        <tr style="font-weight:bold;font-size:15px;">

                            <td colspan="3" style="background:#58abea;">TOTAL MTD</td>

                            <td colspan="6" style="background:#d6a3a3;"><?= number_format($MTD) ?></td>

                        </tr>

                        <tr style="font-weight:bold;font-size:15px;">

                            <td colspan="3" style="background:#58abea;">DAILY AVERAGE SALE</td>

                            <td colspan="6" style="background:#d6a3a3;"><?= number_format($DaySale) ?></td>

                        </tr>

                        <tr style="font-weight:bold;font-size:15px;">

                            <td colspan="3" style="background:#58abea;">TOTAL CASH RECEIVED</td>

                            <td colspan="6" style="background:#d6a3a3;"><?= number_format($totalCash) ?></td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</main>

<footer class="footer bg-dark text-white py-3">

    <div class="container text-center">

        <p class="mb-0">&copy; 2026 <strong class="px-1 sitename">lotusleaf</strong> All Rights Reserved</p>

    </div>

</footer>

<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">

    <i class="bi bi-arrow-up-short"></i>

</a>

<div id="preloader"></div>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="assets/vendor/php-email-form/validate.js"></script>

<script src="assets/vendor/aos/aos.js"></script>

<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>

<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<script src="https\://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/main.js"></script>

</body>

</html>

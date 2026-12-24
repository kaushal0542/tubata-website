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

$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$FromDate = $selectedDate;
$ToDate   = $selectedDate;

$LunchSql = "
SELECT
    am.Particular,
    IFNULL(sp.Amount,0) AS Amount,

(
    SELECT IFNULL(SUM(sp2.Amount),0)
    FROM sale_punch sp2
    WHERE sp2.Particulars = am.Particular
    AND sp2.Type='Lunch'
    AND DATE(sp2.CreatedDate) >= DATE_FORMAT('$selectedDate','%Y-%m-01')
    AND DATE(sp2.CreatedDate) <= '$selectedDate'
) AS NetAmount

FROM vW_Particular_Master am

LEFT JOIN sale_punch sp
ON sp.Particulars=am.Particular
AND sp.Type='Lunch'
AND DATE(sp.CreatedDate)='$selectedDate'

WHERE am.Lunch=1

ORDER BY
CASE
    WHEN am.Particular='CASH' THEN 1
    WHEN am.Particular='CREDIT CARD' THEN 2
    ELSE 3
END,
am.Particular ASC
";


$lunch = [];

$lunchDayTotal = 0;
$lunchMTDTotal = 0;
$totalCash = 0;


$result = mysqli_query($conn, $LunchSql);

while ($row = mysqli_fetch_assoc($result)) {

    $lunch[] = $row;

    $lunchDayTotal += $row['Amount'];

    $lunchMTDTotal += $row['NetAmount'];

    if ($row['Particular'] == 'CASH') {

        $totalCash += $row['Amount'];

    }
}

$maxRows = count($lunch);

$totalSale = $lunchDayTotal;

$MTD = $lunchMTDTotal;

$SaleDay = max((int)date('d', strtotime($selectedDate)),1);

$DaySale = $MTD / $SaleDay;

mysqli_close($conn);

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
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Inter:wght@300;400;500;600;700;800;900&family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        .header-sale th { background: #cdcd58; font-size: 14px; }
        .header-date th { background: #cda5bb; font-size: 16px; }

        /* Date scroller */
        .date-scroll-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px 8px;
            gap: 6px;
        }
        .date-scroll {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            flex: 1;
            max-width: 500px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .date-scroll::-webkit-scrollbar { display: none; }
        .date-box {
            min-width: 72px;
            padding: 8px 6px;
            margin: 4px;
            text-align: center;
            background: #f1f1f1;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            color: #000;
            font-size: 13px;
            white-space: nowrap;
        }
        .date-box:hover { background: #58abea; color: white; }
        .active-date    { background: #ff9800; color: white; }
        .scroll-btn {
            background: #333;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
            flex-shrink: 0;
        }

        /* Outer card */
        .report-card {
            width: 50%;
            max-width: 700px;
            margin: 10px auto;
        }

        /* Card header */
        .report-card-header {
            background: #d6a3a3;
            font-size: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 12px 15px;
            flex-wrap: wrap;
            gap: 8px;
            text-align: center;
        }
        .report-card-header .header-actions {
            position: absolute;
            right: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header-date-text {
            border: none;
            background: transparent;
            font-weight: bold;
            font-size: 13px;
            max-width: 85px;
        }

        /* Table */
        .mis-table {
            font-size: 14px;
            min-width: 360px;
        }
        .mis-table th,
        .mis-table td {
            padding: 6px 8px;
            vertical-align: middle;
        }

        /* Breakpoints */
        @media (max-width: 360px) {
            .report-card { width: 100%; }
            .report-card-header { font-size: 16px; padding: 10px; }
            .report-card-header .header-actions { position: static; }
            .mis-table { font-size: 12px; }
            .mis-table th, .mis-table td { padding: 4px 5px; }
            .date-box { min-width: 60px; font-size: 11px; padding: 6px 4px; }
        }
        @media (max-width: 260px) {
            .report-card-header { font-size: 14px; }
            .mis-table { font-size: 11px; }
        }
    </style>

    <script>
        function scrollDates(direction) {
            document.getElementById("dateScroll").scrollLeft += direction * 200;
        }
        window.onload = function () {
            var c = document.getElementById("dateScroll");
            c.scrollLeft = c.scrollWidth;
        };
    </script>
</head>
<body class="index-page">

<?php include("include/header.php"); ?>

<main class="main">
    <div class="card shadow report-card">
        <div class="card shadow">

            <!-- Header -->
            <div class="report-card-header">
                LUNCH SUMMARY
                <div class="header-actions">
                    <input type="text"
                           value="<?= date('d-M-Y (l)', strtotime($selectedDate)); ?>"
                           readonly class="header-date-text">
                    <a href="lunch_report_export.php?Date=<?= $selectedDate; ?>" title="Export to Excel">
                        <i class="fa-solid fa-file-excel" style="color:green;font-size:20px;cursor:pointer;"></i>
                    </a>
                </div>
            </div>

            <div class="card-body p-0">

                <!-- Date Scroller -->
                <div class="date-scroll-wrapper">
                    <button class="scroll-btn" onclick="scrollDates(-1)">&#10094;</button>
                    <div class="date-scroll" id="dateScroll">
                        <?php
                        $today = date('Y-m-d');
                        for ($i = -30; $i <= 0; $i++) {
                            $date   = date('Y-m-d', strtotime($today . " $i days"));
                            $day    = date('j M', strtotime($date));
                            $active = ($date == $selectedDate) ? "active-date" : "";
                        ?>
                        <a href="?date=<?= $date; ?>" class="date-box <?= $active; ?>"><?= $day; ?></a>
                        <?php } ?>
                    </div>
                    <button class="scroll-btn" onclick="scrollDates(1)">&#10095;</button>
                </div>

                <!-- Responsive Table -->
                <div class="table-responsive">
                    <table class="table table-bordered text-center mis-table mb-0">
                        <tr>
                            <th colspan="2" style="background:#0785a0;">DINE IN</th>
                            <th style="background:#0785a0;">H.D</th>
                           
                        </tr>
                       

                       <?php for($i = 0; $i < $maxRows; $i++): ?>
                        <tr>
                            <td style="background:#cdcd58;font-weight:bold;"><?= $lunch[$i]['Particular']  ?? '' ?></td>
                            <td style="background:#bcdcf5;"><?= $lunch[$i]['Amount']  ?? '' ?></td>
                            <td style="background:#bcdcf5;"><?= $lunch[$i]['NetAmount']  ?? '' ?></td>
                           
                        </tr>
                        <?php endfor; ?>

                        <tr>
                            <td style="background:#bcdcf5;" colspan="3"></td>
                          
                        </tr>
                        <tr style="font-weight:bold;font-size:15px;">
                            <td style="background:#bcf5cc;">TOTAL</td>
                            <td style="background:#bcf5cc;"><?= number_format($totalSale) ?></td>
                            <td style="background:#bcf5cc;"><?= number_format($MTD) ?></td>
                            
                        </tr>
                       
                        <tr>
                            <td style="background:#bcdcf5;" colspan="3"></td>
                        </tr>

                        <tr style="font-weight:bold;font-size:15px;">
                            <td  style="background:#58abea;">TOTAL ADV</td>
                            <td colspan="2" style="background:#d6a3a3;"><?= number_format($totalSale) ?></td>
                        </tr>
                        <tr style="font-weight:bold;font-size:15px;">
                            <td style="background:#58abea;">TOTAL ADV PAYMENT</td>
                            <td colspan="2" style="background:#d6a3a3;"><?= number_format($MTD) ?></td>
                        </tr>
                        <tr style="font-weight:bold;font-size:15px;">
                            <td style="background:#58abea;">RESTIMATE</td>
                            <td colspan="2" style="background:#d6a3a3;"><?= number_format($DaySale) ?></td>
                        </tr>
                        
                    </table>
                </div>

            </div>
        </div>
    </div>
</main>

<footer class="footer bg-dark text-white py-3">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 <strong class="px-1 sitename">lotusleaf</strong> All Rights Reserved</p>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>

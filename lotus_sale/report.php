<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

function validDate($date) {
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$FromDate = $_POST['FromDate'] ?? date('Y-m-01');
$ToDate   = $_POST['ToDate'] ?? date('Y-m-d');

if (!validDate($FromDate)) {
    $FromDate = date('Y-m-01');
}
if (!validDate($ToDate)) {
    $ToDate = date('Y-m-d');
}

$diningMethods = [];
$partyMethods = [];
$daily = [];
$diningMtd = [];
$partyMtd = [];
$errorMessage = '';

if ($FromDate > $ToDate) {
    $errorMessage = 'From Date cannot be later than To Date.';
}

/* Fetch payment columns dynamically from Particulars */
if ($errorMessage === '') {
    $sqlMethods = "
        SELECT DISTINCT
            LOWER(TRIM(Type)) AS SaleType,
            UPPER(TRIM(Particulars)) AS PaymentMethod
        FROM sale_punch
        WHERE Entrydate >= ?
          AND Entrydate < DATE_ADD(?, INTERVAL 1 DAY)
          AND Particulars IS NOT NULL
          AND TRIM(Particulars) <> ''
          AND LOWER(TRIM(Type)) IN ('dinning', 'dining', 'party')
        ORDER BY PaymentMethod ASC
    ";

    $stmtMethods = mysqli_prepare($conn, $sqlMethods);

    if (!$stmtMethods) {
        $errorMessage = 'Unable to prepare payment method query.';
    } else {
        mysqli_stmt_bind_param($stmtMethods, "ss", $FromDate, $ToDate);

        if (mysqli_stmt_execute($stmtMethods)) {
            $resultMethods = mysqli_stmt_get_result($stmtMethods);

            while ($row = mysqli_fetch_assoc($resultMethods)) {
                $type = strtolower(trim($row['SaleType'] ?? ''));
                $method = trim($row['PaymentMethod'] ?? '');

                if ($method === '') {
                    continue;
                }

                if ($type === 'dinning' || $type === 'dining') {
                    if (!in_array($method, $diningMethods, true)) {
                        $diningMethods[] = $method;
                    }
                } elseif ($type === 'party') {
                    if (!in_array($method, $partyMethods, true)) {
                        $partyMethods[] = $method;
                    }
                }
            }
        } else {
            $errorMessage = 'Unable to fetch payment methods.';
        }

        mysqli_stmt_close($stmtMethods);
    }
}

/* Initialize MTD totals for each payment method */
foreach ($diningMethods as $method) {
    $diningMtd[$method] = 0;
}

foreach ($partyMethods as $method) {
    $partyMtd[$method] = 0;
}

$allMethods = array_merge($diningMethods, $partyMethods);

/* Fetch sales grouped by date, type and payment method */
if ($errorMessage === '') {
    $sql = "
        SELECT
            DATE(Entrydate) AS SaleDate,
            LOWER(TRIM(Type)) AS SaleType,
            UPPER(TRIM(Particulars)) AS PaymentMethod,
            SUM(COALESCE(Amount, 0)) AS SaleAmount
        FROM sale_punch
        WHERE Entrydate >= ?
          AND Entrydate < DATE_ADD(?, INTERVAL 1 DAY)
          AND LOWER(TRIM(Type)) IN ('dinning', 'dining', 'party')
        GROUP BY
            DATE(Entrydate),
            LOWER(TRIM(Type)),
            UPPER(TRIM(Particulars))
        ORDER BY DATE(Entrydate) ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        $errorMessage = 'Unable to prepare sales report query.';
    } else {
        mysqli_stmt_bind_param($stmt, "ss", $FromDate, $ToDate);

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            while ($row = mysqli_fetch_assoc($result)) {
                $date = $row['SaleDate'];
                $type = strtolower(trim($row['SaleType'] ?? ''));
                $method = trim($row['PaymentMethod'] ?? '');
                $amount = (float)$row['SaleAmount'];

                if (!isset($daily[$date])) {
                    $daily[$date] = [];
                    foreach ($allMethods as $payment) {
                        $daily[$date][$payment] = 0;
                    }
                }

                if (
                    ($type === 'dinning' || $type === 'dining') &&
                    in_array($method, $diningMethods, true)
                ) {
                    $daily[$date][$method] += $amount;
                    $diningMtd[$method] += $amount;
                } elseif (
                    $type === 'party' &&
                    in_array($method, $partyMethods, true)
                ) {
                    $daily[$date][$method] += $amount;
                    $partyMtd[$method] += $amount;
                }
            }
        } else {
            $errorMessage = 'Unable to generate sales report.';
        }

        mysqli_stmt_close($stmt);
    }
}

/* Include dates with zero sales */
if ($errorMessage === '') {
    $period = new DatePeriod(
        new DateTime($FromDate),
        new DateInterval('P1D'),
        (new DateTime($ToDate))->modify('+1 day')
    );

    foreach ($period as $day) {
        $date = $day->format('Y-m-d');

        if (!isset($daily[$date])) {
            $daily[$date] = [];
        }

        foreach ($allMethods as $method) {
            if (!isset($daily[$date][$method])) {
                $daily[$date][$method] = 0;
            }
        }
    }

    ksort($daily);
}

foreach ($diningMethods as $method) {
    if (strtoupper(trim($method)) === 'CASH') {
        $diningCashMtd += $diningMtd[$method] ?? 0;
    }
}

$saleMtdTotal = array_sum($diningMtd) + array_sum($partyMtd);
// Cash Sale = Dining CASH + all Party sales
$cashSaleMtd = $diningCashMtd + array_sum($partyMtd);

$exportUrl = 'report_export.php?' . http_build_query([
    'FromDate' => $FromDate,
    'ToDate'   => $ToDate
]);

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lotusleaf | Sale Report</title>

    <link rel="icon" href="assets/img/logo.png" type="image/png">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --lotusleaf-brown: #633416;
            --lotusleaf-dark: #3b2417;
            --lotusleaf-gold: #c58b4d;
            --dining-header: #704522;
            --party-header: #a66b30;
            --column-header: #f0e5d6;
            --report-border: #dfd2c2;
            --report-text: #38291f;
            --page-bg: #f3f5f8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--page-bg);
            color: var(--report-text);
            font-family: 'Inter', Arial, sans-serif;
        }

        .report-wrap {
            width: calc(100% - 30px);
            max-width: 1600px;
            margin: 22px auto;
            background: #fff;
            border: 1px solid var(--report-border);
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(25, 40, 55, .09);
            overflow: hidden;
            font-family: 'Inter', Arial, sans-serif;
        }

        .report-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: nowrap;
            padding: 15px 20px;
            background: linear-gradient(110deg, #fff 0%, #faf5ee 100%);
            border-bottom: 1px solid #e4d4c2;
        }

        .report-title {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 0 0 auto;
            min-width: 205px;
        }

        .report-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4e5d2;
            color: #633416;
            border: 1px solid #e8cfad;
            border-radius: 9px;
            font-size: 20px;
        }

        .report-title h1 {
            margin: 0;
            font-family: 'Manrope', Arial, sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.5px;
            white-space: nowrap;
            color: #452817;
        }

        .report-title p {
            margin: 4px 0 0;
            color: #86715c;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
        }

        .filters {
            display: flex;
            align-items: flex-end;
            justify-content: flex-end;
            flex-wrap: nowrap;
            gap: 10px;
            flex: 1 1 auto;
            min-width: 0;
            margin: 0;
        }

        .date-field {
            flex: 0 1 175px;
            min-width: 135px;
        }

        .date-field label {
            display: block;
            margin-bottom: 5px;
            color: #704522;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .date-field input {
            display: block;
            width: 100%;
            height: 38px;
            padding: 6px 9px;
            border: 1px solid #d8c5ae;
            border-radius: 7px;
            background: #fffdf9;
            color: #493021;
            font-size: 13px;
            font-weight: 500;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .date-field input:hover { border-color: #b88a59; }

        .date-field input:focus {
            border-color: #986633;
            box-shadow: 0 0 0 3px rgba(152, 102, 51, .12);
        }

        .btn-generate, .btn-export {
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0 13px;
            border: 0;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            text-decoration: none;
            cursor: pointer;
            flex: 0 0 auto;
            box-shadow: none;
            transition: background .2s, transform .2s;
        }

        .btn-generate {
            background: #633416;
            color: #fff;
        }

        .btn-generate:hover {
            background: #432515;
            color: #fff;
        }

        .btn-export {
            background: #16794e;
            color: #fff;
        }

        .btn-export:hover {
            background: #105e3b;
            color: #fff;
        }

        .table-scroll {
            width: 100%;
            height: 560px;
            overflow: auto;
            position: relative;
            border-top: 1px solid var(--report-border);
            -webkit-overflow-scrolling: touch;
            scrollbar-color: #b79a79 #f3e9dd;
            scrollbar-width: thin;
        }

        .excel-table {
            width: 100%;
            min-width: 1200px;
            border-collapse: separate;
            border-spacing: 0;
            font-family: 'Inter', Arial, sans-serif;
            font-size: 12px;
            margin: 0;
        }

        .excel-table th, .excel-table td {
            padding: 12px 11px;
            border-right: 1px solid #e5ddd3;
            border-bottom: 1px solid #e5ddd3;
            white-space: nowrap;
        }

        .excel-table thead th {
            position: sticky;
            text-align: center;
            font-weight: 700;
        }

        .excel-table thead tr:first-child th {
            top: 0;
            z-index: 5;
            height: 44px;
            color: #fff;
        }

        .excel-table thead tr:first-child th:first-child {
            background: #493021;
            border-color: #654630;
        }

        .excel-table .group-dining {
            background: linear-gradient(135deg, #704522, #57351b);
            color: #fff8ee;
            font-family: 'Manrope', Arial, sans-serif;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .7px;
            border-color: #8b6746;
        }

        .excel-table .group-party {
            background: linear-gradient(135deg, #ad773e, #875321);
            color: #fff;
            font-family: 'Manrope', Arial, sans-serif;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .7px;
            border-color: #c18d54;
        }

        .excel-table thead tr.column-heading th {
            top: 44px;
            z-index: 4;
            height: 43px;
            background: var(--column-header);
            color: #493021;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .1px;
            border-color: #d8c7b3;
            border-bottom: 2px solid #b78b5c;
        }

        .excel-table tbody td {
            height: 42px;
            text-align: right;
            font-variant-numeric: tabular-nums;
            background: #fff;
            color: #34291f;
        }

        .excel-table tbody tr:nth-child(even) td { background: #faf6f0; }
        .excel-table tbody tr:hover td { background: #fff0db; }

        .excel-table tbody td:nth-child(1),
        .excel-table tbody td:nth-child(2) {
            text-align: center;
        }

        .excel-table tbody td:nth-child(3) {
            background: #f8ecdc;
            color: #633416;
            font-weight: 800;
        }

        /* Highlight the Cash Sale column separately */
        .excel-table tbody td:nth-child(4) {
            background: #edf4e8;
            color: #245b35;
            font-weight: 800;
        }

        .excel-table tbody tr:nth-child(even) td:nth-child(4) {
            background: #e3efdc;
        }

        .excel-table tfoot th, .excel-table tfoot td {
            position: sticky;
            bottom: 0;
            z-index: 6;
            height: 47px;
            padding: 13px 11px;
            background: #ead5b9;
            color: #452817;
            border-top: 3px solid #8d5b30;
            border-right-color: #d2b594;
            font-weight: 800;
            white-space: nowrap;
        }

        /* Keep both footer rows visible without overlapping each other. */
        .excel-table tfoot tr.sale-mtd-row th,
        .excel-table tfoot tr.sale-mtd-row td {
            position: sticky;
            bottom: 0;
            z-index: 7;
            background: #ead5b9;
            color: #452817;
        }

       
        .excel-table tfoot td {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .excel-table tfoot th { text-align: center; }

      
        .mobile-hint {
            display: none;
            padding: 10px 14px;
            color: #60451e;
            background: #fff8e9;
            border-bottom: 1px solid #ecd9b6;
            font-size: 12px;
        }

        .report-footer {
            padding: 13px 20px;
            background: #faf7f2;
            color: #806b58;
            font-size: 12px;
            border-top: 1px solid var(--report-border);
        }

        @media (max-width: 1200px) and (min-width: 768px) {
            .report-top { gap: 10px; padding: 13px; }
            .report-title { min-width: auto; }
            .report-title p { display: none; }
            .report-title h1 { font-size: 20px; }
            .report-icon { width: 36px; height: 36px; font-size: 18px; }
            .filters { gap: 8px; }
            .date-field { flex-basis: 145px; min-width: 115px; }
            .btn-generate, .btn-export { padding: 0 9px; font-size: 11px; }
        }

        @media (max-width: 767px) {
            .report-wrap {
                width: calc(100% - 12px);
                margin: 8px auto;
                border-radius: 8px;
            }

            .report-top {
                align-items: stretch;
                flex-direction: column;
                gap: 14px;
                padding: 14px;
            }

            .report-title { min-width: 0; }
            .report-title h1 { font-size: 21px; }
            .report-title p { display: block; font-size: 11px; }

            .filters {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 10px;
                width: 100%;
            }

            .date-field { min-width: 0; width: 100%; }
            .date-field input { min-width: 0; width: 100%; height: 38px; font-size: 12px; }

            .btn-generate { width: 100%; grid-column: 1; }
            .btn-export { width: 100%; grid-column: 2; }

            .table-scroll { height: 560px; }
            .excel-table { min-width: 1200px; font-size: 12px; }
            .excel-table th, .excel-table td { padding: 11px 9px; }
            .excel-table thead tr.column-heading th { font-size: 11px; }
            .excel-table .group-dining, .excel-table .group-party { font-size: 13px; }

            .mobile-hint { display: block; }
            .report-footer { padding: 12px 15px; }
        }
    </style>
</head>

<body>

<?php include("include/header.php"); ?>

<main class="main">
    <div class="report-wrap">

        <div class="report-top">
            <div class="report-title">
                <div class="report-icon">
                    <i class="bi bi-bar-chart-line"></i>
                </div>
                <div>
                    <h1>Sale Report</h1>
                    <p>Sales Payment Summary</p>
                </div>
            </div>

            <form method="post" action="" class="filters">
                <div class="date-field">
                    <label for="FromDate">From Date</label>
                    <input type="date" id="FromDate" name="FromDate"
                           value="<?= e($FromDate); ?>" required>
                </div>

                <div class="date-field">
                    <label for="ToDate">To Date</label>
                    <input type="date" id="ToDate" name="ToDate"
                           value="<?= e($ToDate); ?>" required>
                </div>

                <button type="submit" class="btn-generate">
                    <i class="bi bi-search"></i> Generate
                </button>

                <a href="<?= e($exportUrl); ?>" class="btn-export">
                    <i class="bi bi-file-earmark-excel"></i> Export
                </a>
            </form>
        </div>

        <?php if ($errorMessage !== ''): ?>
            <div class="alert alert-danger m-3">
                <?= e($errorMessage); ?>
            </div>
        <?php else: ?>

            <div class="mobile-hint">
                <i class="bi bi-arrow-left-right"></i>
                Swipe horizontally to view all payment columns.
            </div>

            <div class="table-scroll">
                <table class="excel-table">
                    <thead>
                        <tr>
                            <th colspan="4"></th>

                            <?php if (count($diningMethods) > 0): ?>
                                <th colspan="<?= count($diningMethods); ?>"
                                    class="group-dining">Dining</th>
                            <?php endif; ?>

                            <?php if (count($partyMethods) > 0): ?>
                                <th colspan="<?= count($partyMethods); ?>"
                                    class="group-party">Party</th>
                            <?php endif; ?>
                        </tr>

                        <tr class="column-heading">
                            <th>SNo</th>
                            <th>Date</th>
                            <th>Total Sale</th>
                            <th>Cash Sale</th>

                            <?php foreach ($diningMethods as $method): ?>
                                <th><?= e($method); ?></th>
                            <?php endforeach; ?>
                            <?php foreach ($partyMethods as $index => $method): ?>
                                <th><?= 'Party' . ($index + 1); ?></th>
                            <?php endforeach; ?>

                           
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($daily) > 0): ?>
                            <?php
                            $serial = 1;
                            foreach ($daily as $date => $values):
                                $dayTotal = 0;
                                foreach ($allMethods as $method) {
                                    $dayTotal += $values[$method] ?? 0;
                                }
                            ?>
                                <tr>
                                    <td><?= $serial++; ?></td>
                                    <td><?= date('d-M-y', strtotime($date)); ?></td>
                                    <td><?= number_format($dayTotal, 0); ?></td>
                                    <?php
                                    $dailyDiningCash = 0;
                                    foreach ($diningMethods as $paymentMethod) {
                                        if (strtoupper(trim($paymentMethod)) === 'CASH') {
                                            $dailyDiningCash += $values[$paymentMethod] ?? 0;
                                        }
                                    }
                                    $dailyPartySale = 0;
                                    foreach ($partyMethods as $paymentMethod) {
                                        $dailyPartySale += $values[$paymentMethod] ?? 0;
                                    }
                                    ?>
                                    <td><?= number_format($dailyDiningCash + $dailyPartySale, 0); ?></td>

                                    <?php foreach ($diningMethods as $method): ?>
                                        <td><?= number_format($values[$method] ?? 0, 0); ?></td>
                                    <?php endforeach; ?>

                                    <?php foreach ($partyMethods as $method): ?>
                                        <td><?= number_format($values[$method] ?? 0, 0); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= 4 + count($allMethods); ?>"
                                    style="text-align:center;">
                                    No sales records found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                    <tfoot>
                        <!-- Sale MTD row: all payment totals -->
                        <tr class="sale-mtd-row">
                            <th colspan="2">Sale MTD</th>
                            <th><?= number_format($saleMtdTotal, 0); ?></th>
                            <td><?= number_format($cashSaleMtd, 0); ?></td>

                            <?php foreach ($diningMethods as $method): ?>
                                <td><?= number_format($diningMtd[$method] ?? 0, 0); ?></td>
                            <?php endforeach; ?>

                            <?php foreach ($partyMethods as $method): ?>
                                <td><?= number_format($partyMtd[$method] ?? 0, 0); ?></td>
                            <?php endforeach; ?>
                        </tr>

                       
                        
                    </tfoot>
                </table>
            </div>

            <div class="report-footer">
                <i class="bi bi-info-circle"></i>
                Daily sales and Sale MTD are calculated from the Amount
                field for the selected date range.
            </div>

        <?php endif; ?>
    </div>
</main>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>

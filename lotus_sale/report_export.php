<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

include 'config.php';
$conn = mysqli_connect($server, $username, $password, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Database connection failed.');
}
mysqli_set_charset($conn, 'utf8mb4');

function exportValidDate($date) {
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}
function exportCell($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$FromDate = $_GET['FromDate'] ?? date('Y-m-01');
$ToDate = $_GET['ToDate'] ?? date('Y-m-d');
if (!exportValidDate($FromDate)) $FromDate = date('Y-m-01');
if (!exportValidDate($ToDate)) $ToDate = date('Y-m-d');
if ($FromDate > $ToDate) {
    mysqli_close($conn);
    http_response_code(400);
    exit('From Date cannot be later than To Date.');
}

$diningMethods = [];
$partyMethods = [];
$daily = [];
$diningMtd = [];
$partyMtd = [];
$allMethods = [];

$sqlMethods = "
    SELECT DISTINCT LOWER(TRIM(Type)) AS SaleType,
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
    mysqli_close($conn);
    http_response_code(500);
    exit('Unable to prepare payment method query.');
}
mysqli_stmt_bind_param($stmtMethods, 'ss', $FromDate, $ToDate);
if (!mysqli_stmt_execute($stmtMethods)) {
    mysqli_stmt_close($stmtMethods);
    mysqli_close($conn);
    http_response_code(500);
    exit('Unable to fetch payment methods.');
}
$resultMethods = mysqli_stmt_get_result($stmtMethods);
while ($row = mysqli_fetch_assoc($resultMethods)) {
    $type = strtolower(trim($row['SaleType'] ?? ''));
    $method = trim($row['PaymentMethod'] ?? '');
    if ($method === '') continue;
    if ($type === 'dinning' || $type === 'dining') {
        if (!in_array($method, $diningMethods, true)) $diningMethods[] = $method;
    } elseif ($type === 'party') {
        if (!in_array($method, $partyMethods, true)) $partyMethods[] = $method;
    }
}
mysqli_stmt_close($stmtMethods);

foreach ($diningMethods as $method) $diningMtd[$method] = 0;
foreach ($partyMethods as $method) $partyMtd[$method] = 0;
$allMethods = array_merge($diningMethods, $partyMethods);

$sql = "
    SELECT DATE(Entrydate) AS SaleDate,
           LOWER(TRIM(Type)) AS SaleType,
           UPPER(TRIM(Particulars)) AS PaymentMethod,
           SUM(COALESCE(Amount, 0)) AS SaleAmount
    FROM sale_punch
    WHERE Entrydate >= ?
      AND Entrydate < DATE_ADD(?, INTERVAL 1 DAY)
      AND LOWER(TRIM(Type)) IN ('dinning', 'dining', 'party')
    GROUP BY DATE(Entrydate), LOWER(TRIM(Type)), UPPER(TRIM(Particulars))
    ORDER BY DATE(Entrydate) ASC
";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    exit('Unable to prepare sales report query.');
}
mysqli_stmt_bind_param($stmt, 'ss', $FromDate, $ToDate);
if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    http_response_code(500);
    exit('Unable to generate sales report.');
}
$result = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($result)) {
    $date = $row['SaleDate'];
    $type = strtolower(trim($row['SaleType'] ?? ''));
    $method = trim($row['PaymentMethod'] ?? '');
    $amount = (float)$row['SaleAmount'];

    if (!isset($daily[$date])) {
        $daily[$date] = [];
        foreach ($allMethods as $payment) $daily[$date][$payment] = 0;
    }

    if (($type === 'dinning' || $type === 'dining') && in_array($method, $diningMethods, true)) {
        $daily[$date][$method] += $amount;
        $diningMtd[$method] += $amount;
    } elseif ($type === 'party' && in_array($method, $partyMethods, true)) {
        $daily[$date][$method] += $amount;
        $partyMtd[$method] += $amount;
    }
}
mysqli_stmt_close($stmt);

$period = new DatePeriod(
    new DateTime($FromDate),
    new DateInterval('P1D'),
    (new DateTime($ToDate))->modify('+1 day')
);
foreach ($period as $day) {
    $date = $day->format('Y-m-d');
    if (!isset($daily[$date])) $daily[$date] = [];
    foreach ($allMethods as $method) {
        if (!isset($daily[$date][$method])) $daily[$date][$method] = 0;
    }
}
ksort($daily);

$diningCashMtd = 0;
foreach ($diningMethods as $method) {
    if (strtoupper(trim($method)) === 'CASH') $diningCashMtd += $diningMtd[$method] ?? 0;
}
$partySaleMtd = array_sum($partyMtd);
$cashSaleMtd = $diningCashMtd + $partySaleMtd;
$saleMtdTotal = array_sum($diningMtd) + $partySaleMtd;
$cashMtdTotal = $cashSaleMtd;
mysqli_close($conn);

$filename = 'lotusleaf_Sale_Report_' . $FromDate . '_to_' . $ToDate . '.xls';
header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');
echo "\xEF\xBB\xBF";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
body { font-family: Arial, sans-serif; }
table { border-collapse: collapse; }
th, td { border: 1px solid #d7c7b5; padding: 7px 9px; white-space: nowrap; }
thead tr:first-child th { background: #704522; color: #fff; font-weight: bold; text-align: center; }
thead tr:first-child th.group-party { background: #a66b30; }
thead tr.column-heading th { background: #f0e5d6; color: #493021; font-weight: bold; }
tbody td { text-align: right; }
tbody td:nth-child(1), tbody td:nth-child(2) { text-align: center; }
tbody td:nth-child(3) { background: #f8ecdc; color: #633416; font-weight: bold; }
tbody td:nth-child(4) { background: #edf4e8; color: #245b35; font-weight: bold; }
tfoot tr.sale-mtd-row th, tfoot tr.sale-mtd-row td { background: #ead5b9; color: #452817; font-weight: bold; border-top: 3px solid #8d5b30; }
tfoot tr.cash-mtd-row th, tfoot tr.cash-mtd-row td { background: #d8ead8; color: #174b2c; font-weight: bold; border-top: 2px solid #5b9569; }
tfoot td { text-align: right; }
.title { font-size: 16px; font-weight: bold; }
</style>
</head>
<body>
<table>
    <tr><th class="title" colspan="<?= 4 + count($allMethods); ?>">lotusleaf Sale Report</th></tr>
    <tr><th colspan="<?= 4 + count($allMethods); ?>">From <?= exportCell(date('d-M-Y', strtotime($FromDate))); ?> to <?= exportCell(date('d-M-Y', strtotime($ToDate))); ?></th></tr>
    <thead>
    <tr>
        <th colspan="4"></th>
        <?php if (count($diningMethods) > 0): ?><th colspan="<?= count($diningMethods); ?>">Dining</th><?php endif; ?>
        <?php if (count($partyMethods) > 0): ?><th colspan="<?= count($partyMethods); ?>" class="group-party">Party</th><?php endif; ?>
    </tr>
    <tr class="column-heading">
        <th>SNo</th><th>Date</th><th>Total Sale</th><th>Cash Sale</th>
        <?php foreach ($diningMethods as $method): ?><th><?= exportCell($method); ?></th><?php endforeach; ?>
        <?php foreach ($partyMethods as $method): ?><th><?= exportCell($method); ?></th><?php endforeach; ?>
    </tr>
    </thead>
    <tbody>
    <?php $serial = 1; foreach ($daily as $date => $values):
        $dayTotal = 0;
        foreach ($allMethods as $method) $dayTotal += $values[$method] ?? 0;
        $dailyDiningCash = 0;
        foreach ($diningMethods as $method) {
            if (strtoupper(trim($method)) === 'CASH') $dailyDiningCash += $values[$method] ?? 0;
        }
        $dailyPartySale = 0;
        foreach ($partyMethods as $method) $dailyPartySale += $values[$method] ?? 0;
    ?>
    <tr>
        <td><?= $serial++; ?></td>
        <td><?= exportCell(date('d-M-y', strtotime($date))); ?></td>
        <td><?= number_format($dayTotal, 0, '.', ','); ?></td>
        <td><?= number_format($dailyDiningCash + $dailyPartySale, 0, '.', ','); ?></td>
        <?php foreach ($diningMethods as $method): ?><td><?= number_format($values[$method] ?? 0, 0, '.', ','); ?></td><?php endforeach; ?>
        <?php foreach ($partyMethods as $method): ?><td><?= number_format($values[$method] ?? 0, 0, '.', ','); ?></td><?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
    <tr class="sale-mtd-row">
        <th colspan="2">Sale MTD</th><th><?= number_format($saleMtdTotal, 0, '.', ','); ?></th><td><?= number_format($cashSaleMtd, 0, '.', ','); ?></td>
        <?php foreach ($diningMethods as $method): ?><td><?= number_format($diningMtd[$method] ?? 0, 0, '.', ','); ?></td><?php endforeach; ?>
        <?php foreach ($partyMethods as $method): ?><td><?= number_format($partyMtd[$method] ?? 0, 0, '.', ','); ?></td><?php endforeach; ?>
    </tr>
    
    </tfoot>
</table>
</body>
</html>

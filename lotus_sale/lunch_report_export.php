<?php
session_start();
include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

$selectedDate = $_GET['Date'] ?? date('Y-m-d');

/* Queries */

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




/* Headers for Excel */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Lunch_Report_$selectedDate.xls");

echo "<table border='1'>";


/* SINGLE ROW HEADER */
echo "<tr style='background:#d6a3a3;font-size:18px;font-weight:bold;'>";

echo "<td colspan='2' style='text-align:left;'>LUNCH SUMMARY</td>";

echo "<td style='text-align:right;'>
        ".date('d-M-Y (l)', strtotime($selectedDate))."
      </td>";
echo "</tr>";

/* HEADER */
echo "<tr>
<th colspan='2' style='background:#0785a0;'>DINE IN</th>
<th style='background:#0785a0;'>H.D</th>
</tr>";


/* DATA */
for($i=0;$i<$maxRows;$i++){
    echo "<tr>";

    // DINE
    echo "<td style='background:#cdcd58;'>".($lunch[$i]['Particular'] ?? '')."</td>";
    echo "<td style='background:#bcdcf5;'>".($lunch[$i]['Amount'] ?? '')."</td>";
    echo "<td style='background:#bcdcf5;'>".($lunch[$i]['NetAmount'] ?? '')."</td>";

    
    echo "</tr>";
}


/* TOTAL ROW */
echo "<tr style='font-weight:bold;'>";

echo "<td style='background:#bcf5cc;'>TOTAL</td>";
echo "<td style='background:#bcf5cc;'>".number_format($totalSale)."</td>";
echo "<td style='background:#bcf5cc;'>".number_format($MTD)."</td>";


echo "</tr>";

echo "<tr style='font-weight:bold;font-size:16px;'>";
echo "<td style='background:#58abea;'></td>";
echo "<td colspan='2' style='background:#d6a3a3;'></td>";
echo "</tr>";
/* GRAND TOTAL */
echo "<tr style='font-weight:bold;font-size:16px;'>";
echo "<td style='background:#58abea;'>TOTAL ADV</td>";
echo "<td colspan='2' style='background:#d6a3a3;'>".number_format($totalSale)."</td>";
echo "</tr>";

echo "<tr style='font-weight:bold;font-size:16px;'>";
echo "<td style='background:#58abea;'>TOTAL ADV PAYMENT</td>";
echo "<td colspan='2' style='background:#d6a3a3;'>".number_format($MTD)."</td>";
echo "</tr>";

echo "<tr style='font-weight:bold;font-size:16px;'>";
echo "<td style='background:#58abea;'>RESTIMATE</td>";
echo "<td colspan='2' style='background:#d6a3a3;'>".number_format($DaySale)."</td>";
echo "</tr>";


echo "</table>";
exit;
?>
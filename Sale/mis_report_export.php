<?php
session_start();
include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

$selectedDate = $_GET['Date'] ?? date('Y-m-d');

/* Queries */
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
$totalCash = $dinetotalCash+$partyDayTotal+$hometotalCash;




/* Headers for Excel */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Sale_Report_$selectedDate.xls");

echo "<table border='1'>";


/* SINGLE ROW HEADER */
echo "<tr style='background:#d6a3a3;font-size:18px;font-weight:bold;'>";

echo "<td colspan='3' style='text-align:left;'>PROJECT SUMMARY</td>";

echo "<td colspan='6' style='text-align:right;'>
        ".date('d-M-Y (l)', strtotime($selectedDate))."
      </td>";
echo "</tr>";

/* HEADER */
echo "<tr>
<th colspan='3' style='background:#0785a0;color:white;'>DINE IN</th>
<th colspan='3' style='background:#90e86a;'>PARTY</th>
<th colspan='3' style='background:#d6a3a3;'>HOME DELIVERY</th>
</tr>";

echo "<tr style='background:#9458cd;color:white;'>
<th>Particular</th><th>Day Sale</th><th>MTD</th>
<th>Particular</th><th>Day Sale</th><th>MTD</th>
<th>Particular</th><th>Day Sale</th><th>MTD</th>
</tr>";

/* DATA */
for($i=0;$i<$maxRows;$i++){
    echo "<tr>";

    // DINE
    echo "<td style='background:#bcdcf5;'>".($dine[$i]['Particular'] ?? '')."</td>";
    echo "<td style='background:#bcdcf5;'>".($dine[$i]['Amount'] ?? '')."</td>";
    echo "<td style='background:#bcdcf5;'>".($dine[$i]['NetAmount'] ?? '')."</td>";

    // PARTY
    echo "<td style='background:#90e86a;'>".($party[$i]['Particular'] ?? '')."</td>";
    echo "<td style='background:#90e86a;'>".($party[$i]['Amount'] ?? '')."</td>";
    echo "<td style='background:#90e86a;'>".($party[$i]['NetAmount'] ?? '')."</td>";

    // HOME
    echo "<td style='background:#b9a4f0;'>".($home[$i]['Particular'] ?? '')."</td>";
    echo "<td style='background:#b9a4f0;'>".($home[$i]['Amount'] ?? '')."</td>";
    echo "<td style='background:#b9a4f0;'>".($home[$i]['NetAmount'] ?? '')."</td>";

    echo "</tr>";
}


/* TOTAL ROW */
echo "<tr style='font-weight:bold;'>";

echo "<td style='background:#bcdcf5;'>TOTAL</td>";
echo "<td style='background:#bcdcf5;'>".number_format($dineDayTotal)."</td>";
echo "<td style='background:#bcdcf5;'>".number_format($dineMTDTotal)."</td>";

echo "<td style='background:#90e86a;'>TOTAL</td>";
echo "<td style='background:#90e86a;'>".number_format($partyDayTotal)."</td>";
echo "<td style='background:#90e86a;'>".number_format($partyMTDTotal)."</td>";

echo "<td style='background:#b9a4f0;'>TOTAL</td>";
echo "<td style='background:#b9a4f0;'>".number_format($homeDayTotal)."</td>";
echo "<td style='background:#b9a4f0;'>".number_format($homeMTDTotal)."</td>";

echo "</tr>";

/* GRAND TOTAL */
echo "<tr style='font-weight:bold;font-size:16px;'>";
echo "<td colspan='3' style='background:#58abea;'>TOTAL SALE</td>";
echo "<td colspan='6' style='background:#d6a3a3;'>".number_format($totalSale)."</td>";
echo "</tr>";

echo "<tr style='font-weight:bold;font-size:16px;'>";
echo "<td colspan='3' style='background:#58abea;'>TOTAL MTD</td>";
echo "<td colspan='6' style='background:#d6a3a3;'>".number_format($MTD)."</td>";
echo "</tr>";

echo "<tr style='font-weight:bold;font-size:16px;'>";
echo "<td colspan='3' style='background:#58abea;'>DAILY AVERAGE SALE</td>";
echo "<td colspan='6' style='background:#d6a3a3;'>".number_format($DaySale)."</td>";
echo "</tr>";

echo "<tr style='font-weight:bold;font-size:16px;'>";
echo "<td colspan='3' style='background:#58abea;'>TOTAL CASH</td>";
echo "<td colspan='6' style='background:#d6a3a3;'>".number_format($totalCash)."</td>";
echo "</tr>";

echo "</table>";
exit;
?>
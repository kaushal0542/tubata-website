<?php
session_start();
include("config.php");
$conn = mysqli_connect($server, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$entryDate = isset($_GET['entrydate']) ? $_GET['entrydate'] : date('Y-m-d', strtotime('-1 day'));
$ToDate = $entryDate;

$name = isset($_GET['name']) ? $_GET['name'] : 'Dinning';

$allowed = ['Dinning', 'Party', 'HomeDelivery'];

if (in_array($name, $allowed)) {

    $condition = "am.$name = 1";
}

$headsql = "SELECT am.Particular,
IFNULL(sp.Amount,0) Amount,
(SELECT IFNULL(SUM(sp2.Amount), 0) FROM sale_punch sp2
            WHERE sp2.Particulars = am.Particular
            AND sp2.Type = '$name'
            AND DATE(sp2.CreatedDate) >= DATE_FORMAT('$ToDate', '%Y-%m-01')
            AND DATE(sp2.CreatedDate) < '$ToDate'
        ) AS NetAmount
FROM vW_Particular_Master am
LEFT JOIN sale_punch sp 
ON sp.Particulars = am.Particular
AND sp.Type='$name'
AND DATE(sp.CreatedDate)='$ToDate'
WHERE am.$name=1
ORDER BY 
  CASE 
    WHEN am.Particular = 'CASH' THEN 1
    WHEN am.Particular = 'CREDIT CARD' THEN 2
    ELSE 3
  END,
  am.Particular ASC";


$headrsl = mysqli_query($conn, $headsql);

$TotalNetAmount = 0;
while($row = mysqli_fetch_object($headrsl)){ 
    $TotalNetAmount += $row->NetAmount;
?>
<tr>
    <td>
        <?= $row->Particular; ?>
        <input type="hidden" name="particulars[]" value="<?= $row->Particular; ?>" />
    </td>
    <td>
        <input type="number" class="daysale" name="daysale[]" min="0" 
               oninput="calculateNet(this)" 
               style="width:95%; height:25px; text-align:right;" />
    </td>
    <td>
        <input type="number" class="netamount" name="netamount[]" 
               value="<?= $row->NetAmount; ?>" 
               data-original="<?= $row->NetAmount; ?>" 
               style="width:95%; height:25px; text-align:right;" readonly/>
    </td>
</tr>
<?php } ?>
<tr>
    <th>Net Sale (Day & Till)</th>
    <th id="totalDaySale"><?=number_format(0,2);?></th>
    <th id="totalNetAmount"><?=number_format($TotalNetAmount,2);?></th>
</tr>
<?php
mysqli_close($conn);

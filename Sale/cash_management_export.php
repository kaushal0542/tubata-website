<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("Location:index.php");
    exit;
}

include("config.php");

$conn=mysqli_connect($server,$username,$password,$dbname);

if(!$conn)
{
    die("Connection Failed : ".mysqli_connect_error());
}

$fromDate = isset($_GET['fromdate'])
    ? $_GET['fromdate']
    : date('Y-m-01');

$toDate = isset($_GET['todate'])
    ? $_GET['todate']
    : date('Y-m-d');

$sql="SELECT *
      FROM cash_management
      WHERE EntryDate BETWEEN '$fromDate'
      AND '$toDate'
      ORDER BY EntryDate DESC";

$result=mysqli_query($conn,$sql);

$filename="Cash_Management_Report_".date('Ymd').".xls";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=$filename");

$totalOpening=0;
$totalExpense=0;
$totalPendingRcd=0;
$totalReturn=0;
$totalRestaurant=0;

?>

<table border="1">

<tr style="background:#cccccc;font-weight:bold;">
    <th>S.No</th>
    <th>Date</th>
    <th>Opening Cash</th>
    <th>Expense</th>
    <th>Pending Received</th>
    <th>Return Cash</th>
    <th>Created By</th>
    <th>Cash In Restaurant</th>
</tr>

<?php

$i=1;

while($row=mysqli_fetch_assoc($result))
{
$totalOpening += $row['OpeningBalance'];
$totalExpense += $row['Expence'];
$totalPendingRcd += $row['PendingReceive'];
$totalReturn += $row['ReturnCash'];
$totalRestaurant += $row['CashInRestaurant'];

?>

<tr>
    <td><?=$i++?></td>
    <td><?=date('d-m-Y',strtotime($row['EntryDate']))?></td>
    <td><?=$row['OpeningBalance']?></td>
    <td><?=$row['Expence']?></td>
    <td><?=$row['PendingReceive']?></td>
    <td><?=$row['ReturnCash']?></td>
    <td><?=$row['CreatedBy']?></td>
    <td><?=$row['CashInRestaurant']?></td>
</tr>

<?php } ?>

<tr style="font-weight:bold;background:#ffff99;">
    <td colspan="2">Grand Total</td>
    <td><?=$totalOpening?></td>
    <td><?=$totalExpense?></td>
    <td><?=$totalPendingRcd?></td>
    <td><?=$totalReturn?></td>
    <td></td>
    <td><?=$totalRestaurant?></td>
</tr>

</table>

<?php
mysqli_close($conn);
?>
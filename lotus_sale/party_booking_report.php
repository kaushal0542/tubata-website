<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("Location:index.php");
    exit;
}

include("config.php");

$conn = mysqli_connect($server,$username,$password,$dbname);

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

$Status = isset($_GET['Status'])
    ? $_GET['Status']
    : 'Pending';

$partysql="SELECT PB.*,GROUP_CONCAT(CONCAT( PA.Type, '/', PA.Pacs, '/', PA.Rate) 
        SEPARATOR ','
    ) AS Addon_Details,
    SUM(PA.Amount) AS Additional_Amount
FROM party_booking AS PB
LEFT JOIN party_booking_addon AS PA 
    ON PB.ID = PA.ID
WHERE PB.Booking_Date BETWEEN '$fromDate' AND '$toDate'
AND PB.Status = '$Status'
GROUP BY PB.ID
ORDER BY PB.Booking_Date DESC;";

$partyresult=mysqli_query($conn,$partysql);


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>lotusleaf</title>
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

body{
background:#f5f5f5;
}

/* ===== Header ===== */

.punch-header {
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:10px;
    padding:10px 14px;
    background:#8a5b4d;
    border-radius:6px 6px 0 0;
}

.punch-title{
    font-size:1.2rem;
    font-weight:700;
    color:#fff;
    margin:0;
}

.date-row{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-left:auto;
    align-items:center;
}

.date-row label{
    color:#fff;
    font-size:.9rem;
    font-weight:600;
    margin:0;
}

.date-row input{
    border:none;
    border-radius:5px;
    padding:5px 10px;
}

.punch-table-wrap{
    overflow-x:auto;
    padding:12px;
}

.grid-table{
    font-size:.85rem;
    min-width:1000px;
}

.grid-table th,
.grid-table td{
    white-space:nowrap;
    text-align:center;
    vertical-align:middle;
}

tfoot{
font-weight:bold;
}

@media(max-width:768px)
{
.page-wrapper{
width:98%;
}

.punch-header{
flex-direction:column;
align-items:flex-start;
}

.date-row{
margin-left:0;
width:100%;
}

.date-row input{
width:100%;
}
}

html, body{
    height:100%;
    margin:0;
}

body{
    min-height:100vh;
    display:flex;
    flex-direction:column;
    background:#f5f5f5;
}

.main{
    flex:1;
}

.footer{
    margin-top:auto;
}
</style>

</head>

<body class="index-page">

  <?php include("include/header.php"); ?>

  <main class="main">

<div class="page-wrapper">

<div class="card shadow">

<div class="punch-header">

<p class="punch-title">
Party Book Report
</p>

<form method="GET" class="date-row">

<label>From</label>
<input type="date"
name="fromdate"
value="<?=$fromDate?>">

<label>To</label>
<input type="date"
name="todate"
value="<?=$toDate?>">

<label>Status</label>
<select name="Status">
    <option value="Pending" <?= ($Status == 'Pending') ? 'selected' : ''; ?>>
        Pending
    </option>
    <option value="Confirmed" <?= ($Status == 'Confirmed') ? 'selected' : ''; ?>>
        Confirmed
    </option>
    <option value="Close" <?= ($Status == 'Close') ? 'selected' : ''; ?>>
        Close
    </option>
</select>

<button type="submit"
class="btn btn-danger btn-sm">
Generate
</button>

<!-- Excel Export 
<button type="submit"
form="exportForm"
class="btn btn-success btn-sm">
<i class="bi bi-file-earmark-excel"></i>
</button>-->

</form>

<!-- Hidden export form 
<form id="exportForm"
method="GET"
action="party_booking_report_export.php">

<input type="hidden"
name="fromdate"
value="<?=$fromDate?>">

<input type="hidden"
name="todate"
value="<?=$toDate?>">

</form>-->

</div>

<div class="punch-table-wrap">

<table class="table table-bordered table-striped grid-table">

<thead class="table-dark">

<tr>

<th>S.No</th>
<th>ID</th>
<th>Status</th>
<th>Booking Date</th>
<th>Session</th>
<th>Party_Type</th>
<th>No_Pacs</th>
<th>Rate_Quoted</th>
<th>Primary Guest Name</th>
<th>Guest Mobile</th>
<th>Total_Amount</th>
<th>Additional Amount</th>
<th>Advance_amt</th>
<th>Due Amount</th>
<th>Receivable Amount</th>
<th>Write off</th>
<th>Attend By</th>
<th>Reference By</th>
<th>Remarks</th>
<th>Additional Details</th>
<th>Settle Remarks</th>
<th>Created By</th>
<th>Created Date</th>
</tr>

</thead>

<tbody>

<?php
$i=1;
while($row=mysqli_fetch_assoc($partyresult))
{ ?>

<tr>
<td><?=$i++?></td>
<td><?=$row['ID']?></td>

<td>
<?php if($row['Status'] == 'Pending' && strtotime($row['Booking_Date']) >= strtotime(date('Y-m-d'))) { ?>
    <a href="partybooking_update_status.php?SNo=<?=$row['SNo']?>
        &booking_date=<?=$row['Booking_Date']?>
        &amount=<?=$row['Total_Amount']?>"
       onclick="return confirm('Are you sure you want to update this booking status?');"
       class="btn btn-warning btn-sm">
       Pending
    </a>
<?php } else { ?>
    <?=$row['Status']?>
<?php } ?>
</td>

<td><?=date('d-m-Y',strtotime($row['Booking_Date']))?></td>
<td><?=$row['Type']?></td>
<td><?=$row['Party_Type']?></td>
<td><?=$row['No_Pacs']?></td>
<td><?=$row['Rate_Quoted']?></td>
<td><?=$row['Client_Name']?></td>
<td><?=$row['Client_Mobile_No']?></td>
<td><?=number_format($row['Total_Amount'],0)?></td>
<td><?=number_format($row['Additional_Amount'],0)?></td>
<td><?=number_format($row['Advance_amt'],0)?></td>
<td><?=number_format($row['Due_Amount'],0)?></td>
<td><?=number_format($row['Paid_Amount'],0)?></td>
<td><?=number_format($row['Write_off'],0)?></td>
<td><?=$row['Attended_Name']?></td>
<td><?=$row['Reference_Name']?></td>
<td><?=$row['Remarks']?></td>
<td><?=$row['Addon_Details']?></td>
<td><?=$row['S_Remark']?></td>
<td><?=$row['Gen_By']?></td>
<td><?=date('d-m-Y',strtotime($row['Created_Date']))?></td>
</tr>

<?php
}?>

</tbody>

</table>

</div>

</div>

</div>
</main>

<footer class="footer bg-dark text-white py-3">
    <div class="container text-center">
        <p class="mb-0">
            &copy; 2026 <strong class="px-1 sitename">lotusleaf</strong> All Rights Reserved
        </p>
    </div>
</footer>

</body>


</html>

<?php
mysqli_close($conn);
?>
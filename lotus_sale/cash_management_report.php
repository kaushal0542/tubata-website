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
    : date('Y-m-d', strtotime('-30 day'));

$toDate = isset($_GET['todate'])
    ? $_GET['todate']
    : date('Y-m-d');

$sql="SELECT *
      FROM cash_management
      WHERE EntryDate BETWEEN '$fromDate'
      AND '$toDate'
      ORDER BY EntryDate DESC";

$result=mysqli_query($conn,$sql);

$totalOpening=0;
$totalExpense=0;
$totalPendingRcd=0;
$totalReturn=0;
$totalRestaurant=0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>lotusleaf</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link rel="icon" href="assets/img/logo.png" type="image/png">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Inter:wght@300;400;500;600;700;800;900&family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome for Excel icon -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">

<script>
  
   function updateRemainingCharacters() {
    const maxChars = 200;
    const remarksField = document.getElementById('AddressField');
    const remainingChars = maxChars - remarksField.value.length;
    document.getElementById('remainingChars').textContent = remainingChars;
} 
</script>

<style>
.table-scrollable {
    max-height: 600px; 
    overflow-y: auto;
}
.table-scrollable thead th {
    position: sticky;
    top: 0;
    z-index: 2;
}
</style>

<style>

body{
background:#f5f5f5;
}

/* ===== Page wrapper ===== */

.page-wrapper {
    width:90%;
    max-width:1050px;
    margin:16px auto;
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
Cash Management Report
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

<button type="submit"
class="btn btn-danger btn-sm">
Generate
</button>

<!-- Excel Export -->
<button type="submit"
form="exportForm"
class="btn btn-success btn-sm">
<i class="bi bi-file-earmark-excel"></i>
</button>

</form>

<!-- Hidden export form -->
<form id="exportForm"
method="GET"
action="cash_management_export.php">

<input type="hidden"
name="fromdate"
value="<?=$fromDate?>">

<input type="hidden"
name="todate"
value="<?=$toDate?>">

</form>

</div>

<div class="table-scrollable">

<table class="table table-striped table-hover table-bordered" id="sample_editable_1">

<thead class="table-dark">

<tr>

<th>S.No</th>
<th>Date</th>
<th>Opening Cash</th>
<th>Expense</th>
<th>Pending Received</th>
<th>Return Cash</th>
<th>Created By</th>
<th>Cash In Restaurant</th>

</tr>

</thead>

<tbody>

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

<td>
<?=date(
'd-m-Y',
strtotime($row['EntryDate'])
)?>
</td>

<td>
<?=number_format($row['OpeningBalance'],2)?>
</td>

<td>
<?=number_format($row['Expence'],2)?>
</td>

<td>
<?=number_format($row['PendingReceive'],2)?>
</td>

<td>
<?=number_format($row['ReturnCash'],2)?>
</td>
<td>
<?=$row['CreatedBy']?>
</td>

<td>
<strong>
<?=number_format($row['CashInRestaurant'],2)?>
</strong>
</td>

</tr>

<?php
}
?>

</tbody>

<tfoot class="table-warning">

<tr>

<th colspan="2">
Grand Total
</th>

<th>
<?=number_format($totalOpening,2)?>
</th>

<th>
<?=number_format($totalExpense,2)?>
</th>

<th>
<?=number_format($totalPendingRcd,2)?>
</th>

<th>
<?=number_format($totalReturn,2)?>
</th>
<th>
</th>
<th>
<?=number_format($totalRestaurant,2)?>
</th>

</tr>

</tfoot>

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
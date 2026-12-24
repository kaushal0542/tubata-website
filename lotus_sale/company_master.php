<?php
session_start();
include("config.php");
$conn=mysqli_connect($server,$username,$password,$dbname);

if(!$conn)
{
    die("Connection failed: ".mysqli_connect_error());
}

/* SAVE COMPANY */
if(isset($_POST['save']))
{
    $companyname=$_POST['companyname'];
    $companycode=$_POST['companycode'];
    $gst=$_POST['gst'];
    $pan=$_POST['pan'];
    $mobile=$_POST['mobile'];
    $email=$_POST['email'];
    $address=$_POST['address'];

    $sql="INSERT INTO company_master
    (company_name, company_code, gst_no, pan_no, phone, email, address, company_status)
    VALUES ( '$companyname', '$companycode', '$gst','$pan','$mobile', '$email', '$address' ,'Active')";

    mysqli_query($conn,$sql);

    header("Location:company_master.php?success=1");
    exit;
}

/* DELETE */
if(isset($_GET['update']))
{
    $id=$_GET['update'];

    mysqli_query( $conn, "UPDATE company_master
    SET company_status='Close'
    WHERE company_id='$company_id'"
    );

header(
"Location:company_master.php"
);

exit;
}

$result=mysqli_query($conn,"SELECT * FROM company_master ORDER BY company_id asc");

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
    background:#f4f6f9;
    font-size:12px;
    font-family:Arial,sans-serif;
}

.page-wrapper{
    width:75%;
    max-width:1100px;
    margin:15px auto;
}

.company-card{
    border:none;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 12px rgba(0,0,0,.08);
}

.company-header{
    background:linear-gradient(
    135deg,
    #6f371a,
    #84552e
    );
    padding:12px 15px;
    color:white;
}

.company-header h4{
    margin:0;
    font-size:16px;
    font-weight:600;
    font-family:Times;
    color:white;
}

.company-body{
    background:#fff;
    padding:15px;
}

.form-label{
    font-size:12px;
    font-weight:600;
    margin-bottom:3px;
}

.form-control{
    height:32px;
    font-size:12px;
    border-radius:5px;
}

.form-control:focus{
    box-shadow:none;
}

textarea.form-control{
    height:60px;
}

.btn{
    font-size:12px;
    padding:5px 15px;
}

.card{
    border:none;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.card-header{
    font-size:14px;
    font-weight:600;
}

.table{
    font-size:12px;
}

.table th{
    background:#f8f9fa;
    text-align:center;
    white-space:nowrap;
}

.table td{
    vertical-align:middle;
}

.table tbody tr:hover{
    background:#f9fbff;
}

.footer{
    margin-top:20px;
}

</style>

<style>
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

<body>

<?php include("include/header.php"); ?>

<main class="main">

<div class="container-fluid page-wrapper">

<?php
if(isset($_GET['success']))
{
?>
<div class="alert alert-success">
<i class="bi bi-check-circle"></i>
Company Saved Successfully
</div>
<?php
}
?>


<div class="card company-card">

<div class="company-header">

<h4>

<i class="bi bi-building"></i>

Company Master Entry

</h4>

</div>

<div class="company-body">

<form method="post">

<div class="row g-2">

<div class="col-md-4">
<label class="form-label">
Company Name
</label>

<input
type="text"
name="companyname"
class="form-control"
required>

</div>


<div class="col-md-4">

<label class="form-label">
Code
</label>

<input
type="text"
name="companycode"
class="form-control">

</div>


<div class="col-md-4">

<label class="form-label">
GST No
</label>

<input
type="text"
name="gst"
class="form-control">

</div>


<div class="col-md-4">

<label class="form-label">
PAN No
</label>

<input
type="text"
name="pan"
class="form-control">

</div>


<div class="col-md-4">

<label class="form-label">
Mobile
</label>

<input
type="text"
name="mobile"
class="form-control">

</div>


<div class="col-md-4">

<label class="form-label">
Email
</label>

<input
type="email"
name="email"
class="form-control">

</div>


<div class="col-md-12">

<label class="form-label">
Address
</label>

<textarea
name="address"
class="form-control"></textarea>

</div>

</div>


<div class="text-end mt-3">

<button
type="reset"
class="btn btn-secondary">

Reset

</button>


<button
type="submit"
name="save"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Save

</button>

</div>

</form>

</div>

</div>


<br>


<div class="card">

<div class="card-header bg-dark text-white">

<i class="bi bi-list"></i>

Company List

</div>

<div class="card-body table-responsive">

<table class="table table-bordered table-hover table-sm">

<thead>

<tr>

<th>ID</th>
<th>Company</th>
<th>Code</th>
<th>Mobile</th>
<th>Email</th>
<th>GST</th>
<th>PAN</th>
<th>Address</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?=htmlspecialchars($row['company_id'])?>
</td>

<td>
<?=htmlspecialchars($row['company_name'])?>
</td>

<td>
<?=htmlspecialchars($row['company_code'])?>
</td>

<td>
<?=htmlspecialchars($row['phone'])?>
</td>

<td>
<?=htmlspecialchars($row['email'])?>
</td>

<td>
<?=htmlspecialchars($row['gst_no'])?>
</td>

<td>
<?=htmlspecialchars($row['pan_no'])?>
</td>

<td>
<?=htmlspecialchars($row['address'])?>
</td>

<td><?=htmlspecialchars($row['company_status'])?>

</td>

<td>

<a
href="?update=<?=$row['company_id']?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Update Company Status?')">

<i class="bi bi-pencil-square"></i>

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>


</main>


<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
mysqli_close($conn);
?>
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
    $Partytype=$_POST['Partytype'];
  
    $sql="INSERT INTO mst_partytype
    (Partytype)
    VALUES ( '$Partytype')";

    mysqli_query($conn,$sql);

    header("Location:party_type_master.php?success=1");
    exit;
}



$result=mysqli_query($conn,"SELECT * FROM mst_partytype ORDER BY Partytype asc");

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
    width:60%;
    max-width:600px;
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

.table-container{
    height:400px; /* Approx. 15 rows */
    overflow-y:auto;
    overflow-x:hidden;
    border:1px solid #dee2e6;
}

.table-container table{
    margin-bottom:0;
}

.table-container thead th{
    position:sticky;
    top:0;
    background:#f8f9fa;
    z-index:10;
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
Party Type Saved Successfully
</div>
<?php
}
?>


<div class="card company-card">

<div class="company-header">

<h4>

<i class="bi bi-building"></i>

Party Type Master Entry

</h4>

</div>

<div class="company-body">

<form method="post">

<div class="row g-2">

<div class="col-md-8">
<label class="form-label">
Party Type
</label>

<input type="text" name="Partytype" class="form-control" required>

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
        Party Type List
    </div>

    <div class="card-body">

        <div class="table-container">

            <table class="table table-bordered table-hover table-sm">

                <thead>
                    <tr>
                        <th width="80">SNo</th>
                        <th>Party Type</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $i=1;
                while($row=mysqli_fetch_assoc($result))
                {
                ?>
                    <tr>
                        <td><?=$i++?></td>

                        <td>
                            <?=htmlspecialchars($row['PartyType'])?>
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
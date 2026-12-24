<?php
session_start();
if(!isset($_SESSION['username']))
{
  header("Location: index.php");
}

include("config.php");  
// Connect to MSSQL
//$conn = mssql_connect($server, $username, $password);
//mssql_select_db($dbname, $conn);

$conn = mysqli_connect($server, $username, $password, $dbname);
  

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Run query
$sql = "SELECT * FROM aggregate_master";
$rsl = mysqli_query($conn, $sql);


mysqli_close($conn);


$i=1;
  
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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
   <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="index-page">
<script>
  
   function updateRemainingCharacters() {
    const maxChars = 200;
    const remarksField = document.getElementById('AddressField');
    const remainingChars = maxChars - remarksField.value.length;
    document.getElementById('remainingChars').textContent = remainingChars;
} 
</script>

  <!-- ======= Header ======= -->
<?php include("include/header.php"); ?>
  <!-- End Header -->

  <main class="main">

    <!-- Form Section -->
 <div class="card shadow mb-2" style="width:70%; margin:10px auto;">
  <div class="card-header bg-gradient-danger">
    <p class="h3 " style="font-size: 20px;"><strong>Aggregate Master</strong></p>
  </div>

  <form action="aggregate_master_process.php" method="post">
    <table border="1" bordercolor="#eeeeee" cellpadding="5" width="100%">
      <tr>
        <td><strong>Name:<span style="color:#F00;">*</span></strong></td>
        <td>
          <input type="text" id="name" name="name" style="width:98%; height:25px;" 
                 pattern="^[a-zA-Z0-9 ]+$" required />
        </td>
        <td><strong>Alias Name:<span style="color:#F00;">*</span></strong></td>
        <td>
          <input type="text" id="aliasname" name="aliasname" style="width:98%; height:25px;" 
                 pattern="^[a-zA-Z0-9 ]+$"/>
        </td>
      </tr>

      <tr>
        <td><strong>Mobile No.<span style="color:#F00;">*</span></strong></td>
        <td>
          <input type="text" id="mobile" name="phone" style="width:98%; height:25px;" 
                 pattern="[0-9]{10}" />
        </td>
        <td><strong>Email:<span style="color:#F00;">*</span></strong></td>
        <td>
          <input type="email" id="email" name="email" style="width:98%; height:25px;" />
        </td>
      </tr>

      <tr>
        <td><strong>GST No.</strong></td>
        <td>
          <input type="text" id="gst" name="gst" style="width:98%; height:25px;" 
                 pattern="^[a-zA-Z0-9]+$" />
        </td>
        <td><strong>PAN No.</strong></td>
        <td>
          <input type="text" id="pan" name="pan" style="width:98%; height:25px;" 
                   pattern="^[a-zA-Z0-9]+$"
                 title="Enter valid PAN e.g. ABCDE1234F" />
        </td>
      </tr>

      <tr>
        <td><strong>Address:</strong></td>
        <td colspan="3">
          <textarea name="address" class="form-control form-control-sm" rows="2" maxlength="200"
                    id="AddressField" oninput="updateRemainingCharacters()"></textarea>
          <small style="display: flex; justify-content: flex-end;">
            Max 200 characters. <span id="remainingChars">200</span> characters remaining.
          </small>
        </td>
      </tr>

      <tr>
        <td colspan="4" align="right">
          <input type="submit" name="submit" value="Save" class="btn btn-danger"/>
        </td>
      </tr>
    </table>
  </form>
</div>



    <!-- End Form Section -->

    <!-- Table Content -->
    <div class="card shadow mb-4" style="width:70%; margin:10px auto;">
  <div class="card-body">
    <div class="table-responsive" id="GridContainer">
      <table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Action</th>
      <th>SNo.</th>
      <th>Name</th>
      <th>Alias</th>
      <th>Mobile</th>
      <th>Email</th>
      <th>GST</th>
      <th>PAN</th>
      <th>Address</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = mysqli_fetch_object($rsl)){ ?>
    <tr>
        <td>
            <a href="aggregate_master_edit.php?Name=<?=urlencode($row->Name);?>&Alias=<?=urlencode($row->Alias);?>" 
               title="Edit" 
               class="btn btn-sm btn-primary">
                <i class="fa fa-edit"></i>
            </a>
        </td>
        <td><?=$i;?></td>
        <td><?=$row->Name;?></td>
        <td><?=$row->Alias;?></td>
        <td><?=$row->Mobile;?></td>
        <td><?=$row->Email;?></td>
        <td><?=$row->GST;?></td>
        <td><?=$row->PAN;?></td>
        <td><?=$row->Address;?></td>
    </tr>
<?php $i++; } ?>

      
  </tbody>
</table>

    </div>
  </div>
</div>

    <!-- End Table Content -->

  </main>
  <!-- End Main -->

  <!-- ======= Footer ======= -->
  <footer class="footer bg-dark text-white py-3">
    <div class="container text-center">
      <p class="mb-0">© 2025 <strong class="px-1 sitename">lotusleaf</strong> All Rights Reserved</p>
    </div>
  </footer>
  <!-- End Footer -->

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>

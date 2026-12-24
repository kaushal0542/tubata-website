<?php 
session_start();
if(!isset($_SESSION['username']))
{
  header("Location: index.php");
}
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
  <div class="card-header bg-gradient-danger d-flex align-items-center" style="padding:8px;">
  <p class="h3 mb-0 me-2" style="font-size:20px;">
    <strong>Aggregate Commission Setup</strong>
  </p>
  <select name="name" style="height:30px; width:250px; font-size:14px;">
    <option value="Zomato">Zomato</option> 
    <option value="Swiggy">Swiggy</option> 
    <option value="Magicpin">Magicpin</option> 
    <option value="PAYTM">PAYTM</option> 
    <option value="Phone Pay">Phone Pay</option> 
  </select>
</div>

<form action="commission_process.php" method="post" enctype="multipart/form-data">
  <table border="1" bordercolor="#eeeeee" cellpadding="5" width="60%" 
         style="margin: 20px auto; border-collapse: collapse;">
     
    <tr>
      <td><strong>Commission Rate</strong></td>
      <td>
        <input type="number" id="commissionrate" name="commissionrate" 
               style="width:30%; height:25px;" min="0" oninput="calculateNetCommission()" /> 
      </td>
    </tr>  

    <tr>
      <td><strong>GST Rate</strong></td>
      <td>
        <input type="number" id="gstrate" name="gstrate" value="18" 
               style="width:30%; height:25px;" min="0" oninput="calculateNetCommission()" /> %
      </td>
    </tr>  

    <tr>
      <td><strong>Net Commission</strong></td>
      <td>
        <input type="number" id="netcommission" name="netcommission" 
               style="width:30%; height:25px;" readonly />
      </td>
    </tr>  

    <tr>
      <td><strong>Cost</strong></td>
      <td>
        <input type="number" id="liabilitycost" name="liabilitycost" 
        style="width:30%; height:25px;" min="0"/>
      </td>
    </tr> 
    <tr>
      <td><strong>Attach File Aggrement</strong></td>
      <td>
        <input type="file" name="fileToUpload[]" id="fileToUpload" class="form-control" multiple />
        <small id="fileError" style="color: red; display: none;">
          Invalid file name! Avoid special characters like , ! @ # $ % ^ & * ( ) + =
        </small>
       </td>
    </tr>
  </table>

  <!-- Align button to right -->
  <div style="width:60%; margin:10px auto; text-align:right;">
    <input type="submit" class="btn btn-danger" value="Save" />
  </div>
</form>

</div>
</main>
  <!-- End Main -->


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


<script>
function calculateNetCommission() {
  let commission = parseFloat(document.getElementById("commissionrate").value) || 0;
  let gst = parseFloat(document.getElementById("gstrate").value) || 0;
  
  // Net Commission = Commission + GST%
  let net = commission + (commission*gst/100);
  
  document.getElementById("netcommission").value = net.toFixed(2);
}
</script>

<script>
    document.getElementById("fileToUpload").addEventListener("change", function(event) {
        const files = event.target.files;
        const invalidChars = /[,!@#$%^&*()+=]/; // Period (.) is allowed
        let isValid = true;

        for (let i = 0; i < files.length; i++) {
            if (invalidChars.test(files[i].name)) {
                isValid = false;
                break;
            }
        }

        if (!isValid) {
            alert("Invalid file name! Please remove special characters like , ! @ # $ % ^ & * ( ) + =.");
            event.target.value = ""; // Clear invalid file selection
        }
    });
</script>
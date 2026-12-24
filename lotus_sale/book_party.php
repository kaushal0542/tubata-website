<?php
session_start();
if(!isset($_SESSION['username']))
{
  header("Location: index.php");
}

include("config.php");  

$conn = mysqli_connect($server, $username, $password, $dbname);
  
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$ToDate = date('Y-m-d');

$partytypesql = "SELECT PartyType FROM mst_partytype ORDER BY PartyType";
$partytypersl = mysqli_query($conn, $partytypesql);



if(isset($_GET['Confirm']))
{

    $booking_date = $_GET['Booking_Date'];
    $Client_Name  = $_GET['Client_Name'];
    $Total_Amount = $_GET['Total_Amount'];


    $sql = "UPDATE party_booking
            SET Status='Confirmed'
            WHERE Booking_Date='$booking_date'
            AND Client_Name='$Client_Name'
            AND Total_Amount='$Total_Amount'";


    $result = mysqli_query($conn,$sql);


    if($result)
    {
        header("Location: book_party.php?Status=Confirm");
        exit;
    }
    else
    {
        header("Location: book_party.php?Status=1");
        exit;
    }

}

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
  
<style type="text/css">
	
	/* remove the spin buttons in number input like arrow + - */
   input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
        }
</style>
  <style>
/* ===== Page wrapper ===== */
    .page-wrapper {
      width: 80%;
      max-width: 850px;
      margin: 5px auto;
    }

    /* ===== Card header ===== */
    .punch-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      background: #8a5b4d;
      border-radius: 6px 6px 0 0;
    }

    .punch-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: #fff;
      white-space: nowrap;
      margin: 0;
    }

      /* Date row */
    .date-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
      margin-left: auto;
    }

    .date-row label {
      color: #fff;
      font-weight: 600;
      font-size: 0.9rem;
      white-space: nowrap;
      margin: 0;
    }

    .date-row input[type="date"] {
      font-weight: 500;
      font-size: 0.9rem;
      padding: 4px 8px;
      border-radius: 6px;
      border: none;
      width: 160px;
    }

.party-card{
    border-radius:12px;
    border:none;
}

.party-card .card-header{
    background: #8a5b4d;
    color:#fff;
    font-size:20px;
    font-weight:600;
}

.form-label{
    font-weight:600;
    color:#333;
    margin-bottom:4px;
}

.form-control,
.form-select{
    height:42px;
    border-radius:8px;
}

textarea.form-control{
    height:auto;
}

.btn-save{
    min-width:140px;
    border-radius:8px;
}

.select-box{
    position:relative;
}

.select-box .btn-add{
    position:absolute;
    right:5px;
    top:5px;
}


/* Additional Add On Compact Design */

#addonTable th,
#addonTable td,
.table th,
.table td {
    font-size: 14px;
    padding: 6px 10px;
}


/* Add button width reduce */

.addon-add-btn{
    width:120px !important;
    height:42px;
    font-size:14px;
    padding:5px 10px;
}


/* Addon input compact */

#addon_type,
#addon_pax,
#addon_rate,
#addon_total{
    font-size:14px;
    height:38px;
}


/* Delete button small */

#addonTable .btn-danger{
    font-size:12px;
    padding:4px 8px;
}

/* Addon Table Header Color */

#addonTable thead th,
.table thead th {
    background:#8a5b4d;
    color:white;
    font-size:12px;
    padding:8px;
}

@media(max-width:800px){

    .card-header h5{
        font-size:18px;
    }

    .btn-save{
        width:100%;
    }
}


    /* ===== Responsive ===== */
    @media (max-width: 800px) {
      .page-wrapper        { width: 98%; margin: 8px auto; }
      .punch-header        { flex-direction: column; align-items: flex-start; }
      .date-row            { margin-left: 0; width: 100%; }
      .date-row input[type="date"] { width: 100%; flex: 1; }
      .punch-title         { font-size: 1rem; }
      .table-btn           { font-size: 0.78rem; padding: 4px 10px; }
      .punch-table th,
      .punch-table td      { padding: 5px 6px; font-size: 0.82rem; }
      .grid-table th,
      .grid-table td       { font-size: 0.78rem; padding: 5px 7px; }
    }

    @media (max-width: 480px) {
      .type-btn-group { gap: 4px; }
      .table-btn      { font-size: 0.72rem; padding: 3px 8px; }
    }
  </style>
</head>

<body class="index-page">

  <?php include("include/header.php"); ?>

<main class="main">

 <div class="page-wrapper">
      <div class="card shadow mb-3">

        <?php if(isset($_GET['Status']) && $_GET['Status']=='success'){?>
                    <div class="alert alert-success alert-dismissible">
                        <strong>Success! Party Added Successfully </strong> 
                    </div>
                    
         <?php }?>

         <?php if(isset($_GET['Status']) && $_GET['Status']=='Confirm'){?>
                    <div class="alert alert-success alert-dismissible">
                        <strong>Success! Party Confirm Successfully </strong> 
                    </div>
                   
         <?php }?>

<form action="book_party_process.php" method="post">

        <!-- Header bar -->
          <!-- Header bar -->
            <div class="punch-header">
                <p class="punch-title">Party Booking</p>
                <!-- Party Session Before Date -->
                <div class="date-row">
                    <label>Session</label>
                    <select name="type" class="form-select shadow-sm" style="width:120px;">
                        <option value="Lunch">Day</option>
                        <option value="Dinning">Night</option>
                    </select>
                    <label for="entrydate">📅 Date</label>
                    <input type="date" name="booking_date" value="<?= htmlspecialchars($ToDate) ?>" min="<?= htmlspecialchars($ToDate) ?>" 
                        class="form-control shadow-sm">

                </div>
            </div>

        <div class="card-body">
          <div class="row g-3">
                    <!-- Party Type -->
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">
                            Party Type <span style="colour:red">*</span>
                        </label>
                                                 
                          <select class="form-select" name="party_type" required>
                            <option value="">Select Party Type</option>
                            <?php while ($row = mysqli_fetch_assoc($partytypersl)) {  ?>
                            <option value="<?php echo $row['PartyType']; ?>">
                            <?php echo $row['PartyType']; ?>
                            </option>
                            <?php } ?>

                    </select>
                    </div>

                      <!-- Client Name -->
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">
                            Primary Guest Name <span style="colour:red">*</span>
                        </label>
                        <input type="text"  class="form-control" name="client_name" placeholder="Guest Name" required>

                    </div>

                    <!-- Mobile -->
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">
                            Guest Mobile <span style="colour:red">*</span>
                        </label>
                        <input type="number" class="form-control" name="client_mobile_no" placeholder="Guest Mobile No" required>

                    </div>
                    


                    <!-- Party Attended By -->
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label">
                            Party Attend By <span style="colour:red">*</span>
                        </label>
                        <input type="text" class="form-control" name="attended_name" placeholder="Select or Type Party Attended" required>

                    </div>

                  
                    <!-- Residence -->
                    <div class="col-lg-3 col-md-3">

                        <label class="form-label">
                            Party Reference From
                        </label>
                        <input type="text"  class="form-control" name="reference_name" placeholder="Party Reference From">

                    </div>

                    <!-- No Pax -->
                    <div class="col-lg-2 col-md-2">
                        <label class="form-label">
                            No of Pacs <span style="colour:red">*</span>
                        </label>

                        <input type="number" class="form-control" id="nopacs" name="nopacs" min="1" placeholder="0" required>
                      </div>

                    <!-- Rate Quoted -->
                    <div class="col-lg-3 col-md-3">
                        <label class="form-label">
                            Rate Quoted <span style="colour:red">*</span>
                        </label>

                        <input type="number" class="form-control" id="ratequoted" name="ratequoted" min="1" placeholder="0" required>
                    </div>
                    <!-- Additional Add On -->
                    <div class="col-12">
                        <label class="form-label">Additional Add On</label>
                        <div class="row g-2">
                        <div class="col-md-3">
                            <select id="addon_type" class="form-select">
                            <option value="">Select Type</option>
                            <option value="Hukka">Hukka</option>
                            <option value="Veg">Veg</option>
                            <option value="Non-Veg">Non-Veg</option>
                            <option value="Other">Other</option>
                            </select>

                        </div>
                        <div class="col-md-2"><input type="number" id="addon_pax" class="form-control" placeholder="Pacs">
                        </div>
                        <div class="col-md-2"> <input type="number" id="addon_rate" class="form-control" placeholder="Rate">
                        </div>
                        <div class="col-md-2"><input type="number" id="addon_total" class="form-control"  placeholder="Total" readonly>
                        </div>

                        <div class="col-md-3"><button type="button" class="btn btn-success addon-add-btn" onclick="addAddonRow()"> Add </button>
                         </div>
                    </div>
                     <br>
                    <table class="table table-bordered">
                        <thead> <tr>
                            <th>Type</th>
                            <th>Pacs</th>
                            <th>Rate</th>
                            <th>Total</th>
                            <th>Action</th> </tr>

                        </thead>
                        <tbody id="addonTable"> </tbody>
                        <input type="hidden" name="addon_details" id="addon_details">

                    </table>
                    </div>

                    <!-- Residence Name -->
                    <div class="col-lg-3 col-md-3"> <label class="form-label">Total Amount (A)</label>
                        <input type="number" class="form-control" id="totalamount" name="totalamount" placeholder="0" readonly>
                      </div>

                    <div class="col-lg-3 col-md-3"> <label class="form-label">Additional Amount (B)</label>
                        <input type="number" class="form-control" id="addonamount" name="addonamount" placeholder="0" readonly>
                      </div>

                    <div class="col-lg-3 col-md-3"><label class="form-label">Advance Amount (C)</label>
                      <input type="number" class="form-control" id="advanceamount" name="advanceamount" min="0" placeholder="0">
                    </div>
                    
                    <div class="col-lg-3 col-md-3"><label class="form-label">Due Amount (D=A+B-C)</label>
                      <input type="number" class="form-control" id="dueamount" name="dueamount" placeholder="0" readonly>
                    </div>
                    
                    
                    <!-- Remarks -->
                    <div class="col-12">
                        <label class="form-label">
                            Remarks
                        </label>
                        <textarea class="form-control" rows="2" name="remarks" placeholder="Remarks"></textarea>
                    </div>

                    <!-- Save -->
                    <div class="col-12 text-end mt-4">

                    <?php if(isset($_GET['Client_Name'])){?>

                   <a href="?Confirm=1&Booking_Date=<?=urlencode($_GET['Booking_Date']);?>&Client_Name=<?=urlencode($_GET['Client_Name']);?>
                    &Total_Amount=<?=urlencode($_GET['Total_Amount']);?>">
                    <button type="button" class="btn btn-success"> Confirm </button> </a>


                    <?php } ?>
                        <button type="submit" class="btn btn-danger btn-save">
                            Add Party
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

</main>


  <footer class="footer bg-dark text-white py-3">
    <div class="container text-center">
      <p class="mb-0">&copy; 2026 <strong class="px-1 sitename">lotusleaf</strong> All Rights Reserved</p>
    </div>
  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>
  <div id="preloader"></div>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

  <script>
    /* ===== Numeric helpers ===== */
    function parseNumeric(v) {
      const n = parseFloat(v);
      return Number.isFinite(n) ? n : null;
    }

function calculateAmounts() {

    // Main Party Amount
    let nopacs = Number(document.getElementById('nopacs').value) || 0;
    let ratequoted = Number(document.getElementById('ratequoted').value) || 0;
    let baseAmount = nopacs * ratequoted;

    // Additional Addon Amount
    let addonAmount = Number(document.getElementById('addonamount').value) || 0;
    // Final Total (Party + Addon)
    let finalAmount = baseAmount + addonAmount;

    document.getElementById('totalamount').value = baseAmount;

    // Advance
    let advance = Number(document.getElementById('advanceamount').value) || 0;

    // Validate Advance
    if (advance > finalAmount) {

        alert('Advance Amount cannot be greater than Total Amount');

        advance = finalAmount;

        document.getElementById('advanceamount').value = finalAmount;
    }

    // Due Amount
    let due = finalAmount - advance;
    document.getElementById('dueamount').value = due;

}

// Event Listeners
document.getElementById('nopacs').addEventListener('input', calculateAmounts);
document.getElementById('ratequoted').addEventListener('input', calculateAmounts);
document.getElementById('advanceamount').addEventListener('input', calculateAmounts);

</script>

<script>

let addonGrandTotal = 0;


// addon total calculate

function addonTotal(){

let pax =
Number(document.getElementById("addon_pax").value) || 0;


let rate =
Number(document.getElementById("addon_rate").value) || 0;


document.getElementById("addon_total").value =
pax * rate;

}


document.getElementById("addon_pax")
.addEventListener("input",addonTotal);


document.getElementById("addon_rate")
.addEventListener("input",addonTotal);




// Add Row

function addAddonRow(){


let type =
document.getElementById("addon_type").value;


let pax =
document.getElementById("addon_pax").value;


let rate =
document.getElementById("addon_rate").value;


let total =
document.getElementById("addon_total").value;

if(type=="" || pax=="" || rate=="")
{
    alert("Please fill Add On details");
    return;
}


// Main Party Pax

let mainPax = 
Number(document.getElementById("nopacs").value) || 0;


// Current Addon Pax

let newAddonPax = Number(pax);


// Condition

if(newAddonPax > mainPax)
{
    alert("Add On Pax cannot be greater than No of Pacs ("+mainPax+")");
    return;
}

addonGrandTotal += Number(total);


let row = `
<tr data-total="${total}">
<td>${type}</td>
<td>${pax}</td>
<td>${rate}</td>
<td>${total}</td>
<td><button type="button" class="btn btn-danger btn-sm" onclick="deleteAddonRow(this)">Delete</button></td>


</tr>


`;

document.getElementById("addonTable")
.innerHTML += row;

updateAddonHidden();

// reset
document.getElementById("addon_type").value="";
document.getElementById("addon_pax").value="";
document.getElementById("addon_rate").value="";
document.getElementById("addon_total").value="";



// update total amount
updateFinalAmount();

}


function deleteAddonRow(btn){

let row = btn.closest("tr");
let total =
Number(row.dataset.total);
addonGrandTotal -= total;
row.remove();
updateAddonHidden();
updateFinalAmount();

}


function updateFinalAmount(){

    let baseAmount =
    (Number(document.getElementById("nopacs").value)||0) *
    (Number(document.getElementById("ratequoted").value)||0);

    let finalAddon = addonGrandTotal;
    // display separate amount

    document.getElementById("totalamount").value = baseAmount;
    document.getElementById("addonamount").value = finalAddon;

    let advance =
    Number(document.getElementById("advanceamount").value)||0;

    document.getElementById("dueamount").value =
    (baseAmount + finalAddon) - advance;

}

function clearAddonRows(){
    // remove table rows
    document.getElementById("addonTable").innerHTML = "";

    // reset addon total
    addonGrandTotal = 0;

    document.getElementById("addon_type").value="";
    document.getElementById("addon_pax").value="";
    document.getElementById("addon_rate").value="";
    document.getElementById("addon_total").value="";

}

function updateAddonHidden(){
    let addonData = [];

    document.querySelectorAll("#addonTable tr").forEach(function(row){
        let data = {
            type: row.cells[0].innerText,
            pax: row.cells[1].innerText,
            rate: row.cells[2].innerText,
            total: row.cells[3].innerText

        };
        addonData.push(data);
    });
    document.getElementById("addon_details").value =
    JSON.stringify(addonData);

}
</script>
</body>
</html>

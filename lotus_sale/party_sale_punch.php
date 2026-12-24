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

$entryDate = isset($_GET['entrydate']) ? $_GET['entrydate'] : date('Y-m-d', strtotime('-1 day'));
$ToDate = $entryDate;



//$partysql = "SELECT * FROM party_booking
   //   WHERE Booking_Date ='$ToDate'
     // AND Status='Confirmed'
     // ORDER BY Booking_Date DESC";

$partysql="SELECT PB.*,GROUP_CONCAT(CONCAT( PA.Type, '/', PA.Pacs, '/', PA.Rate) 
        SEPARATOR ','
    ) AS Addon_Details,
    SUM(PA.Amount) AS Additional_Amount
FROM party_booking AS PB
LEFT JOIN party_booking_addon AS PA 
    ON PB.ID = PA.ID
WHERE PB.Booking_Date ='$ToDate'
AND PB.Status = 'Confirmed'
GROUP BY PB.ID
ORDER BY PB.Booking_Date DESC;";      

$partyrsls = mysqli_query($conn, $partysql);


$comresult=mysqli_query($conn,"SELECT * FROM company_master ORDER BY company_id DESC ");

mysqli_close($conn);

$i = 1;
$j = 1;
$TotalNetAmount = 0;
$TotalAmount = 0;
$TotalNet = 0;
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

    /* ===== Card header ===== */
    .punch-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      background: #975844;
      border-radius: 6px 6px 0 0;
    }

    .punch-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: #fff;
      white-space: nowrap;
      margin: 0;
    }

    /* Type buttons */
    .type-btn-group {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }

    .table-btn {
      font-size: 0.82rem;
      padding: 5px 12px;
      border-radius: 20px;
      border: 2px solid transparent;
      font-weight: 600;
      transition: transform 0.15s, border-color 0.15s;
    }

    .table-btn.active {
      border: 2px solid #fff;
      transform: scale(1.06);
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

    /* ===== Punch table ===== */
    .punch-table-wrap {
      overflow-x: auto;
      padding: 12px;
    }

    .punch-table {
      width: 100%;
      min-width: 300px;
      border-collapse: collapse;
      font-size: 0.9rem;
    }

    .punch-table th,
    .punch-table td {
      padding: 7px 10px;
      text-align: center;
      border: 1px solid #dee2e6;
    }

    .punch-table input[type="number"] {
      width: 100%;
      min-width: 80px;
      height: 30px;
      text-align: right;
      border: 1px solid #ced4da;
      border-radius: 4px;
      padding: 2px 6px;
      font-size: 0.88rem;
    }

    /* ===== Grid table ===== */
    .grid-table {
      font-size: 0.85rem;
      min-width: 580px;
    }

    .grid-table th,
    .grid-table td {
      padding: 6px 10px;
      white-space: nowrap;
    }

    /* ===== Save row ===== */
    .save-row {
      padding: 8px 14px 12px;
      text-align: right;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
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

    <!-- ===== Sale Punch Form ===== -->
    <div class="page-wrapper">
      <div class="card shadow mb-3">
        <form action="party_sale_punch_process.php" method="post" enctype="multipart/form-data">

          <!-- Header bar -->
          <div class="punch-header">
            <p class="punch-title">Party Sale Punch</p>

            <!-- Type buttons -->
            <div class="type-btn-group" id="tableButtons">
           
            </div>

            <!-- Date picker -->
            <div class="date-row">
              <label for="entrydate">📅 Date</label>
              <input type="date" name="entrydate" id="entrydate"
                     value="<?= htmlspecialchars($ToDate) ?>"
                     class="form-control shadow-sm" />
              <button type="button" class="btn btn-danger btn-sm" onclick="loadByDate()">Load</button>
            </div>
            
          </div>

          <!-- Punch table -->
          <div class="punch-table-wrap">
            <table class="punch-table table table-bordered table-striped">
              <thead class="table-dark">
                <tr>
                  <th>Action</th>
                  <th>Receivable</th>
                  <th>Write off</th>
                  <th>Remark</th>
                  <th>ID</th>
                  <th>Adv.Received Amount</th>
                  <th>Additional Amount</th>
                  <th>Booking Amount</th>
                  <th>Party Type</th>
                  <th>Primary Guest Name</th>
                  <th>Guest Mobile</th>
                  <th>Additional Details</th>
                  <th>Attend By</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_object($partyrsls)): ?>
                <tr>
                  <td><input type="checkbox"  class="billCheck" data-id="<?= htmlspecialchars($row->ID) ?>" data-client="<?= htmlspecialchars($row->Client_Name) ?>" data-party="<?= htmlspecialchars($row->Party_Type) ?>"
                   data-total="<?= htmlspecialchars($row->Total_Amount) ?>" data-advance="<?= htmlspecialchars($row->Advance_amt) ?>" data-additional="<?= htmlspecialchars($row->Additional_Amount) ?>">
                  </td>
                  <td><input type="number" class="daysale" min="0" value="<?= htmlspecialchars($row->Due_Amount) ?>"></td>
                  <td><input type="number" class="writeoff" placeholder="0" readonly></td>
                  <td><textarea name="saleremarks" placeholder="Remarks"></textarea></td> 
                  <td class="id"><?= htmlspecialchars($row->ID) ?></td>
                  <td class="advance_amt"><?= htmlspecialchars($row->Advance_amt) ?></td>
                  <td class="additional_amt"><?= htmlspecialchars($row->Additional_Amount) ?></td>
                  <td class="total_amount"><?= htmlspecialchars($row->Total_Amount) ?></td>
                  <td><?= htmlspecialchars($row->Party_Type) ?></td>
                  <td><?= htmlspecialchars($row->Client_Name) ?></td>
                  <td><?= htmlspecialchars($row->Client_Mobile_No) ?></td>
                  <td><?= htmlspecialchars($row->Addon_Details) ?></td>
                  <td><?= htmlspecialchars($row->Attended_Name) ?></td>
                  <td><?= htmlspecialchars($row->Status) ?></td>
                </tr>

               <?php endwhile; ?>
              </tbody>
             
            </table>


          </div>

          <!-- Save -->
          <div class="save-row">
            <button type="button" id="addSelected" class="btn btn-success px-4"> Add </button>
          </div>

          <div class="card mt-3 shadow">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Selected Party Sales</h5>
    </div>

    <div class="card-body p-0">

        <table class="table table-bordered table-striped mb-0"
               id="selectedGrid">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Primary Guest Name</th>
                    <th>Party Type</th>
                    <th>Booking Amount</th>
                    <th>Additional Details</th>
                    <th>Adv.Received Amount</th>
                    <th>Receivable</th>
                    <th>Write Off</th>
                    <th>Remark</th>
                    <th>Remove</th>
                </tr>

            </thead>

            <tbody></tbody>

        </table>

    </div>

    <div class="card-footer text-end">

        <button type="button" id="finalSave" class="btn btn-primary"> Final Save

        </button>

    </div>
</div>

        </form>
      </div>
    </div>
    <!-- End Sale Punch Form -->

  
  </main>

  <footer class="footer bg-dark text-white py-3">
    <div class="container text-center">
      <p class="mb-0">&copy; 2025 <strong class="px-1 sitename">lotusleaf</strong> All Rights Reserved</p>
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

  
 function loadByDate() {
      const date = document.getElementById("entrydate").value;
      if (!date) { alert("Please select a date"); return; }
      window.location.href = `?entrydate=${encodeURIComponent(date)}`;
    }
let selectedClients = [];

document.getElementById("addSelected")
.addEventListener("click", function () {

    const checks = document.querySelectorAll(".billCheck:checked");

    if(checks.length === 0)
    {
        alert("Select at least one record");
        return;
    }


    checks.forEach(function(chk){

        let row = chk.closest("tr");
        let client = chk.dataset.client;
         let id = chk.dataset.id;



        if(selectedClients.includes(client))
        {
            chk.checked = false;
            return;
        }


        selectedClients.push(client);


        let party = chk.dataset.party;

        let total = Number(chk.dataset.total) || 0;
        let additional = Number(chk.dataset.additional) || 0;
        let advance = Number(chk.dataset.advance) || 0;


        // Receivable entered value
        let due = Number(row.querySelector(".daysale").value) || 0;


        // Remark
        let remark = row.querySelector("textarea").value;


        // Write Off Calculation
        let writeOff = (total + additional) - advance - due;


        if(writeOff < 0)
        {
            writeOff = 0;
        }



        let html = `

        <tr>
        <td>
        ${id}
        <input type="hidden" name="id[]" value="${id}">
        </td>

        <td>
        ${client}
        <input type="hidden" name="Client_Name[]" value="${client}">
        </td>


        <td>
        ${party}
        <input type="hidden" name="Party_Type[]" value="${party}">
        </td>


        <td>
        ${total}
        <input type="hidden" name="Total_Amount[]" value="${total}">
        </td>


        <td>
        ${additional}
        <input type="hidden" name="Additional_Amount[]" value="${additional}">
        </td>


        <td>
        ${advance}
        <input type="hidden" name="Advance_Amount[]" value="${advance}">
        </td>


        <td>
        ${due}
        <input type="hidden" name="Due_Amount[]" value="${due}">
        </td>


        <td>
        ${writeOff}
        <input type="hidden" name="Write_Off[]" value="${writeOff}">
        </td>


        <td>
        ${remark}
        <input type="hidden" name="Adj_Remark[]" value="${remark}">
        </td>


        <td>
        <button type="button" 
        class="btn btn-outline-danger btn-sm removeRow">
        <i class="bi bi-trash"></i>
        </button>
        </td>


        </tr>

        `;


        document.querySelector("#selectedGrid tbody")
        .insertAdjacentHTML(
            "beforeend",
            html
        );


        chk.checked=false;

    });

});

document.addEventListener(
"click",
function(e){

    if(
        e.target.classList.contains(
        "removeRow"
        )
    ){

        let row =
        e.target.closest("tr");

        let client =
        row.querySelector(
        'input[name="Client_Name[]"]'
        ).value;

        selectedClients =
        selectedClients.filter(
            x => x !== client
        );

        row.remove();
    }

});

document.getElementById("finalSave")
.addEventListener("click", function(){

    let rows =
    document.querySelectorAll(
    "#selectedGrid tbody tr"
    );

    if(rows.length===0)
    {
        alert("No records added.");
        return;
    }

    document.forms[0].submit();

});


document.querySelectorAll(".daysale").forEach(function(input){

    input.addEventListener("input", function(){

        let row = this.closest("tr");


        let totalAmount = parseFloat(
            row.querySelector(".total_amount").innerText
        ) || 0;

        let additional = parseFloat(
            row.querySelector(".additional_amt").innerText
        ) || 0;


        let advanceAmount = parseFloat(
            row.querySelector(".advance_amt").innerText
        ) || 0;


        let receivable = parseFloat(
            this.value
        ) || 0;


        let writeOff = totalAmount + additional - advanceAmount - receivable;


        if(writeOff < 0)
        {
            writeOff = 0;
        }


        row.querySelector(".writeoff").value = writeOff;

    });

});
</script>


</body>
</html>
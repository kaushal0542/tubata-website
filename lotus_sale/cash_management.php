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

$ToDate = date('Y-m-d', strtotime('-1 day'));


$cashsql = "SELECT sp.Type, 'Cash' AS PaymentMode, SUM(sp.Amount) AS Amount
FROM vW_Particular_Master am
LEFT JOIN sale_punch sp 
ON sp.Particulars = am.Particular
AND DATE(sp.CreatedDate) >= DATE_FORMAT('$ToDate', '%Y-%m-01')
AND DATE(sp.CreatedDate) <= '$ToDate'
WHERE  am.Particular LIKE '%CASH%'
AND sp.Amount <> 0
AND sp.Type<>'Lunch'
GROUP BY sp.Type";
       
$cashrsl = mysqli_query($conn, $cashsql);

$openingsql = "SELECT EntryDate, CashInRestaurant FROM cash_management ORDER BY EntryDate DESC LIMIT 1";
$openingrsl = mysqli_query($conn, $openingsql);
$openingrow = mysqli_fetch_assoc($openingrsl);

$OpeningCash = $openingrow['CashInRestaurant'];

mysqli_close($conn);

$i = 1;
//$OpeningCash = 40000;
$TotalCash = 0;
$TotalSaleCash = 0;
$TotalCashinresturent = 0;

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
      width: 70%;
      max-width: 750px;
      margin: 16px auto;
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
      padding: 6px 12px 10px;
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
        <form action="cash_management_process.php" method="post">

          <!-- Header bar -->
          <div class="punch-header">
            <p class="punch-title">Cash Management System</p>

            <!-- Date picker -->
            <div class="date-row">
                <label for="entrydate">📅 Date</label>
                    <input type="date" name="entrydate" value="<?= htmlspecialchars(date('Y-m-d')) ?>" class="form-control shadow-sm" >
                
                    </div>
          </div>

          <!-- Punch table -->
          <div class="punch-table-wrap">
            <table class="punch-table table table-bordered table-striped">
               <thead class="table-dark">
                <tr>
                  <th>Particulars</th>
                  <th>Cash</th>
                </tr>
              </thead>
              <tbody>
                 <tr>
                  <td>Opening Cash</td>
                  <td> <input type="number" name="openingcash" value="<?=$OpeningCash; ?>"readonly>
                  </td>
                </tr>

                <?php while($row = mysqli_fetch_object($cashrsl)): ?>
                <tr><td><?= htmlspecialchars($row->Type) ?>
                    <input type="hidden" name="Type[]" value="<?= htmlspecialchars($row->Type) ?>">
                  </td>
                  <td>
                    <input type="number" class="amount" name="amount[]" value="<?= htmlspecialchars($row->Amount) ?>"
                           data-original="<?= htmlspecialchars($row->Amount) ?>"
                           readonly>
                  </td>
                </tr>
                <?php $i++; 
                $TotalSaleCash += $row->Amount; 
                endwhile; ?>

                 
                <tr>
                  <td><strong>Total Cash Sale (MTD) </strong></td>
                  <td> <strong><input type="number" id="totalCash" name="totalCash" value="<?=$OpeningCash+$TotalSaleCash; ?>" readonly></strong></td>
                </tr>
                <tr>
                <td>Expence</td>
                  <td><input type="number" id="expence" name="expence" min="0"></td>
                </tr>

                <tr>
                   <td>Pending Bill Received  <button type="button" class="btn btn-danger btn-sm" onclick="billdetails()"> + </button>
                  </td>
                   <td><input type="number" id="pendingreceived" name="pendingreceived" min="0"></td>
                </tr>

                <tr>
                  <td>Return Cash Home</td>
                  <td><input type="number" id="returncash" name="returncash" min="0"></td>
                </tr>

                <tr> <td><strong>Total Cash in Resturent</strong></td>
                      <td>
                        <input type="number" id="cashInRestaurant" name="cashInRestaurant" readonly>
                      </td>
                </tr>
              </tbody>
             
            </table>

            <input type="hidden" name="selectedBills" id="selectedBills">
            <input type="hidden" name="selectedAmounts" id="selectedAmounts">
            
             <div class="save-row">
                <input type="submit" class="btn btn-danger px-4" value="Save">
            </div>
          </div>

          <!-- Save -->
         

        </form>
      </div>
    </div>
    <!-- End Sale Punch Form -->


  </main>

  <!-- Bill Details Modal -->
<div class="modal fade" id="billModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Pending Bill Details</h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <div id="billReport">
                    Loading...
                </div>

            </div>

        </div>
    </div>
</div>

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


function calculateTotalCash()
{
    let totalCash = <?=($OpeningCash+$TotalSaleCash)?>;

    document.getElementById("totalCash").value = totalCash;

    calculateRestaurantCash();
}

function calculateRestaurantCash()
{
    let totalCash =
        parseFloat(document.getElementById("totalCash").value) || 0;

    let expence =
        parseFloat(document.getElementById("expence").value) || 0;

    let pendingReceived =
        parseFloat(document.getElementById("pendingreceived").value) || 0;

    let returnCash =
        parseFloat(document.getElementById("returncash").value) || 0;

    let totalRestaurantCash =
        totalCash
        - expence
        - pendingReceived
        - returnCash;

    document.getElementById("cashInRestaurant").value =
        totalRestaurantCash;
}

/* Events */

document.getElementById("expence")
.addEventListener("input", calculateRestaurantCash);

document.getElementById("pendingreceived")
.addEventListener("input", calculateRestaurantCash);

document.getElementById("returncash")
.addEventListener("input", calculateRestaurantCash);


/* Initial load */

calculateTotalCash();


/* Load date */

function loadByDate()
{
    let date =
        document.getElementById("entrydate").value;

    if(!date)
    {
        alert("Please select date");
        return;
    }

    window.location.href =
        '?entrydate='+encodeURIComponent(date);
}


let selectedBillList=[];

function billdetails()
{
    let modal=new bootstrap.Modal(
        document.getElementById('billModal')
    );

    modal.show();

    document.getElementById(
        "billReport"
    ).innerHTML="Loading...";

    fetch("pending_bill_report.php")
    .then(response=>response.text())

    .then(data=>{

        document.getElementById(
            "billReport"
        ).innerHTML=data;

        // Restore checkbox state
        document.querySelectorAll(
            ".billCheck"
        ).forEach(item=>{

            let billNo=
                item.dataset.billno;

            if(
                selectedBillList.includes(
                    billNo
                )
            )
            {
                item.checked=true;
            }
        });

    })

    .catch(error=>{

        document.getElementById(
            "billReport"
        ).innerHTML=
        "Error loading report";

        console.log(error);
    });
}



function receiveBill()
{
    let total=0;

    let billNos=[];
    let amounts=[];

    let checkedBills=
        document.querySelectorAll(
            ".billCheck"
        );

    checkedBills.forEach(item=>{

        let billNo=
            item.dataset.billno;

        let amount=
            parseFloat(
                item.dataset.amount
            ) || 0;

        if(item.checked)
        {
            if(
                !selectedBillList.includes(
                    billNo
                )
            )
            {
                selectedBillList.push(
                    billNo
                );
            }
        }
        else
        {
            selectedBillList=
            selectedBillList.filter(
                x=>x!=billNo
            );
        }
    });

    // Calculate selected bill total
    document.querySelectorAll(
        ".billCheck"
    ).forEach(item=>{

        let billNo=
            item.dataset.billno;

        if(
            selectedBillList.includes(
                billNo
            )
        )
        {
            let amount=
                parseFloat(
                    item.dataset.amount
                ) || 0;

            total+=amount;

            billNos.push(
                billNo
            );

            amounts.push(
                amount
            );
        }

    });

    document.getElementById(
        "pendingreceived"
    ).value=total;

    document.getElementById(
        "selectedBills"
    ).value=billNos.join(",");

    document.getElementById(
        "selectedAmounts"
    ).value=amounts.join(",");

    calculateRestaurantCash();
}

</script>
</body>
</html>

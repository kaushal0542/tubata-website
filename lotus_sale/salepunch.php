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

$name = isset($_GET['name']) ? $_GET['name'] : 'Dinning';

$allowed = ['Dinning', 'Party', 'HomeDelivery'];
if (in_array($name, $allowed)) {
    $condition = "am.$name = 1";
}

$headsql = "SELECT am.Particular,
IFNULL(sp.Amount,0) Amount,
(SELECT IFNULL(SUM(sp2.Amount), 0) FROM sale_punch sp2
            WHERE sp2.Particulars = am.Particular
            AND sp2.Type = '$name'
            AND DATE(sp2.CreatedDate) >= DATE_FORMAT('$ToDate', '%Y-%m-01')
            AND DATE(sp2.CreatedDate) < '$ToDate'
        ) AS NetAmount
FROM vW_Particular_Master am
LEFT JOIN sale_punch sp 
ON sp.Particulars = am.Particular
AND sp.Type='$name'
AND DATE(sp.CreatedDate)='$ToDate'
WHERE am.$name=1
ORDER BY 
  CASE 
    WHEN am.Particular = 'CASH' THEN 1
    WHEN am.Particular = 'CREDIT CARD' THEN 2
    ELSE 3
  END,
  am.Particular ASC";
       
$headrsl = mysqli_query($conn, $headsql);

$sql = "SELECT am.Particular,sp.Entrydate,sp.Type,
IFNULL(sp.Amount,0) Amount,
(SELECT IFNULL(SUM(sp2.Amount), 0) FROM sale_punch sp2
            WHERE sp2.Particulars = am.Particular
            AND DATE(sp2.CreatedDate) >= DATE_FORMAT('$ToDate', '%Y-%m-01')
            AND DATE(sp2.CreatedDate) <= '$ToDate'
        ) AS NetAmount,sp.CreatedBy,sp.CreatedDate
FROM vW_Particular_Master am
LEFT JOIN sale_punch sp 
ON sp.Particulars = am.Particular
WHERE DATE(sp.CreatedDate)='$ToDate'
ORDER BY 
  CASE 
    WHEN am.Particular = 'CASH' THEN 1
    WHEN am.Particular = 'CREDIT CARD' THEN 2
    ELSE 3
  END,
  am.Particular ASC";
$rsls = mysqli_query($conn, $sql);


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
    .page-wrapper {
      width: 90%;
      max-width: 960px;
      margin: 16px auto;
    }

    /* ===== Card header ===== */
    .punch-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      background: #343a40;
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
/* ================= Small Professional Pending Bill ================= */

.pending-table{
    width:100%;
    font-size:12px;
    border-radius:10px;
    overflow:hidden;
    background:#fff;
    border:1px solid #e5e7eb;
    margin-top:10px;
}

.pending-title{
    background:linear-gradient(90deg,#34495e,#2c3e50);
    color:#fff !important;
    font-size:13px;
    font-weight:600;
    letter-spacing:.5px;
    padding:8px !important;
    border:none !important;
}

.pending-table td,
.pending-table th{
    padding:6px 8px !important;
    vertical-align:middle;
    border:1px solid #eef1f4 !important;
}

.pending-table b{
    font-size:12px;
    color:#4b5563;
    font-weight:600;
}

/* Inputs */

.pending-table input[type=text],
.pending-table select,
.pending-table input[type=number],
.pending-table input[type=file]{
    height:30px;
    font-size:12px;
    border-radius:6px;
    border:1px solid #d8dee4;
    padding:4px 8px;
    box-shadow:none;
}

.pending-table input:focus{
    border-color:#0d6efd;
    box-shadow:none;
}

/* Payment area */

.payment-box{
    background:#f8fafc !important;
    width:85px;
    text-align:center;
}

/* Hide default radio */

.payment-box input{
    display:none;
}

/* Compact radio buttons */

.payment-box label{

    margin:0;
    width:100%;
    cursor:pointer;
}

.payment-box span{

    display:block;
    padding:5px;
    border-radius:20px;
    border:1px solid #d8dee4;
    background:white;

    font-size:11px;
    font-weight:600;

    transition:.3s;
}

/* Selected */

.payment-box input:checked + span{

    background:#0d6efd;
    color:white;
    border-color:#0d6efd;
}

.payment-box span:hover{

    background:#f0f4ff;
}

.pending-table input::placeholder{
    color:#a0a8b0;
    font-size:11px;
}
  </style>
</head>

<body class="index-page">

  <?php include("include/header.php"); ?>

  <main class="main">

    <!-- ===== Sale Punch Form ===== -->
    <div class="page-wrapper">
      <div class="card shadow mb-3">
        <form action="sale_punch_process.php" method="post" enctype="multipart/form-data">

          <!-- Header bar -->
          <div class="punch-header">
            <p class="punch-title">Sale Punch</p>

            <!-- Type buttons -->
            <div class="type-btn-group" id="tableButtons">
              <button type="button" class="btn btn-primary table-btn active" data-value="Dinning">Dinning</button>
              <button type="button" class="btn table-btn" style="background:#a34506be;color:white;" data-value="Party">Party</button>
              <button type="button" class="btn table-btn" style="background:#de1515;color:white;" data-value="HomeDelivery">Home Delivery</button>
              <button type="button" class="btn table-btn" style="background:#f39c12;color:white;" data-value="Lunch">Lunch</button>
              <input type="hidden" name="name" id="selectedType" value="<?= htmlspecialchars($name) ?>">
            </div>

            <!-- Date picker -->
            <div class="date-row">
              <label for="entrydate">📅 Date</label>
              <input type="date" name="entrydate" id="entrydate"
                     value="<?= htmlspecialchars($entryDate) ?>"
                     class="form-control shadow-sm" />
              <button type="button" class="btn btn-danger btn-sm" onclick="loadByDate()">Load</button>
            </div>
            
          </div>

          <!-- Punch table -->
          <div class="punch-table-wrap">
            <table class="punch-table table table-bordered table-striped">
              <thead id="dynamicHeader" class="table-dark">
                <tr><th colspan="3"><?= htmlspecialchars($name) ?></th></tr>
              </thead>
              <thead class="table-dark">
                <tr>
                  <th>Particulars</th>
                  <th>Day Sale</th>
                  <th>MTD</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_object($headrsl)): ?>
                <tr>
                  <td>
                    <?= htmlspecialchars($row->Particular) ?>
                    <input type="hidden" name="particulars[]" value="<?= htmlspecialchars($row->Particular) ?>">
                  </td>
                  <td>
                    <input type="number" class="daysale" name="daysale[]" min="0" oninput="calculateNet(this)">
                  </td>
                  <td>
                    <input type="number" class="netamount" name="netamount[]"
                           value="<?= htmlspecialchars($row->NetAmount) ?>"
                           data-original="<?= htmlspecialchars($row->NetAmount) ?>"
                           readonly>
                  </td>
                </tr>
                <?php
                  $j++;
                  $TotalNetAmount += $row->NetAmount;
                endwhile; ?>
              </tbody>
              <tfoot class="table-dark">
                <tr>
                  <th>Net Sale (Day &amp; Till)</th>
                  <th id="totalDaySale">0.00</th>
                  <th id="totalNetAmount"><?= number_format($TotalNetAmount, 2) ?></th>
                </tr>
              </tfoot>
            </table>

<table class="table pending-table">

<thead>

<tr>

<th colspan="4" class="pending-title">
<i class="bi bi-receipt-cutoff"></i>
Pending Bill
</th>

<td class="payment-box">

<label>
<input type="radio"
name="payment_type[]"
value="Cash"
checked>

<span>Cash</span>
</label>

</td>

<td class="payment-box">

<label>
<input type="radio"
name="payment_type[]"
value="BTC">

<span>BTC</span>
</label>

</td>

</tr>

</thead>

<tbody>

<tr>

<td width="8%"><b>Bill</b></td>

<td width="15%">
<input type="text"
class="form-control"
name="bill_no[]"
placeholder="No">
</td>

<td width="8%"><b>Ref</b></td>

<td width="15%">
<input type="text"
class="form-control"
name="reference[]"
placeholder="Reference">
</td>

<td width="8%"><b>Amount</b></td>

<td width="15%">
<input type="number"
class="form-control"
name="bill_amount[]"
placeholder="0.00">
</td>

</tr>

<tr>


<td width="8%"><b>File</b></td>

<td width="15%">
<input type="file" name="attachment[]" id="attachment" class="form-control" />
                    <small id="fileError" style="color: red; display: none;">
                    Invalid file name! Avoid special characters like , ! @ # $ % ^ & * ( ) + =
                    </small>
</td>

<td width="8%" id="companyLabel" style="display:none;"><b>Company</b></td>
<td width="15%" id="companyField" style="display:none;">
    <select class="form-control" name="company[]">
        <option value="">Select Company</option>

        <?php
        while($row = mysqli_fetch_assoc($comresult))
        {
        ?>
            <option value="<?php echo $row['company_id']; ?>">
                <?php echo $row['company_name']; ?>
            </option>
        <?php
        }
        ?>
    </select>
</td>
<td colspan="2">
<input type="text"
class="form-control"
name="remark[]"
placeholder="Remark">
</td>

</tr>

</tbody>

</table>
          </div>

          <!-- Save -->
          <div class="save-row">
            <input type="submit" class="btn btn-danger px-4" value="Save">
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

    function calculateNet(input) {
      const row = input.closest("tr");
      const daysale = parseNumeric(row.querySelector(".daysale").value) ?? 0;
      const netEl   = row.querySelector(".netamount");
      const orig    = parseNumeric(netEl.getAttribute("data-original")) ?? 0;
      netEl.value   = (orig + daysale).toFixed(2);
      updateTotals();
    }

    function updateTotals() {
      let totalDay = 0, totalNet = 0;
      document.querySelectorAll(".daysale").forEach(i  => { totalDay += parseNumeric(i.value)  ?? 0; });
      document.querySelectorAll(".netamount").forEach(i => { totalNet += parseNumeric(i.value) ?? 0; });
      document.getElementById("totalDaySale").textContent   = totalDay.toFixed(2);
      document.getElementById("totalNetAmount").textContent = totalNet.toFixed(2);
    }

    updateTotals();

    /* ===== Type buttons ===== */
    const buttons       = document.querySelectorAll('.table-btn');
    const dynamicHeader = document.querySelector('#dynamicHeader th');
    const tableBody     = document.querySelector(".punch-table tbody");
    const tableFooter   = document.querySelector(".punch-table tfoot");
    const hiddenInput   = document.getElementById("selectedType");

    const headerColors = {
      Dinning:      '#0f6da8',
      Party:        '#a34506be',
      HomeDelivery: '#de1515',
      Lunch: '#f39c12'
    };

    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const value = btn.getAttribute('data-value');
        const date  = document.getElementById("entrydate").value;

        hiddenInput.value = value;
        dynamicHeader.textContent = value;
        dynamicHeader.style.backgroundColor = headerColors[value] || '#343a40';
        dynamicHeader.style.color = 'white';

        fetch(`fetch_netamount.php?name=${encodeURIComponent(value)}&entrydate=${encodeURIComponent(date)}`)
          .then(res => res.text())
          .then(html => {
            tableBody.innerHTML   = "";
            tableFooter.innerHTML = "";

            const temp = document.createElement("tbody");
            temp.innerHTML = html;
            const rows = temp.querySelectorAll("tr");

            rows.forEach((row, index) => {
              if (index < rows.length - 1) tableBody.appendChild(row);
              else tableFooter.appendChild(row);
            });

            /* Re-seed data-original after dynamic load */
            document.querySelectorAll(".netamount").forEach(input => {
              if (!input.getAttribute("data-original")) {
                input.setAttribute("data-original", input.value || "0");
              }
            });

            updateTotals();
          });
      });
    });

    /* Activate the correct button on page load */
    const currentType = <?= json_encode($name) ?>;
    const activeBtn = [...buttons].find(b => b.getAttribute('data-value') === currentType);
    if (activeBtn) activeBtn.click();

    /* ===== Load by date ===== */
    function loadByDate() {
      const date = document.getElementById("entrydate").value;
      const type = document.getElementById("selectedType").value;
      if (!date) { alert("Please select a date"); return; }
      window.location.href = `?entrydate=${encodeURIComponent(date)}&name=${encodeURIComponent(type)}`;
    }
  </script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const paymentRadios = document.querySelectorAll(
        'input[name="payment_type[]"]'
    );

    function toggleCompany() {
        let selected = document.querySelector(
            'input[name="payment_type[]"]:checked'
        ).value;

        if (selected === "BTC") {
            document.getElementById("companyLabel").style.display = "";
            document.getElementById("companyField").style.display = "";
        } else {
            document.getElementById("companyLabel").style.display = "none";
            document.getElementById("companyField").style.display = "none";
        }
    }

    paymentRadios.forEach(radio => {
        radio.addEventListener("change", toggleCompany);
    });

    toggleCompany(); // initialize on page load
});
</script>



</body>
</html>

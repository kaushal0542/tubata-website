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

$entrydate = isset($_GET['entrydate']) ? $_GET['entrydate'] : date('Y-m-d');
$date = date('Y-m-d', strtotime('-1 day'));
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
            AND DATE(sp2.CreatedDate) < '$entrydate'
        ) AS NetAmount
FROM vW_Particular_Master am
LEFT JOIN sale_punch sp 
ON sp.Particulars = am.Particular
AND sp.Type='$name'
AND DATE(sp.CreatedDate)='$entrydate'
WHERE am.$name=1
ORDER BY 
  CASE 
    WHEN am.Particular = 'CASH' THEN 1
    WHEN am.Particular = 'CREDIT CARD' THEN 2
    ELSE 3
  END,
  am.Particular ASC";
       
$headrsl = mysqli_query($conn, $headsql);
mysqli_close($conn);

$i=1;
$j=1;
$TotalNetAmount = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>lotusleaf</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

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
    /* ── Card: fluid width with a max cap ── */
    .sale-card {
      width: 95%;
      max-width: 900px;
      margin: 10px auto;
    }

    /* ── Active type button ── */
    .table-btn.active {
      border: 2px solid black;
      transform: scale(1.05);
    }

    /* ── Toolbar: wraps on small screens ── */
    .sale-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      padding: 8px;
    }

    .sale-toolbar .btn-group-wrap {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }

    .sale-toolbar .date-wrap {
      display: flex;
      align-items: center;
      gap: 6px;
      flex-wrap: wrap;
    }

    /* ── Table: horizontal scroll on tiny screens ── */
    .table-responsive-wrap {
      width: 100%;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      padding: 0 10px;
      box-sizing: border-box;
    }

    .sale-table {
      width: 100%;
      min-width: 300px;
      margin: 10px auto;
      text-align: center;
    }

    /* ── Number inputs fill their cell ── */
    .sale-table input[type="number"] {
      width: 100%;
      min-width: 70px;
      height: 30px;
      text-align: right;
      box-sizing: border-box;
    }

    /* ── Date input ── */
    #entrydate {
      width: 100%;
      max-width: 180px;
      font-weight: 500;
    }

    /* ── Save button row ── */
    .save-row {
      width: 100%;
      padding: 10px;
      text-align: right;
      box-sizing: border-box;
    }

    /* ── Mobile overrides ── */
    @media (max-width: 576px) {
      .sale-toolbar {
        flex-direction: column;
        align-items: flex-start;
      }

      .sale-toolbar .date-wrap {
        width: 100%;
      }

      #entrydate {
        max-width: 100%;
      }

      .table-btn {
        font-size: 13px;
        padding: 4px 8px;
      }

      .sale-table thead th,
      .sale-table tfoot th {
        font-size: 14px;
      }

      .sale-table td,
      .sale-table th {
        padding: 4px 6px;
        font-size: 13px;
      }

      .save-row {
        text-align: center;
      }

      .save-row .btn {
        width: 100%;
      }
    }
  </style>
</head>

<body class="index-page">

<?php include("include/header.php"); ?>

  <main class="main">

    <div class="card shadow mb-2 sale-card">

      <!-- Page title -->
      <div class="card-header" style="background:#d6a3a3; font-size:clamp(16px,4vw,22px); font-weight:bold; display:flex; align-items:center; justify-content:center;">
        PROJECT SALE UPDATE
      </div>

      <form action="sale_modify_process.php" method="post">

        <!-- Toolbar -->
        <div class="card-header bg-gradient-danger sale-toolbar">

          <!-- Type buttons -->
          <div class="btn-group-wrap">
            <button type="button" class="btn btn-primary table-btn active" data-value="Dinning">Dinning</button>
            <button type="button" class="btn btn-success table-btn" data-value="Party">Party</button>
            <button type="button" class="btn table-btn" style="background:#ce9465; color:white;" data-value="HomeDelivery">Home Delivery</button>
            <input type="hidden" name="name" id="selectedType" value="Dinning">
          </div>

          <!-- Date picker -->
          <div class="date-wrap">
            <label for="entrydate" class="fw-bold mb-0" style="font-size:14px; white-space:nowrap;">&#128197; Date</label>
            <input type="date" name="entrydate" id="entrydate"
              value="<?=date('Y-m-d');?>"
              class="form-control shadow-sm" />
          </div>

        </div>

        <!-- Table -->
        <div class="table-responsive-wrap">
          <table class="table table-bordered table-striped sale-table" cellpadding="5" cellspacing="0">
            <thead id="dynamicHeader" class="table-dark" style="font-size:clamp(14px,3vw,20px); text-align:center;">
              <tr><th colspan="3">Dinning</th></tr>
            </thead>
            <thead class="table-dark">
              <tr>
                <th>Particulars</th>
                <th>Day Sale</th>
                <th>MTD</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = mysqli_fetch_object($headrsl)){ ?>
              <tr>
                <td>
                  <?=$row->Particular;?>
                  <input type="hidden" name="particulars[]" value="<?=$row->Particular;?>" />
                </td>
                <td>
                  <input type="number" class="daysale" name="daysale[]" min="0"
                    value="<?=$row->Amount;?>" oninput="calculateNet(this)" />
                </td>
                <td>
                  <input type="number" class="netamount" name="netamount[]"
                    value="<?=$row->NetAmount;?>" readonly />
                </td>
              </tr>
              <?php
                $j++;
                $TotalNetAmount += $row->NetAmount;
              } ?>
            </tbody>
            <tfoot>
              <tr>
                <th>Net Sale (Day &amp; Till)</th>
                <th id="totalDaySale"><?=number_format(0,2);?></th>
                <th id="totalNetAmount"><?=number_format($TotalNetAmount,2);?></th>
              </tr>
            </tfoot>
          </table>
        </div>

        <!-- Save -->
        <div class="save-row">
          <input type="submit" class="btn btn-danger" value="Save" />
        </div>

      </form>
    </div>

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
    function parseNumeric(v) {
      const n = parseFloat(v);
      return Number.isFinite(n) ? n : null;
    }

    function calculateNet(input) {
      const row = input.closest("tr");
      const daysale = parseNumeric(row.querySelector(".daysale").value) ?? 0;

      let originalNet = parseNumeric(row.querySelector(".netamount").getAttribute("data-original"));
      originalNet = originalNet ?? parseNumeric(row.querySelector(".netamount").value);
      originalNet = originalNet ?? 0;

      row.querySelector(".netamount").value = (originalNet + daysale).toFixed(2);
      updateTotals();
    }

    function updateTotals() {
      let totalDaySale = 0, totalNetAmount = 0;

      document.querySelectorAll(".daysale").forEach(input => {
        totalDaySale += parseNumeric(input.value) ?? 0;
      });
      document.querySelectorAll(".netamount").forEach(input => {
        totalNetAmount += parseNumeric(input.value) ?? 0;
      });

      document.getElementById("totalDaySale").textContent = totalDaySale.toFixed(2);
      document.getElementById("totalNetAmount").textContent = totalNetAmount.toFixed(2);
    }

    function storeOriginals() {
      document.querySelectorAll(".netamount").forEach(input => {
        if (input.getAttribute("data-original") === null) {
          input.setAttribute("data-original", input.value ?? "0");
        }
      });
    }

    storeOriginals();
    updateTotals();
  </script>

  <script>
    const buttons = document.querySelectorAll('.table-btn');
    const dynamicHeader = document.getElementById('dynamicHeader').querySelector('th');
    const tableBody = document.querySelector("table tbody");
    const tableFooter = document.querySelector("table tfoot");
    const hiddenInput = document.getElementById("selectedType");

    const colorMap = {
      Dinning: '#0f6da8',
      Party: '#099e13',
      HomeDelivery: '#ce9465'
    };

    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const value = btn.getAttribute('data-value');
        hiddenInput.value = value;
        dynamicHeader.textContent = value;
        dynamicHeader.style.backgroundColor = colorMap[value] || '#333';
        dynamicHeader.style.color = 'white';

        const entrydate = document.getElementById("entrydate").value;

        fetch("sale_modify_amount.php?name=" + value + "&entrydate=" + entrydate)
          .then(res => res.text())
          .then(html => {
            tableBody.innerHTML = "";
            tableFooter.innerHTML = "";

            const tempDiv = document.createElement("tbody");
            tempDiv.innerHTML = html;

            const rows = tempDiv.querySelectorAll("tr");
            rows.forEach((row, index) => {
              if (index < rows.length - 1) {
                tableBody.appendChild(row);
              } else {
                tableFooter.appendChild(row);
              }
            });

            storeOriginals();
            updateTotals();
          });
      });
    });

    document.querySelector('.table-btn.active').click();
  </script>

</body>
</html>

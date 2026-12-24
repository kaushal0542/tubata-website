<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
include("config.php");
$conn = mysqli_connect($server, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/*
 * Save cash entries in this same file.
 * Table columns based on the supplied cash_save table structure.
 */
$saveMessage = '';
$saveError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_cash_entries'])) {
    $entryDate = trim($_POST['entrydate'] ?? '');
    $particulars = $_POST['particular'] ?? [];
    $terms = $_POST['term'] ?? [];
    $amounts = $_POST['amount'] ?? [];
    $remarks = $_POST['remark'] ?? [];
    $generatedBy = (string)($_SESSION['username'] ?? '');

    $dateObject = DateTime::createFromFormat('!Y-m-d', $entryDate);
    if (!$dateObject || $dateObject->format('Y-m-d') !== $entryDate) {
        $saveError = 'Please select a valid date.';
    } elseif (
        !is_array($particulars) || !is_array($terms) ||
        !is_array($amounts) || !is_array($remarks) ||
        count($particulars) < 1 ||
        count($terms) !== count($particulars) ||
        count($amounts) !== count($particulars) ||
        count($remarks) !== count($particulars)
    ) {
        $saveError = 'Please add at least one complete cash entry.';
    } else {
        try {
            mysqli_begin_transaction($conn);

            $insertSql = "INSERT INTO cash_save
                (Entry_Date, Particular, DC, DebitAmt, CreditAmt, Narration, `sysdate`, genby)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)";
            $stmt = mysqli_prepare($conn, $insertSql);

            foreach ($particulars as $i => $particularValue) {
                $particular = trim((string)$particularValue);
                $dc = strtoupper(trim((string)($terms[$i] ?? '')));
                $amountValue = filter_var($amounts[$i] ?? null, FILTER_VALIDATE_FLOAT);
                $narration = trim((string)($remarks[$i] ?? ''));

                if (
                    $particular === '' ||
                    !in_array($dc, ['DR', 'CR'], true) ||
                    $amountValue === false ||
                    $amountValue <= 0
                ) {
                    throw new RuntimeException('An entry has an invalid Particular, Term, or Amount.');
                }

                $debitAmt = ($dc === 'DR') ? (float)$amountValue : 0.00;
                $creditAmt = ($dc === 'CR') ? (float)$amountValue : 0.00;

                mysqli_stmt_bind_param(
                    $stmt,
                    'sssddss',
                    $entryDate,
                    $particular,
                    $dc,
                    $debitAmt,
                    $creditAmt,
                    $narration,
                    $generatedBy
                );
                mysqli_stmt_execute($stmt);
            }

            mysqli_stmt_close($stmt);
            mysqli_commit($conn);

            // Post/Redirect/Get avoids duplicate saves on browser refresh.
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?saved=1');
            exit;
        } catch (Throwable $e) {
            if (isset($stmt) && $stmt instanceof mysqli_stmt) {
                mysqli_stmt_close($stmt);
            }
            mysqli_rollback($conn);
            $saveError = 'Save failed: ' . $e->getMessage();
        }
    }
}

if (isset($_GET['saved']) && $_GET['saved'] === '1') {
    $saveMessage = 'Cash entries saved successfully.';
}

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tubata - Cash Management</title>
<link rel="icon" href="assets/img/logo.png" type="image/png">
<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/main.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>
/* Scoped styles: preserve the existing Tubata header, sidebar and site theme. */
.cash-page section.cash-card{padding:0!important;margin:0!important}
.cash-page section.cash-entry{padding:14px 16px!important;margin:0!important}
.cash-page .cash-titlebar h2{color:#fff!important}
.cash-page .cash-date,.cash-page .cash-date label{color:#fff!important}
.cash-page{width:min(1000px,calc(100% - 28px));margin:28px auto 36px}
.cash-card{background:#fff;border:1px solid #ded7d1;border-radius:8px;overflow:hidden;box-shadow:0 5px 18px #3a21151c}
.cash-titlebar{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:12px 16px;background:#8b5c4d;color:#fff}
.cash-titlebar h2{font-size:20px;font-weight:700;margin:0}
.cash-date{display:flex;align-items:center;gap:9px;font-weight:700}
.cash-date input{width:175px;max-width:100%;padding:7px 9px;border:1px solid #d8b99e;border-radius:7px;background:#fff;color:#222}
.cash-entry{padding:18px 16px;border-bottom:1px solid #e4e7eb}
.cash-entry h3{font-size:16px;font-weight:700;margin:0 0 14px}
.cash-entry-grid{display:grid;grid-template-columns:1fr 1.45fr .7fr 1.5fr auto;gap:12px;align-items:end}
.cash-field label{display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#4b403c}
.cash-field input,.cash-field select{width:100%;min-width:0;height:42px;padding:8px 10px;border:1px solid #d9bca3;border-radius:7px;background:#fff;color:#222}
.cash-add{height:42px;padding:0 18px;background:#4472c4;color:#fff;border:0;border-radius:6px;font-weight:700;white-space:nowrap}
.cash-table-wrap{width:100%;overflow-x:auto}
.cash-table{width:100%;min-width:650px;border-collapse:collapse;margin:0}
.cash-table th,.cash-table td{padding:11px 13px;border:1px solid #d5d9de;vertical-align:middle}
.cash-table thead th{background:#212529;color:#fff;font-size:13px;text-transform:uppercase;letter-spacing:.02em}
.cash-table tbody tr:nth-child(even){background:#f3f3f3}
.cash-table .number{text-align:right;font-variant-numeric:tabular-nums}
.cash-term{display:inline-block;padding:3px 8px;border-radius:4px;background:#e2f0d9;color:#185c37;font-size:12px;font-weight:700}
.cash-delete{padding:5px 10px;border:1px solid #ffc9c9;border-radius:5px;background:#fff0f0;color:#b40000;font-size:13px;font-weight:700}
.cash-total td{background:#e2f0d9;font-weight:700}
.cash-total .number{color:#185c37;font-size:16px}
.cash-actions{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:16px;background:#fff}
.cash-help{color:#777;font-size:12px;margin:0}
.cash-save{min-width:130px;padding:10px 22px;background:#dc3545;color:#fff;border:0;border-radius:6px;font-weight:700}
.cash-empty{text-align:center;color:#777;padding:22px!important}
@media(max-width:850px){
 .cash-page{width:calc(100% - 16px);margin:12px auto}
 .cash-card{padding:0!important}
 .cash-entry-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .cash-field.remark{grid-column:1/-1}
 .cash-add{width:100%}
}
@media(max-width:480px){
 .cash-titlebar{align-items:flex-start;flex-direction:column;padding:12px}
 .cash-titlebar h2{font-size:18px}
 .cash-date{width:100%;justify-content:space-between}
 .cash-date input{flex:1;width:auto}
 .cash-entry{padding:14px 12px}
 .cash-entry-grid{grid-template-columns:1fr}
 .cash-field.remark{grid-column:auto}
 .cash-actions{align-items:stretch;flex-direction:column}
 .cash-save{width:100%}
}
</style>
</head>
<body class="index-page">
<?php include("include/header.php"); ?>
<main class="main">
<div class="cash-page">
 <section class="cash-card">
  <?php if ($saveMessage !== ''): ?>
   <div class="alert alert-success m-3 mb-0" role="status"><?= htmlspecialchars($saveMessage, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
  <?php if ($saveError !== ''): ?>
   <div class="alert alert-danger m-3 mb-0" role="alert"><?= htmlspecialchars($saveError, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
 
  <div class="cash-titlebar">
   <h2>Cash Management System</h2>
   <div class="cash-date"><label for="entrydate">📅 Date</label>
    <input type="date" id="entrydate" name="entrydate" value="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>">
   </div>
  </div>

  <form id="cashEntryForm" action="" method="post">
   <input type="hidden" name="entrydate" id="submittedDate" value="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>">
   <input type="hidden" name="save_cash_entries" value="1">
   <section class="cash-entry">
    <h3>Add Cash Entry</h3>
    <div class="cash-entry-grid">
     <div class="cash-field">
      <label for="entryAmount">Amount</label>
      <input type="number" id="entryAmount" min="0.01" step="0.01" placeholder="Enter amount" inputmode="decimal">
     </div>
     <div class="cash-field">
      <label for="entryType">Type</label>
      <select id="entryType">
       <option>Expense</option>
       <option>Home Cash Return</option>
       <option>Home Cash Received</option>
       <option>Pending Payment Received</option>  
       <option>Sale</option>      
      </select>
     </div>
     <div class="cash-field">
      <label for="entryTerm">Term</label>
      <select id="entryTerm"><option value="DR">DR</option><option value="CR">CR</option></select>
     </div>
     <div class="cash-field remark">
      <label for="entryRemark">Remark</label>
      <input type="text" id="entryRemark" maxlength="250" placeholder="Enter remark">
     </div>
     <button type="button" class="cash-add" id="addCashEntry"><i class="bi bi-plus-lg"></i> Add</button>
    </div>
   </section>

   <div class="cash-table-wrap">
    <table class="cash-table">
     <thead><tr><th style="width:65px">Sno</th><th>Particular</th><th style="width:90px">Term</th><th class="number" style="width:140px">Amount</th><th>Remark</th><th style="width:95px">Action</th></tr></thead>
     <tbody id="cashEntries">
      <tr><td colspan="6" class="cash-empty">No entries added yet.</td></tr>
     </tbody>
     <tfoot><tr class="cash-total"><td colspan="3" style="text-align:right">Total</td><td id="cashEntryTotal" class="number">0.00</td><td colspan="2"></td></tr></tfoot>
    </table>
   </div>
   <div id="cashHiddenFields"></div>
   <div class="cash-actions">
    <p class="cash-help">Add each transaction, review the entries, then save.</p>
    <button type="submit" class="cash-save">Save</button>
   </div>
  </form>
 </section>
</div>
</main>
<footer class="footer bg-dark text-white py-3"><div class="container text-center"><p class="mb-0">&copy; <?= date('Y') ?> <strong class="px-1 sitename">Tubata</strong> All Rights Reserved</p></div></footer>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
(() => {
 const amount = document.getElementById('entryAmount');
 const type = document.getElementById('entryType');
 const term = document.getElementById('entryTerm');
 const remark = document.getElementById('entryRemark');
 const tbody = document.getElementById('cashEntries');
 const totalCell = document.getElementById('cashEntryTotal');
 const hidden = document.getElementById('cashHiddenFields');
 const form = document.getElementById('cashEntryForm');
 const date = document.getElementById('entrydate');
 const submittedDate = document.getElementById('submittedDate');
 let rows = [];

 function addHidden(name, value) {
   const input = document.createElement('input');
   input.type = 'hidden'; input.name = name; input.value = value;
   hidden.appendChild(input);
 }
 function render() {
   tbody.replaceChildren(); hidden.replaceChildren();
   let total = 0;
   if (!rows.length) {
     const tr = document.createElement('tr');
     const td = document.createElement('td');
     td.colSpan = 6; td.className = 'cash-empty'; td.textContent = 'No entries added yet.';
     tr.appendChild(td); tbody.appendChild(tr);
   }
   rows.forEach((item, index) => {
     total += item.amount;
     const tr = document.createElement('tr');
     [String(index + 1), item.type, item.term, item.amount.toFixed(2), item.remark].forEach((value, col) => {
       const td = document.createElement('td');
       if (col === 3) td.className = 'number';
       if (col === 2) {
         const badge = document.createElement('span'); badge.className = 'cash-term'; badge.textContent = value; td.appendChild(badge);
       } else td.textContent = value;
       tr.appendChild(td);
     });
     const action = document.createElement('td');
     const del = document.createElement('button');
     del.type = 'button'; del.className = 'cash-delete'; del.textContent = 'Delete';
     del.addEventListener('click', () => { rows.splice(index, 1); render(); });
     action.appendChild(del); tr.appendChild(action); tbody.appendChild(tr);

     addHidden('particular[]', item.type);
     addHidden('term[]', item.term);
     addHidden('amount[]', item.amount.toFixed(2));
     addHidden('remark[]', item.remark);
   });
   totalCell.textContent = total.toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2});
   addHidden('totalAmount', total.toFixed(2));
   submittedDate.value = date.value;
 }
 document.getElementById('addCashEntry').addEventListener('click', () => {
   const value = Number(amount.value);
   if (!Number.isFinite(value) || value <= 0) { alert('Please enter an amount greater than zero.'); amount.focus(); return; }
   rows.push({amount:value, type:type.value, term:term.value, remark:remark.value.trim()});
   amount.value = ''; remark.value = ''; render(); amount.focus();
 });
 date.addEventListener('change', () => { submittedDate.value = date.value; });
 form.addEventListener('submit', event => {
   if (!rows.length) { event.preventDefault(); alert('Please add at least one entry before saving.'); }
 });
 render();
})();
</script>
</body>
</html>

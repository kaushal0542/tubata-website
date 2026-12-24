<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

require_once "config.php";

$conn = mysqli_connect($server, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

/* Validate date filters */
$defaultFrom = date('Y-m-d', strtotime('-30 days'));
$defaultTo = date('Y-m-d');

$fromDate = $_GET['fromdate'] ?? $defaultFrom;
$toDate   = $_GET['todate'] ?? $defaultTo;

$isValidDate = static function ($date) {
    if (!is_string($date)) {
        return false;
    }
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
};

if (!$isValidDate($fromDate)) {
    $fromDate = $defaultFrom;
}
if (!$isValidDate($toDate)) {
    $toDate = $defaultTo;
}

$rows = [];
$totalDebitAmt = 0.0;
$totalCreditAmt = 0.0;
$totalBalance = 0.0;
$queryError = '';

if ($fromDate > $toDate) {
    $queryError = 'From date cannot be later than To date.';
} else {
    $sql = "SELECT SNo, Entry_Date, Particular, DC, DebitAmt, CreditAmt, Narration, genby
            FROM cash_save
            WHERE Entry_Date BETWEEN ? AND ?
            ORDER BY Entry_Date ASC, SNo ASC";

    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $fromDate, $toDate);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $runningBalance = 0.0;
        while ($row = mysqli_fetch_assoc($result)) {
            $debit = (float)($row['DebitAmt'] ?? 0);
            $credit = (float)($row['CreditAmt'] ?? 0);
            $row['DebitAmt'] = $debit;
            $row['CreditAmt'] = $credit;
            $totalDebitAmt += $debit;
            $totalCreditAmt += $credit;
            $runningBalance += $debit - $credit;
            $row['Balance'] = $runningBalance;
            $rows[] = $row;
             }

        $totalBalance = $totalDebitAmt - $totalCreditAmt;     

        mysqli_stmt_close($stmt);
    } else {
        $queryError = 'Unable to prepare the ledger query.';
    }
}

function h($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>lotusleaf - Cash Ledger</title>
  <link rel="icon" href="assets/img/logo.png" type="image/png">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    html, body { min-height:100%; margin:0; }
    body { display:flex; flex-direction:column; background:#f4f5f7; }
    .main { flex:1; }
    .ledger-page { width:min(1250px, calc(100% - 28px)); margin:20px auto 28px; }
    /* Override global theme section spacing that created the blank area above the ledger header. */
    .ledger-page > .ledger-card,
    section.ledger-card { padding:0 !important; margin:0 !important; border:1px solid #e0e3e7; border-radius:9px; overflow:hidden; background:#fff; box-shadow:0 5px 18px rgba(0,0,0,.07); }
    .ledger-card > .ledger-header { margin:0 !important; }
    .ledger-card > .ledger-toolbar { margin:0 !important; }
    .ledger-header { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; padding:13px 16px; background:#70401f; color:#fff; }
    .ledger-title { margin:0; font-size:20px; font-weight:700; color:#fff; }
    .date-filter { display:flex; flex-wrap:wrap; align-items:center; gap:8px; margin:0; }
    .date-filter label { margin:0; color:#fff; font-size:13px; font-weight:600; }
    .date-filter input { padding:6px 8px; border:1px solid #d8b99e; border-radius:5px; background:#fff; color:#222; }
    .ledger-table-wrap { max-height:65vh; overflow:auto; }
    .ledger-table { min-width:850px; margin:0; font-size:13px; }
    .ledger-table th, .ledger-table td { white-space:nowrap; vertical-align:middle; }
    .ledger-table thead th { position:sticky; top:0; z-index:2; background:#212529; color:#fff; }
    .ledger-table .num { text-align:right; font-variant-numeric:tabular-nums; }
    .ledger-table tfoot th { position:sticky; bottom:0; z-index:1; background:#e2f0d9; }
    .ledger-toolbar { padding:10px 14px; border-bottom:1px solid #e5e7eb; color:#687385; font-size:12px; }
    .ledger-footer { margin-top:auto; }
    @media(max-width:650px) {
      .ledger-page { width:calc(100% - 14px); margin:8px auto 16px; }
      .ledger-header { align-items:stretch; flex-direction:column; padding:12px; }
      .ledger-title { font-size:18px; }
      .date-filter { display:grid; grid-template-columns:55px minmax(0,1fr); }
      .date-filter input { width:100%; min-width:0; }
      .date-filter button { grid-column:1/-1; width:100%; }
      .ledger-table-wrap { max-height:70vh; }
    }

    .ledger-table {
    width: 100%;
    min-width: 1200px;
    table-layout: fixed;
}

.ledger-table th,
.ledger-table td {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    vertical-align: middle;
}
  </style>
</head>
<body class="index-page">
<?php include("include/header.php"); ?>

<main class="main">
  <div class="ledger-page">
    <section class="ledger-card">
      <header class="ledger-header">
        <h1 class="ledger-title">Cash Ledger</h1>
        <form method="get" class="date-filter">
          <label for="fromdate">From</label>
          <input id="fromdate" type="date" name="fromdate" value="<?= h($fromDate) ?>" required>
          <label for="todate">To</label>
          <input id="todate" type="date" name="todate" value="<?= h($toDate) ?>" required>
          <button type="submit" class="btn btn-danger btn-sm">Generate</button>
          <button type="submit" class="btn btn-success btn-sm"
                  formaction="cash_ledger_export.php" formmethod="get"
                  title="Export to Excel" aria-label="Export to Excel">
            <i class="bi bi-file-earmark-excel"></i> Excel
          </button>
        </form>
      </header>

      <div class="ledger-toolbar">
        Showing <?= h(date('d-m-Y', strtotime($fromDate))) ?> to <?= h(date('d-m-Y', strtotime($toDate))) ?>
        · <?= count($rows) ?> record(s)
      </div>

      <?php if ($queryError !== ''): ?>
        <div class="alert alert-danger m-3"><?= h($queryError) ?></div>
      <?php endif; ?>

      <div class="ledger-table-wrap">
        <table class="table table-striped table-hover table-bordered ledger-table">
          <thead>
            <tr>
              <th style="width:5%;">S.No</th>
              <th style="width:10%;">Date</th>
              <th style="width:20%;">Particular</th>
              <th style="width:5%;">DC</th>
              <th class="num" style="width:10%;">Debit Amount</th>
              <th class="num" style="width:10%;">Credit Amount</th>
              <th class="num" style="width:10%;">Balance</th>
              <th style="width:20%;">Narration</th>
              <th style="width:10%;">Generated By</th>
            </tr>
          </thead>
          <tbody>
          <?php if (!$rows && $queryError === ''): ?>
            <tr><td colspan="9" class="text-center text-muted py-4">No records found for this date range.</td></tr>
          <?php endif; ?>

          <?php foreach ($rows as $index => $row): ?>
            <tr>
              <td><?= $index + 1 ?></td>
              <td><?= h(date('d-m-Y', strtotime($row['Entry_Date']))) ?></td>
              <td><?= h($row['Particular']) ?></td>
              <td><?= h($row['DC']) ?></td>
              <td class="num"><?= number_format($row['DebitAmt'], 2) ?></td>
              <td class="num"><?= number_format($row['CreditAmt'], 2) ?></td>
              <td class="num"><?= number_format($row['Balance'], 2) ?></td>
              <td><?= h($row['Narration']) ?></td>
              <td><?= h($row['genby']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="4">Total</th>
              <th class="num"><?= number_format($totalDebitAmt, 2) ?></th>
              <th class="num"><?= number_format($totalCreditAmt, 2) ?></th>
              <th class="num"><?= number_format($totalBalance, 2) ?></th>
              <th colspan="2"></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>
  </div>
</main>

<footer class="footer bg-dark text-white py-3 ledger-footer">
  <div class="container text-center">
    <p class="mb-0">&copy; <?= date('Y') ?> <strong class="px-1 sitename">lotusleaf</strong> All Rights Reserved</p>
  </div>
</footer>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
<?php mysqli_close($conn); ?>

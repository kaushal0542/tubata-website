<?php
$date = date("d-M-Y");

$rate24k = $_POST['rate24k'] ?? '';
$making = $_POST['making'] ?? '';
$productWt = $_POST['productWt'] ?? '';
$GSTRate = $_POST['GSTRate'] ?? 0;

$results = [];

if ($rate24k && $making && $productWt) {

    $perGram24k = $rate24k / 10;

    $carats = [
        "24K" => 100,
        "22K" => 91.6667,
        "18K" => 75,
        "14K" => 58.3333,
        "9K"  => 37.5        
    ];

    $makingWt = $productWt * $making / 100;
    $netWt = $productWt;

    foreach ($carats as $carat => $purity) {

		$pureRate10g = $rate24k * ($purity / 100);
        $perGramRate = $pureRate10g / 10;
        $netAmt = $perGramRate * $netWt;
        $extraMaking = $perGramRate * $makingWt;
        $GST = $netAmt * $GSTRate/100;
        $NetTotal = $netAmt+$CGST+$SGST+$extraMaking;

        $results[$carat] = [
           "purity" => $purity,
            "pureRate10g" => $pureRate10g,
            "perGramRate" => $perGramRate,
            "makingWt" => $makingWt,
            "netWt" => $netWt,
            "netAmt" => $netAmt,
            "extraMaking" => $extraMaking,
            "GST" => $GST,
            "NetTotal" => $NetTotal
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gold Rate Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #d3dedc;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }

        .date {
            text-align: center;
            margin-bottom: 25px;
            
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input:focus {
            border-color: #485cd0;
            outline: none;
        }

        .btn-container {
            text-align: center;
            margin-top: 10px;
        }

        button {
            background: #4271d7;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #b82fb1;
        }

        table {
            width: 100%;
           border: 1px solid #181616;
            margin-top: 25px;
        }

        th {
            background: #5e97e5;
            color: black;
            padding: 12px;
            border: 1px solid #181616;
            font-size: 14px;
        }

        td {
            border: 1px solid #2c1a1a;
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background: #fafafa;
        }

        .highlight {
            background: #e4c1e8;
            font-weight: bold;
            color: #0b0f0f;
        }

        @media (max-width: 600px) {
            .container {
                margin: 10px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Gold Rate Calculator</h2>
    <div class="date">
        <strong>Date: <?= $date ?> </strong>
    </div>

    <form method="post">
        <div class="form-grid">
            <div>
                <label><strong>24Cr Rold Rate (10g)</strong></label>
                <input type="number" name="rate24k" step="0.01" min="0" placeholder="0" value="<?= $rate24k ?>" required>
            </div>
            <div>
                <label><strong>Product Weight (g)</strong></label>
                <input type="number" name="productWt" min="0" placeholder="0" step="0.001" value="<?= $productWt ?>" required>
            </div>

            <div>
                <label><strong>Making %</strong></label>
                <input type="number" name="making" step="0.01" min="0" placeholder="0" value="<?= $making ?>">
            </div>
            <div>
                <label><strong>GST</strong></label>
                <input type="number" name="GSTRate" min="0" placeholder="0" step="0.001" value="<?= $GSTRate ?>" >
            </div>
            
        </div>

        <div class="btn-container">
            <button type="submit">Calculate</button>
        </div>
    </form>

    <?php if ($results): ?>
        <table>
            <tr>
                <th>Carat</th>
                <th>Purity %</th>
                <th>Pure Rate (10g)</th>
                <th>Per Gram Rate</th>
                <th>Amount</th>
                <th>GST</th>
                <th>Making</th>
                <th>Net Amount</th>
            </tr>

            <?php foreach ($results as $carat => $row): ?>
                <tr>
                    <td><?= $carat ?></td>
                    <td><?= number_format($row['purity'], 4) ?></td>
                    <td><?= number_format($row['pureRate10g'], 2) ?></td>
                    <td><?= number_format($row['perGramRate'], 2) ?></td>
                    <td class="highlight"><?= number_format($row['netAmt'], 2) ?></td>
                    <td><?= number_format($row['GST'], 2) ?></td>
                    <td><?= number_format($row['extraMaking'], 2) ?></td>
                    <td class="highlight"><?= number_format($row['NetTotal'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

</div>

</body>
</html>
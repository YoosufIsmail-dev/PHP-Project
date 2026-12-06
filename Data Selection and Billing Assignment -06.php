<?php
//  Internet Usage Bill


const PACKAGES = [
    'Basic'       => 760,
    'Web Lite'    => 1520,
    'Any Blast'   => 2340,
    'Family Plan' => 3790,
];

const FIBER_RENTAL = 760;

// Extra GB tiers: [from GB, to GB, rate per GB]
const TIERS = [
    [1, 4, 100],
    [5, 19, 85],
    [20, 49, 75],
    [50, PHP_INT_MAX, 60],
];

function calculateExtraCharge(int $gb): int
{
    $total = 0;
    foreach (TIERS as [$from, $to, $rate]) {
        if ($gb >= $from) {
            $unitsInTier = min($gb, $to) - $from + 1;
            $total += $unitsInTier * $rate;
        }
    }
    return $total;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$bill   = null;

// Form values (kept after submit)
$name    = trim($_POST['name'] ?? '');
$account = trim($_POST['account'] ?? '');
$type    = $_POST['type'] ?? '';
$package = $_POST['package'] ?? '';
$extraGb = trim($_POST['extra_gb'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($name === '') {
        $errors[] = "Client's name is required.";
    }
    if (!preg_match('/^\d+$/', $account)) {
        $errors[] = 'Account number must contain digits only.';
    }
    if (!in_array($type, ['4G', 'Fiber'], true)) {
        $errors[] = 'Please select a connection type.';
    }
    if (!array_key_exists($package, PACKAGES)) {
        $errors[] = 'Please select an internet package.';
    }
    if (!preg_match('/^\d+$/', $extraGb)) {
        $errors[] = 'Extra GB used must be a whole number (0 or more).';
    }

    if (!$errors) {
        $gb          = (int) $extraGb;
        $fiberRental = $type === 'Fiber' ? FIBER_RENTAL : 0;
        $monthly     = PACKAGES[$package];
        $extraCharge = calculateExtraCharge($gb);

        $bill = [
            'fiber'   => $fiberRental,
            'monthly' => $monthly,
            'gb'      => $gb,
            'extra'   => $extraCharge,
            'total'   => $fiberRental + $monthly + $extraCharge,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Internet Usage Summary</title>
    <style>
        body { font-family: "Times New Roman", serif; margin: 30px; }
        .box { border: 1px solid #000; padding: 12px 16px; width: 520px; }
        .box td { padding: 4px 6px; font-size: 18px; }
        .box input[type=text] { width: 260px; padding: 4px; }
        .error { color: #b00020; margin-bottom: 10px; }
        .bill { border: 1px solid #000; width: 620px; margin-top: 25px; }
        .bill h2 { margin: 0; padding: 10px; }
        .bill .head { padding: 0 10px 10px; border-bottom: 1px solid #ccc; font-weight: bold; }
        .bill table { width: 100%; border-collapse: collapse; }
        .bill th, .bill td { padding: 3px 10px; font-size: 14px; }
        .num { text-align: right; }
        .info { margin-top: 30px; width: 620px; }
        .info table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info th, .info td { border: 1px solid #000; padding: 6px; text-align: left; }
    </style>
</head>
<body>

<form method="post" action="">
    <div class="box">
        <?php foreach ($errors as $err): ?>
            <div class="error"><?= e($err) ?></div>
        <?php endforeach; ?>
        <table>
            <tr>
                <td>Client's name</td>
                <td><input type="text" name="name" value="<?= e($name) ?>"></td>
            </tr>
            <tr>
                <td>Account number</td>
                <td><input type="text" name="account" value="<?= e($account) ?>"></td>
            </tr>
            <tr>
                <td>Type</td>
                <td>
                    <label><input type="radio" name="type" value="4G" <?= $type === '4G' ? 'checked' : '' ?>> 4G</label><br>
                    <label><input type="radio" name="type" value="Fiber" <?= $type === 'Fiber' ? 'checked' : '' ?>> Fiber</label>
                </td>
            </tr>
            <tr>
                <td>Internet Package</td>
                <td>
                    <select name="package">
                        <?php foreach (PACKAGES as $pName => $rental): ?>
                            <option value="<?= e($pName) ?>" <?= $package === $pName ? 'selected' : '' ?>><?= e($pName) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Extra GB used</td>
                <td><input type="text" name="extra_gb" value="<?= e($extraGb) ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Calculate"></td>
            </tr>
        </table>
    </div>
</form>

<?php if ($bill): ?>
    <div class="bill">
        <h2>Internet Usage Bill of Account Number <?= e($account) ?></h2>
        <div class="head">
            Customer Name : <?= e($name) ?><br>
            Internet Package : <?= e($package) ?>
        </div>
        <table>
            <tr>
                <th></th>
                <th>Units</th>
                <th class="num">Amount</th>
            </tr>
            <?php if ($type === 'Fiber'): ?>
                <tr>
                    <td>Rental : Fiber</td>
                    <td></td>
                    <td class="num">Rs. <?= $bill['fiber'] ?></td>
                </tr>
            <?php endif; ?>
            <tr>
                <td>Monthly Rental</td>
                <td></td>
                <td class="num">Rs. <?= $bill['monthly'] ?></td>
            </tr>
            <tr>
                <td>Extra GB used</td>
                <td><?= $bill['gb'] ?></td>
                <td class="num">Rs. <?= $bill['extra'] ?></td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td></td>
                <td class="num"><strong>Rs. <?= $bill['total'] ?></strong></td>
            </tr>
        </table>
    </div>
<?php endif; ?>

<div class="info">
    <p>The bill is calculated as follows</p>
    <table>
        <tr><th>Internet Package</th><th>Monthly Rental</th></tr>
        <?php foreach (PACKAGES as $pName => $rental): ?>
            <tr><td><?= e($pName) ?></td><td>Rs. <?= $rental ?></td></tr>
        <?php endforeach; ?>
    </table>

    <p>Extra GB charges are as follows</p>
    <table>
        <tr><th>Data</th><th>Charges per GB</th></tr>
        <tr><td>1 GB to 4 GB</td><td>Rs. 100</td></tr>
        <tr><td>5 GB to 19 GB</td><td>Rs. 85</td></tr>
        <tr><td>20 GB to 49 GB</td><td>Rs. 75</td></tr>
        <tr><td>50 GB upwards</td><td>Rs. 60</td></tr>
    </table>

    <p>Eg- Calculation for 54 extra GB<br>
       (4 * 100) + (15 * 85) + (30 * 75) + (5 * 60) = 4225</p>
    <ul>
        <li>For fiber connections, a rental of Rs. 760 is charged.</li>
    </ul>
</div>

</body>
</html>

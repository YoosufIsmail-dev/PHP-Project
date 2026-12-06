<?php
function discountFor($qty, $unit)
{
    $total = $qty * $unit;
    if ($qty > 50) {
        $free = floor($qty / 30) * 5;      // 5 free items for each 30 items
        return $free * $unit;
    } elseif ($qty >= 20) {
        return $total * 0.10;
    } elseif ($qty >= 10) {
        return $total * 0.02;
    }
    return 0;
}

$showInvoice = ($_SERVER['REQUEST_METHOD'] === 'POST');
$rows = [];
$subtotal = 0;
$discount = 0;

if ($showInvoice) {
    $shop    = $_POST['shop'] ?? '';
    $address = $_POST['address'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $email   = $_POST['email'] ?? '';

    for ($i = 0; $i < 3; $i++) {
        $code = trim($_POST['code'][$i] ?? '');
        $name = trim($_POST['name'][$i] ?? '');
        $qty  = (float)($_POST['qty'][$i] ?? 0);
        $unit = (float)($_POST['price'][$i] ?? 0);
        if ($code === '' && $name === '') {
            continue;
        }
        $price = $qty * $unit;
        $subtotal += $price;
        $discount += discountFor($qty, $unit);
        $rows[] = ['code' => $code, 'name' => $name, 'qty' => $qty, 'price' => $price];
    }
    $total = $subtotal - $discount;
}
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Shop Invoice</title>
<style>
    body { font-family: Arial, sans-serif; }
    .box { border: 1px solid #aaa; width: 800px; padding: 15px; margin-bottom: 20px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { text-align: center; padding: 6px; }
    .head { border-bottom: 1px solid #aaa; margin-bottom: 10px; }
</style>
</head>
<body>

<div class="box">
    <form method="post" action="">
        <p>Shop Name: <input type="text" name="shop"></p>
        <p>Address: <input type="text" name="address"></p>
        <p>Contact Number: <input type="text" name="contact"></p>
        <p>Email Address: <input type="text" name="email"></p>

        <table>
            <tr><th>Item Code</th><th>Item Name</th><th>Quantity</th><th>Unit Price (Rs:)</th></tr>
            <?php for ($i = 0; $i < 3; $i++): ?>
            <tr>
                <td><input type="text" name="code[]"></td>
                <td><input type="text" name="name[]"></td>
                <td><input type="number" name="qty[]" min="0"></td>
                <td><input type="number" name="price[]" min="0" step="0.01"></td>
            </tr>
            <?php endfor; ?>
        </table>
        <p><input type="submit" value="Submit"> <input type="reset" value="Clear"></p>
    </form>
</div>

<?php if ($showInvoice): ?>
<div class="box">
    <div class="head">
        <h2 style="text-align:center"><?= e($shop) ?> - Invoice</h2>
        <p>Address: <?= e($address) ?><br>
           Contact Number: <?= e($contact) ?><br>
           Email: <?= e($email) ?></p>
    </div>
    <table>
        <tr><th>Item Code</th><th>Item Name</th><th>Quantity</th><th>Price (Rs:)</th></tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['code']) ?></td>
            <td><?= e($r['name']) ?></td>
            <td><?= e((string)$r['qty']) ?></td>
            <td><?= number_format($r['price'], 2, '.', '') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr><td></td><td></td><td><b>Discount</b></td><td><b><?= number_format($discount, 2, '.', '') ?></b></td></tr>
        <tr><td></td><td></td><td><b>Total</b></td><td><b><?= number_format($total, 2, '.', '') ?></b></td></tr>
    </table>
</div>
<?php endif; ?>

</body>
</html>

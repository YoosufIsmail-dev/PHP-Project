<?php

$prices = [
    'biscuits' => 50,
    'noodles'  => 100,
    'bread'    => 40,
    'milk'     => 60,
    'eggs'     => 5,
    'dhal'     => 75,   
];

$showResult = ($_SERVER['REQUEST_METHOD'] === 'POST');
$total = 0;

if ($showResult) {
    foreach ($prices as $item => $price) {
        $qty = isset($_POST[$item]) ? floatval($_POST[$item]) : 0;
        if ($qty < 0) {
            $qty = 0;
        }
        $total += $qty * $price;
    }
    $totalText = rtrim(rtrim(number_format($total, 2, '.', ''), '0'), '.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $showResult ? 'Your Total Bill' : 'Grocery Bill Calculation'; ?></title>
</head>
<body>

<?php if ($showResult): ?>

   
    <h1>Your Total Bill</h1>
    <p>Total Bill: Rs<?php echo htmlspecialchars($totalText); ?></p>
    <p><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">Go Back</a></p>

<?php else: ?>

    
    <h1>Grocery Bill Calculation</h1>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <p>
            <label for="biscuits">Biscuits (Rs50 each):</label>
            <input type="number" id="biscuits" name="biscuits" value="0" min="0" step="1">
        </p>
        <p>
            <label for="noodles">Noodles (Rs100 each):</label>
            <input type="number" id="noodles" name="noodles" value="0" min="0" step="1">
        </p>
        <p>
            <label for="bread">Bread (Rs40 each):</label>
            <input type="number" id="bread" name="bread" value="0" min="0" step="1">
        </p>
        <p>
            <label for="milk">Milk (Rs60 each):</label>
            <input type="number" id="milk" name="milk" value="0" min="0" step="1">
        </p>
        <p>
            <label for="eggs">Eggs (Rs5 each):</label>
            <input type="number" id="eggs" name="eggs" value="0" min="0" step="1">
        </p>
        <p>
            <label for="dhal">Dhal (Rs75 each kg):</label>
            <input type="number" id="dhal" name="dhal" value="0" min="0" step="0.1">
        </p>
        <p>
            <button type="submit">Calculate Bill</button>
        </p>
    </form>

<?php endif; ?>

</body>
</html>

<?php
// ITE 2722 - BMI Calculator
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit']);

function h($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

function category($bmi) {
    if ($bmi < 18.5) return 'Under Healthy Weight';
    if ($bmi < 25)   return 'Healthy Weight';
    if ($bmi < 30)   return 'Overweight';
    if ($bmi < 35)   return 'Obese I';
    if ($bmi < 40)   return 'Obese II';
    return 'Obese III';
}

$errors = [];
if ($submitted) {
    $name    = trim($_POST['name'] ?? '');
    $age     = trim($_POST['age'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $kg      = $_POST['weight'] ?? '';
    $cm      = $_POST['height'] ?? '';

    if ($name === '') $errors[] = 'Full name is required.';
    if (!is_numeric($age) || $age <= 0) $errors[] = 'Enter a valid age.';
    if (!is_numeric($kg) || $kg <= 0) $errors[] = 'Enter a valid weight (Kg).';
    if (!is_numeric($cm) || $cm <= 0) $errors[] = 'Enter a valid height (cm).';

    if (!$errors) {
        $pounds    = $kg * 2.205;            // 1 Kg = 2.205 pounds
        $inchesTot = $cm / 2.54;             // 1 inch = 2.54 cm
        $feet      = floor($inchesTot / 12); // 1 foot = 12 inches
        $inchesRem = round($inchesTot - $feet * 12);
        if ($inchesRem == 12) { $feet++; $inchesRem = 0; }
        $bmi = 703 * $pounds / ($inchesTot * $inchesTot); // imperial BMI (matches chart)
        $bmiRounded = round($bmi);
        $cat = category($bmi);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>BMI Calculator</title>
<style>
  body { font-family: Arial, sans-serif; margin: 30px; }
  .box { border: 1px solid #aaa; padding: 15px 20px; max-width: 800px; margin-bottom: 25px; }
  label { display: inline-block; width: 130px; }
  .row { margin: 12px 0; }
  .two { display: flex; justify-content: space-around; text-align: center; }
  .two div { flex: 1; }
  h2 { text-align: center; }
  table { width: 100%; text-align: center; border-collapse: collapse; }
  td, th { padding: 8px; font-weight: normal; }
  .err { color: #b00020; }
  .head { border-bottom: 1px solid #333; padding-bottom: 10px; margin-bottom: 10px; }
</style>
</head>
<body>

<form method="post" action="" class="box" id="bmiForm">
  <div class="row"><label for="name">Full Name:</label><input type="text" name="name" id="name" value="<?= h($_POST['name'] ?? '') ?>"></div>
  <div class="row"><label for="age">Age:</label><input type="text" name="age" id="age" value="<?= h($_POST['age'] ?? '') ?>"></div>
  <div class="row"><label for="address">Address:</label><input type="text" name="address" id="address" value="<?= h($_POST['address'] ?? '') ?>"></div>
  <div class="row"><label for="contact">Contact Number:</label><input type="text" name="contact" id="contact" value="<?= h($_POST['contact'] ?? '') ?>"></div>
  <div class="two">
    <div>Weight (Kg)<br><input type="text" name="weight" id="weight" value="<?= h($_POST['weight'] ?? '') ?>"></div>
    <div>Height (cm)<br><input type="text" name="height" id="height" value="<?= h($_POST['height'] ?? '') ?>"></div>
  </div>
  <div class="row">
    <input type="submit" name="submit" value="Submit">
    <input type="button" value="Clear" onclick="clearForm()">
  </div>
</form>

<?php if ($submitted && $errors): ?>
  <div class="box err">
    <?php foreach ($errors as $e) echo '<div>' . h($e) . '</div>'; ?>
  </div>
<?php elseif ($submitted): ?>
  <div class="box">
    <div class="head">
      <h2>BMI Report of <?= h($name) ?></h2>
      Age: <?= h($age) ?><br>
      Address: <?= h($address) ?><br>
      Contact Number: <?= h($contact) ?>
    </div>
    <table>
      <tr><th>Weight (Pounds)</th><th>Height (Inches)</th><th>BMI</th></tr>
      <tr><td><?= round($pounds) ?></td><td><?= $feet ?>' <?= $inchesRem ?>''</td><td><?= $bmiRounded ?></td></tr>
      <tr><td></td><td><strong>Category</strong></td><td><strong><?= h($cat) ?></strong></td></tr>
    </table>
  </div>
<?php endif; ?>

<script>
function clearForm() {
  document.querySelectorAll('#bmiForm input[type=text]').forEach(function (i) { i.value = ''; });
}
</script>
</body>
</html>

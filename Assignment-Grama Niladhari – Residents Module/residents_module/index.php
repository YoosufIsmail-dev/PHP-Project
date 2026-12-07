<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/validate.php';

$pageTitle = 'Register Resident';
$errors = [];
$success = false;
$data = ['full_name' => '', 'dob' => '', 'nic' => '', 'address' => '', 'phone' => '',
         'email' => '', 'occupation' => '', 'gender' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validate_resident($_POST);
    if (!$errors) {
        $st = db()->prepare(
            'INSERT INTO residents (full_name, dob, nic, address, phone, email, occupation, gender)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $st->execute([$data['full_name'], $data['dob'], $data['nic'], $data['address'],
                      $data['phone'], $data['email'],
                      $data['occupation'] === '' ? null : $data['occupation'], $data['gender']]);
        $success = true;
        $data = array_fill_keys(array_keys($data), '');
    }
}

include __DIR__ . '/header.php';
?>
<h2>Register a New Resident</h2>
<?php if ($success): ?><div class="msg ok">Resident registered successfully.</div><?php endif; ?>
<?php if ($errors): ?><div class="msg bad">Please correct the highlighted errors.</div><?php endif; ?>
<form method="post" class="card" novalidate>
  <?php include __DIR__ . '/form_fields.php'; ?>
  <button type="submit" class="btn">Register Resident</button>
</form>
<?php include __DIR__ . '/footer.php'; ?>

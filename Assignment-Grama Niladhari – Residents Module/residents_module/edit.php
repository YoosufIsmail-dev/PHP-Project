<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/validate.php';

$pageTitle = 'Modify Resident';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$st = db()->prepare('SELECT * FROM residents WHERE id = ?');
$st->execute([$id]);
$existing = $st->fetch();
if (!$existing) {
    http_response_code(404);
    include __DIR__ . '/header.php';
    echo '<div class="msg bad">Resident not found.</div><a href="search.php">Back to search</a>';
    include __DIR__ . '/footer.php';
    exit;
}

$errors = [];
$data = $existing;
$data['occupation'] = $existing['occupation'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validate_resident($_POST, $id);
    if (!$errors) {
        $up = db()->prepare(
            'UPDATE residents SET full_name=?, dob=?, nic=?, address=?, phone=?, email=?, occupation=?, gender=?
             WHERE id=?'
        );
        $up->execute([$data['full_name'], $data['dob'], $data['nic'], $data['address'], $data['phone'],
                      $data['email'], $data['occupation'] === '' ? null : $data['occupation'],
                      $data['gender'], $id]);
        header('Location: search.php?type=nic&q=' . urlencode($data['nic']) . '&msg=' . urlencode('Resident updated successfully.'));
        exit;
    }
}

include __DIR__ . '/header.php';
?>
<h2>Modify Resident #<?= $id ?></h2>
<?php if ($errors): ?><div class="msg bad">Please correct the highlighted errors.</div><?php endif; ?>
<form method="post" class="card" novalidate>
  <input type="hidden" name="id" value="<?= $id ?>">
  <?php include __DIR__ . '/form_fields.php'; ?>
  <button type="submit" class="btn">Save Changes</button>
  <a class="btn secondary" href="search.php">Cancel</a>
</form>
<?php include __DIR__ . '/footer.php'; ?>

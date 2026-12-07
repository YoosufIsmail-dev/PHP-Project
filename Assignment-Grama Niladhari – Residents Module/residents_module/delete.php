<?php
require_once __DIR__ . '/db.php';

$pageTitle = 'Delete Resident';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$st = db()->prepare('SELECT * FROM residents WHERE id = ?');
$st->execute([$id]);
$r = $st->fetch();

if ($r && $_SERVER['REQUEST_METHOD'] === 'POST') {
    db()->prepare('DELETE FROM residents WHERE id = ?')->execute([$id]);
    header('Location: search.php?msg=' . urlencode('Resident "' . $r['full_name'] . '" deleted.'));
    exit;
}

include __DIR__ . '/header.php';
if (!$r) {
    http_response_code(404);
    echo '<div class="msg bad">Resident not found.</div><a href="search.php">Back to search</a>';
    include __DIR__ . '/footer.php';
    exit;
}
?>
<h2>Confirm Deletion</h2>
<div class="card">
  <p class="warn">Are you sure you want to permanently delete this resident? This cannot be undone.</p>
  <dl>
    <dt>Full Name</dt><dd><?= e($r['full_name']) ?></dd>
    <dt>NIC</dt><dd><?= e($r['nic']) ?></dd>
    <dt>Date of Birth</dt><dd><?= e($r['dob']) ?></dd>
    <dt>Address</dt><dd><?= nl2br(e($r['address'])) ?></dd>
    <dt>Phone</dt><dd><?= e($r['phone']) ?></dd>
  </dl>
  <form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <button type="submit" class="btn danger">Yes, Delete</button>
    <a class="btn secondary" href="search.php">Cancel</a>
  </form>
</div>
<?php include __DIR__ . '/footer.php'; ?>

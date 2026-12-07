<?php
require_once __DIR__ . '/db.php';

$pageTitle = 'Search Residents';
$type = $_GET['type'] ?? 'full_name';
$q = trim($_GET['q'] ?? '');
$searched = isset($_GET['q']);
$rows = [];

$allowed = ['full_name' => 'Full Name', 'address' => 'Address', 'nic' => 'NIC Number'];
if (!isset($allowed[$type])) { $type = 'full_name'; }

if ($searched && $q !== '') {
    // $type is whitelisted above, so safe to place in the query.
    if ($type === 'nic') {
        $st = db()->prepare('SELECT * FROM residents WHERE nic = ? ORDER BY full_name');
        $st->execute([strtoupper($q)]);
    } else {
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
        $st = db()->prepare("SELECT * FROM residents WHERE $type LIKE ? ORDER BY full_name");
        $st->execute([$like]);
    }
    $rows = $st->fetchAll();
}

include __DIR__ . '/header.php';
?>
<h2>Search Residents</h2>
<form method="get" class="card search">
  <select name="type" aria-label="Search by">
    <?php foreach ($allowed as $k => $label): ?>
      <option value="<?= $k ?>" <?= $type === $k ? 'selected' : '' ?>><?= $label ?></option>
    <?php endforeach; ?>
  </select>
  <input type="text" name="q" value="<?= e($q) ?>" placeholder="Enter search text" required>
  <button type="submit" class="btn">Search</button>
</form>

<?php if (isset($_GET['msg'])): ?>
  <div class="msg ok"><?= e($_GET['msg']) ?></div>
<?php endif; ?>

<?php if ($searched && $q !== ''): ?>
  <p><?= count($rows) ?> result(s) found.</p>
  <?php if ($rows): ?>
  <div class="scroll">
  <table>
    <thead><tr>
      <th>ID</th><th>Full Name</th><th>DOB</th><th>NIC</th><th>Address</th><th>Phone</th>
      <th>Email</th><th>Occupation</th><th>Gender</th><th>Registered</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= e($r['full_name']) ?></td>
        <td><?= e($r['dob']) ?></td>
        <td><?= e($r['nic']) ?></td>
        <td><?= nl2br(e($r['address'])) ?></td>
        <td><?= e($r['phone']) ?></td>
        <td><?= e($r['email']) ?></td>
        <td><?= e($r['occupation'] ?? '—') ?></td>
        <td><?= e($r['gender']) ?></td>
        <td><?= e($r['registered_date']) ?></td>
        <td class="actions">
          <a class="btn small" href="edit.php?id=<?= $r['id'] ?>">Modify</a>
          <a class="btn small danger" href="delete.php?id=<?= $r['id'] ?>">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
<?php elseif ($searched): ?>
  <div class="msg bad">Please enter a search term.</div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>

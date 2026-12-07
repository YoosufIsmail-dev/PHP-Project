<?php
/** Shared form fields. Expects $data (array) and $errors (array). */
function field_error(array $errors, string $k): string
{
    return isset($errors[$k]) ? '<span class="err">' . e($errors[$k]) . '</span>' : '';
}
?>
<div class="row">
  <label for="full_name">Full Name *</label>
  <input type="text" id="full_name" name="full_name" maxlength="100" value="<?= e($data['full_name']) ?>">
  <?= field_error($errors, 'full_name') ?>
</div>
<div class="row">
  <label for="dob">Date of Birth *</label>
  <input type="date" id="dob" name="dob" max="<?= date('Y-m-d') ?>" value="<?= e($data['dob']) ?>">
  <?= field_error($errors, 'dob') ?>
</div>
<div class="row">
  <label for="nic">NIC Number *</label>
  <input type="text" id="nic" name="nic" maxlength="12" placeholder="e.g. 199012345678 or 901234567V" value="<?= e($data['nic']) ?>">
  <?= field_error($errors, 'nic') ?>
</div>
<div class="row">
  <label for="address">Address *</label>
  <textarea id="address" name="address" rows="3"><?= e($data['address']) ?></textarea>
  <?= field_error($errors, 'address') ?>
</div>
<div class="row">
  <label for="phone">Phone *</label>
  <input type="text" id="phone" name="phone" maxlength="15" placeholder="e.g. 0771234567" value="<?= e($data['phone']) ?>">
  <?= field_error($errors, 'phone') ?>
</div>
<div class="row">
  <label for="email">Email *</label>
  <input type="email" id="email" name="email" maxlength="100" value="<?= e($data['email']) ?>">
  <?= field_error($errors, 'email') ?>
</div>
<div class="row">
  <label for="occupation">Occupation</label>
  <input type="text" id="occupation" name="occupation" maxlength="50" value="<?= e($data['occupation']) ?>">
  <?= field_error($errors, 'occupation') ?>
</div>
<div class="row">
  <label for="gender">Gender *</label>
  <select id="gender" name="gender">
    <option value="">-- Select --</option>
    <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
      <option value="<?= $g ?>" <?= $data['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
    <?php endforeach; ?>
  </select>
  <?= field_error($errors, 'gender') ?>
</div>

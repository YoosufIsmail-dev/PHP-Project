<?php
// ---------- Helpers ----------
function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$positions = ['Software Developer', 'Web Designer', 'Project Manager'];
$skillList = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Java'];

$errors  = [];
$success = false;
$data = [
    'name' => '', 'email' => '', 'phone' => '', 'dob' => '',
    'position' => 'Software Developer', 'cover' => '',
    'linkedin' => '', 'experience' => '', 'skills' => []
];

// ---------- Validation (server side) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data['name']       = trim($_POST['name'] ?? '');
    $data['email']      = trim($_POST['email'] ?? '');
    $data['phone']      = trim($_POST['phone'] ?? '');
    $data['dob']        = trim($_POST['dob'] ?? '');
    $data['position']   = trim($_POST['position'] ?? '');
    $data['cover']      = trim($_POST['cover'] ?? '');
    $data['linkedin']   = trim($_POST['linkedin'] ?? '');
    $data['experience'] = trim($_POST['experience'] ?? '');
    $data['skills']     = $_POST['skills'] ?? [];
    if (!is_array($data['skills'])) $data['skills'] = [];

    // Full name
    if ($data['name'] === '') {
        $errors['name'] = 'Full name is required.';
    } elseif (!preg_match("/^[A-Za-z][A-Za-z .'-]{1,}$/", $data['name'])) {
        $errors['name'] = 'Name may contain only letters, spaces, . \' and -.';
    }

    // Email
    if ($data['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address (e.g. name@example.com).';
    }

    // Contact number: optional +, then 10-15 digits (spaces, dashes, brackets allowed)
    if ($data['phone'] === '') {
        $errors['phone'] = 'Contact number is required.';
    } else {
        $digits = preg_replace('/[\s\-()]/', '', $data['phone']);
        if (!preg_match('/^\+?[0-9]{10,15}$/', $digits)) {
            $errors['phone'] = 'Enter a valid contact number (10-15 digits, optional leading +).';
        }
    }

    // Date of birth
    if ($data['dob'] === '') {
        $errors['dob'] = 'Date of birth is required.';
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $data['dob']);
        if (!$d || $d->format('Y-m-d') !== $data['dob']) {
            $errors['dob'] = 'Enter a valid date.';
        } elseif ($d > new DateTime('today')) {
            $errors['dob'] = 'Date of birth cannot be in the future.';
        } elseif ($d->diff(new DateTime('today'))->y < 18) {
            $errors['dob'] = 'You must be at least 18 years old.';
        }
    }

    // Position
    if ($data['position'] === '') {
        $errors['position'] = 'Please select a position.';
    } elseif (!in_array($data['position'], $positions, true)) {
        $errors['position'] = 'Invalid position selected.';
    }

    // Resume upload
    if (!isset($_FILES['resume']) || $_FILES['resume']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors['resume'] = 'Resume is required.';
    } elseif ($_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
        $errors['resume'] = 'File upload failed. Please try again.';
    } else {
        $file = $_FILES['resume'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if ($ext !== 'pdf' || $mime !== 'application/pdf') {
            $errors['resume'] = 'Resume must be a .pdf file.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors['resume'] = 'Resume must be smaller than 2 MB.';
        }
    }

    // Cover letter
    if ($data['cover'] === '') {
        $errors['cover'] = 'Cover letter is required.';
    } elseif (strlen($data['cover']) < 20) {
        $errors['cover'] = 'Cover letter must be at least 20 characters.';
    }

    // LinkedIn
    if ($data['linkedin'] === '') {
        $errors['linkedin'] = 'LinkedIn profile URL is required.';
    } elseif (!filter_var($data['linkedin'], FILTER_VALIDATE_URL)
              || !preg_match('#^https?://([a-z]{2,3}\.)?linkedin\.com/#i', $data['linkedin'])) {
        $errors['linkedin'] = 'Enter a valid LinkedIn URL (e.g. https://www.linkedin.com/in/yourname).';
    }

    // Work experience
    if ($data['experience'] === '') {
        $errors['experience'] = 'Work experience is required.';
    } elseif (!ctype_digit($data['experience']) || (int)$data['experience'] > 50) {
        $errors['experience'] = 'Enter a whole number of years between 0 and 50.';
    }

    // Skills
    if (count($data['skills']) === 0) {
        $errors['skills'] = 'Select at least one skill.';
    } elseif (array_diff($data['skills'], $skillList)) {
        $errors['skills'] = 'Invalid skill selected.';
    }

    // ---------- All good ----------
    if (!$errors) {
        $dir = __DIR__ . '/uploads';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $safeName = uniqid('resume_', true) . '.pdf';
        if (move_uploaded_file($_FILES['resume']['tmp_name'], "$dir/$safeName")) {
            $success = true;
        } else {
            $errors['resume'] = 'Could not save the uploaded file.';
        }
    }
}

function err($errors, $key) {
    return isset($errors[$key]) ? '<span class="error">' . e($errors[$key]) . '</span>' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Job Application Form</title>
<style>
    body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; padding: 20px; }
    .container { max-width: 440px; margin: 0 auto; background: #fff; padding: 20px 20px 24px;
                 border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
    h2 { margin: 20px 0 10px; }
    label { display: block; font-weight: bold; margin: 8px 0 4px; }
    input[type=text], input[type=email], input[type=tel], input[type=date],
    input[type=file], input[type=url], input[type=number], select, textarea {
        width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px;
        box-sizing: border-box; font-size: 14px; }
    textarea { height: 80px; resize: vertical; }
    .skills label { display: inline-block; margin-right: 8px; }
    button { width: 100%; margin-top: 14px; padding: 10px; background: #007bff; color: #fff;
             border: none; border-radius: 6px; font-size: 16px; cursor: pointer; }
    button:hover { background: #0069d9; }
    .error { color: #d9534f; font-size: 13px; display: block; margin-top: 3px; }
    .success { background: #dff0d8; color: #3c763d; padding: 10px; border-radius: 6px; margin-bottom: 10px; }
    .invalid { border-color: #d9534f !important; }
</style>
</head>
<body>
<div class="container">
    <h2>Job Application Form</h2>

    <?php if ($success): ?>
        <div class="success">Thank you, <?= e($data['name']) ?>! Your application has been submitted.</div>
    <?php endif; ?>

    <form method="post" action="" enctype="multipart/form-data">

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required minlength="2"
               class="<?= isset($errors['name']) ? 'invalid' : '' ?>"
               value="<?= $success ? '' : e($data['name']) ?>">
        <?= err($errors, 'name') ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required
               class="<?= isset($errors['email']) ? 'invalid' : '' ?>"
               value="<?= $success ? '' : e($data['email']) ?>">
        <?= err($errors, 'email') ?>

        <label for="phone">Contact Number</label>
        <input type="tel" id="phone" name="phone" required
               pattern="\+?[0-9\s\-()]{10,20}" title="10-15 digits, optional leading +"
               class="<?= isset($errors['phone']) ? 'invalid' : '' ?>"
               value="<?= $success ? '' : e($data['phone']) ?>">
        <?= err($errors, 'phone') ?>

        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob" required max="<?= date('Y-m-d') ?>"
               class="<?= isset($errors['dob']) ? 'invalid' : '' ?>"
               value="<?= $success ? '' : e($data['dob']) ?>">
        <?= err($errors, 'dob') ?>

        <label for="position">Position Applied For</label>
        <select id="position" name="position" required>
            <?php foreach ($positions as $p): ?>
                <option value="<?= e($p) ?>" <?= $data['position'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
            <?php endforeach; ?>
        </select>
        <?= err($errors, 'position') ?>

        <label for="resume">Upload Resume</label>
        <input type="file" id="resume" name="resume" accept=".pdf,application/pdf" required
               class="<?= isset($errors['resume']) ? 'invalid' : '' ?>">
        <?= err($errors, 'resume') ?>

        <label for="cover">Cover Letter</label>
        <textarea id="cover" name="cover" required minlength="20"
                  class="<?= isset($errors['cover']) ? 'invalid' : '' ?>"><?= $success ? '' : e($data['cover']) ?></textarea>
        <?= err($errors, 'cover') ?>

        <label for="linkedin">LinkedIn Profile</label>
        <input type="url" id="linkedin" name="linkedin" required
               placeholder="https://www.linkedin.com/in/yourname"
               class="<?= isset($errors['linkedin']) ? 'invalid' : '' ?>"
               value="<?= $success ? '' : e($data['linkedin']) ?>">
        <?= err($errors, 'linkedin') ?>

        <label for="experience">Work Experience (Years)</label>
        <input type="number" id="experience" name="experience" required min="0" max="50" step="1"
               class="<?= isset($errors['experience']) ? 'invalid' : '' ?>"
               value="<?= $success ? '' : e($data['experience']) ?>">
        <?= err($errors, 'experience') ?>

        <label>Skills</label>
        <div class="skills">
            <?php foreach ($skillList as $s): ?>
                <label>
                    <input type="checkbox" name="skills[]" value="<?= e($s) ?>"
                        <?= in_array($s, $data['skills'], true) && !$success ? 'checked' : '' ?>>
                    <?= e($s) ?>
                </label>
            <?php endforeach; ?>
        </div>
        <?= err($errors, 'skills') ?>

        <button type="submit">Apply</button>
    </form>
</div>
</body>
</html>

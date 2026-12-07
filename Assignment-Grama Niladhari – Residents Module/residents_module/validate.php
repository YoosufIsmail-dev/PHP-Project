<?php
/**
 * Server-side validation shared by the add and edit forms.
 * Returns [cleanedData, errors].
 */
function validate_resident(array $in, ?int $ignoreId = null): array
{
    $d = [
        'full_name'  => trim($in['full_name'] ?? ''),
        'dob'        => trim($in['dob'] ?? ''),
        'nic'        => strtoupper(trim($in['nic'] ?? '')),
        'address'    => trim($in['address'] ?? ''),
        'phone'      => trim($in['phone'] ?? ''),
        'email'      => trim($in['email'] ?? ''),
        'occupation' => trim($in['occupation'] ?? ''),
        'gender'     => trim($in['gender'] ?? ''),
    ];
    $err = [];

    if ($d['full_name'] === '') {
        $err['full_name'] = 'Full name is required.';
    } elseif (mb_strlen($d['full_name']) > 100) {
        $err['full_name'] = 'Full name must be 100 characters or fewer.';
    } elseif (!preg_match("/^[\\p{L} .'-]+$/u", $d['full_name'])) {
        $err['full_name'] = 'Full name may contain only letters, spaces, dots, apostrophes and hyphens.';
    }

    $dt = DateTime::createFromFormat('Y-m-d', $d['dob']);
    if ($d['dob'] === '') {
        $err['dob'] = 'Date of birth is required.';
    } elseif (!$dt || $dt->format('Y-m-d') !== $d['dob']) {
        $err['dob'] = 'Enter a valid date (YYYY-MM-DD).';
    } elseif ($dt > new DateTime('today')) {
        $err['dob'] = 'Date of birth cannot be in the future.';
    }

    if ($d['nic'] === '') {
        $err['nic'] = 'NIC number is required.';
    } elseif (!preg_match('/^(\d{9}[VX]|\d{12})$/', $d['nic'])) {
        $err['nic'] = 'NIC must be 9 digits followed by V/X (old format) or 12 digits (new format).';
    } else {
        $sql = 'SELECT COUNT(*) FROM residents WHERE nic = ?' . ($ignoreId ? ' AND id <> ?' : '');
        $st = db()->prepare($sql);
        $st->execute($ignoreId ? [$d['nic'], $ignoreId] : [$d['nic']]);
        if ($st->fetchColumn() > 0) {
            $err['nic'] = 'This NIC is already registered.';
        }
    }

    if ($d['address'] === '') {
        $err['address'] = 'Address is required.';
    }

    if ($d['phone'] === '') {
        $err['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^\+?\d{9,14}$/', $d['phone'])) {
        $err['phone'] = 'Phone must be 9-14 digits, optionally starting with +.';
    }

    if ($d['email'] === '') {
        $err['email'] = 'Email is required.';
    } elseif (mb_strlen($d['email']) > 100 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $err['email'] = 'Enter a valid email address (max 100 characters).';
    }

    if (mb_strlen($d['occupation']) > 50) {
        $err['occupation'] = 'Occupation must be 50 characters or fewer.';
    }

    if (!in_array($d['gender'], ['Male', 'Female', 'Other'], true)) {
        $err['gender'] = 'Select a gender.';
    }

    return [$d, $err];
}

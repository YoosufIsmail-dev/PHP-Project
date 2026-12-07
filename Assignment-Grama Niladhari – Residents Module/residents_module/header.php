<?php require_once __DIR__ . '/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Residents') ?> - Grama Niladhari Residents Module</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <h1>Grama Niladhari – Residents Module</h1>
  <nav>
    <a href="index.php">Register Resident</a>
    <a href="search.php">Search Residents</a>
  </nav>
</header>
<main>

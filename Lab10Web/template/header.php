<?php
Auth::startSession();
$csrfToken = Auth::generateCsrfToken();
$currentUser = Auth::user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken) ?>">
    <title>Lab10Web - Praktikum 12 REST API & Fetch</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header>
    <h1>Lab10Web — Pemrograman Web Modular &amp; REST API</h1>
    <nav>
        <a href="<?= BASE_URL ?>/dashboard/index">Dashboard</a>
        <a href="<?= BASE_URL ?>/artikel/index">CRUD Artikel (P10)</a>
        <a href="<?= BASE_URL ?>/artikel/api-demo">Demo REST API &amp; Fetch (P12)</a>
        <?php if ($currentUser): ?>
            <a href="<?= BASE_URL ?>/auth/logout">Logout (<?= htmlspecialchars($currentUser['username']) ?>)</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/auth/login">Login</a>
        <?php endif; ?>
    </nav>
</header>
<div class="container">

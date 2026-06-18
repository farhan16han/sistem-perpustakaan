<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined("BASE_URL")) {
    define("BASE_URL", "/perpustakaan");
}

if (!isset($_SESSION['login'])) {
    header("Location: " . BASE_URL . "/auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title ?? 'Dashboard'; ?> | Sistem Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap, Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/style.css">
</head>
<body class="app-body">

<div class="app-wrapper">
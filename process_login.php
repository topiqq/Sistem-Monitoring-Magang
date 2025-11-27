<?php
session_start();

if (!isset($_GET['data'])) {
    header("Location: login.php");
    exit;
}

$userData = json_decode($_GET['data'], true);

// Jika gagal decode
if (!$userData) {
    header("Location: login.php");
    exit;
}

// Simpan ke session PHP
$_SESSION['user'] = $userData;

// Debug opsional:
// echo "<pre>"; print_r($_SESSION); echo "</pre>";

header("Location: index.php");
exit;

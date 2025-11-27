<?php
if (!isset($_SESSION))
    session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<script>
    console.log("HEADER LOADED");
</script>
<script src="assets/js/api.js"></script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Monitoring Mahasiswa Magang</title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
    <div class="background-blur"></div>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
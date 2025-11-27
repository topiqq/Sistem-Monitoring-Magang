<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

$page = "views/{$role}/dashboard.php";

if(isset($_GET['page']))
{
    $pageName = $_GET['page'];

    if($role == 'admin'){
        $allow = ["mahasiswa","dosen","perusahaan","laporan","evaluasi"];
        if(in_array($pageName,$allow))
            $page = "views/admin/$pageName.php";
    }

    if($role == 'mahasiswa'){
        if($pageName == 'laporan')
            $page = "views/mahasiswa/laporan.php";

        if($pageName == 'evaluasi')
            $page = "views/mahasiswa/evaluasi.php";
    }

    if($role == 'dosen'){
        if($pageName == 'mahasiswa')
            $page = "views/dosen/mahasiswa.php";

        if($pageName == 'laporan')
            $page = "views/dosen/laporan.php";

        if($pageName == 'evaluasi')
            $page = "views/dosen/evaluasi.php";
    }
}

include "layouts/header.php";
include "layouts/navbar.php";
include $page;
include "layouts/footer.php";

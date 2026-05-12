<?php
$role = $_SESSION['user']['role'];
?>

<div class="sidebar" id="sidebar">
    <button class="toggle-btn" id="toggleSidebar">☰</button>
    <h2 class="sidebar-title"><?= ucfirst($role) ?> Panel</h2>

    <ul class="sidebar-menu">

        <li><a href="index.php">🏠 <span>Dashboard</span></a></li>

        <?php if ($role == 'admin') { ?>
            <li><a href="index.php?page=mahasiswa">📘 <span>Mahasiswa</span></a></li>
            <li><a href="index.php?page=dosen">📗 <span>Dosen</span></a></li>
            <li><a href="index.php?page=perusahaan">🏢 <span>Perusahaan</span></a></li>
            <li><a href="index.php?page=laporan">📝 <span>Laporan</span></a></li>
            <li><a href="index.php?page=evaluasi">⭐ <span>Evaluasi</span></a></li>
        <?php } ?>

        <?php if ($role == 'mahasiswa') { ?>
            <li><a href="index.php?page=laporan">📝 <span>Laporan Mingguan</span></a></li>
            <li><a href="index.php?page=evaluasi">⭐ <span>Evaluasi Saya</span></a></li>
        <?php } ?>

        <?php if ($role == 'dosen') { ?>
            <li><a href="index.php?page=mahasiswa">📘 <span>Mahasiswa</span></a></li>
            <li><a href="index.php?page=laporan">📝 <span>Laporan Mahasiswa</span></a></li>
            <li><a href="index.php?page=evaluasi">⭐ <span>Evaluasi</span></a></li>
        <?php } ?>

        <li><a href="logout.php" class="logout">🚪 <span>Logout</span></a></li>
    </ul>
</div>

<div class="main" id="main">
    <div class="topbar">
        <button id="toggleSidebarTop" class="toggle-top">☰</button>
        <div class="user-info"><?= $_SESSION['user']['email'] ?? 'User' ?></div>
    </div>
    <div class="dashboard-container">
    <h1 class="dashboard-title">
        Dashboard Admin
    </h1>

    <p class="dashboard-subtitle">
        Selamat datang,
        <?= $user['email'] ?? 'User'; ?>
    </p>

    <div class="menu-cards">

        <a href="index.php?page=mahasiswa" class="menu-card">
            <h3>📘 Mahasiswa</h3>
            <p>Kelola data mahasiswa</p>
        </a>

        <a href="index.php?page=dosen" class="menu-card">
            <h3>📗 Dosen</h3>
            <p>Kelola dosen pembimbing</p>
        </a>

        <a href="index.php?page=perusahaan" class="menu-card">
            <h3>🏢 Perusahaan</h3>
            <p>Kelola tempat magang</p>
        </a>

        <a href="index.php?page=laporan" class="menu-card">
            <h3>📝 Laporan Magang</h3>
            <p>Review laporan mahasiswa</p>
        </a>

    </div>
</div>
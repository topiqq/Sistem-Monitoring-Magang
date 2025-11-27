<div class="content">

    <h2>Dashboard Mahasiswa</h2>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Laporan</h3>
            <div id="totalLaporan" class="card-number">0</div>
        </div>

    </div>

</div>

<script>

async function loadDashboard(){

    const MHS = <?= $user['user']['id_ref'] ?>;

    const data = await api("laporan.php?id_mahasiswa="+MHS);

    document.getElementById("totalLaporan").innerText = data.length;
}

loadDashboard();

</script>

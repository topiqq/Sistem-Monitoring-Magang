<div class="content">

    <h2>Laporan Mingguan Saya</h2>
    <button onclick="tambahLaporan()">+ Tambah Laporan</button>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Aktivitas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="data-laporan"></tbody>
    </table>
</div>

<script>

async function loadLaporan() {
    const user = <?= json_encode($_SESSION['user']); ?>;
    const id_mhs = user.user.id_ref;

    const data = await api(`laporan.php?id_mahasiswa=${id_mhs}`);

    let rows = "";
    data.forEach(l => {
        rows += `
        <tr>
            <td>${l.tanggal}</td>
            <td>${l.aktivitas}</td>
            <td>
                <button onclick="editLaporan(${l.id_laporan})">Edit</button>
                <button onclick="hapusLaporan(${l.id_laporan})">Hapus</button>
            </td>
        </tr>`;
    });

    document.getElementById("data-laporan").innerHTML = rows;
}

window.addEventListener("load", loadLaporan);


async function tambahLaporan() {
    const user = <?= json_encode($_SESSION['user']); ?>;
    const id_mhs = user.user.id_ref;

    const tanggal = prompt("Tanggal (YYYY-MM-DD):", "");
    const aktivitas = prompt("Aktivitas hari ini:", "");

    const res = await api("laporan.php", "POST", {
        id_mahasiswa: id_mhs,
        tanggal,
        aktivitas,
    });

    alert(res.message);
    loadLaporan();
}

async function editLaporan(id) {
    const l = await api(`laporan.php?id=${id}`);

    const tanggal = prompt("Tanggal:", l.tanggal);
    const aktivitas = prompt("Aktivitas:", l.aktivitas);

    const res = await api("laporan.php", "PUT", {
        id_laporan: id,
        tanggal,
        aktivitas,
    });

    alert(res.message);
    loadLaporan();
}

async function hapusLaporan(id) {
    if(!confirm("Yakin hapus laporan ini?")) return;

    const res = await api(`laporan.php?id=${id}`, "DELETE");
    alert(res.message);

    loadLaporan();
}

</script>

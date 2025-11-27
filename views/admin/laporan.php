<div class="content">
    <h2>Data Laporan Mahasiswa</h2>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Mahasiswa</th>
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
        const data = await api("laporan.php");

        let rows = "";
        data.forEach(l => {
            rows += `
                <tr>
                    <td>${l.id_laporan}</td>
                    <td>${l.nama_mahasiswa}</td>
                    <td>${l.tanggal}</td>
                    <td>${l.aktivitas}</td>
                    <td>
                        <button onclick="hapusLaporan(${l.id_laporan})">Hapus</button>
                    </td>
                </tr>
            `;
        });

        document.getElementById("data-laporan").innerHTML = rows;
    }

    window.addEventListener("load", loadLaporan);

    // ================= DELETE =====================
    async function hapusLaporan(id) {
        if (!confirm("Hapus laporan ini?")) return;

        const res = await api(`laporan.php?id=${id}`, "DELETE");
        alert(res.message);

        loadLaporan();
    }
</script>

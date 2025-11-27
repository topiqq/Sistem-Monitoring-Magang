<div class="content">
    <h2>Data Evaluasi</h2>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Mahasiswa</th>
                <th>Dosen</th>
                <th>Aktivitas</th>
                <th>catatan</th>
                <th>Nilai</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="data-evaluasi"></tbody>
    </table>
</div>

<script>
    async function loadEvaluasi() {
        const data = await api("evaluasi.php");

        let rows = "";
        data.forEach(e => {
            rows += `
        <tr>
            <td>${e.id_evaluasi}</td>
            <td>${e.nama_mahasiswa}</td>
            <td>${e.nama_dosen}</td>
            <td>${e.aktivitas ?? "-"}</td>
            <td>${e.catatan ?? "-"}</td>
            <td>${e.nilai}</td>
            <td>${e.tanggal_evaluasi}</td>
            <td>
                <button onclick="hapusEvaluasi(${e.id_evaluasi})">Hapus</button>
            </td>
        </tr>
        `;
        });

        document.getElementById("data-evaluasi").innerHTML = rows;
    }

    window.addEventListener("load", loadEvaluasi);

    async function editEvaluasi(id) {
        const e = await api(`evaluasi.php?id=${id}`);

        const catatan = prompt("catatan:", e.catatan);
        const nilai = prompt("Nilai:", e.nilai);

        const res = await api("evaluasi.php", "PUT", {
            id_evaluasi: id,
            catatan,
            nilai
        });

        alert(res.message);
        loadEvaluasi();
    }

    async function hapusEvaluasi(id) {
        if (!confirm("Hapus evaluasi ini?")) return;

        const res = await api(`evaluasi.php?id=${id}`, "DELETE");
        alert(res.message);

        loadEvaluasi();
    }
</script>
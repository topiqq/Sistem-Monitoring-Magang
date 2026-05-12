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

<div id="detailAdminModal" class="modal" style="display:none;">
    <div class="modal-box">
        <h3 id="modalAdmin-nama"></h3>
        <small id="modalAdmin-tanggal"></small>
        <hr>
        <h4>Aktivitas Laporan:</h4>
        <p id="modalAdmin-aktivitas" style="white-space: pre-wrap;"></p>

        <button onclick="closeAdminModal()">Tutup</button>
    </div>
</div>

<script>
    function ringkasTeks(teks, batas = 40) {
        if (!teks) return '-';
        return teks.length > batas ? teks.substring(0, batas) + '...' : teks;
    }

    async function loadLaporan() {
        const data = await api("laporan.php");

        let rows = "";
        data.forEach(l => {
            rows += `
                <tr>
                    <td>${l.id_laporan}</td>
                    <td>${l.nama_mahasiswa}</td>
                    <td>${l.tanggal}</td>
                    <td>${ringkasTeks(l.aktivitas)}</td>
                    <td>
                        <button onclick="detailAdmin(${l.id_laporan})">Detail</button>
                        <button onclick="hapusLaporan(${l.id_laporan})">Hapus</button>
                    </td>
                </tr>
            `;
        });

        document.getElementById("data-laporan").innerHTML = rows;
    }

    window.addEventListener("load", loadLaporan);

    // ================= DETAIL ADMIN =====================
    async function detailAdmin(id) {
        const d = await api("laporan.php?id=" + id);

        document.getElementById("modalAdmin-nama").innerText = `Laporan dari ${d.nama_mahasiswa}`;
        document.getElementById("modalAdmin-tanggal").innerText = d.tanggal;
        document.getElementById("modalAdmin-aktivitas").innerText = d.aktivitas;

        document.getElementById("detailAdminModal").style.display = "flex";
    }

    function closeAdminModal() {
        document.getElementById("detailAdminModal").style.display = "none";
    }

    // ================= DELETE =====================
    async function hapusLaporan(id) {
        if (!confirm("Hapus laporan ini?")) return;

        const res = await api(`laporan.php?id=${id}`, "DELETE");
        alert(res.message);

        loadLaporan();
    }
</script>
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

<div id="laporanModal" class="modal" style="display:none;">
    <div class="modal-box">
        <h3 id="modalTitleLaporan">Tambah Laporan</h3>
        <form id="laporanForm">
            <input type="hidden" id="laporan_id">

            <label for="laporan_tanggal">Tanggal (YYYY-MM-DD):</label>
            <input type="date" id="laporan_tanggal" required>

            <label for="laporan_aktivitas">Aktivitas Hari Ini:</label>
            <textarea id="laporan_aktivitas" required></textarea>

            <button type="submit" id="btn-save-laporan">Simpan</button>
            <button type="button" onclick="closeLaporanModal()">Tutup</button>
        </form>
    </div>
</div>

<script>

    // Utility function to shorten long text
    function ringkasTeks(teks, batas = 40) {
        if (!teks) return '-';
        return teks.length > batas ? teks.substring(0, batas) + '...' : teks;
    }

    async function loadLaporan() {
        const user = <?= json_encode($_SESSION['user']); ?>;
        const id_mhs = user.user.id_ref;

        const data = await api(`laporan.php?id_mahasiswa=${id_mhs}`);

        let rows = "";
        data.forEach(l => {
            rows += `
        <tr>
            <td>${l.tanggal}</td>
            <td>${ringkasTeks(l.aktivitas)}</td>
            <td>
                <button onclick="editLaporan(${l.id_laporan})">Edit</button>
                <button onclick="hapusLaporan(${l.id_laporan})">Hapus</button>
            </td>
        </tr>`;
        });

        document.getElementById("data-laporan").innerHTML = rows;
    }

    window.addEventListener("load", loadLaporan);

    // New/Modified functions for Modal
    function openLaporanModal(id = null, data = {}) {
        document.getElementById("laporan_id").value = id || '';
        document.getElementById("modalTitleLaporan").innerText = id ? "Edit Laporan" : "Tambah Laporan";

        if (id) {
            document.getElementById("laporan_tanggal").value = data.tanggal;
            document.getElementById("laporan_aktivitas").value = data.aktivitas;
        } else {
            document.getElementById("laporanForm").reset();
            // Set default date to today for convenience in Tambah
            const today = new Date().toISOString().split('T')[0];
            document.getElementById("laporan_tanggal").value = today;
        }

        document.getElementById("laporanModal").style.display = "flex";
    }

    function closeLaporanModal() {
        document.getElementById("laporanModal").style.display = "none";
    }

    async function tambahLaporan() {
        openLaporanModal(null);
    }

    async function editLaporan(id) {
        const l = await api(`laporan.php?id=${id}`);
        openLaporanModal(id, l);
    }

    // New form submission handler
    document.getElementById("laporanForm").addEventListener("submit", async function (e) {
        e.preventDefault();

        const user = <?= json_encode($_SESSION['user']); ?>;
        const id_mhs = user.user.id_ref;
        const id_laporan = document.getElementById("laporan_id").value;
        const isEdit = !!id_laporan;

        const tanggal = document.getElementById("laporan_tanggal").value;
        const aktivitas = document.getElementById("laporan_aktivitas").value;

        let res;
        let payload = { tanggal, aktivitas };

        if (isEdit) {
            payload.id_laporan = id_laporan;
            res = await api("laporan.php", "PUT", payload);
        } else {
            payload.id_mahasiswa = id_mhs; // Only needed for POST
            res = await api("laporan.php", "POST", payload);
        }

        alert(res.message);
        closeLaporanModal();
        loadLaporan();
    });


    async function hapusLaporan(id) {
        if (!confirm("Yakin hapus laporan ini?")) return;

        const res = await api(`laporan.php?id=${id}`, "DELETE");
        alert(res.message);

        loadLaporan();
    }

</script>
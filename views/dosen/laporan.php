<div class="content">
    <h2>Laporan Mahasiswa Bimbingan</h2>

    <table class="table-data">
        <thead>
            <tr>
                <th>No</th>
                <th>Mahasiswa</th>
                <th>Tanggal</th>
                <th>Aktivitas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="laporan-body"></tbody>
    </table>
</div>


<!-- MODAL -->
<div id="detailModal" class="modal" style="display:none;">
    <div class="modal-box">

        <h3 id="modal-nama"></h3>
        <small id="modal-tanggal"></small>
        <p id="modal-aktivitas"></p>

        <hr>

        <h4>Evaluasi</h4>

        <textarea id="ev_catatan" placeholder="Catatan evaluasi..."></textarea>
        <input id="ev_nilai" type="number" min="0" max="100" placeholder="Nilai">

        <button id="btn-save">Simpan Evaluasi</button>
        <button id="btn-close" onclick="closeModal()">Tutup</button>

    </div>
</div>

<script>

    // LOAD LAPORAN
    async function loadData() {
        <?php $dosen_id = $user['user']['id_ref']; ?>
        const DOSEN = <?= $dosen_id ?>;

        const data = await api("laporan.php?id_dosen=" + DOSEN);

        let rows = "";

        data.forEach((l, i) => {
            rows += `
        <tr>
            <td>${i+1}</td>
            <td>${l.nama_mahasiswa}</td>
            <td>${l.tanggal}</td>
            <td>${l.aktivitas.substring(0, 40)}...</td>
            <td>
                <button onclick="detail(${l.id_laporan})">Detail</button>
            </td>
        </tr>`;
        });

        document.getElementById("laporan-body").innerHTML = rows;
    }

    loadData();

    // ============== DETAIL ==============

    let selectedMahasiswa = null;
    let selectedLaporan = null;

    async function detail(id) {
        const d = await api("laporan.php?id=" + id);

        selectedMahasiswa = d.id_mahasiswa;
        selectedLaporan = d.id_laporan;

        document.getElementById("modal-nama").innerText = d.nama_mahasiswa;
        document.getElementById("modal-tanggal").innerText = d.tanggal;
        document.getElementById("modal-aktivitas").innerText = d.aktivitas;

        document.getElementById("detailModal").style.display = "flex";
    }

    function closeModal() {
        document.getElementById("detailModal").style.display = "none";
    }

    // SAVE EVALUASI
    document.getElementById("btn-save").addEventListener("click", async () => {

        const catatan = document.getElementById("ev_catatan").value;
        const nilai = document.getElementById("ev_nilai").value;

        const res = await api("evaluasi.php", "POST", {
            id_laporan: selectedLaporan,
            id_mahasiswa: selectedMahasiswa,
            id_dosen: <?= $user['user']['id_ref'] ?>,
            catatan,
            nilai
        });

        alert(res.message);
        closeModal();
        loadData();
    });

</script>
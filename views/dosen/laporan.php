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
    function ringkasTeks(teks, batas = 40) {
        if (!teks) return '-';
        return teks.length > batas ? teks.substring(0, batas) + '...' : teks;
    }

    // LOAD LAPORAN
    async function loadData() {
        <?php $dosen_id = $user['user']['id_ref']; ?>
        const DOSEN = <?= $dosen_id ?>;

        const data = await api("laporan.php?id_dosen=" + DOSEN);

        let rows = "";

        data.forEach((l, i) => {
            rows += `
        <tr>
            <td>${i + 1}</td>
            <td>${l.nama_mahasiswa}</td>
            <td>${l.tanggal}</td>
            <td>${ringkasTeks(l.aktivitas)}</td>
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

        selectedMahasiswa = d.id_mahasiswa;   // FIX
        selectedLaporan = d.id_laporan;       // FIX

        document.getElementById("modal-nama").innerText = d.nama_mahasiswa;
        document.getElementById("modal-tanggal").innerText = d.tanggal;
        document.getElementById("modal-aktivitas").innerText = d.aktivitas;

        if (d.id_evaluasi) {
            // SUDAH DIEVALUASI (READ-ONLY)
            document.getElementById("ev_catatan").value = d.catatan;
            document.getElementById("ev_nilai").value = d.nilai;

            document.getElementById("ev_catatan").disabled = true;
            document.getElementById("ev_nilai").disabled = true;
            document.getElementById("btn-save").style.display = "none";

        } else {
            // BELUM DIEVALUASI (BISA ISI)
            document.getElementById("ev_catatan").value = "";
            document.getElementById("ev_nilai").value = "";

            document.getElementById("ev_catatan").disabled = false;
            document.getElementById("ev_nilai").disabled = false;
            document.getElementById("btn-save").style.display = "block";
        }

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
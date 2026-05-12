<div class="content">
    <h2>Laporan Belum Dievaluasi</h2>
    <div id="laporan-list"></div>
</div>

<div id="evalModal" class="modal" style="display:none;">
    <div class="modal-box">

        <h3 id="eval-nama"></h3>
        <small id="eval-tanggal"></small>

        <p id="eval-aktivitas"></p>

        <hr>

        <h4>Evaluasi</h4>
        <textarea id="eval_catatan" placeholder="Catatan evaluasi..."></textarea>
        <input id="eval_nilai" type="number" min="0" max="100" placeholder="Nilai">

        <button id="btn-eval-save">Simpan Evaluasi</button>
        <button onclick="closeEvalModal()">Tutup</button>
    </div>
</div>
<script>

    let listBelum = [];              // ⬅ GLOBAL LIST DATA LAPORAN
    let selectedMahasiswa = null;
    let selectedLaporan = null;


    // =============================================
    // LOAD LAPORAN BELUM DIEVALUASI
    // =============================================
    async function loadBelumEvaluasi() {

        listBelum = await api(
            "laporan.php?belum_evaluasi&id_dosen=<?= $user['user']['id_ref'] ?>"
        );

        let html = "";

        listBelum.forEach(l => {
            html += `
            <div class="laporan-card">
                <div class="laporan-head">
                    <span class="mhs">${l.nama_mahasiswa}</span>
                    <span class="tgl">${l.tanggal}</span>
                </div>

                <div class="laporan-body">${l.aktivitas}</div>

                <button onclick="beriEvaluasi(${l.id_laporan})">Evaluasi</button>
            </div>
        `;
        });

        document.getElementById("laporan-list").innerHTML = html;
    }

    loadBelumEvaluasi();


    // =============================================
    // BUKA MODAL EVALUASI — DATA DIAMBIL DARI listBelum
    // =============================================
    function beriEvaluasi(id_laporan) {

        const l = listBelum.find(x => x.id_laporan == id_laporan);

        if (!l) {
            alert("Data laporan tidak ditemukan.");
            return;
        }

        selectedMahasiswa = l.id_mahasiswa;
        selectedLaporan = l.id_laporan;

        document.getElementById("eval-nama").innerText = l.nama_mahasiswa;
        document.getElementById("eval-tanggal").innerText = l.tanggal;
        document.getElementById("eval-aktivitas").innerText = l.aktivitas;

        document.getElementById("evalModal").style.display = "flex";
    }


    // =============================================
    // TUTUP MODAL
    // =============================================
    function closeEvalModal() {
        document.getElementById("evalModal").style.display = "none";
    }


    // =============================================
    // SAVE EVALUASI
    // =============================================
    document.getElementById("btn-eval-save").addEventListener("click", async () => {

        const catatan = document.getElementById("eval_catatan").value;
        const nilai = document.getElementById("eval_nilai").value;

        const res = await api("evaluasi.php", "POST", {
            id_laporan: selectedLaporan,
            id_mahasiswa: selectedMahasiswa,
            id_dosen: <?= $user['user']['id_ref'] ?>,
            catatan,
            nilai
        });

        alert(res.message);

        closeEvalModal();
        loadBelumEvaluasi();   // refresh card
    });

</script>
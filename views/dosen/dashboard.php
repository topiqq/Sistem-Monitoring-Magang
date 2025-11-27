<div class="content">
    <h2>Laporan Belum Dievaluasi</h2>
    <div id="laporan-list"></div>
</div>

<script>
async function loadBelumEvaluasi() {
    const data = await api("laporan.php?belum_evaluasi");

    let html = "";

    data.forEach(l => {
        html += `
        <div class="laporan-card">
            <div class="laporan-head">
                <span class="mhs">${l.nama_mahasiswa}</span>
                <span class="tgl">${l.tanggal}</span>
            </div>

            <div class="laporan-body">${l.aktivitas}</div>

            <button onclick="beriEvaluasi(${l.id_mahasiswa})">Evaluasi</button>
        </div>
        `;
    });

    document.getElementById("laporan-list").innerHTML = html;
}

loadBelumEvaluasi();
</script>


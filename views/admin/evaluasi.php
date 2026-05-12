<div class="content">
    <h2>Data Evaluasi</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mahasiswa</th>
                <th>Dosen</th>
                <th>Aktivitas</th>
                <th>Catatan</th>
                <th>Nilai</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="data-evaluasi"></tbody>
    </table>
</div>

<!-- MODAL -->
<div id="modal" class="modal" style="display: none;">
    <div class="modal-box" id="modal-content"></div>
</div>

<script>

// BATASI KATA DI TABEL
function limitWords(text, maxWords = 12) {
    if (!text) return "-";
    const words = text.split(" ");
    return words.length > maxWords
        ? words.slice(0, maxWords).join(" ") + "..."
        : text;
}

// LOAD DATA TABEL
async function loadEvaluasi() {
    const data = await api("evaluasi.php");

    let rows = "";
    data.forEach((e, i) => {
        rows += `
        <tr>
            <td>${i + 1}</td>
            <td>${e.nama_mahasiswa}</td>
            <td>${e.nama_dosen}</td>
            <td>${limitWords(e.aktivitas)}</td>
            <td>${limitWords(e.catatan)}</td>
            <td>${e.nilai}</td>
            <td>${e.tanggal_evaluasi}</td>
            <td>
                <button onclick="showDetail(${e.id_evaluasi})">Detail</button>
                <button onclick="hapusEvaluasi(${e.id_evaluasi})">Hapus</button>
            </td>
        </tr>`;
    });

    document.getElementById("data-evaluasi").innerHTML = rows;
}

window.addEventListener("load", loadEvaluasi);

// TAMPILKAN DETAIL DALAM MODAL
async function showDetail(id) {
    const e = await api(`evaluasi.php?id=${id}`);

    document.getElementById("modal-content").innerHTML = `
        <h3>Detail Evaluasi</h3>

        <p><b>ID:</b> ${e.id_evaluasi}</p>
        <p><b>Mahasiswa:</b> ${e.nama_mahasiswa}</p>
        <p><b>Dosen:</b> ${e.nama_dosen}</p>

        <label>Aktivitas:</label>
        <p>${e.aktivitas}</p>

        <label>Catatan:</label>
        <p>${e.catatan}</p>

        <p><b>Nilai:</b> ${e.nilai}</p>
        <p><b>Tanggal:</b> ${e.tanggal_evaluasi}</p>

        <button onclick="closeDetail()">Tutup</button>
    `;

    document.getElementById("modal").style.display = "flex";
}

// TUTUP MODAL
function closeDetail() {
    document.getElementById("modal").style.display = "none";
}

// HAPUS EVALUASI
async function hapusEvaluasi(id) {
    if (!confirm("Hapus evaluasi ini?")) return;

    const res = await api(`evaluasi.php?id=${id}`, "DELETE");
    alert(res.message);

    loadEvaluasi();
}

</script>

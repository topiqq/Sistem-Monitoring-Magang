<div class="content">
    <h2>Data Evaluasi</h2>

    <table class="table-data">
        <thead>
            <tr>
                <th>No</th>
                <th>Mahasiswa</th>
                <th>Tanggal</th>
                <th>Nilai</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="ev-body"></tbody>
    </table>
</div>


<!-- MODAL EDIT -->
<div id="modalEdit" class="modal" style="display:none;">
    <div class="modal-box">

        <h3>Edit Evaluasi</h3>

        <textarea id="edit_catatan"></textarea>
        <input type="number" id="edit_nilai">

        <button id="btn-update">Update</button>
        <button onclick="closeEdit()">Close</button>

    </div>
</div>

<script>

let selectedEval = null;

// LOAD
async function loadEval(){
    const DOSEN = <?= $user['user']['id_ref'] ?>;

    const data = await api("evaluasi.php?id_dosen="+DOSEN);

    let rows = "";

    data.forEach((e,i)=>{
        rows += `
        <tr>
            <td>${i+1}</td>
            <td>${e.nama_mahasiswa}</td>
            <td>${e.tanggal_evaluasi}</td>
            <td>${e.nilai ?? "-"}</td>
            <td>${e.catatan ?? "-"}</td>
            <td>
                <button onclick="edit(${e.id_evaluasi}, '${e.catatan}', ${e.nilai})">Edit</button>
                <button onclick="hapus(${e.id_evaluasi})">Hapus</button>
            </td>
        </tr>`;
    });

    document.getElementById("ev-body").innerHTML = rows;
}

loadEval();


// ------------- EDIT ----------
function edit(id, catatan, nilai){
    selectedEval = id;

    document.getElementById("edit_catatan").value = catatan;
    document.getElementById("edit_nilai").value = nilai;

    document.getElementById("modalEdit").style.display="flex";
}

function closeEdit(){
    document.getElementById("modalEdit").style.display="none";
}

document.getElementById("btn-update").addEventListener("click", async()=>{

    const cat = document.getElementById("edit_catatan").value;
    const nil = document.getElementById("edit_nilai").value;

    const res = await api("evaluasi.php","PUT",{
        id_evaluasi: selectedEval,
        catatan: cat,
        nilai: nil
    });

    alert(res.message);
    closeEdit();
    loadEval();
});


// ----------- HAPUS --------------
async function hapus(id){
    if(!confirm("Hapus evaluasi?")) return;

    const res = await api("evaluasi.php?id="+id, "DELETE");

    alert(res.message);
    loadEval();
}

</script>

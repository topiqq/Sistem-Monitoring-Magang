<div class="content">
    <h2>Data Dosen Pembimbing</h2>
    <button onclick="tambahDosen()">+ Tambah Dosen</button>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="data-dosen"></tbody>
    </table>
</div>

<div id="dosenModal" class="modal" style="display:none;">
    <div class="modal-box">
        <h3 id="modalTitleDosen">Tambah Dosen</h3>
        <form id="dosenForm">
            <input type="hidden" id="dosen_id">

            <label for="dosen_nama">Nama Dosen:</label>
            <input type="text" id="dosen_nama" required>

            <label for="dosen_nip">NIP:</label>
            <input type="text" id="dosen_nip">

            <label for="dosen_no_hp">No HP:</label>
            <input type="text" id="dosen_no_hp">

            <label for="dosen_email">Email:</label>
            <input type="email" id="dosen_email" required>

            <label for="dosen_alamat">Alamat:</label>
            <textarea id="dosen_alamat"></textarea>

            <button type="submit" id="btn-save-dosen">Simpan</button>
            <button type="button" onclick="closeDosenModal()">Tutup</button>
        </form>
    </div>
</div>

<script>
    async function loadDosen() {
        const data = await api("dosen.php");

        let rows = "";
        data.forEach(d => {
            rows += `
                <tr>
                    <td>${d.id_dosen}</td>
                    <td>${d.nama_dosen}</td>
                    <td>${d.nip}</td>
                    <td>${d.no_hp}</td>
                    <td>${d.email}</td>
                    <td>${d.alamat}</td>
                    <td>
                        <button onclick="editDosen(${d.id_dosen})">Edit</button>
                        <button onclick="hapusDosen(${d.id_dosen})">Hapus</button>
                    </td>
                </tr>
            `;
        });

        document.getElementById("data-dosen").innerHTML = rows;
    }

    window.addEventListener("load", loadDosen);


    // New/Modified functions for Modal
    function openDosenModal(id = null, data = {}) {
        document.getElementById("dosen_id").value = id || '';
        document.getElementById("modalTitleDosen").innerText = id ? "Edit Dosen" : "Tambah Dosen";

        if (id) {
            document.getElementById("dosen_nama").value = data.nama_dosen;
            document.getElementById("dosen_nip").value = data.nip;
            document.getElementById("dosen_no_hp").value = data.no_hp;
            document.getElementById("dosen_email").value = data.email;
            document.getElementById("dosen_alamat").value = data.alamat;
        } else {
            document.getElementById("dosenForm").reset();
        }

        document.getElementById("dosenModal").style.display = "flex";
    }

    function closeDosenModal() {
        document.getElementById("dosenModal").style.display = "none";
    }

    async function tambahDosen() {
        openDosenModal(null);
    }

    async function editDosen(id) {
        const d = await api(`dosen.php?id=${id}`);
        openDosenModal(id, d);
    }

    // New form submission handler
    document.getElementById("dosenForm").addEventListener("submit", async function (e) {
        e.preventDefault();

        const id_dosen = document.getElementById("dosen_id").value;
        const isEdit = !!id_dosen;

        const nama_dosen = document.getElementById("dosen_nama").value;
        const nip = document.getElementById("dosen_nip").value;
        const no_hp = document.getElementById("dosen_no_hp").value;
        const email = document.getElementById("dosen_email").value;
        const alamat = document.getElementById("dosen_alamat").value;

        let res;
        let payload = { nama_dosen, nip, no_hp, email, alamat };

        if (isEdit) {
            payload.id_dosen = id_dosen;
            res = await api("dosen.php", "PUT", payload);
        } else {
            res = await api("dosen.php", "POST", payload);
        }

        alert(res.message);
        closeDosenModal();
        loadDosen();
    });

    async function hapusDosen(id) {
        if (!confirm("Hapus dosen ini?")) return;

        const res = await api(`dosen.php?id=${id}`, "DELETE");
        alert(res.message);

        loadDosen();
    }
</script>
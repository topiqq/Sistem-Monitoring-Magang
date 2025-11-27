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


    // ================== CRUD ==================

    async function tambahDosen() {
        const nama_dosen = prompt("Nama Dosen:");
        const nip = prompt("NIP:");
        const no_hp = prompt("No HP:");
        const email = prompt("Email:");
        const alamat = prompt("Alamat:");

        const res = await api("dosen.php", "POST", {
            nama_dosen, nip, no_hp, email, alamat
        });

        alert(res.message);
        loadDosen();
    }

    async function editDosen(id) {
        const d = await api(`dosen.php?id=${id}`);

        const nama_dosen = prompt("Nama:", d.nama_dosen);
        const nip = prompt("NIP:", d.nip);
        const no_hp = prompt("No HP:", d.no_hp);
        const email = prompt("Email:", d.email);
        const alamat = prompt("Alamat:", d.alamat);

        const res = await api("dosen.php", "PUT", {
            id_dosen: id,
            nama_dosen, nip, no_hp, email, alamat
        });

        alert(res.message);
        loadDosen();
    }

    async function hapusDosen(id) {
        if (!confirm("Hapus dosen ini?")) return;

        const res = await api(`dosen.php?id=${id}`, "DELETE");
        alert(res.message);

        loadDosen();
    }
</script>
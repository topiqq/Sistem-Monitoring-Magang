<div class="content">
    <h2>Data Mahasiswa</h2>
    <button onclick="tambahMahasiswa()">+ Tambah Mahasiswa</button>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Dosen</th>
                <th>Perusahaan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="data-mahasiswa"></tbody>
    </table>
</div>
<script>
    async function loadMahasiswa() {
        const data = await api("mahasiswa.php");

        let rows = "";
        data.forEach(m => {
            rows += `
            <tr>
                <td>${m.id_mahasiswa}</td>
                <td>${m.nama}</td>
                <td>${m.nim}</td>
                <td>${m.no_hp}</td>
                <td>${m.email}</td>
                <td>${m.alamat}</td>
                <td>${m.nama_dosen}</td>
                <td>${m.nama_perusahaan}</td>
                <td>
                    <button onclick="editMahasiswa(${m.id_mahasiswa})">Edit</button>
                    <button onclick="hapusMahasiswa(${m.id_mahasiswa})">Hapus</button>
                </td>
            </tr>
        `;
        });

        document.getElementById("data-mahasiswa").innerHTML = rows;
    }

    window.addEventListener("load", function () {
        loadMahasiswa();
    });

    async function hapusMahasiswa(id) {
        if (!confirm("Hapus data ini?")) return;

        const res = await api(`mahasiswa.php?id=${id}`, "DELETE");
        alert(res.message);

        loadMahasiswa();
    }

    async function tambahMahasiswa() {
        const nama = prompt("Nama:");
        const nim = prompt("NIM:");
        const no_hp = prompt("No HP:");
        const email = prompt("Email:");
        const alamat = prompt("Alamat:");
        const id_dosen = prompt("ID Dosen:");
        const id_perusahaan = prompt("ID Perusahaan:");

        const res = await api("mahasiswa.php", "POST", {
            nama, nim, no_hp, email, alamat, id_dosen, id_perusahaan
        });

        alert(res.message);
        loadMahasiswa();
    }

    async function editMahasiswa(id) {
        const m = await api(`mahasiswa.php?id=${id}`);

        const nama = prompt("Nama:", m.nama);
        const nim = prompt("NIM:", m.nim);
        const no_hp = prompt("NIM:", m.no_hp);
        const email = prompt("NIM:", m.email);
        const alamat = prompt("NIM:", m.alamat);
        const id_dosen = prompt("ID Dosen:", m.id_dosen);
        const id_perusahaan = prompt("Tempat Magang:", m.id_perusahaan);

        const res = await api("mahasiswa.php", "PUT", {
            id_mahasiswa: id,
            nama,
            nim,
            no_hp,
            email,
            alamat,
            id_dosen,
            id_perusahaan
        });

        alert(res.message);
        loadMahasiswa();
    }
</script>
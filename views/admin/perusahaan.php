<div class="content">
    <h2>Data Perusahaan</h2>
    <button onclick="tambahPerusahaan()">+ Tambah Perusahaan</button>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Perusahaan</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Posisi Magang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="data-perusahaan"></tbody>
    </table>
</div>

<script>
    async function loadPerusahaan() {
        const data = await api("perusahaan.php");

        let rows = "";
        data.forEach(p => {
            rows += `
                <tr>
                    <td>${p.id_perusahaan}</td>
                    <td>${p.nama_perusahaan}</td>
                    <td>${p.alamat}</td>
                    <td>${p.email}</td>
                    <td>${p.posisi_magang}</td>
                    <td>
                        <button onclick="editPerusahaan(${p.id_perusahaan})">Edit</button>
                        <button onclick="hapusPerusahaan(${p.id_perusahaan})">Hapus</button>
                    </td>
                </tr>
            `;
        });

        document.getElementById("data-perusahaan").innerHTML = rows;
    }

    window.addEventListener("load", loadPerusahaan);

    // ================== CRUD ==================

    async function tambahPerusahaan() {
        const nama = prompt("Nama Perusahaan:");
        const alamat = prompt("Alamat:");
        const email = prompt("Email:");
        const posisi_magang = prompt("Posisi Magang:");

        const res = await api("perusahaan.php", "POST", {
            nama_perusahaan: nama,
            alamat,
            email,
            posisi_magang
        });

        alert(res.message);
        loadPerusahaan();
    }

    async function editPerusahaan(id) {
        const p = await api(`perusahaan.php?id=${id}`);

        const nama = prompt("Nama Perusahaan:", p.nama_perusahaan);
        const alamat = prompt("Alamat:", p.alamat);
        const email = prompt("Email:", p.email);
        const posisi_magang = prompt("Posisi Magang:", p.posisi_magang);

        const res = await api("perusahaan.php", "PUT", {
            id_perusahaan: id,
            nama_perusahaan: nama,
            alamat,
            email,
            posisi_magang
        });

        alert(res.message);
        loadPerusahaan();
    }

    async function hapusPerusahaan(id) {
        if (!confirm("Hapus perusahaan ini?")) return;

        const res = await api(`perusahaan.php?id=${id}`, "DELETE");
        alert(res.message);

        loadPerusahaan();
    }
</script>

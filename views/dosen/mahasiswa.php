<div class="content">
    <h2>Mahasiswa Bimbingan</h2>
    <table class="table-data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Perusahaan</th>
            </tr>
        </thead>
        <tbody id="mhs-body"></tbody>
    </table>
</div>

<script>

    async function loadMhs() {
        const DOSEN = <?= $user['user']['id_ref'] ?>;

        const data = await api("mahasiswa.php?id_dosen=" + DOSEN);

        let rows = "";

        data.forEach((m, i) => {
            rows += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${m.nama}</td>
                    <td>${m.nim}</td>
                    <td>${m.nama_perusahaan ?? "-"}</td>
                </tr>`;
        });

        document.getElementById("mhs-body").innerHTML = rows;
    }

    loadMhs();

</script>
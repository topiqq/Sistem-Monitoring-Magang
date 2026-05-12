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

<div id="perusahaanModal" class="modal" style="display:none;">
    <div class="modal-box">
        <h3 id="modalTitlePerusahaan">Tambah Perusahaan</h3>
        <form id="perusahaanForm">
            <input type="hidden" id="perusahaan_id">

            <label for="perusahaan_nama">Nama Perusahaan:</label>
            <input type="text" id="perusahaan_nama" required>

            <label for="perusahaan_alamat">Alamat:</label>
            <textarea id="perusahaan_alamat"></textarea>

            <label for="perusahaan_email">Email:</label>
            <input type="email" id="perusahaan_email">

            <label for="perusahaan_posisi">Posisi Magang:</label>
            <input type="text" id="perusahaan_posisi">

            <button type="submit" id="btn-save-perusahaan">Simpan</button>
            <button type="button" onclick="closePerusahaanModal()">Tutup</button>
        </form>
    </div>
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

    // New/Modified functions for Modal
    function openPerusahaanModal(id = null, data = {}) {
        document.getElementById("perusahaan_id").value = id || '';
        document.getElementById("modalTitlePerusahaan").innerText = id ? "Edit Perusahaan" : "Tambah Perusahaan";

        if (id) {
            document.getElementById("perusahaan_nama").value = data.nama_perusahaan;
            document.getElementById("perusahaan_alamat").value = data.alamat;
            document.getElementById("perusahaan_email").value = data.email;
            document.getElementById("perusahaan_posisi").value = data.posisi_magang;
        } else {
            document.getElementById("perusahaanForm").reset();
        }

        document.getElementById("perusahaanModal").style.display = "flex";
    }

    function closePerusahaanModal() {
        document.getElementById("perusahaanModal").style.display = "none";
    }

    async function tambahPerusahaan() {
        openPerusahaanModal(null);
    }

    async function editPerusahaan(id) {
        const p = await api(`perusahaan.php?id=${id}`);
        openPerusahaanModal(id, p);
    }

    // New form submission handler
    document.getElementById("perusahaanForm").addEventListener("submit", async function (e) {
        e.preventDefault();

        const id_perusahaan = document.getElementById("perusahaan_id").value;
        const isEdit = !!id_perusahaan;

        const nama_perusahaan = document.getElementById("perusahaan_nama").value;
        const alamat = document.getElementById("perusahaan_alamat").value;
        const email = document.getElementById("perusahaan_email").value;
        const posisi_magang = document.getElementById("perusahaan_posisi").value;

        let res;
        let payload = { nama_perusahaan, alamat, email, posisi_magang };

        if (isEdit) {
            payload.id_perusahaan = id_perusahaan;
            res = await api("perusahaan.php", "PUT", payload);
        } else {
            res = await api("perusahaan.php", "POST", payload);
        }

        alert(res.message);
        closePerusahaanModal();
        loadPerusahaan();
    });

    async function hapusPerusahaan(id) {
        if (!confirm("Hapus perusahaan ini?")) return;

        const res = await api(`perusahaan.php?id=${id}`, "DELETE");
        alert(res.message);

        loadPerusahaan();
    }
</script>
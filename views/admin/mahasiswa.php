<div class="content">
    <h2>Data Mahasiswa</h2>
    <button onclick="tambahMahasiswa()">+ Tambah Mahasiswa</button>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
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

<div id="mahasiswaModal" class="modal" style="display:none;">
    <div class="modal-box">
        <h3 id="modalTitleMahasiswa">Tambah Mahasiswa</h3>
        <form id="mahasiswaForm">
            <input type="hidden" id="mhs_id">

            <label for="mhs_nama">Nama:</label>
            <input type="text" id="mhs_nama" required>

            <label for="mhs_nim">NIM:</label>
            <input type="text" id="mhs_nim" required>

            <label for="mhs_no_hp">No HP:</label>
            <input type="text" id="mhs_no_hp">

            <label for="mhs_email">Email:</label>
            <input type="email" id="mhs_email">

            <label for="mhs_alamat">Alamat:</label>
            <textarea id="mhs_alamat"></textarea>

            <label for="mhs_id_dosen">Dosen Pembimbing:</label>
            <select id="mhs_id_dosen"></select>

            <label for="mhs_id_perusahaan">Perusahaan Magang:</label>
            <select id="mhs_id_perusahaan"></select>

            <button type="submit" id="btn-save-mhs">Simpan</button>
            <button type="button" onclick="closeMahasiswaModal()">Tutup</button>
        </form>
    </div>
</div>

<script>
    async function loadMahasiswa() {
        const data = await api("mahasiswa.php");

        let rows = "";
        data.forEach((m, i) => {
            rows += `
            <tr>
                <td>${i + 1}</td>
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

    // New logic for Dropdowns
    let listDosen = [];
    let listPerusahaan = [];

    async function loadDosenPerusahaanOptions() {
        // Only fetch once
        if (listDosen.length === 0 || listPerusahaan.length === 0) {
            listDosen = await api("dosen.php");
            listPerusahaan = await api("perusahaan.php");

            let selectDosen = document.getElementById("mhs_id_dosen");
            let selectPerusahaan = document.getElementById("mhs_id_perusahaan");

            selectDosen.innerHTML = '<option value="">-- Pilih Dosen --</option>';
            listDosen.forEach(d => {
                selectDosen.innerHTML += `<option value="${d.id_dosen}">${d.nama_dosen}</option>`;
            });

            selectPerusahaan.innerHTML = '<option value="">-- Pilih Perusahaan --</option>';
            listPerusahaan.forEach(p => {
                selectPerusahaan.innerHTML += `<option value="${p.id_perusahaan}">${p.nama_perusahaan}</option>`;
            });
        }
    }

    // Modal functions
    function openMahasiswaModal(id = null, data = {}) {
        loadDosenPerusahaanOptions(); // Load options before opening modal

        document.getElementById("mhs_id").value = id || '';
        document.getElementById("modalTitleMahasiswa").innerText = id ? "Edit Mahasiswa" : "Tambah Mahasiswa";

        if (id) {
            document.getElementById("mhs_nama").value = data.nama;
            document.getElementById("mhs_nim").value = data.nim;
            document.getElementById("mhs_no_hp").value = data.no_hp;
            document.getElementById("mhs_email").value = data.email;
            document.getElementById("mhs_alamat").value = data.alamat;
            document.getElementById("mhs_id_dosen").value = data.id_dosen || "";
            document.getElementById("mhs_id_perusahaan").value = data.id_perusahaan || "";
        } else {
            document.getElementById("mahasiswaForm").reset();
            // Ensure dropdowns reset to default
            document.getElementById("mhs_id_dosen").value = "";
            document.getElementById("mhs_id_perusahaan").value = "";
        }

        document.getElementById("mahasiswaModal").style.display = "flex";
    }

    function closeMahasiswaModal() {
        document.getElementById("mahasiswaModal").style.display = "none";
    }

    async function tambahMahasiswa() {
        openMahasiswaModal(null);
    }

    async function editMahasiswa(id) {
        const m = await api(`mahasiswa.php?id=${id}`);
        openMahasiswaModal(id, m);
    }

    // Form submission handler
    document.getElementById("mahasiswaForm").addEventListener("submit", async function (e) {
        e.preventDefault();

        const id_mahasiswa = document.getElementById("mhs_id").value;
        const isEdit = !!id_mahasiswa;

        const nama = document.getElementById("mhs_nama").value;
        const nim = document.getElementById("mhs_nim").value;
        const no_hp = document.getElementById("mhs_no_hp").value;
        const email = document.getElementById("mhs_email").value;
        const alamat = document.getElementById("mhs_alamat").value;
        const id_dosen = document.getElementById("mhs_id_dosen").value;
        const id_perusahaan = document.getElementById("mhs_id_perusahaan").value;

        let res;
        let payload = { nama, nim, no_hp, email, alamat, id_dosen, id_perusahaan };

        if (isEdit) {
            payload.id_mahasiswa = id_mahasiswa;
            res = await api("mahasiswa.php", "PUT", payload);
        } else {
            res = await api("mahasiswa.php", "POST", payload);
        }

        alert(res.message);
        closeMahasiswaModal();
        loadMahasiswa();
    });
</script>
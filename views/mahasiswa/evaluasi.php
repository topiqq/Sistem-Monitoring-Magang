<div class="content">

    <h2>Hasil Evaluasi</h2>

    <div id="ev-list"></div>

</div>

<script>

    async function loadEvalMhs() {

        const MHS =
            <?= $user['user']['id_ref'] ?? 0 ?>;

        const data =
            await api(
                "evaluasi.php?id_mahasiswa=" + MHS
            );

        let html = "";

        if (Array.isArray(data)) {

            data.forEach(e => {

                html += `
            <div class="card-eval">

                <div>
                    <b>Tanggal Laporan:</b>
                    ${e.tanggal_laporan ?? "-"}
                </div>

                <div>
                    <b>Aktivitas:</b>
                    ${e.aktivitas
                        ? e.aktivitas.substring(0, 60) + '...'
                        : "-"
                    }
                </div>

                <div>
                    <b>Nilai:</b>
                    ${e.nilai ?? "-"}
                </div>

                <div>
                    <b>Catatan:</b><br>
                    ${e.catatan ?? "-"}
                </div>

            </div>
            `;
            });

        } else {

            html =
                `<p>Data evaluasi gagal dimuat</p>`;
        }

        document
            .getElementById("ev-list")
            .innerHTML = html;
    }

    loadEvalMhs();

</script>
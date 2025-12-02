<?php include('header.php'); ?>

<div class="container-fluid mt-4 mb-5">
    <h3>Laporan Rekap Per Bulan</h3>

    <!-- FORM FILTER -->
    <form method="GET" class="row g-3 mt-3 mb-4">
        <div class="col-md-3">
            <label>Bulan</label>
            <select name="bulan" class="form-select" required>
                <option value="">-- Pilih Bulan --</option>

                <?php
                $namaBulan = [
                    1 => "Januari",
                    "Februari",
                    "Maret",
                    "April",
                    "Mei",
                    "Juni",
                    "Juli",
                    "Agustus",
                    "September",
                    "Oktober",
                    "November",
                    "Desember"
                ];

                $bulanDipilih = isset($_GET['bulan']) ? intval($_GET['bulan']) : null;

                for ($i = 1; $i <= 12; $i++) {
                    $selected = ($bulanDipilih === $i) ? "selected" : "";
                    echo "<option value='$i' $selected>{$namaBulan[$i]}</option>";
                }
                ?>
            </select>
        </div>


        <div class="col-md-3">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" value="<?= $_GET['tahun'] ?? date('Y') ?>" required>
        </div>

        <div class="col-md-3 align-self-end">
            <button class="btn btn-primary">Tampilkan</button>
        </div>
    </form>

    <?php
    if (isset($_GET['bulan']) && isset($_GET['tahun'])) {
        $bulan = $_GET['bulan'];
        $tahun = $_GET['tahun'];

        // Query rekap transaksi
        $sql = "
            SELECT a.nama AS nama_akun, SUM(t.jumlah) AS total
            FROM transaksi t
            JOIN akun a ON t.akun_id = a.id
            WHERE MONTH(t.tanggal) = $bulan AND YEAR(t.tanggal) = $tahun
            GROUP BY t.akun_id
            ORDER BY total DESC
        ";

        $result = $conn->query($sql);

        echo "<h4 class='mt-4'>Rekap Bulan: " . date("F", mktime(0, 0, 0, $bulan, 10)) . " $tahun</h4>";

        if ($result->num_rows > 0) {
            echo "
            <table class='table table-bordered table-striped mt-3'>
                <thead class='table-dark'>
                    <tr>
                        <th>No</th>
                        <th>Nama Akun</th>
                        <th>Total Jumlah</th>
                    </tr>
                </thead>
                <tbody>
            ";

            $no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "
                <tr>
                    <td>{$no}</td>
                    <td>{$row['nama_akun']}</td>
                    <td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
                </tr>
                ";
                $no++;
            }

            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-warning mt-3'>Tidak ada data transaksi pada bulan ini.</div>";
        }
    }
    ?>

</div>

<?php include('footer.php'); ?>
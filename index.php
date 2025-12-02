<?php include('header.php'); ?>

<?php
// ==== Hitung Periode ====
$bulan_ini = date('m');
$tahun_ini = date('Y');

$bulan_lalu = date('m', strtotime('-1 month'));
$tahun_lalu = date('Y', strtotime('-1 month'));

// ==== FUNCTION HITUNG ====
function hitung_total($conn, $jenis, $bulan, $tahun) {
    $stmt = $conn->prepare("
        SELECT SUM(t.jumlah)
        FROM transaksi t
        JOIN akun a ON a.id = t.akun_id
        WHERE a.jenis = ? 
        AND MONTH(t.tanggal) = ? 
        AND YEAR(t.tanggal) = ?
    ");
    $stmt->bind_param('sii', $jenis, $bulan, $tahun);
    $stmt->execute();
    $stmt->bind_result($total);
    $stmt->fetch();
    return $total ?? 0;
}

// ==== Ambil Data ====
$pengeluaran_bulan_ini = hitung_total($conn, 'pengeluaran', $bulan_ini, $tahun_ini);
$pemasukan_bulan_ini   = hitung_total($conn, 'pemasukan', $bulan_ini, $tahun_ini);

$pengeluaran_bulan_lalu = hitung_total($conn, 'pengeluaran', $bulan_lalu, $tahun_lalu);
$pemasukan_bulan_lalu   = hitung_total($conn, 'pemasukan', $bulan_lalu, $tahun_lalu);
?>

<div class="container-fluid mt-4 mb-5">

    <h3>Dashboard</h3>
    <p>Ringkasan pemasukan & pengeluaran.</p>

    <div class="row mt-4">

        <!-- Pengeluaran Bulan Ini -->
        <div class="col-md-3 mb-3">
            <div class="card border-danger">
                <div class="card-body">
                    <h5 class="card-title text-danger">Pengeluaran Bulan Ini</h5>
                    <h3>Rp <?= number_format($pengeluaran_bulan_ini, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <!-- Pemasukan Bulan Ini -->
        <div class="col-md-3 mb-3">
            <div class="card border-success">
                <div class="card-body">
                    <h5 class="card-title text-success">Pemasukan Bulan Ini</h5>
                    <h3>Rp <?= number_format($pemasukan_bulan_ini, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <!-- Pengeluaran Bulan Lalu -->
        <div class="col-md-3 mb-3">
            <div class="card border-danger">
                <div class="card-body">
                    <h5 class="card-title text-danger">Pengeluaran Bulan Lalu</h5>
                    <h3>Rp <?= number_format($pengeluaran_bulan_lalu, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <!-- Pemasukan Bulan Lalu -->
        <div class="col-md-3 mb-3">
            <div class="card border-success">
                <div class="card-body">
                    <h5 class="card-title text-success">Pemasukan Bulan Lalu</h5>
                    <h3>Rp <?= number_format($pemasukan_bulan_lalu, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>


    </div>

</div>

<?php include('footer.php'); ?>

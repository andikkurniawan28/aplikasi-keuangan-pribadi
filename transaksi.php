<?php include('header.php'); ?>

<div class="container-fluid mt-4 mb-5">
    <h3>Transaksi</h3>

    <?php
    // CREATE transaksi
    if (isset($_POST['tambah'])) {
        $tanggal = $_POST['tanggal'];
        $akun_id = $_POST['akun_id'];
        $keterangan = $_POST['keterangan'];
        $jumlah = $_POST['jumlah'];

        $stmt = $conn->prepare("INSERT INTO transaksi (tanggal, akun_id, keterangan, jumlah) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sisd', $tanggal, $akun_id, $keterangan, $jumlah);
        $stmt->execute();

        echo '<div class="alert alert-success">Transaksi berhasil ditambahkan!</div>';
    }

    // UPDATE transaksi
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $tanggal = $_POST['tanggal'];
        $akun_id = $_POST['akun_id'];
        $keterangan = $_POST['keterangan'];
        $jumlah = $_POST['jumlah'];

        $stmt = $conn->prepare("UPDATE transaksi SET tanggal=?, akun_id=?, keterangan=?, jumlah=? WHERE id=?");
        $stmt->bind_param('sisdi', $tanggal, $akun_id, $keterangan, $jumlah, $id);
        $stmt->execute();

        echo '<div class="alert alert-info">Transaksi berhasil diupdate!</div>';
    }

    // DELETE transaksi
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $conn->prepare("DELETE FROM transaksi WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        echo '<div class="alert alert-danger">Transaksi berhasil dihapus!</div>';
    }

    // Ambil akun untuk form tambah
    $akun = $conn->query("SELECT * FROM akun ORDER BY nama ASC");
    ?>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        Tambah
    </button>

    <!-- MODAL TAMBAH -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST">
                    <div class="modal-body">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" class="form-control" required>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label">Akun</label>
                                <select name="akun_id" class="form-control" required>
                                    <option value="">Pilih akun</option>
                                    <?php while ($a = $akun->fetch_assoc()): ?>
                                        <option value="<?= $a['id'] ?>"><?= $a['nama'] ?> (<?= $a['jenis'] ?>)</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control" placeholder="Keterangan">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Jumlah</label>
                                <input type="number" step="any" name="jumlah" class="form-control" placeholder="Jumlah" required>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- DATATABLE -->
    <div class="table-responsive">
        <table id="tabelTransaksi" class="table table-sm table-striped table-hover" width="100%">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Akun</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

</div>

<!-- DATATABLE SCRIPTS -->
<link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tabelTransaksi').DataTable({
            processing: true,
            serverSide: true,
            ajax: "transaksi_data.php",
            order: [
                [0, "desc"]
            ],
        });
    });
</script>

<?php include('footer.php'); ?>
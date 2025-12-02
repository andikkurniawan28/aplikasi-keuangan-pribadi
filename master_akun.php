<?php include('header.php'); ?>

<div class="container-fluid mt-4 mb-5">
    <h3>Master Akun</h3>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#modalTambahAkun">
        Tambah
    </button>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambahAkun" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Akun</h5>
                    </div>
                    <div class="modal-body">

                        <label>Nama Akun</label>
                        <input type="text" name="nama" class="form-control mb-2" required>

                        <label>Jenis Akun</label>
                        <select name="jenis" class="form-control" required>
                            <option value="">Pilih jenis</option>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    // CREATE
    if (isset($_POST['tambah'])) {
        $nama = $_POST['nama'];
        $jenis = $_POST['jenis'];

        $stmt = $conn->prepare("INSERT INTO akun (nama, jenis) VALUES (?, ?)");
        $stmt->bind_param('ss', $nama, $jenis);
        $stmt->execute();

        echo '<div class="alert alert-success">Akun berhasil ditambahkan!</div>';
    }

    // UPDATE
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $jenis = $_POST['jenis'];

        $stmt = $conn->prepare("UPDATE akun SET nama=?, jenis=? WHERE id=?");
        $stmt->bind_param('ssi', $nama, $jenis, $id);
        $stmt->execute();

        echo '<div class="alert alert-info">Akun berhasil diupdate!</div>';
    }

    // DELETE
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];

        $stmt = $conn->prepare("DELETE FROM akun WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        echo '<div class="alert alert-danger">Akun berhasil dihapus!</div>';
    }
    ?>

    <!-- DATATABLE -->
    <div class="table-responsive">
        <table id="tabelAkun" class="table table-sm table-striped table-hover" width="100%">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

</div>

<!-- DATATABLE -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tabelAkun').DataTable({
            processing: true,
            serverSide: true,
            ajax: "akun_data.php",
            order: [
                [0, "desc"]
            ],
        });
    });
</script>

<?php include('footer.php'); ?>
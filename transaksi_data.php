<?php
include('db.php');

$columns = ['id', 'tanggal', 'akun_nama', 'keterangan', 'jumlah'];

$limit  = $_GET['length'];
$start  = $_GET['start'];
$order  = $columns[$_GET['order'][0]['column']];
$dir    = $_GET['order'][0]['dir'];

$search = $_GET['search']['value'];

$query = "
    SELECT transaksi.*, akun.nama AS akun_nama
    FROM transaksi
    JOIN akun ON akun.id = transaksi.akun_id
";

// Search filter
if (!empty($search)) {
    $query .= " WHERE 
        transaksi.id LIKE '%$search%' OR
        transaksi.tanggal LIKE '%$search%' OR
        akun.nama LIKE '%$search%' OR
        transaksi.keterangan LIKE '%$search%' OR
        transaksi.jumlah LIKE '%$search%'";
}

$totalFilteredQuery = $conn->query($query);
$totalFiltered = $totalFilteredQuery->num_rows;

$query .= " ORDER BY $order $dir LIMIT $start, $limit";

$dataQuery = $conn->query($query);

$data = [];
while ($row = $dataQuery->fetch_assoc()) {

    $aksi = '
        <a href="transaksi.php?delete='.$row['id'].'" 
           class="btn btn-danger btn-sm"
           onclick="return confirm(\'Hapus transaksi?\')">Delete</a>
    ';

    $sub = [];
    $sub[] = $row['id'];
    $sub[] = $row['tanggal'];
    $sub[] = $row['akun_nama'];
    $sub[] = $row['keterangan'];
    $sub[] = number_format($row['jumlah'], 0);
    $sub[] = $aksi;

    $data[] = $sub;
}

$totalQuery = $conn->query("SELECT id FROM transaksi");
$totalData = $totalQuery->num_rows;

$json = [
    "draw"            => intval($_GET['draw']),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
];

echo json_encode($json);

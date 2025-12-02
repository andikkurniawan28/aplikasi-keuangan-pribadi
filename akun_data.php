<?php
include('db.php');

$columns = ['id', 'nama', 'jenis'];

$limit  = $_GET['length'];
$start  = $_GET['start'];
$order  = $columns[$_GET['order'][0]['column']];
$dir    = $_GET['order'][0]['dir'];

$search = $_GET['search']['value'];

$query = "SELECT * FROM akun";

// Filter search
if (!empty($search)) {
    $query .= " WHERE 
        id LIKE '%$search%' OR
        nama LIKE '%$search%' OR
        jenis LIKE '%$search%'";
}

$totalFilteredQuery = $conn->query($query);
$totalFiltered = $totalFilteredQuery->num_rows;

// Urut & limit
$query .= " ORDER BY $order $dir LIMIT $start, $limit";

$dataQuery = $conn->query($query);

$data = [];
while ($row = $dataQuery->fetch_assoc()) {

    $aksi = '
        <button class="btn btn-warning btn-sm" 
                data-bs-toggle="modal" 
                data-bs-target="#editModal'.$row['id'].'">
            Edit
        </button>

        <a href="akun.php?delete='.$row['id'].'" 
           class="btn btn-danger btn-sm"
           onclick="return confirm(\'Hapus akun ini?\')">Delete</a>
    ';

    $sub = [];
    $sub[] = $row['id'];
    $sub[] = $row['nama'];
    $sub[] = $row['jenis'];
    $sub[] = $aksi;

    $data[] = $sub;
}

$totalQuery = $conn->query("SELECT id FROM akun");
$totalData = $totalQuery->num_rows;

$json = [
    "draw"            => intval($_GET['draw']),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
];

echo json_encode($json);

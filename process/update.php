<?php 
require_once '../config/database.php'; 
try { 
$id_ps = trim($_POST['id_ps'] ?? '');
$tipe_ps = strtoupper(trim($_POST['tipe_ps'] ?? ''));
$tarif_per_jam = $_POST['tarif_per_jam'] ?? '';
$status = trim($_POST['status'] ?? '');

if ($id_ps === '' || $tipe_ps === '' || $status === '') {
die("ID PS, tipe PS, dan status tidak boleh kosong");
}

if (!is_numeric($id_ps)) {
die("ID PS harus berupa angka");
}

if (!is_numeric($tarif_per_jam) || $tarif_per_jam <= 0) {
die("Tarif per jam harus berupa angka dan lebih dari 0");
}

$stmt = $conn->prepare( 
"UPDATE ps 
SET tipe_ps = :tipe_ps, tarif_per_jam = :tarif_per_jam, status = :status 
WHERE id_ps = :id_ps" 
); 
$stmt->execute([ 
':tipe_ps' => $tipe_ps, 
':tarif_per_jam' => $tarif_per_jam, 
':status' => $status, 
':id_ps'  => $id_ps 
]); 
header("Location: ../public/index.php?status=updated"); 
} catch (PDOException $e) { 
echo "Gagal update data: " . $e->getMessage(); 
}

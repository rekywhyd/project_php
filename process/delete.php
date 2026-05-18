<?php 
require_once '../config/database.php'; 
try { 
$id = trim($_GET['id'] ?? '');

if ($id === '') {
die("ID PS tidak boleh kosong");
}

if (!is_numeric($id)) {
die("ID PS harus berupa angka");
}

$stmt = $conn->prepare( 
"DELETE FROM ps WHERE id_ps = :id" 
); 
$stmt->execute([ 
':id' => $id 
]); 
header("Location: ../public/index.php?status=deleted"); 
} catch (PDOException $e) { 
echo "Gagal hapus data: " . $e->getMessage(); 
} 

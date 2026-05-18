<?php
require_once '../config/database.php';
try {
 $tipe_ps = strtoupper(trim($_POST['tipe_ps'] ?? ''));
 $tarif_per_jam = $_POST['tarif_per_jam'] ?? '';
 $status = trim($_POST['status'] ?? '');

 if ($tipe_ps === '' || $status === '') {
  die("Tipe PS dan status tidak boleh kosong");
 }

 if (!is_numeric($tarif_per_jam) || $tarif_per_jam <= 0) {
  die("Tarif per jam harus berupa angka dan lebih dari 0");
 }

 $stmt = $conn->prepare(
 "INSERT INTO ps (tipe_ps, tarif_per_jam, status)
 VALUES (:tipe_ps, :tarif_per_jam, :status)"
 );
 $stmt->execute([
 ':tipe_ps' => $tipe_ps,
 ':tarif_per_jam' => $tarif_per_jam,
 ':status' => $status
 ]);
 header("Location: ../public/index.php?status=sukses");
} catch (PDOException $e) {
 echo "Gagal menambah data: " . $e->getMessage();
}

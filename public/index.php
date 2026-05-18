<?php
require_once '../config/database.php';

try {
    $stmt = $conn->prepare("SELECT * FROM ps ORDER BY id_ps");
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal mengambil data: " . $e->getMessage());
}

function rupiah($value)
{
    return 'Rp ' . number_format((int) $value, 0, ',', '.');
}

function status_class($status)
{
    $normalized = strtolower(trim($status));

    if ($normalized === 'tersedia') {
        return 'is-available';
    }

    if (in_array($normalized, ['disewa', 'dipakai', 'tidak tersedia'], true)) {
        return 'is-rented';
    }

    return 'is-maintenance';
}

$totalUnit = count($data);
$tersedia = 0;
$totalTarif = 0;

foreach ($data as $row) {
    if (strtolower(trim($row['status'])) === 'tersedia') {
        $tersedia++;
    }

    $totalTarif += (int) $row['tarif_per_jam'];
}

$rataTarif = $totalUnit > 0 ? $totalTarif / $totalUnit : 0;

$messages = [
    'sukses' => 'Data PS berhasil ditambahkan.',
    'updated' => 'Data PS berhasil diperbarui.',
    'deleted' => 'Data PS berhasil dihapus.',
];

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Rental PS</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="app-shell">
        <header class="topbar">
            <div>
                <p class="eyebrow">POS Rental PS</p>
                <h1>Manajemen Unit PlayStation</h1>
                <p class="subtitle">Kelola tipe, tarif, dan status unit rental dari database pos_rental_ps.</p>
            </div>
            <a class="button button-primary" href="tambah.php">
                <span class="button-icon">+</span>
                Tambah PS
            </a>
        </header>

        <?php if (isset($messages[$status])): ?>
            <section class="alert" role="status">
                <?= htmlspecialchars($messages[$status]); ?>
            </section>
        <?php endif; ?>

        <section class="stats-grid" aria-label="Ringkasan unit PS">
            <article class="stat-card">
                <span>Total Unit</span>
                <strong><?= htmlspecialchars((string) $totalUnit); ?></strong>
            </article>
            <article class="stat-card">
                <span>Unit Tersedia</span>
                <strong><?= htmlspecialchars((string) $tersedia); ?></strong>
            </article>
            <article class="stat-card">
                <span>Rata-rata Tarif</span>
                <strong><?= htmlspecialchars(rupiah($rataTarif)); ?></strong>
            </article>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Daftar Unit</h2>
                    <p>Data utama tabel ps untuk operasional rental.</p>
                </div>
            </div>

            <?php if ($totalUnit === 0): ?>
                <div class="empty-state">
                    <h3>Belum ada unit PS</h3>
                    <p>Tambahkan unit pertama agar data rental dapat dikelola.</p>
                    <a class="button button-primary" href="tambah.php">Tambah PS</a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID PS</th>
                                <th>Tipe PS</th>
                                <th>Tarif Per Jam</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
<?php foreach ($data as $row): ?>
                                    <?php $tipePs = strtoupper($row['tipe_ps']); ?>
                                    <?php $deleteMessage = 'Yakin hapus ' . $tipePs . '?'; ?>
                                <tr>
                                    <td>
                                        <span class="unit-id">#<?= htmlspecialchars($row['id_ps']); ?></span>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($tipePs); ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars(rupiah($row['tarif_per_jam'])); ?></td>
                                    <td>
                                        <span class="status-badge <?= htmlspecialchars(status_class($row['status'])); ?>">
                                            <?= htmlspecialchars($row['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <a class="button button-secondary" href="edit.php?id=<?= urlencode($row['id_ps']); ?>">Edit</a>
                                            <a
                                                class="button button-danger"
                                                href="hapus.php?id=<?= urlencode($row['id_ps']); ?>"
                                                onclick="return confirm(<?= htmlspecialchars(json_encode($deleteMessage), ENT_QUOTES, 'UTF-8'); ?>)"
                                            >
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

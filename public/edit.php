<?php
require_once '../config/database.php';

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    die("ID PS tidak boleh kosong");
}

if (!is_numeric($id)) {
    die("ID PS harus berupa angka");
}

try {
    $stmt = $conn->prepare("SELECT * FROM ps WHERE id_ps = :id");
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        die("Data PS tidak ditemukan");
    }
} catch (PDOException $e) {
    die("Gagal mengambil data: " . $e->getMessage());
}

$statusOptions = ['Tersedia', 'Disewa', 'Maintenance'];

if (!in_array($data['status'], $statusOptions, true)) {
    $statusOptions[] = $data['status'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit PS - POS Rental PS</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="app-shell app-shell-narrow">
        <header class="topbar">
            <div>
                <p class="eyebrow">Unit #<?= htmlspecialchars($data['id_ps']); ?></p>
                <h1>Edit PS</h1>
                <p class="subtitle">Perbarui tipe, tarif, atau status unit PlayStation.</p>
            </div>
            <a class="button button-secondary" href="index.php">Kembali</a>
        </header>

        <section class="panel">
            <form class="form-card" action="../process/update.php" method="POST">
                <input type="hidden" name="id_ps" value="<?= htmlspecialchars($data['id_ps']); ?>">

                <div class="field-group">
                    <label for="tipe_ps">Tipe PS</label>
                    <input
                        type="text"
                        id="tipe_ps"
                        name="tipe_ps"
                        value="<?= htmlspecialchars(strtoupper($data['tipe_ps'])); ?>"
                        maxlength="10"
                        required
                    >
                </div>

                <div class="field-group">
                    <label for="tarif_per_jam">Tarif Per Jam</label>
                    <div class="input-prefix">
                        <span>Rp</span>
                        <input
                            type="number"
                            id="tarif_per_jam"
                            name="tarif_per_jam"
                            value="<?= htmlspecialchars($data['tarif_per_jam']); ?>"
                            min="1"
                            step="1"
                            required
                        >
                    </div>
                </div>

                <div class="field-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <?php foreach ($statusOptions as $option): ?>
                            <option
                                value="<?= htmlspecialchars($option); ?>"
                                <?= $option === $data['status'] ? 'selected' : ''; ?>
                            >
                                <?= htmlspecialchars($option); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-actions">
                    <a class="button button-secondary" href="index.php">Batal</a>
                    <button class="button button-primary" type="submit">Update</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

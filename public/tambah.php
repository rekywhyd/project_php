<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah PS - POS Rental PS</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="app-shell app-shell-narrow">
        <header class="topbar">
            <div>
                <p class="eyebrow">Data Unit</p>
                <h1>Tambah PS</h1>
                <p class="subtitle">Masukkan detail unit PlayStation yang akan disewakan.</p>
            </div>
            <a class="button button-secondary" href="index.php">Kembali</a>
        </header>

        <section class="panel">
            <form class="form-card" action="../process/insert.php" method="POST">
                <div class="field-group">
                    <label for="tipe_ps">Tipe PS</label>
                    <input
                        type="text"
                        id="tipe_ps"
                        name="tipe_ps"
                        placeholder="Contoh: PS5"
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
                            placeholder="15000"
                            min="1"
                            step="1"
                            required
                        >
                    </div>
                </div>

                <div class="field-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Tersedia" selected>Tersedia</option>
                        <option value="Disewa">Disewa</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="form-actions">
                    <a class="button button-secondary" href="index.php">Batal</a>
                    <button class="button button-primary" type="submit">Simpan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

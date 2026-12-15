<?php
session_start();
require_once __DIR__ . '/../../auth/koneksi.php';

if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../../auth/login.php");
    exit;
}

$activePage = 'makanan';
$basePath   = '../../';
$error      = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $namaMakanan    = trim($_POST['nama_makanan'] ?? '');
    $kategori       = trim($_POST['kategori'] ?? '');
    $harga          = (int) ($_POST['harga'] ?? 0);
    $rasaDominan    = trim($_POST['rasa_dominan'] ?? '');
    $statusTersedia = ($_POST['status_tersedia'] ?? 'Tersedia') === 'Habis' ? 'Habis' : 'Tersedia';

    if ($namaMakanan === '') {
        $error = "Nama makanan wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO makanan (nama_makanan, kategori, harga, rasa_dominan, status_tersedia) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssiss", $namaMakanan, $kategori, $harga, $rasaDominan, $statusTersedia);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data makanan.";
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Makanan - AXIOMATIC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body class="dashboard-body">
    <div class="dashboard-layout">
        <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

        <div class="dashboard-main">
            <header class="dash-topbar">
                <div>
                    <h1>Tambah Makanan</h1>
                    <p>Masukkan informasi makanan baru</p>
                </div>
                <a href="index.php" class="btn-dash-logout">Kembali</a>
            </header>

            <main class="dash-content">
                <div class="login-card" style="max-width: 480px; margin: 0 auto;">
                    <?php if ($error !== ""): ?>
                        <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="nama_makanan">Nama Makanan</label>
                            <input type="text" id="nama_makanan" name="nama_makanan" value="<?= htmlspecialchars($_POST['nama_makanan'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="kategori">Kategori</label>
                            <input type="text" id="kategori" name="kategori" value="<?= htmlspecialchars($_POST['kategori'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="harga">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" min="0" value="<?= htmlspecialchars($_POST['harga'] ?? '0', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="rasa_dominan">Rasa Dominan</label>
                            <input type="text" id="rasa_dominan" name="rasa_dominan" value="<?= htmlspecialchars($_POST['rasa_dominan'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="status_tersedia">Status</label>
                            <select id="status_tersedia" name="status_tersedia" style="width: 100%; padding: 11px 14px; border-radius: 6px; border: 1px solid #333333; background-color: #121212; color: #ffffff; font-size: 14px;">
                                <option value="Tersedia" <?= (($_POST['status_tersedia'] ?? '') === 'Tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="Habis" <?= (($_POST['status_tersedia'] ?? '') === 'Habis') ? 'selected' : ''; ?>>Habis</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-login">Simpan</button>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.querySelectorAll('.menu-toggle').forEach((btn) => {
            btn.addEventListener('click', () => {
                const group = btn.closest('.menu-group');
                const isOpen = group.classList.toggle('open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        });
    </script>
</body>
</html>
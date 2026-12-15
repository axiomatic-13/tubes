<?php
session_start();
require_once __DIR__ . '/../../auth/koneksi.php';

if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../../auth/login.php");
    exit;
}

$activePage = 'buku';
$basePath   = '../../';
$error      = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judulBuku   = trim($_POST['judul_buku'] ?? '');
    $penulis     = trim($_POST['penulis'] ?? '');
    $penerbit    = trim($_POST['penerbit'] ?? '');
    $tahunTerbit = trim($_POST['tahun_terbit'] ?? '');
    $stok        = (int) ($_POST['stok'] ?? 0);

    if ($judulBuku === '' || $penulis === '') {
        $error = "Judul buku dan penulis wajib diisi.";
    } else {
        $tahunVal = ($tahunTerbit === '') ? null : (int) $tahunTerbit;
        $stmt = mysqli_prepare($conn, "INSERT INTO buku (judul_buku, penulis, penerbit, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssii", $judulBuku, $penulis, $penerbit, $tahunVal, $stok);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data buku.";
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
    <title>Tambah Buku - AXIOMATIC</title>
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
                    <h1>Tambah Buku</h1>
                    <p>Masukkan informasi buku baru</p>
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
                            <label for="judul_buku">Judul Buku</label>
                            <input type="text" id="judul_buku" name="judul_buku" value="<?= htmlspecialchars($_POST['judul_buku'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="penulis">Penulis</label>
                            <input type="text" id="penulis" name="penulis" value="<?= htmlspecialchars($_POST['penulis'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="penerbit">Penerbit</label>
                            <input type="text" id="penerbit" name="penerbit" value="<?= htmlspecialchars($_POST['penerbit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="tahun_terbit">Tahun Terbit</label>
                            <input type="number" id="tahun_terbit" name="tahun_terbit" value="<?= htmlspecialchars($_POST['tahun_terbit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input type="number" id="stok" name="stok" min="0" value="<?= htmlspecialchars($_POST['stok'] ?? '0', ENT_QUOTES, 'UTF-8'); ?>" required>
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
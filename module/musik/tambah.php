<?php
session_start();
require_once __DIR__ . '/../../auth/koneksi.php';

if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../../auth/login.php");
    exit;
}

$activePage = 'musik';
$basePath   = '../../';
$error      = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judulLagu  = trim($_POST['judul_lagu'] ?? '');
    $artis      = trim($_POST['artis'] ?? '');
    $album      = trim($_POST['album'] ?? '');
    $genre      = trim($_POST['genre'] ?? '');
    $tahunRilis = trim($_POST['tahun_rilis'] ?? '');

    if ($judulLagu === '' || $artis === '') {
        $error = "Judul lagu dan artis wajib diisi.";
    } else {
        $tahunVal = ($tahunRilis === '') ? null : (int) $tahunRilis;
        $stmt = mysqli_prepare($conn, "INSERT INTO musik (judul_lagu, artis, album, genre, tahun_rilis) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssi", $judulLagu, $artis, $album, $genre, $tahunVal);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data musik.";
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
    <title>Tambah Musik - AXIOMATIC</title>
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
                    <h1>Tambah Musik</h1>
                    <p>Masukkan informasi lagu baru</p>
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
                            <label for="judul_lagu">Judul Lagu</label>
                            <input type="text" id="judul_lagu" name="judul_lagu" value="<?= htmlspecialchars($_POST['judul_lagu'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="artis">Artis</label>
                            <input type="text" id="artis" name="artis" value="<?= htmlspecialchars($_POST['artis'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="album">Album</label>
                            <input type="text" id="album" name="album" value="<?= htmlspecialchars($_POST['album'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="genre">Genre</label>
                            <input type="text" id="genre" name="genre" value="<?= htmlspecialchars($_POST['genre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="tahun_rilis">Tahun Rilis</label>
                            <input type="number" id="tahun_rilis" name="tahun_rilis" value="<?= htmlspecialchars($_POST['tahun_rilis'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
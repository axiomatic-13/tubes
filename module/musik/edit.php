<?php
session_start();
require_once __DIR__ . '/../../auth/koneksi.php';

if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../../auth/login.php");
    exit;
}

$activePage = 'musik';
$basePath   = '../../';
$id         = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM musik WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: index.php");
    exit;
}

$error = "";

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
        $upd = mysqli_prepare($conn, "UPDATE musik SET judul_lagu = ?, artis = ?, album = ?, genre = ?, tahun_rilis = ? WHERE id = ?");
        mysqli_stmt_bind_param($upd, "ssssii", $judulLagu, $artis, $album, $genre, $tahunVal, $id);

        if (mysqli_stmt_execute($upd)) {
            mysqli_stmt_close($upd);
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui data musik.";
            mysqli_stmt_close($upd);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Musik - AXIOMATIC</title>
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
                    <h1>Edit Musik</h1>
                    <p>Perbarui informasi lagu</p>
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
                            <input type="text" id="judul_lagu" name="judul_lagu" value="<?= htmlspecialchars($_POST['judul_lagu'] ?? $data['judul_lagu'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="artis">Artis</label>
                            <input type="text" id="artis" name="artis" value="<?= htmlspecialchars($_POST['artis'] ?? $data['artis'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="album">Album</label>
                            <input type="text" id="album" name="album" value="<?= htmlspecialchars($_POST['album'] ?? $data['album'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="genre">Genre</label>
                            <input type="text" id="genre" name="genre" value="<?= htmlspecialchars($_POST['genre'] ?? $data['genre'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="tahun_rilis">Tahun Rilis</label>
                            <input type="number" id="tahun_rilis" name="tahun_rilis" value="<?= htmlspecialchars((string) ($_POST['tahun_rilis'] ?? $data['tahun_rilis']), ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <button type="submit" class="btn-login">Update</button>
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
<?php
session_start();
require_once __DIR__ . '/../../auth/koneksi.php';

if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../../auth/login.php");
    exit;
}

$activePage = 'makanan';
$basePath   = '../../';
$query = mysqli_query($conn, "SELECT * FROM makanan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Makanan - AXIOMATIC</title>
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
                    <h1>Data Makanan</h1>
                    <p>Kelola daftar makanan, kategori, harga, dan status</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="tambah.php" class="btn-dash-logout">+ Tambah Makanan</a>
                    <a href="../../auth/logout.php" class="btn-dash-logout">Logout</a>
                </div>
            </header>

            <main class="dash-content">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; background: #121212; border: 1px solid #282828; font-size: 14px;">
                        <thead>
                            <tr style="background: #1e1e1e; color: #1ed760; text-align: left;">
                                <th style="padding: 12px; border-bottom: 1px solid #282828;">No</th>
                                <th style="padding: 12px; border-bottom: 1px solid #282828;">Nama Makanan</th>
                                <th style="padding: 12px; border-bottom: 1px solid #282828;">Kategori</th>
                                <th style="padding: 12px; border-bottom: 1px solid #282828;">Harga</th>
                                <th style="padding: 12px; border-bottom: 1px solid #282828;">Rasa Dominan</th>
                                <th style="padding: 12px; border-bottom: 1px solid #282828;">Status</th>
                                <th style="padding: 12px; border-bottom: 1px solid #282828;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($query && mysqli_num_rows($query) > 0): ?>
                                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                    <tr>
                                        <td style="padding: 12px; border-bottom: 1px solid #282828;"><?= $no++; ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #282828;"><?= htmlspecialchars($row['nama_makanan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #282828;"><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #282828;">Rp <?= number_format((int) $row['harga'], 0, ',', '.'); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #282828;"><?= htmlspecialchars($row['rasa_dominan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #282828;"><?= htmlspecialchars($row['status_tersedia'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #282828; white-space: nowrap;">
                                            <a href="edit.php?id=<?= (int) $row['id']; ?>" style="color: #38f9d7; text-decoration: none; margin-right: 12px;">Edit</a>
                                            <a href="hapus.php?id=<?= (int) $row['id']; ?>" style="color: #ff8a80; text-decoration: none;" onclick="return confirm('Hapus data makanan ini?');">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="padding: 18px; text-align: center; color: #a7a7a7;">Belum ada data makanan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
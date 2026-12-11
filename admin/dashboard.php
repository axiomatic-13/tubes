<?php
session_start();

if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}

$namaUser  = $_SESSION['nama'] ?? 'M. Fadly Rachman';
$emailUser = $_SESSION['email'] ?? 'rachmanfadly2006@gmail.com';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AXIOMATIC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="dashboard-body">
    <div class="dashboard-layout">
        <!-- Sidebar Collapsible -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <span class="sidebar-badge">FR</span>
                <span class="sidebar-title">Collapsible</span>
            </div>

            <nav class="sidebar-nav">
                <!-- Grup 1: Home (terbuka awal) -->
                <div class="menu-group open">
                    <button type="button" class="menu-toggle" aria-expanded="true">
                        <span class="chevron">&#9662;</span>
                        <span>Home</span>
                    </button>
                    <ul class="submenu">
                        <li><a href="dashboard.php" class="active">Overview</a></li>
                        <li><a href="../index.html">Halaman Utama</a></li>
                    </ul>
                </div>

                <!-- Grup 2: Kelola Data (3 Modul CRUD) -->
                <div class="menu-group open">
                    <button type="button" class="menu-toggle" aria-expanded="true">
                        <span class="chevron">&#9662;</span>
                        <span>Kelola Data</span>
                    </button>
                    <ul class="submenu">
                        <li><a href="../module/artikel/index.php">Artikel</a></li>
                        <li><a href="../module/buku/index.php">Buku</a></li>
                        <li><a href="../module/makanan/index.php">Makanan</a></li>
                    </ul>
                </div>

                <!-- Grup 3: Account -->
                <div class="menu-group">
                    <button type="button" class="menu-toggle" aria-expanded="false">
                        <span class="chevron">&#9662;</span>
                        <span>Account</span>
                    </button>
                    <ul class="submenu">
                        <li><a href="../auth/logout.php">Logout</a></li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Konten Utama -->
        <div class="dashboard-main">
            <header class="dash-topbar">
                <div>
                    <h1>Dashboard</h1>
                    <p>Login sebagai <strong><?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8'); ?></strong> (<?= htmlspecialchars($emailUser, ENT_QUOTES, 'UTF-8'); ?>)</p>
                </div>
                <a href="../auth/logout.php" class="btn-dash-logout">Logout</a>
            </header>

            <main class="dash-content">
                <section class="gradient-box" style="margin-bottom: 28px;">
                    <div class="box-content">
                        <p>Gunakan menu <strong>Kelola Data</strong> di sidebar sebelah kiri untuk masuk ke modul <strong>Artikel</strong>, <strong>Buku</strong>, dan <strong>Makanan</strong>.</p>
                    </div>
                </section>

                <div class="card-grid">
                    <a href="../module/artikel/index.php" class="web-card spotify-theme">
                        <div class="card-badge">CRUD</div>
                        <h3>Artikel</h3>
                        <p>Tambah, lihat, edit, dan hapus data artikel.</p>
                        <span class="card-link">Buka Modul &rarr;</span>
                    </a>

                    <a href="../module/buku/index.php" class="web-card codepen-theme">
                        <div class="card-badge">CRUD</div>
                        <h3>Buku</h3>
                        <p>Tambah, lihat, edit, dan hapus data buku.</p>
                        <span class="card-link">Buka Modul &rarr;</span>
                    </a>

                    <a href="../module/makanan/index.php" class="web-card dicoding-theme">
                        <div class="card-badge">CRUD</div>
                        <h3>Makanan</h3>
                        <p>Tambah, lihat, edit, dan hapus data makanan.</p>
                        <span class="card-link">Buka Modul &rarr;</span>
                    </a>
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
<?php
$activePage = $activePage ?? '';
$basePath = $basePath ?? '../';
?>
<aside class="sidebar">
<div class="sidebar-header">
        <img src="<?= $basePath ?>img/fadly.png" alt="Fadly Rachman" class="sidebar-logo">
        <span class="sidebar-title">Fadly Rachman</span>
    </div>

    <nav class="sidebar-nav">
        
        <div class="menu-group open">
            <button type="button" class="menu-toggle" aria-expanded="true">
                <span class="chevron">&#9662;</span>
                <span>Home</span>
            </button>
            <ul class="submenu">
                <li><a href="<?= $basePath ?>admin/dashboard.php" class="<?= $activePage === 'overview' ? 'active' : '' ?>">Overview</a></li>
                <li><a href="<?= $basePath ?>index.html">Halaman Utama</a></li>
            </ul>
        </div>

        
        <div class="menu-group open">
            <button type="button" class="menu-toggle" aria-expanded="true">
                <span class="chevron">&#9662;</span>
                <span>Kelola Data</span>
            </button>
            <ul class="submenu">
                <li><a href="<?= $basePath ?>module/musik/index.php" class="<?= $activePage === 'musik' ? 'active' : '' ?>">Musik</a></li>
                <li><a href="<?= $basePath ?>module/buku/index.php" class="<?= $activePage === 'buku' ? 'active' : '' ?>">Buku</a></li>
                <li><a href="<?= $basePath ?>module/makanan/index.php" class="<?= $activePage === 'makanan' ? 'active' : '' ?>">Makanan</a></li>
            </ul>
        </div>

        
        <div class="menu-group">
            <button type="button" class="menu-toggle" aria-expanded="false">
                <span class="chevron">&#9662;</span>
                <span>Account</span>
            </button>
            <ul class="submenu">
                <li><a href="<?= $basePath ?>auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
</aside>
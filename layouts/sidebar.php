<?php
$current_uri = $_SERVER['REQUEST_URI'];

function isActive($path) {
    global $current_uri;
    return strpos($current_uri, $path) !== false ? 'active' : '';
}
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-book-half"></i>
        </div>
        <div>
            <h5>LibraryApp</h5>
            <small>Admin Panel</small>
        </div>
    </div>

    <div class="sidebar-menu">
        <a href="<?= BASE_URL; ?>/pages/dashboard.php" class="<?= isActive('/dashboard.php'); ?>">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="menu-label">Master Data</div>

        <a href="<?= BASE_URL; ?>/pages/kategori/index.php" class="<?= isActive('/kategori/'); ?>">
            <i class="bi bi-tags-fill"></i>
            <span>Data Kategori</span>
        </a>

        <a href="<?= BASE_URL; ?>/pages/penulis/index.php" class="<?= isActive('/penulis/'); ?>">
            <i class="bi bi-person-lines-fill"></i>
            <span>Data Penulis</span>
        </a>

        <a href="<?= BASE_URL; ?>/pages/penerbit/index.php" class="<?= isActive('/penerbit/'); ?>">
            <i class="bi bi-building"></i>
            <span>Data Penerbit</span>
        </a>

        <a href="<?= BASE_URL; ?>/pages/buku/index.php" class="<?= isActive('/buku/'); ?>">
            <i class="bi bi-journal-bookmark-fill"></i>
            <span>Data Buku</span>
        </a>

        <a href="<?= BASE_URL; ?>/pages/anggota/index.php" class="<?= isActive('/anggota/'); ?>">
            <i class="bi bi-people-fill"></i>
            <span>Data Anggota</span>
        </a>

        <div class="menu-label">Transaksi</div>

        <a href="<?= BASE_URL; ?>/pages/transaksi/buku_masuk.php" class="<?= isActive('/buku_masuk.php'); ?>">
            <i class="bi bi-box-arrow-in-down"></i>
            <span>Buku Masuk</span>
        </a>

        <a href="<?= BASE_URL; ?>/pages/transaksi/peminjaman.php" class="<?= isActive('/peminjaman.php'); ?>">
            <i class="bi bi-arrow-up-right-circle-fill"></i>
            <span>Peminjaman</span>
        </a>

        <a href="<?= BASE_URL; ?>/pages/transaksi/pengembalian.php" class="<?= isActive('/pengembalian.php'); ?>">
            <i class="bi bi-arrow-down-left-circle-fill"></i>
            <span>Pengembalian</span>
        </a>

        <div class="menu-label">Laporan</div>

        <a href="<?= BASE_URL; ?>/pages/laporan/buku.php" class="<?= isActive('/laporan/buku.php'); ?>">
            <i class="bi bi-file-earmark-text-fill"></i>
            <span>Laporan Buku</span>
        </a>

        <a href="<?= BASE_URL; ?>/pages/laporan/transaksi.php" class="<?= isActive('/laporan/transaksi.php'); ?>">
            <i class="bi bi-clipboard-data-fill"></i>
            <span>Laporan Transaksi</span>
        </a>
    </div>
</aside>
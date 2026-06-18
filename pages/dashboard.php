<?php
$page_title = "Dashboard";
include "../config/koneksi.php";
include "../layouts/header.php";
include "../layouts/sidebar.php";

$total_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku"))['total'];
$total_penulis = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM penulis"))['total'];
$total_penerbit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM penerbit"))['total'];
$total_kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori"))['total'];
$total_anggota = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota"))['total'];
$total_dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'dipinjam'"))['total'];
?>

<main class="main-content">
    <nav class="topbar">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Dashboard</h4>
            <small class="text-muted">Selamat datang, <?= $_SESSION['nama']; ?> 👋</small>
        </div>

        <div class="topbar-user">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
            </div>
            <div>
                <strong><?= $_SESSION['nama']; ?></strong>
                <small><?= $_SESSION['role']; ?></small>
            </div>
            <a href="<?= BASE_URL; ?>/auth/logout.php" class="btn btn-outline-danger btn-sm ms-2 btn-logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </nav>

    <section class="content-area">
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card stat-blue">
                    <div>
                        <p>Total Buku</p>
                        <h3><?= $total_buku; ?></h3>
                    </div>
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card stat-purple">
                    <div>
                        <p>Total Penulis</p>
                        <h3><?= $total_penulis; ?></h3>
                    </div>
                    <i class="bi bi-person-lines-fill"></i>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card stat-green">
                    <div>
                        <p>Total Penerbit</p>
                        <h3><?= $total_penerbit; ?></h3>
                    </div>
                    <i class="bi bi-building"></i>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card stat-orange">
                    <div>
                        <p>Total Kategori</p>
                        <h3><?= $total_kategori; ?></h3>
                    </div>
                    <i class="bi bi-tags-fill"></i>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h5>Statistik Perpustakaan</h5>
                            <small>Ringkasan data utama sistem</small>
                        </div>
                    </div>

                    <canvas id="libraryChart" height="120"></canvas>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h5>Aktivitas Buku</h5>
                            <small>Status koleksi saat ini</small>
                        </div>
                    </div>

                    <div class="mini-stat">
                        <span>Anggota Terdaftar</span>
                        <strong><?= $total_anggota; ?></strong>
                    </div>

                    <div class="mini-stat">
                        <span>Buku Sedang Dipinjam</span>
                        <strong><?= $total_dipinjam; ?></strong>
                    </div>

                    <div class="info-box">
                        <i class="bi bi-info-circle"></i>
                        <p>
                            Dashboard ini menampilkan statistik real-time berdasarkan data di database.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
const ctx = document.getElementById('libraryChart');

if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Buku', 'Penulis', 'Penerbit', 'Kategori', 'Anggota', 'Dipinjam'],
            datasets: [{
                label: 'Jumlah Data',
                data: [
                    <?= $total_buku; ?>,
                    <?= $total_penulis; ?>,
                    <?= $total_penerbit; ?>,
                    <?= $total_kategori; ?>,
                    <?= $total_anggota; ?>,
                    <?= $total_dipinjam; ?>
                ],
                borderWidth: 1,
                borderRadius: 10
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}
</script>

<?php include "../layouts/footer.php"; ?>
<?php
$page_title = "Laporan Buku";
include "../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";

$query = mysqli_query($koneksi, "
    SELECT 
        buku.id_buku,
        buku.judul_buku,
        buku.tahun_terbit,
        buku.stok,
        buku.lokasi_rak,
        kategori.nama_kategori,
        penulis.nama_penulis,
        penerbit.nama_penerbit
    FROM buku
    LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
    LEFT JOIN penulis ON buku.id_penulis = penulis.id_penulis
    LEFT JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit
    ORDER BY buku.judul_buku ASC
");

$total_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku"))['total'];
$total_stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(stok) AS total FROM buku"))['total'] ?? 0;
?>

<main class="main-content">
    <nav class="topbar no-print">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Laporan Buku</h4>
            <small class="text-muted">Rekap data koleksi buku perpustakaan</small>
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
        <div class="panel-card laporan-card">
            <div class="laporan-header">
                <div>
                    <h4>Laporan Data Buku</h4>
                    <p>Sistem Informasi Perpustakaan Berbasis Web</p>
                    <small>Dicetak pada: <?= date('d-m-Y H:i'); ?></small>
                </div>

                <div class="no-print">
                    <button onclick="window.print()" class="btn btn-primary btn-modern">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <div class="row g-3 mb-4 no-print">
                <div class="col-md-6">
                    <div class="report-summary">
                        <span>Total Judul Buku</span>
                        <strong><?= $total_buku; ?></strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="report-summary">
                        <span>Total Stok Buku</span>
                        <strong><?= $total_stok; ?></strong>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped laporan-table">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Rak</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($query) > 0) :
                            while ($row = mysqli_fetch_assoc($query)) :
                        ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['id_buku']); ?></td>
                                    <td><?= htmlspecialchars($row['judul_buku']); ?></td>
                                    <td><?= htmlspecialchars($row['nama_kategori'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['nama_penulis'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['nama_penerbit'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['tahun_terbit']); ?></td>
                                    <td><?= htmlspecialchars($row['stok']); ?></td>
                                    <td><?= htmlspecialchars($row['lokasi_rak']); ?></td>
                                </tr>
                        <?php
                            endwhile;
                        else :
                        ?>
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data buku.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="laporan-footer">
                <div></div>
                <div class="signature-box">
                    <p>Banda Aceh, <?= date('d-m-Y'); ?></p>
                    <p>Petugas Perpustakaan</p>
                    <br><br>
                    <p><strong><?= $_SESSION['nama']; ?></strong></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include "../../layouts/footer.php"; ?>
<?php
$page_title = "Laporan Transaksi";
include "../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";

$tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : '';
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : '';

$where = "";

if ($tanggal_awal !== '' && $tanggal_akhir !== '') {
    $where = "WHERE peminjaman.tanggal_pinjam BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
}

$query = mysqli_query($koneksi, "
    SELECT 
        peminjaman.id_peminjaman,
        peminjaman.id_anggota,
        peminjaman.id_buku,
        peminjaman.tanggal_pinjam,
        peminjaman.tanggal_jatuh_tempo,
        peminjaman.status,

        anggota.nama_anggota,
        buku.judul_buku,

        pengembalian.id_pengembalian,
        pengembalian.tanggal_kembali,
        pengembalian.status_keterlambatan,
        pengembalian.denda
    FROM peminjaman
    JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
    JOIN buku ON peminjaman.id_buku = buku.id_buku
    LEFT JOIN pengembalian ON peminjaman.id_peminjaman = pengembalian.id_peminjaman
    $where
    ORDER BY peminjaman.tanggal_pinjam DESC
");

$total_transaksi = mysqli_num_rows($query);

$total_dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'dipinjam'
"))['total'];

$total_dikembalikan = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'dikembalikan'
"))['total'];

$total_denda = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT SUM(denda) AS total FROM pengembalian
"))['total'] ?? 0;
?>

<main class="main-content">
    <nav class="topbar no-print">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Laporan Transaksi</h4>
            <small class="text-muted">Rekap peminjaman dan pengembalian buku</small>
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
                    <h4>Laporan Transaksi Perpustakaan</h4>
                    <p>Sistem Informasi Perpustakaan Berbasis Web</p>
                    <small>
                        Dicetak pada: <?= date('d-m-Y H:i'); ?>

                        <?php if ($tanggal_awal !== '' && $tanggal_akhir !== '') : ?>
                            <br>
                            Periode:
                            <?= date('d-m-Y', strtotime($tanggal_awal)); ?>
                            sampai
                            <?= date('d-m-Y', strtotime($tanggal_akhir)); ?>
                        <?php endif; ?>
                    </small>
                </div>

                <div class="no-print">
                    <button onclick="window.print()" class="btn btn-primary btn-modern">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <div class="filter-card no-print mb-4">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Awal</label>
                        <input 
                            type="date" 
                            name="tanggal_awal" 
                            class="form-control input-form"
                            value="<?= htmlspecialchars($tanggal_awal); ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input 
                            type="date" 
                            name="tanggal_akhir" 
                            class="form-control input-form"
                            value="<?= htmlspecialchars($tanggal_akhir); ?>">
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-modern">
                            <i class="bi bi-funnel"></i> Filter
                        </button>

                        <a href="transaksi.php" class="btn btn-light btn-modern">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="row g-3 mb-4 no-print">
                <div class="col-md-3">
                    <div class="report-summary">
                        <span>Total Transaksi</span>
                        <strong><?= $total_transaksi; ?></strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="report-summary">
                        <span>Sedang Dipinjam</span>
                        <strong><?= $total_dipinjam; ?></strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="report-summary">
                        <span>Dikembalikan</span>
                        <strong><?= $total_dikembalikan; ?></strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="report-summary">
                        <span>Total Denda</span>
                        <strong style="font-size: 20px;">
                            Rp<?= number_format($total_denda, 0, ',', '.'); ?>
                        </strong>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped laporan-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pinjam</th>
                            <th>Kode Kembali</th>
                            <th>Anggota</th>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Keterlambatan</th>
                            <th>Denda</th>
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

                                    <td><?= htmlspecialchars($row['id_peminjaman']); ?></td>

                                    <td>
                                        <?= $row['id_pengembalian'] 
                                            ? htmlspecialchars($row['id_pengembalian']) 
                                            : '-'; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['nama_anggota']); ?>
                                        <br>
                                        <small><?= htmlspecialchars($row['id_anggota']); ?></small>
                                    </td>

                                    <td><?= htmlspecialchars($row['id_buku']); ?></td>

                                    <td><?= htmlspecialchars($row['judul_buku']); ?></td>

                                    <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>

                                    <td><?= date('d-m-Y', strtotime($row['tanggal_jatuh_tempo'])); ?></td>

                                    <td>
                                        <?php if ($row['tanggal_kembali']) : ?>
                                            <?= date('d-m-Y', strtotime($row['tanggal_kembali'])); ?>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ($row['status'] == 'dipinjam') : ?>
                                            <span class="badge bg-danger">Dipinjam</span>
                                        <?php else : ?>
                                            <span class="badge bg-success">Dikembalikan</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ($row['status_keterlambatan'] == 'terlambat') : ?>
                                            <span class="badge bg-danger">Terlambat</span>
                                        <?php elseif ($row['status_keterlambatan'] == 'tepat waktu') : ?>
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        Rp<?= number_format($row['denda'] ?? 0, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                        <?php
                            endwhile;
                        else :
                        ?>
                            <tr>
                                <td colspan="12" class="text-center">
                                    Belum ada data transaksi.
                                </td>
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
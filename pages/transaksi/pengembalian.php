<?php
$page_title = "Pengembalian Buku";
include "../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";

$peminjaman = mysqli_query($koneksi, "
    SELECT 
        peminjaman.*,
        anggota.nama_anggota,
        buku.judul_buku
    FROM peminjaman
    JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
    JOIN buku ON peminjaman.id_buku = buku.id_buku
    WHERE peminjaman.status = 'dipinjam'
    ORDER BY peminjaman.tanggal_pinjam DESC
");

$query = mysqli_query($koneksi, "
    SELECT 
        pengembalian.*,
        peminjaman.tanggal_pinjam,
        peminjaman.tanggal_jatuh_tempo,
        peminjaman.id_anggota,
        peminjaman.id_buku,
        anggota.nama_anggota,
        buku.judul_buku
    FROM pengembalian
    JOIN peminjaman ON pengembalian.id_peminjaman = peminjaman.id_peminjaman
    JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
    JOIN buku ON peminjaman.id_buku = buku.id_buku
    ORDER BY pengembalian.tanggal_kembali DESC
");
?>

<main class="main-content">
    <nav class="topbar">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Pengembalian Buku</h4>
            <small class="text-muted">Kelola transaksi pengembalian buku perpustakaan</small>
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
        <div class="panel-card">
            <div class="panel-header align-items-center">
                <div>
                    <h5>Riwayat Pengembalian</h5>
                </div>

                <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle"></i> Tambah Pengembalian
                </button>
            </div>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'tambah') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Pengembalian berhasil disimpan. Stok buku sudah bertambah.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'duplikat') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> Kode pengembalian sudah digunakan.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'gagal') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> Pengembalian gagal disimpan.
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle modern-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Kode Pinjam</th>
                            <th>Anggota</th>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-dark">
                                            <?= htmlspecialchars($row['id_pengembalian']); ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($row['id_peminjaman']); ?></td>
                                    <td>
                                        <span class="table-title">
                                            <?= htmlspecialchars($row['nama_anggota']); ?>
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($row['id_anggota']); ?>
                                        </small>
                                    </td>
                                    <td><?= htmlspecialchars($row['id_buku']); ?></td>
                                    <td><?= htmlspecialchars($row['judul_buku']); ?></td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <?= date('d-m-Y', strtotime($row['tanggal_jatuh_tempo'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">
                                            <?= date('d-m-Y', strtotime($row['tanggal_kembali'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['status_keterlambatan'] == 'terlambat') : ?>
                                            <span class="badge bg-danger">Terlambat</span>
                                        <?php else : ?>
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        Rp<?= number_format($row['denda'], 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-arrow-down-left-circle"></i>
                                        <p>Belum ada data pengembalian.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-modern">
            <form action="simpan_pengembalian.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle"></i> Tambah Pengembalian
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <?php if (mysqli_num_rows($peminjaman) > 0) : ?>
                        <div class="info-box mb-3">
                            <i class="bi bi-info-circle"></i>
                            <p>
                                Karena tidak memakai AUTO_INCREMENT, kode pengembalian diisi manual. Contoh: PG001, PG002, PG003.
                            </p>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Pengembalian</label>
                                <input 
                                    type="text" 
                                    name="id_pengembalian" 
                                    class="form-control input-form" 
                                    placeholder="Contoh: PG001"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Kembali</label>
                                <input 
                                    type="date" 
                                    name="tanggal_kembali" 
                                    class="form-control input-form" 
                                    value="<?= date('Y-m-d'); ?>"
                                    required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Data Peminjaman Aktif</label>
                                <select name="id_peminjaman" class="form-select input-form" required>
                                    <option value="">Pilih data peminjaman</option>
                                    <?php while ($p = mysqli_fetch_assoc($peminjaman)) : ?>
                                        <option value="<?= htmlspecialchars($p['id_peminjaman']); ?>">
                                            <?= htmlspecialchars($p['id_peminjaman']); ?>
                                            — <?= htmlspecialchars($p['id_anggota']); ?>
                                            — <?= htmlspecialchars($p['nama_anggota']); ?>
                                            — <?= htmlspecialchars($p['id_buku']); ?>
                                            — <?= htmlspecialchars($p['judul_buku']); ?>
                                            — Jatuh tempo: <?= date('d-m-Y', strtotime($p['tanggal_jatuh_tempo'])); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="info-box mt-2">
                            <i class="bi bi-info-circle"></i>
                            <p>
                                Sistem otomatis mengecek keterlambatan. Jika terlambat, denda dihitung Rp1.000 per hari.
                            </p>
                        </div>
                    <?php else : ?>
                        <div class="empty-state text-center py-4">
                            <i class="bi bi-inbox"></i>
                            <p>Tidak ada buku yang sedang dipinjam.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>

                    <?php if (mysqli_num_rows($peminjaman) > 0) : ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Pengembalian
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../../layouts/footer.php"; ?>
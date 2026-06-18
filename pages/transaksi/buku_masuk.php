<?php
$page_title = "Buku Masuk";
include "../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";

$buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul_buku ASC");

$query = mysqli_query($koneksi, "
    SELECT 
        buku_masuk.*,
        buku.judul_buku
    FROM buku_masuk
    JOIN buku ON buku_masuk.id_buku = buku.id_buku
    ORDER BY buku_masuk.tanggal_masuk DESC
");
?>

<main class="main-content">
    <nav class="topbar">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Buku Masuk</h4>
            <small class="text-muted">Catat penambahan stok buku perpustakaan</small>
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
                    <h5>Riwayat Buku Masuk</h5>
                </div>

                <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle"></i> Tambah Buku Masuk
                </button>
            </div>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'tambah') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data buku masuk berhasil disimpan dan stok buku bertambah.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'hapus') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data buku masuk berhasil dihapus dan stok buku dikurangi kembali.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'duplikat') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> Kode buku masuk sudah digunakan.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'gagal') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> Data buku masuk gagal diproses.
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle modern-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal Masuk</th>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th width="120" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-dark">
                                            <?= htmlspecialchars($row['id_buku_masuk']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary">
                                            <?= date('d-m-Y', strtotime($row['tanggal_masuk'])); ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($row['id_buku']); ?></td>
                                    <td>
                                        <span class="table-title">
                                            <?= htmlspecialchars($row['judul_buku']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">
                                            +<?= $row['jumlah']; ?> buku
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                    <td class="text-center">
                                        <a href="hapus_buku_masuk.php?id=<?= urlencode($row['id_buku_masuk']); ?>" 
                                           class="btn btn-danger btn-sm btn-delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-box-arrow-in-down"></i>
                                        <p>Belum ada data buku masuk.</p>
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
            <form action="simpan_buku_masuk.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle"></i> Tambah Buku Masuk
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="info-box mb-3">
                        <i class="bi bi-info-circle"></i>
                        <p>
                            Karena tidak memakai AUTO_INCREMENT, kode buku masuk diisi manual. Contoh: BM001, BM002, BM003.
                        </p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Buku Masuk</label>
                            <input 
                                type="text" 
                                name="id_buku_masuk" 
                                class="form-control input-form" 
                                placeholder="Contoh: BM001"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Masuk</label>
                            <input 
                                type="date" 
                                name="tanggal_masuk" 
                                class="form-control input-form" 
                                value="<?= date('Y-m-d'); ?>"
                                required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Pilih Buku</label>
                            <select name="id_buku" class="form-select input-form" required>
                                <option value="">Pilih Buku</option>
                                <?php while ($b = mysqli_fetch_assoc($buku)) : ?>
                                    <option value="<?= htmlspecialchars($b['id_buku']); ?>">
                                        <?= htmlspecialchars($b['id_buku']); ?> 
                                        — <?= htmlspecialchars($b['judul_buku']); ?> 
                                        — Stok: <?= $b['stok']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah</label>
                            <input 
                                type="number" 
                                name="jumlah" 
                                class="form-control input-form" 
                                min="1"
                                placeholder="Contoh: 5"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Keterangan</label>
                            <input 
                                type="text" 
                                name="keterangan" 
                                class="form-control input-form"
                                placeholder="Contoh: Pengadaan buku baru">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../../layouts/footer.php"; ?>
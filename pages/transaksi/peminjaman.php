<?php
$page_title = "Peminjaman Buku";
include "../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";

$anggota = mysqli_query($koneksi, "
    SELECT * FROM anggota 
    WHERE status = 'Aktif' OR status IS NULL
    ORDER BY nama_anggota ASC
");

$buku = mysqli_query($koneksi, "
    SELECT * FROM buku 
    WHERE stok > 0 
    ORDER BY judul_buku ASC
");

$query = mysqli_query($koneksi, "
    SELECT 
        peminjaman.*,
        anggota.nama_anggota,
        buku.judul_buku
    FROM peminjaman
    JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
    JOIN buku ON peminjaman.id_buku = buku.id_buku
    ORDER BY peminjaman.tanggal_pinjam DESC
");
?>

<main class="main-content">
    <nav class="topbar">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Peminjaman Buku</h4>
            <small class="text-muted">Kelola transaksi peminjaman buku perpustakaan</small>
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
                    <h5>Riwayat Peminjaman</h5>
                </div>

                <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle"></i> Tambah Peminjaman
                </button>
            </div>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'tambah') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data peminjaman berhasil disimpan dan stok buku berkurang.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'stok_habis') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> Buku tidak bisa dipinjam karena stok habis.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'duplikat') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> Kode peminjaman sudah digunakan.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'gagal') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> Data peminjaman gagal disimpan.
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle modern-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Anggota</th>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-dark">
                                            <?= htmlspecialchars($row['id_peminjaman']); ?>
                                        </span>
                                    </td>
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
                                        <span class="badge bg-primary-subtle text-primary">
                                            <?= date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <?= date('d-m-Y', strtotime($row['tanggal_jatuh_tempo'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'dipinjam') : ?>
                                            <span class="badge bg-danger">Dipinjam</span>
                                        <?php else : ?>
                                            <span class="badge bg-success">Dikembalikan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-arrow-up-right-circle"></i>
                                        <p>Belum ada data peminjaman.</p>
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
            <form action="simpan_peminjaman.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle"></i> Tambah Peminjaman
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="info-box mb-3">
                        <i class="bi bi-info-circle"></i>
                        <p>
                            Karena tidak memakai AUTO_INCREMENT, kode peminjaman diisi manual. Contoh: PJ001, PJ002, PJ003.
                        </p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Peminjaman</label>
                            <input 
                                type="text" 
                                name="id_peminjaman" 
                                class="form-control input-form" 
                                placeholder="Contoh: PJ001"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input 
                                type="date" 
                                name="tanggal_pinjam" 
                                class="form-control input-form" 
                                value="<?= date('Y-m-d'); ?>"
                                required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Anggota</label>
                            <select name="id_anggota" class="form-select input-form" required>
                                <option value="">Pilih Anggota</option>
                                <?php while ($a = mysqli_fetch_assoc($anggota)) : ?>
                                    <option value="<?= htmlspecialchars($a['id_anggota']); ?>">
                                        <?= htmlspecialchars($a['id_anggota']); ?> 
                                        — <?= htmlspecialchars($a['nama_anggota']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Buku</label>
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

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Tanggal Jatuh Tempo</label>
                            <input 
                                type="date" 
                                name="tanggal_jatuh_tempo" 
                                class="form-control input-form" 
                                value="<?= date('Y-m-d', strtotime('+7 days')); ?>"
                                required>
                        </div>
                    </div>

                    <div class="info-box mt-2">
                        <i class="bi bi-info-circle"></i>
                        <p>
                            Setelah peminjaman disimpan, stok buku otomatis berkurang 1.
                        </p>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../../layouts/footer.php"; ?>
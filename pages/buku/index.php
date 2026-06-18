<?php
$page_title = "Data Buku";
include "../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";

$query = mysqli_query($koneksi, "
    SELECT 
        buku.*,
        kategori.nama_kategori,
        penulis.nama_penulis,
        penerbit.nama_penerbit
    FROM buku
    LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
    LEFT JOIN penulis ON buku.id_penulis = penulis.id_penulis
    LEFT JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit
    ORDER BY buku.judul_buku ASC
");

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
$penulis = mysqli_query($koneksi, "SELECT * FROM penulis ORDER BY nama_penulis ASC");
$penerbit = mysqli_query($koneksi, "SELECT * FROM penerbit ORDER BY nama_penerbit ASC");
?>

<main class="main-content">
    <nav class="topbar">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Data Buku</h4>
            <small class="text-muted">Kelola koleksi buku berdasarkan ISBN</small>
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
                    <h5>Daftar Buku</h5>
                </div>

                <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle"></i> Tambah Buku
                </button>
            </div>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'tambah') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data buku berhasil ditambahkan.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'edit') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data buku berhasil diubah.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'hapus') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data buku berhasil dihapus.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'duplikat') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> ISBN sudah digunakan.
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle modern-table">
                    <thead>
                        <tr>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Rak</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                <?php $modal_id = md5($row['id_buku']); ?>

                                <tr>
                                    <td>
                                        <span class="badge bg-dark">
                                            <?= htmlspecialchars($row['id_buku']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="table-title">
                                            <?= htmlspecialchars($row['judul_buku']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary-subtle text-primary">
                                            <?= htmlspecialchars($row['nama_kategori'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td><?= htmlspecialchars($row['nama_penulis'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['nama_penerbit'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['tahun_terbit']); ?></td>

                                    <td>
                                        <?php if ($row['stok'] > 0) : ?>
                                            <span class="badge bg-success"><?= $row['stok']; ?> tersedia</span>
                                        <?php else : ?>
                                            <span class="badge bg-danger">Habis</span>
                                        <?php endif; ?>
                                    </td>

                                    <td><?= htmlspecialchars($row['lokasi_rak']); ?></td>

                                    <td class="text-center">
                                        <button 
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $modal_id; ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <a href="hapus.php?id=<?= urlencode($row['id_buku']); ?>" 
                                           class="btn btn-danger btn-sm btn-delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $modal_id; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered modal-xl">
                                        <div class="modal-content modal-modern">
                                            <form action="edit.php" method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-pencil-square"></i> Edit Buku
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <input type="hidden" name="id_buku_lama" value="<?= htmlspecialchars($row['id_buku']); ?>">

                                                    <div class="row">
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">ISBN / ID Buku</label>
                                                            <input 
                                                                type="text" 
                                                                name="id_buku" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['id_buku']); ?>"
                                                                required>
                                                        </div>

                                                        <div class="col-md-8 mb-3">
                                                            <label class="form-label">Judul Buku</label>
                                                            <input 
                                                                type="text" 
                                                                name="judul_buku" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['judul_buku']); ?>"
                                                                required>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Kategori</label>
                                                            <select name="id_kategori" class="form-select input-form" required>
                                                                <option value="">Pilih Kategori</option>
                                                                <?php
                                                                $kategori_edit = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                                                while ($k = mysqli_fetch_assoc($kategori_edit)) :
                                                                ?>
                                                                    <option value="<?= $k['id_kategori']; ?>" 
                                                                        <?= $k['id_kategori'] == $row['id_kategori'] ? 'selected' : ''; ?>>
                                                                        <?= htmlspecialchars($k['nama_kategori']); ?>
                                                                    </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Penulis</label>
                                                            <select name="id_penulis" class="form-select input-form" required>
                                                                <option value="">Pilih Penulis</option>
                                                                <?php
                                                                $penulis_edit = mysqli_query($koneksi, "SELECT * FROM penulis ORDER BY nama_penulis ASC");
                                                                while ($p = mysqli_fetch_assoc($penulis_edit)) :
                                                                ?>
                                                                    <option value="<?= $p['id_penulis']; ?>"
                                                                        <?= $p['id_penulis'] == $row['id_penulis'] ? 'selected' : ''; ?>>
                                                                        <?= htmlspecialchars($p['nama_penulis']); ?>
                                                                    </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Penerbit</label>
                                                            <select name="id_penerbit" class="form-select input-form" required>
                                                                <option value="">Pilih Penerbit</option>
                                                                <?php
                                                                $penerbit_edit = mysqli_query($koneksi, "SELECT * FROM penerbit ORDER BY nama_penerbit ASC");
                                                                while ($pb = mysqli_fetch_assoc($penerbit_edit)) :
                                                                ?>
                                                                    <option value="<?= $pb['id_penerbit']; ?>"
                                                                        <?= $pb['id_penerbit'] == $row['id_penerbit'] ? 'selected' : ''; ?>>
                                                                        <?= htmlspecialchars($pb['nama_penerbit']); ?>
                                                                    </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Tahun Terbit</label>
                                                            <input 
                                                                type="number" 
                                                                name="tahun_terbit" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['tahun_terbit']); ?>"
                                                                min="1900"
                                                                max="2099">
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Stok</label>
                                                            <input 
                                                                type="number" 
                                                                name="stok" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['stok']); ?>"
                                                                min="0"
                                                                required>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Lokasi Rak</label>
                                                            <input 
                                                                type="text" 
                                                                name="lokasi_rak" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['lokasi_rak']); ?>">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="bi bi-save"></i> Simpan Perubahan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-journal-x"></i>
                                        <p>Belum ada data buku.</p>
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
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content modal-modern">
            <form action="tambah.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle"></i> Tambah Buku
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="info-box mb-3">
                        <i class="bi bi-info-circle"></i>
                        <p>
                            Karena tidak memakai AUTO_INCREMENT, ISBN wajib diisi manual sebagai ID buku.
                        </p>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">ISBN / ID Buku</label>
                            <input 
                                type="text" 
                                name="id_buku" 
                                class="form-control input-form" 
                                placeholder="Contoh: 222-34222-1-0"
                                required>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input 
                                type="text" 
                                name="judul_buku" 
                                class="form-control input-form" 
                                placeholder="Masukkan judul buku"
                                required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select input-form" required>
                                <option value="">Pilih Kategori</option>
                                <?php while ($k = mysqli_fetch_assoc($kategori)) : ?>
                                    <option value="<?= $k['id_kategori']; ?>">
                                        <?= htmlspecialchars($k['nama_kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Penulis</label>
                            <select name="id_penulis" class="form-select input-form" required>
                                <option value="">Pilih Penulis</option>
                                <?php while ($p = mysqli_fetch_assoc($penulis)) : ?>
                                    <option value="<?= $p['id_penulis']; ?>">
                                        <?= htmlspecialchars($p['nama_penulis']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Penerbit</label>
                            <select name="id_penerbit" class="form-select input-form" required>
                                <option value="">Pilih Penerbit</option>
                                <?php while ($pb = mysqli_fetch_assoc($penerbit)) : ?>
                                    <option value="<?= $pb['id_penerbit']; ?>">
                                        <?= htmlspecialchars($pb['nama_penerbit']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input 
                                type="number" 
                                name="tahun_terbit" 
                                class="form-control input-form" 
                                placeholder="Contoh: 2024"
                                min="1900"
                                max="2099">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stok</label>
                            <input 
                                type="number" 
                                name="stok" 
                                class="form-control input-form" 
                                placeholder="Contoh: 10"
                                min="0"
                                required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Lokasi Rak</label>
                            <input 
                                type="text" 
                                name="lokasi_rak" 
                                class="form-control input-form" 
                                placeholder="Contoh: Rak A1">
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
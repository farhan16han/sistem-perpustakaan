<?php
$page_title = "Data Anggota";
include "../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";

$query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id_anggota ASC");
?>

<main class="main-content">
    <nav class="topbar">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Data Anggota</h4>
            <small class="text-muted">Kelola data anggota perpustakaan</small>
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
                    <h5>Daftar Anggota</h5>
                </div>

                <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle"></i> Tambah Anggota
                </button>
            </div>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'tambah') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data anggota berhasil ditambahkan.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'edit') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data anggota berhasil diubah.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'hapus') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data anggota berhasil dihapus.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'duplikat') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i> ID anggota sudah digunakan.
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle modern-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Anggota</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?= htmlspecialchars($row['id_anggota']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="table-title">
                                            <?= htmlspecialchars($row['nama_anggota']); ?>
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($row['alamat'] ?? '-'); ?>
                                        </small>
                                    </td>
                                    <td><?= htmlspecialchars($row['jenis_kelamin'] ?? '-'); ?></td>
                                    <td>
                                        <?php if (!empty($row['tanggal_lahir'])) : ?>
                                            <?= date('d-m-Y', strtotime($row['tanggal_lahir'])); ?>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['no_hp'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['email'] ?? '-'); ?></td>
                                    <td>
                                        <?php if (($row['status'] ?? '') == 'Aktif') : ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else : ?>
                                            <span class="badge bg-secondary">
                                                <?= htmlspecialchars($row['status'] ?? 'Tidak Aktif'); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button 
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= htmlspecialchars($row['id_anggota']); ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <a href="hapus.php?id=<?= urlencode($row['id_anggota']); ?>" 
                                           class="btn btn-danger btn-sm btn-delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= htmlspecialchars($row['id_anggota']); ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered modal-xl">
                                        <div class="modal-content modal-modern">
                                            <form action="edit.php" method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-pencil-square"></i> Edit Anggota
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <input type="hidden" name="id_anggota_lama" value="<?= htmlspecialchars($row['id_anggota']); ?>">

                                                    <div class="row">
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Kode Anggota</label>
                                                            <input 
                                                                type="text" 
                                                                name="id_anggota" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['id_anggota']); ?>"
                                                                required>
                                                        </div>

                                                        <div class="col-md-8 mb-3">
                                                            <label class="form-label">Nama Anggota</label>
                                                            <input 
                                                                type="text" 
                                                                name="nama_anggota" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['nama_anggota']); ?>"
                                                                required>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Jenis Kelamin</label>
                                                            <select name="jenis_kelamin" class="form-select input-form">
                                                                <option value="">Pilih</option>
                                                                <option value="Laki-laki" <?= ($row['jenis_kelamin'] ?? '') == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                                                <option value="Perempuan" <?= ($row['jenis_kelamin'] ?? '') == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Tempat Lahir</label>
                                                            <input 
                                                                type="text" 
                                                                name="tempat_lahir" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['tempat_lahir'] ?? ''); ?>">
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Tanggal Lahir</label>
                                                            <input 
                                                                type="date" 
                                                                name="tanggal_lahir" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['tanggal_lahir'] ?? ''); ?>">
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Jurusan</label>
                                                            <input 
                                                                type="text" 
                                                                name="jurusan" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['jurusan'] ?? 'Umum'); ?>">
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">No HP</label>
                                                            <input 
                                                                type="text" 
                                                                name="no_hp" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['no_hp'] ?? ''); ?>">
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Email</label>
                                                            <input 
                                                                type="email" 
                                                                name="email" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['email'] ?? ''); ?>">
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Tanggal Daftar</label>
                                                            <input 
                                                                type="date" 
                                                                name="tanggal_daftar" 
                                                                class="form-control input-form" 
                                                                value="<?= htmlspecialchars($row['tanggal_daftar'] ?? ''); ?>">
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select name="status" class="form-select input-form">
                                                                <option value="Aktif" <?= ($row['status'] ?? '') == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                                                <option value="Tidak Aktif" <?= ($row['status'] ?? '') == 'Tidak Aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label">Alamat</label>
                                                            <textarea 
                                                                name="alamat" 
                                                                class="form-control input-form" 
                                                                rows="3"><?= htmlspecialchars($row['alamat'] ?? ''); ?></textarea>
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
                                <td colspan="8" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-people"></i>
                                        <p>Belum ada data anggota.</p>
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
                        <i class="bi bi-plus-circle"></i> Tambah Anggota
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="info-box mb-3">
                        <i class="bi bi-info-circle"></i>
                        <p>
                            Karena tidak memakai AUTO_INCREMENT, kode anggota harus diisi manual, contoh: AG001, AG002, AG003.
                        </p>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kode Anggota</label>
                            <input 
                                type="text" 
                                name="id_anggota" 
                                class="form-control input-form" 
                                placeholder="Contoh: AG006"
                                required>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nama Anggota</label>
                            <input 
                                type="text" 
                                name="nama_anggota" 
                                class="form-control input-form" 
                                placeholder="Masukkan nama anggota"
                                required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select input-form">
                                <option value="">Pilih</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input 
                                type="text" 
                                name="tempat_lahir" 
                                class="form-control input-form"
                                placeholder="Contoh: Banda Aceh">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input 
                                type="date" 
                                name="tanggal_lahir" 
                                class="form-control input-form">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jurusan</label>
                            <input 
                                type="text" 
                                name="jurusan" 
                                class="form-control input-form"
                                value="Umum">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">No HP</label>
                            <input 
                                type="text" 
                                name="no_hp" 
                                class="form-control input-form"
                                placeholder="Contoh: 0822xxxxxxx">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control input-form"
                                placeholder="Contoh: anggota@email.com">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal Daftar</label>
                            <input 
                                type="date" 
                                name="tanggal_daftar" 
                                class="form-control input-form"
                                value="<?= date('Y-m-d'); ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select input-form">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea 
                                name="alamat" 
                                class="form-control input-form" 
                                rows="3"
                                placeholder="Masukkan alamat anggota"></textarea>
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
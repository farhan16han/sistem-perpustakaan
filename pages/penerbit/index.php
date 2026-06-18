<?php
$page_title = "Data Penerbit";
include "../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";

$query = mysqli_query($koneksi, "SELECT * FROM penerbit ORDER BY id_penerbit DESC");
?>

<main class="main-content">
    <nav class="topbar">
        <button class="btn btn-light d-lg-none" id="btnSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Data Penerbit</h4>
            <small class="text-muted">Kelola data penerbit buku perpustakaan</small>
        </div>

        <div class="topbar-user">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
            </div>
            <div>
                <strong><?= $_SESSION['nama']; ?></strong>
                <small><?= $_SESSION['role']; ?></small>
            </div>
            <a href="<?= BASE_URL; ?>/auth/logout.php" class="btn btn-outline-danger btn-sm ms-2">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </nav>

    <section class="content-area">
        <div class="panel-card">
            <div class="panel-header align-items-center">
                <div>
                    <h5>Daftar Penerbit</h5>
                    <small>Tambah, edit, dan hapus data penerbit</small>
                </div>

                <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle"></i> Tambah Penerbit
                </button>
            </div>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'tambah') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data penerbit berhasil ditambahkan.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'edit') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data penerbit berhasil diubah.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'hapus') : ?>
                <div class="alert alert-success alert-modern">
                    <i class="bi bi-check-circle"></i> Data penerbit berhasil dihapus.
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle modern-table">
                    <thead>
                        <tr>
                            <th width="70">No</th>
                            <th>Nama Penerbit</th>
                            <th width="180" class="text-center">Aksi</th>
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
                                    <td>
                                        <span class="table-title">
                                            <?= htmlspecialchars($row['nama_penerbit']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button 
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $row['id_penerbit']; ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <a href="hapus.php?id=<?= $row['id_penerbit']; ?>" 
                                           class="btn btn-danger btn-sm btn-delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $row['id_penerbit']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content modal-modern">
                                            <form action="edit.php" method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-pencil-square"></i> Edit Penerbit
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <input type="hidden" name="id_penerbit" value="<?= $row['id_penerbit']; ?>">

                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Penerbit</label>
                                                        <input 
                                                            type="text" 
                                                            name="nama_penerbit" 
                                                            class="form-control input-form" 
                                                            value="<?= htmlspecialchars($row['nama_penerbit']); ?>"
                                                            required>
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
                        <?php
                            endwhile;
                        else :
                        ?>
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-building-x"></i>
                                        <p>Belum ada data penerbit.</p>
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
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-modern">
            <form action="tambah.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle"></i> Tambah Penerbit
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Penerbit</label>
                        <input 
                            type="text" 
                            name="nama_penerbit" 
                            class="form-control input-form" 
                            placeholder="Contoh: Gramedia, Erlangga, Informatika"
                            required>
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
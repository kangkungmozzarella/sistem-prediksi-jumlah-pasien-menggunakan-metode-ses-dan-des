<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">System /</span> Data Users
        </h4>

        <!-- Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Users Sistem Prediksi Jumlah Pasien</h5>
                <a href="add.php" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Tambah User
                </a>
            </div>
            <div class="card-body">
                <!-- Alert Messages -->
                <?php if (isset($_GET['alert'])) { ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php
                        if ($_GET['alert'] == 'add') {
                            echo "User berhasil ditambahkan ke sistem prediksi Jumlah Pasien!";
                        } elseif ($_GET['alert'] == 'edit') {
                            echo "Data user berhasil diupdate!";
                        } elseif ($_GET['alert'] == 'hapus') {
                            echo "User berhasil dihapus dari sistem!";
                        }
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php } ?>

                <?php if (isset($_GET['error'])) { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($_GET['error']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php } ?>

                <div class="table-responsive text-nowrap">
                    <table id="usersTable" class="table table-bordered">
                        <thead>
                            <tr class="text-center">
                                <th>NO</th>
                                <th>NAMA LENGKAP</th>
                                <th>USERNAME</th>
                                <th>ROLE</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sql = mysqli_query($koneksi, "SELECT * FROM tbl_user ORDER BY id DESC");
                            
                            if (mysqli_num_rows($sql) > 0) {
                                while ($row = mysqli_fetch_array($sql)) {
                            ?>
                                <tr class="text-center">
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                                    <td>
                                        <?php if ($row['role'] == 'admin') { ?>
                                            <span class="badge bg-danger">ADMIN</span>
                                        <?php } else { ?>
                                            <span class="badge bg-primary">USER</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <div class='d-flex gap-2 justify-content-center'>
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit User">
                                                <i class="bx bx-edit-alt"></i>
                                            </a>
                                            <?php if (isset($_SESSION['id']) && $_SESSION['id'] != $row['id']) { // Tidak bisa hapus diri sendiri ?>
                                                <a href="delete.php?id=<?= $row['id'] ?>" 
                                                   onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($row['name']) ?>?')" 
                                                   class="btn btn-danger btn-sm" title="Delete User">
                                                    <i class="bx bx-trash"></i>
                                                </a>
                                            <?php } elseif (isset($_SESSION['id']) && $_SESSION['id'] == $row['id']) { ?>
                                                <span class="btn btn-secondary btn-sm disabled" title="Tidak dapat menghapus akun sendiri">
                                                    <i class="bx bx-lock"></i>
                                                </span>
                                            <?php } else { ?>
                                                <a href="delete.php?id=<?= $row['id'] ?>" 
                                                   onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($row['name']) ?>?')" 
                                                   class="btn btn-danger btn-sm" title="Delete User">
                                                    <i class="bx bx-trash"></i>
                                                </a>
                                            <?php } ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        <i class="bx bx-user-x me-2"></i>
                                        Belum ada data user
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Summary Statistics -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Statistik Users Sistem Prediksi Jumlah Pasien</h6>
                                <?php
                                $stats = mysqli_query($koneksi, "SELECT 
                                    COUNT(*) as total_users,
                                    SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as total_admin,
                                    SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END) as total_user
                                FROM tbl_user");
                                $stat_row = mysqli_fetch_array($stats);
                                ?>
                                <div class="row">
                                    <div class="col-md-4">
                                        <small class="text-muted">Total Users</small>
                                        <h5><i class="bx bx-users me-2"></i><?= $stat_row['total_users'] ?></h5>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Administrator</small>
                                        <h5><i class="bx bx-shield me-2 text-danger"></i><?= $stat_row['total_admin'] ?></h5>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">User Biasa</small>
                                        <h5><i class="bx bx-user me-2 text-primary"></i><?= $stat_row['total_user'] ?></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content-backdrop fade"></div>
</div>

<script>
// Initialize DataTable
$(document).ready(function() {
    $('#usersTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
        },
        "pageLength": 10,
        "order": [[0, "asc"]], // Sort by NO ascending
        "columnDefs": [
            { "orderable": false, "targets": 4 } // Disable sorting on Actions column
        ]
    });
});
</script>

<?php include '../layout/footers.php'; ?>
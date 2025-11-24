<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Data /</span> Dataset Kunjungan Pasien
        </h4>

        <!-- Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Dataset Kunjungan Pasien Puskesmas Banda Sakti</h5>
                <div class="button-wrapper">
                    <a href="add.php" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i> Tambah Data
                    </a>
                    <a href="import.php" class="btn btn-success">
                        <i class="bx bx-upload me-1"></i> Import CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Alert Messages -->
                <?php if (isset($_GET['alert'])) { ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php
                        if ($_GET['alert'] == 'add') {
                            echo "Data kunjungan pasien berhasil ditambahkan!";
                        } elseif ($_GET['alert'] == 'edit') {
                            echo "Data kunjungan pasien berhasil diupdate!";
                        } elseif ($_GET['alert'] == 'hapus') {
                            echo "Data kunjungan pasien berhasil dihapus!";
                        } elseif ($_GET['alert'] == 'import') {
                            echo "Data CSV berhasil diimport!";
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

                <div class="table-responsive">
                    <table id="datasetTable" class="table table-bordered">
                        <thead>
                            <tr class="text-center">
                                <th class="text-center">NO</th>
                                <th class="text-center">TANGGAL LENGKAP</th>
                                <th class="text-center">TANGGAL</th>
                                <th class="text-center">BULAN</th>
                                <th class="text-center">TAHUN</th>
                                <th class="text-center">JUMLAH PASIEN</th>
                                <th class="text-center">PERIODE</th>
                                <th class="text-center">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sql = mysqli_query($koneksi, "SELECT * FROM tbl_dataset ORDER BY tanggal_lengkap ASC");
                            
                            if (mysqli_num_rows($sql) > 0) {
                                while ($row = mysqli_fetch_array($sql)) {
                            ?>
                                <tr class="text-center align-middle">
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-info"><?= htmlspecialchars($row['tanggal_lengkap']) ?></span>
                                    </td>
                                    <td class="text-center"><?= $row['tanggal'] ?></td>
                                    <td class="text-center">
                                        <?php 
                                        $bulan_colors = [
                                            'Januari' => 'primary', 'Februari' => 'secondary', 'Maret' => 'success',
                                            'April' => 'danger', 'Mei' => 'warning', 'Juni' => 'info',
                                            'Juli' => 'dark', 'Agustus' => 'secondary', 'September' => 'primary',
                                            'Oktober' => 'success', 'November' => 'warning', 'Desember' => 'danger'
                                        ];
                                        $color = $bulan_colors[$row['bulan']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $color ?>" style="color: white;"><?= htmlspecialchars($row['bulan']) ?></span>
                                    </td>
                                    <td class="text-center"><span class="badge bg-primary"><?= $row['tahun'] ?></span></td>
                                    <td class="text-center">
                                        <strong class="text-success"><?= number_format($row['jumlah_pasien']) ?> pasien</strong>
                                    </td>
                                    <td class="text-center"><?= htmlspecialchars($row['periode']) ?></td>
                                    <td class="text-center">
                                        <div class='d-flex gap-2 justify-content-center align-items-center'>
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                                <i class="bx bx-edit-alt"></i>
                                            </a>
                                            <a href="delete.php?id=<?= $row['id'] ?>" 
                                               onclick="return confirm('Yakin ingin menghapus data kunjungan pada <?= htmlspecialchars($row['periode']) ?>?')" 
                                               class="btn btn-danger btn-sm" title="Delete">
                                                <i class="bx bx-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        <i class="bx bx-data me-2"></i>
                                        Belum ada data kunjungan pasien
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
                                <h6 class="card-title">
                                    <i class="bx bx-bar-chart me-2 text-success"></i>
                                    Statistik Dataset Kunjungan Pasien
                                </h6>
                                <?php
                                $stats = mysqli_query($koneksi, "SELECT 
                                    COUNT(*) as total_records,
                                    COUNT(DISTINCT tahun) as total_tahun,
                                    COUNT(DISTINCT bulan) as total_bulan,
                                    MIN(tahun) as tahun_mulai,
                                    MAX(tahun) as tahun_akhir,
                                    AVG(jumlah_pasien) as avg_pasien,
                                    MIN(jumlah_pasien) as min_pasien,
                                    MAX(jumlah_pasien) as max_pasien,
                                    SUM(jumlah_pasien) as total_pasien,
                                    MIN(tanggal_lengkap) as tanggal_mulai,
                                    MAX(tanggal_lengkap) as tanggal_akhir
                                FROM tbl_dataset");
                                
                                if (mysqli_num_rows($stats) > 0) {
                                    $stat_row = mysqli_fetch_array($stats);
                                    
                                    // Jika tanggal_lengkap berupa string tanggal, coba parse
                                    $tanggal_mulai = $stat_row['tanggal_mulai'];
                                    $tanggal_akhir = $stat_row['tanggal_akhir'];
                                    
                                    // Coba format tanggal jika memungkinkan
                                    if (strtotime($tanggal_mulai)) {
                                        $tanggal_mulai_format = date('M Y', strtotime($tanggal_mulai));
                                        $tanggal_akhir_format = date('M Y', strtotime($tanggal_akhir));
                                    } else {
                                        $tanggal_mulai_format = $tanggal_mulai;
                                        $tanggal_akhir_format = $tanggal_akhir;
                                    }
                                ?>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center p-3 border rounded">
                                            <div class="me-3">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="bx bx-data fs-5"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <small class="text-muted">Total Records</small>
                                                <h5 class="mb-0 fw-bold" id="totalRecords"><?= number_format($stat_row['total_records']) ?></h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center p-3 border rounded">
                                            <div class="me-3">
                                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="bx bx-calendar fs-5"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <small class="text-muted">Periode</small>
                                                <h5 class="mb-0 fw-bold"><?= $tanggal_mulai_format ?> - <?= $tanggal_akhir_format ?></h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center p-3 border rounded">
                                            <div class="me-3">
                                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="bx bx-user-check fs-5"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <small class="text-muted">Total Kunjungan</small>
                                                <h5 class="mb-0 fw-bold"><?= number_format($stat_row['total_pasien']) ?></h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center p-3 border rounded">
                                            <div class="me-3">
                                                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="bx bx-trending-up fs-5"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <small class="text-muted">Rata-rata/Hari</small>
                                                <h5 class="mb-0 fw-bold"><?= number_format($stat_row['avg_pasien'], 0) ?></h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Kunjungan Range Info -->
                                <div class="mt-3 pt-3 border-top">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <small class="text-muted">
                                                <i class="bx bx-trending-down me-1 text-danger"></i>
                                                <strong>Kunjungan Terendah:</strong> <?= number_format($stat_row['min_pasien']) ?> pasien
                                            </small>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">
                                                <i class="bx bx-trending-up me-1 text-success"></i>
                                                <strong>Kunjungan Tertinggi:</strong> <?= number_format($stat_row['max_pasien']) ?> pasien
                                            </small>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">
                                                <i class="bx bx-calendar-check me-1 text-info"></i>
                                                <strong>Tahun Data:</strong> <?= $stat_row['tahun_mulai'] ?> - <?= $stat_row['tahun_akhir'] ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                } else {
                                ?>
                                <div class="text-center text-muted">
                                    <i class="bx bx-data me-2"></i>
                                    Belum ada data untuk menampilkan statistik
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dataset Info -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <i class="bx bx-health me-2"></i>
                                Informasi Dataset Kunjungan Pasien
                            </h6>
                            <p class="mb-2">
                                Dataset ini berisi data historis kunjungan pasien rawat jalan harian di 
                                Puskesmas Banda Sakti, Lhokseumawe yang digunakan untuk pelatihan 
                                model Single dan Double Exponential Smoothing untuk prediksi kunjungan masa depan.
                            </p>
                            <hr>
                            <p class="mb-0">
                                <strong>Format Data:</strong> Jumlah pasien per hari | 
                                <strong>Frekuensi:</strong> Harian | 
                                <strong>Tujuan:</strong> Prediksi kunjungan pasien untuk optimasi pelayanan kesehatan
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DataTables Initialization -->
<script>
$(document).ready(function() {
    $('#datasetTable').DataTable({
        responsive: true,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        pageLength: 25,
        order: [[ 1, 'asc' ]], // Order by tanggal_lengkap
        columnDefs: [
            { targets: [0, 7], orderable: false }, // Disable ordering for NO and ACTIONS columns
            { targets: '_all', className: 'text-center align-middle' } // All columns center aligned
        ]
    });
});
</script>

<?php include '../layout/footers.php'; ?>
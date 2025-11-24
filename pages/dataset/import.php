<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Data / Dataset /</span> Import CSV
        </h4>

        <!-- Import Form -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bx bx-upload me-2 text-success"></i>
                            Import Dataset Kunjungan Pasien
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Alert Messages -->
                        <?php if (isset($_GET['success'])) { ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($_GET['success']) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php } ?>

                        <?php if (isset($_GET['error'])) { ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($_GET['error']) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php } ?>

                        <form action="import_process.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="csv_file" class="form-label">Pilih File CSV</label>
                                <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required>
                                <div class="form-text">
                                    <i class="bx bx-info-circle me-1"></i>
                                    File harus berformat CSV dengan maksimal ukuran 10MB
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="replace_data" name="replace_data">
                                    <label class="form-check-label" for="replace_data">
                                        <strong>Replace semua data</strong> (hapus data lama sebelum import)
                                    </label>
                                    <div class="form-text text-warning">
                                        <i class="bx bx-warning me-1"></i>
                                        Centang ini jika ingin mengganti seluruh dataset. Data lama akan dihapus!
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bx bx-upload me-1"></i>
                                    Import Data
                                </button>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bx bx-arrow-back me-1"></i>
                                    Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Info Panel -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-info-circle me-2 text-info"></i>
                            Format CSV yang Benar
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-3">
                            <h6 class="alert-heading">Header CSV:</h6>
                            <code style="font-size: 0.8rem;">
                                tanggal_lengkap,tanggal,bulan,tahun,jumlah_pasien,periode
                            </code>
                        </div>

                        <h6>Contoh Data:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr style="font-size: 0.75rem;">
                                        <th>tanggal_lengkap</th>
                                        <th>tanggal</th>
                                        <th>bulan</th>
                                        <th>tahun</th>
                                        <th>jumlah_pasien</th>
                                    </tr>
                                </thead>
                                <tbody style="font-size: 0.7rem;">
                                    <tr>
                                        <td>2023-01-01</td>
                                        <td>1</td>
                                        <td>Januari</td>
                                        <td>2023</td>
                                        <td>150</td>
                                    </tr>
                                    <tr>
                                        <td>2023-01-02</td>
                                        <td>2</td>
                                        <td>Januari</td>
                                        <td>2023</td>
                                        <td>226</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            <h6>Persyaratan:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bx bx-check text-success me-1"></i> Format tanggal: YYYY-MM-DD atau string</li>
                                <li><i class="bx bx-check text-success me-1"></i> Tanggal: 1-31</li>
                                <li><i class="bx bx-check text-success me-1"></i> Bulan: Nama lengkap</li>
                                <li><i class="bx bx-check text-success me-1"></i> Tahun: 4 digit</li>
                                <li><i class="bx bx-check text-success me-1"></i> Jumlah pasien: Angka ≥ 0</li>
                                <li><i class="bx bx-check text-success me-1"></i> Periode: String tidak kosong</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning mt-3">
                            <small>
                                <strong>Catatan:</strong> Data dengan tanggal yang sama akan diupdate, bukan duplikasi.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Current Dataset Stats -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-bar-chart me-2 text-primary"></i>
                            Dataset Saat Ini
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $current_stats = mysqli_query($koneksi, "SELECT 
                            COUNT(*) as total,
                            MIN(tahun) as tahun_mulai,
                            MAX(tahun) as tahun_akhir,
                            SUM(jumlah_pasien) as total_kunjungan
                        FROM tbl_dataset");
                        
                        if ($current_stats && mysqli_num_rows($current_stats) > 0) {
                            $stats = mysqli_fetch_array($current_stats);
                        } else {
                            $stats = ['total' => 0, 'tahun_mulai' => null, 'tahun_akhir' => null, 'total_kunjungan' => 0];
                        }
                        ?>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Records:</span>
                            <strong><?= number_format($stats['total']) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Periode:</span>
                            <strong><?= $stats['tahun_mulai'] ? $stats['tahun_mulai'] . ' - ' . $stats['tahun_akhir'] : 'Belum ada data' ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Kunjungan:</span>
                            <strong><?= number_format($stats['total_kunjungan']) ?> pasien</strong>
                        </div>
                        
                        <?php if ($stats['total'] > 0) { ?>
                        <div class="mt-3">
                            <a href="index.php" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bx bx-data me-1"></i>
                                Lihat Dataset
                            </a>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layout/footers.php'; ?>
<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Prediksi /</span> Prediksi Kunjungan Pasien Masa Depan
        </h4>

        <!-- Algorithm Info Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-primary">
                    <div class="card-body text-white">
                        <div class="d-flex align-items-center">
                            <i class="bx bx-health display-4 me-4"></i>
                            <div>
                                <h5 class="card-title text-white mb-2">Prediksi Kunjungan Pasien Puskesmas Banda Sakti</h5>
                                <p class="mb-0">Gunakan model terbaik (SES atau DES) untuk memprediksi jumlah kunjungan pasien periode mendatang berdasarkan data historis</p>
                                <small class="opacity-75">Prediksi menggunakan seluruh data historis untuk akurasi maksimal dalam perencanaan pelayanan kesehatan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prediction Form -->
        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Parameter Prediksi Masa Depan</h5>
                        <span class="badge bg-label-primary">Future Prediction</span>
                    </div>
                    <div class="card-body">
                        <form action="algoritma.php" method="POST">
                            <!-- Basic Settings -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="bx bx-cog me-2"></i>
                                        Pengaturan Dasar
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Filter Periode Data <span class="text-danger">*</span></label>
                                        <select name="periode_filter" class="form-select" required>
                                            <option value="all" selected>Semua Data Historis</option>
                                            <?php
                                            $sql_tahun = mysqli_query($koneksi, "SELECT DISTINCT tahun FROM tbl_dataset ORDER BY tahun DESC");
                                            while ($tahun = mysqli_fetch_array($sql_tahun)) {
                                                echo '<option value="' . $tahun['tahun'] . '">Tahun ' . $tahun['tahun'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <small class="text-muted">Gunakan "Semua Data" untuk prediksi terbaik</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Filter Bulan</label>
                                        <select name="bulan_filter" class="form-select">
                                            <option value="all" selected>Semua Bulan</option>
                                            <option value="Januari">Januari</option>
                                            <option value="Februari">Februari</option>
                                            <option value="Maret">Maret</option>
                                            <option value="April">April</option>
                                            <option value="Mei">Mei</option>
                                            <option value="Juni">Juni</option>
                                            <option value="Juli">Juli</option>
                                            <option value="Agustus">Agustus</option>
                                            <option value="September">September</option>
                                            <option value="Oktober">Oktober</option>
                                            <option value="November">November</option>
                                            <option value="Desember">Desember</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Prediction Settings -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="bx bx-time me-2"></i>
                                        Pengaturan Prediksi
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Periode Prediksi <span class="text-danger">*</span></label>
                                        <select name="periode_prediksi" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Periode --</option>
                                            <option value="7">7 Hari ke depan</option>
                                            <option value="14">14 Hari ke depan</option>
                                            <option value="30" selected>30 Hari ke depan (1 Bulan)</option>
                                            <option value="60">60 Hari ke depan (2 Bulan)</option>
                                            <option value="90">90 Hari ke depan (3 Bulan)</option>
                                            <option value="180">180 Hari ke depan (6 Bulan)</option>
                                            <option value="custom">Custom Periode</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Custom Periode (Hari)</label>
                                        <input type="number" name="custom_periode" class="form-control" 
                                               min="1" max="365" placeholder="Masukkan jumlah hari" disabled>
                                        <small class="text-muted">Maksimal 365 hari (1 tahun)</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Method Selection -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="bx bx-data me-2"></i>
                                        Metode Data Training
                                    </h6>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Sumber Data Training <span class="text-danger">*</span></label>
                                        <select name="prediction_method" class="form-select" required>
                                            <option value="full_data" selected>Semua Data Historis (Rekomendasi)</option>
                                            <option value="yearly_data">Data 1 Tahun Terakhir</option>
                                            <option value="recent_data">Data 6 Bulan Terakhir</option>
                                        </select>
                                        <small class="text-muted">Data lebih banyak = prediksi lebih stabil</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Method Selection -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="bx bx-selection me-2"></i>
                                        Pemilihan Metode Prediksi
                                    </h6>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Metode Prediksi <span class="text-danger">*</span></label>
                                        <select name="metode_prediksi" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Metode --</option>
                                            <option value="auto">Auto (Pilih Terbaik Berdasarkan MAPE)</option>
                                            <option value="ses">Single Exponential Smoothing (SES)</option>
                                            <option value="des">Double Exponential Smoothing (DES)</option>
                                            <option value="both">Kedua Metode (SES + DES)</option>
                                        </select>
                                        <small class="text-muted">Auto akan menjalankan kedua metode dan memilih yang terbaik</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Initial Value Method -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="bx bx-math me-2"></i>
                                        Metode Nilai Awal
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Initial Value Method</label>
                                        <select name="initial_method" class="form-select">
                                            <option value="average" selected>Average (Rata-rata)</option>
                                            <option value="first">First Value (Nilai Pertama)</option>
                                            <option value="median">Median</option>
                                            <option value="regression">Linear Regression</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Auto Optimize Parameters</label>
                                        <select name="auto_optimize" class="form-select">
                                            <option value="true" selected>Ya (Rekomendasi)</option>
                                            <option value="false">Tidak, Gunakan Manual</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- SES Parameters -->
                            <div class="row mb-4" id="ses-params">
                                <div class="col-12">
                                    <h6 class="text-info mb-3">
                                        <i class="bx bx-line-chart me-2"></i>
                                        Parameter SES (Opsional - Digunakan jika Auto Optimize = Tidak)
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Alpha SES (α)</label>
                                        <select name="ses_alpha" class="form-select">
                                            <option value="0.1">0.1 (Smoothing Tinggi)</option>
                                            <option value="0.3">0.3 (Smoothing Sedang)</option>
                                            <option value="0.5" selected>0.5 (Balanced)</option>
                                            <option value="0.7">0.7 (Responsif)</option>
                                            <option value="0.9">0.9 (Sangat Responsif)</option>
                                            <option value="custom">Custom Value</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Custom Alpha SES</label>
                                        <input type="number" name="ses_custom_alpha" class="form-control" 
                                               min="0.01" max="1" step="0.01" placeholder="0.01 - 1.00" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- DES Parameters -->
                            <div class="row mb-4" id="des-params">
                                <div class="col-12">
                                    <h6 class="text-success mb-3">
                                        <i class="bx bx-trending-up me-2"></i>
                                        Parameter DES (Opsional - Digunakan jika Auto Optimize = Tidak)
                                    </h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Alpha DES (α)</label>
                                        <select name="des_alpha" class="form-select">
                                            <option value="0.1">0.1</option>
                                            <option value="0.3">0.3</option>
                                            <option value="0.5" selected>0.5</option>
                                            <option value="0.7">0.7</option>
                                            <option value="0.9">0.9</option>
                                            <option value="custom">Custom Value</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Beta DES (β)</label>
                                        <select name="des_beta" class="form-select">
                                            <option value="0.1">0.1</option>
                                            <option value="0.3" selected>0.3</option>
                                            <option value="0.5">0.5</option>
                                            <option value="0.7">0.7</option>
                                            <option value="0.9">0.9</option>
                                            <option value="custom">Custom Value</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Custom Values</label>
                                        <input type="number" name="des_custom_alpha" class="form-control mb-2" 
                                               min="0.01" max="1" step="0.01" placeholder="Custom Alpha" disabled>
                                        <input type="number" name="des_custom_beta" class="form-control" 
                                               min="0.01" max="1" step="0.01" placeholder="Custom Beta" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Advanced Settings -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-warning mb-3">
                                        <i class="bx bx-cog me-2"></i>
                                        Pengaturan Output
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Format Output</label>
                                        <select name="output_format" class="form-select">
                                            <option value="comprehensive" selected>Komprehensif (Tabel + Grafik + Analisis)</option>
                                            <option value="chart_focus">Fokus Grafik</option>
                                            <option value="table_focus">Fokus Tabel</option>
                                            <option value="summary">Ringkasan Eksekutif</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Include Confidence Interval</label>
                                        <select name="confidence_interval" class="form-select">
                                            <option value="yes" selected>Ya, Tampilkan Interval Kepercayaan</option>
                                            <option value="no">Tidak, Hanya Point Prediction</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Alert -->
                            <div class="alert alert-info">
                                <h6 class="alert-heading mb-2">
                                    <i class="bx bx-info-circle me-2"></i>
                                    Informasi Prediksi Kunjungan Pasien
                                </h6>
                                <p class="mb-2">
                                    <strong>Mode Auto:</strong> Sistem akan menjalankan SES dan DES, kemudian memilih metode dengan MAPE terkecil untuk prediksi final kunjungan pasien.
                                </p>
                                <p class="mb-2">
                                    <strong>Data Training:</strong> Menggunakan data kunjungan pasien historis untuk pembelajaran pola dan trend kunjungan.
                                </p>
                                <p class="mb-0">
                                    <strong>Aplikasi:</strong> Hasil prediksi dapat digunakan untuk perencanaan SDM, persediaan obat, dan penjadwalan dokter di Puskesmas Banda Sakti.
                                </p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bx bx-health me-2"></i>
                                        Mulai Prediksi Kunjungan
                                    </button>
                                </div>
                                <div class="text-muted">
                                    <small>
                                        <i class="bx bx-time me-1"></i>
                                        Estimasi proses: 3-8 detik
                                    </small>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Info Sidebar -->
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Dataset Overview</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        // Get statistics
                        $stats = mysqli_query($koneksi, "SELECT 
                            COUNT(*) as total_records,
                            COUNT(DISTINCT periode) as total_periode,
                            COUNT(DISTINCT tahun) as total_tahun,
                            MIN(tahun) as tahun_mulai,
                            MAX(tahun) as tahun_akhir,
                            AVG(jumlah_pasien) as avg_pasien,
                            MAX(jumlah_pasien) as max_pasien,
                            MIN(jumlah_pasien) as min_pasien
                        FROM tbl_dataset");
                        $stat = mysqli_fetch_array($stats);
                        ?>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Data:</span>
                            <strong><?= number_format($stat['total_records']) ?> records</strong>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Periode:</span>
                            <strong><?= $stat['tahun_mulai'] ?>-<?= $stat['tahun_akhir'] ?></strong>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Periode:</span>
                            <strong><?= $stat['total_periode'] ?> periode</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Rata-rata Pasien:</span>
                            <strong><?= number_format($stat['avg_pasien'], 1) ?> pasien/hari</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Kunjungan Tertinggi:</span>
                            <strong><?= number_format($stat['max_pasien']) ?> pasien</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Kunjungan Terendah:</span>
                            <strong><?= number_format($stat['min_pasien']) ?> pasien</strong>
                        </div>

                        <hr>

                        <h6 class="mb-3">Rekomendasi Periode Prediksi</h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="bx bx-check text-success me-2"></i>
                                <small><strong>7-30 hari:</strong> Akurasi tinggi, untuk penjadwalan harian</small>
                            </li>
                            <li class="mb-2">
                                <i class="bx bx-check text-warning me-2"></i>
                                <small><strong>30-90 hari:</strong> Akurasi sedang, untuk perencanaan bulanan</small>
                            </li>
                            <li class="mb-0">
                                <i class="bx bx-check text-danger me-2"></i>
                                <small><strong>>90 hari:</strong> Estimasi kasar, untuk strategi jangka panjang</small>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Method Comparison -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Kapan Gunakan Metode?</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="badge bg-primary mb-2">SES</div>
                            <small class="d-block text-muted">• Kunjungan pasien stabil</small>
                            <small class="d-block text-muted">• Tidak ada trend naik/turun</small>
                            <small class="d-block text-muted">• Prediksi jangka pendek</small>
                        </div>
                        <div class="mb-3">
                            <div class="badge bg-success mb-2">DES</div>
                            <small class="d-block text-muted">• Ada trend kunjungan</small>
                            <small class="d-block text-muted">• Puskesmas berkembang/menurun</small>
                            <small class="d-block text-muted">• Prediksi jangka menengah</small>
                        </div>
                        <div>
                            <div class="badge bg-info mb-2">AUTO</div>
                            <small class="d-block text-muted">• Tidak yakin pola kunjungan</small>
                            <small class="d-block text-muted">• Ingin hasil optimal otomatis</small>
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Tips Penggunaan</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="bx bx-bulb text-warning me-2"></i>
                                <small>Gunakan "Auto Optimize" untuk hasil terbaik</small>
                            </li>
                            <li class="mb-2">
                                <i class="bx bx-bulb text-warning me-2"></i>
                                <small>Semakin banyak data training, semakin akurat</small>
                            </li>
                            <li class="mb-0">
                                <i class="bx bx-bulb text-warning me-2"></i>
                                <small>Hasil bisa untuk planning SDM & inventory</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const periodeSelect = document.querySelector('[name="periode_prediksi"]');
    const customPeriodeInput = document.querySelector('[name="custom_periode"]');
    const metodeSelect = document.querySelector('[name="metode_prediksi"]');
    const autoOptimizeSelect = document.querySelector('[name="auto_optimize"]');
    const sesParams = document.getElementById('ses-params');
    const desParams = document.getElementById('des-params');
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    // SES Alpha controls
    const sesAlphaSelect = document.querySelector('[name="ses_alpha"]');
    const sesCustomAlphaInput = document.querySelector('[name="ses_custom_alpha"]');
    
    // DES Alpha/Beta controls
    const desAlphaSelect = document.querySelector('[name="des_alpha"]');
    const desBetaSelect = document.querySelector('[name="des_beta"]');
    const desCustomAlphaInput = document.querySelector('[name="des_custom_alpha"]');
    const desCustomBetaInput = document.querySelector('[name="des_custom_beta"]');
    
    // Handle custom periode
    periodeSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            customPeriodeInput.disabled = false;
            customPeriodeInput.required = true;
            customPeriodeInput.focus();
        } else {
            customPeriodeInput.disabled = true;
            customPeriodeInput.required = false;
            customPeriodeInput.value = '';
        }
    });
    
    // Handle method selection visibility
    metodeSelect.addEventListener('change', function() {
        if (this.value === 'ses') {
            sesParams.style.display = 'flex';
            desParams.style.display = 'none';
        } else if (this.value === 'des') {
            sesParams.style.display = 'none';  
            desParams.style.display = 'flex';
        } else {
            sesParams.style.display = 'flex';
            desParams.style.display = 'flex';
        }
    });
    
    // Handle auto optimize - disable manual params when auto is enabled
    autoOptimizeSelect.addEventListener('change', function() {
        const isAuto = (this.value === 'true');
        
        // Update SES parameters section header
        const sesHeader = sesParams.querySelector('h6');
        const desHeader = desParams.querySelector('h6');
        
        if (isAuto) {
            sesHeader.innerHTML = '<i class="bx bx-line-chart me-2"></i>Parameter SES (Otomatis - Parameter akan dioptimasi oleh sistem)';
            desHeader.innerHTML = '<i class="bx bx-trending-up me-2"></i>Parameter DES (Otomatis - Parameter akan dioptimasi oleh sistem)';
            
            // Disable manual inputs
            sesAlphaSelect.disabled = true;
            sesCustomAlphaInput.disabled = true;
            desAlphaSelect.disabled = true;
            desBetaSelect.disabled = true;
            desCustomAlphaInput.disabled = true;
            desCustomBetaInput.disabled = true;
        } else {
            sesHeader.innerHTML = '<i class="bx bx-line-chart me-2"></i>Parameter SES (Manual - Atur parameter sesuai kebutuhan)';
            desHeader.innerHTML = '<i class="bx bx-trending-up me-2"></i>Parameter DES (Manual - Atur parameter sesuai kebutuhan)';
            
            // Enable manual inputs
            sesAlphaSelect.disabled = false;
            desAlphaSelect.disabled = false;
            desBetaSelect.disabled = false;
            
            // Check if custom is selected
            if (sesAlphaSelect.value === 'custom') {
                sesCustomAlphaInput.disabled = false;
            }
            if (desAlphaSelect.value === 'custom') {
                desCustomAlphaInput.disabled = false;
            }
            if (desBetaSelect.value === 'custom') {
                desCustomBetaInput.disabled = false;
            }
        }
    });
    
    // Handle SES custom alpha
    sesAlphaSelect.addEventListener('change', function() {
        if (this.value === 'custom' && autoOptimizeSelect.value === 'false') {
            sesCustomAlphaInput.disabled = false;
            sesCustomAlphaInput.required = true;
            sesCustomAlphaInput.focus();
        } else {
            sesCustomAlphaInput.disabled = true;
            sesCustomAlphaInput.required = false;
            sesCustomAlphaInput.value = '';
        }
    });
    
    // Handle DES custom alpha
    desAlphaSelect.addEventListener('change', function() {
        if (this.value === 'custom' && autoOptimizeSelect.value === 'false') {
            desCustomAlphaInput.disabled = false;
            desCustomAlphaInput.required = true;
        } else {
            desCustomAlphaInput.disabled = true;
            desCustomAlphaInput.required = false;
            desCustomAlphaInput.value = '';
        }
    });
    
    // Handle DES custom beta
    desBetaSelect.addEventListener('change', function() {
        if (this.value === 'custom' && autoOptimizeSelect.value === 'false') {
            desCustomBetaInput.disabled = false;
            desCustomBetaInput.required = true;
        } else {
            desCustomBetaInput.disabled = true;
            desCustomBetaInput.required = false;
            desCustomBetaInput.value = '';
        }
    });
    
    // Form submission handling
    form.addEventListener('submit', function(e) {
        // Validate custom periode
        if (periodeSelect.value === 'custom') {
            const customValue = parseInt(customPeriodeInput.value);
            if (!customValue || customValue < 1 || customValue > 365) {
                e.preventDefault();
                alert('Custom periode harus antara 1 dan 365 hari!');
                customPeriodeInput.focus();
                return;
            }
        }
        
        // Validate custom SES alpha if needed
        if (sesAlphaSelect.value === 'custom' && autoOptimizeSelect.value === 'false') {
            const customSesAlpha = parseFloat(sesCustomAlphaInput.value);
            if (!customSesAlpha || customSesAlpha < 0.01 || customSesAlpha > 1) {
                e.preventDefault();
                alert('Custom Alpha SES harus antara 0.01 dan 1.00!');
                sesCustomAlphaInput.focus();
                return;
            }
        }
        
        // Validate custom DES parameters if needed
        if (autoOptimizeSelect.value === 'false') {
            if (desAlphaSelect.value === 'custom') {
                const customDesAlpha = parseFloat(desCustomAlphaInput.value);
                if (!customDesAlpha || customDesAlpha < 0.01 || customDesAlpha > 1) {
                    e.preventDefault();
                    alert('Custom Alpha DES harus antara 0.01 dan 1.00!');
                    desCustomAlphaInput.focus();
                    return;
                }
            }
            
            if (desBetaSelect.value === 'custom') {
                const customDesBeta = parseFloat(desCustomBetaInput.value);
                if (!customDesBeta || customDesBeta < 0.01 || customDesBeta > 1) {
                    e.preventDefault();
                    alert('Custom Beta DES harus antara 0.01 dan 1.00!');
                    desCustomBetaInput.focus();
                    return;
                }
            }
        }
        
        // Show loading state
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Memproses Prediksi Kunjungan...';
        submitBtn.disabled = true;
        
        // Validate required fields
        const periodeFilter = document.querySelector('[name="periode_filter"]').value;
        const periode = periodeSelect.value;
        const predictionMethod = document.querySelector('[name="prediction_method"]').value;
        const metode = metodeSelect.value;
        
        if (!periodeFilter || !periode || !predictionMethod || !metode) {
            e.preventDefault();
            submitBtn.innerHTML = '<i class="bx bx-health me-2"></i>Mulai Prediksi Kunjungan';
            submitBtn.disabled = false;
            alert('Silakan lengkapi semua field yang wajib diisi!');
        }
        
        // Show estimated completion time based on data size and method
        if (metode === 'both' || metode === 'auto') {
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Menganalisis kedua metode... (~5-8 detik)';
                }
            }, 2000);
        }
    });
    
    // Initialize form state
    autoOptimizeSelect.dispatchEvent(new Event('change'));
});
</script>

<?php include '../layout/footers.php'; ?>
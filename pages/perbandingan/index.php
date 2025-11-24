<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Algoritma /</span> Perbandingan SES vs DES
        </h4>

        <!-- Algorithm Info Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-dark">
                    <div class="card-body text-white">
                        <div class="d-flex align-items-center">
                            <i class="bx bx-poll display-4 me-4"></i>
                            <div>
                                <h5 class="card-title text-white mb-2">Perbandingan Single vs Double Exponential Smoothing</h5>
                                <p class="mb-0">Analisis komparatif performa kedua metode prediksi kunjungan pasien untuk menentukan metode terbaik</p>
                                <small class="opacity-75">Metrik Evaluasi: MAPE, MAE, dan Visualisasi Perbandingan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comparison Form -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Parameter Perbandingan SES vs DES</h5>
                        <span class="badge bg-label-dark">Comparison Method</span>
                    </div>
                    <div class="card-body">
                        <form action="algoritma.php" method="POST">
                            <!-- Data Selection -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="bx bx-data me-2"></i>
                                        Pengaturan Data
                                    </h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Periode Data <span class="text-danger">*</span></label>
                                        <select name="periode_filter" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Periode --</option>
                                            <option value="all">Semua Data (Optimal)</option>
                                            <?php
                                            $sql_tahun = mysqli_query($koneksi, "SELECT DISTINCT tahun FROM tbl_dataset ORDER BY tahun DESC");
                                            if ($sql_tahun && mysqli_num_rows($sql_tahun) > 0) {
                                                while ($tahun = mysqli_fetch_array($sql_tahun)) {
                                                    echo '<option value="' . $tahun['tahun'] . '">Tahun ' . $tahun['tahun'] . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Bulan Filter</label>
                                        <select name="bulan_filter" class="form-select">
                                            <option value="all">Semua Bulan</option>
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

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Periode Prediksi</label>
                                        <select name="periode_prediksi" class="form-select">
                                            <option value="7">7 Hari ke depan</option>
                                            <option value="14">14 Hari ke depan</option>
                                            <option value="30" selected>30 Hari ke depan</option>
                                            <option value="60">60 Hari ke depan</option>
                                            <option value="90">90 Hari ke depan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- SES Parameters -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="bx bx-line-chart me-2"></i>
                                        Parameter Single Exponential Smoothing (SES)
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Alpha SES (α) <span class="text-danger">*</span></label>
                                        <select name="ses_alpha" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Alpha SES --</option>
                                            <option value="0.1">0.1 (Smoothing Tinggi)</option>
                                            <option value="0.3">0.3 (Smoothing Sedang)</option>
                                            <option value="0.5" selected>0.5 (Balanced)</option>
                                            <option value="0.7">0.7 (Responsif)</option>
                                            <option value="0.9">0.9 (Sangat Responsif)</option>
                                            <option value="custom">Custom Alpha</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Custom Alpha SES</label>
                                        <input type="number" name="ses_custom_alpha" class="form-control" 
                                               min="0.01" max="0.99" step="0.01" placeholder="0.5" disabled>
                                        <small class="text-muted">Aktif jika pilih Custom Alpha</small>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- DES Parameters -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-success mb-3">
                                        <i class="bx bx-trending-up me-2"></i>
                                        Parameter Double Exponential Smoothing (DES)
                                    </h6>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Alpha DES (α) <span class="text-danger">*</span></label>
                                        <select name="des_alpha" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Alpha DES --</option>
                                            <option value="0.1">0.1</option>
                                            <option value="0.3">0.3</option>
                                            <option value="0.5" selected>0.5</option>
                                            <option value="0.7">0.7</option>
                                            <option value="0.9">0.9</option>
                                            <option value="custom">Custom</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Beta DES (β) <span class="text-danger">*</span></label>
                                        <select name="des_beta" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Beta DES --</option>
                                            <option value="0.1">0.1</option>
                                            <option value="0.3" selected>0.3</option>
                                            <option value="0.5">0.5</option>
                                            <option value="0.7">0.7</option>
                                            <option value="0.9">0.9</option>
                                            <option value="custom">Custom</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Custom Alpha DES</label>
                                        <input type="number" name="des_custom_alpha" class="form-control" 
                                               min="0.01" max="0.99" step="0.01" placeholder="0.5" disabled>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Custom Beta DES</label>
                                        <input type="number" name="des_custom_beta" class="form-control" 
                                               min="0.01" max="0.99" step="0.01" placeholder="0.3" disabled>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Advanced Settings -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-info mb-3">
                                        <i class="bx bx-cog me-2"></i>
                                        Pengaturan Lanjutan
                                    </h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Metode Prediksi</label>
                                        <select name="prediction_method" class="form-select">
                                            <option value="full_data" selected>Gunakan Semua Data Historis</option>
                                            <option value="recent_data">Gunakan Data 6 Bulan Terakhir</option>
                                            <option value="yearly_data">Gunakan Data 1 Tahun Terakhir</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Initial Method</label>
                                        <select name="initial_method" class="form-select">
                                            <option value="average" selected>Average Based</option>
                                            <option value="first">First Value</option>
                                            <option value="median">Median Based</option>
                                            <option value="regression">Linear Regression (DES)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Optimasi Otomatis</label>
                                        <select name="auto_optimize" class="form-select">
                                            <option value="false">Manual Parameter</option>
                                            <option value="true">Auto Optimize (Grid Search)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Alert -->
                            <div class="alert alert-info">
                                <h6 class="alert-heading mb-2">
                                    <i class="bx bx-info-circle me-2"></i>
                                    Tentang Perbandingan SES vs DES untuk Prediksi Kunjungan Pasien
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Single Exponential Smoothing (SES):</strong></p>
                                        <p class="mb-2">• Cocok untuk data kunjungan stabil tanpa trend<br>• Formula: S<sub>t</sub> = α × X<sub>t</sub> + (1-α) × S<sub>t-1</sub><br>• Parameter: Alpha (α) - Level smoothing</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Double Exponential Smoothing (DES):</strong></p>
                                        <p class="mb-2">• Cocok untuk data kunjungan dengan trend linier<br>• Formula: L<sub>t</sub>, T<sub>t</sub> terpisah<br>• Parameter: Alpha (α) dan Beta (β) - Level & trend</p>
                                    </div>
                                </div>
                                <p class="mb-0"><strong>Tujuan Perbandingan:</strong> Menentukan metode mana yang memberikan prediksi lebih akurat untuk data kunjungan pasien puskesmas berdasarkan MAPE.</p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="submit" class="btn btn-dark btn-lg">
                                        <i class="bx bx-poll me-2"></i>
                                        Jalankan Perbandingan
                                    </button>
                                </div>
                                <div class="text-muted">
                                    <small>
                                        <i class="bx bx-time me-1"></i>
                                        Estimasi proses: 3-5 detik
                                    </small>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dataset Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-data text-info me-2"></i>
                            Informasi Dataset
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php
                        // Get statistics
                        $stats = mysqli_query($koneksi, "SELECT 
                            COUNT(*) as total_records,
                            COUNT(DISTINCT tahun) as total_tahun,
                            AVG(jumlah_pasien) as avg_pasien,
                            MIN(jumlah_pasien) as min_pasien,
                            MAX(jumlah_pasien) as max_pasien,
                            SUM(jumlah_pasien) as total_pasien
                        FROM tbl_dataset");
                        
                        if ($stats && mysqli_num_rows($stats) > 0) {
                            $stat = mysqli_fetch_array($stats);
                        } else {
                            $stat = [
                                'total_records' => 0, 'total_tahun' => 0,
                                'avg_pasien' => 0, 'min_pasien' => 0, 'max_pasien' => 0, 'total_pasien' => 0
                            ];
                        }
                        ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">Data Kunjungan Pasien</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Total Records:</span>
                                    <strong><?= number_format($stat['total_records']) ?></strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Periode Data:</span>
                                    <strong><?= $stat['total_tahun'] ?> Tahun</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Total Kunjungan:</span>
                                    <strong><?= number_format($stat['total_pasien']) ?> pasien</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Rata-rata/Hari:</span>
                                    <strong><?= number_format($stat['avg_pasien'], 0) ?> pasien</strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-success mb-3">Range Kunjungan</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Minimum:</span>
                                    <strong><?= number_format($stat['min_pasien']) ?> pasien</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Maksimum:</span>
                                    <strong><?= number_format($stat['max_pasien']) ?> pasien</strong>
                                </div>
                                <div class="alert alert-info">
                                    <small>
                                        <i class="bx bx-info-circle me-1"></i>
                                        <strong>Perbandingan akan menganalisis:</strong> Akurasi kedua metode dengan metrik MAPE dan MAE
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comparison Info -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-line-chart text-primary me-2"></i>
                            SES - Kelebihan
                        </h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-1"><i class="bx bx-check text-success me-2"></i><small>Sederhana dan cepat</small></li>
                            <li class="mb-1"><i class="bx bx-check text-success me-2"></i><small>Cocok data kunjungan stabil</small></li>
                            <li class="mb-1"><i class="bx bx-check text-success me-2"></i><small>Satu parameter (α)</small></li>
                            <li class="mb-1"><i class="bx bx-check text-success me-2"></i><small>Prediksi konstan</small></li>
                            <li class="mb-0"><i class="bx bx-check text-success me-2"></i><small>Ideal untuk puskesmas stabil</small></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-trending-up text-success me-2"></i>
                            DES - Kelebihan
                        </h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-1"><i class="bx bx-check text-success me-2"></i><small>Menangani trend kunjungan</small></li>
                            <li class="mb-1"><i class="bx bx-check text-success me-2"></i><small>Prediksi mengikuti trend</small></li>
                            <li class="mb-1"><i class="bx bx-check text-success me-2"></i><small>Dua parameter (α, β)</small></li>
                            <li class="mb-1"><i class="bx bx-check text-success me-2"></i><small>Akurat untuk data trending</small></li>
                            <li class="mb-0"><i class="bx bx-check text-success me-2"></i><small>Cocok puskesmas berkembang</small></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-poll text-info me-2"></i>
                            Metrik Perbandingan
                        </h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-1"><i class="bx bx-calculator text-info me-2"></i><small>MAPE (Mean Absolute Percentage Error)</small></li>
                            <li class="mb-1"><i class="bx bx-calculator text-info me-2"></i><small>MAE (Mean Absolute Error)</small></li>
                            <li class="mb-1"><i class="bx bx-line-chart text-info me-2"></i><small>Visualisasi Grafik Perbandingan</small></li>
                            <li class="mb-1"><i class="bx bx-award text-info me-2"></i><small>Rekomendasi Metode Terbaik</small></li>
                            <li class="mb-0"><i class="bx bx-target text-info me-2"></i><small>Analisis Akurasi Prediksi</small></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- When to Use Guide -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-question-mark text-warning me-2"></i>
                            Kapan Menggunakan SES vs DES untuk Prediksi Pasien?
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="alert alert-primary">
                                    <h6 class="text-primary">Gunakan SES jika:</h6>
                                    <ul class="mb-0">
                                        <li>Data kunjungan pasien relatif stabil</li>
                                        <li>Tidak ada trend naik/turun yang jelas</li>
                                        <li>Puskesmas dengan pola kunjungan tetap</li>
                                        <li>Membutuhkan prediksi sederhana dan cepat</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-success">
                                    <h6 class="text-success">Gunakan DES jika:</h6>
                                    <ul class="mb-0">
                                        <li>Data kunjungan menunjukkan trend naik/turun</li>
                                        <li>Puskesmas sedang berkembang/ekspansi</li>
                                        <li>Ada perubahan demografis wilayah</li>
                                        <li>Membutuhkan prediksi trend masa depan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle custom inputs for SES
    const sesAlphaSelect = document.querySelector('[name="ses_alpha"]');
    const sesCustomAlphaInput = document.querySelector('[name="ses_custom_alpha"]');
    
    // Handle custom inputs for DES
    const desAlphaSelect = document.querySelector('[name="des_alpha"]');
    const desBetaSelect = document.querySelector('[name="des_beta"]');
    const desCustomAlphaInput = document.querySelector('[name="des_custom_alpha"]');
    const desCustomBetaInput = document.querySelector('[name="des_custom_beta"]');
    
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    // SES Alpha custom handling
    sesAlphaSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            sesCustomAlphaInput.disabled = false;
            sesCustomAlphaInput.required = true;
            sesCustomAlphaInput.focus();
            sesCustomAlphaInput.style.borderColor = '#007bff';
        } else {
            sesCustomAlphaInput.disabled = true;
            sesCustomAlphaInput.required = false;
            sesCustomAlphaInput.value = '';
            sesCustomAlphaInput.style.borderColor = '';
        }
    });
    
    // DES Alpha custom handling
    desAlphaSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            desCustomAlphaInput.disabled = false;
            desCustomAlphaInput.required = true;
            desCustomAlphaInput.focus();
            desCustomAlphaInput.style.borderColor = '#28a745';
        } else {
            desCustomAlphaInput.disabled = true;
            desCustomAlphaInput.required = false;
            desCustomAlphaInput.value = '';
            desCustomAlphaInput.style.borderColor = '';
        }
    });
    
    // DES Beta custom handling
    desBetaSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            desCustomBetaInput.disabled = false;
            desCustomBetaInput.required = true;
            desCustomBetaInput.focus();
            desCustomBetaInput.style.borderColor = '#28a745';
        } else {
            desCustomBetaInput.disabled = true;
            desCustomBetaInput.required = false;
            desCustomBetaInput.value = '';
            desCustomBetaInput.style.borderColor = '';
        }
    });
    
    // Real-time validation
    [sesCustomAlphaInput, desCustomAlphaInput, desCustomBetaInput].forEach(input => {
        input.addEventListener('input', function() {
            const value = parseFloat(this.value);
            if (value && (value <= 0 || value >= 1)) {
                this.style.borderColor = '#dc3545';
                this.style.backgroundColor = '#fff5f5';
            } else if (value) {
                this.style.borderColor = '#28a745';
                this.style.backgroundColor = '#f8fff8';
            } else {
                this.style.borderColor = '';
                this.style.backgroundColor = '';
            }
        });
    });
    
    // Form submission handling
    form.addEventListener('submit', function(e) {
        // Validate SES custom alpha
        if (sesAlphaSelect.value === 'custom') {
            const customValue = parseFloat(sesCustomAlphaInput.value);
            if (!customValue || customValue <= 0 || customValue >= 1) {
                e.preventDefault();
                alert('Custom Alpha SES harus antara 0.01 dan 0.99!');
                sesCustomAlphaInput.focus();
                return;
            }
        }
        
        // Validate DES custom alpha
        if (desAlphaSelect.value === 'custom') {
            const customValue = parseFloat(desCustomAlphaInput.value);
            if (!customValue || customValue <= 0 || customValue >= 1) {
                e.preventDefault();
                alert('Custom Alpha DES harus antara 0.01 dan 0.99!');
                desCustomAlphaInput.focus();
                return;
            }
        }
        
        // Validate DES custom beta
        if (desBetaSelect.value === 'custom') {
            const customValue = parseFloat(desCustomBetaInput.value);
            if (!customValue || customValue <= 0 || customValue >= 1) {
                e.preventDefault();
                alert('Custom Beta DES harus antara 0.01 dan 0.99!');
                desCustomBetaInput.focus();
                return;
            }
        }
        
        // Validate required fields
        const periodeFilter = document.querySelector('[name="periode_filter"]').value;
        const sesAlpha = sesAlphaSelect.value;
        const desAlpha = desAlphaSelect.value;
        const desBeta = desBetaSelect.value;
        
        if (!periodeFilter || !sesAlpha || !desAlpha || !desBeta) {
            e.preventDefault();
            alert('Silakan lengkapi semua field yang wajib diisi!');
            return;
        }
        
        // Show loading state
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Memproses Perbandingan...';
        submitBtn.disabled = true;
        
        // Reset button after 15 seconds if form doesn't submit properly
        setTimeout(function() {
            if (submitBtn.disabled) {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        }, 15000);
    });
    
    // Add hover effects to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transition = 'transform 0.2s ease-in-out';
            this.style.transform = 'translateY(-2px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

<style>
.card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.form-select:focus,
.form-control:focus {
    border-color: #495057;
    box-shadow: 0 0 0 0.2rem rgba(73, 80, 87, 0.25);
}

.btn-dark {
    background: linear-gradient(135deg, #495057 0%, #343a40 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-dark:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(73, 80, 87, 0.4);
}

.alert-info {
    background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
    border: 1px solid #90caf9;
}

.alert-primary {
    background: linear-gradient(135deg, #cce7ff 0%, #e6f3ff 100%);
    border: 1px solid #007bff;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border: 1px solid #28a745;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
}

.text-primary { color: #007bff !important; }
.text-success { color: #28a745 !important; }
.text-info { color: #17a2b8 !important; }
.text-warning { color: #ffc107 !important; }

.bg-dark {
    background: linear-gradient(135deg, #495057 0%, #343a40 100%) !important;
}
</style>

<?php include '../layout/footers.php'; ?>
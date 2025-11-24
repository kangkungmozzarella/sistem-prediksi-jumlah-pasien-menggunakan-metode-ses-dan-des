<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Algoritma /</span> Double Exponential Smoothing
        </h4>

        <!-- Algorithm Info Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-success">
                    <div class="card-body text-white">
                        <div class="d-flex align-items-center">
                            <i class="bx bx-trending-up display-4 me-4"></i>
                            <div>
                                <h5 class="card-title text-white mb-2">Double Exponential Smoothing (DES)</h5>
                                <p class="mb-0">Prediksi kunjungan pasien menggunakan metode Holt's Linear Trend untuk data dengan pola trend</p>
                                <small class="opacity-75">Metrik Evaluasi: Mean Absolute Percentage Error (MAPE)</small>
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
                        <h5 class="mb-0">Parameter Double Exponential Smoothing</h5>
                        <span class="badge bg-label-success">DES Method</span>
                    </div>
                    <div class="card-body">
                        <form action="algoritma.php" method="POST">
                            <div class="row">
                                <div class="col-md-6">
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
                                        <small class="text-muted">Pilih rentang data untuk analisis</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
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
                                        <small class="text-muted">Filter berdasarkan bulan tertentu (opsional)</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Alpha (α) - Level Smoothing <span class="text-danger">*</span></label>
                                        <select name="alpha" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Alpha --</option>
                                            <option value="0.1">0.1 (Smoothing Tinggi)</option>
                                            <option value="0.2">0.2 (Smoothing Sedang-Tinggi)</option>
                                            <option value="0.3">0.3 (Smoothing Sedang)</option>
                                            <option value="0.4">0.4 (Balanced)</option>
                                            <option value="0.5">0.5 (Balanced)</option>
                                            <option value="0.6">0.6 (Responsif Sedang)</option>
                                            <option value="0.7">0.7 (Responsif)</option>
                                            <option value="0.8">0.8 (Sangat Responsif)</option>
                                            <option value="0.9">0.9 (Sangat Responsif)</option>
                                            <option value="custom">Custom Alpha</option>
                                        </select>
                                        <small class="text-muted">Parameter smoothing untuk level (0 < α < 1)</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Beta (β) - Trend Smoothing <span class="text-danger">*</span></label>
                                        <select name="beta" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Beta --</option>
                                            <option value="0.1">0.1 (Trend Smooth)</option>
                                            <option value="0.2">0.2 (Trend Smooth-Sedang)</option>
                                            <option value="0.3">0.3 (Trend Sedang)</option>
                                            <option value="0.4">0.4 (Trend Balanced)</option>
                                            <option value="0.5">0.5 (Trend Balanced)</option>
                                            <option value="0.6">0.6 (Trend Responsif)</option>
                                            <option value="0.7">0.7 (Trend Responsif)</option>
                                            <option value="0.8">0.8 (Trend Sangat Responsif)</option>
                                            <option value="0.9">0.9 (Trend Sangat Responsif)</option>
                                            <option value="custom">Custom Beta</option>
                                        </select>
                                        <small class="text-muted">Parameter smoothing untuk trend (0 < β < 1)</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Custom Alpha Value</label>
                                        <input type="number" name="custom_alpha" class="form-control" 
                                               min="0.01" max="0.99" step="0.01" placeholder="0.3" disabled>
                                        <small class="text-muted">Aktif jika pilih Custom Alpha</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Custom Beta Value</label>
                                        <input type="number" name="custom_beta" class="form-control" 
                                               min="0.01" max="0.99" step="0.01" placeholder="0.3" disabled>
                                        <small class="text-muted">Aktif jika pilih Custom Beta</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Periode Prediksi</label>
                                        <select name="periode_prediksi" class="form-select">
                                            <option value="7">7 Hari ke depan</option>
                                            <option value="14">14 Hari ke depan</option>
                                            <option value="30" selected>30 Hari ke depan</option>
                                            <option value="60">60 Hari ke depan</option>
                                            <option value="90">90 Hari ke depan</option>
                                        </select>
                                        <small class="text-muted">Jangka waktu prediksi kunjungan pasien</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Metode Prediksi</label>
                                        <select name="prediction_method" class="form-select">
                                            <option value="full_data" selected>Gunakan Semua Data Historis</option>
                                            <option value="recent_data">Gunakan Data 6 Bulan Terakhir</option>
                                            <option value="yearly_data">Gunakan Data 1 Tahun Terakhir</option>
                                        </select>
                                        <small class="text-muted">Metode penggunaan data untuk prediksi</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Initial Method</label>
                                        <select name="initial_method" class="form-select">
                                            <option value="simple">Simple (L₀=X₁, T₀=X₂-X₁)</option>
                                            <option value="average" selected>Average Based</option>
                                            <option value="regression">Linear Regression</option>
                                        </select>
                                        <small class="text-muted">Metode penentuan nilai initial L₀ dan T₀</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Metrik Evaluasi</label>
                                        <input type="text" class="form-control" value="MAPE (Mean Absolute Percentage Error)" readonly>
                                        <input type="hidden" name="evaluation_metrics" value="mape">
                                        <small class="text-muted">Metrik standar untuk evaluasi akurasi prediksi</small>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="alert alert-success">
                                    <h6 class="alert-heading mb-2">
                                        <i class="bx bx-info-circle me-2"></i>
                                        Tentang Double Exponential Smoothing (Holt's Method)
                                    </h6>
                                    <p class="mb-2"><strong>Formula DES:</strong></p>
                                    <p class="mb-2">
                                        L<sub>t</sub> = α × X<sub>t</sub> + (1-α) × (L<sub>t-1</sub> + T<sub>t-1</sub>)<br>
                                        T<sub>t</sub> = β × (L<sub>t</sub> - L<sub>t-1</sub>) + (1-β) × T<sub>t-1</sub><br>
                                        F<sub>t+h</sub> = L<sub>t</sub> + h × T<sub>t</sub>
                                    </p>
                                    <p class="mb-2"><strong>Keterangan:</strong> L<sub>t</sub> = level, T<sub>t</sub> = trend, X<sub>t</sub> = jumlah pasien aktual, h = periode ke depan</p>
                                    <p class="mb-0"><strong>Cocok untuk:</strong> Data kunjungan pasien dengan trend linier yang jelas (naik/turun konsisten)</p>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bx bx-trending-up me-2"></i>
                                        Jalankan Prediksi DES
                                    </button>
                                </div>
                                <div class="text-muted">
                                    <small>
                                        <i class="bx bx-time me-1"></i>
                                        Estimasi proses: 2-3 detik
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
                            COUNT(DISTINCT tahun) as total_tahun,
                            COUNT(DISTINCT bulan) as total_bulan,
                            AVG(jumlah_pasien) as avg_pasien,
                            MIN(jumlah_pasien) as min_pasien,
                            MAX(jumlah_pasien) as max_pasien,
                            SUM(jumlah_pasien) as total_pasien
                        FROM tbl_dataset");
                        
                        if ($stats && mysqli_num_rows($stats) > 0) {
                            $stat = mysqli_fetch_array($stats);
                        } else {
                            $stat = [
                                'total_records' => 0, 'total_tahun' => 0, 'total_bulan' => 0,
                                'avg_pasien' => 0, 'min_pasien' => 0, 'max_pasien' => 0, 'total_pasien' => 0
                            ];
                        }
                        ?>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Records:</span>
                            <strong><?= number_format($stat['total_records']) ?></strong>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Periode Data:</span>
                            <strong><?= $stat['total_tahun'] ?> Tahun</strong>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Kunjungan:</span>
                            <strong><?= number_format($stat['total_pasien']) ?> pasien</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Rata-rata/Hari:</span>
                            <strong><?= number_format($stat['avg_pasien'], 0) ?> pasien</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Range Kunjungan:</span>
                            <strong><?= number_format($stat['min_pasien']) ?> - <?= number_format($stat['max_pasien']) ?></strong>
                        </div>

                        <hr>

                        <h6 class="mb-3">Parameter DES</h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="bx bx-info-circle text-success me-2"></i>
                                <small><strong>Alpha (α):</strong> Mengontrol smoothing level data</small>
                            </li>
                            <li class="mb-2">
                                <i class="bx bx-info-circle text-success me-2"></i>
                                <small><strong>Beta (β):</strong> Mengontrol smoothing trend</small>
                            </li>
                            <li class="mb-0">
                                <i class="bx bx-info-circle text-success me-2"></i>
                                <small><strong>Kombinasi:</strong> α tinggi + β rendah = responsif level, stabil trend</small>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Method Comparison -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">DES vs SES untuk Prediksi Pasien</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="text-center">
                                    <div class="badge bg-primary mb-2">SES</div>
                                    <small class="d-block text-muted">Data Stabil</small>
                                    <small class="d-block text-muted">Tanpa Trend</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <div class="badge bg-success mb-2">DES</div>
                                    <small class="d-block text-muted">Data dengan Trend</small>
                                    <small class="d-block text-muted">Perubahan Konsisten</small>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">
                            <strong>Kapan menggunakan DES:</strong> Ketika data kunjungan pasien menunjukkan pola trend naik/turun yang konsisten (misal: peningkatan kunjungan setiap bulan).
                        </small>
                    </div>
                </div>

                <!-- Current Status -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Status Dataset</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $latest_data = mysqli_query($koneksi, "SELECT tanggal_lengkap, jumlah_pasien FROM tbl_dataset ORDER BY tanggal_lengkap DESC LIMIT 1");
                        if ($latest_data && mysqli_num_rows($latest_data) > 0) {
                            $latest = mysqli_fetch_array($latest_data);
                            $last_date = $latest['tanggal_lengkap'];
                            $last_patients = $latest['jumlah_pasien'];
                        } else {
                            $last_date = 'N/A';
                            $last_patients = 0;
                        }
                        ?>
                        
                        <div class="mb-3">
                            <span class="text-muted d-block">Data Terbaru:</span>
                            <strong><?= htmlspecialchars($last_date) ?></strong>
                        </div>
                        
                        <div class="mb-3">
                            <span class="text-muted d-block">Kunjungan Terakhir:</span>
                            <strong class="text-success"><?= number_format($last_patients) ?> pasien</strong>
                        </div>

                        <div class="alert alert-info">
                            <small>
                                <i class="bx bx-info-circle me-1"></i>
                                <strong>Tips:</strong> DES akan menghitung trend dari data historis untuk prediksi yang lebih akurat
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Optimization Info -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Kelebihan DES untuk Prediksi Pasien</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="bx bx-check text-success me-2"></i>
                                <small>Menangani data dengan trend linier</small>
                            </li>
                            <li class="mb-2">
                                <i class="bx bx-check text-success me-2"></i>
                                <small>Prediksi jangka menengah lebih akurat</small>
                            </li>
                            <li class="mb-2">
                                <i class="bx bx-check text-success me-2"></i>
                                <small>Cocok untuk puskesmas yang berkembang</small>
                            </li>
                            <li class="mb-2">
                                <i class="bx bx-check text-success me-2"></i>
                                <small>MAPE < 15% = Model sangat baik untuk DES</small>
                            </li>
                            <li class="mb-0">
                                <i class="bx bx-check text-success me-2"></i>
                                <small>Dapat mendeteksi pola kenaikan/penurunan</small>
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
    const alphaSelect = document.querySelector('[name="alpha"]');
    const betaSelect = document.querySelector('[name="beta"]');
    const customAlphaInput = document.querySelector('[name="custom_alpha"]');
    const customBetaInput = document.querySelector('[name="custom_beta"]');
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    // Handle custom alpha input
    alphaSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            customAlphaInput.disabled = false;
            customAlphaInput.required = true;
            customAlphaInput.focus();
            customAlphaInput.style.borderColor = '#28a745';
        } else {
            customAlphaInput.disabled = true;
            customAlphaInput.required = false;
            customAlphaInput.value = '';
            customAlphaInput.style.borderColor = '';
        }
    });
    
    // Handle custom beta input
    betaSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            customBetaInput.disabled = false;
            customBetaInput.required = true;
            customBetaInput.focus();
            customBetaInput.style.borderColor = '#28a745';
        } else {
            customBetaInput.disabled = true;
            customBetaInput.required = false;
            customBetaInput.value = '';
            customBetaInput.style.borderColor = '';
        }
    });
    
    // Real-time validation for custom alpha
    customAlphaInput.addEventListener('input', function() {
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
    
    // Real-time validation for custom beta
    customBetaInput.addEventListener('input', function() {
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
    
    // Form submission handling
    form.addEventListener('submit', function(e) {
        // Validate custom alpha if selected
        if (alphaSelect.value === 'custom') {
            const customValue = parseFloat(customAlphaInput.value);
            if (!customValue || customValue <= 0 || customValue >= 1) {
                e.preventDefault();
                alert('Custom Alpha harus antara 0.01 dan 0.99!');
                customAlphaInput.focus();
                return;
            }
        }
        
        // Validate custom beta if selected
        if (betaSelect.value === 'custom') {
            const customValue = parseFloat(customBetaInput.value);
            if (!customValue || customValue <= 0 || customValue >= 1) {
                e.preventDefault();
                alert('Custom Beta harus antara 0.01 dan 0.99!');
                customBetaInput.focus();
                return;
            }
        }
        
        // Validate required fields
        const periodeFilter = document.querySelector('[name="periode_filter"]').value;
        const alpha = alphaSelect.value;
        const beta = betaSelect.value;
        
        if (!periodeFilter || !alpha || !beta) {
            e.preventDefault();
            alert('Silakan lengkapi semua field yang wajib diisi!');
            return;
        }
        
        // Show loading state
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Memproses Algoritma DES...';
        submitBtn.disabled = true;
        
        // Reset button after 10 seconds if form doesn't submit properly
        setTimeout(function() {
            if (submitBtn.disabled) {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        }, 10000);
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
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border: 1px solid #b8dacc;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
}
</style>

<?php include '../layout/footers.php'; ?>
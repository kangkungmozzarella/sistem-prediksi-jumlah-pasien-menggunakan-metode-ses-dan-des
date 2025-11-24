<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<?php
// Tangkap parameter dari form
$periode_filter = $_POST['periode_filter'] ?? 'all';
$bulan_filter = $_POST['bulan_filter'] ?? 'all';
$alpha_selection = $_POST['alpha'] ?? '0.3';
$beta_selection = $_POST['beta'] ?? '0.3';
$custom_alpha = $_POST['custom_alpha'] ?? null;
$custom_beta = $_POST['custom_beta'] ?? null;
$periode_prediksi = (int)($_POST['periode_prediksi'] ?? 30);
$prediction_method = $_POST['prediction_method'] ?? 'full_data';
$initial_method = $_POST['initial_method'] ?? 'average';

// Tentukan nilai alpha dan beta
$alpha = ($alpha_selection === 'custom' && $custom_alpha) ? (float)$custom_alpha : (float)$alpha_selection;
$beta = ($beta_selection === 'custom' && $custom_beta) ? (float)$custom_beta : (float)$beta_selection;

// Function untuk Double Exponential Smoothing (Holt's Linear Trend)
function doubleExponentialSmoothing($data, $alpha, $beta, $initial_method = 'average') {
    $n = count($data);
    if ($n < 2) return array('level' => array(), 'trend' => array(), 'forecast' => array());
    
    $level = array();
    $trend = array();
    $forecast = array();
    
    // Inisialisasi L0 dan T0 berdasarkan metode yang dipilih
    switch ($initial_method) {
        case 'simple':
            $level[0] = $data[0];
            $trend[0] = $data[1] - $data[0];
            break;
        case 'regression':
            // Linear regression untuk trend awal
            if ($n >= 3) {
                $sum_x = 0; $sum_y = 0; $sum_xy = 0; $sum_x2 = 0;
                $initial_count = min(4, $n);
                for ($i = 0; $i < $initial_count; $i++) {
                    $sum_x += $i;
                    $sum_y += $data[$i];
                    $sum_xy += $i * $data[$i];
                    $sum_x2 += $i * $i;
                }
                $trend[0] = ($initial_count * $sum_xy - $sum_x * $sum_y) / ($initial_count * $sum_x2 - $sum_x * $sum_x);
                $level[0] = ($sum_y - $trend[0] * $sum_x) / $initial_count;
            } else {
                $level[0] = $data[0];
                $trend[0] = $data[1] - $data[0];
            }
            break;
        case 'average':
        default:
            // Rata-rata untuk level, perbedaan rata-rata untuk trend
            $initial_count = min(3, $n);
            $sum = 0;
            for ($i = 0; $i < $initial_count; $i++) {
                $sum += $data[$i];
            }
            $level[0] = $sum / $initial_count;
            
            if ($n >= 2) {
                $trend[0] = ($data[1] - $data[0]);
            } else {
                $trend[0] = 0;
            }
            break;
    }
    
    // Forecast untuk periode 1
    $forecast[0] = $level[0] + $trend[0];
    
    // Hitung Double Exponential Smoothing
    for ($t = 1; $t < $n; $t++) {
        // Update level: Lt = α * Xt + (1-α) * (Lt-1 + Tt-1)
        $level[$t] = $alpha * $data[$t] + (1 - $alpha) * ($level[$t-1] + $trend[$t-1]);
        
        // Update trend: Tt = β * (Lt - Lt-1) + (1-β) * Tt-1
        $trend[$t] = $beta * ($level[$t] - $level[$t-1]) + (1 - $beta) * $trend[$t-1];
        
        // Forecast: Ft+1 = Lt + Tt
        $forecast[$t] = $level[$t] + $trend[$t];
    }
    
    return array(
        'level' => $level,
        'trend' => $trend,
        'forecast' => $forecast
    );
}

// Function untuk prediksi masa depan DES
function forecastDES($level, $trend, $periods) {
    if (empty($level) || empty($trend)) return array();
    
    $last_level = end($level);
    $last_trend = end($trend);
    $forecasts = array();
    
    // Prediksi: Ft+h = Lt + h * Tt
    for ($h = 1; $h <= $periods; $h++) {
        $forecasts[] = max(0, round($last_level + ($h * $last_trend))); // Round dan pastikan tidak negatif untuk jumlah pasien
    }
    
    return $forecasts;
}

// Function untuk menghitung MAPE
function calculateMAPE($actual, $predicted) {
    $n = count($actual);
    if ($n == 0) return 0;
    
    $total_ape = 0;
    $valid_count = 0;
    
    for ($i = 0; $i < $n; $i++) {
        if ($actual[$i] != 0) {
            $ape = abs(($actual[$i] - $predicted[$i]) / $actual[$i]) * 100;
            $total_ape += $ape;
            $valid_count++;
        }
    }
    
    return $valid_count > 0 ? $total_ape / $valid_count : 0;
}

// Function untuk menghitung MAE
function calculateMAE($actual, $predicted) {
    $n = count($actual);
    if ($n == 0) return 0;
    
    $total_error = 0;
    for ($i = 0; $i < $n; $i++) {
        $total_error += abs($actual[$i] - $predicted[$i]);
    }
    
    return $total_error / $n;
}

// Ambil data sesuai filter
$where_clause = "1=1";

// Filter periode data
if ($periode_filter != 'all') {
    $where_clause .= " AND tahun = " . (int)$periode_filter;
}

// Filter bulan
if ($bulan_filter != 'all') {
    $where_clause .= " AND bulan = '" . mysqli_real_escape_string($koneksi, $bulan_filter) . "'";
}

// Filter data berdasarkan metode prediksi
switch ($prediction_method) {
    case 'recent_data':
        // 6 bulan terakhir
        $six_months_ago = date('Y-m-d', strtotime('-6 months'));
        $where_clause .= " AND tanggal_lengkap >= '$six_months_ago'";
        break;
    case 'yearly_data':
        // 1 tahun terakhir
        $one_year_ago = date('Y-m-d', strtotime('-1 year'));
        $where_clause .= " AND tanggal_lengkap >= '$one_year_ago'";
        break;
    // 'full_data' tidak perlu filter tambahan
}

$sql = "SELECT * FROM tbl_dataset WHERE $where_clause ORDER BY tanggal_lengkap ASC";

$result = mysqli_query($koneksi, $sql);
if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}

$dataset = array();
while ($row = mysqli_fetch_array($result)) {
    $dataset[] = $row;
}

// Validasi data
if (empty($dataset)) {
    echo '<div class="alert alert-danger">Tidak ada data yang sesuai dengan filter yang dipilih!</div>';
    include '../layout/footers.php';
    exit;
}

// Ambil data jumlah pasien
$time_series_data = array();
$labels = array();

foreach ($dataset as $row) {
    $time_series_data[] = (int)$row['jumlah_pasien'];
    $labels[] = $row['tanggal_lengkap'] . ' (' . $row['periode'] . ')';
}

// Hitung DES
$des_result = doubleExponentialSmoothing($time_series_data, $alpha, $beta, $initial_method);
$level_values = $des_result['level'];
$trend_values = $des_result['trend'];
$forecast_values = $des_result['forecast'];

// Prediksi masa depan
$future_forecasts = forecastDES($level_values, $trend_values, $periode_prediksi);

// Hitung metrik evaluasi
$actual_for_evaluation = array_slice($time_series_data, 1);
$forecast_for_evaluation = array_slice($forecast_values, 0, count($actual_for_evaluation));
$mape = calculateMAPE($actual_for_evaluation, $forecast_for_evaluation);
$mae = calculateMAE($actual_for_evaluation, $forecast_for_evaluation);

// Generate future labels
$future_labels = array();
$last_date = end($dataset)['tanggal_lengkap'];
for ($i = 1; $i <= $periode_prediksi; $i++) {
    $future_date = date('Y-m-d', strtotime($last_date . " +$i days"));
    $future_labels[] = $future_date . " (Prediksi +$i hari)";
}

// Informasi filter
$periode_name = ($periode_filter == 'all') ? 'Semua Periode' : "Tahun $periode_filter";
$bulan_name = ($bulan_filter == 'all') ? 'Semua Bulan' : $bulan_filter;
$method_name = [
    'full_data' => 'Semua Data Historis',
    'recent_data' => 'Data 6 Bulan Terakhir', 
    'yearly_data' => 'Data 1 Tahun Terakhir'
][$prediction_method];
?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Algoritma /</span> Hasil Double Exponential Smoothing
        </h4>

        <!-- Parameter Info -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-success">
                    <div class="card-body text-white">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="text-white mb-2">Hasil DES: Prediksi Kunjungan Pasien Puskesmas Banda Sakti</h5>
                                <p class="mb-0">Alpha (α): <?= $alpha ?> | Beta (β): <?= $beta ?> | Data: <?= count($time_series_data) ?> periode | Prediksi: <?= $periode_prediksi ?> hari ke depan</p>
                                <small class="opacity-75">Filter: <?= htmlspecialchars($periode_name) ?> - <?= htmlspecialchars($bulan_name) ?></small>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="index.php" class="btn btn-light">
                                    <i class="bx bx-arrow-back me-1"></i>
                                    Kembali ke Parameter
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metrik Evaluasi -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-line-chart display-6 text-primary mb-2"></i>
                        <h3 class="text-primary mb-1"><?= number_format($mape, 2) ?>%</h3>
                        <small class="text-muted">MAPE (Mean Absolute Percentage Error)</small>
                        <hr>
                        <?php if ($mape <= 10): ?>
                            <span class="badge bg-success">Sangat Akurat</span>
                        <?php elseif ($mape <= 20): ?>
                            <span class="badge bg-info">Akurat</span>
                        <?php elseif ($mape <= 50): ?>
                            <span class="badge bg-warning">Cukup Akurat</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Kurang Akurat</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-error display-6 text-info mb-2"></i>
                        <h3 class="text-info mb-1"><?= number_format($mae, 1) ?></h3>
                        <small class="text-muted">MAE (Mean Absolute Error)</small>
                        <hr>
                        <span class="badge bg-label-info">Pasien/Hari</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-cog display-6 text-success mb-2"></i>
                        <h3 class="text-success mb-1"><?= number_format($alpha, 2) ?></h3>
                        <small class="text-muted">Alpha (α) - Level</small>
                        <hr>
                        <span class="badge bg-success">Level Smoothing</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-trending-up display-6 text-warning mb-2"></i>
                        <h3 class="text-warning mb-1"><?= number_format($beta, 2) ?></h3>
                        <small class="text-muted">Beta (β) - Trend</small>
                        <hr>
                        <span class="badge bg-warning">Trend Smoothing</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data dan Hasil DES -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h5 class="mb-0">Data Time Series dan Hasil Double Exponential Smoothing</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center" id="desResultTable">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40px;">No</th>
                                        <th style="width: 200px;">Tanggal</th>
                                        <th style="width: 120px;">Pasien Aktual</th>
                                        <th style="width: 120px;">Level (Lt)</th>
                                        <th style="width: 120px;">Trend (Tt)</th>
                                        <th style="width: 120px;">Forecast (Ft)</th>
                                        <th style="width: 100px;">Error</th>
                                        <th style="width: 80px;">APE (%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php for ($i = 0; $i < count($time_series_data); $i++): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($labels[$i]) ?></td>
                                        <td><strong><?= number_format($time_series_data[$i]) ?> pasien</strong></td>
                                        <td><?= number_format($level_values[$i], 1) ?> pasien</td>
                                        <td><?= number_format($trend_values[$i], 1) ?></td>
                                        <?php if ($i < count($forecast_values)): ?>
                                            <td><?= number_format($forecast_values[$i], 1) ?> pasien</td>
                                            <?php if ($i > 0): // Skip error calculation for first value ?>
                                                <?php 
                                                $error = abs($time_series_data[$i] - $forecast_values[$i-1]);
                                                $ape = $time_series_data[$i] != 0 ? ($error / $time_series_data[$i]) * 100 : 0;
                                                ?>
                                                <td><?= number_format($error, 1) ?> pasien</td>
                                                <td>
                                                    <?php if ($ape <= 10): ?>
                                                        <span class="text-success fw-bold"><?= number_format($ape, 2) ?>%</span>
                                                    <?php elseif ($ape <= 20): ?>
                                                        <span class="text-info fw-bold"><?= number_format($ape, 2) ?>%</span>
                                                    <?php elseif ($ape <= 50): ?>
                                                        <span class="text-warning fw-bold"><?= number_format($ape, 2) ?>%</span>
                                                    <?php else: ?>
                                                        <span class="text-danger fw-bold"><?= number_format($ape, 2) ?>%</span>
                                                    <?php endif; ?>
                                                </td>
                                            <?php else: ?>
                                                <td class="text-muted">-</td>
                                                <td class="text-muted"><em>Initial</em></td>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <td class="text-muted">-</td>
                                            <td class="text-muted">-</td>
                                            <td class="text-muted">-</td>
                                        <?php endif; ?>
                                    </tr>
                                    <?php endfor; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prediksi Masa Depan -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h5 class="mb-0">Prediksi <?= $periode_prediksi ?> Hari ke Depan</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success text-center">
                            <p class="mb-0"><strong>Catatan:</strong> DES menggunakan formula F<sub>t+h</sub> = L<sub>t</sub> + h×T<sub>t</sub> untuk prediksi masa depan, sehingga dapat mengikuti trend naik/turun kunjungan pasien.</p>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered text-center">
                                <thead class="table-success">
                                    <tr>
                                        <th>Tanggal Prediksi</th>
                                        <th>Prediksi Jumlah Pasien</th>
                                        <th>Trend Component</th>
                                        <th>Confidence Level</th>
                                        <th>Kategori</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $last_level = end($level_values);
                                    $last_trend = end($trend_values);
                                    for ($i = 0; $i < count($future_forecasts); $i++): 
                                        $trend_component = ($i + 1) * $last_trend;
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($future_labels[$i]) ?></td>
                                        <td><strong class="text-primary"><?= number_format($future_forecasts[$i]) ?> pasien</strong></td>
                                        <td><?= number_format($trend_component, 1) ?></td>
                                        <td>
                                            <?php if ($mape <= 15): ?>
                                                <span class="badge bg-success">Tinggi</span>
                                            <?php elseif ($mape <= 30): ?>
                                                <span class="badge bg-warning">Sedang</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Rendah</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $predicted = $future_forecasts[$i];
                                            if ($predicted <= 50): ?>
                                                <span class="badge bg-info">Rendah</span>
                                            <?php elseif ($predicted <= 200): ?>
                                                <span class="badge bg-success">Normal</span>
                                            <?php elseif ($predicted <= 400): ?>
                                                <span class="badge bg-warning">Tinggi</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Sangat Tinggi</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endfor; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Visualisasi -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h5 class="mb-0">Visualisasi Time Series dan Prediksi DES</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="desChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analisis dan Interpretasi -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h6 class="mb-0">Interpretasi Hasil</h6>
                    </div>
                    <div class="card-body">
                        <?php if ($mape <= 10): ?>
                            <div class="alert alert-success py-2">
                                <strong>Model Sangat Akurat!</strong><br>
                                MAPE: <?= number_format($mape, 2) ?>% - Model DES memberikan prediksi yang sangat baik untuk data kunjungan pasien dengan trend.
                            </div>
                        <?php elseif ($mape <= 20): ?>
                            <div class="alert alert-info py-2">
                                <strong>Model Akurat!</strong><br>
                                MAPE: <?= number_format($mape, 2) ?>% - Model DES cocok untuk data kunjungan pasien dengan trend linier.
                            </div>
                        <?php elseif ($mape <= 50): ?>
                            <div class="alert alert-warning py-2">
                                <strong>Model Cukup Akurat!</strong><br>
                                MAPE: <?= number_format($mape, 2) ?>% - Pertimbangkan penyesuaian parameter atau data memiliki pola kompleks.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger py-2">
                                <strong>Model Kurang Akurat!</strong><br>
                                MAPE: <?= number_format($mape, 2) ?>% - Data mungkin memiliki seasonal pattern atau tidak linear.
                            </div>
                        <?php endif; ?>
                        
                        <h6 class="mt-3">Analisis Trend Kunjungan:</h6>
                        <ul class="list-unstyled">
                            <?php 
                            $last_trend = end($trend_values);
                            if ($last_trend > 1): ?>
                                <li><i class="bx bx-trending-up text-success me-2"></i>Trend positif (+<?= number_format($last_trend, 1) ?>): Kunjungan pasien cenderung meningkat</li>
                            <?php elseif ($last_trend < -1): ?>
                                <li><i class="bx bx-trending-down text-danger me-2"></i>Trend negatif (<?= number_format($last_trend, 1) ?>): Kunjungan pasien cenderung menurun</li>
                            <?php else: ?>
                                <li><i class="bx bx-minus text-secondary me-2"></i>Trend netral: Kunjungan pasien relatif stabil</li>
                            <?php endif; ?>
                            
                            <?php if ($alpha > 0.6): ?>
                                <li><i class="bx bx-info-circle text-warning me-2"></i>Alpha tinggi: Model responsif terhadap perubahan level kunjungan</li>
                            <?php endif; ?>
                            
                            <?php if ($beta > 0.6): ?>
                                <li><i class="bx bx-info-circle text-info me-2"></i>Beta tinggi: Model responsif terhadap perubahan trend</li>
                            <?php endif; ?>
                        </ul>

                        <h6 class="mt-3">Rekomendasi untuk Puskesmas:</h6>
                        <ul class="list-unstyled">
                            <?php 
                            $avg_prediction = array_sum($future_forecasts) / count($future_forecasts);
                            if ($avg_prediction > 200): ?>
                                <li><i class="bx bx-bulb text-warning me-2"></i>Siapkan SDM tambahan untuk mengantisipasi lonjakan kunjungan</li>
                            <?php elseif ($avg_prediction < 50): ?>
                                <li><i class="bx bx-bulb text-info me-2"></i>Kunjungan diprediksi rendah, fokuskan pada program preventif</li>
                            <?php endif; ?>
                            
                            <?php if ($last_trend > 5): ?>
                                <li><i class="bx bx-bulb text-success me-2"></i>Trend naik konsisten, pertimbangkan ekspansi layanan</li>
                            <?php elseif ($last_trend < -5): ?>
                                <li><i class="bx bx-bulb text-warning me-2"></i>Trend turun, evaluasi kualitas layanan dan aksesibilitas</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h6 class="mb-0">Parameter yang Digunakan</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm text-center">
                            <tr>
                                <td><strong>Periode Data:</strong></td>
                                <td><?= htmlspecialchars($periode_name) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Filter Bulan:</strong></td>
                                <td><?= htmlspecialchars($bulan_name) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Metode Data:</strong></td>
                                <td><?= htmlspecialchars($method_name) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Alpha (α):</strong></td>
                                <td><?= $alpha ?></td>
                            </tr>
                            <tr>
                                <td><strong>Beta (β):</strong></td>
                                <td><?= $beta ?></td>
                            </tr>
                            <tr>
                                <td><strong>Initial Method:</strong></td>
                                <td><?= ucwords(str_replace('_', ' ', $initial_method)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Data:</strong></td>
                                <td><?= count($time_series_data) ?> periode</td>
                            </tr>
                            <tr>
                                <td><strong>Periode Prediksi:</strong></td>
                                <td><?= $periode_prediksi ?> hari</td>
                            </tr>
                            <tr>
                                <td><strong>Rata-rata Prediksi:</strong></td>
                                <td><?= number_format(array_sum($future_forecasts) / count($future_forecasts), 1) ?> pasien/hari</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formula DES -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h6 class="mb-0">Formula Double Exponential Smoothing untuk Prediksi Pasien</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Rumus DES:</h6>
                                <div class="bg-light p-3 rounded text-center">
                                    <code>
                                        L<sub>t</sub> = α × X<sub>t</sub> + (1-α) × (L<sub>t-1</sub> + T<sub>t-1</sub>)<br>
                                        T<sub>t</sub> = β × (L<sub>t</sub> - L<sub>t-1</sub>) + (1-β) × T<sub>t-1</sub><br>
                                        F<sub>t+h</sub> = L<sub>t</sub> + h × T<sub>t</sub>
                                    </code>
                                </div>
                                <br>
                                <h6>Keterangan:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>L<sub>t</sub></strong> = Level (jumlah pasien smoothed) pada periode t</li>
                                    <li><strong>T<sub>t</sub></strong> = Trend kunjungan pasien pada periode t</li>
                                    <li><strong>F<sub>t+h</sub></strong> = Forecast h hari ke depan</li>
                                    <li><strong>X<sub>t</sub></strong> = Jumlah pasien aktual pada periode t</li>
                                    <li><strong>α, β</strong> = Parameter smoothing (0 < α,β < 1)</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Keunggulan DES untuk Prediksi Pasien:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bx bx-check text-success me-2"></i>Menangani data kunjungan dengan trend linier</li>
                                    <li><i class="bx bx-check text-success me-2"></i>Prediksi masa depan mengikuti trend kunjungan</li>
                                    <li><i class="bx bx-check text-success me-2"></i>Lebih akurat dari SES untuk data trending</li>
                                    <li><i class="bx bx-check text-success me-2"></i>Parameter terpisah untuk level dan trend</li>
                                    <li><i class="bx bx-check text-success me-2"></i>Cocok untuk puskesmas yang berkembang</li>
                                </ul>
                                
                                <h6>Interpretasi MAPE untuk Prediksi Pasien:</h6>
                                <ul class="list-unstyled">
                                    <li><span class="badge bg-success me-2">< 10%</span> Sangat Akurat</li>
                                    <li><span class="badge bg-info me-2">10-20%</span> Akurat</li>
                                    <li><span class="badge bg-warning me-2">20-50%</span> Cukup Akurat</li>
                                    <li><span class="badge bg-danger me-2">> 50%</span> Kurang Akurat</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Wait for page to fully load
window.addEventListener('load', function() {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js not loaded!');
        return;
    }
    
    // Get data from PHP
    const actualData = <?= json_encode($time_series_data) ?>;
    const levelData = <?= json_encode($level_values) ?>;
    const forecastData = <?= json_encode($forecast_values) ?>;
    const futureData = <?= json_encode($future_forecasts) ?>;
    const rawLabels = <?= json_encode($labels) ?>;
    const futureLabels = <?= json_encode($future_labels) ?>;
    
    if (!actualData || actualData.length === 0) {
        document.getElementById('desChart').parentNode.innerHTML = '<p class="text-center text-muted">Tidak ada data untuk ditampilkan dalam grafik.</p>';
        return;
    }
    
    // Clean up labels - extract only date part
    const labels = rawLabels.map(label => {
        return label.split(' (')[0]; // Get part before parentheses
    });
    
    const futureDateLabels = futureLabels.map(label => {
        return label.split(' (')[0]; // Get part before parentheses
    });
    
    // Combine all labels for continuous chart
    const allLabels = [...labels, ...futureDateLabels];
    
    // Create datasets with null values for better visualization
    const datasets = [];
    
    // Historical actual data (blue)
    const actualDataPoints = [...actualData, ...new Array(futureData.length).fill(null)];
    datasets.push({
        label: 'Data Aktual',
        data: actualDataPoints,
        borderColor: '#007bff',
        backgroundColor: '#007bff',
        borderWidth: 2,
        pointRadius: 0,
        pointHoverRadius: 4,
        fill: false,
        tension: 0.4,
        spanGaps: false
    });
    
    // Level data (green) - smoothed values
    const levelDataPoints = [...levelData, ...new Array(futureData.length).fill(null)];
    datasets.push({
        label: 'Level (Lt) - Smoothed',
        data: levelDataPoints,
        borderColor: '#28a745',
        backgroundColor: '#28a745',
        borderWidth: 2,
        pointRadius: 0,
        pointHoverRadius: 4,
        fill: false,
        tension: 0.4,
        spanGaps: false
    });
    
    // Future predictions (orange)
    const futureDataPoints = [...new Array(actualData.length).fill(null), ...futureData];
    datasets.push({
        label: 'Prediksi DES',
        data: futureDataPoints,
        borderColor: '#ff6b35',
        backgroundColor: '#ff6b35',
        borderWidth: 3,
        pointRadius: 0,
        pointHoverRadius: 5,
        borderDash: [8, 4],
        fill: false,
        tension: 0.4,
        spanGaps: true
    });
    
    // Get canvas
    const ctx = document.getElementById('desChart').getContext('2d');
    
    // Create chart
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: allLabels,
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Pasien',
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    ticks: {
                        callback: function(value) {
                            return Math.round(value) + ' pasien';
                        }
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Tanggal',
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    ticks: {
                        maxRotation: 0,
                        maxTicksLimit: 10,
                        callback: function(value, index) {
                            // Show only every nth label to avoid crowding
                            const totalLabels = this.chart.data.labels.length;
                            const step = Math.ceil(totalLabels / 8);
                            return index % step === 0 ? this.chart.data.labels[index] : '';
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Double Exponential Smoothing - Prediksi Kunjungan Pasien Puskesmas Banda Sakti',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: 20
                },
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed.y;
                            if (value !== null) {
                                return context.dataset.label + ': ' + Math.round(value) + ' pasien';
                            }
                            return '';
                        }
                    }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            },
            elements: {
                point: {
                    radius: 0,
                    hoverRadius: 4
                },
                line: {
                    tension: 0.4
                }
            }
        }
    });
    
    console.log('DES Chart created successfully!');
});

// Initialize DataTable
$(document).ready(function() {
    // Check if DataTable already exists and destroy it
    if ($.fn.DataTable.isDataTable('#desResultTable')) {
        $('#desResultTable').DataTable().destroy();
    }
    
    // Initialize new DataTable
    $('#desResultTable').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[ 0, 'asc' ]],
        columnDefs: [
            { targets: [0, 1, 2, 3, 4, 5, 6, 7], className: 'text-center' }
        ],
        language: {
            "sEmptyTable": "Tidak ada data yang tersedia pada tabel ini",
            "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
            "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
            "sLengthMenu": "Tampilkan _MENU_ entri",
            "sLoadingRecords": "Sedang memuat...",
            "sProcessing": "Sedang memproses...",
            "sSearch": "Cari:",
            "sZeroRecords": "Tidak ditemukan data yang sesuai",
            "oPaginate": {
                "sFirst": "Pertama",
                "sLast": "Terakhir",
                "sNext": "Selanjutnya",
                "sPrevious": "Sebelumnya"
            }
        }
    });
});
</script>

<?php include '../layout/footers.php'; ?>
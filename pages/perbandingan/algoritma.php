<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<?php
// Tangkap parameter dari form
$periode_filter = $_POST['periode_filter'] ?? 'all';
$bulan_filter = $_POST['bulan_filter'] ?? 'all';
$periode_prediksi = (int)($_POST['periode_prediksi'] ?? 30);
$prediction_method = $_POST['prediction_method'] ?? 'full_data';
$initial_method = $_POST['initial_method'] ?? 'average';
$auto_optimize = $_POST['auto_optimize'] ?? 'false';

// SES Parameters
$ses_alpha_selection = $_POST['ses_alpha'] ?? '0.5';
$ses_custom_alpha = $_POST['ses_custom_alpha'] ?? null;
$ses_alpha = ($ses_alpha_selection === 'custom' && $ses_custom_alpha) ? (float)$ses_custom_alpha : (float)$ses_alpha_selection;

// DES Parameters
$des_alpha_selection = $_POST['des_alpha'] ?? '0.5';
$des_beta_selection = $_POST['des_beta'] ?? '0.3';
$des_custom_alpha = $_POST['des_custom_alpha'] ?? null;
$des_custom_beta = $_POST['des_custom_beta'] ?? null;
$des_alpha = ($des_alpha_selection === 'custom' && $des_custom_alpha) ? (float)$des_custom_alpha : (float)$des_alpha_selection;
$des_beta = ($des_beta_selection === 'custom' && $des_custom_beta) ? (float)$des_custom_beta : (float)$des_beta_selection;

// Function untuk Single Exponential Smoothing
function singleExponentialSmoothing($data, $alpha, $initial_method = 'average') {
    $n = count($data);
    if ($n == 0) return array();
    
    $smoothed = array();
    
    // Tentukan nilai initial (S0)
    switch ($initial_method) {
        case 'first':
            $smoothed[0] = $data[0];
            break;
        case 'median':
            $initial_count = min(7, $n);
            $initial_data = array_slice($data, 0, $initial_count);
            sort($initial_data);
            $mid = intval($initial_count / 2);
            $smoothed[0] = $initial_count % 2 == 0 ? 
                ($initial_data[$mid - 1] + $initial_data[$mid]) / 2 : 
                $initial_data[$mid];
            break;
        case 'average':
        default:
            $initial_count = min(7, $n);
            $sum = 0;
            for ($i = 0; $i < $initial_count; $i++) {
                $sum += $data[$i];
            }
            $smoothed[0] = $sum / $initial_count;
            break;
    }
    
    // Hitung SES: St = α * Xt + (1-α) * St-1
    for ($i = 1; $i < $n; $i++) {
        $smoothed[$i] = $alpha * $data[$i] + (1 - $alpha) * $smoothed[$i - 1];
    }
    
    return $smoothed;
}

// Function untuk Double Exponential Smoothing
function doubleExponentialSmoothing($data, $alpha, $beta, $initial_method = 'average') {
    $n = count($data);
    if ($n < 2) return array('level' => array(), 'trend' => array(), 'forecast' => array());
    
    $level = array();
    $trend = array();
    $forecast = array();
    
    // Inisialisasi L0 dan T0
    switch ($initial_method) {
        case 'first':
            $level[0] = $data[0];
            $trend[0] = $data[1] - $data[0];
            break;
        case 'regression':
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
            $initial_count = min(3, $n);
            $sum = 0;
            for ($i = 0; $i < $initial_count; $i++) {
                $sum += $data[$i];
            }
            $level[0] = $sum / $initial_count;
            $trend[0] = ($data[1] - $data[0]);
            break;
    }
    
    $forecast[0] = $level[0] + $trend[0];
    
    // Hitung DES
    for ($t = 1; $t < $n; $t++) {
        $level[$t] = $alpha * $data[$t] + (1 - $alpha) * ($level[$t-1] + $trend[$t-1]);
        $trend[$t] = $beta * ($level[$t] - $level[$t-1]) + (1 - $beta) * $trend[$t-1];
        $forecast[$t] = $level[$t] + $trend[$t];
    }
    
    return array('level' => $level, 'trend' => $trend, 'forecast' => $forecast);
}

// Function untuk prediksi masa depan SES
function forecastSES($smoothed_data, $periods) {
    if (empty($smoothed_data)) return array();
    $last_smoothed = end($smoothed_data);
    $forecasts = array();
    for ($i = 0; $i < $periods; $i++) {
        $forecasts[] = max(0, round($last_smoothed)); // Round dan pastikan tidak negatif untuk jumlah pasien
    }
    return $forecasts;
}

// Function untuk prediksi masa depan DES
function forecastDES($level, $trend, $periods) {
    if (empty($level) || empty($trend)) return array();
    $last_level = end($level);
    $last_trend = end($trend);
    $forecasts = array();
    for ($h = 1; $h <= $periods; $h++) {
        $forecasts[] = max(0, round($last_level + ($h * $last_trend))); // Round dan pastikan tidak negatif untuk jumlah pasien
    }
    return $forecasts;
}

// Function untuk optimasi parameter
function optimizeParameters($data, $method = 'ses') {
    $best_params = array();
    $best_mape = PHP_FLOAT_MAX;
    
    if ($method === 'ses') {
        $alpha_range = array(0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9);
        foreach ($alpha_range as $test_alpha) {
            $smoothed = singleExponentialSmoothing($data, $test_alpha);
            $mape = calculateMAPE(array_slice($data, 1), array_slice($smoothed, 1));
            if ($mape < $best_mape) {
                $best_mape = $mape;
                $best_params = array('alpha' => $test_alpha);
            }
        }
    } else { // DES
        $alpha_range = array(0.1, 0.3, 0.5, 0.7, 0.9);
        $beta_range = array(0.1, 0.3, 0.5, 0.7, 0.9);
        foreach ($alpha_range as $test_alpha) {
            foreach ($beta_range as $test_beta) {
                $result = doubleExponentialSmoothing($data, $test_alpha, $test_beta);
                $forecast = $result['forecast'];
                $mape = calculateMAPE(array_slice($data, 1), array_slice($forecast, 0, count($data)-1));
                if ($mape < $best_mape) {
                    $best_mape = $mape;
                    $best_params = array('alpha' => $test_alpha, 'beta' => $test_beta);
                }
            }
        }
    }
    
    return $best_params;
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
        $six_months_ago = date('Y-m-d', strtotime('-6 months'));
        $where_clause .= " AND tanggal_lengkap >= '$six_months_ago'";
        break;
    case 'yearly_data':
        $one_year_ago = date('Y-m-d', strtotime('-1 year'));
        $where_clause .= " AND tanggal_lengkap >= '$one_year_ago'";
        break;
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

// Optimasi parameter jika diperlukan
if ($auto_optimize === 'true') {
    $ses_optimal = optimizeParameters($time_series_data, 'ses');
    $des_optimal = optimizeParameters($time_series_data, 'des');
    $ses_alpha = $ses_optimal['alpha'];
    $des_alpha = $des_optimal['alpha'];
    $des_beta = $des_optimal['beta'];
}

// Hitung SES
$ses_smoothed = singleExponentialSmoothing($time_series_data, $ses_alpha, $initial_method);
$ses_future = forecastSES($ses_smoothed, $periode_prediksi);

// Hitung DES
$des_result = doubleExponentialSmoothing($time_series_data, $des_alpha, $des_beta, $initial_method);
$des_level = $des_result['level'];
$des_trend = $des_result['trend'];
$des_forecast = $des_result['forecast'];
$des_future = forecastDES($des_level, $des_trend, $periode_prediksi);

// Hitung metrik evaluasi
$actual_for_eval = array_slice($time_series_data, 1);
$ses_for_eval = array_slice($ses_smoothed, 1);
$des_for_eval = array_slice($des_forecast, 0, count($actual_for_eval));

$ses_mape = calculateMAPE($actual_for_eval, $ses_for_eval);
$ses_mae = calculateMAE($actual_for_eval, $ses_for_eval);
$des_mape = calculateMAPE($actual_for_eval, $des_for_eval);
$des_mae = calculateMAE($actual_for_eval, $des_for_eval);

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

// Tentukan metode terbaik
$best_method = ($ses_mape <= $des_mape) ? 'SES' : 'DES';
$best_mape = min($ses_mape, $des_mape);
$mape_difference = abs($ses_mape - $des_mape);
?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Algoritma /</span> Hasil Perbandingan SES vs DES
        </h4>

        <!-- Parameter Info -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-dark">
                    <div class="card-body text-white">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="text-white mb-2">Perbandingan SES vs DES: Prediksi Kunjungan Pasien Puskesmas Banda Sakti</h5>
                                <p class="mb-0">SES(α=<?= $ses_alpha ?>) vs DES(α=<?= $des_alpha ?>,β=<?= $des_beta ?>) | Data: <?= count($time_series_data) ?> periode | Prediksi: <?= $periode_prediksi ?> hari</p>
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

        <!-- Winner Declaration -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-<?= $best_method == 'SES' ? 'primary' : 'success' ?>">
                    <div class="card-body text-center">
                        <h4 class="text-<?= $best_method == 'SES' ? 'primary' : 'success' ?> mb-3">
                            <i class="bx bx-trophy me-2"></i>
                            Metode Terbaik: <?= $best_method ?>
                        </h4>
                        <p class="mb-2">
                            <strong><?= $best_method == 'SES' ? 'Single' : 'Double' ?> Exponential Smoothing</strong> 
                            memberikan prediksi kunjungan pasien lebih akurat dengan MAPE <?= number_format($best_mape, 2) ?>%
                        </p>
                        <p class="mb-0 text-muted">
                            Selisih MAPE: <?= number_format($mape_difference, 2) ?>% 
                            <?php if ($mape_difference < 2): ?>
                                <span class="badge bg-warning">Performa Hampir Sama</span>
                            <?php elseif ($mape_difference < 5): ?>
                                <span class="badge bg-info">Perbedaan Sedang</span>
                            <?php else: ?>
                                <span class="badge bg-success">Perbedaan Signifikan</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metrik Evaluasi Perbandingan -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="bx bx-line-chart me-2"></i>
                            Single Exponential Smoothing (SES)
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="text-center">
                                    <h3 class="text-primary mb-1"><?= number_format($ses_mape, 2) ?>%</h3>
                                    <small class="text-muted">MAPE</small>
                                    <?php if ($ses_mape <= 10): ?>
                                        <div><span class="badge bg-success">Sangat Akurat</span></div>
                                    <?php elseif ($ses_mape <= 20): ?>
                                        <div><span class="badge bg-info">Akurat</span></div>
                                    <?php elseif ($ses_mape <= 50): ?>
                                        <div><span class="badge bg-warning">Cukup Akurat</span></div>
                                    <?php else: ?>
                                        <div><span class="badge bg-danger">Kurang Akurat</span></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <h3 class="text-info mb-1"><?= number_format($ses_mae, 1) ?></h3>
                                    <small class="text-muted">MAE</small>
                                    <div><span class="badge bg-label-info">Pasien/Hari</span></div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <p class="mb-2"><strong>Parameter:</strong> α = <?= $ses_alpha ?></p>
                        <p class="mb-0"><strong>Karakteristik:</strong> Prediksi konstan, cocok untuk data kunjungan stabil</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="bx bx-trending-up me-2"></i>
                            Double Exponential Smoothing (DES)
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="text-center">
                                    <h3 class="text-primary mb-1"><?= number_format($des_mape, 2) ?>%</h3>
                                    <small class="text-muted">MAPE</small>
                                    <?php if ($des_mape <= 10): ?>
                                        <div><span class="badge bg-success">Sangat Akurat</span></div>
                                    <?php elseif ($des_mape <= 20): ?>
                                        <div><span class="badge bg-info">Akurat</span></div>
                                    <?php elseif ($des_mape <= 50): ?>
                                        <div><span class="badge bg-warning">Cukup Akurat</span></div>
                                    <?php else: ?>
                                        <div><span class="badge bg-danger">Kurang Akurat</span></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <h3 class="text-info mb-1"><?= number_format($des_mae, 1) ?></h3>
                                    <small class="text-muted">MAE</small>
                                    <div><span class="badge bg-label-info">Pasien/Hari</span></div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <p class="mb-2"><strong>Parameter:</strong> α = <?= $des_alpha ?>, β = <?= $des_beta ?></p>
                        <p class="mb-0"><strong>Karakteristik:</strong> Mengikuti trend, cocok untuk data kunjungan dengan trend</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Optimasi Info -->
        <?php if ($auto_optimize === 'true'): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <h6 class="alert-heading">
                        <i class="bx bx-cog me-2"></i>
                        Hasil Optimasi Otomatis
                    </h6>
                    <p class="mb-0">
                        Parameter telah dioptimasi menggunakan Grid Search untuk data kunjungan pasien. 
                        <strong>SES Optimal:</strong> α = <?= $ses_alpha ?> (MAPE: <?= number_format($ses_mape, 2) ?>%). 
                        <strong>DES Optimal:</strong> α = <?= $des_alpha ?>, β = <?= $des_beta ?> (MAPE: <?= number_format($des_mape, 2) ?>%).
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Interactive Chart Controls -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="bx bx-slider me-2"></i>Kontrol Tampilan Grafik:</h6>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="btn-group-toggle" data-toggle="buttons">
                                    <label class="btn btn-outline-warning active me-2 mb-2" id="toggleActual">
                                        <input type="checkbox" checked autocomplete="off"> 
                                        <i class="bx bx-show me-1"></i>Data Aktual
                                    </label>
                                    <label class="btn btn-outline-primary active me-2 mb-2" id="toggleSES">
                                        <input type="checkbox" checked autocomplete="off"> 
                                        <i class="bx bx-show me-1"></i>Prediksi SES
                                    </label>
                                    <label class="btn btn-outline-success active me-2 mb-2" id="toggleDES">
                                        <input type="checkbox" checked autocomplete="off"> 
                                        <i class="bx bx-show me-1"></i>Prediksi DES
                                    </label>
                                    <label class="btn btn-outline-primary me-2 mb-2" id="toggleSESFuture">
                                        <input type="checkbox" checked autocomplete="off"> 
                                        <i class="bx bx-show me-1"></i>SES Future
                                    </label>
                                    <label class="btn btn-outline-success me-2 mb-2" id="toggleDESFuture">
                                        <input type="checkbox" checked autocomplete="off"> 
                                        <i class="bx bx-show me-1"></i>DES Future
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="btn-group mb-2 me-2">
                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="showOnlyComparison('actual-ses')">
                                        Actual vs SES
                                    </button>
                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="showOnlyComparison('actual-des')">
                                        Actual vs DES
                                    </button>
                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="showOnlyComparison('ses-des')">
                                        SES vs DES
                                    </button>
                                </div>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="showAllDatasets()">
                                    <i class="bx bx-reset me-1"></i>Tampilkan Semua
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Perbandingan Data -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h5 class="mb-0">Perbandingan Data Aktual vs Prediksi SES vs DES</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center" id="comparisonTable">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40px;">No</th>
                                        <th style="width: 200px;">Tanggal</th>
                                        <th style="width: 120px;">Pasien Aktual</th>
                                        <th style="width: 120px;">Prediksi SES</th>
                                        <th style="width: 120px;">Prediksi DES</th>
                                        <th style="width: 100px;">Error SES</th>
                                        <th style="width: 100px;">Error DES</th>
                                        <th style="width: 80px;">APE SES (%)</th>
                                        <th style="width: 80px;">APE DES (%)</th>
                                        <th style="width: 100px;">Metode Terbaik</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php for ($i = 0; $i < count($time_series_data); $i++): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($labels[$i]) ?></td>
                                        <td><strong><?= number_format($time_series_data[$i]) ?> pasien</strong></td>
                                        
                                        <!-- SES Prediction -->
                                        <?php if (isset($ses_smoothed[$i])): ?>
                                            <td><?= number_format($ses_smoothed[$i], 1) ?> pasien</td>
                                        <?php else: ?>
                                            <td class="text-muted">-</td>
                                        <?php endif; ?>
                                        
                                        <!-- DES Prediction -->
                                        <?php if ($i < count($des_forecast)): ?>
                                            <td><?= number_format($des_forecast[$i], 1) ?> pasien</td>
                                        <?php else: ?>
                                            <td class="text-muted">-</td>
                                        <?php endif; ?>
                                        
                                        <!-- Errors and APE -->
                                        <?php if ($i > 0): // Skip first value ?>
                                            <?php 
                                            $ses_error = isset($ses_smoothed[$i]) ? abs($time_series_data[$i] - $ses_smoothed[$i]) : 0;
                                            $des_error = ($i < count($des_forecast)) ? abs($time_series_data[$i] - $des_forecast[$i-1]) : 0;
                                            $ses_ape = $time_series_data[$i] != 0 ? ($ses_error / $time_series_data[$i]) * 100 : 0;
                                            $des_ape = $time_series_data[$i] != 0 ? ($des_error / $time_series_data[$i]) * 100 : 0;
                                            
                                            // Tentukan metode terbaik
                                            $better_method = '';
                                            if ($ses_error == 0 && $des_error == 0) {
                                                $better_method = '-';
                                            } elseif (abs($ses_ape - $des_ape) < 0.01) {
                                                $better_method = '-';
                                            } elseif ($ses_ape < $des_ape) {
                                                $better_method = 'SES';
                                            } else {
                                                $better_method = 'DES';
                                            }
                                            ?>
                                            <td><?= number_format($ses_error, 1) ?> pasien</td>
                                            <td><?= number_format($des_error, 1) ?> pasien</td>
                                            <td>
                                                <span class="<?= $ses_ape <= 20 ? 'text-success' : ($ses_ape <= 50 ? 'text-warning' : 'text-danger') ?>">
                                                    <?= number_format($ses_ape, 2) ?>%
                                                </span>
                                            </td>
                                            <td>
                                                <span class="<?= $des_ape <= 20 ? 'text-success' : ($des_ape <= 50 ? 'text-warning' : 'text-danger') ?>">
                                                    <?= number_format($des_ape, 2) ?>%
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($better_method == 'SES'): ?>
                                                    <span class="badge bg-primary">SES</span>
                                                <?php elseif ($better_method == 'DES'): ?>
                                                    <span class="badge bg-success">DES</span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        <?php else: ?>
                                            <td class="text-muted">-</td>
                                            <td class="text-muted">-</td>
                                            <td class="text-muted"><em>Initial</em></td>
                                            <td class="text-muted"><em>Initial</em></td>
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

        <!-- Grafik Perbandingan -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h5 class="mb-0">Grafik Perbandingan SES vs DES vs Data Aktual</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="comparisonChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analisis dan Rekomendasi -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h6 class="mb-0">Analisis Perbandingan</h6>
                    </div>
                    <div class="card-body">
                        <h6 class="text-success mb-3">Kesimpulan:</h6>
                        <?php if ($mape_difference < 2): ?>
                            <div class="alert alert-warning py-2">
                                <strong>Performa Hampir Sama</strong><br>
                                Kedua metode memberikan hasil yang sangat mirip (selisih MAPE: <?= number_format($mape_difference, 2) ?>%). 
                                Pilih berdasarkan kebutuhan: SES untuk simplisitas, DES untuk fleksibilitas trend kunjungan.
                            </div>
                        <?php elseif ($best_method == 'SES'): ?>
                            <div class="alert alert-primary py-2">
                                <strong>SES Unggul</strong><br>
                                Single Exponential Smoothing lebih cocok untuk data kunjungan pasien ini. MAPE lebih rendah <?= number_format($mape_difference, 2) ?>% 
                                menunjukkan data kunjungan cenderung stabil tanpa trend kuat.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success py-2">
                                <strong>DES Unggul</strong><br>
                                Double Exponential Smoothing lebih akurat untuk data kunjungan pasien ini. MAPE lebih rendah <?= number_format($mape_difference, 2) ?>% 
                                menunjukkan adanya trend kunjungan yang dapat ditangkap DES.
                            </div>
                        <?php endif; ?>

                        <h6 class="mt-3 mb-2">Karakteristik Data Kunjungan:</h6>
                        <ul class="list-unstyled">
                            <?php 
                            $trend_direction = end($des_trend);
                            if (abs($trend_direction) < 1): ?>
                                <li><i class="bx bx-minus text-secondary me-2"></i>Trend lemah: Data kunjungan relatif stabil</li>
                            <?php elseif ($trend_direction > 0): ?>
                                <li><i class="bx bx-trending-up text-success me-2"></i>Trend positif: Kunjungan pasien cenderung meningkat</li>
                            <?php else: ?>
                                <li><i class="bx bx-trending-down text-danger me-2"></i>Trend negatif: Kunjungan pasien cenderung menurun</li>
                            <?php endif; ?>
                            
                            <li><i class="bx bx-info-circle text-info me-2"></i>Variabilitas: <?= $ses_mae < 10 ? 'Rendah' : ($ses_mae < 50 ? 'Sedang' : 'Tinggi') ?></li>
                        </ul>

                        <h6 class="mt-3 mb-2">Rekomendasi untuk Puskesmas:</h6>
                        <div class="row">
                            <div class="col-6">
                                <h7><strong>Gunakan SES jika:</strong></h7>
                                <ul class="small">
                                    <li>Kunjungan pasien stabil/konsisten</li>
                                    <li>Perlu model prediksi sederhana</li>
                                    <li>Trend tidak konsisten</li>
                                    <li>Fokus prediksi jangka pendek</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <h7><strong>Gunakan DES jika:</strong></h7>
                                <ul class="small">
                                    <li>Ada pola trend kunjungan jelas</li>
                                    <li>Prediksi jangka menengah-panjang</li>
                                    <li>Puskesmas sedang berkembang</li>
                                    <li>Perlu fleksibilitas parameter</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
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
                                <td><strong>SES Alpha:</strong></td>
                                <td><?= $ses_alpha ?></td>
                            </tr>
                            <tr>
                                <td><strong>DES Alpha:</strong></td>
                                <td><?= $des_alpha ?></td>
                            </tr>
                            <tr>
                                <td><strong>DES Beta:</strong></td>
                                <td><?= $des_beta ?></td>
                            </tr>
                            <tr>
                                <td><strong>Initial Method:</strong></td>
                                <td><?= ucwords(str_replace('_', ' ', $initial_method)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Auto Optimize:</strong></td>
                                <td><?= $auto_optimize === 'true' ? 'Ya' : 'Tidak' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Data:</strong></td>
                                <td><?= count($time_series_data) ?> periode</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Summary Card -->
                <div class="card mt-3">
                    <div class="card-header bg-<?= $best_method == 'SES' ? 'primary' : 'success' ?> text-white">
                        <h6 class="mb-0 text-center">Ringkasan Hasil</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <h4 class="text-<?= $best_method == 'SES' ? 'primary' : 'success' ?> mb-2">
                                <?= $best_method ?>
                            </h4>
                            <p class="mb-2">Metode Terbaik</p>
                            <hr>
                            <p class="mb-1"><strong>MAPE:</strong> <?= number_format($best_mape, 2) ?>%</p>
                            <p class="mb-0"><strong>Selisih:</strong> <?= number_format($mape_difference, 2) ?>%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formula Perbandingan -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h6 class="mb-0">Formula dan Perbedaan Metode untuk Prediksi Pasien</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">Single Exponential Smoothing (SES):</h6>
                                <div class="bg-light p-3 rounded mb-3 text-center">
                                    <code>S<sub>t</sub> = α × X<sub>t</sub> + (1-α) × S<sub>t-1</sub></code>
                                </div>
                                <ul class="list-unstyled">
                                    <li><strong>Kelebihan untuk Prediksi Pasien:</strong></li>
                                    <li>• Sederhana dan cepat implementasi</li>
                                    <li>• Satu parameter (α) mudah dikontrol</li>
                                    <li>• Cocok kunjungan pasien stabil</li>
                                    <li>• Komputasi ringan untuk real-time</li>
                                    <li>• Ideal untuk puskesmas kecil</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-success">Double Exponential Smoothing (DES):</h6>
                                <div class="bg-light p-3 rounded mb-3 text-center">
                                    <code>
                                        L<sub>t</sub> = α × X<sub>t</sub> + (1-α) × (L<sub>t-1</sub> + T<sub>t-1</sub>)<br>
                                        T<sub>t</sub> = β × (L<sub>t</sub> - L<sub>t-1</sub>) + (1-β) × T<sub>t-1</sub>
                                    </code>
                                </div>
                                <ul class="list-unstyled">
                                    <li><strong>Kelebihan untuk Prediksi Pasien:</strong></li>
                                    <li>• Menangani trend kunjungan</li>
                                    <li>• Prediksi mengikuti trend masa depan</li>
                                    <li>• Dua parameter (α, β) fleksibel</li>
                                    <li>• Akurat untuk puskesmas berkembang</li>
                                    <li>• Cocok analisis pertumbuhan layanan</li>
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
// Global chart variable
let comparisonChart;

// Function untuk menampilkan hanya perbandingan tertentu
function showOnlyComparison(type) {
    if (!comparisonChart) return;
    
    // Sembunyikan semua dataset terlebih dahulu
    comparisonChart.data.datasets.forEach((dataset, index) => {
        dataset.hidden = true;
    });
    
    // Update button states
    updateButtonStates(false, false, false, false, false);
    
    // Tampilkan dataset yang diperlukan berdasarkan tipe perbandingan
    switch (type) {
        case 'actual-ses':
            comparisonChart.data.datasets[0].hidden = false; // Data Aktual
            comparisonChart.data.datasets[1].hidden = false; // Prediksi SES
            comparisonChart.data.datasets[3].hidden = false; // SES Future
            updateButtonStates(true, true, false, true, false);
            break;
        case 'actual-des':
            comparisonChart.data.datasets[0].hidden = false; // Data Aktual
            comparisonChart.data.datasets[2].hidden = false; // Prediksi DES
            comparisonChart.data.datasets[4].hidden = false; // DES Future
            updateButtonStates(true, false, true, false, true);
            break;
        case 'ses-des':
            comparisonChart.data.datasets[1].hidden = false; // Prediksi SES
            comparisonChart.data.datasets[2].hidden = false; // Prediksi DES
            comparisonChart.data.datasets[3].hidden = false; // SES Future
            comparisonChart.data.datasets[4].hidden = false; // DES Future
            updateButtonStates(false, true, true, true, true);
            break;
    }
    
    comparisonChart.update();
}

// Function untuk menampilkan semua dataset
function showAllDatasets() {
    if (!comparisonChart) return;
    
    comparisonChart.data.datasets.forEach((dataset, index) => {
        dataset.hidden = false;
    });
    
    updateButtonStates(true, true, true, true, true);
    comparisonChart.update();
}

// Function untuk update status button
function updateButtonStates(actual, ses, des, sesFuture, desFuture) {
    const buttons = [
        { id: 'toggleActual', state: actual },
        { id: 'toggleSES', state: ses },
        { id: 'toggleDES', state: des },
        { id: 'toggleSESFuture', state: sesFuture },
        { id: 'toggleDESFuture', state: desFuture }
    ];
    
    buttons.forEach(btn => {
        const button = document.getElementById(btn.id);
        const checkbox = button.querySelector('input[type="checkbox"]');
        const icon = button.querySelector('i');
        
        checkbox.checked = btn.state;
        if (btn.state) {
            button.classList.add('active');
            icon.classList.remove('bx-hide');
            icon.classList.add('bx-show');
        } else {
            button.classList.remove('active');
            icon.classList.remove('bx-show');
            icon.classList.add('bx-hide');
        }
    });
}

// Event listeners untuk toggle buttons
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = [
        { id: 'toggleActual', datasetIndex: 0 },
        { id: 'toggleSES', datasetIndex: 1 },
        { id: 'toggleDES', datasetIndex: 2 },
        { id: 'toggleSESFuture', datasetIndex: 3 },
        { id: 'toggleDESFuture', datasetIndex: 4 }
    ];
    
    toggleButtons.forEach(btn => {
        const button = document.getElementById(btn.id);
        const checkbox = button.querySelector('input[type="checkbox"]');
        const icon = button.querySelector('i');
        
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (!comparisonChart) return;
            
            const isCurrentlyVisible = !comparisonChart.data.datasets[btn.datasetIndex].hidden;
            comparisonChart.data.datasets[btn.datasetIndex].hidden = isCurrentlyVisible;
            
            checkbox.checked = !isCurrentlyVisible;
            if (!isCurrentlyVisible) {
                button.classList.add('active');
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
            } else {
                button.classList.remove('active');
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
            
            comparisonChart.update();
        });
    });
});

window.addEventListener('load', function() {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js not loaded!');
        return;
    }
    
    // Get data from PHP
    const actualData = <?= json_encode($time_series_data) ?>;
    const sesData = <?= json_encode($ses_smoothed) ?>;
    const desData = <?= json_encode($des_forecast) ?>;
    const sesFuture = <?= json_encode($ses_future) ?>;
    const desFuture = <?= json_encode($des_future) ?>;
    const rawLabels = <?= json_encode($labels) ?>;
    const futureLabels = <?= json_encode($future_labels) ?>;
    
    if (!actualData || actualData.length === 0) {
        document.getElementById('comparisonChart').parentNode.innerHTML = '<p class="text-center text-muted">Tidak ada data untuk ditampilkan dalam grafik.</p>';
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
    
    // Historical actual data (orange - changed from dark gray)
    const actualDataPoints = [...actualData, ...new Array(sesFuture.length).fill(null)];
    datasets.push({
        label: 'Data Aktual',
        data: actualDataPoints,
        borderColor: '#f97316',
        backgroundColor: '#f97316',
        borderWidth: 3,
        pointRadius: 0,
        pointHoverRadius: 4,
        fill: false,
        tension: 0.4,
        spanGaps: false
    });
    
    // SES data (blue)
    const sesDataPoints = [...sesData, ...new Array(sesFuture.length).fill(null)];
    datasets.push({
        label: 'Prediksi SES',
        data: sesDataPoints,
        borderColor: '#3b82f6',
        backgroundColor: '#3b82f6',
        borderWidth: 2,
        pointRadius: 0,
        pointHoverRadius: 4,
        fill: false,
        tension: 0.4,
        spanGaps: false
    });
    
    // DES data (green) - shift by one to align with forecast
    const desDataPoints = [null, ...desData.slice(0, actualData.length - 1), ...new Array(desFuture.length).fill(null)];
    datasets.push({
        label: 'Prediksi DES',
        data: desDataPoints,
        borderColor: '#10b981',
        backgroundColor: '#10b981',
        borderWidth: 2,
        pointRadius: 0,
        pointHoverRadius: 4,
        fill: false,
        tension: 0.4,
        spanGaps: false
    });
    
    // SES Future predictions (blue dashed)
    const sesFuturePoints = [...new Array(actualData.length).fill(null), ...sesFuture];
    datasets.push({
        label: 'SES Future',
        data: sesFuturePoints,
        borderColor: '#3b82f6',
        backgroundColor: '#3b82f6',
        borderWidth: 2,
        pointRadius: 0,
        pointHoverRadius: 4,
        borderDash: [8, 4],
        fill: false,
        tension: 0.4,
        spanGaps: true
    });
    
    // DES Future predictions (green dashed)
    const desFuturePoints = [...new Array(actualData.length).fill(null), ...desFuture];
    datasets.push({
        label: 'DES Future',
        data: desFuturePoints,
        borderColor: '#10b981',
        backgroundColor: '#10b981',
        borderWidth: 2,
        pointRadius: 0,
        pointHoverRadius: 4,
        borderDash: [8, 4],
        fill: false,
        tension: 0.4,
        spanGaps: true
    });
    
    // Get canvas
    const ctx = document.getElementById('comparisonChart').getContext('2d');
    
    // Create chart
    comparisonChart = new Chart(ctx, {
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
                    text: 'Perbandingan SES vs DES - Prediksi Kunjungan Pasien Puskesmas Banda Sakti',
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
                        padding: 15,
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
    
    console.log('Interactive Comparison Chart created successfully!');
});

// Initialize DataTable
$(document).ready(function() {
    // Check if DataTable already exists and destroy it
    if ($.fn.DataTable.isDataTable('#comparisonTable')) {
        $('#comparisonTable').DataTable().destroy();
    }
    
    // Initialize new DataTable
    $('#comparisonTable').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[ 0, 'asc' ]],
        columnDefs: [
            { targets: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9], className: 'text-center' }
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
<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<?php
// Tangkap parameter dari form
$periode_filter = $_POST['periode_filter'] ?? 'all';
$bulan_filter = $_POST['bulan_filter'] ?? 'all';
$periode_prediksi_selection = $_POST['periode_prediksi'] ?? '30';
$custom_periode = $_POST['custom_periode'] ?? null;
$prediction_method = $_POST['prediction_method'] ?? 'full_data';
$metode_prediksi = $_POST['metode_prediksi'] ?? 'auto';
$initial_method = $_POST['initial_method'] ?? 'average';
$auto_optimize = $_POST['auto_optimize'] ?? 'true';

// SES Parameters
$ses_alpha_selection = $_POST['ses_alpha'] ?? '0.5';
$ses_custom_alpha = $_POST['ses_custom_alpha'] ?? null;
$ses_alpha = ($ses_alpha_selection === 'custom' && $ses_custom_alpha) ? 
              (float)$ses_custom_alpha : (float)$ses_alpha_selection;

// DES Parameters  
$des_alpha_selection = $_POST['des_alpha'] ?? '0.5';
$des_beta_selection = $_POST['des_beta'] ?? '0.3';
$des_custom_alpha = $_POST['des_custom_alpha'] ?? null;
$des_custom_beta = $_POST['des_custom_beta'] ?? null;
$des_alpha = ($des_alpha_selection === 'custom' && $des_custom_alpha) ? 
              (float)$des_custom_alpha : (float)$des_alpha_selection;
$des_beta = ($des_beta_selection === 'custom' && $des_custom_beta) ? 
             (float)$des_custom_beta : (float)$des_beta_selection;

// Tentukan periode prediksi
$periode_prediksi = ($periode_prediksi_selection === 'custom' && $custom_periode) ? 
                    (int)$custom_periode : (int)$periode_prediksi_selection;

// Functions algoritma (versi sederhana)
function singleExponentialSmoothing($data, $alpha) {
    $n = count($data);
    if ($n == 0) return array();
    
    $smoothed = array();
    $smoothed[0] = $data[0]; // Nilai awal = data pertama
    
    for ($i = 1; $i < $n; $i++) {
        $smoothed[$i] = $alpha * $data[$i] + (1 - $alpha) * $smoothed[$i - 1];
    }
    
    return $smoothed;
}

function doubleExponentialSmoothing($data, $alpha, $beta) {
    $n = count($data);
    if ($n < 2) return array('level' => array(), 'trend' => array(), 'forecast' => array());
    
    $level = array();
    $trend = array();
    $forecast = array();
    
    // Inisialisasi sederhana
    $level[0] = $data[0];
    $trend[0] = $data[1] - $data[0];
    $forecast[0] = $level[0] + $trend[0];
    
    for ($t = 1; $t < $n; $t++) {
        $level[$t] = $alpha * $data[$t] + (1 - $alpha) * ($level[$t-1] + $trend[$t-1]);
        $trend[$t] = $beta * ($level[$t] - $level[$t-1]) + (1 - $beta) * $trend[$t-1];
        $forecast[$t] = $level[$t] + $trend[$t];
    }
    
    return array('level' => $level, 'trend' => $trend, 'forecast' => $forecast);
}

function forecastSES($smoothed_data, $periods) {
    if (empty($smoothed_data)) return array();
    $last_value = end($smoothed_data);
    $forecasts = array();
    for ($i = 0; $i < $periods; $i++) {
        $forecasts[] = max(0, round($last_value));
    }
    return $forecasts;
}

function forecastDES($level, $trend, $periods) {
    if (empty($level) || empty($trend)) return array();
    $last_level = end($level);
    $last_trend = end($trend);
    $forecasts = array();
    for ($h = 1; $h <= $periods; $h++) {
        $forecasts[] = max(0, round($last_level + ($h * $last_trend)));
    }
    return $forecasts;
}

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

function optimizeParameters($data, $method = 'ses') {
    $best_params = array();
    $best_mape = PHP_FLOAT_MAX;
    
    if ($method === 'ses') {
        $alpha_range = array(0.1, 0.3, 0.5, 0.7, 0.9);
        foreach ($alpha_range as $test_alpha) {
            $smoothed = singleExponentialSmoothing($data, $test_alpha);
            $mape = calculateMAPE(array_slice($data, 1), array_slice($smoothed, 1));
            if ($mape < $best_mape) {
                $best_mape = $mape;
                $best_params = array('alpha' => $test_alpha, 'mape' => $mape);
            }
        }
    } else {
        $alpha_range = array(0.3, 0.5, 0.7);
        $beta_range = array(0.1, 0.3, 0.5);
        foreach ($alpha_range as $test_alpha) {
            foreach ($beta_range as $test_beta) {
                $result = doubleExponentialSmoothing($data, $test_alpha, $test_beta);
                $mape = calculateMAPE(array_slice($data, 1), array_slice($result['forecast'], 0, count($data)-1));
                if ($mape < $best_mape) {
                    $best_mape = $mape;
                    $best_params = array('alpha' => $test_alpha, 'beta' => $test_beta, 'mape' => $mape);
                }
            }
        }
    }
    
    return $best_params;
}

// Ambil data sesuai filter
$where_clause = "1=1";

if ($periode_filter != 'all') {
    $where_clause .= " AND tahun = " . (int)$periode_filter;
}

if ($bulan_filter != 'all') {
    $where_clause .= " AND bulan = '" . mysqli_real_escape_string($koneksi, $bulan_filter) . "'";
}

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

if (empty($dataset)) {
    echo '<div class="alert alert-danger">Tidak ada data yang sesuai dengan filter yang dipilih!</div>';
    include '../layout/footers.php';
    exit;
}

// Siapkan data time series
$time_series_data = array();
$labels = array();

foreach ($dataset as $row) {
    $time_series_data[] = (int)$row['jumlah_pasien'];
    $labels[] = $row['tanggal_lengkap'];
}

// Jalankan prediksi
$results = array();

if ($metode_prediksi === 'auto' || $metode_prediksi === 'ses' || $metode_prediksi === 'both') {
    // SES
    if ($auto_optimize === 'true') {
        $ses_optimal = optimizeParameters($time_series_data, 'ses');
        $ses_alpha_val = $ses_optimal['alpha'];
    } else {
        $ses_alpha_val = $ses_alpha;
    }
    
    $ses_smoothed = singleExponentialSmoothing($time_series_data, $ses_alpha_val);
    $ses_future = forecastSES($ses_smoothed, $periode_prediksi);
    $ses_mape = calculateMAPE(array_slice($time_series_data, 1), array_slice($ses_smoothed, 1));
    
    $results['ses'] = array(
        'future' => $ses_future,
        'mape' => $ses_mape,
        'alpha' => $ses_alpha_val
    );
}

if ($metode_prediksi === 'auto' || $metode_prediksi === 'des' || $metode_prediksi === 'both') {
    // DES
    if ($auto_optimize === 'true') {
        $des_optimal = optimizeParameters($time_series_data, 'des');
        $des_alpha_val = $des_optimal['alpha'];
        $des_beta_val = $des_optimal['beta'];
    } else {
        $des_alpha_val = $des_alpha;
        $des_beta_val = $des_beta;
    }
    
    $des_result = doubleExponentialSmoothing($time_series_data, $des_alpha_val, $des_beta_val);
    $des_future = forecastDES($des_result['level'], $des_result['trend'], $periode_prediksi);
    $des_mape = calculateMAPE(array_slice($time_series_data, 1), array_slice($des_result['forecast'], 0, count($time_series_data)-1));
    
    $results['des'] = array(
        'future' => $des_future,
        'mape' => $des_mape,
        'alpha' => $des_alpha_val,
        'beta' => $des_beta_val
    );
}

// Tentukan metode terbaik untuk mode auto
$best_method = 'ses';
if ($metode_prediksi === 'auto' && isset($results['ses']) && isset($results['des'])) {
    $best_method = ($results['ses']['mape'] <= $results['des']['mape']) ? 'ses' : 'des';
}

// Generate future labels
$future_labels = array();
$last_date = end($dataset)['tanggal_lengkap'];
for ($i = 1; $i <= $periode_prediksi; $i++) {
    $future_date = date('Y-m-d', strtotime($last_date . " +$i days"));
    $future_labels[] = $future_date;
}

// Info filter
$periode_name = ($periode_filter == 'all') ? 'Semua Data' : "Tahun $periode_filter";
$bulan_name = ($bulan_filter == 'all') ? 'Semua Bulan' : $bulan_filter;
?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Prediksi /</span> Hasil Prediksi Kunjungan Pasien
        </h4>

        <!-- Header Info -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-primary">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="text-white mb-2">Prediksi Kunjungan Pasien - <?= $periode_prediksi ?> Hari ke Depan</h5>
                                <p class="mb-0">
                                    Data: <?= count($time_series_data) ?> periode | 
                                    Filter: <?= htmlspecialchars($periode_name) ?> - <?= htmlspecialchars($bulan_name) ?>
                                    <?php if ($metode_prediksi === 'auto'): ?>
                                        | Metode Terpilih: <?= strtoupper($best_method) ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <a href="index.php" class="btn btn-light">
                                <i class="bx bx-arrow-back me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Summary -->
        <?php if ($metode_prediksi === 'auto'): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-<?= $best_method == 'ses' ? 'primary' : 'success' ?>">
                    <h6 class="alert-heading">
                        <i class="bx bx-check-circle me-2"></i>
                        Metode Terpilih: <?= $best_method == 'ses' ? 'Single Exponential Smoothing (SES)' : 'Double Exponential Smoothing (DES)' ?>
                    </h6>
                    <p class="mb-0">
                        Dipilih berdasarkan akurasi terbaik (MAPE: <?= number_format($results[$best_method]['mape'], 2) ?>%) dari data historis.
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Prediction Results -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Hasil Prediksi</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr class="text-center">
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <?php if ($metode_prediksi === 'ses' || ($metode_prediksi === 'auto' && $best_method === 'ses')): ?>
                                            <th>Prediksi SES</th>
                                        <?php endif; ?>
                                        <?php if ($metode_prediksi === 'des' || ($metode_prediksi === 'auto' && $best_method === 'des')): ?>
                                            <th>Prediksi DES</th>
                                        <?php endif; ?>
                                        <?php if ($metode_prediksi === 'both'): ?>
                                            <th>Prediksi SES</th>
                                            <th>Prediksi DES</th>
                                            <th>Selisih</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php for ($i = 0; $i < $periode_prediksi; $i++): ?>
                                    <tr class="text-center">
                                        <td><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($future_labels[$i]) ?></td>
                                        
                                        <?php if ($metode_prediksi === 'ses' || ($metode_prediksi === 'auto' && $best_method === 'ses')): ?>
                                            <td><span class="badge bg-primary"><?= $results['ses']['future'][$i] ?> pasien</span></td>
                                        <?php endif; ?>
                                        
                                        <?php if ($metode_prediksi === 'des' || ($metode_prediksi === 'auto' && $best_method === 'des')): ?>
                                            <td><span class="badge bg-success"><?= $results['des']['future'][$i] ?> pasien</span></td>
                                        <?php endif; ?>
                                        
                                        <?php if ($metode_prediksi === 'both'): ?>
                                            <td><span class="badge bg-primary"><?= $results['ses']['future'][$i] ?> pasien</span></td>
                                            <td><span class="badge bg-success"><?= $results['des']['future'][$i] ?> pasien</span></td>
                                            <td><?= abs($results['ses']['future'][$i] - $results['des']['future'][$i]) ?></td>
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

        <!-- Method Performance -->
        <div class="row mb-4">
            <?php if (isset($results['ses'])): ?>
            <div class="col-md-<?= isset($results['des']) ? '6' : '12' ?>">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">Single Exponential Smoothing (SES)</h6>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="text-primary"><?= number_format($results['ses']['mape'], 2) ?>%</h3>
                        <p class="mb-2">MAPE (Akurasi)</p>
                        <p class="mb-0">Alpha: <?= $results['ses']['alpha'] ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (isset($results['des'])): ?>
            <div class="col-md-<?= isset($results['ses']) ? '6' : '12' ?>">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">Double Exponential Smoothing (DES)</h6>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="text-success"><?= number_format($results['des']['mape'], 2) ?>%</h3>
                        <p class="mb-2">MAPE (Akurasi)</p>
                        <p class="mb-0">Alpha: <?= $results['des']['alpha'] ?> | Beta: <?= $results['des']['beta'] ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Simple Chart -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Grafik Prediksi</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="predictionChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Simple Summary -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h6>Ringkasan:</h6>
                        <?php 
                        $method = ($metode_prediksi === 'auto') ? $best_method : ($metode_prediksi === 'both' ? 'ses' : $metode_prediksi);
                        $avg = array_sum($results[$method]['future']) / count($results[$method]['future']);
                        $total = array_sum($results[$method]['future']);
                        ?>
                        <p>• Rata-rata kunjungan: <strong><?= number_format($avg, 1) ?> pasien/hari</strong></p>
                        <p>• Total prediksi <?= $periode_prediksi ?> hari: <strong><?= number_format($total) ?> pasien</strong></p>
                        <p class="mb-0">• Akurasi model: <strong><?= number_format($results[$method]['mape'], 1) ?>% error</strong></p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data untuk chart
    const futureLabels = <?= json_encode($future_labels) ?>;
    
    <?php if (isset($results['ses'])): ?>
    const sesFuture = <?= json_encode($results['ses']['future']) ?>;
    <?php endif; ?>
    
    <?php if (isset($results['des'])): ?>
    const desFuture = <?= json_encode($results['des']['future']) ?>;
    <?php endif; ?>

    // Chart sederhana
    const ctx = document.getElementById('predictionChart').getContext('2d');
    const datasets = [];
    
    <?php if ($metode_prediksi === 'ses' || ($metode_prediksi === 'auto' && $best_method === 'ses') || $metode_prediksi === 'both'): ?>
    datasets.push({
        label: 'Prediksi SES',
        data: sesFuture,
        borderColor: 'rgb(54, 162, 235)',
        backgroundColor: 'rgba(54, 162, 235, 0.1)',
        borderWidth: 2,
        fill: true
    });
    <?php endif; ?>
    
    <?php if ($metode_prediksi === 'des' || ($metode_prediksi === 'auto' && $best_method === 'des') || $metode_prediksi === 'both'): ?>
    datasets.push({
        label: 'Prediksi DES',
        data: desFuture,
        borderColor: 'rgb(75, 192, 192)',
        backgroundColor: 'rgba(75, 192, 192, 0.1)',
        borderWidth: 2,
        fill: false
    });
    <?php endif; ?>

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: futureLabels,
            datasets: datasets
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Prediksi Kunjungan Pasien - <?= $periode_prediksi ?> Hari'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Pasien'
                    }
                }
            }
        }
    });
});
</script>

<?php include '../layout/footers.php'; ?>
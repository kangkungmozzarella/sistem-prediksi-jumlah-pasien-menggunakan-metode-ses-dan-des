<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 mb-4 order-0">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Selamat Datang di Sistem Prediksi Kunjungan Pasien!</h5>
                                <p class="mb-4">
                                    Sistem Prediksi Kunjungan Pasien Puskesmas Banda Sakti menggunakan Single dan Double Exponential Smoothing
                                </p>
                                <small class="text-muted">Data historis 2023-2025 | SES & DES Algorithm | MAE & MAPE Evaluation</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="col-lg-3 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Total Data</p>
                                <?php
                                $query = "SELECT COUNT(*) as total FROM tbl_dataset";
                                $result = $koneksi->query($query);
                                $row = $result->fetch_assoc();
                                $total_data = $row['total'];
                                ?>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2"><?= number_format($total_data) ?></h4>
                                </div>
                                <small class="text-muted">Data kunjungan</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-primary rounded p-2">
                                    <i class="bx bx-data bx-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Rata-rata Pasien</p>
                                <?php
                                $query = "SELECT AVG(jumlah_pasien) as rata_pasien FROM tbl_dataset WHERE jumlah_pasien > 0";
                                $result = $koneksi->query($query);
                                $row = $result->fetch_assoc();
                                $rata_pasien = $row['rata_pasien'];
                                ?>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2"><?= number_format($rata_pasien, 1) ?></h4>
                                </div>
                                <small class="text-muted">Pasien per hari</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-success rounded p-2">
                                    <i class="bx bx-user bx-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Periode Data</p>
                                <?php
                                $query = "SELECT 
                                    COUNT(DISTINCT CONCAT(tahun, '-', bulan)) as total_periode,
                                    MIN(tahun) as tahun_mulai,
                                    MAX(tahun) as tahun_akhir
                                    FROM tbl_dataset";
                                $result = $koneksi->query($query);
                                $row = $result->fetch_assoc();
                                $total_periode = $row['total_periode'];
                                $periode_range = $row['tahun_mulai'] . '-' . $row['tahun_akhir'];
                                ?>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2"><?= $total_periode ?></h4>
                                </div>
                                <small class="text-muted"><?= $periode_range ?></small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-info rounded p-2">
                                    <i class="bx bx-calendar bx-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Puncak Kunjungan</p>
                                <?php
                                $query = "SELECT MAX(jumlah_pasien) as max_pasien FROM tbl_dataset";
                                $result = $koneksi->query($query);
                                $row = $result->fetch_assoc();
                                $max_pasien = $row['max_pasien'];
                                ?>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2"><?= number_format($max_pasien) ?></h4>
                                </div>
                                <small class="text-muted">Pasien (maksimal)</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-warning rounded p-2">
                                    <i class="bx bx-trending-up bx-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kunjungan Terbaru per Bulan -->
            <div class="col-md-6 col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Kunjungan Terbaru per Bulan</h5>
                        <small class="text-muted">Data rata-rata bulanan tahun terbaru</small>
                    </div>
                    <div class="card-body">
                        <?php
                        $query = "SELECT 
                            bulan,
                            AVG(jumlah_pasien) as avg_pasien
                            FROM tbl_dataset 
                            WHERE tahun = (SELECT MAX(tahun) FROM tbl_dataset)
                            AND jumlah_pasien > 0
                            GROUP BY bulan
                            ORDER BY FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')
                            LIMIT 6";
                        $result = $koneksi->query($query);
                        
                        $colors = ['primary', 'success', 'info', 'warning', 'danger', 'secondary'];
                        $index = 0;
                        while($row = $result->fetch_assoc()) {
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-<?= $colors[$index % 6] ?> rounded-pill me-2"><?= substr($row['bulan'], 0, 3) ?></span>
                                <span><?= $row['bulan'] ?></span>
                            </div>
                            <div class="fw-bold text-<?= $colors[$index % 6] ?>"><?= number_format($row['avg_pasien'], 1) ?> pasien</div>
                        </div>
                        <?php 
                            $index++;
                        } ?>
                    </div>
                </div>
            </div>

            <!-- Top 5 Hari dengan Kunjungan Tertinggi -->
            <div class="col-md-6 col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Top 5 Kunjungan Tertinggi</h5>
                        <small class="text-muted">Hari dengan kunjungan pasien terbanyak</small>
                    </div>
                    <div class="card-body">
                        <?php
                        $query = "SELECT tanggal_lengkap, periode, jumlah_pasien FROM tbl_dataset WHERE jumlah_pasien > 0 ORDER BY jumlah_pasien DESC LIMIT 5";
                        $result = $koneksi->query($query);
                        $colors = ['danger', 'warning', 'info', 'success', 'primary'];
                        $index = 0;
                        while($row = $result->fetch_assoc()) {
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-<?= $colors[$index] ?> rounded-pill me-2"><?= $index + 1 ?></span>
                                <div>
                                    <div class="fw-bold"><?= date('d M Y', strtotime($row['tanggal_lengkap'])) ?></div>
                                    <small class="text-muted"><?= $row['periode'] ?></small>
                                </div>
                            </div>
                            <div class="fw-bold text-<?= $colors[$index] ?>"><?= number_format($row['jumlah_pasien']) ?> pasien</div>
                        </div>
                        <?php 
                            $index++;
                        } 
                        ?>
                    </div>
                </div>
            </div>

            <!-- Trend Kunjungan Pasien Per Tahun -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0">Trend Kunjungan Pasien</h5>
                        <small class="text-muted">Rata-rata kunjungan per tahun</small>
                    </div>
                    <div class="card-body">
                        <?php
                        $query = "SELECT 
                            tahun,
                            AVG(jumlah_pasien) as avg_pasien
                            FROM tbl_dataset 
                            WHERE jumlah_pasien > 0
                            GROUP BY tahun 
                            ORDER BY tahun ASC";
                        $result = $koneksi->query($query);
                        $trend_years = [];
                        $trend_pasien = [];
                        while($row = $result->fetch_assoc()) {
                            $trend_years[] = $row['tahun'];
                            $trend_pasien[] = $row['avg_pasien'];
                        }
                        ?>
                        <canvas id="trendChart" height="100"></canvas>
                    </div>
                </div>
            </div>

            <!-- Distribusi Kunjungan per Bulan -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Distribusi Kunjungan per Bulan</h5>
                        <small class="text-muted">Rata-rata seluruh periode</small>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlyChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Statistik Kunjungan -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Statistik Kunjungan</h5>
                        <small class="text-muted">Analisis variasi kunjungan pasien</small>
                    </div>
                    <div class="card-body">
                        <?php
                        $query = "SELECT 
                            MIN(jumlah_pasien) as min_pasien,
                            MAX(jumlah_pasien) as max_pasien,
                            AVG(jumlah_pasien) as avg_pasien,
                            STDDEV(jumlah_pasien) as std_pasien
                            FROM tbl_dataset
                            WHERE jumlah_pasien > 0";
                        $result = $koneksi->query($query);
                        $stats = $result->fetch_assoc();
                        
                        $stat_data = [
                            ['label' => 'Minimum', 'value' => $stats['min_pasien'], 'color' => 'success'],
                            ['label' => 'Rata-rata', 'value' => $stats['avg_pasien'], 'color' => 'primary'],
                            ['label' => 'Maksimum', 'value' => $stats['max_pasien'], 'color' => 'danger'],
                            ['label' => 'Std Deviasi', 'value' => $stats['std_pasien'], 'color' => 'warning']
                        ];
                        
                        $max_value = $stats['max_pasien'];
                        
                        foreach($stat_data as $data) {
                            $percentage = ($data['value'] / $max_value) * 100;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span><?= $data['label'] ?></span>
                                <span class="fw-bold"><?= number_format($data['value'], $data['label'] == 'Rata-rata' || $data['label'] == 'Std Deviasi' ? 1 : 0) ?> pasien</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-<?= $data['color'] ?>" role="progressbar" 
                                     style="width: <?= $percentage ?>%" aria-valuenow="<?= $percentage ?>" 
                                     aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Tahunan -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Ringkasan Data per Tahun</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        <th>Tahun</th>
                                        <th>Total Hari</th>
                                        <th>Total Kunjungan</th>
                                        <th>Rata-rata/Hari</th>
                                        <th>Kunjungan Tertinggi</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT 
                                        tahun,
                                        COUNT(*) as total_hari,
                                        SUM(jumlah_pasien) as total_pasien,
                                        AVG(jumlah_pasien) as avg_pasien,
                                        MAX(jumlah_pasien) as max_pasien
                                        FROM tbl_dataset 
                                        GROUP BY tahun 
                                        ORDER BY tahun ASC";
                                    $result = $koneksi->query($query);
                                    while($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr class="text-center">
                                        <td><strong><?= $row['tahun'] ?></strong></td>
                                        <td><?= number_format($row['total_hari']) ?> hari</td>
                                        <td><?= number_format($row['total_pasien']) ?> pasien</td>
                                        <td><?= number_format($row['avg_pasien'], 1) ?> pasien</td>
                                        <td><?= number_format($row['max_pasien']) ?> pasien</td>
                                        <td>
                                            <?php if ($row['tahun'] == date('Y')): ?>
                                                <span class="badge bg-primary">Current</span>
                                            <?php elseif ($row['tahun'] < date('Y')): ?>
                                                <span class="badge bg-success">Complete</span>
                                            <?php else: ?>
                                                <span class="badge bg-info">Future</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="../dataset/" class="btn btn-outline-primary w-100">
                                    <i class="bx bx-data me-2"></i>
                                    Kelola Dataset Kunjungan
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="../prediksi/" class="btn btn-outline-info w-100">
                                    <i class="bx bx-health me-2"></i>
                                    Prediksi Kunjungan Masa Depan
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="../algoritma/" class="btn btn-outline-success w-100">
                                    <i class="bx bx-math me-2"></i>
                                    Analisis Algoritma SES vs DES
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="../tentang/" class="btn btn-outline-warning w-100">
                                    <i class="bx bx-help-circle me-2"></i>
                                    Tentang Sistem
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content-backdrop fade"></div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Trend Chart
    const ctx1 = document.getElementById('trendChart').getContext('2d');
    const trendData = {
        labels: <?= json_encode($trend_years) ?>,
        datasets: [{
            label: 'Rata-rata Kunjungan Pasien',
            data: <?= json_encode($trend_pasien) ?>,
            borderColor: 'rgb(13, 110, 253)',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            borderWidth: 3,
            tension: 0.4,
            fill: true
        }]
    };

    new Chart(ctx1, {
        type: 'line',
        data: trendData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Pasien'
                    },
                    ticks: {
                        callback: function(value) {
                            return Math.round(value) + ' pasien';
                        }
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Tahun'
                    }
                }
            }
        }
    });

    // Monthly Distribution Chart
    const ctx2 = document.getElementById('monthlyChart').getContext('2d');
    
    <?php
    $monthly_query = "SELECT 
        bulan,
        AVG(jumlah_pasien) as avg_pasien
        FROM tbl_dataset 
        WHERE jumlah_pasien > 0
        GROUP BY bulan
        ORDER BY FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')";
    $monthly_result = $koneksi->query($monthly_query);
    $monthly_labels = [];
    $monthly_data = [];
    while($row = $monthly_result->fetch_assoc()) {
        $monthly_labels[] = substr($row['bulan'], 0, 3);
        $monthly_data[] = $row['avg_pasien'];
    }
    ?>
    
    const monthlyData = {
        labels: <?= json_encode($monthly_labels) ?>,
        datasets: [{
            label: 'Rata-rata Kunjungan',
            data: <?= json_encode($monthly_data) ?>,
            backgroundColor: [
                'rgba(255, 99, 132, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(255, 205, 86, 0.8)',
                'rgba(75, 192, 192, 0.8)',
                'rgba(153, 102, 255, 0.8)',
                'rgba(255, 159, 64, 0.8)',
                'rgba(199, 199, 199, 0.8)',
                'rgba(83, 102, 255, 0.8)',
                'rgba(255, 99, 255, 0.8)',
                'rgba(99, 255, 132, 0.8)',
                'rgba(255, 132, 99, 0.8)',
                'rgba(132, 99, 255, 0.8)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 205, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(199, 199, 199, 1)',
                'rgba(83, 102, 255, 1)',
                'rgba(255, 99, 255, 1)',
                'rgba(99, 255, 132, 1)',
                'rgba(255, 132, 99, 1)',
                'rgba(132, 99, 255, 1)'
            ],
            borderWidth: 2
        }]
    };

    new Chart(ctx2, {
        type: 'bar',
        data: monthlyData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Pasien'
                    },
                    ticks: {
                        callback: function(value) {
                            return Math.round(value) + ' pasien';
                        }
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Bulan'
                    }
                }
            }
        }
    });
});
</script>

<?php include '../layout/footers.php'; ?>
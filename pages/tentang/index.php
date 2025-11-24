<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<div class="content-wrapper">
   <div class="container-xxl flex-grow-1 container-p-y">
       <div class="row">
           <div class="col-12">
               <div class="card mb-4">
                   <div class="card-header">
                       <h4 class="card-title">Tentang Sistem</h4>
                   </div>
                   <div class="card-body">
                       <h5>Prediksi Kunjungan Pasien menggunakan Single dan Double Exponential Smoothing</h5>
                       <p>
                           Website ini merupakan implementasi dari penelitian tentang penerapan metode 
                           <strong>Single Exponential Smoothing</strong> dan <strong>Double Exponential Smoothing</strong> 
                           untuk memprediksi jumlah kunjungan pasien di Puskesmas Banda Sakti berdasarkan data historis 
                           kunjungan periode 2023-2025.
                       </p>

                       <h5 class="mt-4">Metode Exponential Smoothing</h5>
                       <p>
                           Exponential Smoothing adalah metode peramalan time series yang memberikan bobot lebih besar 
                           pada observasi terbaru. Sistem ini menggunakan dua varian metode untuk perbandingan akurasi 
                           prediksi jumlah kunjungan pasien.
                       </p>

                       <h6 class="mt-3">Single Exponential Smoothing:</h6>
                       <ul>
                           <li>Cocok untuk data kunjungan pasien tanpa trend musiman yang jelas</li>
                           <li>Menggunakan parameter alpha (α) untuk mengatur pengaruh data kunjungan terbaru</li>
                           <li>Formula: F(t+1) = α × X(t) + (1-α) × F(t)</li>
                           <li>Implementasi sederhana dan komputasi cepat</li>
                           <li>Efektif untuk prediksi kunjungan jangka pendek (1-30 hari)</li>
                       </ul>

                       <h6 class="mt-3">Double Exponential Smoothing (Holt's Method):</h6>
                       <ul>
                           <li>Dapat menangani data kunjungan dengan trend naik/turun</li>
                           <li>Menggunakan dua parameter: alpha (α) untuk level dan beta (β) untuk trend</li>
                           <li>Lebih akurat untuk data kunjungan yang memiliki kecenderungan peningkatan/penurunan</li>
                           <li>Cocok untuk prediksi kunjungan jangka menengah (30-90 hari)</li>
                           <li>Memberikan hasil yang lebih stabil untuk data kunjungan yang fluktuatif</li>
                       </ul>

                       <h6 class="mt-3">Tahapan Proses Prediksi:</h6>
                       <ol>
                           <li>Preprocessing Data
                               <ul>
                                   <li>Normalisasi data kunjungan pasien harian</li>
                                   <li>Validasi dan cleaning data historis kunjungan</li>
                                   <li>Konversi data ke format numerik untuk pemrosesan</li>
                               </ul>
                           </li>
                           <li>Pemilihan Parameter Optimal
                               <ul>
                                   <li>Optimasi parameter α untuk Single ES</li>
                                   <li>Optimasi parameter α dan β untuk Double ES</li>
                                   <li>Grid search untuk mencari parameter terbaik</li>
                               </ul>
                           </li>
                           <li>Pembentukan Model
                               <ul>
                                   <li>Training model dengan data kunjungan historis 2023-2025</li>
                                   <li>Validasi model dengan data testing</li>
                                   <li>Perbandingan performa kedua metode</li>
                               </ul>
                           </li>
                           <li>Evaluasi Akurasi
                               <ul>
                                   <li>Mean Absolute Error (MAE)</li>
                                   <li>Mean Absolute Percentage Error (MAPE)</li>
                               </ul>
                           </li>
                           <li>Prediksi Masa Depan
                               <ul>
                                   <li>Forecast jumlah kunjungan pasien untuk periode mendatang</li>
                                   <li>Visualisasi trend prediksi kunjungan</li>
                                   <li>Analisis confidence interval</li>
                               </ul>
                           </li>
                       </ol>

                       <h5 class="mt-4">Dataset Kunjungan Pasien</h5>
                       <p>Sistem ini menggunakan data historis kunjungan pasien Puskesmas Banda Sakti dengan spesifikasi:</p>
                       <ul>
                           <li><strong>Periode Data:</strong> Januari 2023 - Juli 2025 (2,5 tahun)</li>
                           <li><strong>Lokasi:</strong> Puskesmas Banda Sakti, Lhokseumawe</li>
                           <li><strong>Jenis Data:</strong> Jumlah kunjungan pasien harian</li>
                           <li><strong>Total Data Points:</strong> 826 data kunjungan</li>
                           <li><strong>Frekuensi:</strong> Data harian (tidak termasuk hari libur tertentu)</li>
                           <li><strong>Range Kunjungan:</strong> 0 - 459 pasien per hari</li>
                           <li><strong>Rata-rata Kunjungan:</strong> 156 pasien per hari</li>
                       </ul>

                       <h6 class="mt-3">Distribusi Data Per Tahun:</h6>
                       <div class="row mb-3">
                           <div class="col-md-4">
                               <div class="card border-primary">
                                   <div class="card-body text-center">
                                       <h4 class="text-primary">315 hari</h4>
                                       <p class="mb-0"><strong>Tahun 2023</strong></p>
                                       <small class="text-muted">Data lengkap</small>
                                   </div>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="card border-success">
                                   <div class="card-body text-center">
                                       <h4 class="text-success">311 hari</h4>
                                       <p class="mb-0"><strong>Tahun 2024</strong></p>
                                       <small class="text-muted">Data lengkap</small>
                                   </div>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="card border-info">
                                   <div class="card-body text-center">
                                       <h4 class="text-info">200 hari</h4>
                                       <p class="mb-0"><strong>Tahun 2025</strong></p>
                                       <small class="text-muted">Januari - Juli</small>
                                   </div>
                               </div>
                           </div>
                       </div>

                       <h6 class="mt-3">Profil Puskesmas Banda Sakti:</h6>
                       <div class="row">
                           <div class="col-md-4">
                               <div class="card border-primary">
                                   <div class="card-body text-center">
                                       <i class="bx bx-building-house display-4 text-primary mb-3"></i>
                                       <h6 class="card-title">Kapasitas</h6>
                                       <p class="card-text">Melayani hingga 459 pasien per hari dengan rata-rata 156 pasien/hari</p>
                                   </div>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="card border-success">
                                   <div class="card-body text-center">
                                       <i class="bx bx-user-plus display-4 text-success mb-3"></i>
                                       <h6 class="card-title">Pelayanan</h6>
                                       <p class="card-text">Operasional 6-7 hari per minggu dengan variasi kunjungan musiman</p>
                                   </div>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="card border-info">
                                   <div class="card-body text-center">
                                       <i class="bx bx-map display-4 text-info mb-3"></i>
                                       <h6 class="card-title">Cakupan</h6>
                                       <p class="card-text">Melayani wilayah Banda Sakti dan sekitarnya, Lhokseumawe</p>
                                   </div>
                               </div>
                           </div>
                       </div>

                       <h6 class="mt-3">Karakteristik Kunjungan Berdasarkan Data:</h6>
                       <div class="row">
                           <div class="col-md-3">
                               <div class="text-center p-3 border rounded">
                                   <h5 class="text-danger">Puncak</h5>
                                   <p class="mb-0">Hingga 459 pasien</p>
                               </div>
                           </div>
                           <div class="col-md-3">
                               <div class="text-center p-3 border rounded">
                                   <h5 class="text-success">Rata-rata</h5>
                                   <p class="mb-0">156 pasien/hari</p>
                               </div>
                           </div>
                           <div class="col-md-3">
                               <div class="text-center p-3 border rounded">
                                   <h5 class="text-primary">Minimum</h5>
                                   <p class="mb-0">0 pasien (libur)</p>
                               </div>
                           </div>
                           <div class="col-md-3">
                               <div class="text-center p-3 border rounded">
                                   <h5 class="text-warning">Variasi</h5>
                                   <p class="mb-0">Fluktuatif harian</p>
                               </div>
                           </div>
                       </div>

                       <h5 class="mt-4">Fitur Sistem</h5>
                       <div class="row">
                           <div class="col-md-6">
                               <h6>Analisis Data:</h6>
                               <ul>
                                   <li>Visualisasi trend kunjungan pasien historis</li>
                                   <li>Perbandingan pola kunjungan per periode</li>
                                   <li>Analisis fluktuasi kunjungan harian/bulanan</li>
                                   <li>Deteksi anomali kunjungan (lonjakan/penurunan drastis)</li>
                               </ul>
                           </div>
                           <div class="col-md-6">
                               <h6>Prediksi Kunjungan:</h6>
                               <ul>
                                   <li>Forecast 7-365 hari ke depan</li>
                                   <li>Perbandingan akurasi Single vs Double ES</li>
                                   <li>Confidence interval untuk prediksi</li>
                                   <li>Export hasil prediksi ke CSV/Excel</li>
                               </ul>
                           </div>
                       </div>

                       <h5 class="mt-4">Manfaat Sistem</h5>
                       <ul>
                           <li><strong>Perencanaan SDM:</strong> Mengatur jadwal dokter dan perawat berdasarkan prediksi kunjungan</li>
                           <li><strong>Manajemen Stok:</strong> Persiapan ketersediaan obat dan alat medis sesuai prediksi</li>
                           <li><strong>Optimasi Operasional:</strong> Mengatur jam buka dan alokasi ruangan berdasarkan prediksi</li>
                           <li><strong>Perencanaan Anggaran:</strong> Estimasi kebutuhan operasional berdasarkan volume kunjungan</li>
                           <li><strong>Analisis Beban Kerja:</strong> Evaluasi kapasitas pelayanan dan kebutuhan pengembangan</li>
                       </ul>

                       <div class="mt-4">
                           <h5>Informasi Penelitian</h5>
                           <div class="card bg-light">
                               <div class="card-body">
                                   <div class="row">
                                       <div class="col-md-6">
                                           <p class="mb-2"><strong>Judul Penelitian:</strong></p>
                                           <p class="mb-3">Perbandingan Metode Single Exponential Smoothing dan Double Exponential Smoothing untuk Prediksi Kunjungan Pasien Puskesmas</p>
                                           <p class="mb-2"><strong>Metrik Evaluasi:</strong></p>
                                           <p class="mb-0">MAE, MAPE</p>
                                       </div>
                                       <div class="col-md-6">
                                           <p class="mb-2"><strong>Periode Data:</strong></p>
                                           <p class="mb-3">2023-2025 (Data Historis 2,5 Tahun)</p>
                                           <p class="mb-2"><strong>Sumber Data:</strong></p>
                                           <p class="mb-0">Puskesmas Banda Sakti, Lhokseumawe</p>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>

                       <h5 class="mt-4">Kelebihan Exponential Smoothing untuk Prediksi Kunjungan Pasien</h5>
                       <div class="row">
                           <div class="col-md-6">
                               <h6>Single ES:</h6>
                               <ul>
                                   <li>Responsif terhadap perubahan pola kunjungan terbaru</li>
                                   <li>Cocok untuk kunjungan pasien yang relatif stabil</li>
                                   <li>Komputasi cepat untuk prediksi real-time</li>
                                   <li>Parameter tuning yang sederhana</li>
                               </ul>
                           </div>
                           <div class="col-md-6">
                               <h6>Double ES:</h6>
                               <ul>
                                   <li>Dapat mengikuti trend peningkatan/penurunan kunjungan</li>
                                   <li>Lebih akurat untuk periode dengan fluktuasi tinggi</li>
                                   <li>Memberikan prediksi jangka menengah yang baik</li>
                                   <li>Robust terhadap data outlier kunjungan</li>
                               </ul>
                           </div>
                       </div>

                       <h5 class="mt-4">Implementasi untuk Manajemen Puskesmas</h5>
                       <div class="row">
                           <div class="col-md-4">
                               <div class="card border-primary">
                                   <div class="card-header bg-primary text-white">
                                       <h6 class="mb-0">Perencanaan Harian</h6>
                                   </div>
                                   <div class="card-body">
                                       <ul class="list-unstyled mb-0">
                                           <li>• Jadwal dokter</li>
                                           <li>• Ketersediaan perawat</li>
                                           <li>• Persiapan ruang tunggu</li>
                                           <li>• Stok obat harian</li>
                                       </ul>
                                   </div>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="card border-success">
                                   <div class="card-header bg-success text-white">
                                       <h6 class="mb-0">Perencanaan Mingguan</h6>
                                   </div>
                                   <div class="card-body">
                                       <ul class="list-unstyled mb-0">
                                           <li>• Rotasi shift petugas</li>
                                           <li>• Pengadaan obat</li>
                                           <li>• Program kesehatan</li>
                                           <li>• Maintenance fasilitas</li>
                                       </ul>
                                   </div>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="card border-info">
                                   <div class="card-header bg-info text-white">
                                       <h6 class="mb-0">Perencanaan Bulanan</h6>
                                   </div>
                                   <div class="card-body">
                                       <ul class="list-unstyled mb-0">
                                           <li>• Anggaran operasional</li>
                                           <li>• Evaluasi kinerja</li>
                                           <li>• Pengembangan layanan</li>
                                           <li>• Pelatihan SDM</li>
                                       </ul>
                                   </div>
                               </div>
                           </div>
                       </div>

                       <div class="mt-4">
                           <h5>Disclaimer</h5>
                           <div class="alert alert-warning">
                               <p class="mb-0">
                                   <strong>Penting:</strong> Hasil prediksi kunjungan pasien yang dihasilkan oleh sistem ini 
                                   merupakan proyeksi statistik berdasarkan data historis dan tidak menjamin keakuratan 100%. 
                                   Kunjungan pasien dipengaruhi oleh banyak faktor eksternal seperti kondisi cuaca, 
                                   wabah penyakit, hari libur nasional, dan kondisi sosial-ekonomi masyarakat. 
                                   Hasil prediksi sebaiknya digunakan sebagai referensi dan dikombinasikan dengan 
                                   pertimbangan medis serta kebijakan manajemen dalam pengambilan keputusan operasional puskesmas.
                               </p>
                           </div>
                       </div>

                       <div class="mt-4">
                           <h5>Kontak & Dukungan</h5>
                           <div class="card bg-light">
                               <div class="card-body">
                                   <div class="row">
                                       <div class="col-md-6">
                                           <p class="mb-2"><strong>Puskesmas Banda Sakti:</strong></p>
                                           <p class="mb-1">Jl. Banda Sakti, Lhokseumawe</p>
                                           <p class="mb-3">Aceh, Indonesia</p>
                                       </div>
                                       <div class="col-md-6">
                                           <p class="mb-2"><strong>Untuk Dukungan Teknis:</strong></p>
                                           <p class="mb-1">Hubungi bagian IT Puskesmas</p>
                                           <p class="mb-0">atau Administrator Sistem</p>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
</div>

<?php include '../layout/footers.php'; ?>
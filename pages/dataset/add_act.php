<?php
include '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Tangkap data dari form
        $tanggal_lengkap = mysqli_real_escape_string($koneksi, trim($_POST['tanggal_lengkap']));
        $tanggal = (int)$_POST['tanggal'];
        $bulan = mysqli_real_escape_string($koneksi, trim($_POST['bulan']));
        $tahun = (int)$_POST['tahun'];
        $jumlah_pasien = (int)$_POST['jumlah_pasien'];
        $periode = mysqli_real_escape_string($koneksi, trim($_POST['periode']));

        // Validasi input dasar
        if (empty($tanggal_lengkap) || empty($bulan) || empty($periode)) {
            throw new Exception("Tanggal lengkap, bulan, dan periode tidak boleh kosong!");
        }

        // Validasi tanggal
        if ($tanggal < 1 || $tanggal > 31) {
            throw new Exception("Tanggal harus antara 1-31!");
        }

        // Validasi tahun
        if ($tahun < 2000 || $tahun > 2050) {
            throw new Exception("Tahun harus antara 2000-2050!");
        }

        // Validasi bulan
        $valid_months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        if (!in_array($bulan, $valid_months)) {
            throw new Exception("Bulan tidak valid!");
        }

        // Validasi jumlah pasien tidak boleh negatif
        if ($jumlah_pasien < 0) {
            throw new Exception("Jumlah pasien tidak boleh negatif!");
        }

        // Validasi maksimal jumlah pasien (untuk mencegah input error)
        $max_pasien = 2000; // Maksimal 2000 pasien per hari
        if ($jumlah_pasien > $max_pasien) {
            throw new Exception("Jumlah pasien terlalu tinggi! Maksimal $max_pasien pasien per hari");
        }

        // Validasi tanggal lengkap tidak kosong
        if (empty($tanggal_lengkap)) {
            throw new Exception("Tanggal lengkap tidak boleh kosong!");
        }

        // Mulai transaksi database
        mysqli_autocommit($koneksi, false);

        // Cek duplikasi berdasarkan tanggal_lengkap
        $check_duplicate = mysqli_query($koneksi, 
            "SELECT id FROM tbl_dataset WHERE tanggal_lengkap = '$tanggal_lengkap'");
        
        if (!$check_duplicate) {
            throw new Exception("Error dalam query database: " . mysqli_error($koneksi));
        }
        
        if (mysqli_num_rows($check_duplicate) > 0) {
            throw new Exception("Data untuk tanggal $tanggal_lengkap sudah ada!");
        }

        // Insert data ke database
        $sql = "INSERT INTO tbl_dataset (tanggal_lengkap, tanggal, bulan, tahun, jumlah_pasien, periode) 
                VALUES ('$tanggal_lengkap', $tanggal, '$bulan', $tahun, $jumlah_pasien, '$periode')";

        $result = mysqli_query($koneksi, $sql);

        if ($result) {
            // Cek apakah data benar-benar berhasil diinsert
            $affected_rows = mysqli_affected_rows($koneksi);
            
            if ($affected_rows > 0) {
                // Commit transaksi
                mysqli_commit($koneksi);
                
                // Log untuk audit trail
                error_log("Patient Visit Prediction System - Dataset added: $tanggal_lengkap ($jumlah_pasien pasien) pada " . date('Y-m-d H:i:s'));
                
                // Success
                header("Location: index.php?alert=add");
                exit();
            } else {
                // Rollback jika tidak ada data yang diinsert
                mysqli_rollback($koneksi);
                throw new Exception("Tidak ada data yang berhasil disimpan.");
            }
        } else {
            // Rollback jika query gagal
            mysqli_rollback($koneksi);
            throw new Exception("Database Error: " . mysqli_error($koneksi));
        }

    } catch (Exception $e) {
        // Rollback pada error
        mysqli_rollback($koneksi);
        
        // Error handling
        error_log("Patient Visit Prediction System - Add Dataset Error: " . $e->getMessage());
        
        $error_message = urlencode($e->getMessage());
        header("Location: add.php?error=" . $error_message);
        exit();
    } finally {
        // Restore autocommit
        mysqli_autocommit($koneksi, true);
    }
} else {
    // Redirect jika bukan POST
    header("Location: add.php?error=" . urlencode("Akses tidak valid!"));
    exit();
}
?>
<?php
include '../../config/koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=" . urlencode("ID tidak valid!"));
    exit();
}

try {
    $id = (int)$_GET['id']; // Pastikan ID adalah integer untuk keamanan

    // Validasi apakah ID valid
    if ($id <= 0) {
        throw new Exception("ID tidak valid!");
    }

    // Mulai transaksi database
    mysqli_autocommit($koneksi, false);

    // Cek apakah data dengan ID tersebut ada di tbl_dataset
    $check_query = mysqli_query($koneksi, "SELECT tanggal_lengkap, periode, jumlah_pasien FROM tbl_dataset WHERE id = $id");
    
    if (!$check_query) {
        throw new Exception("Error dalam query database: " . mysqli_error($koneksi));
    }
    
    if (mysqli_num_rows($check_query) == 0) {
        throw new Exception("Data kunjungan pasien tidak ditemukan!");
    }

    $data = mysqli_fetch_assoc($check_query);
    $tanggal_lengkap = $data['tanggal_lengkap'];
    $periode = $data['periode'];
    $jumlah_pasien = $data['jumlah_pasien'];

    // Hapus data dari database tbl_dataset
    $delete_query = mysqli_query($koneksi, "DELETE FROM tbl_dataset WHERE id = $id");

    if ($delete_query) {
        // Cek apakah benar-benar ada data yang dihapus
        $affected_rows = mysqli_affected_rows($koneksi);
        
        if ($affected_rows > 0) {
            // Commit transaksi
            mysqli_commit($koneksi);
            
            // Log untuk audit trail sistem prediksi kunjungan pasien
            error_log("Patient Visit Prediction System - Dataset deleted: ID $id - $periode ($jumlah_pasien pasien) berhasil dihapus pada " . date('Y-m-d H:i:s'));
            
            // Redirect dengan pesan sukses
            header("Location: index.php?alert=hapus");
            exit();
        } else {
            // Rollback jika tidak ada data yang dihapus
            mysqli_rollback($koneksi);
            throw new Exception("Tidak ada data yang dihapus. Data mungkin sudah tidak ada.");
        }
    } else {
        // Rollback jika query gagal
        mysqli_rollback($koneksi);
        throw new Exception("Gagal menghapus data kunjungan pasien: " . mysqli_error($koneksi));
    }

} catch (Exception $e) {
    // Rollback pada error
    mysqli_rollback($koneksi);
    
    // Error handling dengan context sistem prediksi kunjungan pasien
    error_log("Patient Visit Prediction System - Error deleting dataset: " . $e->getMessage());
    
    $error_message = urlencode($e->getMessage());
    header("Location: index.php?error=" . $error_message);
    exit();
} finally {
    // Restore autocommit
    mysqli_autocommit($koneksi, true);
}
?>
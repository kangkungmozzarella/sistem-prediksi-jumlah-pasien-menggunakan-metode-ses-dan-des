<?php
include '../../config/koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=invalid_id");
    exit();
}

try {
    $id = (int)$_GET['id']; // Pastikan ID adalah integer untuk keamanan

    // Validasi apakah ID valid
    if ($id <= 0) {
        throw new Exception("ID tidak valid!");
    }

    // Cek apakah data dengan ID tersebut ada di tbl_user
    $check_query = mysqli_query($koneksi, "SELECT name, username, role FROM tbl_user WHERE id = $id");
    
    if (mysqli_num_rows($check_query) == 0) {
        throw new Exception("User tidak ditemukan dalam sistem prediksi harga emas!");
    }

    $data = mysqli_fetch_assoc($check_query);
    $name = $data['name'];
    $username = $data['username'];
    $role = $data['role'];

    // Cek apakah user yang akan dihapus adalah user yang sedang login
    session_start();
    if (isset($_SESSION['id']) && $_SESSION['id'] == $id) {
        throw new Exception("Tidak dapat menghapus akun sendiri!");
    }

    // Validasi khusus: Tidak bisa menghapus admin terakhir
    if ($role == 'admin') {
        $admin_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_user WHERE role = 'admin'");
        $admin_data = mysqli_fetch_assoc($admin_count);
        
        if ($admin_data['total'] <= 1) {
            throw new Exception("Tidak dapat menghapus Administrator terakhir! Sistem prediksi harga emas harus memiliki minimal 1 Administrator.");
        }
    }

    // Hapus data user dari database tbl_user
    $delete_query = mysqli_query($koneksi, "DELETE FROM tbl_user WHERE id = $id");

    if ($delete_query) {
        // Log untuk audit trail sistem prediksi harga emas
        $role_label = ($role == 'admin') ? 'Administrator' : 'Analyst';
        error_log("Gold Price Prediction System - User '$name' (username: $username, role: $role_label) dengan ID $id berhasil dihapus pada " . date('Y-m-d H:i:s'));
        
        // Redirect dengan pesan sukses
        header("Location: index.php?alert=hapus");
        exit();
    } else {
        throw new Exception("Gagal menghapus user dari sistem prediksi harga emas: " . mysqli_error($koneksi));
    }

} catch (Exception $e) {
    // Error handling dengan context sistem prediksi harga emas
    error_log("Gold Price Prediction System - Error deleting user: " . $e->getMessage());
    
    $error_message = urlencode($e->getMessage());
    header("Location: index.php?error=" . $error_message);
    exit();
}
?>
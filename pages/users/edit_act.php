<?php
include '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Mengambil data dari form
        $id = (int)$_POST['id'];
        $name = mysqli_real_escape_string($koneksi, trim($_POST['name']));
        $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
        $password = trim($_POST['password']);
        $role = mysqli_real_escape_string($koneksi, $_POST['role']);

        // Validasi input
        if (empty($name) || empty($username) || empty($role)) {
            throw new Exception("Semua field wajib diisi!");
        }

        if ($id <= 0) {
            throw new Exception("ID tidak valid!");
        }

        // Validasi panjang input
        if (strlen($name) < 3) {
            throw new Exception("Nama minimal 3 karakter!");
        }

        if (strlen($username) < 4) {
            throw new Exception("Username minimal 4 karakter!");
        }

        // Validasi role
        if (!in_array($role, ['user', 'admin'])) {
            throw new Exception("Role tidak valid! Hanya 'user' (Analyst) atau 'admin' (Administrator) yang diperbolehkan.");
        }

        // Validasi password jika diisi
        if (!empty($password) && strlen($password) < 6) {
            throw new Exception("Password minimal 6 karakter!");
        }

        // Validasi username format
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            throw new Exception("Username hanya boleh berisi huruf, angka, dan underscore!");
        }

        // Cek apakah user dengan ID ini ada di tbl_user
        $check_user = mysqli_query($koneksi, "SELECT id, role FROM tbl_user WHERE id = $id");
        if (mysqli_num_rows($check_user) == 0) {
            throw new Exception("User tidak ditemukan dalam sistem prediksi harga emas!");
        }
        
        $current_user = mysqli_fetch_assoc($check_user);

        // Cek apakah username sudah digunakan oleh user lain
        $check_username = mysqli_query($koneksi, "SELECT id FROM tbl_user WHERE username = '$username' AND id != $id");
        if (mysqli_num_rows($check_username) > 0) {
            throw new Exception("Username '$username' sudah digunakan oleh user lain!");
        }

        // Validasi khusus: Tidak bisa mengubah role admin terakhir
        if ($current_user['role'] == 'admin' && $role == 'user') {
            $admin_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_user WHERE role = 'admin'");
            $admin_data = mysqli_fetch_assoc($admin_count);
            
            if ($admin_data['total'] <= 1) {
                throw new Exception("Tidak dapat mengubah Administrator terakhir menjadi Analyst! Sistem harus memiliki minimal 1 Administrator.");
            }
        }

        // Cek jika password kosong, maka password tidak diubah
        if (empty($password)) {
            // Jika password kosong, ambil password lama
            $sql_password = mysqli_query($koneksi, "SELECT password FROM tbl_user WHERE id = $id");
            $data_password = mysqli_fetch_assoc($sql_password);
            $password_update = $data_password['password'];  // Gunakan password lama
        } else {
            // Hash password baru menggunakan MD5 untuk konsistensi dengan sistem
            $password_update = md5($password);
        }

        // Update data pengguna di tbl_user
        $query = "UPDATE tbl_user SET 
                    name = '$name', 
                    username = '$username', 
                    password = '$password_update', 
                    role = '$role' 
                  WHERE id = $id";
        
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            // Log activity (optional - bisa ditambahkan ke tabel log jika diperlukan)
            $log_message = "User '$username' berhasil diupdate dengan role '$role'";
            error_log("Gold Price Prediction System - Edit User: " . $log_message);
            
            // Update berhasil
            header("Location: index.php?alert=edit");
            exit();
        } else {
            throw new Exception("Database Error: " . mysqli_error($koneksi));
        }

    } catch (Exception $e) {
        // Error handling dengan logging
        error_log("Gold Price Prediction System - Edit User Error: " . $e->getMessage());
        
        $error_message = urlencode($e->getMessage());
        header("Location: edit.php?id=" . (int)$_POST['id'] . "&error=" . $error_message);
        exit();
    }
} else {
    // Redirect jika bukan POST
    header("Location: index.php?error=" . urlencode("Akses tidak valid!"));
    exit();
}
?>
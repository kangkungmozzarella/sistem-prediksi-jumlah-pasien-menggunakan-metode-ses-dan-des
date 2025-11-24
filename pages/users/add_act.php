<?php
include '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Menangkap data yang dikirim melalui POST
        $name = mysqli_real_escape_string($koneksi, trim($_POST['name']));
        $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
        $password = trim($_POST['password']);
        $role = mysqli_real_escape_string($koneksi, $_POST['role']);

        // Validasi input kosong
        if (empty($name) || empty($username) || empty($password) || empty($role)) {
            throw new Exception("empty_fields");
        }

        // Validasi panjang input
        if (strlen($name) < 3) {
            throw new Exception("Nama minimal 3 karakter!");
        }

        if (strlen($username) < 4) {
            throw new Exception("Username minimal 4 karakter!");
        }

        if (strlen($password) < 6) {
            throw new Exception("Password minimal 6 karakter!");
        }

        // Validasi role
        if (!in_array($role, ['user', 'admin'])) {
            throw new Exception("Role tidak valid! Hanya 'user' atau 'admin' yang diperbolehkan dalam sistem prediksi harga emas.");
        }

        // Validasi format username (hanya huruf, angka, underscore)
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            throw new Exception("Username hanya boleh mengandung huruf, angka, dan underscore!");
        }

        // Periksa apakah username sudah ada di tbl_user
        $check_username = mysqli_query($koneksi, "SELECT id FROM tbl_user WHERE username = '$username'");
        if (mysqli_num_rows($check_username) > 0) {
            throw new Exception("username_exists");
        }

        // Hash password menggunakan MD5 untuk konsistensi dengan sistem
        $hashed_password = md5($password);

        // Insert data user baru ke tabel tbl_user
        $query = "INSERT INTO tbl_user (name, username, password, role) VALUES ('$name', '$username', '$hashed_password', '$role')";
        
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            // Log untuk audit trail sistem prediksi harga emas
            $role_label = ($role == 'admin') ? 'Administrator' : 'Analyst';
            error_log("Gold Price Prediction System - User baru '$name' (username: $username, role: $role_label) berhasil ditambahkan pada " . date('Y-m-d H:i:s'));
            
            // Berhasil menambah user
            header("Location: index.php?alert=add");
            exit();
        } else {
            throw new Exception("Database Error: " . mysqli_error($koneksi));
        }

    } catch (Exception $e) {
        // Error handling dengan context sistem prediksi harga emas
        error_log("Gold Price Prediction System - Error adding user: " . $e->getMessage());
        
        $error_message = $e->getMessage();
        
        // Jika error khusus (empty_fields, username_exists), redirect dengan error code
        if (in_array($error_message, ['empty_fields', 'username_exists'])) {
            header("Location: add.php?error=" . $error_message);
        } else {
            // Error lainnya, encode message
            header("Location: add.php?error=" . urlencode($error_message));
        }
        exit();
    }
} else {
    // Redirect jika bukan POST
    header("Location: add.php?error=" . urlencode("Akses tidak valid!"));
    exit();
}
?>
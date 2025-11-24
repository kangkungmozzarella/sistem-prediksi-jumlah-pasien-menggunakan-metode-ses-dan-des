<?php
session_start();  // Memulai session

include 'config/koneksi.php';  // Menghubungkan ke database

// Periksa apakah 'action' ada dalam POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];  // Mengambil aksi dari form (login atau register)

    if ($action == 'login') {
        // Proses Login
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password = $_POST['password'];  // Password akan di-verify dengan password_verify()

        // Mencari pengguna dengan username yang sesuai di tbl_user
        $login = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
        $cek = mysqli_num_rows($login);

        if ($cek > 0) {
            $data = mysqli_fetch_assoc($login);
            
            // Verifikasi password (MD5 untuk backward compatibility atau plain text)
            if (md5($password) === $data['password'] || $password === $data['password']) {
                // Jika login berhasil
                $_SESSION['id'] = $data['id'];
                $_SESSION['username'] = $data['username'];
                $_SESSION['name'] = $data['name'];
                $_SESSION['status'] = "login";
                $_SESSION['role'] = $data['role'];

                // Redirect berdasarkan role
                if ($data['role'] == 'admin') {
                    header("location:pages/dashboard/");  // Dashboard admin
                } else {
                    header("location:pages_user/dashboard/");  // Dashboard user
                }
                exit();
            } else {
                // Password salah
                header("location:index.php?error=invalid_credentials");
                exit();
            }
        } else {
            // Username tidak ditemukan
            header("location:index.php?error=invalid_credentials");
            exit();
        }

    } elseif ($action == 'register') {
        // Proses Registrasi
        $name = mysqli_real_escape_string($koneksi, trim($_POST['name']));
        $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
        $password = $_POST['password'];
        $role = mysqli_real_escape_string($koneksi, $_POST['role']);

        // Validasi input
        if (empty($name) || empty($username) || empty($password) || empty($role)) {
            header("location:register.php?error=invalid_data");
            exit();
        }

        // Validasi panjang input
        if (strlen($name) < 3 || strlen($username) < 4 || strlen($password) < 6) {
            header("location:register.php?error=invalid_data");
            exit();
        }

        // Validasi role
        if (!in_array($role, ['user', 'admin'])) {
            header("location:register.php?error=invalid_data");
            exit();
        }

        // Periksa apakah username sudah ada di tbl_user
        $check_user = mysqli_query($koneksi, "SELECT id FROM tbl_user WHERE username = '$username'");
        if (mysqli_num_rows($check_user) > 0) {
            // Username sudah digunakan
            header("location:register.php?error=username_exists");
            exit();
        }

        // Hash password menggunakan MD5 untuk konsistensi dengan data yang ada
        $hashed_password = md5($password);

        // Insert pengguna baru ke database tbl_user
        $register = mysqli_query($koneksi, "INSERT INTO tbl_user (name, username, password, role) VALUES ('$name', '$username', '$hashed_password', '$role')");

        if ($register) {
            // Registrasi berhasil
            header("location:index.php?success=registration_success");
            exit();
        } else {
            // Error saat registrasi
            error_log("Database error: " . mysqli_error($koneksi));
            header("location:register.php?error=registration_failed");
            exit();
        }

    } elseif ($action == 'logout') {
        // Proses Logout
        session_unset();    // Hapus semua variabel session
        session_destroy();  // Hancurkan session
        header("location:index.php?info=logged_out");
        exit();
    }

} else {
    // Jika tidak ada 'action', arahkan kembali ke halaman login
    header("location:index.php?error=access_denied");
    exit();
}
?>
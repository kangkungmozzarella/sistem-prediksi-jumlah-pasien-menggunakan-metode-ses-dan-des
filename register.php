<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="assets/">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>
    <title>DAFTAR AKUN - SISTEM PREDIKSI KUNJUNGAN PASIEN PUSKESMAS BANDA SAKTI</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet"/>

    <!-- Icons -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" href="assets/vendor/css/pages/page-auth.css" />

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>

    <style>
      .health-brand {
        background: linear-gradient(135deg, #28a745 0%, #20c997 50%, #007bff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
      }
      .subtitle-text {
        color: #6c757d;
        font-size: 0.9rem;
      }
      .card {
        box-shadow: 0 4px 25px 0 rgba(40, 167, 69, 0.15);
        border-radius: 15px;
        border: 1px solid rgba(40, 167, 69, 0.1);
      }
      .health-icon {
        font-size: 3rem;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
      }
      .role-info {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.25rem;
      }
      .form-check-label {
        font-size: 0.9rem;
      }
      .password-strength {
        font-size: 0.8rem;
        margin-top: 0.25rem;
      }
      .btn-primary {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: #fff;
        font-weight: 600;
      }
      .btn-primary:hover {
        background: linear-gradient(135deg, #20c997 0%, #007bff 100%);
        color: #fff;
      }
      .method-badge {
        background: linear-gradient(135deg, #28a745 20%, #20c997 80%);
        color: #fff;
        padding: 0.2rem 0.6rem;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
        margin: 0 0.2rem;
      }
      .role-option {
        background: rgba(40, 167, 69, 0.05);
        border: 1px solid rgba(40, 167, 69, 0.2);
        border-radius: 8px;
        margin: 0.3rem 0;
        padding: 0.5rem;
      }
      .text-primary {
        color: #20c997 !important;
      }
    </style>
  </head>

  <body>
    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <div class="card">
            <div class="card-body">
              <div class="app-brand justify-content-center text-center mb-4">
                <i class="bx bx-health health-icon"></i>
                <div>
                  <h2 class="health-brand mb-1">SISTEM PREDIKSI KUNJUNGAN PASIEN</h2>
                  <h3 class="health-brand mb-2">PUSKESMAS BANDA SAKTI</h3>
                  <p class="subtitle-text">Daftar untuk mengakses sistem prediksi kunjungan pasien</p>
                  <div class="mt-2">
                    <span class="method-badge">Single ES</span>
                    <span class="method-badge">Double ES</span>
                  </div>
                </div>
              </div>
              
              <h4 class="mb-2">Mulai Pendaftaran 🏥</h4>
              <p class="mb-4">Buat akun baru untuk mengakses sistem prediksi kunjungan pasien</p>

              <!-- Alert untuk error/success message -->
              <?php if(isset($_GET['error'])): ?>
              <div class="alert alert-danger alert-dismissible" role="alert">
                <?php
                  switch($_GET['error']) {
                    case 'username_exists':
                      echo 'Username sudah terdaftar! Gunakan username lain.';
                      break;
                    case 'registration_failed':
                      echo 'Pendaftaran gagal! Silakan coba lagi.';
                      break;
                    case 'invalid_data':
                      echo 'Data tidak valid! Periksa kembali form Anda.';
                      break;
                    default:
                      echo 'Terjadi kesalahan, silakan coba lagi!';
                  }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php endif; ?>

              <?php if(isset($_GET['success'])): ?>
              <div class="alert alert-success alert-dismissible" role="alert">
                <i class="bx bx-check-circle me-2"></i>
                Pendaftaran berhasil! Silakan login dengan akun Anda.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php endif; ?>

              <form id="formAuthentication" class="mb-3" action="act.php" method="POST">
                <input type="hidden" name="action" value="register">
                
                <div class="mb-3">
                  <label class="form-label">Nama Lengkap</label>
                  <input type="text" class="form-control" name="name" placeholder="Masukkan nama lengkap" required minlength="3"/>
                  <small class="text-muted">Minimal 3 karakter</small>
                </div>

                <div class="mb-3">
                  <label class="form-label">Username</label>
                  <input type="text" class="form-control" name="username" placeholder="Masukkan username" required minlength="4" pattern="[a-zA-Z0-9_]+"/>
                  <small class="text-muted">Minimal 4 karakter, hanya huruf, angka, dan underscore</small>
                </div>

                <div class="mb-3 form-password-toggle">
                  <label class="form-label">Password</label>
                  <div class="input-group input-group-merge">
                    <input type="password" class="form-control" name="password" placeholder="············" required minlength="6" id="password"/>
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                  <div class="password-strength">
                    <small class="text-muted">Minimal 6 karakter, gunakan kombinasi huruf dan angka</small>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Role Akses</label>
                  <select class="form-select" name="role" required>
                    <option value="" disabled selected>Pilih role akses</option>
                    <option value="user">User - Akses Prediksi Kunjungan Pasien</option>
                    <option value="admin">Administrator - Kelola Data & Sistem</option>
                  </select>
                  <div class="role-info">
                    <div class="role-option">
                      <strong>👤 User:</strong> Dapat mengakses prediksi kunjungan pasien, melihat grafik trend, dan unduh laporan analisis
                    </div>
                    <div class="role-option">
                      <strong>⚙️ Administrator:</strong> Akses penuh untuk mengelola data kunjungan pasien, user, dan konfigurasi sistem
                    </div>
                  </div>
                </div>

                <div class="mb-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" required/>
                    <label class="form-check-label" for="terms-conditions">
                      Saya setuju dengan <a href="#" class="text-primary">syarat dan ketentuan</a> penggunaan sistem prediksi kunjungan pasien dan kebijakan privasi data
                    </label>
                  </div>
                </div>

                <button class="btn btn-primary d-grid w-100" type="submit">
                  <i class="bx bx-user-plus me-2"></i>
                  Daftar Akun Sekarang
                </button>
              </form>

              <p class="text-center">
                <span>Sudah punya akun?</span>
                <a href="index.php" class="text-primary"><span>Login Sekarang</span></a>
              </p>

              <!-- Info tambahan -->
              <div class="text-center mt-4">
                <small class="text-muted">
                  <i class="bx bx-info-circle me-1"></i>
                  Sistem ini menggunakan metode <strong>Single Exponential Smoothing</strong> dan <strong>Double Exponential Smoothing</strong> untuk memprediksi jumlah kunjungan pasien rawat jalan berdasarkan data historis.
                </small>
              </div>

              <!-- Dataset Info -->
              <div class="text-center mt-3">
                <small class="text-muted">
                  <i class="bx bx-data me-1"></i>
                  <strong>Metode:</strong> Single & Double Exponential Smoothing | <strong>Data:</strong> Kunjungan Pasien 2023-2025 | <strong>Puskesmas:</strong> Banda Sakti, Lhokseumawe
                </small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Core JS -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/js/menu.js"></script>
    <script src="assets/js/main.js"></script>

    <!-- Custom JS -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Password Toggle
        const passwordToggle = document.querySelector('.form-password-toggle .input-group-text');
        const passwordInput = document.querySelector('#password');
        
        if (passwordToggle && passwordInput) {
          passwordToggle.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (passwordInput.type === 'password') {
              passwordInput.type = 'text';
              icon.classList.remove('bx-hide');
              icon.classList.add('bx-show');
            } else {
              passwordInput.type = 'password';
              icon.classList.remove('bx-show');
              icon.classList.add('bx-hide');
            }
          });
        }

        // Form validation
        const form = document.getElementById('formAuthentication');
        form.addEventListener('submit', function(e) {
          const password = document.querySelector('[name="password"]').value;
          const terms = document.querySelector('#terms-conditions').checked;
          
          if (password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            return;
          }
          
          if (!terms) {
            e.preventDefault();
            alert('Anda harus menyetujui syarat dan ketentuan!');
            return;
          }
        });

        // Real-time password strength indicator
        const passwordField = document.querySelector('[name="password"]');
        const strengthIndicator = document.querySelector('.password-strength small');
        
        passwordField.addEventListener('input', function() {
          const password = this.value;
          let strength = 'Lemah';
          let color = 'text-danger';
          
          if (password.length >= 8 && /[A-Z]/.test(password) && /[0-9]/.test(password)) {
            strength = 'Kuat - Cocok untuk sistem prediksi';
            color = 'text-success';
          } else if (password.length >= 6 && (/[A-Z]/.test(password) || /[0-9]/.test(password))) {
            strength = 'Sedang - Cukup aman';
            color = 'text-warning';
          } else if (password.length >= 6) {
            strength = 'Cukup - Disarankan tambah angka/huruf besar';
            color = 'text-info';
          }
          
          if (password.length >= 6) {
            strengthIndicator.className = `${color}`;
            strengthIndicator.textContent = `Kekuatan password: ${strength}`;
          } else {
            strengthIndicator.className = 'text-muted';
            strengthIndicator.textContent = 'Minimal 6 karakter, gunakan kombinasi huruf dan angka';
          }
        });

        // Role selection info
        const roleSelect = document.querySelector('[name="role"]');
        roleSelect.addEventListener('change', function() {
          const selectedRole = this.value;
          const roleOptions = document.querySelectorAll('.role-option');
          
          roleOptions.forEach(option => {
            option.style.background = 'rgba(40, 167, 69, 0.05)';
            option.style.borderColor = 'rgba(40, 167, 69, 0.2)';
          });
          
          if (selectedRole === 'user') {
            roleOptions[0].style.background = 'rgba(40, 167, 69, 0.15)';
            roleOptions[0].style.borderColor = '#28a745';
          } else if (selectedRole === 'admin') {
            roleOptions[1].style.background = 'rgba(40, 167, 69, 0.15)';
            roleOptions[1].style.borderColor = '#28a745';
          }
        });
      });
    </script>
  </body>
</html>
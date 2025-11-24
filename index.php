<!DOCTYPE html>
<html lang="en" class="light-style" dir="ltr" data-theme="theme-default">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>
    <title>PREDIKSI KUNJUNGAN PASIEN PUSKESMAS BANDA SAKTI - EXPONENTIAL SMOOTHING</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet"/>

    <!-- Icons -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" />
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
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin: 0 0.2rem;
      }
      .puskesmas-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #f1f8e9 100%);
        border-radius: 10px;
        padding: 1rem;
        margin: 1rem 0;
        border-left: 4px solid #28a745;
      }
      .data-info {
        background: linear-gradient(135deg, #fff3e0 0%, #f3e5f5 100%);
        border-radius: 8px;
        padding: 0.8rem;
        margin: 0.5rem 0;
        border-left: 3px solid #ff9800;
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
                  <p class="subtitle-text">Perbandingan Metode Single dan Double Exponential Smoothing</p>
                  <div class="mt-2">
                    <span class="method-badge">Single ES</span>
                    <span class="method-badge">Double ES</span>
                  </div>
                </div>
              </div>

              <!-- Info Puskesmas -->
              <div class="puskesmas-info">
                <div class="d-flex align-items-center mb-2">
                  <i class="bx bx-clinic text-success me-2" style="font-size: 1.5rem;"></i>
                  <h6 class="mb-0 text-success fw-bold">Puskesmas Banda Sakti</h6>
                </div>
                <p class="mb-1 small">
                  <i class="bx bx-map-pin me-1"></i>
                  <strong>Lokasi:</strong> Lhokseumawe, Aceh
                </p>
                <p class="mb-0 small">
                  <i class="bx bx-user-check me-1"></i>
                  <strong>Layanan:</strong> Rawat Jalan - Prediksi Kunjungan Harian
                </p>
              </div>
              
              <h4 class="mb-2">Selamat Datang! 🏥</h4>
              <p class="mb-4">Silakan masuk untuk mengakses sistem prediksi kunjungan pasien</p>

              <!-- Alert untuk error message jika ada -->
              <?php if(isset($_GET['error'])): ?>
              <div class="alert alert-danger alert-dismissible" role="alert">
                <?php
                  switch($_GET['error']) {
                    case 'invalid_credentials':
                      echo 'Username atau password tidak valid!';
                      break;
                    case 'access_denied':
                      echo 'Anda harus login terlebih dahulu!';
                      break;
                    default:
                      echo 'Terjadi kesalahan, silakan coba lagi!';
                  }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php endif; ?>

              <!-- Alert untuk success message jika ada -->
              <?php if(isset($_GET['success'])): ?>
              <div class="alert alert-success alert-dismissible" role="alert">
                <?php
                  switch($_GET['success']) {
                    case 'registration_success':
                      echo 'Registrasi berhasil! Silakan login dengan akun Anda.';
                      break;
                    default:
                      echo 'Operasi berhasil dilakukan!';
                  }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php endif; ?>

              <!-- Alert untuk info message jika ada -->
              <?php if(isset($_GET['info'])): ?>
              <div class="alert alert-info alert-dismissible" role="alert">
                <?php
                  switch($_GET['info']) {
                    case 'logged_out':
                      echo 'Anda telah berhasil logout dari sistem.';
                      break;
                    default:
                      echo 'Informasi sistem.';
                  }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php endif; ?>

              <form id="formAuthentication" class="mb-3" action="act.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="mb-3">
                  <label for="username" class="form-label">Username</label>
                  <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required autofocus/>
                </div>
                
                <div class="mb-3 form-password-toggle">
                  <label class="form-label" for="password">Password</label>
                  <div class="input-group input-group-merge">
                    <input type="password" id="password" class="form-control" name="password" placeholder="············" required/>
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                </div>

                <div class="mb-3">
                  <button class="btn btn-primary d-grid w-100" type="submit">
                    <i class="bx bx-log-in me-2"></i>
                    Login ke Sistem
                  </button>
                </div>
              </form>

              <p class="text-center">
                <span>Belum punya akun?</span>
                <a href="register.php"><span>Daftar Akun Baru</span></a>
              </p>

              <!-- Info tambahan -->
              <div class="text-center mt-4">
                <small class="text-muted">
                  <i class="bx bx-info-circle me-1"></i>
                  Sistem ini menggunakan metode <strong>Single Exponential Smoothing</strong> dan <strong>Double Exponential Smoothing</strong> untuk memprediksi jumlah kunjungan pasien rawat jalan berdasarkan data historis.
                </small>
              </div>

              <!-- Dataset Info -->
              <div class="data-info">
                <div class="text-center">
                  <small class="text-muted">
                    <i class="bx bx-data me-1"></i>
                    <strong>Dataset:</strong> Kunjungan Pasien Rawat Jalan Harian
                  </small>
                  <br>
                  <small class="text-muted">
                    <i class="bx bx-calendar me-1"></i>
                    <strong>Periode:</strong> Januari 2023 - Juli 2025 (826 data points)
                  </small>
                  <br>
                  <small class="text-muted">
                    <i class="bx bx-clinic me-1"></i>
                    <strong>Sumber:</strong> Puskesmas Banda Sakti, Lhokseumawe
                  </small>
                </div>
              </div>

              <!-- Informasi Metode -->
              <div class="text-center mt-3">
                <small class="text-success">
                  <i class="bx bx-trending-up me-1"></i>
                  <strong>Single ES:</strong> Untuk trend sederhana | 
                  <strong>Double ES:</strong> Untuk trend + seasonal pattern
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

    <!-- Password Toggle Script -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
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
      });
    </script>
  </body>
</html>
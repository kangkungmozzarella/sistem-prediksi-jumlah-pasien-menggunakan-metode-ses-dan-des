<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
   <!-- Content -->
   <div class="container-xxl flex-grow-1 container-p-y">
       <h4 class="fw-bold py-3 mb-4">
           <span class="text-muted fw-light">Data Users /</span> Tambah User
       </h4>

       <!-- Basic Layout -->
       <div class="row">
           <div class="col-xl">
               <div class="card mb-4">
                   <div class="card-header d-flex justify-content-between align-items-center">
                       <h5 class="mb-0">Tambah User Baru Sistem Prediksi Jumlah Pasien</h5>
                   </div>
                   <div class="card-body">
                       <!-- Alert untuk error -->
                       <?php if (isset($_GET['error'])) { ?>
                           <div class="alert alert-danger alert-dismissible fade show" role="alert">
                               <?php
                               switch($_GET['error']) {
                                   case 'empty_fields':
                                       echo 'Semua field wajib diisi!';
                                       break;
                                   case 'username_exists':
                                       echo 'Username sudah terdaftar! Gunakan username lain.';
                                       break;
                                   case 'registration_failed':
                                       echo 'Pendaftaran gagal! Silakan coba lagi.';
                                       break;
                                   default:
                                       echo htmlspecialchars($_GET['error']);
                               }
                               ?>
                               <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                           </div>
                       <?php } ?>

                       <form action="add_act.php" method="POST">
                           <div class="mb-3">
                               <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                               <input type="text" name="name" class="form-control" placeholder="Masukkan Nama Lengkap" required minlength="3" />
                               <small class="text-muted">Minimal 3 karakter</small>
                           </div>
                           
                           <div class="mb-3">
                               <label class="form-label">Username <span class="text-danger">*</span></label>
                               <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required minlength="4" pattern="[a-zA-Z0-9_]+" />
                               <small class="text-muted">Minimal 4 karakter, hanya huruf, angka, dan underscore</small>
                           </div>
                           
                           <div class="mb-3 form-password-toggle">
                               <label class="form-label">Password <span class="text-danger">*</span></label>
                               <div class="input-group input-group-merge">
                                   <input type="password" name="password" class="form-control" placeholder="············" required minlength="6" />
                                   <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                               </div>
                               <small class="text-muted">Minimal 6 karakter</small>
                           </div>

                           <div class="mb-3">
                               <label class="form-label">Role <span class="text-danger">*</span></label>
                               <select name="role" class="form-select" required>
                                   <option value="" disabled selected>Pilih role</option>
                                   <option value="user">User</option>
                                   <option value="admin">Admin</option>
                               </select>
                               <small class="text-muted">Pilih level akses untuk user baru</small>
                           </div>

                           <div class="mt-4">
                               <button type="submit" class="btn btn-primary me-2">
                                   <i class="bx bx-save me-1"></i>
                                   Simpan
                               </button>
                               <a href="index.php" class="btn btn-outline-secondary">
                                   <i class="bx bx-x me-1"></i>
                                   Batal
                               </a>
                           </div>
                       </form>
                   </div>
               </div>
           </div>
       </div>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    const passwordToggle = document.querySelector('.form-password-toggle .input-group-text');
    const passwordInput = document.querySelector('input[name="password"]');
    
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
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const name = document.querySelector('[name="name"]').value.trim();
        const username = document.querySelector('[name="username"]').value.trim();
        const password = document.querySelector('[name="password"]').value;
        const role = document.querySelector('[name="role"]').value;
        
        if (name.length < 3) {
            e.preventDefault();
            alert('Nama minimal 3 karakter!');
            return;
        }
        
        if (username.length < 4) {
            e.preventDefault();
            alert('Username minimal 4 karakter!');
            return;
        }
        
        if (password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            return;
        }
        
        if (!role) {
            e.preventDefault();
            alert('Silakan pilih role!');
            return;
        }
    });
});
</script>

<?php include '../layout/footers.php'; ?>
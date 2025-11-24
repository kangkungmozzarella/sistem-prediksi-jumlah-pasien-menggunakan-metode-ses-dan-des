<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
   <!-- Content -->
   <div class="container-xxl flex-grow-1 container-p-y">
       <h4 class="fw-bold py-3 mb-4">
           <span class="text-muted fw-light">Data Users /</span> Edit User
       </h4>

       <!-- Basic Layout -->
       <div class="row">
           <div class="col-xl">
               <div class="card mb-4">
                   <div class="card-header d-flex justify-content-between align-items-center">
                       <h5 class="mb-0">
                           <i class="bx bx-edit me-2 text-warning"></i>
                           Edit Data User Sistem Prediksi Jumlah Pasien
                       </h5>
                   </div>
                   <div class="card-body">
                       <?php
                       $id = mysqli_real_escape_string($koneksi, $_GET['id']);
                       $sql = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE id = '$id'");
                       
                       if (mysqli_num_rows($sql) == 0) {
                           echo '<div class="alert alert-danger">
                                   <i class="bx bx-error-circle me-2"></i>
                                   User tidak ditemukan dalam sistem prediksi Jumlah Pasien!
                                 </div>';
                           echo '<a href="index.php" class="btn btn-secondary">
                                   <i class="bx bx-arrow-back me-1"></i>
                                   Kembali
                                 </a>';
                           include '../layout/footers.php';
                           exit;
                       }
                       
                       $data = mysqli_fetch_array($sql);
                       ?>

                       <!-- Alert untuk error -->
                       <?php if (isset($_GET['error'])) { ?>
                           <div class="alert alert-danger alert-dismissible fade show" role="alert">
                               <i class="bx bx-error-circle me-2"></i>
                               <?= htmlspecialchars($_GET['error']) ?>
                               <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                           </div>
                       <?php } ?>

                       <!-- User Info Card -->
                       <div class="alert alert-info mb-4">
                           <h6 class="alert-heading">
                               <i class="bx bx-info-circle me-2"></i>
                               Informasi User
                           </h6>
                           <p class="mb-0">
                               Anda sedang mengedit user: <strong><?= htmlspecialchars($data['name']) ?></strong>
                               dengan role <span class="badge bg-<?= ($data['role'] == 'admin') ? 'danger' : 'primary' ?>">
                                   <?= ($data['role'] == 'admin') ? 'ADMINISTRATOR' : 'ANALYST' ?>
                               </span>
                           </p>
                       </div>

                       <form action="edit_act.php" method="POST">
                           <input type="hidden" name="id" value="<?= $data['id'] ?>">
                           
                           <div class="mb-3">
                               <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                               <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" class="form-control" required minlength="3" />
                               <small class="text-muted">Minimal 3 karakter</small>
                           </div>
                           
                           <div class="mb-3">
                               <label class="form-label">Username <span class="text-danger">*</span></label>
                               <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" class="form-control" required minlength="4" pattern="[a-zA-Z0-9_]+" />
                               <small class="text-muted">Minimal 4 karakter, hanya huruf, angka, dan underscore</small>
                           </div>
                           
                           <div class="mb-3 form-password-toggle">
                               <label class="form-label">Password Baru</label>
                               <div class="input-group input-group-merge">
                                   <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah" minlength="6" />
                                   <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                               </div>
                               <small class="text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter jika diisi.</small>
                           </div>

                           <div class="mb-3">
                               <label class="form-label">Role Akses <span class="text-danger">*</span></label>
                               <select name="role" class="form-select" required>
                                   <option value="user" <?= ($data['role'] == 'user') ? 'selected' : '' ?>>
                                       Analyst
                                   </option>
                                   <option value="admin" <?= ($data['role'] == 'admin') ? 'selected' : '' ?>>
                                       Administrator
                                   </option>
                               </select>
                               <div class="mt-2">
                                   <small class="text-muted">
                                       <strong>Analyst:</strong> Dapat mengakses fitur prediksi Single & Double Exponential Smoothing<br>
                                       <strong>Administrator:</strong> Akses penuh untuk mengelola data pasien dan sistem
                                   </small>
                               </div>
                           </div>

                           <!-- Security Warning for Admin -->
                           <?php if ($data['role'] == 'admin') { ?>
                           <div class="alert alert-warning">
                               <h6 class="alert-heading">
                                   <i class="bx bx-shield me-2"></i>
                                   Peringatan Keamanan
                               </h6>
                               <p class="mb-0">
                                   User ini memiliki role Administrator dengan akses penuh ke sistem prediksi jumlah pasien. 
                                   Pastikan perubahan yang dilakukan sudah sesuai dengan kebijakan keamanan.
                               </p>
                           </div>
                           <?php } ?>

                           <div class="mt-4">
                               <button type="submit" class="btn btn-primary me-2">
                                   <i class="bx bx-save me-1"></i>
                                   Simpan Perubahan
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
        const password = document.querySelector('[name="password"]').value;
        
        if (password && password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            return;
        }
    });

    // Role change warning
    const roleSelect = document.querySelector('[name="role"]');
    const currentRole = '<?= $data['role'] ?>';
    
    roleSelect.addEventListener('change', function() {
        if (currentRole === 'admin' && this.value === 'user') {
            if (!confirm('Anda akan mengubah Administrator menjadi Analyst. User akan kehilangan akses penuh ke sistem. Lanjutkan?')) {
                this.value = currentRole;
            }
        }
    });
});
</script>

<?php include '../layout/footers.php'; ?>
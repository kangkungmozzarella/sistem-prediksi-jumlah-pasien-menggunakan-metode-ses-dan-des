<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<!-- Content wrapper -->
<div class="content-wrapper">
   <!-- Content -->
   <div class="container-xxl flex-grow-1 container-p-y">
       <h4 class="fw-bold py-3 mb-4">
           <span class="text-muted fw-light">Dataset /</span> Edit Data Kunjungan Pasien
       </h4>

       <!-- Basic Layout -->
       <div class="row">
           <div class="col-xl-8">
               <div class="card mb-4">
                   <div class="card-header d-flex justify-content-between align-items-center">
                       <h5 class="mb-0">Edit Data Kunjungan Pasien</h5>
                   </div>
                   <div class="card-body">
                       <?php
                       $id = mysqli_real_escape_string($koneksi, $_GET['id']);
                       $sql_dataset = mysqli_query($koneksi, "SELECT * FROM tbl_dataset WHERE id = '$id'");
                       
                       if (mysqli_num_rows($sql_dataset) == 0) {
                           echo '<div class="alert alert-danger">Data tidak ditemukan!</div>';
                           echo '<a href="index.php" class="btn btn-secondary">Kembali</a>';
                           include '../layout/footers.php';
                           exit;
                       }
                       
                       $dataset = mysqli_fetch_assoc($sql_dataset);
                       ?>

                       <!-- Alert untuk error -->
                       <?php if (isset($_GET['error'])) { ?>
                           <div class="alert alert-danger alert-dismissible fade show" role="alert">
                               <?= htmlspecialchars($_GET['error']) ?>
                               <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                           </div>
                       <?php } ?>

                       <!-- Info Data -->
                       <div class="alert alert-info">
                           <h6 class="alert-heading">
                               <i class="bx bx-info-circle me-2"></i>
                               Data yang sedang diedit
                           </h6>
                           <p class="mb-0">
                               <strong><?= htmlspecialchars($dataset['periode']) ?></strong> - 
                               <?= number_format($dataset['jumlah_pasien']) ?> pasien
                           </p>
                       </div>
                       
                       <form action="edit_act.php" method="POST">
                           <input type="hidden" name="id" value="<?= $dataset['id'] ?>">
                           
                           <div class="row mb-3">
                               <div class="col-md-6">
                                   <label class="form-label">Tanggal Lengkap <span class="text-danger">*</span></label>
                                   <input type="text" name="tanggal_lengkap" value="<?= htmlspecialchars($dataset['tanggal_lengkap']) ?>" class="form-control" required placeholder="2023-01-01">
                                   <small class="text-muted">Format: YYYY-MM-DD atau string tanggal</small>
                               </div>
                               <div class="col-md-6">
                                   <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                   <select name="tanggal" class="form-select" required>
                                       <option value="">Pilih Tanggal</option>
                                       <?php for($i = 1; $i <= 31; $i++) { ?>
                                           <option value="<?= $i ?>" <?= ($dataset['tanggal'] == $i) ? 'selected' : '' ?>><?= $i ?></option>
                                       <?php } ?>
                                   </select>
                               </div>
                           </div>

                           <div class="row mb-3">
                               <div class="col-md-6">
                                   <label class="form-label">Bulan <span class="text-danger">*</span></label>
                                   <select name="bulan" class="form-select" required>
                                       <option value="">Pilih Bulan</option>
                                       <?php
                                       $bulan_list = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                                     'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                       foreach($bulan_list as $bulan) {
                                       ?>
                                           <option value="<?= $bulan ?>" <?= ($dataset['bulan'] == $bulan) ? 'selected' : '' ?>><?= $bulan ?></option>
                                       <?php } ?>
                                   </select>
                               </div>
                               <div class="col-md-6">
                                   <label class="form-label">Tahun <span class="text-danger">*</span></label>
                                   <select name="tahun" class="form-select" required>
                                       <option value="">Pilih Tahun</option>
                                       <?php for($i = 2020; $i <= 2030; $i++) { ?>
                                           <option value="<?= $i ?>" <?= ($dataset['tahun'] == $i) ? 'selected' : '' ?>><?= $i ?></option>
                                       <?php } ?>
                                   </select>
                               </div>
                           </div>

                           <div class="mb-3">
                               <label class="form-label">Jumlah Pasien <span class="text-danger">*</span></label>
                               <input type="number" name="jumlah_pasien" value="<?= $dataset['jumlah_pasien'] ?>" class="form-control" min="0" step="1" required>
                               <small class="text-muted">Jumlah kunjungan pasien rawat jalan pada hari tersebut</small>
                           </div>

                           <div class="mb-3">
                               <label class="form-label">Periode <span class="text-danger">*</span></label>
                               <input type="text" name="periode" value="<?= htmlspecialchars($dataset['periode']) ?>" class="form-control" placeholder="Akan terisi otomatis">
                               <small class="text-muted">Format: DD Bulan YYYY (contoh: 15 Januari 2023)</small>
                           </div>

                           <!-- Data Summary -->
                           <div class="row mb-4">
                               <div class="col-12">
                                   <div class="alert alert-light">
                                       <h6 class="mb-2">
                                           <i class="bx bx-info-circle me-2 text-success"></i>
                                           Preview Data
                                       </h6>
                                       <div class="row">
                                           <div class="col-md-3">
                                               <strong>Tanggal:</strong><br>
                                               <span id="preview_date"><?= htmlspecialchars($dataset['tanggal_lengkap']) ?></span>
                                           </div>
                                           <div class="col-md-3">
                                               <strong>Periode:</strong><br>
                                               <span id="preview_periode"><?= htmlspecialchars($dataset['periode']) ?></span>
                                           </div>
                                           <div class="col-md-3">
                                               <strong>Jumlah Pasien:</strong><br>
                                               <span id="preview_pasien"><?= number_format($dataset['jumlah_pasien']) ?> pasien</span>
                                           </div>
                                           <div class="col-md-3">
                                               <strong>Status:</strong><br>
                                               <span id="preview_status" class="badge bg-success">Siap disimpan</span>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                           </div>

                           <div class="mt-4">
                               <button type="submit" class="btn btn-primary">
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

           <!-- Info Panel -->
           <div class="col-xl-4">
               <div class="card">
                   <div class="card-body">
                       <h6 class="card-title">
                           <i class="bx bx-info-circle me-2"></i>
                           Panduan Edit Data
                       </h6>
                       <ul class="list-unstyled">
                           <li class="mb-2">
                               <i class="bx bx-check text-success me-2"></i>
                               Pastikan tanggal lengkap unik (tidak duplikasi)
                           </li>
                           <li class="mb-2">
                               <i class="bx bx-check text-success me-2"></i>
                               Jumlah pasien harus berupa angka bulat >= 0
                           </li>
                           <li class="mb-2">
                               <i class="bx bx-check text-success me-2"></i>
                               Tanggal dan periode akan sinkron otomatis
                           </li>
                           <li class="mb-2">
                               <i class="bx bx-check text-success me-2"></i>
                               Data digunakan untuk training model ES
                           </li>
                       </ul>

                       <div class="mt-3">
                           <h6>Range Normal Kunjungan:</h6>
                           <small class="text-muted">
                               <strong>Rendah:</strong> 0 - 50 pasien/hari<br>
                               <strong>Normal:</strong> 50 - 200 pasien/hari<br>
                               <strong>Tinggi:</strong> 200 - 400 pasien/hari<br>
                               <strong>Sangat Tinggi:</strong> > 400 pasien/hari
                           </small>
                       </div>

                       <div class="mt-3">
                           <div class="alert alert-warning">
                               <small>
                                   <strong>Perhatian:</strong> Mengubah tanggal lengkap akan mempengaruhi urutan data dalam analisis time series.
                               </small>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tanggalLengkapInput = document.querySelector('input[name="tanggal_lengkap"]');
    const tanggalSelect = document.querySelector('select[name="tanggal"]');
    const bulanSelect = document.querySelector('select[name="bulan"]');
    const tahunSelect = document.querySelector('select[name="tahun"]');
    const jumlahPasienInput = document.querySelector('input[name="jumlah_pasien"]');
    const periodeInput = document.querySelector('input[name="periode"]');

    const bulanNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    // Auto-update periode when inputs change
    function updatePeriode() {
        const tanggal = tanggalSelect.value;
        const bulan = bulanSelect.value;
        const tahun = tahunSelect.value;

        if (tanggal && bulan && tahun) {
            periodeInput.value = `${tanggal} ${bulan} ${tahun}`;
            updatePreview();
        }
    }

    // Update preview
    function updatePreview() {
        const tanggalLengkap = tanggalLengkapInput.value;
        const periode = periodeInput.value;
        const jumlahPasien = jumlahPasienInput.value || 0;

        document.getElementById('preview_date').textContent = tanggalLengkap || '-';
        document.getElementById('preview_periode').textContent = periode || '-';
        document.getElementById('preview_pasien').textContent = parseInt(jumlahPasien).toLocaleString('id-ID') + ' pasien';

        // Update status
        const statusElement = document.getElementById('preview_status');
        if (tanggalLengkap && periode && jumlahPasien >= 0) {
            statusElement.textContent = 'Siap disimpan';
            statusElement.className = 'badge bg-success';
        } else {
            statusElement.textContent = 'Belum lengkap';
            statusElement.className = 'badge bg-secondary';
        }
    }

    // Event listeners
    tanggalSelect.addEventListener('change', updatePeriode);
    bulanSelect.addEventListener('change', updatePeriode);
    tahunSelect.addEventListener('change', updatePeriode);
    tanggalLengkapInput.addEventListener('input', updatePreview);
    jumlahPasienInput.addEventListener('input', function() {
        if (this.value < 0) this.value = 0;
        updatePreview();
    });

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const tanggalLengkap = tanggalLengkapInput.value.trim();
        const jumlahPasien = parseInt(jumlahPasienInput.value);
        const periode = periodeInput.value.trim();

        if (!tanggalLengkap) {
            e.preventDefault();
            alert('Tanggal lengkap harus diisi!');
            return;
        }

        if (!periode) {
            e.preventDefault();
            alert('Periode harus diisi!');
            return;
        }

        if (jumlahPasien < 0) {
            e.preventDefault();
            alert('Jumlah pasien tidak boleh negatif!');
            return;
        }

        if (jumlahPasien > 1000) {
            if (!confirm('Jumlah pasien sangat tinggi (' + jumlahPasien + '). Yakin data benar?')) {
                e.preventDefault();
            }
        }
    });

    // Initial preview update
    updatePreview();
});
</script>

<?php include '../layout/footers.php'; ?>
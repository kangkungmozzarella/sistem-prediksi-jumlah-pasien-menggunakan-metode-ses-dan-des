<?php include '../../config/config.php'; ?>
<?php include '../../config/koneksi.php'; ?>

<?php
// Get current page path untuk menentukan active menu
$current_path = $_SERVER['REQUEST_URI'];
$current_page = basename(dirname($current_path));
?>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="<?= $base_url ?>dashboard" class="app-brand-link">
            <span class="app-brand-logo">
                <i class="bx bx-health" style="font-size: 2rem; color: #667eea;"></i>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2" style="text-transform: uppercase; font-size: 1.2rem; color: #667eea;">PREDIKSI PASIEN</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item <?= ($current_page == 'dashboard') ? 'active' : '' ?>">
            <a href="<?= $base_url ?>dashboard" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-heart"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Data Management</span>
        </li>

        <li class="menu-item <?= ($current_page == 'dataset') ? 'active' : '' ?>">
            <a href="<?= $base_url ?>dataset" class="menu-link">
                <i class="menu-icon tf-icons bx bx-data"></i>
                <div>Dataset Kunjungan Pasien</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Metode Exponential Smoothing</span>
        </li>

        <li class="menu-item <?= in_array($current_page, ['ses', 'des', 'perbandingan']) ? 'active open' : '' ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-brain"></i>
                <div>Algoritma</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item <?= ($current_page == 'ses') ? 'active' : '' ?>">
                    <a href="<?= $base_url ?>ses" class="menu-link">
                        <div>Single ES</div>
                    </a>
                </li>
                <li class="menu-item <?= ($current_page == 'des') ? 'active' : '' ?>">
                    <a href="<?= $base_url ?>des" class="menu-link">
                        <div>Double ES</div>
                    </a>
                </li>
                <li class="menu-item <?= ($current_page == 'perbandingan') ? 'active' : '' ?>">
                    <a href="<?= $base_url ?>perbandingan" class="menu-link">
                        <div>Perbandingan</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item <?= ($current_page == 'prediksi') ? 'active' : '' ?>">
            <a href="<?= $base_url ?>prediksi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-trending-up"></i>
                <div>Prediksi</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">System</span>
        </li>

        <li class="menu-item <?= ($current_page == 'users') ? 'active' : '' ?>">
            <a href="<?= $base_url ?>users" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div>Data Users</div>
            </a>
        </li>

        <li class="menu-item <?= ($current_page == 'tentang') ? 'active' : '' ?>">
            <a href="<?= $base_url ?>tentang" class="menu-link">
                <i class="menu-icon tf-icons bx bx-info-circle"></i>
                <div>Tentang</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="<?= $base_url ?>auth" class="menu-link">
                <i class="menu-icon tf-icons bx bx-log-out-circle"></i>
                <div>Logout</div>
            </a>
        </li>
    </ul>
</aside>
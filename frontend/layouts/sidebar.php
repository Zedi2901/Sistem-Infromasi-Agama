<?php
// frontend/layouts/sidebar.php
$current = basename(dirname($_SERVER['PHP_SELF']));
$menus = [
    ['key'=>'dashboard',    'icon'=>'fa-tachometer-alt', 'label'=>'Dashboard',     'url'=>'frontend/dashboard/index.php'],
    ['key'=>'pengurus',     'icon'=>'fa-users',          'label'=>'Pengurus',      'url'=>'frontend/pengurus/index.php'],
    ['key'=>'jadwal_imam',  'icon'=>'fa-mosque',         'label'=>'Jadwal Imam',   'url'=>'frontend/jadwal_imam/index.php'],
    ['key'=>'jadwal_adzan', 'icon'=>'fa-volume-high',    'label'=>'Jadwal Adzan',  'url'=>'frontend/jadwal_adzan/index.php'],
    ['key'=>'pengajian',    'icon'=>'fa-book-quran',     'label'=>'Pengajian',     'url'=>'frontend/pengajian/index.php'],
    ['key'=>'infaq',        'icon'=>'fa-hand-holding-dollar','label'=>'Data Infaq','url'=>'frontend/infaq/index.php'],
];
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-mosque"></i>
        <span>SI Musholla</span>
    </div>
    <ul class="sidebar-menu">
        <?php foreach ($menus as $m): ?>
            <li class="<?= $current === $m['key'] ? 'active' : '' ?>">
                <a href="<?= base_url($m['url']) ?>">
                    <i class="fas <?= $m['icon'] ?>"></i> <?= $m['label'] ?>
                </a>
            </li>
        <?php endforeach; ?>
        <li>
            <a href="<?= base_url('frontend/infaq/laporan.php') ?>">
                <i class="fas fa-file-invoice-dollar"></i> Laporan Infaq
            </a>
        </li>
    </ul>
</aside>

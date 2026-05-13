<?php
// frontend/dashboard/index.php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Pengurus.php';
require_once __DIR__ . '/../../backend/models/JadwalImam.php';
require_once __DIR__ . '/../../backend/models/Pengajian.php';
require_once __DIR__ . '/../../backend/models/Infaq.php';

$pengurus      = new Pengurus($conn);
$jadwalImam    = new JadwalImam($conn);
$pengajian     = new Pengajian($conn);
$infaq         = new Infaq($conn);

$totalPengurus = $pengurus->count();
$imamHariIni   = $jadwalImam->today();
$pengajianMD   = $pengajian->upcoming(5);
$totalMinggu   = $infaq->totalMingguIni();
$totalBulan    = $infaq->totalBulanIni();
?>
<div class="row g-3">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card stat-green d-flex justify-content-between align-items-center">
            <div><div class="label">Total Pengurus</div><div class="value"><?= $totalPengurus ?></div></div>
            <i class="fas fa-users icon"></i>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card stat-blue d-flex justify-content-between align-items-center">
            <div><div class="label">Jadwal Imam Hari Ini</div><div class="value"><?= count($imamHariIni) ?></div></div>
            <i class="fas fa-mosque icon"></i>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card stat-orange d-flex justify-content-between align-items-center">
            <div><div class="label">Infaq Minggu Ini</div><div class="value" style="font-size:1.2rem"><?= rupiah($totalMinggu) ?></div></div>
            <i class="fas fa-hand-holding-dollar icon"></i>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card stat-purple d-flex justify-content-between align-items-center">
            <div><div class="label">Infaq Bulan Ini</div><div class="value" style="font-size:1.2rem"><?= rupiah($totalBulan) ?></div></div>
            <i class="fas fa-wallet icon"></i>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-mosque text-success"></i> Jadwal Imam Hari Ini</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Waktu Sholat</th><th>Imam</th></tr></thead>
                    <tbody>
                    <?php if (empty($imamHariIni)): ?>
                        <tr><td colspan="2" class="text-center text-muted py-3">Belum ada jadwal hari ini</td></tr>
                    <?php else: foreach ($imamHariIni as $j): ?>
                        <tr><td><?= $j['waktu_sholat'] ?></td><td><?= sanitize($j['imam'] ?? '-') ?></td></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-book-quran text-success"></i> Pengajian Terdekat</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Tema</th><th>Tanggal</th><th>Pemateri</th></tr></thead>
                    <tbody>
                    <?php if (empty($pengajianMD)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada pengajian terjadwal</td></tr>
                    <?php else: foreach ($pengajianMD as $p): ?>
                        <tr>
                            <td><?= sanitize($p['tema_pengajian']) ?></td>
                            <td><?= format_tanggal($p['tanggal']) ?></td>
                            <td><?= sanitize($p['pemateri']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

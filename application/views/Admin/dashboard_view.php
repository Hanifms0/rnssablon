<?php $this->load->view('Admin/header'); ?>

<?php
$mapProgress = [
    1=>'Masuk',
    2=>'Pembelian Bahan',
    3=>'Cutting',
    4=>'Proofing',
    5=>'Printing',
    6=>'Finishing',
    7=>'Jahit',
    8=>'Packing',
    9=>'Selesai'
];

function badgeColor($step) {
    if ($step == 1) return 'badge-info';
    if ($step >= 2 && $step <= 8) return 'badge-warning';
    if ($step == 9) return 'badge-success';
    return 'badge-secondary';
}
?>

<style>
    .container-fluid { padding-top: 15px !important; }
    .row { margin-left: -7px; margin-right: -7px; }
    .col-md-3, .col-md-8, .col-md-4 { padding-left: 7px; padding-right: 7px; }
    .card { margin-bottom: 14px !important; border-radius: 12px !important; }
    .card-body { padding: 1.25rem !important; }
    .icon-box { 
        width: 48px; height: 48px; 
        display: flex; align-items: center; justify-content: center; 
        border-radius: 10px; margin-right: 15px;
        font-size: 20px;
    }
    #myChart { width:100%!important; height:260px!important; }
</style>

<div class="container-fluid">

    <!-- STAT -->
    <div class="row mb-2">
        <div class="col-md-3 animate-up delay-1">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-primary text-white"><i class="fas fa-file-invoice"></i></div>
                    <div>
                        <small class="text-muted font-weight-bold">TOTAL</small>
                        <h4><?= $total_pesanan ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate-up delay-1">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-info text-white"><i class="fas fa-inbox"></i></div>
                    <div>
                        <small class="text-muted font-weight-bold">MASUK</small>
                        <h4><?= $pesanan_masuk ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate-up delay-2">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-warning text-white"><i class="fas fa-cog"></i></div>
                    <div>
                        <small class="text-muted font-weight-bold">PROSES</small>
                        <h4><?= $total_proses ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate-up delay-2">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-success text-white"><i class="fas fa-check-double"></i></div>
                    <div>
                        <small class="text-muted font-weight-bold">DONE</small>
                        <h4><?= $total_selesai ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PRODUKSI AKTIF (FULL WIDTH, CHART DIHAPUS) -->
    <div class="row">
        <div class="col-12 animate-up delay-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="font-weight-bold mb-3">Produksi Aktif</h6>

                    <?php if (empty($produksi_aktif)): ?>
                        <p class="text-muted">Tidak ada produksi aktif saat ini.</p>
                    <?php else: ?>
                        <?php foreach($produksi_aktif as $pa): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small font-weight-bold">
                                    <div><strong>#<?= $pa->id_pesanan ?></strong> <?= $pa->nama_pelanggan ?></div>
                                    <div><?= $pa->progress_persen ?>%</div>
                                </div>
                                <div class="progress" style="height:8px">
                                    <div class="progress-bar bg-primary" style="width:<?= $pa->progress_persen ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- PESANAN TERBARU -->
    <div class="card shadow-sm border-0 mt-2 animate-up delay-3">
        <div class="card-body p-0">
            <div class="p-3 border-bottom d-flex justify-content-between">
                <h6 class="font-weight-bold mb-0">Pesanan Terbaru</h6>
                <a href="<?= base_url('Pesanan') ?>">Lihat Semua →</a>
            </div>
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th><th>Nama</th><th>Jenis Sablon</th><th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($semua_pesanan as $p): ?>
                    <tr>
                        <td class="font-weight-bold">#<?= $p->id_pesanan ?></td>
                        <td><?= $p->nama_pelanggan ?></td>
                        <td><?= $p->jenis_sablon ?></td>
                        <td>
                            <span class="badge <?= badgeColor($p->progress_produksi) ?> px-3 py-2">
                                <?= $mapProgress[$p->progress_produksi] ?>
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="<?= base_url('Pesanan') ?>" class="btn btn-sm btn-light">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php $this->load->view('Admin/footer'); ?>




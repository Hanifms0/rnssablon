<?php
    $dt = json_decode($p->detail_sablon);
    if (!is_object($dt)) {
        $dt = (object)[];
    }
    $sizes = isset($dt->sizes) ? (object)$dt->sizes : (object)[];
?>
<style>
    .po-detail-wrap {
        font-family: 'Inter', 'Segoe UI', sans-serif;
        color: #333;
        padding: 20px;
        background: #fff;
        line-height: 1.25;
        animation: scaleIn 0.3s ease-out;
    }
    .po-badge {
        background: #0061f2;
        color: white;
        padding: 3px 10px;
        font-weight: 800;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 12px;
        font-size: 11px;
        text-transform: uppercase;
    }
    .po-header-title h5 {
        font-weight: 900;
        letter-spacing: -0.5px;
        margin-bottom: 0;
        font-size: 16px;
    }
    .po-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 15px;
    }
    .po-info-box {
        border: 1px solid #eef2f7;
        padding: 8px 12px;
        border-radius: 6px;
        background: #fafbfc;
    }
    .po-info-box label {
        display: block;
        font-size: 9px;
        text-transform: uppercase;
        font-weight: 800;
        color: #adb5bd;
        margin-bottom: 1px;
    }
    .po-info-box span {
        font-weight: 700;
        font-size: 13px;
        color: #2b3445;
    }
    .po-mockup-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }
    .po-mockup-box {
        flex: 1;
        border: 1.5px solid #334155;
        padding: 8px;
        text-align: center;
        border-radius: 8px;
        background: #fff;
    }
    .po-mockup-box h6 {
        font-weight: 800;
        color: #0061f2;
        margin-bottom: 8px;
        font-size: 11px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 5px;
        text-transform: uppercase;
    }
    .po-mockup-box img {
        max-width: 100%;
        max-height: 160px;
        border-radius: 4px;
        object-fit: contain;
    }
    .po-table-detail {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }
    .po-table-detail th {
        background: #0061f2;
        color: white;
        padding: 5px;
        font-size: 9px;
        text-align: center;
        border: 1px solid #334155;
        text-transform: uppercase;
    }
    .po-table-detail td {
        border: 1px solid #334155;
        padding: 6px;
        text-align: center;
        font-size: 11px;
        font-weight: 600;
    }
    .po-summary-box {
        background: #f8fafc;
        border-left: 4px solid #0061f2;
        padding: 12px 15px;
        margin-top: 15px;
        border-radius: 0 6px 6px 0;
    }
    .po-total-label {
        font-size: 9px;
        font-weight: 800;
        color: #0061f2;
        text-transform: uppercase;
    }
    .po-total-val {
        font-size: 18px;
        font-weight: 900;
        color: #0061f2;
    }
    @media print {
        .po-detail-wrap { padding: 0; }
        .btn-print-hide { display: none !important; }
    }
</style>

<div class="po-detail-wrap">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="po-badge">PURCHASE ORDER</div>
            <h5 class="font-weight-bold" style="color:#0061f2"><?= $p->no_resi ?? 'RES-'.$p->id_pesanan ?></h5>
        </div>
        <div class="text-right po-header-title">
            <h5 style="color:#0061f2">RNS <em>SABLON.CO</em></h5>
            <small class="text-muted font-weight-bold">Teman Tumbuh Bareng</small>
        </div>
    </div>

    <div class="po-info-grid">
        <div class="po-info-box">
            <label>Data Pelanggan</label>
            <span><?= $p->nama_pelanggan ?></span>
            <div class="mt-3">
                <label>Produk Pesanan</label>
                <span><?= $p->nama_produk ?? '-' ?></span>
            </div>
        </div>
        <div class="po-info-box">
            <label>Tanggal Masuk</label>
            <span><?= !empty($p->tanggal) ? date('d M Y', strtotime($p->tanggal)) : '-' ?></span>
            <div class="mt-3">
                <label>Deadline Selesai</label>
                <span class="text-danger"><?= !empty($p->estimasi_selesai) ? date('d M Y', strtotime($p->estimasi_selesai)) : '-' ?></span>
            </div>
        </div>
    </div>

    <div class="po-mockup-row">
        <div class="po-mockup-box">
            <h6>TAMPILAN DEPAN</h6>
            <?php if(!empty($p->desain)): ?>
                <img src="<?= base_url('assets/uploads/desain/'.$p->desain) ?>" alt="Depan">
            <?php else: ?>
                <div class="py-5 text-muted small"><i class="fas fa-image fa-3x mb-2 d-block"></i>Tidak Ada Gambar</div>
            <?php endif; ?>
        </div>
        <div class="po-mockup-box">
            <h6>TAMPILAN BELAKANG</h6>
            <?php if(!empty($dt->desain_belakang)): ?>
                <img src="<?= base_url('assets/uploads/desain/'.$dt->desain_belakang) ?>" alt="Belakang">
            <?php else: ?>
                <div class="py-5 text-muted small"><i class="fas fa-image fa-3x mb-2 d-block"></i>Tidak Ada Gambar</div>
            <?php endif; ?>
        </div>
    </div>

    <table class="po-table-detail">
        <thead>
            <tr>
                <th>Method</th>
                <th>Ukuran Depan</th>
                <th>Ukuran Belakang</th>
                <th>Material</th>
                <th>Gramasi</th>
                <th>Warna / Finishing</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $dt->print_type ?? $dt->Method ?? '-' ?></td>
                <td><?= $dt->size_depan ?? $dt->Size_Depan ?? '-' ?></td>
                <td><?= $dt->size_belakang ?? $dt->Size_Belakang ?? '-' ?></td>
                <td><?= $dt->material ?? $dt->Material ?? '-' ?></td>
                <td><?= $dt->gramasi ?? $dt->Gramasi ?? '-' ?></td>
                <td><?= $dt->warna ?? $dt->Warna ?? '-' ?></td>
            </tr>
        </tbody>
    </table>

    <table class="po-table-detail">
        <thead>
            <tr>
                <th colspan="5">RINCIAN JUMLAH & UKURAN</th>
            </tr>
            <tr>
                <th style="background:#eee; color:#333;">Size</th>
                <th style="background:#eee; color:#333;">Pendek</th>
                <th style="background:#eee; color:#333;">Panjang</th>
                <th style="background:#eee; color:#333;">Tunik</th>
                <th style="background:#eee; color:#333;">Anak</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $labels = ['xs', 's', 'm', 'l', 'xl', 'xxl', 'xxxl', '4xl', '5xl'];
            $has_value = false;
            foreach($labels as $l): 
                $row = isset($sizes->$l) ? (object)$sizes->$l : null;
                if (!$row) continue;
                
                // Get values safely (handle both lower and capitalized)
                $v_pendek  = $row->pendek ?? $row->Pendek ?? null;
                $v_panjang = $row->panjang ?? $row->Panjang ?? null;
                $v_tunik   = $row->tunik ?? $row->Tunik ?? null;
                $v_anak    = $row->anak ?? $row->Anak ?? null;

                if (empty($v_pendek) && empty($v_panjang) && empty($v_tunik) && empty($v_anak)) continue;
                $has_value = true;
            ?>
            <tr>
                <td class="font-weight-bold" style="background:#f9f9f9;"><?= strtoupper($l) ?></td>
                <td><?= $v_pendek ?: '-' ?></td>
                <td><?= $v_panjang ?: '-' ?></td>
                <td><?= $v_tunik ?: '-' ?></td>
                <td><?= $v_anak ?: '-' ?></td>
            </tr>
            <?php endforeach; ?>
            
            <?php if(!$has_value): ?>
            <tr>
                <td colspan="5" class="text-muted italic">Tidak ada rincian ukuran tercatat</td>
            </tr>
            <?php endif; ?>

            <tr style="background: #fafafa; font-weight: 800; font-size: 15px;">
                <td>TOTAL</td>
                <td colspan="4" class="text-center text-primary"><?= $p->jumlah ?> PCS</td>
            </tr>
        </tbody>
    </table>

    <?php if(!empty($p->catatan)): ?>
    <div class="mt-4">
        <label class="po-total-label mb-1 d-block">Catatan Khusus :</label>
        <div class="p-3 border rounded bg-light" style="white-space: pre-line; font-size: 13px; font-weight: 500; border-style: dashed; border-width: 2px;">
            <?= $p->catatan ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="po-summary-box">
        <div class="row align-items-center">
            <div class="col-6">
                <div class="po-total-label">Harga Satuan</div>
                <div class="font-weight-bold h5 mb-0">Rp <?= number_format($p->harga_satuan, 0, ',', '.') ?></div>
            </div>
            <div class="col-6 text-right border-left">
                <div class="po-total-label">Total Tagihan</div>
                <div class="po-total-val">Rp <?= number_format($p->total, 0, ',', '.') ?></div>
                <div class="small font-weight-bold text-muted mt-1">
                    Diskon: Rp <?= number_format($p->diskon, 0, ',', '.') ?> 
                    · Qty: <?= $p->jumlah ?> pcs
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('Admin/header'); ?>

<?php
$map = [
    1=>'Masuk',2=>'Pembelian Bahan',3=>'Cutting',4=>'Proofing',
    5=>'Printing',6=>'Finishing',7=>'Jahit',8=>'Packing',9=>'Selesai'
];

$color = [
    1=>'primary',
    2=>'info', 3=>'info', 4=>'info',
    5=>'warning', 6=>'warning', 7=>'warning',
    8=>'secondary',
    9=>'success'
];
?>

<style>
.row-monitoring{display:flex;flex-wrap:wrap;margin:-10px}
.col-card{flex:0 0 33.333%;padding:10px}
@media (max-width:991px){ .col-card{flex:0 0 50%} }
@media (max-width:576px){ .col-card{flex:0 0 100%} }
.card-monitoring{background:linear-gradient(180deg,#fff,#fafbff);border-radius:18px;box-shadow:0 12px 30px rgba(34,74,190,0.08);padding:18px;min-height:160px}
.card-monitoring .meta-lines{font-size:13px;color:#6c757d;margin-bottom:8px}
.card-monitoring .progress{margin-bottom:8px}
.st-badge{padding:6px 14px;border-radius:12px;font-size:12px;font-weight:700;background:linear-gradient(90deg,#4e73df,#224abe);color:#fff}
.step-btn{display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:12px;text-decoration:none;font-weight:600}
.step-done{background:#e9f2ff;color:#0b3d91;pointer-events:none}
.step-active{color:#fff;background:#224abe}
.step-next{border:2px dashed rgba(34,74,190,0.15);color:#495057}
.step-box .step-icon{width:46px;height:46px;line-height:46px;font-size:18px}
.step-box{min-width:80px;padding:10px;border-radius:10px;background:#fff;margin:0 6px;text-align:center}
.step-box.step-done{background:#f1f8ff}
.step-box.step-active{box-shadow:0 6px 18px rgba(34,74,190,0.15)}
.step-box .text-muted{font-size:11px}

/* Tombol aksi pada kartu produksi */
.card-monitoring .btn{min-width:42px;border-radius:8px;padding:6px 10px}
.card-monitoring .btn i{margin-right:6px}
.card-monitoring .btn-outline-secondary{background:transparent;border-color:rgba(34,74,190,0.08);color:#224abe}
.card-monitoring .btn-outline-secondary:hover{background:rgba(34,74,190,0.04)}
.card-monitoring .btn-preview{width:40px;height:38px;padding:0;display:inline-flex;align-items:center;justify-content:center}
.no-wrap{white-space:nowrap}
.card-monitoring .btn:focus{box-shadow:none!important}

</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold mb-0">Monitoring Produksi Aktif</h3>
            <small class="text-muted">Total: <?= count($produksi_aktif) ?> pesanan</small>
        </div>

        <div class="d-flex align-items-center">
            <div class="mr-3" style="min-width:220px;">
                <div class="input-group input-group-sm">
                    <input id="prod-search" class="form-control form-control-sm" placeholder="Cari ID atau nama..." />
                    <div class="input-group-append">
                        <button class="btn btn-sm btn-outline-secondary" id="btn-search"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </div>

            <div>
                <button id="densityToggle" class="btn btn-sm btn-outline-primary" title="Toggle Density">Density: <span id="densityLabel">Comfort</span></button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-9">
            <div class="row-monitoring">
                <?php foreach($produksi_aktif as $p): 
                    $step = (int)$p->progress_produksi;
                    if ($step < 1 || $step > 9) $step = 1; // safety fallback
                    $progress = round(($step/9)*100);
                    $accent = [
                        'primary'=>'#4e73df','info'=>'#17a2b8','warning'=>'#fd7e14','secondary'=>'#6c757d','success'=>'#28a745'
                    ];
                    $cname = $color[$step] ?? 'primary';
                    $caccent = isset($accent[$cname]) ? $accent[$cname] : '#4e73df';
                ?>
                <div class="col-card animate-up delay-1" data-id="<?= $p->id_pesanan ?>" data-name="<?= strtolower($p->nama_pelanggan) ?>" data-product="<?= htmlspecialchars($p->nama_produk ?? '-') ?>" data-jenis="<?= htmlspecialchars($p->jenis_sablon) ?>" data-qty="<?= $p->jumlah ?>" data-tanggal="<?= !empty($p->tanggal)?date('d M Y',strtotime($p->tanggal)):'-' ?>" data-estimasi="<?= !empty($p->estimasi_selesai)?date('d M Y',strtotime($p->estimasi_selesai)):'-' ?>" data-progress="<?= $progress ?>" data-status="<?= htmlspecialchars($map[$step]) ?>">
                    <div class="card-monitoring p-3" style="border-left:6px solid <?= $caccent ?>;min-height:140px;">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="font-weight-bold mb-1"><?= $p->no_resi ?? '#'.$p->id_pesanan ?> - <?= $p->nama_pelanggan ?></h6>
                                <small class="text-muted"><?= $p->jenis_sablon ?> · <?= $p->jumlah ?> pcs</small>
                            </div>
                            <span class="badge st-badge" style="background:<?= $caccent ?>;color:#fff;"><?= $map[$step] ?></span>
                        </div>

                        <div class="mb-2">
                             <?php if(!empty($p->desain)): ?>
                                <div class="text-center mb-2" style="background:#f4f7fe; border-radius:10px; padding:5px; height:120px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                    <img src="<?= base_url('assets/uploads/desain/'.$p->desain) ?>" style="max-width:100%; max-height:100%; border-radius:8px;" alt="Design">
                                </div>
                            <?php else: ?>
                                <div class="text-center mb-2" style="background:#eee; border-radius:10px; height:120px; display:flex; align-items:center; justify-content:center; flex-direction:column; color:#aaa;">
                                    <i class="fas fa-image fa-2x"></i>
                                    <small>No Design</small>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between small font-weight-bold mb-1">
                                <span>Progress</span>
                                <span style="color:<?= $caccent ?>;font-weight:700"><?= $progress ?>%</span>
                            </div>

                            <div class="progress" style="height:10px;border-radius:10px;overflow:hidden;">
                                <div class="progress-bar" role="progressbar" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?= $progress ?>%;background:<?= $caccent ?>;box-shadow:inset 0 -3px 6px rgba(0,0,0,0.06);"></div>
                            </div>

                            <div class="meta-lines">
                                <div><strong>Tgl Order:</strong> <span class="date no-wrap"><?= !empty($p->tanggal) ? date('d M Y', strtotime($p->tanggal)) : '-' ?></span></div>
                                <div><strong>Estimasi Selesai:</strong> <span class="date no-wrap"><?= !empty($p->estimasi_selesai) ? date('d M Y', strtotime($p->estimasi_selesai)) : '-' ?></span></div>
                            </div>

                            <div class="text-right mt-1">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-info mr-1" data-toggle="modal" data-target="#modalPO<?= $p->id_pesanan ?>" title="Lihat Cetakan PO"><i class="fas fa-file-invoice"></i></button>
                                    <button class="btn btn-sm btn-outline-primary mr-1" data-toggle="modal" data-target="#modalUpdate<?= $p->id_pesanan ?>" title="Update Status"><i class="fas fa-edit"></i></button>
                                    <a href="<?= base_url('Pesanan/hapus/'.$p->id_pesanan) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pesanan?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MODAL PO DETAIL -->
                <div class="modal fade" id="modalPO<?= $p->id_pesanan ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
                            <div class="modal-header border-0 bg-light">
                                <h5 class="modal-title font-weight-bold">Cetakan PO #<?= $p->no_resi ?? $p->id_pesanan ?></h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body p-0">
                                <?php $this->load->view('Admin/po_modal_partial', ['p' => $p]); ?>
                            </div>
                            <div class="modal-footer border-0">
                                <button class="btn btn-primary px-4" onclick="window.print()">Cetak PO</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MODAL UPDATE -->
                <div class="modal fade" id="modalUpdate<?= $p->id_pesanan ?>">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0" style="border-radius:20px;">
                            <div class="modal-header border-0">
                                <h5 class="font-weight-bold">Update Produksi #<?= $p->id_pesanan ?></h5>
                                <button class="close" data-dismiss="modal">&times;</button>
                            </div>

                            <div class="modal-body">
                                <?php foreach($map as $k=>$v): ?>

                                    <?php if($k < $step): ?>
                                        <div class="step-btn step-done mb-2">
                                            ✔ <?= $v ?>
                                        </div>

                                    <?php elseif($k == $step): ?>
                                        <div class="step-btn step-active bg-<?= $color[$k] ?> mb-2">
                                            ▶ <?= $v ?>
                                        </div>

                                    <?php else: ?>
                                        <a href="<?= base_url("Pesanan/update_progress/$p->id_pesanan/$k/produksi") ?>"
                                           class="step-btn step-next mb-2">
                                            <?= $v ?>
                                        </a>
                                    <?php endif; ?>

                                <?php endforeach; ?>

                                <hr>
                                <form action="<?= base_url('Pesanan/set_estimasi/'.$p->id_pesanan) ?>" method="POST" class="form-inline">
                                    <label class="mr-2">Set Estimasi Selesai:</label>
                                    <input type="date" name="estimasi_selesai" class="form-control mr-2" value="<?= !empty($p->estimasi_selesai) ? $p->estimasi_selesai : '' ?>">
                                    <button class="btn btn-sm btn-primary" type="submit">Simpan Estimasi</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card p-3 mb-3 sticky-top" style="border-radius:12px;box-shadow:0 6px 20px rgba(34,74,190,0.06);">
                <h6 class="font-weight-bold">Ringkasan Produksi</h6>
                <ul class="list-unstyled small mt-2">
                    <?php for($i=1;$i<=9;$i++): ?>
                        <li class="d-flex justify-content-between align-items-center py-1">
                            <span><?= $map[$i] ?></span>
                            <span class="badge badge-pill" style="background:<?= ($color[$i]=='primary')? '#4e73df': (($color[$i]=='info')? '#17a2b8': (($color[$i]=='warning')? '#fd7e14': (($color[$i]=='success')? '#28a745':'#6c757d'))) ?>;color:white;padding:6px 10px;"> <?= $stats[$i] ?? 0 ?> </span>
                        </li>
                    <?php endfor; ?>
                </ul>

                <hr>
                <h6 class="font-weight-bold">Estimasi Mendekat (7 hari)</h6>
                <?php if(empty($upcoming)): ?><p class="text-muted small">Tidak ada pesanan mendekati estimasi.</p><?php else: ?>
                    <?php foreach($upcoming as $u): ?>
                        <div class="small mb-2">
                            <strong>#<?= $u->id_pesanan ?></strong> - <?= $u->nama_pelanggan ?>
                            <div class="text-muted small"><?= date('d M Y', strtotime($u->estimasi_selesai)) ?> · <?= $map[$u->progress_produksi] ?? 'Dalam Proses' ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <a href="<?= base_url('Laporan') ?>" class="btn btn-sm btn-outline-primary btn-block mt-2">Lihat Laporan</a>
            </div>
        </div>
    </div>

<!-- PREVIEW MODAL -->
<div class="modal fade" id="modalPreview" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header bg-white">
        <h5 class="modal-title">Preview Pesanan <span id="pv-id"></span></h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <p><strong>Pelanggan:</strong> <span id="pv-name"></span></p>
        <p><strong>Produk:</strong> <span id="pv-product"></span></p>
        <p><strong>Jenis:</strong> <span id="pv-jenis"></span></p>
        <p><strong>Jumlah:</strong> <span id="pv-qty"></span></p>
        <p><strong>Tanggal Order:</strong> <span id="pv-tanggal"></span></p>
        <p><strong>Estimasi Selesai:</strong> <span id="pv-estimasi"></span></p>
        <p><strong>Status:</strong> <span id="pv-status"></span> · <strong>Progress:</strong> <span id="pv-progress"></span>%</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
        <a href="#" id="pv-link" class="btn btn-sm btn-primary">Kelola Pesanan</a>
      </div>
    </div>
  </div>
</div>

<script>
// Density toggle (Comfort / Compact)
(function(){
    const btn = document.getElementById('densityToggle');
    const label = document.getElementById('densityLabel');
    function applyDensity(d){
        if(d === 'compact'){
            document.body.classList.add('density-compact');
            label.innerText = 'Compact';
        } else {
            document.body.classList.remove('density-compact');
            label.innerText = 'Comfort';
        }
        localStorage.setItem('rns_density', d);
    }
    // read saved
    const saved = localStorage.getItem('rns_density') || 'comfort';
    applyDensity(saved);
    btn.addEventListener('click', function(){
        const cur = document.body.classList.contains('density-compact') ? 'compact' : 'comfort';
        applyDensity(cur === 'compact' ? 'comfort' : 'compact');
    });

    // simple search filter
    const search = document.getElementById('prod-search');
    const btnSearch = document.getElementById('btn-search');
    function doSearch(){
        const q = (search.value || '').toLowerCase().trim();
        document.querySelectorAll('.col-card').forEach(function(el){
            const id = el.getAttribute('data-id');
            const name = el.getAttribute('data-name');
            const ok = !q || id.indexOf(q) !== -1 || name.indexOf(q) !== -1;
            el.style.display = ok ? '' : 'none';
        });
    }
    btnSearch.addEventListener('click', doSearch);
    search.addEventListener('keydown', function(e){ if(e.key === 'Enter') doSearch(); });

    // init tooltips (if bootstrap/jQuery available)
    if (typeof $ !== 'undefined' && $.fn && $.fn.tooltip) {
        $('.btn-preview, .btn-outline-danger').tooltip();
    }

    // preview modal behaviour
    document.querySelectorAll('.btn-preview').forEach(function(btn){
        btn.addEventListener('click', function(){
            const id = this.getAttribute('data-id');
            const card = document.querySelector('.col-card[data-id="'+id+'"]');
            if (!card) return;
            document.getElementById('pv-id').innerText = '#'+id;
            document.getElementById('pv-name').innerText = card.getAttribute('data-name');
            document.getElementById('pv-product').innerText = card.getAttribute('data-product');
            document.getElementById('pv-jenis').innerText = card.getAttribute('data-jenis');
            document.getElementById('pv-qty').innerText = card.getAttribute('data-qty');
            document.getElementById('pv-tanggal').innerText = card.getAttribute('data-tanggal');
            document.getElementById('pv-estimasi').innerText = card.getAttribute('data-estimasi');
            document.getElementById('pv-status').innerText = card.getAttribute('data-status');
            document.getElementById('pv-progress').innerText = card.getAttribute('data-progress');
            document.getElementById('pv-link').href = '<?= base_url('Pesanan') ?>';
            if (typeof $ !== 'undefined' && $.fn && $.fn.modal) {
                $('#modalPreview').modal('show');
            }
        });
    });
})();
</script>
</div>

<?php $this->load->view('Admin/footer'); ?>

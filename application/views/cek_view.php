<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Pesanan - RNS Sablon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        /* ANIMATION SYSTEM */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-up { animation: fadeInUp 0.6s ease-out backwards; }
        .animate-scale { animation: scaleIn 0.5s ease-out backwards; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

        .hero { 
            background: #000080; 
            color: white; 
            padding: 60px 0; 
            border-radius: 0 0 50px 50px; 
            margin-bottom: 3rem; 
            position: relative; 
            overflow: hidden;
            animation: fadeIn 1s ease-in;
        }

        .search-card { 
            margin-top: -50px; 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            animation: scaleIn 0.5s ease-out 0.2s backwards;
        }
        .tracking-card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            transition: 0.3s;
            animation: fadeInUp 0.5s ease-out;
        }
        .step-box { text-align: center; position: relative; flex: 0 0 auto; min-width:96px; padding: 8px 12px; }
        .step-icon { width: 52px; height: 52px; line-height: 52px; border-radius: 50%; background: #e9ecef; color: #adb5bd; margin: 0 auto 10px; font-size: 18px; transition: 0.3s; }
        .step-done .step-icon { color: #fff; box-shadow: 0 6px 16px rgba(0,0,0,0.06); }
        .step-active .step-icon { box-shadow: 0 8px 22px rgba(0,0,0,0.08); transform: scale(1.06); }
        .line { position: absolute; top: 34px; left: 12px; width: calc(100% - 24px); height: 4px; background: #e9ecef; z-index: -1; border-radius: 4px; }
        .katalog-card { border: none; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .katalog-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .katalog-card .card-img-top { height: 220px; object-fit: cover; transition: all 0.5s; }
        .katalog-card:hover .card-img-top { transform: scale(1.05); }
        .btn-order { border-radius: 50px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 12px; padding: 8px 0; }

        /* color palette per step */
        .step-color-1 .step-icon { background:#000080 }
        .step-color-2 .step-icon, .step-color-3 .step-icon, .step-color-4 .step-icon { background:#17a2b8 }
        .step-color-5 .step-icon, .step-color-6 .step-icon, .step-color-7 .step-icon { background:#fd7e14 }
        .step-color-8 .step-icon { background:#6c757d }
        .step-color-9 .step-icon { background: linear-gradient(90deg,#28a745,#20c046); box-shadow:0 8px 22px rgba(40,167,69,0.24); }
        .step-color-1 .step-icon, .step-color-2 .step-icon, .step-color-3 .step-icon, .step-color-4 .step-icon, .step-color-5 .step-icon, .step-color-6 .step-icon, .step-color-7 .step-icon, .step-color-8 .step-icon, .step-color-9 .step-icon { color:#fff }

        /* Layout & info card polishing */
        .tracking-card { padding:20px 28px; }
        .tracking-card .timeline-steps { gap:20px; align-items:center; justify-content:flex-start; flex-wrap:wrap; overflow-x:visible; padding-bottom:6px; padding-left:8px }
        .info-row{ display:flex; flex-direction:column; gap:18px; margin-bottom:20px }
        .info-card{ background:#fff;border-radius:14px;padding:14px 18px; box-shadow:0 8px 22px rgba(34,74,190,0.04); }
        .info-card .small.text-muted{ color:#6c757d }
        .circle-progress{ width:84px;height:84px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:conic-gradient(#e9ecef 0%, #e9ecef 100%); }
        .circle-progress .inner-circle{ width:56px;height:56px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;font-weight:700 }
        @media (max-width:768px){ 
            .info-row{ flex-direction:column; align-items:stretch } 
            .tracking-card{padding:18px} 
            .hero h1 { font-size: 2.5rem !important; }
            .hero .mt-2 { font-size: 14px; padding: 6px 16px; }
            .katalog-card .card-img-top { height: 180px; }
        }
        @media (max-width: 576px) {
            .hero { padding: 40px 0; border-radius: 0 0 30px 30px; margin-bottom: 2rem; }
            .search-card { margin-top: -30px; }
        }

        /* Selesai special */
        .step-color-9.step-done .step-icon { transform: scale(1.05); animation: pop 480ms ease-out; }
        @keyframes pop { 0% { transform: scale(.6); } 60% { transform: scale(1.12); } 100% { transform: scale(1); } }

        .step-box p.font-weight-bold{ font-size:14px; margin-bottom:6px }
        .step-box small{ font-size:12px }

        .finished-badge { position:absolute; right:18px; top:12px; background:linear-gradient(90deg,#28a745,#20c046); color:#fff; padding:8px 12px; border-radius:14px; font-weight:700; box-shadow:0 8px 20px rgba(32,166,69,0.12); }
    </style>
</head>
<body>

<div class="hero text-center d-flex flex-column align-items-center justify-content-center">
        <div>
            <!-- Logo Image (Replace 'logo_fix.jpeg' with your transparent PNG file if needed) -->
            <img src="<?= base_url('assets/img/logo_fix-removebg-preview.png') ?>" alt="RNS SABLON" style="max-width: 250px; height: auto; border-radius: 10px; display: block; margin: 0 auto;">
            <div class="mt-3" style="background: white; color: #000080; padding: 8px 25px; border-radius: 50px; font-weight: bold; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                Teman Tumbuh Bareng
            </div>
        </div>
    </div>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card search-card p-4">
                <form action="" method="GET">
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control form-control-lg border-0 bg-light" placeholder="Masukkan No. Resi atau Nama Anda..." value="<?= @$_GET['keyword'] ?>" style="border-radius: 10px 0 0 10px;">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4" type="submit" style="border-radius: 0 10px 10px 0;">Cek Status</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if($pesanan): foreach($pesanan as $p): ?>
    <div class="row mt-5 justify-content-center">
        <div class="col-md-10">
            <div class="card tracking-card p-4 bg-white">
<div class="d-flex justify-content-between align-items-center mb-4" style="position:relative">
                    <h5 class="font-weight-bold">No. Resi: <span class="text-primary"><?= $p->no_resi ?? '#'.$p->id_pesanan ?></span></h5>
                    <?php
                        $payClass = ($p->pembayaran == 'Lunas') ? 'badge-success' : (($p->pembayaran=='Cicil') ? 'badge-info' : 'badge-danger');
                    ?>
                    <span class="badge badge-pill p-2 px-3 <?= $payClass ?>">
                        <?= $p->pembayaran ?><?= ($p->pembayaran != 'Belum Bayar') ? ' (Rp '.number_format($p->paid,0,',','.').')' : '' ?>
                    </span>

                    <?php if ((int)$p->progress_produksi >= 9): ?>
                        <div class="finished-badge">Selesai<?= (!empty($p->tanggal_selesai) ? ' · '.date('d M Y', strtotime($p->tanggal_selesai)) : '') ?></div>
                    <?php endif; ?>
                </div>



                <?php
                    $mapSteps = [
                        1=>'Masuk',2=>'Pembelian Bahan',3=>'Cutting',4=>'Proofing',
                        5=>'Printing',6=>'Finishing',7=>'Jahit',8=>'Packing',9=>'Selesai'
                    ];
                    // hex palette used for connector coloring
                    $stepColors = [1=>'#000080',2=>'#17a2b8',3=>'#17a2b8',4=>'#17a2b8',5=>'#fd7e14',6=>'#fd7e14',7=>'#fd7e14',8=>'#6c757d',9=>'#28a745'];
                    $cur = (int)$p->progress_produksi;
                    $percent = round(($cur/9)*100);
                ?>

                <div class="row align-items-start">
                    <div class="col-md-3">
                        <div class="info-row">
                            <div class="info-card d-flex align-items-center">
                                <div class="circle-progress mr-3" data-pct="<?= $percent ?>">
                                    <div class="inner-circle"><?= $percent ?>%</div>
                                </div>
                                <div>
                                    <div class="small text-muted">Progress</div>
                                    <div class="font-weight-bold"><?= $mapSteps[$cur] ?? 'Dalam Proses' ?></div>
                                </div>
                            </div>

                            <div class="info-card">
                                <div class="small text-muted">Estimasi Selesai</div>
                                <div class="font-weight-bold"><?= (!empty($p->estimasi_selesai)) ? date('d M Y', strtotime($p->estimasi_selesai)) : '-' ?></div>
                            </div>

                            <div class="info-card">
                                <div class="small text-muted">Status Pembayaran</div>
                                <div class="font-weight-bold"><?= $p->pembayaran ?> <?= ($p->pembayaran!='Belum Bayar')? '· Rp '.number_format($p->paid,0,',','.') : '' ?></div>
                                <div class="small text-muted">Sisa: <strong>Rp <?= number_format($p->sisa,0,',','.') ?></strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="timeline-steps d-flex" style="padding:8px 6px;">
<?php for($k=1;$k<=9;$k++):
                        $lbl = $mapSteps[$k];
                        $statusClass = 'step-next';
                        if ($k < $cur) $statusClass = 'step-done';
                        if ($k == $cur) $statusClass = 'step-active';
                        $colorClass = ($k <= $cur) ? 'step-color-'.$k : ''; // per-step palette, only for done/active steps

                        $dateLabel = '-';
                        if ($k == 1 && !empty($p->tanggal)) $dateLabel = date('d M Y', strtotime($p->tanggal));
                        if ($k >= 2 && !empty($p->tanggal_mulai)) $dateLabel = date('d M Y', strtotime($p->tanggal_mulai));
                        if ($k == 9 && !empty($p->tanggal_selesai)) $dateLabel = date('d M Y', strtotime($p->tanggal_selesai));
?>
                        <div class="step-box <?= $statusClass ?> <?= $colorClass ?>">
                            <div class="line" style="<?= ($k < $cur) ? 'background:'.$stepColors[$k].';' : '' ?>"></div>
                            <div class="step-icon">
                                <?php
                                    $icon = 'fa-circle';
                                    if ($statusClass == 'step-done') $icon = ($k==9) ? 'fa-trophy' : 'fa-check';
                                    elseif ($statusClass == 'step-active') $icon = 'fa-spinner fa-pulse';
                                ?>
                                <i class="fas <?= $icon ?>"></i>
                            </div>
                            <p class="font-weight-bold mb-0" style="color:<?= ($statusClass!='step-next') ? '#12263f' : '#495057' ?>"><?= $lbl ?></p>
                            <small class="text-muted d-block mt-1"><?= $dateLabel ?></small>
                        </div>
                    <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-light rounded text-center">
                    <p class="mb-0">Halo <strong><?= $p->nama_pelanggan ?></strong>, pesanan <strong><?= $p->jumlah ?> pcs</strong> Anda saat ini dalam tahap <strong><?= $mapSteps[$cur] ?? 'Dalam Proses' ?></strong> (progress: <strong><?= round(($cur/9)*100) ?>%</strong>).</p>
                    <p class="mb-0">Tanggal Order: <strong><?= (!empty($p->tanggal)) ? date('d M Y', strtotime($p->tanggal)) : '-' ?></strong></p>
                    <p class="mb-0">Tanggal Mulai Produksi: <strong><?= (!empty($p->tanggal_mulai)) ? date('d M Y', strtotime($p->tanggal_mulai)) : '-' ?></strong></p>
                    <p class="mb-0">Estimasi Selesai: <strong><?= (!empty($p->estimasi_selesai)) ? date('d M Y', strtotime($p->estimasi_selesai)) : '-' ?></strong></p>
                    <p class="mb-0">Tanggal Selesai: <strong><?= (!empty($p->tanggal_selesai)) ? date('d M Y', strtotime($p->tanggal_selesai)) : '-' ?></strong></p>
                    <hr>
                    <p class="mb-0">Status Pembayaran: <strong><?= $p->pembayaran ?></strong>
                    <?php if(isset($p->paid) && $p->pembayaran != 'Belum Bayar'): ?> · Terbayar: <strong>Rp <?= number_format($p->paid,0,',','.') ?></strong> · Sisa: <strong>Rp <?= number_format($p->sisa,0,',','.') ?></strong><?php endif; ?></p>
                </div>

                <div class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold mb-0"><i class="fas fa-file-invoice mr-2 text-primary"></i>Rincian Pesanan (PO)</h5>
                        <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#poDetail<?= $p->id_pesanan ?>">
                            <i class="fas fa-eye mr-1"></i> Lihat/Sembunyikan Detail
                        </button>
                    </div>
                    <div class="collapse" id="poDetail<?= $p->id_pesanan ?>">
                        <div class="card card-body p-0 border-0 shadow-sm overflow-hidden" style="border-radius:15px;">
                            <?php $this->load->view('Admin/po_modal_partial', ['p' => $p]); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; endif; ?>

    <div class="mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="font-weight-bold text-dark">Mungkin Anda Tertarik</h3>
        
        </div>
        
        <div class="row">
            <?php
            // items passed from controller
            // $data['katalog'] should be available
            if(isset($katalog)) $items = $katalog;
            else {
                 // Fallback if accessed directly without controller update (safety)
                 $items = []; 
            }
            foreach($items as $i):
            ?>
            <div class="col-12 col-sm-6 col-md-3 mb-4 animate-up delay-1">
                <div class="card katalog-card h-100">
                    <a href="<?= site_url('welcome/detail/'.$i['slug']) ?>" style="text-decoration:none; color:inherit">
                        <img src="<?= base_url('assets/img/'.$i['img']) ?>" class="card-img-top" alt="<?= $i['name'] ?>">
                        <div class="card-body p-3 d-flex flex-column text-center">
                            <h6 class="font-weight-bold mb-1 text-dark" style="font-size: 16px;"><?= $i['name'] ?></h6>
                            <p class="text-muted small mb-3" style="font-size: 13px;"><?= $i['desc'] ?></p>
                            <div class="btn btn-outline-primary btn-sm btn-block btn-order mt-auto">
                                Lihat Detail
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    </div>
</div> <!-- End Container -->

<!-- Full Width Bottom CTA & Footer Wrapper -->
<div style="background: #000080; border-radius: 50px 50px 0 0; margin-top: 5rem; padding-top: 3rem; padding-bottom: 2rem;">
    <!-- CTA Section -->
    <div class="container text-center text-white mb-5">
        <h2 class="font-weight-bold mb-3 d-none d-md-block">Mau Bikin Kaos Komunitas?</h2>
        <h3 class="font-weight-bold mb-3 d-block d-md-none">Bikin Kaos Komunitas?</h3>
        <p class="lead mb-4" style="opacity: 0.9; font-size: 1.1rem;">Dapatkan harga khusus!</p>
        <a href="https://wa.me/6285867251945?text=Halo Admin, saya mau tanya harga khusus komunitas" class="btn btn-light btn-lg px-5 font-weight-bold text-primary shadow-sm" style="border-radius: 50px; font-size: 1rem;">Hubungi Admin</a>
    </div>

    <!-- Footer Section -->
    <footer class="text-center text-white-50 border-top border-primary pt-4">
        <div class="container">
            <small>&copy; 2026 RNS Sablon - Profesional Tracking System</small>
            <br>
            <small class="text-white-50" style="font-size: 10px;">Created with &hearts; for Community</small>
        </div>
    </footer>
</div>

<!-- Inline overrides & confetti (force visible even with aggressive cache) -->
<style>
/* Force color palette and stronger visuals */
.step-color-1 .step-icon { background:#000080 !important }
.step-color-2 .step-icon, .step-color-3 .step-icon, .step-color-4 .step-icon { background:#17a2b8 !important }
.step-color-5 .step-icon, .step-color-6 .step-icon, .step-color-7 .step-icon { background:#fd7e14 !important }
.step-color-8 .step-icon { background:#6c757d !important }
.step-color-9 .step-icon { background: linear-gradient(90deg,#28a745,#20c046) !important; box-shadow:0 8px 22px rgba(40,167,69,0.24) !important }

.step-color-1 .line { background:#000080 !important }
.step-color-2 .line, .step-color-3 .line, .step-color-4 .line { background:#17a2b8 !important }
.step-color-5 .line, .step-color-6 .line, .step-color-7 .line { background:#fd7e14 !important }
.step-color-8 .line { background:#6c757d !important }
.step-color-9 .line { background:#28a745 !important }

.finished-badge { transform-origin:center right; }
.step-color-9.step-done .step-icon { transform: scale(1.08) !important }

/* Confetti styles */
.rns-confetti { position: fixed; left:0; top:0; width:100%; height:100%; pointer-events:none; overflow:visible; z-index:2000; }
.rns-confetti-piece { position:absolute; width:10px; height:14px; opacity:0.98; top:-5vh; animation:rns-fall 2200ms cubic-bezier(.15,.85,.25,1) forwards; border-radius:2px; }
@keyframes rns-fall { 0% { transform: translateY(-10vh) rotate(0deg); opacity:1; } 100% { transform: translateY(110vh) rotate(360deg); opacity:0.98; } }

/* responsive tweaks */
@media (max-width:767px){ .step-icon{width:44px;height:44px;line-height:44px;font-size:18px} .katalog-card img{height:140px} }
</style>

<script>
(function(){
    function fireConfetti(){
        var container = document.createElement('div');
        container.className = 'rns-confetti';
        var colors = ['#28a745','#20c046','#000080','#fd7e14','#17a2b8'];
        for(var i=0;i<40;i++){
            var c = document.createElement('div');
            c.className = 'rns-confetti-piece';
            c.style.left = (20 + Math.random()*60) + '%';
            c.style.background = colors[Math.floor(Math.random()*colors.length)];
            c.style.transform = 'translateY(-10vh) rotate(' + (Math.random()*360) + 'deg)';
            c.style.animationDelay = (Math.random()*400) + 'ms';
            c.style.opacity = (0.85 + Math.random()*0.15);
            container.appendChild(c);
        }
        document.body.appendChild(container);
        setTimeout(function(){ container.remove(); }, 2600);
    }

    document.addEventListener('DOMContentLoaded', function(){
        // if any finished badges present, fire confetti once
        var finished = document.querySelectorAll('.finished-badge');
        if (finished && finished.length) {
            setTimeout(function(){ fireConfetti(); }, 350);
        }
        // animate circle progress elements
        document.querySelectorAll('.circle-progress').forEach(function(el){
            var pct = parseInt(el.getAttribute('data-pct') || 0, 10);
            var color = '#000080';
            if (pct >= 100) color = '#28a745';
            else if (pct >= 60) color = '#fd7e14';
            else if (pct >= 30) color = '#17a2b8';
            el.style.transition = 'background 900ms ease';
            // start from 0 then animate to pct
            el.style.background = 'conic-gradient(#e9ecef 0%, #e9ecef 100%)';
            setTimeout(function(){ el.style.background = 'conic-gradient(' + color + ' ' + pct + '%, #e9ecef 0)'; }, 80);
        });
        // small UI enhancement: hover effect for steps shows tooltip-like date
        document.querySelectorAll('.step-box').forEach(function(sb){
            var d = sb.querySelector('small');
            if (!d) return;
            sb.addEventListener('mouseenter', function(){
                if (d.innerText.trim() !== '-') {
                    sb.setAttribute('title', d.innerText);
                }
            });
        });
    });
})();
</script>

</body>
</html>
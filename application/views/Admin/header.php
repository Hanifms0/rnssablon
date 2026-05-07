<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RNR Sablon - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#F7F9FC; --muted:#6B778C; --accent:#224abe; --accent-2:#4e73df; --card-shadow: rgba(34,74,190,0.06);
        }
        body { background-color: var(--bg); font-family: 'Inter', 'Segoe UI', sans-serif; font-size:15px; line-height:1.6; color:#213547; }
        
        /* Sidebar Single & Fixed */
        .sidebar { 
            width: 220px; height: 100vh; background: #FFF; position: fixed; 
            left: 0; top: 0; border-right: 1px solid #E8EDF8; padding: 28px 16px;
            display: flex; flex-direction: column; z-index: 1000;
        }

        /* Navigasi */
        .nav-link { 
            color: var(--muted); font-weight: 600; padding: 10px 12px; 
            border-radius: 10px; margin-bottom: 8px; transition: 0.2s; font-size:14px;
        }
        .nav-link:hover, .nav-link.active { background: #F3F6FF; color: var(--accent) !important; }
        .nav-link i { width: 26px; font-size: 16px; }

        /* Brand */
        .brand{display:flex;align-items:center;gap:10px;white-space:nowrap}
        .brand-logo{width:40px;height:40px;object-fit:contain;border-radius:8px;box-shadow:0 6px 18px rgba(34,74,190,0.08)}
        .brand-fallback{width:40px;height:40px;border-radius:8px;background:#224abe;color:#fff;display:flex;align-items:center;justify-content:center}
        .brand-title{font-size:15px;margin:0}
        .brand-sub{font-size:12px;color:var(--muted);line-height:1.1;margin-top:2px}


        /* Konten Utama */
        .main-content { 
            margin-left: 220px; padding: 28px; min-height: 100vh; 
        }

        /* CARD ANIMATION SYSTEM */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .animate-up { animation: fadeInUp 0.5s ease backwards; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        
        /* Card & Typography */
        .card { 
            border-radius:12px; 
            box-shadow:0 10px 30px var(--card-shadow); 
            border:0;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(34,74,190,0.12); }

        h3,h4,h5{ font-weight:700; color:#12263f }
        .text-muted { color:var(--muted) !important }

        /* Tables */
        .table th, .table td { padding: .9rem .75rem; vertical-align: middle; font-size:14px; }

        /* Buttons Premium */
        .btn { 
            border-radius:8px; 
            padding:.45rem .8rem; 
            font-weight:600; 
            transition: all 0.2s ease;
        }
        .btn:active { transform: scale(0.95); }
        .btn i { margin-right:6px }

        .sidebar-footer { border-top: 1px solid #F4F7FE; padding-top: 1rem; }

        @media (max-width: 1200px) {
            .main-content { padding: 20px }
        }

        /* Density compact mode */
        body.density-compact .main-content { padding: 12px }
        body.density-compact .card-monitoring { padding: 10px }
        body.density-compact .col-card { padding: 6px }
        body.density-compact .step-box { min-width: 72px; padding: 6px }
        body.density-compact .table th, body.density-compact .table td { padding: .45rem .5rem; font-size:13px }

        /* Steps wrapper utility */
        .steps-wrapper { display:flex; gap:8px; overflow-x:auto; padding:8px 0; -webkit-overflow-scrolling: touch }
        .step-box{min-width:120px; flex:0 0 auto; word-break:break-word; white-space:normal}

        /* Scrollbar Premium */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #a0aec0; }

        @media (max-width: 992px) {
            .sidebar { left: -220px; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand mb-4 px-1">
        <?php
            // coba cari file apa pun di assets/img yang mengandung kata 'logo' (case-insensitive)
            $logo_url = '';
            $dir = FCPATH . 'assets/img';
            if (is_dir($dir)) {
                $files = scandir($dir);
                foreach ($files as $f) {
                    if (preg_match('/logo/i', $f)) {
                        $logo_url = base_url('assets/img/' . $f);
                        break;
                    }
                }
            }
        ?>

        <?php if (!empty($logo_url)): ?>
            <img src="<?= $logo_url ?>" alt="RNS Sablon" class="brand-logo">
        <?php else: ?>
            <div class="brand-fallback"><i class="fas fa-tshirt"></i></div>
        <?php endif; ?>

        <div class="brand-text">
            <h5 class="brand-title">RNS Sablon</h5>
            <small class="brand-sub">Sablon Profesional</small>
        </div>
    </div>

    <ul class="nav flex-column mb-auto">
        <li class="nav-item">
            <a href="<?= base_url('index.php/Dashboard'); ?>" class="nav-link <?= ($this->uri->segment(1) == 'Dashboard' || $this->uri->segment(1) == '') ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url('index.php/Pesanan'); ?>" class="nav-link <?= ($this->uri->segment(1) == 'Pesanan') ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i> Kelola Pesanan
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url('index.php/Produksi'); ?>" class="nav-link <?= ($this->uri->segment(1) == 'Produksi') ? 'active' : ''; ?>">
                <i class="fas fa-tasks"></i> Produksi
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url('index.php/Laporan'); ?>" class="nav-link <?= ($this->uri->segment(1) == 'Laporan') ? 'active' : ''; ?>">
                <i class="fas fa-file-alt"></i> Laporan
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="<?= base_url('index.php/Auth/logout'); ?>" class="nav-link text-danger mt-3">
            <i class="fas fa-sign-out-alt"></i> <strong>Keluar</strong>
        </a>
    </div>
</div>

<div class="main-content">
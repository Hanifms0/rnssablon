<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $p['name'] ?> - RNS Sablon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .hero-mini { background: #000080; color: white; padding: 30px 0; border-radius: 0 0 30px 30px; margin-bottom: 2rem; }
        .back-link { color: white; text-decoration: none; font-weight: 600; opacity: 0.9; transition: 0.3s; }
        .back-link:hover { color: #fd7e14; text-decoration: none; opacity: 1; }
        .product-img { width: 100%; height: 400px; object-fit: cover; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .price-tag { font-size: 1.5rem; color: #000080; font-weight: 800; }
        .feature-box { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); height: 100%; transition: 0.3s; }
        .feature-box:hover { transform: translateY(-5px); }
        .feature-icon { font-size: 24px; color: #000080; margin-bottom: 10px; }
        .btn-wa { background: #25d366; color: white; font-weight: bold; border-radius: 50px; padding: 12px 30px; box-shadow: 0 8px 20px rgba(37,211,102,0.3); transition: 0.3s; }
        .btn-wa:hover { background: #20bd5a; transform: scale(1.05); color: white; }
        @media (max-width: 768px) {
            .product-img { height: 280px; }
            .hero-mini h2 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

<div class="hero-mini">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="<?= site_url('welcome') ?>" class="back-link"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
        <h2 class="font-weight-bold m-0 d-none d-sm-block">Detail Produk</h2>
        <div></div>
    </div>
</div>

<div class="container mb-5">
    <div class="row align-items-center">
        <!-- Left: Image -->
        <div class="col-md-6 mb-4">
            <img src="<?= base_url('assets/img/'.$p['img']) ?>" class="product-img" alt="<?= $p['name'] ?>">
        </div>

        <!-- Right: Details -->
        <div class="col-md-6">
            <h1 class="font-weight-bold text-dark mb-2"><?= $p['name'] ?></h1>
            <div class="mb-3">
                <span class="badge badge-primary px-3 py-2" style="background:#000080; border-radius:20px"><?= $p['desc'] ?></span>
            </div>
            
            <p class="price-tag mb-4"><?= $p['price'] ?></p>
            
            <p class="text-muted" style="font-size: 1.1rem; line-height: 1.6;">
                <?= $p['long_desc'] ?>
            </p>

            <div class="row my-4">
                <div class="col-6 mb-3">
                    <div class="feature-box text-center">
                        <i class="fas fa-medal feature-icon"></i>
                        <h6 class="font-weight-bold">Premium Quality</h6>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="feature-box text-center">
                        <i class="fas fa-paint-brush feature-icon"></i>
                        <h6 class="font-weight-bold">Custom Design</h6>
                    </div>
                </div>
            </div>

            <a href="https://wa.me/6285867251945?text=Halo Admin, saya tertarik dengan produk <?= $p['name'] ?>. Bisa minta info lebih lanjut?" target="_blank" class="btn btn-wa btn-lg btn-block">
                <i class="fab fa-whatsapp mr-2"></i> Pesan Sekarang
            </a>
            
            <p class="text-center text-muted small mt-3">Konsultasikan kebutuhan Anda gratis!</p>
        </div>
    </div>
</div>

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

</body>
</html>

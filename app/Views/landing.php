<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>CV Shania Berkah Tehnik - Distributor Wire Mesh & Clamp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" type="text/css" href="/assets/vendors/styles/core.css">
    <link rel="stylesheet" type="text/css" href="/assets/vendors/styles/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="/assets/vendors/styles/style.css">
    <style>
        /* User Dropdown */
        .user-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 220px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.25rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            z-index: 1100;
            overflow: hidden;
        }
        .user-dropdown.show { display: block; }
        .user-dropdown a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            color: #191c1e;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            text-decoration: none;
            transition: background 0.15s;
        }
        .user-dropdown a:hover {
            background: #f2f4f6;
        }
        .user-dropdown .user-dropdown hr {
            margin: 0;
            border: none;
            border-top: 1px solid #e2e8f0;
        }
        /* Cart Modal Overlay */
        .cart-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .cart-modal-overlay.show { display: flex; }
        .cart-modal {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            width: 420px;
            max-width: 90vw;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        .cart-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            background: #f7f9fb;
        }
        .cart-modal-header h6 {
            margin: 0;
            font-family: 'Hanken Grotesk', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: #191c1e;
        }
        .cart-modal-body {
            padding: 32px 20px;
            text-align: center;
        }
        .cart-modal-body .cart-icon-wrap {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #f2f4f6;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .cart-modal-body .cart-icon-wrap .cart-modal-body h5 {
            font-family: 'Hanken Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 600;
            color: #191c1e;
            margin-bottom: 8px;
        }
        .cart-modal-body p {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: #444651;
            margin-bottom: 24px;
            line-height: 20px;
        }
        .cart-modal-footer {
            display: flex;
            gap: 12px;
            padding: 16px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f7f9fb;
        }
        .cart-modal-footer a {
            flex: 1;
            text-align: center;
            padding: 10px 16px;
            border-radius: 0.25rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-primary-fill {
            background: #1e3a8a;
            color: #ffffff;
            border: 1px solid #1e3a8a;
        }
        .btn-primary-fill:hover { background: #00236f; border-color: #00236f; }
        .btn-secondary-outline {
            background: transparent;
            color: #505f76;
            border: 1px solid #c5c5d3;
        }
        .btn-secondary-outline:hover { background: #f2f4f6; }
        .landing-hero {
            background: linear-gradient(135deg, #1a237e 0%, #283593 50%, #3949ab 100%);
            min-height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .landing-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
        }
        .landing-hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.02);
            border-radius: 50%;
        }
        .landing-section {
            padding: 80px 0;
        }
        .feature-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 12px;
            overflow: hidden;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .landing-footer {
            background: #1a237e;
            color: rgba(255,255,255,0.8);
            padding: 40px 0;
        }
        .landing-footer a {
            color: rgba(255,255,255,0.7);
        }
        .landing-footer a:hover {
            color: #fff;
        }
        .nav-landing {
            background: rgba(26,35,126,0.95);
            backdrop-filter: blur(10px);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 12px 0;
            transition: background 0.3s;
        }
        .nav-landing .brand-logo img {
            height: 40px;
        }
        .cta-section {
            background: linear-gradient(135deg, #ff8f00 0%, #ffb300 100%);
        }
        .product-highlight {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .product-highlight:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body style="font-family: 'Inter', sans-serif; padding-top: 64px;">
    <nav class="nav-landing">
        <div class="container-fluid d-flex justify-content-between align-items-center px-4">
            <div class="brand-logo">
                <a href="/">
                    <img src="/assets/vendors/images/deskapp-logo-white.svg" alt="CV SBT" style="height:36px;">
                    <span class="text-white font-18 weight-600 ml-2">CV SBT</span>
                </a>
            </div>
            <div class="d-flex align-items-center position-relative">
                <a href="/products" class="text-white mr-4 font-14">Katalog</a>
                <button id="btnCart" class="text-white mr-3 d-flex align-items-center justify-content-center border-0 bg-transparent p-0" style="width:36px;height:36px;border-radius:50%;transition:background 0.2s;cursor:pointer;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="this.style.background='transparent'">
                    <?= svg_icon('shopping_cart', 'icon', 'style="font-size:22px;"') ?>
                </button>
                <div style="position:relative;">
                    <button id="btnUser" class="text-white mr-3 d-flex align-items-center justify-content-center border-0 bg-transparent p-0" style="width:36px;height:36px;border-radius:50%;transition:background 0.2s;cursor:pointer;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="if(!document.getElementById('userDropdown').classList.contains('show'))this.style.background='transparent'">
                        <?= svg_icon('account_circle', 'icon', 'style="font-size:22px;"') ?>
                    </button>
                    <div id="userDropdown" class="user-dropdown">
                        <a href="/login">
                            <?= svg_icon('login', "icon") ?>
                            Login
                        </a>
                        <hr>
                        <a href="/register">
                            <?= svg_icon('person_add', "icon") ?>
                            Daftar Akun
                        </a>
                    </div>
                </div>
                <a href="/login" class="btn btn-outline-light btn-sm mr-2">Login</a>
                <a href="/register" class="btn btn-warning btn-sm">Daftar</a>
            </div>
        </div>
    </nav>

    <section class="landing-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="text-white font-36 weight-800 mb-3">Distributor Terpercaya<br>Wire Mesh & V-Clamp Ring</h1>
                    <p class="text-white-50 font-16 mb-4" style="color:rgba(255,255,255,0.7);max-width:540px;">
                        CV Shania Berkah Tehnik menyediakan alat teknik dan suku cadang industri berkualitas
                        untuk kebutuhan Pabrik Kelapa Sawit dan industri lainnya. Pesan sekarang, proses cepat, pengiriman tepat waktu.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="/products" class="btn btn-warning btn-lg mr-2 mb-2"><i class="fa fa-search"></i> Lihat Katalog</a>
                        <a href="/register" class="btn btn-outline-light btn-lg mb-2">Daftar Sekarang</a>
                    </div>
                    <div class="mt-4">
                        <span class="text-white-50 mr-3" style="color:rgba(255,255,255,0.5);font-size:14px;">Sudah punya akun? <a href="/login" class="text-white font-14" style="text-decoration:underline;">Login</a></span>
                    </div>
                </div>
                <div class="col-lg-5 text-center d-none d-lg-block">
                    <div class="bg-white-10 p-5 rounded" style="background:rgba(255,255,255,0.08);border-radius:20px;">
                        <i class="fa fa-cubes fa-5x text-white-50" style="color:rgba(255,255,255,0.4);"></i>
                        <h5 class="text-white mt-3">Kualitas Terjamin</h5>
                        <p class="text-white-50 mb-0" style="color:rgba(255,255,255,0.6);">Produk original dengan standar industri</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section" style="background:#f8f9fa;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="weight-700">Mengapa Memilih CV SBT?</h2>
                <p class="text-muted">Mitra terpercaya untuk kebutuhan industri Anda</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card-box pd-20 text-center feature-card">
                        <div class="mb-3"><i class="fa fa-check-circle fa-3x text-primary"></i></div>
                        <h5 class="weight-600">Produk Berkualitas</h5>
                        <p class="text-muted mb-0">Wire Mesh, V-Clamp Ring, dan perlengkapan industri dengan standar mutu tinggi.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card-box pd-20 text-center feature-card">
                        <div class="mb-3"><i class="fa fa-bolt fa-3x text-warning"></i></div>
                        <h5 class="weight-600">Proses Cepat</h5>
                        <p class="text-muted mb-0">Pemesanan online real-time, konfirmasi instan, dan pengiriman tepat jadwal.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card-box pd-20 text-center feature-card">
                        <div class="mb-3"><i class="fa fa-headset fa-3x text-success"></i></div>
                        <h5 class="weight-600">Layanan Profesional</h5>
                        <p class="text-muted mb-0">Tim support yang siap membantu Anda dari pemesanan hingga pengiriman.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="weight-700">Produk Unggulan Kami</h2>
                <p class="text-muted">Berbagai pilihan produk industri berkualitas tinggi</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card-box product-highlight">
                        <div class="text-center py-5 bg-light"><i class="fa fa-th fa-4x text-secondary"></i></div>
                        <div class="pd-20">
                            <h5 class="weight-600">Wire Mesh</h5>
                            <p class="text-muted small mb-0">Berbagai ukuran wire mesh untuk kebutuhan konstruksi dan industri.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card-box product-highlight">
                        <div class="text-center py-5 bg-light"><i class="fa fa-circle-o fa-4x text-secondary"></i></div>
                        <div class="pd-20">
                            <h5 class="weight-600">V-Clamp Ring</h5>
                            <p class="text-muted small mb-0">Klem ring berkualitas tinggi untuk industri kelapa sawit.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card-box product-highlight">
                        <div class="text-center py-5 bg-light"><i class="fa fa-cog fa-4x text-secondary"></i></div>
                        <div class="pd-20">
                            <h5 class="weight-600">Suku Cadang Industri</h5>
                            <p class="text-muted small mb-0">Perlengkapan teknik dan spare part untuk pabrik kelapa sawit.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="/products" class="btn btn-outline-primary btn-lg">Lihat Semua Produk</a>
            </div>
        </div>
    </section>

    <section class="cta-section landing-section">
        <div class="container text-center">
            <h2 class="text-white weight-700 mb-3">Siap Mulai Berbelanja?</h2>
            <p class="text-white mb-4" style="opacity:0.9;">Daftar sekarang dan nikmati kemudahan pemesanan online</p>
            <div class="d-flex justify-content-center flex-wrap gap-2">
                <a href="/register" class="btn btn-dark btn-lg mr-2 mb-2"><i class="fa fa-user-plus"></i> Daftar Akun</a>
                <a href="/login" class="btn btn-outline-light btn-lg mb-2">Login</a>
            </div>
        </div>
    </section>

    <footer class="landing-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h6 class="text-white weight-600">CV Shania Berkah Tehnik</h6>
                    <p style="font-size:13px;">Distributor alat teknik dan suku cadang untuk industri Pabrik Kelapa Sawit. Terpercaya sejak 2018.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="text-white weight-600">Navigasi</h6>
                    <div style="font-size:13px;">
                        <a href="/" class="d-block mb-1">Beranda</a>
                        <a href="/products" class="d-block mb-1">Katalog Produk</a>
                        <a href="/login" class="d-block mb-1">Login</a>
                        <a href="/register" class="d-block mb-1">Daftar</a>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="text-white weight-600">Kontak</h6>
                    <p style="font-size:13px;">
                        <i class="fa fa-map-marker mr-1"></i> Indonesia<br>
                        <i class="fa fa-phone mr-1"></i> (WA) 0812-3456-7890<br>
                        <i class="fa fa-envelope mr-1"></i> shania.berkahtehnik@gmail.com
                    </p>
                </div>
            </div>
            <hr style="border-color:rgba(255,255,255,0.1);">
            <p class="text-center mb-0" style="font-size:13px;">&copy; <?= date('Y') ?> CV Shania Berkah Tehnik. All rights reserved.</p>
        </div>
    </footer>

    <!-- Cart Modal -->
    <div id="cartModal" class="cart-modal-overlay">
        <div class="cart-modal">
            <div class="cart-modal-header">
                <h6>Keranjang Belanja</h6>
                <button id="btnCloseCart" class="border-0 bg-transparent p-1" style="cursor:pointer;">
                    <?= svg_icon('close', 'icon', 'style="font-size:20px;color:#757682;"') ?>
                </button>
            </div>
            <div class="cart-modal-body">
                <div class="cart-icon-wrap">
                    <?= svg_icon('shopping_cart', "icon") ?>
                </div>
                <h5>Belum Ada Produk</h5>
                <p>Login terlebih dahulu untuk mulai berbelanja dan menambahkan produk ke keranjang.</p>
            </div>
            <div class="cart-modal-footer">
                <a href="/login" class="btn-primary-fill">Login Sekarang</a>
                <button id="btnCloseCartBottom" class="btn-secondary-outline border-0" style="cursor:pointer;">Tutup</button>
            </div>
        </div>
    </div>

    <script src="/assets/vendors/scripts/core.js"></script>
    <script src="/assets/vendors/scripts/script.min.js"></script>
    <script>
        // User Dropdown Toggle
        const btnUser = document.getElementById('btnUser');
        const userDropdown = document.getElementById('userDropdown');
        btnUser.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('show');
            this.style.background = userDropdown.classList.contains('show') ? 'rgba(255,255,255,0.15)' : 'transparent';
        });
        document.addEventListener('click', function(e) {
            if (!userDropdown.contains(e.target) && e.target !== btnUser) {
                userDropdown.classList.remove('show');
                btnUser.style.background = 'transparent';
            }
        });

        // Cart Modal
        const btnCart = document.getElementById('btnCart');
        const cartModal = document.getElementById('cartModal');
        const btnCloseCart = document.getElementById('btnCloseCart');
        const btnCloseCartBottom = document.getElementById('btnCloseCartBottom');
        btnCart.addEventListener('click', function() {
            cartModal.classList.add('show');
        });
        btnCloseCart.addEventListener('click', function() {
            cartModal.classList.remove('show');
        });
        btnCloseCartBottom.addEventListener('click', function() {
            cartModal.classList.remove('show');
        });
        cartModal.addEventListener('click', function(e) {
            if (e.target === cartModal) {
                cartModal.classList.remove('show');
            }
        });
    </script>
</body>
</html>

<?= $this->extend(session()->get('isLoggedIn') ? 'layout/main' : 'layout/auth') ?>
<?= $this->section('content') ?>
<?php if (session()->get('isLoggedIn')): ?>
    <?php $__userType = session()->get('user_type'); ?>
    <div class="page-header">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="title"><h4>Dashboard</h4></div>
                <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Home</li></ol></nav>
            </div>
        </div>
    </div>
    <div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
        <div class="text-center py-3">
            <h2>Selamat Datang, <?= session()->get('full_name') ?>!</h2>
            <p class="text-muted">CV Shania Berkah Tehnik - Distributor Wire Mesh & Clamp</p>
            <div class="row mt-4">
                <div class="col-md-4 mb-3">
                    <a href="/products" class="btn btn-outline-primary btn-lg btn-block"><i class="fa fa-search"></i> Lihat Katalog</a>
                </div>
                <?php if ($__userType === 'individual'): ?>
                    <div class="col-md-4 mb-3">
                        <a href="/cart" class="btn btn-outline-primary btn-lg btn-block"><i class="fa fa-shopping-cart"></i> Keranjang</a>
                    </div>
                <?php elseif ($__userType === 'corporate'): ?>
                    <div class="col-md-4 mb-3">
                        <a href="/po" class="btn btn-outline-primary btn-lg btn-block"><i class="fa fa-file-text"></i> Purchase Order</a>
                    </div>
                <?php elseif ($__userType === 'admin'): ?>
                    <div class="col-md-4 mb-3">
                        <a href="/admin" class="btn btn-outline-primary btn-lg btn-block"><i class="fa fa-dashboard"></i> Dashboard Admin</a>
                    </div>
                <?php endif; ?>
                <div class="col-md-4 mb-3">
                    <a href="/orders" class="btn btn-outline-primary btn-lg btn-block"><i class="fa fa-truck"></i> Pesanan Saya</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="login-box bg-white box-shadow border-radius-10">
        <div class="pd-20 text-center">
            <img src="/assets/vendors/images/deskapp-logo.svg" alt="CV SBT" height="60">
            <h2 class="mt-3">CV Shania Berkah Tehnik</h2>
            <p class="text-muted">Distributor Wire Mesh, V-Clamp Ring, dan Perlengkapan Industri Pabrik Kelapa Sawit</p>
            <hr>
            <p>Solusi terpercaya untuk kebutuhan alat teknik dan suku cadang industri Anda.</p>
            <div class="row mt-4">
                <div class="col-sm-12 mb-3">
                    <a href="/products" class="btn btn-primary btn-lg btn-block"><i class="fa fa-search"></i> Lihat Katalog Produk</a>
                </div>
                <div class="col-sm-6">
                    <a href="/register" class="btn btn-outline-primary btn-lg btn-block">Daftar</a>
                </div>
                <div class="col-sm-6">
                    <a href="/login" class="btn btn-outline-primary btn-lg btn-block">Login</a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

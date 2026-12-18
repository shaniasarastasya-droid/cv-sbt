<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= $title ?? 'CV SBT - Mesh & Clamp' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="icon" type="image/png" href="/assets/vendors/images/favicon-32x32.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="/assets/vendors/styles/core.css">
    <link rel="stylesheet" type="text/css" href="/assets/vendors/styles/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="/assets/vendors/styles/style.css">
    <?= $this->renderSection('pageStyles') ?>
</head>
<body>
    <div class="pre-loader">
        <div class="pre-loader-box">
            <div class="loader-logo"><img src="/assets/vendors/images/deskapp-logo.svg" alt=""></div>
            <div class="loader-progress" id="progress_div"><div class="bar" id="bar1"></div></div>
            <div class="percent" id="percent1">0%</div>
            <div class="loading-text">Loading...</div>
        </div>
    </div>

    <div class="header">
        <div class="header-left">
            <div class="menu-icon bi bi-list"></div>
            <div class="search-toggle-icon bi bi-search" data-toggle="header_search"></div>
            <div class="header-search">
                <form action="/products" method="get">
                    <div class="form-group mb-0">
                        <i class="dw dw-search2 search-icon"></i>
                        <input type="text" name="search" class="form-control search-input" placeholder="Cari produk...">
                        <div class="dropdown">
                            <button type="submit" class="btn btn-primary btn-sm" style="margin-left:5px;"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="header-right">
            <?php if (session()->get('user_type') === 'admin'): ?>
                <div class="dashboard-setting user-notification">
                    <div class="dropdown">
                        <a class="dropdown-toggle no-arrow" href="javascript:;" data-toggle="right-sidebar">
                            <i class="dw dw-settings2"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            <div class="user-notification">
                <?php
                $notifModel = new \App\Models\NotificationModel();
                $userId = session()->get('user_id');
                $notifications = $userId ? $notifModel->findLatest($userId, 5) : [];
                $unreadCount = $userId ? $notifModel->countUnread($userId) : 0;
                ?>
                <div class="dropdown">
                    <a class="dropdown-toggle no-arrow" href="#" role="button" data-toggle="dropdown">
                        <i class="icon-copy dw dw-notification"></i>
                        <?php if ($unreadCount > 0): ?>
                        <span class="badge badge-danger notification-active" style="background:#ef4444;color:#fff;border-radius:50%;min-width:18px;height:18px;font-size:11px;line-height:18px;text-align:center;padding:0 4px;position:absolute;top:-2px;right:-2px;"><?= $unreadCount ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" style="width:360px;">
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <h6 class="mb-0 font-weight-bold">Notifikasi</h6>
                            <?php if ($unreadCount > 0): ?>
                            <form action="/notifications/read-all" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-link btn-sm text-primary p-0" style="text-decoration:none;font-size:12px;">Tandai semua dibaca</button>
                            </form>
                            <?php endif; ?>
                        </div>
                        <div class="notification-list mx-h-350 customscroll">
                            <ul class="list-unstyled mb-0">
                                <?php if (empty($notifications)): ?>
                                <li class="px-3 py-3 text-center text-muted" style="font-size:13px;">Tidak ada notifikasi</li>
                                <?php else: ?>
                                <?php foreach ($notifications as $notif): ?>
                                <li>
                                    <a href="/notifications/<?= $notif->id ?>/read" class="d-flex align-items-start px-3 py-2 text-decoration-none <?= !$notif->isRead() ? 'bg-light' : '' ?>" style="color:#333;transition:background 0.15s;">
                                        <div class="mr-2 mt-1">
                                            <span style="font-size:20px;<?= !$notif->isRead() ? 'color:#1e3a8a;' : 'color:#999;' ?>"><?= svg_icon($notif->getTypeIcon(), 'icon') ?></span>
                                        </div>
                                        <div class="flex-grow-1" style="min-width:0;">
                                            <p class="mb-0" style="font-size:13px;line-height:1.4;<?= !$notif->isRead() ? 'font-weight:600;' : '' ?>"><?= esc($notif->message) ?></p>
                                            <small class="text-muted" style="font-size:11px;"><?= $notif->created_at ? $notif->created_at->diffForHumans() : '' ?></small>
                                        </div>
                                        <?php if (!$notif->isRead()): ?>
                                        <div class="ml-2 mt-2">
                                            <span style="width:8px;height:8px;border-radius:50%;background:#1e3a8a;display:inline-block;"></span>
                                        </div>
                                        <?php endif; ?>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="border-top text-center py-2">
                            <a href="/notifications" class="text-primary text-decoration-none" style="font-size:13px;font-weight:500;">Lihat Semua Notifikasi</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="user-info-dropdown">
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <span class="user-icon"><img src="/assets/vendors/images/photo1.jpg" alt=""></span>
                        <span class="user-name"><?= session()->get('full_name') ?? 'User' ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <?php if (session()->get('user_type') === 'individual'): ?>
                            <a class="dropdown-item" href="/cart"><i class="dw dw-shopping-cart"></i> Keranjang</a>
                        <?php endif; ?>
                        <a class="dropdown-item" href="/orders"><i class="dw dw-file"></i> Pesanan Saya</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="/logout"><i class="dw dw-logout"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="right-sidebar">
        <div class="sidebar-title">
            <h3 class="weight-600 font-16 text-blue">Layout Settings <span class="btn-block font-weight-400 font-12">User Interface Settings</span></h3>
            <div class="close-sidebar" data-toggle="right-sidebar-close"><i class="icon-copy ion-close-round"></i></div>
        </div>
        <div class="right-sidebar-body customscroll">
            <div class="right-sidebar-body-content">
                <h4 class="weight-600 font-18 pb-10">Header Background</h4>
                <div class="sidebar-btn-group pb-30 mb-10">
                    <a href="javascript:void(0);" class="btn btn-outline-primary header-white active">White</a>
                    <a href="javascript:void(0);" class="btn btn-outline-primary header-dark">Dark</a>
                </div>
                <h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
                <div class="sidebar-btn-group pb-30 mb-10">
                    <a href="javascript:void(0);" class="btn btn-outline-primary sidebar-light">White</a>
                    <a href="javascript:void(0);" class="btn btn-outline-primary sidebar-dark active">Dark</a>
                </div>
                <div class="reset-options pt-30 text-center">
                    <button class="btn btn-danger" id="reset-settings">Reset Settings</button>
                </div>
            </div>
        </div>
    </div>

    <div class="left-side-bar">
        <div class="brand-logo">
            <a href="/">
                <img src="/assets/vendors/images/deskapp-logo.svg" alt="" class="dark-logo">
                <img src="/assets/vendors/images/deskapp-logo-white.svg" alt="" class="light-logo">
            </a>
            <div class="close-sidebar" data-toggle="left-sidebar-close"><i class="ion-close-round"></i></div>
        </div>
        <div class="menu-block customscroll">
            <div class="sidebar-menu">
                <ul id="accordion-menu">
                    <?php if (session()->get('user_type') === 'admin'): ?>
                        <li><a href="/admin" class="dropdown-toggle no-arrow"><span class="micon dw dw-house-1"></span><span class="mtext">Dashboard</span></a></li>
                        <li><a href="/admin/orders" class="dropdown-toggle no-arrow"><span class="micon dw dw-shopping-cart"></span><span class="mtext">Pesanan</span></a></li>
                        <li><a href="/admin/payments" class="dropdown-toggle no-arrow"><span class="micon dw dw-credit-card"></span><span class="mtext">Pembayaran</span></a></li>
                        <li><a href="/admin/trash" class="dropdown-toggle no-arrow"><span class="micon dw dw-trash"></span><span class="mtext">Sampah</span></a></li>
                        <li><a href="/admin/products" class="dropdown-toggle no-arrow"><span class="micon dw dw-box"></span><span class="mtext">Produk</span></a></li>
                        <li><a href="/admin/customers" class="dropdown-toggle no-arrow"><span class="micon dw dw-user"></span><span class="mtext">Pelanggan</span></a></li>
                    <?php elseif (session()->get('user_type') === 'corporate'): ?>
                        <li><a href="/products" class="dropdown-toggle no-arrow"><span class="micon dw dw-shop"></span><span class="mtext">Katalog</span></a></li>
                        <li><a href="/po" class="dropdown-toggle no-arrow"><span class="micon dw dw-notebook"></span><span class="mtext">Purchase Order</span></a></li>
                        <li><a href="/orders" class="dropdown-toggle no-arrow"><span class="micon dw dw-file"></span><span class="mtext">Pesanan Saya</span></a></li>
                    <?php elseif (session()->get('user_type') === 'individual'): ?>
                        <li><a href="/products" class="dropdown-toggle no-arrow"><span class="micon dw dw-shop"></span><span class="mtext">Katalog</span></a></li>
                        <li><a href="/cart" class="dropdown-toggle no-arrow"><span class="micon dw dw-shopping-cart"></span><span class="mtext">Keranjang</span></a></li>
                        <li><a href="/orders" class="dropdown-toggle no-arrow"><span class="micon dw dw-file"></span><span class="mtext">Pesanan Saya</span></a></li>
                    <?php else: ?>
                        <li><a href="/products" class="dropdown-toggle no-arrow"><span class="micon dw dw-shop"></span><span class="mtext">Katalog</span></a></li>
                        <li><a href="/login" class="dropdown-toggle no-arrow"><span class="micon dw dw-user"></span><span class="mtext">Login</span></a></li>
                        <li><a href="/register" class="dropdown-toggle no-arrow"><span class="micon dw dw-add-user"></span><span class="mtext">Daftar</span></a></li>
                    <?php endif; ?>
                    <li><div class="dropdown-divider"></div></li>
                    <li><a href="/logout" class="dropdown-toggle no-arrow"><span class="micon dw dw-logout"></span><span class="mtext">Logout</span></a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert"><?= session()->getFlashdata('success') ?><button type="button" class="close" data-dismiss="alert">&times;</button></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"><?= session()->getFlashdata('error') ?><button type="button" class="close" data-dismiss="alert">&times;</button></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0"><?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
            <div class="footer-wrap pd-20 mb-20 card-box">
                &copy; <?= date('Y') ?> CV Shania Berkah Tehnik
            </div>
        </div>
    </div>

    <script src="/assets/vendors/scripts/core.js"></script>
    <script src="/assets/vendors/scripts/script.min.js"></script>
    <script src="/assets/vendors/scripts/process.js"></script>
    <script src="/assets/vendors/scripts/layout-settings.js"></script>
    <?= $this->renderSection('pageScripts') ?>
</body>
</html>

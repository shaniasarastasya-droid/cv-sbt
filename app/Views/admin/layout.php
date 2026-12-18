<!DOCTYPE html>
<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?= $title ?? 'Admin Panel' ?> | CV SBT</title>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&amp;family=Inter:wght@400;500;600&amp;family=JetBrains+Mono:wght@500&amp;display=swap" rel="stylesheet"/>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
tailwind.config = {
  darkMode: "class",
  theme: { extend: {
    colors: {
      "surface-container-high": "#e6e8ea", "primary-container": "#1e3a8a",
      "on-tertiary-fixed-variant": "#773205", "on-tertiary": "#ffffff",
      "surface-container": "#eceef0", "on-background": "#191c1e",
      "surface-tint": "#4059aa", "on-primary": "#ffffff",
      "on-primary-container": "#90a8ff", "surface-container-lowest": "#ffffff",
      "tertiary-fixed-dim": "#ffb691", "on-error-container": "#93000a",
      "outline": "#757682", "on-tertiary-fixed": "#341100",
      "on-error": "#ffffff", "on-secondary-container": "#54647a",
      "error": "#ba1a1a", "outline-variant": "#c5c5d3",
      "border-subtle": "#e2e8f0", "primary-fixed-dim": "#b6c4ff",
      "primary": "#00236f", "surface-container-highest": "#e0e3e5",
      "on-primary-fixed-variant": "#264191", "secondary": "#505f76",
      "background": "#f7f9fb", "inverse-surface": "#2d3133",
      "surface-container-low": "#f2f4f6", "secondary-fixed": "#d3e4fe",
      "status-processing": "#3b82f6", "on-secondary-fixed-variant": "#38485d",
      "on-surface-variant": "#444651", "on-surface": "#191c1e",
      "surface-bright": "#f7f9fb", "primary-fixed": "#dce1ff",
      "surface-dim": "#d8dadc", "inverse-on-surface": "#eff1f3",
      "on-tertiary-container": "#f39461", "tertiary-container": "#6e2c00",
      "status-completed": "#059669", "surface-variant": "#e0e3e5",
      "error-container": "#ffdad6", "secondary-fixed-dim": "#b7c8e1",
      "on-secondary-fixed": "#0b1c30", "tertiary-fixed": "#ffdbcb",
      "on-primary-fixed": "#00164e", "status-verified": "#10b981",
      "surface": "#f7f9fb", "inverse-primary": "#b6c4ff",
      "status-shipped": "#8b5cf6", "status-cancelled": "#ef4444",
      "on-secondary": "#ffffff", "secondary-container": "#d0e1fb",
      "tertiary": "#4b1c00"
    },
    borderRadius: { DEFAULT: "0.125rem", lg: "0.25rem", xl: "0.5rem", full: "0.75rem" },
    spacing: { "container-max-width": "1280px", base: "8px", "margin-desktop": "32px", gutter: "24px", "margin-mobile": "16px", "stack-sm": "12px", "stack-md": "24px", "stack-xs": "4px", "stack-lg": "48px" },
    fontFamily: { "body-lg": ["Inter"], "display-lg": ["Hanken Grotesk"], "headline-sm": ["Hanken Grotesk"], "headline-md": ["Hanken Grotesk"], "label-sm": ["JetBrains Mono"], "body-md": ["Inter"], "headline-lg-mobile": ["Hanken Grotesk"], "label-md": ["JetBrains Mono"], "body-sm": ["Inter"], "headline-lg": ["Hanken Grotesk"] },
    fontSize: { "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }], "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }], "headline-sm": ["20px", { lineHeight: "28px", fontWeight: "600" }], "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }], "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "500" }], "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }], "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "600" }], "label-md": ["14px", { lineHeight: "20px", fontWeight: "500" }], "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }], "headline-lg": ["32px", { lineHeight: "40px", fontWeight: "600" }] }
  } }
}
</script>
<style>
.icon { width: 1em; height: 1em; fill: currentColor; vertical-align: middle; flex-shrink: 0; }
body { background-color: #f7f9fb; color: #191c1e; }
.bento-card { background: #ffffff; border: 1px solid #e2e8f0; transition: all 0.2s ease-in-out; }
.bento-card:hover { box-shadow: 0 4px 12px rgba(0, 35, 111, 0.05); }
</style>
</head>
<body class="flex min-h-screen">
<aside class="hidden md:flex fixed left-0 h-full w-[280px] bg-surface-container-low border-r border-outline-variant flex-col p-stack-md z-40">
<div class="mb-stack-lg">
<a href="/admin/profile" class="flex items-center gap-3 p-3 rounded-lg hover:bg-surface-container-high transition-colors cursor-pointer">
<div class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center text-on-primary text-headline-sm font-bold flex-shrink-0">
<?= strtoupper(substr(session()->get('full_name') ?? 'A', 0, 2)) ?>
</div>
<div class="min-w-0">
<p class="text-body-md font-bold text-on-surface truncate"><?= esc(session()->get('full_name') ?? 'Admin') ?></p>
<p class="text-label-sm text-on-surface-variant truncate"><?= esc(session()->get('email') ?? 'admin@cvsbt.com') ?></p>
</div>
</a>
</div>
<nav class="flex-1 space-y-stack-xs">
<a class="flex items-center gap-3 px-4 py-3 <?= ($activeMenu ?? 'dashboard') === 'dashboard' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg transition-all" href="/admin">
<?= svg_icon('dashboard', "icon") ?>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 <?= $activeMenu === 'orders' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg transition-all" href="/admin/orders">
<?= svg_icon('receipt_long', "icon") ?>
<span class="font-label-md text-label-md">Manajemen Pesanan</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 <?= $activeMenu === 'products' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg transition-all" href="/admin/products">
<?= svg_icon('inventory_2', "icon") ?>
<span class="font-label-md text-label-md">Stok Produk</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 <?= ($activeMenu ?? '') === 'customers' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg transition-all" href="/admin/customers">
<?= svg_icon('group', "icon") ?>
<span class="font-label-md text-label-md">Pelanggan</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 <?= $activeMenu === 'profile' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg transition-all" href="/admin/profile">
<?= svg_icon('admin_panel_settings', "icon") ?>
<span class="font-label-md text-label-md">Profil Admin</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 <?= $activeMenu === 'trash' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg transition-all" href="/admin/trash">
<?= svg_icon('delete_sweep', "icon") ?>
<span class="font-label-md text-label-md">Sampah</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 <?= $activeMenu === 'reports' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg transition-all" href="/admin/reports">
<?= svg_icon('description', "icon") ?>
<span class="font-label-md text-label-md">Laporan</span>
</a>
</nav>
<div class="border-t border-outline-variant pt-stack-md space-y-stack-xs">
<a class="flex items-center gap-3 px-4 py-2 <?= $activeMenu === 'settings' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg transition-all" href="/admin/settings">
<?= svg_icon('settings', "icon") ?>
<span class="font-label-md text-label-md">Pengaturan</span>
</a>
<a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all" href="/logout">
<?= svg_icon('logout', "icon") ?>
<span class="font-label-md text-label-md">Keluar</span>
</a>
</div>
</aside>
<main class="flex-1 md:ml-[280px] flex flex-col min-h-screen">
<header class="h-16 flex items-center justify-between px-margin-desktop bg-surface border-b border-outline-variant sticky top-0 z-30">
<h2 class="text-headline-md font-headline-md font-bold text-primary"><?= $pageTitle ?? 'Dashboard' ?></h2>
<div class="flex items-center gap-stack-md">
<?php
$notifModel = new \App\Models\NotificationModel();
$userId = session()->get('user_id');
$notifications = $userId ? $notifModel->findLatest($userId, 5) : [];
$unreadCount = $userId ? $notifModel->countUnread($userId) : 0;
?>
<div class="relative" id="admin-notif-wrapper">
<button onclick="toggleNotifDropdown()" class="relative flex items-center justify-center w-10 h-10 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<?= svg_icon('notifications', 'icon text-on-surface-variant', 'style="font-size:22px;"') ?>
<?php if ($unreadCount > 0): ?>
<span class="absolute -top-0.5 -right-0.5 flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[11px] font-bold text-white bg-status-cancelled rounded-full"><?= $unreadCount ?></span>
<?php endif; ?>
</button>
<div id="admin-notif-dropdown" class="hidden absolute right-0 top-full mt-2 w-96 bg-surface-container-lowest rounded-xl border border-border-subtle shadow-lg z-50 overflow-hidden">
<div class="flex items-center justify-between px-4 py-3 border-b border-border-subtle bg-surface-container-low">
<p class="text-body-sm font-bold text-primary">Notifikasi</p>
<?php if ($unreadCount > 0): ?>
<form action="/admin/notifications/read-all" method="post">
<?= csrf_field() ?>
<button type="submit" class="text-primary hover:underline cursor-pointer" style="font-size:12px;font-weight:500;">Tandai semua dibaca</button>
</form>
<?php endif; ?>
</div>
<div class="max-h-[350px] overflow-y-auto">
<?php if (empty($notifications)): ?>
<p class="text-center text-on-surface-variant py-6 text-body-sm">Tidak ada notifikasi</p>
<?php else: ?>
<?php foreach ($notifications as $notif): ?>
<a href="/admin/notifications/<?= $notif->id ?>/read" class="flex items-start gap-3 px-4 py-3 hover:bg-surface-container-low transition-colors border-b border-border-subtle <?= !$notif->isRead() ? 'bg-secondary-container/20' : '' ?>">
<span class="flex-shrink-0 mt-0.5" style="font-size:20px;<?= !$notif->isRead() ? 'color:#1e3a8a;' : 'color:#999;' ?>"><?= svg_icon($notif->getTypeIcon(), 'icon') ?></span>
<div class="flex-1 min-w-0">
<p class="text-body-sm <?= !$notif->isRead() ? 'font-semibold text-on-surface' : 'text-on-surface-variant' ?> leading-snug" style="font-size:13px;"><?= esc($notif->message) ?></p>
<span class="text-on-surface-variant" style="font-size:11px;"><?= $notif->created_at ? $notif->created_at->diffForHumans() : '' ?></span>
</div>
<?php if (!$notif->isRead()): ?>
<span class="flex-shrink-0 w-2 h-2 rounded-full bg-primary mt-1.5"></span>
<?php endif; ?>
</a>
<?php endforeach; ?>
<?php endif; ?>
</div>
<div class="text-center py-2 border-t border-border-subtle">
<a href="/admin/notifications" class="text-primary hover:underline font-semibold" style="font-size:13px;">Lihat Semua Notifikasi</a>
</div>
</div>
</div>
<div class="relative" id="admin-dropdown-wrapper">
<button onclick="toggleAdminDropdown()" class="flex items-center gap-2 border-l border-outline-variant pl-stack-md hover:bg-surface-container-low rounded-lg px-2 py-1 transition-colors cursor-pointer">
<div class="w-8 h-8 rounded-full overflow-hidden bg-primary-container flex items-center justify-center text-on-primary text-label-sm font-bold">
<?= strtoupper(substr(session()->get('full_name') ?? 'A', 0, 2)) ?>
</div>
<span class="font-label-md text-label-md hidden lg:block"><?= session()->get('full_name') ?? 'Admin' ?></span>
</button>
<div id="admin-dropdown" class="hidden absolute right-0 top-full mt-2 w-56 bg-surface-container-lowest rounded-xl border border-border-subtle shadow-lg z-50 overflow-hidden">
<div class="px-4 py-3 border-b border-border-subtle bg-surface-container-low">
<p class="text-body-sm font-semibold text-primary"><?= esc(session()->get('full_name') ?? 'Admin') ?></p>
<p class="text-label-sm text-on-surface-variant"><?= esc(session()->get('email') ?? '') ?></p>
</div>
<div class="py-2">
<a href="/admin" class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-low transition-colors">
<?= svg_icon('dashboard', "icon text-[20px]") ?>
<span class="text-body-sm">Dashboard</span>
</a>
<a href="/admin/orders" class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-low transition-colors">
<?= svg_icon('receipt_long', "icon text-[20px]") ?>
<span class="text-body-sm">Manajemen Pesanan</span>
</a>
<a href="/admin/products" class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-low transition-colors">
<?= svg_icon('inventory_2', "icon text-[20px]") ?>
<span class="text-body-sm">Stok Produk</span>
</a>
<a href="/admin/customers" class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-low transition-colors">
<?= svg_icon('group', "icon text-[20px]") ?>
<span class="text-body-sm">Pelanggan</span>
</a>
<a href="/admin/profile" class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-low transition-colors">
<?= svg_icon('person', "icon text-[20px]") ?>
<span class="text-body-sm">Profil</span>
</a>
<a href="/admin/reports" class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-low transition-colors">
<?= svg_icon('description', "icon text-[20px]") ?>
<span class="text-body-sm">Laporan</span>
</a>
<a href="/admin/trash" class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-low transition-colors">
<?= svg_icon('delete_sweep', "icon text-[20px]") ?>
<span class="text-body-sm">Sampah</span>
</a>
</div>
<div class="border-t border-border-subtle py-2">
<a href="/logout" class="flex items-center gap-3 px-4 py-2.5 text-status-cancelled hover:bg-error-container transition-colors">
<?= svg_icon('logout', "icon text-[20px]") ?>
<span class="text-body-sm font-semibold">Keluar</span>
</a>
</div>
</div>
</div>
</div>
</header>
<div class="flex-1 pb-stack-lg">
<?= $this->renderSection('content') ?>
</div>
<footer class="w-full py-stack-lg px-margin-desktop bg-surface-container-highest border-t border-outline-variant mt-auto">
<div class="max-w-container-max-width mx-auto grid grid-cols-1 md:grid-cols-3 gap-gutter">
<div>
<h5 class="font-headline-sm text-on-surface mb-stack-sm">CV SBT</h5>
<p class="font-body-sm text-body-sm text-on-surface-variant">&copy; 2024 CV SBT. All Rights Reserved.</p>
</div>
<div class="space-y-stack-sm">
<div>
<span class="text-label-sm text-primary font-bold uppercase tracking-wider">Kontak</span>
</div>
<p class="text-body-sm text-on-surface">Rasau Jaya 1</p>
<p class="text-body-sm text-on-surface">Kubu Raya, Indonesia</p>
<p class="text-body-sm text-on-surface">Email: shania.berkahtehnik@gmail.com</p>
<p class="text-body-sm text-on-surface">Telepon: +62 853-4590-1675</p>
</div>
<div class="space-y-stack-sm">
<div>
<span class="text-label-sm text-primary font-bold uppercase tracking-wider">Informasi</span>
</div>
<a class="text-body-sm text-on-surface-variant hover:text-primary hover:underline transition-all block" href="#">Syarat &amp; Ketentuan</a>
<a class="text-body-sm text-on-surface-variant hover:text-primary hover:underline transition-all block" href="#">Kebijakan Privasi</a>
<a class="text-body-sm text-on-surface-variant hover:text-primary hover:underline transition-all block" href="#">Hubungi Kami</a>
</div>
</div>
</footer>
</main>
<nav class="md:hidden fixed bottom-0 left-0 w-full bg-surface-container-low flex justify-around items-center h-16 z-50 px-4 border-t border-outline-variant">
<a class="flex flex-col items-center <?= $activeMenu === 'dashboard' ? 'text-primary font-bold' : 'text-on-surface-variant' ?>" href="/admin">
<?= svg_icon('dashboard', "icon") ?>
<span class="text-[10px]">Dashboard</span>
</a>
<a class="flex flex-col items-center <?= $activeMenu === 'orders' ? 'text-primary font-bold' : 'text-on-surface-variant' ?>" href="/admin/orders">
<?= svg_icon('receipt_long', "icon") ?>
<span class="text-[10px]">Pesanan</span>
</a>
<a class="flex flex-col items-center <?= $activeMenu === 'products' ? 'text-primary font-bold' : 'text-on-surface-variant' ?>" href="/admin/products">
<?= svg_icon('inventory_2', "icon") ?>
<span class="text-[10px]">Stok</span>
</a>
<a class="flex flex-col items-center <?= ($activeMenu ?? '') === 'customers' ? 'text-primary font-bold' : 'text-on-surface-variant' ?>" href="/admin/customers">
<?= svg_icon('group', "icon") ?>
<span class="text-[10px]">Pelanggan</span>
</a>
</nav>
<script>
function toggleAdminDropdown() {
    const dropdown = document.getElementById('admin-dropdown');
    const notifDropdown = document.getElementById('admin-notif-dropdown');
    if (notifDropdown) notifDropdown.classList.add('hidden');
    dropdown.classList.toggle('hidden');
}
function toggleNotifDropdown() {
    const dropdown = document.getElementById('admin-dropdown');
    const notifDropdown = document.getElementById('admin-notif-dropdown');
    if (dropdown) dropdown.classList.add('hidden');
    notifDropdown.classList.toggle('hidden');
}
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('admin-dropdown-wrapper');
    const dropdown = document.getElementById('admin-dropdown');
    if (!wrapper.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
    const notifWrapper = document.getElementById('admin-notif-wrapper');
    const notifDropdown = document.getElementById('admin-notif-dropdown');
    if (notifWrapper && !notifWrapper.contains(e.target)) {
        notifDropdown.classList.add('hidden');
    }
});
</script>
</body>
</html>

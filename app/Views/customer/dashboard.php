<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">
<!-- Hero Bento Section -->
<div class="grid grid-cols-12 gap-gutter">
<!-- Profile Summary -->
<div class="col-span-12 lg:col-span-8 bento-card p-stack-md rounded-xl flex flex-col justify-between relative overflow-hidden">
<div class="relative z-10">
<h2 class="text-headline-lg font-headline-lg text-primary mb-2">Selamat Datang, <?= esc($customerName) ?></h2>
<p class="text-body-lg font-body-lg text-secondary mb-6">Kelola pesanan industrial Anda dengan lebih efisien hari ini.</p>
<div class="grid grid-cols-2 gap-stack-md">
<div class="bg-surface-container-low p-4 rounded-lg border border-border-subtle">
<p class="text-label-sm font-label-sm text-outline mb-1">ID PELANGGAN</p>
<p class="text-headline-sm font-headline-sm text-primary"><?= esc($customerId) ?></p>
</div>
<div class="bg-surface-container-low p-4 rounded-lg border border-border-subtle">
<p class="text-label-sm font-label-sm text-outline mb-1">PESANAN AKTIF</p>
<p class="text-headline-sm font-headline-sm text-status-processing"><?= sprintf('%02d', $activeOrders) ?> Unit</p>
</div>
</div>
</div>
<div class="absolute -right-12 -bottom-12 opacity-5 pointer-events-none">
<?= svg_icon('factory', "icon text-[240px]") ?>
</div>
</div>
<!-- Quick Menu -->
<div class="col-span-12 lg:col-span-4 grid grid-cols-1 gap-stack-sm">
<a href="/products" class="flex items-center justify-between p-stack-md bg-primary text-on-primary rounded-xl hover:opacity-90 transition-all group">
<div class="flex items-center gap-4">
<?= svg_icon('category', "icon text-[32px]") ?>
<div class="text-left">
<p class="font-headline-sm text-headline-sm">Katalog Produk</p>
<p class="text-body-sm font-body-sm opacity-80">Jelajahi Mesh &amp; Clamp</p>
</div>
</div>
<?= svg_icon('arrow_forward', "icon group-hover:translate-x-1 transition-transform") ?>
</a>
<a href="/cart" class="flex items-center justify-between p-stack-md bg-white border border-border-subtle text-primary rounded-xl hover:bg-surface-container-low transition-all group">
<div class="flex items-center gap-4">
<?= svg_icon('history', "icon text-[32px]") ?>
<div class="text-left">
<p class="font-headline-sm text-headline-sm">Keranjang Belanja</p>
<p class="text-body-sm font-body-sm text-secondary">Lihat item di keranjang Anda</p>
</div>
</div>
<?= svg_icon('arrow_forward', "icon group-hover:translate-x-1 transition-transform") ?>
</a>
</div>
</div>

<!-- Main Dashboard Grid -->
<div class="grid grid-cols-12 gap-gutter">
<!-- Recent Orders Table -->
<div class="col-span-12 xl:col-span-8 bento-card rounded-xl overflow-hidden">
<div class="px-6 py-5 border-b border-border-subtle flex justify-between items-center">
<h3 class="text-headline-sm font-headline-sm text-primary">Status Pesanan Terakhir</h3>
<a class="text-label-md font-label-md text-primary hover:underline" href="/orders">Lihat Semua</a>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low">
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Order ID</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Produk Utama</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Tanggal</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Total</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Status</th>
<th class="px-6 py-3"></th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
<?php if (empty($recentOrders)): ?>
<tr>
<td class="px-6 py-12 text-center text-on-surface-variant" colspan="6">
<?= svg_icon('inbox', "icon text-[40px] block mb-2 opacity-30") ?>
Belum ada pesanan.
</td>
</tr>
<?php else: ?>
<?php
$statusBadge = [
'pending'       => ['bg-amber-100', 'text-status-pending', 'MENUNGGU'],
'verified'      => ['bg-blue-100', 'text-status-processing', 'TERVERIFIKASI'],
'processing'    => ['bg-blue-100', 'text-status-processing', 'DIPROSES'],
'ready_to_ship' => ['bg-purple-100', 'text-status-shipped', 'SIAP KIRIM'],
'shipped'       => ['bg-purple-100', 'text-status-shipped', 'DIKIRIM'],
'completed'     => ['bg-emerald-100', 'text-status-completed', 'SELESAI'],
'cancelled'     => ['bg-red-100', 'text-status-cancelled', 'BATAL'],
];
?>
<?php foreach ($recentOrders as $order): ?>
<?php $badge = $statusBadge[$order->status] ?? ['bg-gray-100', 'text-gray-600', strtoupper($order->status)]; ?>
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-6 py-4 font-label-md text-label-md text-primary"><?= esc($order->order_number) ?></td>
<td class="px-6 py-4">
<p class="text-body-sm font-body-sm font-semibold"><?= esc($order->productName ?? '-') ?></p>
<p class="text-[12px] text-secondary"><?= esc($order->itemCount ?? 0) ?> item(s)</p>
</td>
<td class="px-6 py-4 text-body-sm"><?= date('d M Y', strtotime($order->created_at)) ?></td>
<td class="px-6 py-4 text-body-sm font-bold"><?= $order->getFormattedTotal() ?></td>
<td class="px-6 py-4">
<span class="px-2 py-1 <?= $badge[0] ?> <?= $badge[1] ?> rounded text-label-sm font-bold"><?= $badge[2] ?></span>
</td>
<td class="px-6 py-4 text-right">
<a href="/orders/<?= $order->id ?>" class="text-secondary hover:text-primary">
<?= svg_icon('visibility', "icon") ?>
</a>
</td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

<!-- Right Sidebar -->
<div class="col-span-12 xl:col-span-4 space-y-gutter">
<!-- Recommended Products -->
<div class="bento-card p-6 rounded-xl">
<h3 class="text-headline-sm font-headline-sm text-primary mb-6">Produk Rekomendasi</h3>
<div class="space-y-4">
<?php if (!empty($recommendedProducts)): ?>
<?php foreach ($recommendedProducts as $product): ?>
<div class="group flex gap-4 p-3 hover:bg-surface-container-low rounded-lg transition-all border border-transparent hover:border-border-subtle">
<div class="w-20 h-20 bg-surface-container rounded-md overflow-hidden flex-shrink-0">
<?php if ($product->image_url): ?>
<img class="w-full h-full object-cover" src="<?= esc($product->image_url) ?>" alt="<?= esc($product->product_name) ?>">
<?php else: ?>
<div class="w-full h-full flex items-center justify-center">
<?= svg_icon('image', "icon text-outline text-[28px]") ?>
</div>
<?php endif; ?>
</div>
<div class="flex-1 min-w-0">
<p class="text-label-sm font-label-sm text-secondary uppercase mb-1"><?= esc($product->category) ?></p>
<p class="text-body-sm font-semibold truncate text-primary"><?= esc($product->product_name) ?></p>
<p class="text-body-md font-bold text-primary-container mt-1">Rp <?= number_format($product->unit_price, 0, ',', '.') ?></p>
</div>
</div>
<?php endforeach; ?>
<?php else: ?>
<p class="text-body-sm text-secondary text-center py-4">Belum ada produk tersedia.</p>
<?php endif; ?>
</div>
<a href="/products" class="w-full mt-6 py-2 border-2 border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary hover:text-white transition-all block text-center">
Lihat Katalog Lengkap
</a>
</div>

<!-- Tracking Quick View -->
<?php if ($latestShippedOrder): ?>
<div class="bg-primary-container text-on-primary p-6 rounded-xl border border-primary relative overflow-hidden">
<div class="relative z-10">
<h4 class="text-headline-sm font-headline-sm mb-4">Lacak Pengiriman Terakhir</h4>
<div class="flex items-center gap-4 mb-6">
<div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
<?= svg_icon('local_shipping', "icon text-white") ?>
</div>
<div>
<p class="text-body-sm font-bold">Resi: <?= esc($latestShippedOrder->order_number) ?></p>
<p class="text-[12px] opacity-80">Status: <?= esc($latestShippedOrder->getStatusLabel()) ?></p>
</div>
</div>
</div>
</div>
<?php endif; ?>
</div>
</div>
</div>
<?= $this->endSection() ?>

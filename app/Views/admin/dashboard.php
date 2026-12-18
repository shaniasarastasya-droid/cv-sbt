<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto">
<section class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-stack-lg">
<div class="bento-card p-stack-md rounded-xl flex flex-col justify-between relative overflow-hidden group">
<div class="flex items-center justify-between mb-4">
<div class="p-3 bg-secondary-container rounded-lg">
<?= svg_icon('shopping_basket', "icon text-primary") ?>
</div>
<?php if ($pendingOrders > 0): ?>
<span class="text-status-processing font-label-sm text-label-sm">Menunggu Diproses</span>
<?php endif; ?>
</div>
<div>
<p class="text-on-surface-variant font-label-md text-label-md">Pesanan Baru</p>
<h3 class="text-headline-lg font-headline-lg text-primary"><?= $pendingOrders ?></h3>
</div>
<div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-10 transition-opacity">
<?= svg_icon('shopping_basket', "icon text-[100px]") ?>
</div>
</div>
<div class="bento-card p-stack-md rounded-xl flex flex-col justify-between relative overflow-hidden group">
<div class="flex items-center justify-between mb-4">
<div class="p-3 bg-tertiary-fixed text-on-tertiary-fixed rounded-lg">
<?= svg_icon('payments', "icon") ?>
</div>
<?php if ($pendingPayments > 0): ?>
<span class="text-status-pending font-label-sm text-label-sm">Menunggu Tindakan</span>
<?php endif; ?>
</div>
<div>
<p class="text-on-surface-variant font-label-md text-label-md">Verifikasi Pembayaran</p>
<h3 class="text-headline-lg font-headline-lg text-primary"><?= $pendingPayments ?></h3>
</div>
<div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-10 transition-opacity">
<?= svg_icon('payments', "icon text-[100px]") ?>
</div>
</div>
<div class="bento-card p-stack-md rounded-xl flex flex-col justify-between relative overflow-hidden group <?= $lowStock > 0 ? 'border-l-4 border-l-error' : '' ?>">
<div class="flex items-center justify-between mb-4">
<div class="p-3 <?= $lowStock > 0 ? 'bg-error-container' : 'bg-surface-container-high' ?> rounded-lg">
<?= svg_icon('warning', "icon <?= $lowStock > 0 ? 'text-error' : 'text-on-surface-variant' ?>") ?>
</div>
<?php if ($lowStock > 0): ?>
<span class="text-error font-label-sm text-label-sm">Kritis</span>
<?php endif; ?>
</div>
<div>
<p class="text-on-surface-variant font-label-md text-label-md">Stok Rendah (SKU)</p>
<h3 class="text-headline-lg font-headline-lg <?= $lowStock > 0 ? 'text-error' : 'text-on-surface' ?>"><?= $lowStock ?></h3>
</div>
<div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-10 transition-opacity">
<?= svg_icon('warning', "icon text-[100px]") ?>
</div>
</div>
</section>
<section class="bento-card rounded-xl overflow-hidden shadow-sm">
<div class="p-stack-md border-b border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-stack-md bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Daftar Pesanan Terbaru</h4>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant">
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">ID Pesanan</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pelanggan</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Produk</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Total</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
<?php if (empty($recentOrders)): ?>
<tr>
<td class="px-6 py-12 text-center text-on-surface-variant font-body-sm text-body-sm" colspan="6">
<?= svg_icon('inbox', "icon text-[40px] block mb-2 opacity-30") ?>
Belum ada pesanan.
</td>
</tr>
<?php else: ?>
<?php
$statusBadge = [
'pending'       => ['bg-[rgba(245,158,11,0.12)]', 'text-status-pending', 'MENUNGGU'],
'verified'      => ['bg-[rgba(16,185,129,0.12)]', 'text-status-verified', 'TERVERIFIKASI'],
'processing'    => ['bg-[rgba(59,130,246,0.12)]', 'text-status-processing', 'DIPROSES'],
'ready_to_ship' => ['bg-[rgba(139,92,246,0.12)]', 'text-status-shipped', 'SIAP KIRIM'],
'shipped'       => ['bg-[rgba(139,92,246,0.12)]', 'text-status-shipped', 'DIKIRIM'],
'completed'     => ['bg-[rgba(5,150,105,0.12)]', 'text-status-completed', 'SELESAI'],
'cancelled'     => ['bg-[rgba(239,68,68,0.12)]', 'text-status-cancelled', 'BATAL'],
];
$customerTypeLabel = [
'individual' => 'Personal',
'corporate'  => 'Korporat',
];
?>
<?php foreach ($recentOrders as $order): ?>
<?php
$badge = $statusBadge[$order['status']] ?? ['bg-gray-100', 'text-gray-600', strtoupper($order['status'])];
$typeLabel = $customerTypeLabel[$order['user_type']] ?? '';
?>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-6 py-4 font-label-sm text-label-sm text-primary"><?= esc($order['order_number']) ?></td>
<td class="px-6 py-4">
<div class="font-body-sm text-body-sm font-semibold"><?= esc($order['full_name']) ?></div>
<div class="text-label-sm text-on-surface-variant"><?= esc($typeLabel) ?></div>
</td>
<td class="px-6 py-4 text-body-sm"><?= esc($order['product_name'] ?: $order['item_count'] . ' item(s)') ?></td>
<td class="px-6 py-4 text-body-sm font-bold text-right">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
<td class="px-6 py-4">
<span class="px-2 py-1 <?= $badge[0] ?> <?= $badge[1] ?> rounded text-label-sm font-bold"><?= $badge[2] ?></span>
</td>
<td class="px-6 py-4 text-center">
<a href="/admin/orders/<?= $order['id'] ?>" class="bg-secondary-container text-on-secondary-container p-2 rounded-lg inline-flex items-center justify-center hover:bg-secondary-fixed-dim transition-colors">
<?= svg_icon('visibility', "icon text-[20px]") ?>
</a>
</td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>
<div class="p-stack-md flex items-center justify-between bg-surface-container-lowest">
<span class="text-body-sm text-on-surface-variant"><?= $totalOrders > 0 ? 'Menampilkan ' . count($recentOrders) . ' dari ' . $totalOrders . ' pesanan' : '' ?></span>
</div>
</section>
</div>
<?= $this->endSection() ?>

<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">
<div class="flex items-center justify-between">
<h2 class="text-headline-lg font-headline-lg text-primary">Pesanan Saya</h2>
<a href="/products" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('add_shopping_cart', "icon text-[20px]") ?>
Buat Pesanan Baru
</a>
</div>

<?php if (empty($orders)): ?>
<div class="bento-card p-stack-md rounded-xl text-center py-16">
<?= svg_icon('inbox', "icon text-[64px] block mb-4 opacity-30 text-outline") ?>
<p class="text-body-lg text-on-surface-variant mb-4">Belum ada pesanan.</p>
<a href="/products" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('shopping_cart', "icon text-[20px]") ?>
Mulai Belanja
</a>
</div>
<?php else: ?>
<div class="bento-card rounded-xl overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low">
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">No. Pesanan</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Tanggal</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Total</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Status</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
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
<?php foreach ($orders as $order): ?>
<?php $badge = $statusBadge[$order->status] ?? ['bg-gray-100', 'text-gray-600', strtoupper($order->status)]; ?>
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-6 py-4 font-label-md text-label-md text-primary"><?= esc($order->order_number) ?></td>
<td class="px-6 py-4 text-body-sm"><?= $order->created_at->format('d M Y') ?></td>
<td class="px-6 py-4 text-body-sm font-bold"><?= $order->getFormattedTotal() ?></td>
<td class="px-6 py-4">
<span class="px-2 py-1 <?= $badge[0] ?> <?= $badge[1] ?> rounded text-label-sm font-bold"><?= $badge[2] ?></span>
</td>
<td class="px-6 py-4 text-right">
<a href="/orders/<?= $order->id ?>" class="text-primary hover:bg-primary-fixed p-2 rounded inline-block transition-all">
<?= svg_icon('visibility', "icon") ?>
</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">
<!-- Breadcrumb -->
<div class="flex items-center gap-2 text-body-sm text-secondary">
<a href="/orders" class="hover:text-primary transition-colors">Pesanan Saya</a>
<?= svg_icon('chevron_right', "icon text-[16px]") ?>
<span class="text-primary font-semibold"><?= esc($order->order_number) ?></span>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter">
<!-- Left Column -->
<div class="xl:col-span-2 space-y-stack-md">
<!-- Order Items -->
<div class="bento-card rounded-xl overflow-hidden">
<div class="px-6 py-5 border-b border-border-subtle">
<h3 class="text-headline-sm font-headline-sm text-primary">Item Pesanan</h3>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low">
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase">Produk</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase text-right">Harga</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase text-center">Jumlah</th>
<th class="px-6 py-3 text-label-sm font-label-sm text-outline uppercase text-right">Subtotal</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
<?php foreach ($items as $item): ?>
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-6 py-4">
<p class="text-body-sm font-body-sm font-semibold"><?= esc($item->product_name) ?></p>
<p class="text-label-sm text-on-surface-variant"><?= esc($item->product_code) ?></p>
</td>
<td class="px-6 py-4 text-body-sm text-right">Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
<td class="px-6 py-4 text-body-sm text-center"><?= $item->quantity ?></td>
<td class="px-6 py-4 text-body-sm font-bold text-right">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot>
<tr class="bg-surface-container-low border-t-2 border-primary">
<td colspan="3" class="px-6 py-4 text-headline-sm font-headline-sm text-primary text-right">Total</td>
<td class="px-6 py-4 text-headline-sm font-headline-sm text-primary text-right"><?= $order->getFormattedTotal() ?></td>
</tr>
</tfoot>
</table>
</div>
</div>

<!-- Status History -->
<?php if (!empty($logs)): ?>
<div class="bento-card rounded-xl overflow-hidden">
<div class="px-6 py-5 border-b border-border-subtle flex items-center justify-between">
<h3 class="text-headline-sm font-headline-sm text-primary">Riwayat Status</h3>
<div class="flex items-center gap-2">
<span class="w-2 h-2 bg-status-completed rounded-full animate-pulse"></span>
<span class="text-label-sm text-secondary">Real-time</span>
</div>
</div>
<div class="p-6">
<div class="relative pl-8 space-y-6 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-[2px] before:bg-border-subtle">
<?php foreach ($logs as $index => $log): ?>
<?php
$rawTs = $log->created_at ?? '';
if (empty($rawTs) || $rawTs === '0000-00-00 00:00:00') {
    $logTimestamp = strtotime($order->created_at);
} else {
    $logTimestamp = strtotime($rawTs);
}
if (!$logTimestamp) {
    $logTimestamp = time();
}
$logDate = date('d M Y', $logTimestamp);
$logTime = date('H:i', $logTimestamp) . ' WIB';
$logIso = date('c', $logTimestamp);
?>
<div class="relative">
<div class="absolute -left-8 top-1.5 w-6 h-6 rounded-full <?= $index === count($logs) - 1 ? 'bg-primary text-white' : 'bg-surface-container-high text-on-surface-variant' ?> flex items-center justify-center">
<?= svg_icon('circle', "icon text-[16px]") ?>
</div>
<div>
<div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 mb-1">
<span class="text-body-sm font-semibold text-primary">
<?= $log->old_status ? ucwords(str_replace('_', ' ', $log->old_status)) . ' → ' : '' ?><?= ucwords(str_replace('_', ' ', $log->new_status)) ?>
</span>
</div>
<div class="flex items-center gap-3 mt-1">
<span class="text-label-sm text-on-surface-variant" data-timestamp="<?= $logIso ?>" data-relative></span>
<span class="text-label-sm text-on-surface-variant">•</span>
<span class="text-label-sm text-on-surface-variant"><?= $logDate ?>, <?= $logTime ?></span>
</div>
<?php if ($log->notes): ?>
<p class="text-body-sm text-on-surface-variant mt-1"><?= esc($log->notes) ?></p>
<?php endif; ?>
</div>
</div>
<?php endforeach; ?>
</div>
</div>
</div>
<?php endif; ?>
</div>

<!-- Right Column -->
<div class="xl:col-span-1 space-y-stack-md">
<!-- Status Card -->
<div class="bento-card p-stack-md rounded-xl">
<h3 class="text-headline-sm font-headline-sm text-primary mb-4">Status Pesanan</h3>
<?php
$statusConfig = [
'pending'       => ['bg-amber-100', 'text-status-pending', 'MENUNGGU VERIFIKASI', 'schedule'],
'verified'      => ['bg-blue-100', 'text-status-processing', 'TERVERIFIKASI', 'verified'],
'processing'    => ['bg-blue-100', 'text-status-processing', 'DIPROSES', 'autorenew'],
'ready_to_ship' => ['bg-purple-100', 'text-status-shipped', 'SIAP KIRIM', 'inventory_2'],
'shipped'       => ['bg-purple-100', 'text-status-shipped', 'DIKIRIM', 'local_shipping'],
'completed'     => ['bg-emerald-100', 'text-status-completed', 'SELESAI', 'check_circle'],
'cancelled'     => ['bg-red-100', 'text-status-cancelled', 'DIBATALKAN', 'cancel'],
];
$badge = $statusConfig[$order->status] ?? ['bg-gray-100', 'text-gray-600', strtoupper($order->status), 'help'];
?>
<span class="inline-flex items-center px-3 py-2 <?= $badge[0] ?> <?= $badge[1] ?> rounded-lg text-label-md font-bold">
<span class="text-[18px] mr-1"><?= svg_icon($badge[3], 'icon') ?></span>
<?= $badge[2] ?>
</span>
</div>

<!-- Shipping Address -->
<div class="bento-card p-stack-md rounded-xl">
<h3 class="text-headline-sm font-headline-sm text-primary mb-4">Alamat Pengiriman</h3>
<p class="text-body-sm text-on-surface-variant"><?= nl2br(esc($order->shipping_address ?? '-')) ?></p>
</div>

<!-- Payment Info -->
<?php if ($payment): ?>
<div class="bento-card p-stack-md rounded-xl">
<h3 class="text-headline-sm font-headline-sm text-primary mb-4">Pembayaran</h3>
<div class="space-y-3">
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant">Metode</span>
<span class="font-semibold"><?= ucwords(str_replace('_', ' ', $payment->payment_method)) ?></span>
</div>
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant">Jumlah</span>
<span class="font-semibold">Rp <?= number_format($payment->amount_paid, 0, ',', '.') ?></span>
</div>
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant">Status</span>
<?php
$paymentBadge = [
'pending'  => ['bg-amber-100', 'text-status-pending', 'MENUNGGU'],
'verified' => ['bg-emerald-100', 'text-status-completed', 'TERVERIFIKASI'],
'rejected' => ['bg-red-100', 'text-status-cancelled', 'DITOLAK'],
];
$pBadge = $paymentBadge[$payment->status] ?? ['bg-gray-100', 'text-gray-600', ucfirst($payment->status)];
?>
<span class="px-2 py-1 <?= $pBadge[0] ?> <?= $pBadge[1] ?> rounded text-label-sm font-bold"><?= $pBadge[2] ?></span>
</div>
</div>
</div>
<?php else: ?>
<?php
$canPay = false;
if ($order->customer_type === 'individual' && $order->status === 'pending') {
    $canPay = true;
}
if ($order->customer_type === 'corporate' && $order->status === 'verified' && $order->due_date) {
    $canPay = true;
}
?>
<?php if ($canPay): ?>
<div class="bento-card p-stack-md rounded-xl">
<h3 class="text-headline-sm font-headline-sm text-primary mb-4">Pembayaran</h3>
<p class="text-body-sm text-on-surface-variant mb-4">Pesanan ini belum dibayar.</p>
<a href="/orders/<?= $order->id ?>/payment" class="w-full flex items-center justify-center gap-2 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('credit_card', "icon text-[20px]") ?>
Bayar Sekarang
</a>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Notes -->
<?php if ($order->notes): ?>
<div class="bento-card p-stack-md rounded-xl">
<h3 class="text-headline-sm font-headline-sm text-primary mb-4">Catatan</h3>
<p class="text-body-sm text-on-surface-variant"><?= nl2br(esc($order->notes)) ?></p>
</div>
<?php endif; ?>

<!-- Actions -->
<div class="bento-card p-stack-md rounded-xl space-y-3">
<a href="/orders" class="w-full flex items-center justify-center gap-2 py-3 border-2 border-primary text-primary rounded-lg font-label-md text-label-md hover:bg-primary hover:text-white transition-all">
<?= svg_icon('arrow_back', "icon text-[20px]") ?>
Kembali ke Pesanan
</a>

<?php if ($order->status === 'pending'): ?>
<form action="/orders/<?= $order->id ?>/cancel" method="post" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Setelah dibatalkan, pesanan tidak dapat diproses kembali.')">
<?= csrf_field() ?>
<button type="submit" class="w-full flex items-center justify-center gap-2 py-3 bg-status-cancelled text-white rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('cancel', "icon text-[20px]") ?>
Batalkan Pesanan
</button>
</form>
<?php endif; ?>

<?php if ($order->status === 'completed'): ?>
<a href="/orders/<?= $order->id ?>/invoice" target="_blank" class="w-full flex items-center justify-center gap-2 py-3 bg-status-completed text-white rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('description', "icon text-[20px]") ?>
Download Invoice
</a>
<form action="/orders/<?= $order->id ?>/repeat" method="post">
<?= csrf_field() ?>
<button type="submit" class="w-full flex items-center justify-center gap-2 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('refresh', "icon text-[20px]") ?>
Beli Lagi
</button>
</form>
<?php endif; ?>
</div>
</div>
</div>
</div>

<script>
function formatRelativeTime(timestamp) {
    const now = new Date();
    const then = new Date(timestamp + 'Z');
    const diffMs = now - then;
    const diffSec = Math.floor(diffMs / 1000);
    const diffMin = Math.floor(diffSec / 60);
    const diffHour = Math.floor(diffMin / 60);
    const diffDay = Math.floor(diffHour / 24);

    if (diffSec < 10) return 'Baru saja';
    if (diffSec < 60) return diffSec + ' detik yang lalu';
    if (diffMin < 60) return diffMin + ' menit yang lalu';
    if (diffHour < 24) return diffHour + ' jam yang lalu';
    if (diffDay < 7) return diffDay + ' hari yang lalu';

    const options = { day: 'numeric', month: 'short', year: 'numeric' };
    return then.toLocaleDateString('id-ID', options);
}

function updateRelativeTimestamps() {
    document.querySelectorAll('[data-relative]').forEach(el => {
        const ts = el.getAttribute('data-timestamp');
        if (ts) {
            el.textContent = formatRelativeTime(ts);
        }
    });
}

updateRelativeTimestamps();
setInterval(updateRelativeTimestamps, 1000);
</script>
<?= $this->endSection() ?>

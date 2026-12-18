<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto">

<?php if (session()->getFlashdata('success')): ?>
<div class="mb-stack-md p-4 bg-[rgba(16,185,129,0.12)] border border-status-verified rounded-lg text-status-completed font-body-sm text-body-sm flex items-center gap-3">
<?= svg_icon('check_circle', "icon text-[20px]") ?>
<?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
<div class="mb-stack-md p-4 bg-[rgba(239,68,68,0.12)] border border-status-cancelled rounded-lg text-status-cancelled font-body-sm text-body-sm flex items-center gap-3">
<?= svg_icon('error', "icon text-[20px]") ?>
<?= session()->getFlashdata('error') ?>
</div>
<?php endif; ?>

<div class="mb-stack-md">
<nav class="font-label-sm text-label-sm text-on-surface-variant">
<a href="/admin" class="hover:text-primary transition-colors">Home</a>
<span class="mx-2 text-outline">/</span>
<a href="/admin/orders" class="hover:text-primary transition-colors">Pesanan</a>
<span class="mx-2 text-outline">/</span>
<span class="text-primary font-bold"><?= esc($order->order_number) ?></span>
</nav>
</div>

<div class="mb-stack-md flex flex-col md:flex-row md:items-center justify-between gap-stack-md">
<h2 class="text-headline-md font-headline-md text-primary">Pesanan #<?= esc($order->order_number) ?></h2>
<a href="/admin/orders" class="text-on-surface-variant hover:text-primary font-label-md text-label-md inline-flex items-center gap-2 transition-colors">
<?= svg_icon('arrow_back', "icon text-[18px]") ?>
Kembali ke Daftar Pesanan
</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<div class="lg:col-span-2 space-y-gutter">

<div class="bento-card rounded-xl overflow-hidden">
<div class="p-stack-md border-b border-outline-variant bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Item Pesanan</h4>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant">
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Produk</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Harga</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Jumlah</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Subtotal</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
<?php foreach ($items as $item): ?>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-6 py-4 font-body-sm text-body-sm font-semibold"><?= esc($item->product_name ?? $item->product_code) ?></td>
<td class="px-6 py-4 font-body-sm text-body-sm text-right">Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
<td class="px-6 py-4 font-body-sm text-body-sm text-center"><?= $item->quantity ?></td>
<td class="px-6 py-4 font-body-sm text-body-sm text-right font-semibold">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot>
<tr class="bg-surface-container-low border-t border-outline-variant">
<td colspan="3" class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Total</td>
<td class="px-6 py-4 font-headline-sm font-headline-sm text-primary text-right"><?= $order->getFormattedTotal() ?></td>
</tr>
</tfoot>
</table>
</div>
</div>

<?php if (!empty($logs)): ?>
<div class="bento-card rounded-xl overflow-hidden">
<div class="p-stack-md border-b border-outline-variant bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Riwayat Status</h4>
</div>
<div class="p-stack-md">
<div class="relative pl-8">
<?php
$statusColor = [
'pending'       => 'text-status-pending',
'verified'      => 'text-status-verified',
'processing'    => 'text-status-processing',
'ready_to_ship' => 'text-status-shipped',
'shipped'       => 'text-status-shipped',
'completed'     => 'text-status-completed',
'cancelled'     => 'text-status-cancelled',
];
?>
<?php foreach ($logs as $idx => $log): ?>
<div class="relative pb-stack-md <?= $idx < count($logs) - 1 ? 'border-l-2 border-outline-variant' : '' ?> -ml-[1px]" style="padding-left: 24px;">
<div class="absolute w-3 h-3 rounded-full bg-primary border-2 border-white -left-[7px] top-1.5 z-10"></div>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-1">
<span class="font-label-sm text-label-sm <?= $statusColor[$log->new_status] ?? 'text-on-surface' ?> font-bold uppercase tracking-wider"><?= ucwords(str_replace('_', ' ', $log->new_status)) ?></span>
<span class="font-label-sm text-label-sm text-on-surface-variant"><?= $log->created_at ?></span>
</div>
<?php if ($log->notes): ?>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1"><?= esc($log->notes) ?></p>
<?php endif; ?>
</div>
<?php endforeach; ?>
</div>
</div>
</div>
<?php endif; ?>

</div>

<div class="lg:col-span-1 space-y-gutter">

<div class="bento-card rounded-xl overflow-hidden">
<div class="p-stack-md border-b border-outline-variant bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Status</h4>
</div>
<div class="p-stack-md">
<?php
$currentBadge = [
'pending'       => ['bg-[rgba(245,158,11,0.12)]', 'text-status-pending'],
'verified'      => ['bg-[rgba(16,185,129,0.12)]', 'text-status-verified'],
'processing'    => ['bg-[rgba(59,130,246,0.12)]', 'text-status-processing'],
'ready_to_ship' => ['bg-[rgba(139,92,246,0.12)]', 'text-status-shipped'],
'shipped'       => ['bg-[rgba(139,92,246,0.12)]', 'text-status-shipped'],
'completed'     => ['bg-[rgba(5,150,105,0.12)]', 'text-status-completed'],
'cancelled'     => ['bg-[rgba(239,68,68,0.12)]', 'text-status-cancelled'],
];
$badge = $currentBadge[$order->status] ?? ['bg-gray-100', 'text-gray-600'];
?>
<span class="inline-block px-3 py-2 <?= $badge[0] ?> <?= $badge[1] ?> rounded text-label-sm font-bold uppercase tracking-wider"><?= $order->getStatusLabel() ?></span>
</div>
</div>

<div class="bento-card rounded-xl overflow-hidden">
<div class="p-stack-md border-b border-outline-variant bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Update Status</h4>
</div>
<div class="p-stack-md">
<form action="/admin/orders/<?= $order->id ?>/status" method="post">
<?= csrf_field() ?>
<div class="mb-stack-sm">
<label class="block font-label-md text-label-md text-on-surface mb-2">Status</label>
<select name="status" class="w-full px-4 py-3 border border-outline-variant rounded-lg font-body-sm text-body-sm text-on-surface bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all appearance-none cursor-pointer">
<option value="">Pilih Status</option>
<?php
$transitions = [
'pending'       => ['verified' => 'Terverifikasi', 'cancelled' => 'Dibatalkan'],
'verified'      => ['processing' => 'Diproses', 'cancelled' => 'Dibatalkan'],
'processing'    => ['ready_to_ship' => 'Siap Dikirim', 'cancelled' => 'Dibatalkan'],
'ready_to_ship' => ['shipped' => 'Dikirim', 'cancelled' => 'Dibatalkan'],
'shipped'       => ['completed' => 'Selesai'],
];
$allowed = $transitions[$order->status] ?? [];
foreach ($allowed as $val => $label): ?>
<option value="<?= $val ?>"><?= $label ?></option>
<?php endforeach; ?>
</select>
</div>
<?php if ($order->customer_type === 'corporate'): ?>
<div id="due_date_group" class="mb-stack-sm hidden">
<label class="block font-label-md text-label-md text-on-surface mb-2">Tanggal Jatuh Tempo (Corporate)</label>
<input type="date" name="due_date" class="w-full px-4 py-3 border border-outline-variant rounded-lg font-body-sm text-body-sm text-on-surface bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" value="<?= old('due_date', $order->due_date ?? '') ?>">
</div>
<?php endif; ?>
<div class="mb-stack-md">
<label class="block font-label-md text-label-md text-on-surface mb-2">Catatan</label>
<textarea name="notes" class="w-full px-4 py-3 border border-outline-variant rounded-lg font-body-sm text-body-sm text-on-surface bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all resize-none" rows="3" placeholder="Catatan (opsional)"></textarea>
</div>
<button type="submit" class="w-full px-6 py-3 bg-primary-container text-on-primary rounded-lg font-label-md text-label-md font-bold hover:bg-primary hover:text-on-primary transition-colors">
Update Status
</button>
</form>
</div>
</div>

<?php if ($payment): ?>
<div class="bento-card rounded-xl overflow-hidden">
<div class="p-stack-md border-b border-outline-variant bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Pembayaran</h4>
</div>
<div class="p-stack-md space-y-stack-sm">
<div class="flex justify-between items-center">
<span class="font-body-sm text-body-sm text-on-surface-variant">Metode</span>
<span class="font-body-sm text-body-sm font-semibold text-on-surface"><?= ucwords(str_replace('_', ' ', $payment->payment_method)) ?></span>
</div>
<div class="flex justify-between items-center">
<span class="font-body-sm text-body-sm text-on-surface-variant">Status</span>
<?php
$payBadge = [
'verified' => ['bg-[rgba(16,185,129,0.12)]', 'text-status-verified'],
'rejected' => ['bg-[rgba(239,68,68,0.12)]', 'text-status-cancelled'],
'pending'  => ['bg-[rgba(245,158,11,0.12)]', 'text-status-pending'],
];
$pb = $payBadge[$payment->status] ?? ['bg-gray-100', 'text-gray-600'];
?>
<span class="inline-block px-2 py-1 <?= $pb[0] ?> <?= $pb[1] ?> rounded text-label-sm font-bold uppercase tracking-wider"><?= ucfirst($payment->status) ?></span>
</div>
<div class="flex justify-between items-center">
<span class="font-body-sm text-body-sm text-on-surface-variant">Jumlah</span>
<span class="font-body-sm text-body-sm font-bold text-primary">Rp <?= number_format($payment->amount_paid, 0, ',', '.') ?></span>
</div>
<?php if ($payment->payment_proof_url): ?>
<a href="<?= esc($payment->payment_proof_url) ?>" target="_blank" class="inline-flex items-center gap-2 text-primary hover:text-primary-container font-label-md text-label-md transition-colors mt-2">
<?= svg_icon('open_in_new', "icon text-[18px]") ?>
Lihat Bukti Pembayaran
</a>
<?php endif; ?>
</div>
</div>
<?php endif; ?>

<div class="bento-card rounded-xl overflow-hidden">
<div class="p-stack-md border-b border-outline-variant bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Alamat Pengiriman</h4>
</div>
<div class="p-stack-md">
<p class="font-body-sm text-body-sm text-on-surface leading-relaxed"><?= nl2br(esc($order->shipping_address ?? '-')) ?></p>
</div>
</div>

<?php if ($order->notes): ?>
<div class="bento-card rounded-xl overflow-hidden">
<div class="p-stack-md border-b border-outline-variant bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Catatan Pesanan</h4>
</div>
<div class="p-stack-md">
<p class="font-body-sm text-body-sm text-on-surface leading-relaxed"><?= nl2br(esc($order->notes)) ?></p>
</div>
</div>
<?php endif; ?>

</div>
</div>

<div class="mt-stack-md flex flex-col md:flex-row items-center justify-between gap-stack-md border-t border-outline-variant pt-stack-md">
<a href="/admin/orders" class="inline-flex items-center gap-2 px-6 py-3 border-2 border-outline text-on-surface-variant rounded-lg font-label-md text-label-md font-bold hover:bg-surface-container-high transition-colors">
<?= svg_icon('arrow_back', "icon text-[18px]") ?>
Kembali
</a>
<?php if ($order->deleted_at === null): ?>
<form action="/admin/orders/<?= $order->id ?>/delete" method="post" onsubmit="return confirm('Yakin ingin menghapus pesanan #<?= esc($order->order_number) ?>?')">
<?= csrf_field() ?>
<button type="submit" class="inline-flex items-center gap-2 px-6 py-3 border-2 border-status-cancelled text-status-cancelled rounded-lg font-label-md text-label-md font-bold hover:bg-[rgba(239,68,68,0.12)] transition-colors">
<?= svg_icon('delete', "icon text-[18px]") ?>
Hapus Pesanan
</button>
</form>
<?php endif; ?>
</div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.querySelector('select[name="status"]');
    const dueDateGroup = document.getElementById('due_date_group');

    const isCorporate = <?= $order->customer_type === 'corporate' ? 'true' : 'false' ?>;
    function toggleDueDate() {
        if (statusSelect && dueDateGroup) {
            dueDateGroup.style.display = (statusSelect.value === 'verified' && isCorporate) ? 'block' : 'none';
        }
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', toggleDueDate);
        toggleDueDate();
    }
});
</script>
<?= $this->endSection() ?>

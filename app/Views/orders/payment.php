<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">
<!-- Breadcrumb -->
<div class="flex items-center gap-2 text-body-sm text-secondary">
<a href="/orders" class="hover:text-primary transition-colors">Pesanan Saya</a>
<?= svg_icon('chevron_right', "icon text-[16px]") ?>
<a href="/orders/<?= $order->id ?>" class="hover:text-primary transition-colors"><?= esc($order->order_number) ?></a>
<?= svg_icon('chevron_right', "icon text-[16px]") ?>
<span class="text-primary font-semibold">Pembayaran</span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
<!-- Info Pembayaran -->
<div class="bento-card rounded-xl overflow-hidden">
<div class="px-6 py-5 border-b border-border-subtle">
<h3 class="text-headline-sm font-headline-sm text-primary">Info Pembayaran</h3>
</div>
<div class="p-6 space-y-4">
<div class="bg-surface-container-low p-4 rounded-lg border border-border-subtle">
<p class="text-label-sm font-label-sm text-outline mb-1">TOTAL TAGIHAN</p>
<p class="text-display-lg font-display-lg text-primary"><?= $order->getFormattedTotal() ?></p>
</div>

<div class="grid grid-cols-2 gap-4">
<div class="bg-surface-container-low p-4 rounded-lg border border-border-subtle">
<p class="text-label-sm font-label-sm text-outline mb-1">NO. PESANAN</p>
<p class="text-body-sm font-bold text-primary"><?= esc($order->order_number) ?></p>
</div>
<?php if ($order->customer_type === 'corporate' && $order->due_date): ?>
<div class="bg-surface-container-low p-4 rounded-lg border border-border-subtle">
<p class="text-label-sm font-label-sm text-outline mb-1">JATUH TEMPO</p>
<p class="text-body-sm font-bold text-status-pending"><?= date('d M Y', strtotime($order->due_date)) ?></p>
</div>
<?php endif; ?>
</div>

<!-- Rekening Tujuan -->
<div class="bg-primary-container text-on-primary p-5 rounded-xl border border-primary relative overflow-hidden">
<div class="relative z-10">
<h4 class="text-headline-sm font-headline-sm mb-3">Rekening Tujuan</h4>
<div class="space-y-2">
<div class="flex items-center gap-3">
<?= svg_icon('account_balance', "icon text-[20px]") ?>
<div>
<p class="text-body-sm font-bold">Bank BCA</p>
<p class="text-[12px] opacity-80">No. Rek: <span class="font-bold">123-456-7890</span></p>
<p class="text-[12px] opacity-80">Atas Nama: <span class="font-bold">CV SBT Industrial</span></p>
</div>
</div>
</div>
</div>
</div>
</div>

<!-- Upload Form -->
<div class="bento-card rounded-xl overflow-hidden">
<div class="px-6 py-5 border-b border-border-subtle">
<h3 class="text-headline-sm font-headline-sm text-primary">Upload Bukti Transfer</h3>
</div>
<div class="p-6">
<?php if (session()->get('errors')): ?>
<div class="bg-error-container text-on-error-container p-4 rounded-lg mb-6">
<ul class="list-disc list-inside text-body-sm">
<?php foreach (session()->get('errors') as $error): ?>
<li><?= esc($error) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form action="/orders/<?= $order->id ?>/payment" method="post" enctype="multipart/form-data" class="space-y-stack-md">
<?= csrf_field() ?>

<div>
<label class="block text-label-md font-label-md text-on-surface mb-2">Jumlah Dibayar <span class="text-status-cancelled">*</span></label>
<input type="number" name="amount_paid" value="<?= old('amount_paid', $order->total_amount) ?>" required
class="w-full px-4 py-3 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm font-body-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none">
</div>

<div>
<label class="block text-label-md font-label-md text-on-surface mb-2">Metode Pembayaran <span class="text-status-cancelled">*</span></label>
<div class="flex items-center gap-3 p-4 bg-surface-container-low border border-border-subtle rounded-lg">
<input type="radio" name="payment_method" value="bank_transfer" checked class="w-4 h-4 text-primary">
<span class="text-body-sm font-semibold text-primary">Transfer Bank</span>
</div>
</div>

<div>
<label class="block text-label-md font-label-md text-on-surface mb-2">Bukti Pembayaran <span class="text-status-cancelled">*</span></label>
<p class="text-label-sm text-on-surface-variant mb-3">Maks. 2MB (JPG, JPEG, PNG, PDF)</p>
<div class="relative">
<input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required
class="w-full px-4 py-3 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm font-body-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-on-primary file:font-label-md file:text-label-md file:cursor-pointer file:hover:opacity-90 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
</div>
</div>

<div class="flex gap-3 pt-4">
<a href="/orders/<?= $order->id ?>" class="flex items-center justify-center gap-2 py-3 px-6 border-2 border-primary text-primary rounded-lg font-label-md text-label-md hover:bg-primary hover:text-white transition-all">
<?= svg_icon('arrow_back', "icon text-[20px]") ?>
Batal
</a>
<button type="submit" class="flex-1 flex items-center justify-center gap-2 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('upload', "icon text-[20px]") ?>
Upload Bukti Pembayaran
</button>
</div>
</form>
</div>
</div>
</div>
</div>
<?= $this->endSection() ?>

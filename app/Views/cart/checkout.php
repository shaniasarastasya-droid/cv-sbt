<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">
<!-- Breadcrumb -->
<div class="flex items-center gap-2 text-body-sm text-secondary">
<a href="/cart" class="hover:text-primary transition-colors">Keranjang</a>
<?= svg_icon('chevron_right', "icon text-[16px]") ?>
<span class="text-primary font-semibold">Checkout</span>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter">
<!-- Left Column: Shipping Form -->
<div class="xl:col-span-2">
<div class="bento-card rounded-xl overflow-hidden">
<div class="px-6 py-5 border-b border-border-subtle">
<h3 class="text-headline-sm font-headline-sm text-primary">Detail Pengiriman</h3>
</div>
<div class="p-6">
<form action="/cart/place-order" method="post" class="space-y-stack-md">
<?= csrf_field() ?>

<div>
<label class="block text-label-md font-label-md text-on-surface mb-2">Alamat Pengiriman <span class="text-status-cancelled">*</span></label>
<textarea name="shipping_address" rows="4" required class="w-full px-4 py-3 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm font-body-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none resize-none" placeholder="Masukkan alamat pengiriman lengkap..."><?= old('shipping_address') ?></textarea>
</div>

<div>
<label class="block text-label-md font-label-md text-on-surface mb-2">Catatan (Opsional)</label>
<textarea name="notes" rows="3" class="w-full px-4 py-3 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm font-body-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none resize-none" placeholder="Catatan untuk pesanan Anda..."><?= old('notes') ?></textarea>
</div>

<button type="submit" class="w-full flex items-center justify-center gap-2 py-4 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all text-lg">
<?= svg_icon('shopping_cart_checkout', "icon text-[22px]") ?>
Konfirmasi Pesanan
</button>
</form>
</div>
</div>
</div>

<!-- Right Column: Order Summary -->
<div class="xl:col-span-1">
<div class="bento-card p-stack-md rounded-xl sticky top-20">
<h3 class="text-headline-sm font-headline-sm text-primary mb-6">Ringkasan Pesanan</h3>

<div class="space-y-4 mb-6">
<?php foreach ($items as $item): ?>
<div class="flex gap-3 pb-4 border-b border-border-subtle">
<div class="w-16 h-16 bg-surface-container rounded-lg overflow-hidden flex-shrink-0">
<?php if ($item['product']->image_url): ?>
<img src="<?= esc($item['product']->image_url) ?>" alt="<?= esc($item['product']->product_name) ?>" class="w-full h-full object-cover">
<?php else: ?>
<div class="w-full h-full flex items-center justify-center">
<?= svg_icon('image', "icon text-[20px] text-outline opacity-30") ?>
</div>
<?php endif; ?>
</div>
<div class="flex-1 min-w-0">
<p class="text-body-sm font-semibold text-primary truncate"><?= esc($item['product']->product_name) ?></p>
<p class="text-label-sm text-on-surface-variant">x<?= $item['quantity'] ?> × Rp <?= number_format($item['product']->unit_price, 0, ',', '.') ?></p>
</div>
<p class="text-body-sm font-bold text-primary whitespace-nowrap">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></p>
</div>
<?php endforeach; ?>
</div>

<div class="space-y-3 mb-6">
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant">Subtotal (<?= count($items) ?> item(s))</span>
<span class="font-semibold">Rp <?= number_format($total, 0, ',', '.') ?></span>
</div>
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant">Pengiriman</span>
<span class="font-semibold text-status-completed">Gratis</span>
</div>
</div>

<div class="border-t border-border-subtle pt-4 flex justify-between items-center">
<span class="text-headline-sm font-headline-sm text-primary">Total</span>
<span class="text-headline-sm font-headline-sm text-primary">Rp <?= number_format($total, 0, ',', '.') ?></span>
</div>
</div>
</div>
</div>
</div>
<?= $this->endSection() ?>

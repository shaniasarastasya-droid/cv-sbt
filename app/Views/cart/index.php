<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">
<div class="flex items-center justify-between">
<h2 class="text-headline-lg font-headline-lg text-primary">Keranjang Belanja</h2>
<span class="text-body-sm text-secondary"><?= count($products) ?> item(s)</span>
</div>

<?php if (empty($products)): ?>
<div class="bento-card p-stack-md rounded-xl text-center py-16">
<?= svg_icon('shopping_cart', "icon text-[64px] block mb-4 opacity-30 text-outline") ?>
<p class="text-body-lg text-on-surface-variant mb-4">Keranjang belanja Anda kosong.</p>
<a href="/products" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('arrow_back', "icon text-[20px]") ?>
Mulai Belanja
</a>
</div>
<?php else: ?>
<div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter">
<!-- Cart Items -->
<div class="xl:col-span-2 space-y-4">
<?php foreach ($products as $p): ?>
<div class="bento-card p-stack-md rounded-xl flex flex-col sm:flex-row gap-4">
<div class="w-24 h-24 bg-surface-container rounded-lg overflow-hidden flex-shrink-0">
<?php if ($p->image_url): ?>
<img src="<?= esc($p->image_url) ?>" alt="<?= esc($p->product_name) ?>" class="w-full h-full object-cover">
<?php else: ?>
<div class="w-full h-full flex items-center justify-center">
<?= svg_icon('image', "icon text-[28px] text-outline opacity-30") ?>
</div>
<?php endif; ?>
</div>
<div class="flex-1 min-w-0">
<div class="flex justify-between items-start mb-2">
<div>
<p class="text-label-sm font-label-sm text-secondary uppercase"><?= esc($p->category ?? 'Produk') ?></p>
<h3 class="text-body-sm font-semibold text-primary"><?= esc($p->product_name) ?></h3>
</div>
<form action="/cart/remove/<?= $p->id ?>" method="get" onsubmit="return confirm('Hapus item ini?')">
<button class="p-2 text-status-cancelled hover:bg-error-container rounded-lg transition-all">
<?= svg_icon('delete', "icon text-[20px]") ?>
</button>
</form>
</div>
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<span class="text-body-sm text-secondary">Qty:</span>
<form action="/cart/update/<?= $p->id ?>" method="post" class="inline-flex">
<?= csrf_field() ?>
<input type="number" name="quantity" value="<?= $p->cart_quantity ?>" min="1" max="<?= $p->stock_quantity ?>" class="w-20 px-3 py-2 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm font-body-sm text-center focus:ring-2 focus:ring-primary outline-none" onchange="this.form.submit()">
</form>
<span class="text-label-sm text-on-surface-variant">× Rp <?= number_format($p->unit_price, 0, ',', '.') ?></span>
</div>
<p class="text-headline-sm font-headline-sm text-primary">Rp <?= number_format($p->subtotal, 0, ',', '.') ?></p>
</div>
</div>
</div>
<?php endforeach; ?>
</div>

<!-- Summary -->
<div class="xl:col-span-1">
<div class="bento-card p-stack-md rounded-xl sticky top-20">
<h3 class="text-headline-sm font-headline-sm text-primary mb-6">Ringkasan Belanja</h3>
<div class="space-y-4 mb-6">
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant">Subtotal (<?= count($products) ?> item(s))</span>
<span class="font-bold">Rp <?= number_format($total, 0, ',', '.') ?></span>
</div>
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant">Pengiriman</span>
<span class="font-bold text-status-completed">Gratis</span>
</div>
<div class="border-t border-border-subtle pt-4 flex justify-between">
<span class="text-headline-sm font-headline-sm text-primary">Total</span>
<span class="text-headline-sm font-headline-sm text-primary">Rp <?= number_format($total, 0, ',', '.') ?></span>
</div>
</div>
<a href="/cart/checkout" class="w-full flex items-center justify-center gap-2 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('shopping_cart_checkout', "icon text-[20px]") ?>
Lanjut ke Checkout
</a>
<a href="/products" class="w-full flex items-center justify-center gap-2 py-3 mt-3 border-2 border-primary text-primary rounded-lg font-label-md text-label-md hover:bg-primary hover:text-white transition-all">
<?= svg_icon('arrow_back', "icon text-[20px]") ?>
Lanjut Belanja
</a>
</div>
</div>
</div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>

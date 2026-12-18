<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">
<!-- Breadcrumb -->
<div class="flex items-center gap-2 text-body-sm text-secondary">
<a href="/products" class="hover:text-primary transition-colors">Katalog</a>
<?= svg_icon('chevron_right', "icon text-[16px]") ?>
<span class="text-primary font-semibold"><?= esc($product->product_name) ?></span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
<!-- Product Image -->
<div class="bento-card rounded-xl overflow-hidden">
<?php if ($product->image_url): ?>
<img src="<?= esc($product->image_url) ?>" alt="<?= esc($product->product_name) ?>" class="w-full h-auto object-cover max-h-[500px]">
<?php else: ?>
<div class="w-full h-[400px] bg-surface-container-low flex items-center justify-center">
<?= svg_icon('image', "icon text-[80px] text-outline opacity-30") ?>
</div>
<?php endif; ?>
</div>

<!-- Product Info -->
<div class="space-y-stack-md">
<div class="bento-card p-stack-md rounded-xl">
<p class="text-label-sm font-label-sm text-secondary uppercase mb-2"><?= esc($product->category ?? 'Umum') ?></p>
<h1 class="text-headline-lg font-headline-lg text-primary mb-2"><?= esc($product->product_name) ?></h1>
<p class="text-body-sm text-on-surface-variant mb-4">Kode: <span class="font-label-md text-primary"><?= esc($product->product_code) ?></span></p>

<div class="border-t border-border-subtle pt-4 mb-4">
<p class="text-display-lg font-display-lg text-primary"><?= $product->getFormattedPrice() ?></p>
</div>

<div class="grid grid-cols-2 gap-4 mb-6">
<div class="bg-surface-container-low p-4 rounded-lg border border-border-subtle">
<p class="text-label-sm font-label-sm text-outline mb-1">STOK</p>
<?php if ($product->isInStock()): ?>
<p class="text-headline-sm font-headline-sm text-status-completed"><?= $product->stock_quantity ?> Unit</p>
<?php else: ?>
<p class="text-headline-sm font-headline-sm text-status-cancelled">Habis</p>
<?php endif; ?>
</div>
<div class="bg-surface-container-low p-4 rounded-lg border border-border-subtle">
<p class="text-label-sm font-label-sm text-outline mb-1">MIN. PESAN</p>
<p class="text-headline-sm font-headline-sm text-primary"><?= $product->min_order_quantity ?> Unit</p>
</div>
</div>

<?php if ($product->description): ?>
<div class="mb-6">
<h3 class="text-headline-sm font-headline-sm text-primary mb-3">Deskripsi Produk</h3>
<p class="text-body-sm text-on-surface-variant leading-relaxed"><?= nl2br(esc($product->description)) ?></p>
</div>
<?php endif; ?>

<!-- Action Buttons -->
<div class="border-t border-border-subtle pt-6 space-y-4">
<?php if ($product->isInStock()): ?>
<?php if (session()->get('user_type') === 'corporate'): ?>
<a href="/po/create?product_id=<?= $product->id ?>" class="w-full flex items-center justify-center gap-2 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('description', "icon text-[20px]") ?>
Beli via Purchase Order
</a>
<?php elseif (session()->get('isLoggedIn')): ?>
<form action="/cart/add/<?= $product->id ?>" method="post" class="flex gap-3">
<?= csrf_field() ?>
<input type="number" name="quantity" value="1" min="1" max="<?= $product->stock_quantity ?>" class="w-24 px-4 py-3 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm font-body-sm text-center focus:ring-2 focus:ring-primary outline-none">
<button type="submit" class="flex-1 flex items-center justify-center gap-2 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('add_shopping_cart', "icon text-[20px]") ?>
Tambah ke Keranjang
</button>
</form>
<?php else: ?>
<a href="/login" class="w-full flex items-center justify-center gap-2 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('login', "icon text-[20px]") ?>
Login untuk Membeli
</a>
<?php endif; ?>
<?php else: ?>
<button disabled class="w-full flex items-center justify-center gap-2 py-3 bg-surface-container-high text-on-surface-variant rounded-lg font-label-md text-label-md cursor-not-allowed">
<?= svg_icon('block', "icon text-[20px]") ?>
Stok Habis
</button>
<?php endif; ?>

<a href="/products" class="w-full flex items-center justify-center gap-2 py-3 border-2 border-primary text-primary rounded-lg font-label-md text-label-md hover:bg-primary hover:text-white transition-all">
<?= svg_icon('arrow_back', "icon text-[20px]") ?>
Kembali ke Katalog
</a>
</div>
</div>
</div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">
<div class="flex items-center justify-between">
<h2 class="text-headline-lg font-headline-lg text-primary">Katalog Produk</h2>
</div>

<!-- Search & Filter -->
<div class="bento-card p-stack-md rounded-xl">
<div class="flex flex-col md:flex-row gap-stack-md">
<form action="/products" method="get" class="flex-1">
<div class="relative">
<span class="absolute inset-y-0 left-3 flex items-center text-outline">
<?= svg_icon('search', "icon text-[20px]") ?>
</span>
<input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari produk mesh atau clamp..." class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm font-body-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none">
</div>
</form>
<div class="flex gap-2 flex-wrap">
<a href="/products" class="px-4 py-2 <?= !$selectedCategory ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg font-label-md text-label-md transition-all">Semua</a>
<?php foreach ($categories as $cat): ?>
<a href="/products?category=<?= urlencode($cat) ?>" class="px-4 py-2 <?= $selectedCategory === $cat ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' ?> rounded-lg font-label-md text-label-md transition-all"><?= esc($cat) ?></a>
<?php endforeach; ?>
</div>
</div>
</div>

<!-- Product Grid -->
<?php if (empty($products)): ?>
<div class="bento-card p-stack-md rounded-xl text-center py-16">
<?= svg_icon('search_off', "icon text-[64px] block mb-4 opacity-30 text-outline") ?>
<p class="text-body-lg text-on-surface-variant">Tidak ada produk ditemukan.</p>
</div>
<?php else: ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter">
<?php foreach ($products as $product): ?>
<div class="bento-card rounded-xl overflow-hidden group hover:shadow-md transition-all">
<div class="aspect-square bg-surface-container-low overflow-hidden">
<?php if ($product->image_url): ?>
<img src="<?= esc($product->image_url) ?>" alt="<?= esc($product->product_name) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
<?php else: ?>
<div class="w-full h-full flex items-center justify-center">
<?= svg_icon('image', "icon text-[48px] text-outline opacity-30") ?>
</div>
<?php endif; ?>
</div>
<div class="p-4">
<p class="text-label-sm font-label-sm text-secondary uppercase mb-1"><?= esc($product->category ?? 'Umum') ?></p>
<h3 class="text-body-sm font-semibold text-primary mb-1 line-clamp-2"><?= esc($product->product_name) ?></h3>
<p class="text-label-sm font-label-sm text-on-surface-variant mb-2"><?= esc($product->product_code) ?></p>
<p class="text-headline-sm font-headline-sm text-primary-container mb-3"><?= $product->getFormattedPrice() ?></p>
<div class="flex items-center justify-between">
<div>
<?php if ($product->isInStock()): ?>
<span class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-100 text-status-completed rounded text-label-sm font-bold">
<?= svg_icon('check_circle', "icon text-[14px]") ?>
Stok: <?= $product->stock_quantity ?>
</span>
<?php else: ?>
<span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-status-cancelled rounded text-label-sm font-bold">
<?= svg_icon('cancel', "icon text-[14px]") ?>
Habis
</span>
<?php endif; ?>
</div>
<div class="flex gap-2">
<a href="/products/<?= $product->id ?>" class="p-2 bg-surface-container-low text-on-surface-variant hover:bg-primary hover:text-white rounded-lg transition-all">
<?= svg_icon('visibility', "icon text-[20px]") ?>
</a>
<?php if ($product->isInStock() && session()->get('user_type') === 'individual'): ?>
<form action="/cart/add/<?= $product->id ?>" method="post">
<?= csrf_field() ?>
<input type="hidden" name="quantity" value="1">
<button class="p-2 bg-secondary-container text-on-secondary-container hover:bg-primary hover:text-white rounded-lg transition-all">
<?= svg_icon('add_shopping_cart', "icon text-[20px]") ?>
</button>
</form>
<?php endif; ?>
</div>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>

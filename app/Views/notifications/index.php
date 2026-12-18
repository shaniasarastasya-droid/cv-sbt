<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto space-y-stack-md">

<div class="flex items-center justify-between">
<h2 class="text-headline-lg font-headline-lg text-primary">Notifikasi</h2>
<?php if ($unreadCount > 0): ?>
<form action="/notifications/read-all" method="post" class="inline">
<?= csrf_field() ?>
<button type="submit" class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant text-on-surface-variant rounded-lg font-label-md text-label-md hover:bg-surface-container-high transition-colors">
<?= svg_icon('done_all', "icon text-[18px]") ?>
Tandai Semua Dibaca
</button>
</form>
<?php endif; ?>
</div>

<?php if (empty($notifications)): ?>
<div class="bento-card p-stack-md rounded-xl text-center py-16">
<?= svg_icon('notifications_none', "icon text-[64px] block mb-4 opacity-30 text-outline") ?>
<p class="text-body-lg text-on-surface-variant mb-4">Belum ada notifikasi.</p>
<a href="/products" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('storefront', "icon text-[20px]") ?>
Jelajahi Produk
</a>
</div>
<?php else: ?>
<div class="space-y-2">
<?php foreach ($notifications as $notif): ?>
<a href="/notifications/<?= $notif->id ?>/read" class="block bento-card rounded-xl overflow-hidden transition-all <?= !$notif->isRead() ? 'border-l-4 border-l-primary' : '' ?>">
<div class="p-stack-md flex items-start gap-stack-sm">
<span class="flex-shrink-0 mt-1" style="font-size:24px;<?= !$notif->isRead() ? 'color:#1e3a8a;' : 'color:#999;' ?>"><?= svg_icon($notif->getTypeIcon(), 'icon') ?></span>
<div class="flex-1 min-w-0">
<div class="flex items-start justify-between gap-4">
<p class="text-body-sm <?= !$notif->isRead() ? 'font-bold text-on-surface' : 'text-on-surface' ?> leading-snug"><?= esc($notif->message) ?></p>
<?php if (!$notif->isRead()): ?>
<span class="flex-shrink-0 w-2.5 h-2.5 rounded-full bg-primary mt-1.5"></span>
<?php endif; ?>
</div>
<div class="flex items-center gap-stack-sm mt-1">
<span class="inline-block px-2 py-0.5 text-label-sm font-label-sm rounded <?= !$notif->isRead() ? 'bg-primary-container/10 text-primary' : 'bg-surface-container text-on-surface-variant' ?>"><?= $notif->getTypeLabel() ?></span>
<span class="text-on-surface-variant text-label-sm font-label-sm"><?= $notif->created_at ? $notif->created_at->diffForHumans() : '' ?></span>
</div>
</div>
<?= svg_icon('chevron_right', 'icon text-on-surface-variant flex-shrink-0', 'style="font-size:20px;"') ?>
</div>
</a>
<?php endforeach; ?>
</div>
<?php endif; ?>

</div>
<?= $this->endSection() ?>

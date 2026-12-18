<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="px-margin-desktop py-stack-md">
    <!-- Header Actions -->
    <div class="flex items-center justify-between mb-stack-md">
        <div>
            <p class="font-body-sm text-on-surface-variant">Kelola stok dan data produk Anda</p>
        </div>
        <a href="/admin/products/create" class="bg-primary text-on-primary px-5 py-2 rounded-lg font-label-md hover:opacity-90 active:scale-95 transition-all flex items-center gap-2">
            <?= svg_icon('add', "icon text-[18px]") ?>
            Tambah Produk
        </a>
    </div>

    <!-- Products Table -->
    <div class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant">
                        <th class="text-left px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
                        <th class="text-left px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Nama Produk</th>
                        <th class="text-left px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Kategori</th>
                        <th class="text-right px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Harga</th>
                        <th class="text-center px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Stok</th>
                        <th class="text-center px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
                        <th class="text-center px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr class="border-b border-outline-variant hover:bg-surface-container-low/50 transition-colors">
                            <td class="px-4 py-3 font-label-sm text-primary"><?= esc($p->product_code) ?></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-surface-container overflow-hidden flex-shrink-0">
                                        <?php if (!empty($p->image_url)): ?>
                                            <img src="<?= esc($p->image_url) ?>" alt="<?= esc($p->product_name) ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center">
                                                <?= svg_icon('image', "icon text-outline text-[20px]") ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="font-body-sm font-bold text-on-surface"><?= esc($p->product_name) ?></p>
                                        <?php if (!empty($p->description)): ?>
                                            <p class="font-body-sm text-on-surface-variant text-xs truncate max-w-[200px]"><?= esc($p->description) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <?php if (!empty($p->category)): ?>
                                    <span class="inline-block px-2 py-1 rounded font-label-sm uppercase bg-secondary-container text-on-secondary-container"><?= esc($p->category) ?></span>
                                <?php else: ?>
                                    <span class="font-body-sm text-on-surface-variant">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-right font-body-sm font-bold text-on-surface"><?= $p->getFormattedPrice() ?></td>
                            <td class="px-4 py-3 text-center">
                                <?php
                                    $stockClass = 'text-on-surface';
                                    if ($p->stock_quantity <= 0) {
                                        $stockClass = 'text-status-cancelled font-bold';
                                    } elseif ($p->stock_quantity <= 10) {
                                        $stockClass = 'text-status-pending font-bold';
                                    }
                                ?>
                                <span class="font-label-sm <?= $stockClass ?>"><?= $p->stock_quantity ?></span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php if ($p->is_active): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded font-label-sm uppercase bg-status-completed/10 text-status-completed">
                                        <?= svg_icon('check_circle', 'icon text-[14px]') ?>
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded font-label-sm uppercase bg-status-cancelled/10 text-status-cancelled">
                                        <?= svg_icon('cancel', 'icon text-[14px]') ?>
                                        Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="/admin/products/edit/<?= $p->id ?>" class="inline-flex items-center gap-1 px-3 py-1.5 border border-primary text-primary rounded-lg font-label-md hover:bg-primary hover:text-on-primary transition-all">
                                        <?= svg_icon('edit', "icon text-[16px]") ?>
                                        Edit
                                    </a>
                                    <a href="/admin/products/delete/<?= $p->id ?>" class="inline-flex items-center gap-1 px-3 py-1.5 border border-status-cancelled text-status-cancelled rounded-lg font-label-md hover:bg-status-cancelled hover:text-on-error transition-all" onclick="return confirm('Hapus produk ini?')">
                                        <?= svg_icon('delete', "icon text-[16px]") ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-stack-sm">
                                    <?= svg_icon('inventory_2', "icon text-[48px] text-outline") ?>
                                    <p class="font-body-md text-on-surface-variant">Belum ada produk.</p>
                                    <a href="/admin/products/create" class="bg-primary text-on-primary px-5 py-2 rounded-lg font-label-md hover:opacity-90 active:scale-95 transition-all mt-2">
                                        Tambah Produk Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

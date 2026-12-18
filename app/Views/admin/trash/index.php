<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="px-margin-desktop py-stack-md">
    <!-- Header Actions -->
    <div class="flex items-center justify-between mb-stack-md">
        <div>
            <p class="font-body-sm text-on-surface-variant">Pesanan yang dihapus dapat dipulihkan atau dihapus permanen.</p>
        </div>
        <div class="flex items-center gap-2">
            <?php if (!empty($orders)): ?>
                <form action="/admin/trash/restore-all" method="post" class="inline" onsubmit="return confirm('Pulihkan SEMUA pesanan di sampah?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="bg-status-verified text-on-secondary px-5 py-2 rounded-lg font-label-md hover:opacity-90 active:scale-95 transition-all flex items-center gap-2">
                        <?= svg_icon('restore_from_trash', "icon text-[18px]") ?>
                        Pulihkan Semua
                    </button>
                </form>
            <?php endif; ?>
            <a href="/admin/orders" class="border border-outline-variant text-on-surface-variant px-5 py-2 rounded-lg font-label-md hover:bg-surface-container-high transition-all flex items-center gap-2">
                <?= svg_icon('arrow_back', "icon text-[18px]") ?>
                Kembali ke Pesanan
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-status-completed/10 border border-status-completed/30 rounded-lg p-4 mb-stack-md flex items-center gap-3">
            <?= svg_icon('check_circle', "icon text-status-completed text-[20px]") ?>
            <span class="font-body-sm text-status-completed"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-status-cancelled/10 border border-status-cancelled/30 rounded-lg p-4 mb-stack-md flex items-center gap-3">
            <?= svg_icon('error', "icon text-status-cancelled text-[20px]") ?>
            <span class="font-body-sm text-status-cancelled"><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <!-- Trash Table -->
    <div class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant">
                        <th class="text-left px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">No. Pesanan</th>
                        <th class="text-left px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Pelanggan</th>
                        <th class="text-left px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Tipe</th>
                        <th class="text-right px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Total</th>
                        <th class="text-center px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
                        <th class="text-left px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal Dihapus</th>
                        <th class="text-center px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr class="border-b border-outline-variant hover:bg-surface-container-low/50 transition-colors opacity-60">
                            <td class="px-4 py-3 font-label-sm text-outline"><?= esc($o->order_number) ?></td>
                            <td class="px-4 py-3 font-body-sm text-on-surface-variant">#<?= esc($o->customer_id) ?></td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-1 rounded font-label-sm uppercase bg-surface-container-high text-on-surface-variant">
                                    <?= $o->customer_type === 'corporate' ? 'Perusahaan' : 'Individu' ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-body-sm font-bold text-on-surface-variant"><?= $o->getFormattedTotal() ?></td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded font-label-sm uppercase bg-surface-container-high text-on-surface-variant">
                                    <?= svg_icon('delete', "icon text-[14px]") ?>
                                    Dihapus
                                </span>
                            </td>
                            <td class="px-4 py-3 font-body-sm text-on-surface-variant"><?= date('d/m/Y H:i', strtotime($o->deleted_at)) ?></td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <form action="/admin/trash/<?= $o->id ?>/restore" method="post" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 border border-status-verified text-status-verified rounded-lg font-label-md hover:bg-status-verified hover:text-on-secondary transition-all">
                                            <?= svg_icon('restore', "icon text-[16px]") ?>
                                            Pulihkan
                                        </button>
                                    </form>
                                    <form action="/admin/trash/<?= $o->id ?>/force-delete" method="post" class="inline" onsubmit="return confirm('Hapus permanen pesanan #<?= esc($o->order_number) ?>? Data tidak bisa dikembalikan.')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 border border-status-cancelled text-status-cancelled rounded-lg font-label-md hover:bg-status-cancelled hover:text-on-error transition-all">
                                            <?= svg_icon('delete_forever', "icon text-[16px]") ?>
                                            Hapus Permanen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-stack-sm">
                                    <?= svg_icon('delete_sweep', "icon text-[48px] text-outline") ?>
                                    <p class="font-body-md text-on-surface-variant">Sampah kosong.</p>
                                    <a href="/admin/orders" class="bg-primary text-on-primary px-5 py-2 rounded-lg font-label-md hover:opacity-90 active:scale-95 transition-all mt-2">
                                        Kembali ke Pesanan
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

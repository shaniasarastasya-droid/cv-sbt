<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="px-margin-desktop py-stack-md">
    <!-- Filter Bar -->
    <div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-stack-md mb-stack-md">
        <form action="/admin/orders" method="get" class="flex flex-col gap-stack-md">
            <div class="flex flex-wrap items-end gap-stack-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-body-sm text-on-surface-variant uppercase tracking-wider">Status</label>
                    <div class="relative">
                    <select name="status" class="w-full min-w-[160px] bg-surface-container-low border border-outline-variant rounded px-3 py-2.5 pr-8 font-body-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="verified" <?= ($filters['status'] ?? '') === 'verified' ? 'selected' : '' ?>>Terverifikasi</option>
                        <option value="processing" <?= ($filters['status'] ?? '') === 'processing' ? 'selected' : '' ?>>Diproses</option>
                        <option value="ready_to_ship" <?= ($filters['status'] ?? '') === 'ready_to_ship' ? 'selected' : '' ?>>Siap Dikirim</option>
                        <option value="shipped" <?= ($filters['status'] ?? '') === 'shipped' ? 'selected' : '' ?>>Dikirim</option>
                        <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Selesai</option>
                        <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                    <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-outline" width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M7 10l5 5 5-5z"/></svg>
                    </div>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-body-sm text-on-surface-variant uppercase tracking-wider">Tipe Pelanggan</label>
                    <div class="relative">
                    <select name="customer_type" class="w-full min-w-[160px] bg-surface-container-low border border-outline-variant rounded px-3 py-2.5 pr-8 font-body-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        <option value="">Semua Tipe</option>
                        <option value="individual" <?= ($filters['customer_type'] ?? '') === 'individual' ? 'selected' : '' ?>>Individu</option>
                        <option value="corporate" <?= ($filters['customer_type'] ?? '') === 'corporate' ? 'selected' : '' ?>>Perusahaan</option>
                    </select>
                    <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-outline" width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M7 10l5 5 5-5z"/></svg>
                    </div>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-body-sm text-on-surface-variant uppercase tracking-wider">Dari Tanggal</label>
                    <input type="date" name="date_from" value="<?= $filters['date_from'] ?? '' ?>" class="min-w-[160px] bg-surface-container-low border border-outline-variant rounded px-3 py-2.5 font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-body-sm text-on-surface-variant uppercase tracking-wider">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="<?= $filters['date_to'] ?? '' ?>" class="min-w-[160px] bg-surface-container-low border border-outline-variant rounded px-3 py-2.5 font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                </div>
                <button type="submit" class="bg-primary text-on-primary px-5 py-2.5 rounded font-label-md hover:opacity-90 active:scale-95 transition-all flex items-center gap-2">
                    <?= svg_icon('filter_list', "icon text-[18px]") ?>
                    Filter
                </button>
                <a href="/admin/orders" class="border border-outline-variant text-on-surface-variant px-5 py-2.5 rounded font-label-md hover:bg-surface-container-high transition-all">
                    Reset
                </a>
            </div>
            <div class="flex items-center justify-end gap-stack-sm border-t border-outline-variant pt-stack-sm">
                <a href="/admin/trash" class="border border-outline-variant text-on-surface-variant px-5 py-2.5 rounded font-label-md hover:bg-surface-container-high transition-all flex items-center gap-2">
                    <?= svg_icon('delete_sweep', "icon text-[18px]") ?>
                    Sampah
                </a>
                <a href="/admin/orders/export" class="bg-primary text-on-primary px-5 py-2.5 rounded font-label-md hover:opacity-90 active:scale-95 transition-all flex items-center gap-2">
                    <?= svg_icon('download', "icon text-[18px]") ?>
                    Export CSV
                </a>
            </div>
        </form>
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

    <!-- Orders Table -->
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
                        <th class="text-left px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                        <th class="text-center px-4 py-3 font-label-sm text-on-surface-variant uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $statusColors = [
                            'pending'       => 'bg-status-pending/10 text-status-pending',
                            'verified'      => 'bg-status-verified/10 text-status-verified',
                            'processing'    => 'bg-status-processing/10 text-status-processing',
                            'ready_to_ship' => 'bg-status-shipped/10 text-status-shipped',
                            'shipped'       => 'bg-status-shipped/10 text-status-shipped',
                            'completed'     => 'bg-status-completed/10 text-status-completed',
                            'cancelled'     => 'bg-status-cancelled/10 text-status-cancelled',
                        ];
                    ?>
                    <?php foreach ($orders as $o): ?>
                        <tr class="border-b border-outline-variant hover:bg-surface-container-low/50 transition-colors">
                            <td class="px-4 py-3 font-label-sm text-primary"><?= esc($o->order_number) ?></td>
                            <td class="px-4 py-3 font-body-sm text-on-surface">#<?= esc($o->customer_id) ?></td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-1 rounded font-label-sm uppercase <?= $o->customer_type === 'corporate' ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'bg-secondary-container text-on-secondary-container' ?>">
                                    <?= $o->customer_type === 'corporate' ? 'Perusahaan' : 'Individu' ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-body-sm font-bold text-on-surface"><?= $o->getFormattedTotal() ?></td>
                            <td class="px-4 py-3 text-center">
                                <?php $colorClass = $statusColors[$o->status] ?? 'bg-surface-container-high text-on-surface-variant'; ?>
                                <span class="inline-block px-2 py-1 rounded font-label-sm uppercase <?= $colorClass ?>"><?= $o->getStatusLabel() ?></span>
                            </td>
                            <td class="px-4 py-3 font-body-sm text-on-surface-variant"><?= $o->created_at->format('d/m/Y H:i') ?></td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="/admin/orders/<?= $o->id ?>" class="inline-flex items-center gap-1 px-3 py-1.5 border border-primary text-primary rounded-lg font-label-md hover:bg-primary hover:text-on-primary transition-all">
                                        <?= svg_icon('visibility', "icon text-[16px]") ?>
                                        Detail
                                    </a>
                                    <form action="/admin/orders/<?= $o->id ?>/delete" method="post" class="inline" onsubmit="return confirm('Pesanan akan dipindahkan ke sampah. Lanjutkan?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 border border-status-cancelled text-status-cancelled rounded-lg font-label-md hover:bg-status-cancelled hover:text-on-error transition-all">
                                            <?= svg_icon('delete', "icon text-[16px]") ?>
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
                                    <?= svg_icon('receipt_long', "icon text-[48px] text-outline") ?>
                                    <p class="font-body-md text-on-surface-variant">Tidak ada pesanan ditemukan.</p>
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

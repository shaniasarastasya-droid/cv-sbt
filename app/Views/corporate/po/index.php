<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <header>
            <h2 class="text-headline-md font-headline-md text-primary">Purchase Order</h2>
            <p class="text-body-md font-body-md text-secondary">Kelola semua Purchase Order Anda</p>
        </header>
        <a href="/po/create" class="flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
            <?= svg_icon('add', "icon text-[20px]") ?>
            Buat PO Baru
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
    <div class="p-4 bg-status-completed/10 border border-status-completed/30 rounded-xl flex items-center gap-3">
        <?= svg_icon('check_circle', "icon text-status-completed") ?>
        <p class="text-body-sm text-status-completed font-medium"><?= session()->getFlashdata('success') ?></p>
    </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
    <div class="p-4 bg-status-cancelled/10 border border-status-cancelled/30 rounded-xl flex items-center gap-3">
        <?= svg_icon('error', "icon text-status-cancelled") ?>
        <p class="text-body-sm text-status-cancelled font-medium"><?= session()->getFlashdata('error') ?></p>
    </div>
    <?php endif; ?>

    <?php if (empty($pos)): ?>
    <!-- Empty State -->
    <div class="bg-surface-container-lowest border border-border-subtle rounded-xl p-stack-lg text-center">
        <div class="w-20 h-20 bg-surface-container rounded-full flex items-center justify-center mx-auto mb-4">
            <?= svg_icon('description', "icon text-outline text-[40px]") ?>
        </div>
        <h3 class="text-headline-sm font-headline-sm text-on-surface mb-2">Belum ada Purchase Order</h3>
        <p class="text-body-sm text-secondary mb-6">Buat Purchase Order pertama Anda untuk mulai memesan produk.</p>
        <a href="/po/create" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
            <?= svg_icon('add', "icon text-[20px]") ?>
            Buat PO Baru
        </a>
    </div>
    <?php else: ?>
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter">
        <?php
        $totalPO = count($pos);
        $pendingCount = 0;
        $processingCount = 0;
        $completedCount = 0;
        foreach ($pos as $item) {
            $status = $item['order']->status;
            if ($status === 'pending') $pendingCount++;
            elseif (in_array($status, ['verified', 'processing', 'ready_to_ship', 'shipped'])) $processingCount++;
            elseif ($status === 'completed') $completedCount++;
        }
        ?>
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-sm rounded-xl card-shadow">
            <span class="text-label-sm text-secondary uppercase tracking-wider">Total PO</span>
            <div class="text-headline-md font-bold text-on-surface mt-1"><?= $totalPO ?></div>
        </div>
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-sm rounded-xl card-shadow">
            <span class="text-label-sm text-status-pending uppercase tracking-wider">Menunggu</span>
            <div class="text-headline-md font-bold text-status-pending mt-1"><?= $pendingCount ?></div>
        </div>
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-sm rounded-xl card-shadow">
            <span class="text-label-sm text-status-processing uppercase tracking-wider">Diproses</span>
            <div class="text-headline-md font-bold text-status-processing mt-1"><?= $processingCount ?></div>
        </div>
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-sm rounded-xl card-shadow">
            <span class="text-label-sm text-status-completed uppercase tracking-wider">Selesai</span>
            <div class="text-headline-md font-bold text-status-completed mt-1"><?= $completedCount ?></div>
        </div>
    </div>

    <!-- PO Table -->
    <div class="bg-surface-container-lowest border border-border-subtle rounded-xl overflow-hidden card-shadow">
        <div class="p-stack-md border-b border-border-subtle">
            <h3 class="text-headline-sm font-headline-sm">Daftar Purchase Order</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-label-sm font-bold text-secondary uppercase">
                    <tr>
                        <th class="px-6 py-4">Nomor PO</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Nilai (Rp)</th>
                        <th class="px-6 py-4">Status PO</th>
                        <th class="px-6 py-4">Status Pesanan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    <?php foreach ($pos as $item): ?>
                    <?php
                    $poStatus = $item['po']->status ?? 'draft';
                    $orderStatus = $item['order']->status;
                    
                    $poBadge = match($poStatus) {
                        'received' => ['bg-status-completed/10', 'text-status-completed', 'Diterima'],
                        'rejected' => ['bg-status-cancelled/10', 'text-status-cancelled', 'Ditolak'],
                        'submitted' => ['bg-status-processing/10', 'text-status-processing', 'Dikirim'],
                        default => ['bg-status-pending/10', 'text-status-pending', ucfirst($poStatus)],
                    };
                    
                    $orderBadge = match($orderStatus) {
                        'pending' => ['bg-status-pending/10', 'text-status-pending', 'Menunggu'],
                        'verified' => ['bg-status-processing/10', 'text-status-processing', 'Terverifikasi'],
                        'processing' => ['bg-status-processing/10', 'text-status-processing', 'Diproses'],
                        'ready_to_ship' => ['bg-status-shipped/10', 'text-status-shipped', 'Siap Kirim'],
                        'shipped' => ['bg-status-shipped/10', 'text-status-shipped', 'Dikirim'],
                        'completed' => ['bg-status-completed/10', 'text-status-completed', 'Selesai'],
                        'cancelled' => ['bg-status-cancelled/10', 'text-status-cancelled', 'Dibatalkan'],
                        default => ['bg-gray-100', 'text-gray-600', ucfirst($orderStatus)],
                    };
                    ?>
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-label-md text-primary"><?= esc($item['po']->po_number ?? '-') ?></span>
                        </td>
                        <td class="px-6 py-4 text-body-sm"><?= date('d M Y', strtotime($item['order']->created_at)) ?></td>
                        <td class="px-6 py-4 text-body-sm font-medium"><?= $item['order']->getFormattedTotal() ?></td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 <?= $poBadge[0] ?> <?= $poBadge[1] ?> text-[11px] font-bold rounded uppercase"><?= $poBadge[2] ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 <?= $orderBadge[0] ?> <?= $orderBadge[1] ?> text-[11px] font-bold rounded uppercase"><?= $orderBadge[2] ?></span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/po/<?= $item['order']->id ?>" class="text-primary hover:underline font-label-sm">Detail</a>
                                <?php if ($orderStatus === 'pending'): ?>
                                <a href="/po/edit/<?= $item['order']->id ?>" class="text-status-processing hover:underline font-label-sm">Edit</a>
                                <?php endif; ?>
                                <?php if ($orderStatus === 'completed'): ?>
                                <form action="/po/repeat/<?= $item['order']->id ?>" method="post" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-status-completed hover:underline font-label-sm">Ulangi</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
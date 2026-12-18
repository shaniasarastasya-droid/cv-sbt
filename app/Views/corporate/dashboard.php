<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <header>
        <h2 class="text-headline-md font-headline-md text-primary">Dashboard</h2>
        <p class="text-body-md font-body-md text-secondary">Selamat datang, <?= esc($customerName) ?>! <?= esc($companyName) ?> - Distributor Wire Mesh & Clamp</p>
    </header>

    <!-- Quick Actions Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <a href="/products" class="flex items-center gap-4 p-5 bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow hover:border-primary transition-all group">
            <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
                <?= svg_icon('storefront', "icon text-primary text-[28px]") ?>
            </div>
            <div>
                <p class="text-headline-sm font-headline-sm">Lihat Katalog</p>
                <p class="text-body-sm text-secondary">Telusuri produk Wire Mesh & Clamp</p>
            </div>
            <?= svg_icon('arrow_forward', "icon text-secondary ml-auto group-hover:translate-x-1 transition-transform") ?>
        </a>

        <a href="/po" class="flex items-center gap-4 p-5 bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow hover:border-primary transition-all group">
            <div class="w-12 h-12 bg-status-processing/10 rounded-lg flex items-center justify-center">
                <?= svg_icon('description', "icon text-status-processing text-[28px]") ?>
            </div>
            <div>
                <p class="text-headline-sm font-headline-sm">Purchase Order</p>
                <p class="text-body-sm text-secondary">Buat PO baru atau lihat draft</p>
            </div>
            <?= svg_icon('arrow_forward', "icon text-secondary ml-auto group-hover:translate-x-1 transition-transform") ?>
        </a>

        <a href="/orders" class="flex items-center gap-4 p-5 bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow hover:border-primary transition-all group">
            <div class="w-12 h-12 bg-status-verified/10 rounded-lg flex items-center justify-center">
                <?= svg_icon('inventory_2', "icon text-status-verified text-[28px]") ?>
            </div>
            <div>
                <p class="text-headline-sm font-headline-sm">Pesanan Saya</p>
                <p class="text-body-sm text-secondary">Lihat pesanan Anda</p>
            </div>
            <?= svg_icon('arrow_forward', "icon text-secondary ml-auto group-hover:translate-x-1 transition-transform") ?>
        </a>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-label-sm text-secondary uppercase tracking-wider">PO Aktif</span>
                <div class="w-10 h-10 bg-status-processing/10 rounded-lg flex items-center justify-center">
                    <?= svg_icon('pending_actions', "icon text-status-processing") ?>
                </div>
            </div>
            <div class="text-headline-md font-bold text-on-surface"><?= $activePOCount ?></div>
            <p class="text-body-sm text-secondary mt-1">Sedang diproses</p>
        </div>

        <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-label-sm text-secondary uppercase tracking-wider">Total Bulan Ini</span>
                <div class="w-10 h-10 bg-status-verified/10 rounded-lg flex items-center justify-center">
                    <?= svg_icon('shopping_cart', "icon text-status-verified") ?>
                </div>
            </div>
            <div class="text-headline-md font-bold text-on-surface"><?= $monthlyTotal ?></div>
            <p class="text-body-sm text-secondary mt-1">Transaksi</p>
        </div>

        <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-label-sm text-secondary uppercase tracking-wider">Menunggu Bayar</span>
                <div class="w-10 h-10 bg-status-pending/10 rounded-lg flex items-center justify-center">
                    <?= svg_icon('payments', "icon text-status-pending") ?>
                </div>
            </div>
            <div class="text-headline-md font-bold text-error"><?= $pendingPaymentCount ?></div>
            <p class="text-body-sm text-secondary mt-1">Belum dibayar</p>
        </div>

        <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-label-sm text-secondary uppercase tracking-wider">Selesai</span>
                <div class="w-10 h-10 bg-status-completed/10 rounded-lg flex items-center justify-center">
                    <?= svg_icon('check_circle', "icon text-status-completed") ?>
                </div>
            </div>
            <div class="text-headline-md font-bold text-status-completed"><?= $completedCount ?></div>
            <p class="text-body-sm text-secondary mt-1">Total selesai</p>
        </div>
    </div>

    <!-- PO Status Table & Credit Info -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <!-- PO Status Table -->
        <div class="lg:col-span-8 bg-surface-container-lowest border border-border-subtle rounded-xl overflow-hidden card-shadow">
            <div class="p-stack-md border-b border-border-subtle flex justify-between items-center">
                <h3 class="text-headline-sm font-headline-sm">Status Purchase Order</h3>
                <a href="/po" class="px-4 py-2 border border-border-subtle rounded-lg text-label-md hover:bg-surface-container-low transition-colors">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-surface-container-low text-label-sm font-bold text-secondary uppercase">
                        <tr>
                            <th class="px-6 py-4">Nomor PO</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Nilai (Rp)</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        <?php if (empty($recentOrders)): ?>
                        <tr>
                            <td class="px-6 py-12 text-center text-on-surface-variant" colspan="5">
                                <?= svg_icon('inbox', "icon text-[40px] block mb-2 opacity-30") ?>
                                Belum ada pesanan.
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php
                        $statusBadge = [
                            'pending'       => ['bg-status-pending/10', 'text-status-pending', 'MENUNGGU'],
                            'verified'      => ['bg-status-processing/10', 'text-status-processing', 'TERVERIFIKASI'],
                            'processing'    => ['bg-status-processing/10', 'text-status-processing', 'DIPROSES'],
                            'ready_to_ship' => ['bg-status-shipped/10', 'text-status-shipped', 'SIAP KIRIM'],
                            'shipped'       => ['bg-status-shipped/10', 'text-status-shipped', 'DIKIRIM'],
                            'completed'     => ['bg-status-completed/10', 'text-status-completed', 'SELESAI'],
                            'cancelled'     => ['bg-status-cancelled/10', 'text-status-cancelled', 'BATAL'],
                        ];
                        ?>
                        <?php foreach ($recentOrders as $order): ?>
                        <?php $badge = $statusBadge[$order->status] ?? ['bg-gray-100', 'text-gray-600', strtoupper($order->status)]; ?>
                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                            <td class="px-6 py-4 font-label-md text-primary"><?= esc($order->order_number) ?></td>
                            <td class="px-6 py-4 text-body-sm"><?= date('d M Y', strtotime($order->created_at)) ?></td>
                            <td class="px-6 py-4 text-body-sm font-medium"><?= $order->getFormattedTotal() ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 <?= $badge[0] ?> <?= $badge[1] ?> text-[11px] font-bold rounded uppercase"><?= $badge[2] ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="/orders/<?= $order->id ?>" class="text-primary hover:underline font-label-sm">Detail</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Credit Info -->
        <div class="lg:col-span-4 bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <h3 class="text-headline-sm font-headline-sm mb-4">Informasi Kredit</h3>
            <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle mb-4">
                <span class="text-label-sm text-secondary uppercase tracking-wider">Limit Kredit Tersedia</span>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-headline-md font-bold text-primary"><?= $creditAvailable ?></span>
                    <span class="text-body-sm text-secondary">/ <?= $creditLimit ?></span>
                </div>
                <div class="w-full bg-outline-variant h-2 rounded-full mt-3 overflow-hidden">
                    <div class="bg-primary h-full w-[<?= $creditPercentage ?>%]"></div>
                </div>
            </div>
            <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle mb-4">
                <span class="text-label-sm text-secondary uppercase tracking-wider">Tagihan Berjalan</span>
                <div class="mt-2">
                    <span class="text-headline-md font-bold text-error"><?= $runningBill ?></span>
                </div>
                <p class="mt-2 text-body-sm text-secondary flex items-center gap-1">
                    <?= svg_icon('schedule', "icon text-[16px]") ?>
                    Jatuh tempo: <?= $dueDate ?>
                </p>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-border-subtle">
                <div>
                    <span class="block text-label-sm text-secondary">Term of Payment</span>
                    <span class="text-body-md font-bold">Net 30 Days</span>
                </div>
                <a href="/dashboard/credit-detail" class="text-primary font-label-md text-label-md flex items-center gap-1 hover:underline">
                    Rincian <?= svg_icon('arrow_forward', "icon") ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Documents -->
    <div class="pb-stack-lg">
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <h3 class="text-headline-sm font-headline-sm mb-6">Dokumen</h3>
            <div class="space-y-4">
                <a href="/po/template-download" target="_blank" class="block p-4 border border-border-subtle rounded-lg hover:border-primary group transition-all cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-primary/5 text-primary rounded">
                                <?= svg_icon('description', "icon") ?>
                            </div>
                            <div>
                                <p class="text-body-sm font-bold">Template PO</p>
                                <p class="text-[11px] text-secondary">PDF - Template kosong</p>
                            </div>
                        </div>
                        <?= svg_icon('open_in_new', "icon text-secondary group-hover:text-primary transition-colors") ?>
                    </div>
                </a>
                <?php if (!empty($recentOrders)): ?>
                <?php $lastOrder = $recentOrders[0]; ?>
                <div class="p-4 border border-border-subtle rounded-lg hover:border-primary group transition-all cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-primary/5 text-primary rounded">
                                <?= svg_icon('receipt_long', "icon") ?>
                            </div>
                            <div>
                                <p class="text-body-sm font-bold">Invoice Terakhir</p>
                                <p class="text-[11px] text-secondary"><?= esc($lastOrder->order_number) ?></p>
                            </div>
                        </div>
                        <a href="/orders/<?= $lastOrder->id ?>" class="text-secondary group-hover:text-primary transition-colors"><?= svg_icon('visibility', 'icon') ?></a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <a href="/po" class="w-full mt-6 py-2 text-center text-label-md font-label-md text-primary border border-primary/20 rounded hover:bg-primary/5 transition-colors block">
                Lihat Semua Dokumen
            </a>
        </div>
    </div>

    <!-- CTA Banner -->
    <div class="bg-primary-container p-stack-md rounded-xl flex items-center justify-between text-on-primary">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center">
                <?= svg_icon('support_agent', "icon text-[32px]") ?>
            </div>
            <div>
                <h4 class="text-headline-sm font-headline-sm">Butuh penawaran harga khusus?</h4>
                <p class="text-body-sm text-on-primary-container">Tim kami siap membantu kalkulasi kebutuhan industrial Anda.</p>
            </div>
        </div>
        <a href="/products" class="px-6 py-3 bg-white text-primary font-bold rounded-lg hover:bg-opacity-90 transition-all">Hubungi Sales</a>
    </div>
</div>
<?= $this->endSection() ?>
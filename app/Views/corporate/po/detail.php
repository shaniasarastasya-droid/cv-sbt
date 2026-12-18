<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <header>
            <h2 class="text-headline-md font-headline-md text-primary">PO #<?= esc($po->po_number ?? $order->order_number) ?></h2>
            <p class="text-body-md font-body-md text-secondary">Detail Purchase Order</p>
        </header>
        <a href="/po" class="flex items-center gap-2 px-4 py-2 border border-border-subtle rounded-lg text-label-md hover:bg-surface-container-low transition-colors">
            <?= svg_icon('arrow_back', "icon text-[18px]") ?>
            Kembali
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <!-- Main Content -->
        <div class="lg:col-span-8 space-y-gutter">
            <!-- Items Table -->
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl overflow-hidden card-shadow">
                <div class="p-stack-md border-b border-border-subtle">
                    <h3 class="text-headline-sm font-headline-sm">Item Pesanan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-surface-container-low text-label-sm font-bold text-secondary uppercase">
                            <tr>
                                <th class="px-6 py-4">Produk</th>
                                <th class="px-6 py-4 text-right">Harga</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle">
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="text-body-sm font-medium"><?= esc($item->product_name ?? $item->product_code) ?></p>
                                </td>
                                <td class="px-6 py-4 text-right text-body-sm">Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
                                <td class="px-6 py-4 text-center text-body-sm"><?= $item->quantity ?></td>
                                <td class="px-6 py-4 text-right text-body-sm font-bold">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="border-t border-border-subtle bg-surface-container-low">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right font-bold text-on-surface">Total</td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-headline-sm font-bold text-primary"><?= $order->getFormattedTotal() ?></span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Notes -->
            <?php if ($order->notes): ?>
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle">
                    <h3 class="text-headline-sm font-headline-sm">Catatan</h3>
                </div>
                <div class="p-stack-md">
                    <p class="text-body-sm text-on-surface"><?= nl2br(esc($order->notes)) ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Status History -->
            <?php if (!empty($logs)): ?>
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle flex items-center justify-between">
                    <h3 class="text-headline-sm font-headline-sm">Riwayat Status</h3>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-status-completed rounded-full animate-pulse"></span>
                        <span class="text-label-sm text-secondary">Real-time</span>
                    </div>
                </div>
                <div class="p-stack-md">
                    <div class="relative">
                        <div class="absolute left-[18px] top-0 bottom-0 w-0.5 bg-border-subtle"></div>
                        <?php foreach ($logs as $log): ?>
                        <?php
                        $rawTs = $log->created_at ?? '';
                        if (empty($rawTs) || $rawTs === '0000-00-00 00:00:00') {
                            $logTimestamp = strtotime($order->created_at);
                        } else {
                            $logTimestamp = strtotime($rawTs);
                        }
                        if (!$logTimestamp) {
                            $logTimestamp = time();
                        }
                        $logDate = date('d M Y', $logTimestamp);
                        $logTime = date('H:i', $logTimestamp) . ' WIB';
                        $logJs = date('Y-m-d\TH:i:s', $logTimestamp);
                        ?>
                        <div class="relative flex items-start gap-4 pb-6 last:pb-0">
                            <div class="w-9 h-9 rounded-full bg-status-completed flex items-center justify-center z-10">
                                <?= svg_icon('check', "icon text-on-primary text-[18px]") ?>
                            </div>
                            <div class="flex-1 pt-1">
                                <p class="text-body-md font-bold text-on-surface">
                                    <?= $log->old_status ? ucwords(str_replace('_', ' ', $log->old_status)) . ' → ' : '' ?><?= ucwords(str_replace('_', ' ', $log->new_status)) ?>
                                </p>
                                <div class="flex items-center gap-3 mt-1">
                                    <span class="text-body-sm text-secondary" data-timestamp="<?= $logJs ?>" data-relative></span>
                                    <span class="text-body-sm text-secondary">•</span>
                                    <span class="text-body-sm text-secondary"><?= $logDate ?>, <?= $logTime ?></span>
                                </div>
                                <?php if ($log->notes): ?>
                                <p class="text-body-sm text-secondary mt-1"><?= esc($log->notes) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-4 space-y-gutter">
            <!-- PO Status -->
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle">
                    <h3 class="text-headline-sm font-headline-sm">Status PO</h3>
                </div>
                <div class="p-stack-md">
                    <?php
                    $poStatus = $po->status ?? 'draft';
                    $poBadge = match($poStatus) {
                        'received' => ['bg-status-completed/10', 'text-status-completed', 'Diterima'],
                        'rejected' => ['bg-status-cancelled/10', 'text-status-cancelled', 'Ditolak'],
                        'submitted' => ['bg-status-processing/10', 'text-status-processing', 'Dikirim'],
                        default => ['bg-status-pending/10', 'text-status-pending', ucfirst($poStatus)],
                    };
                    ?>
                    <span class="inline-block px-4 py-2 <?= $poBadge[0] ?> <?= $poBadge[1] ?> text-label-md font-bold rounded-lg"><?= $poBadge[2] ?></span>
                </div>
            </div>

            <!-- Order Status -->
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle">
                    <h3 class="text-headline-sm font-headline-sm">Status Pesanan</h3>
                </div>
                <div class="p-stack-md">
                    <?php
                    $orderBadge = match($order->status) {
                        'pending' => ['bg-status-pending/10', 'text-status-pending', 'Menunggu Verifikasi'],
                        'verified' => ['bg-status-processing/10', 'text-status-processing', 'Terverifikasi'],
                        'processing' => ['bg-status-processing/10', 'text-status-processing', 'Diproses'],
                        'ready_to_ship' => ['bg-status-shipped/10', 'text-status-shipped', 'Siap Dikirim'],
                        'shipped' => ['bg-status-shipped/10', 'text-status-shipped', 'Dikirim'],
                        'completed' => ['bg-status-completed/10', 'text-status-completed', 'Selesai'],
                        'cancelled' => ['bg-status-cancelled/10', 'text-status-cancelled', 'Dibatalkan'],
                        default => ['bg-gray-100', 'text-gray-600', ucfirst($order->status)],
                    };
                    ?>
                    <span class="inline-block px-4 py-2 <?= $orderBadge[0] ?> <?= $orderBadge[1] ?> text-label-md font-bold rounded-lg"><?= $orderBadge[2] ?></span>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle">
                    <h3 class="text-headline-sm font-headline-sm">Alamat Pengiriman</h3>
                </div>
                <div class="p-stack-md">
                    <p class="text-body-sm text-on-surface"><?= nl2br(esc($order->shipping_address ?? '-')) ?></p>
                </div>
            </div>

            <!-- Payment Info -->
            <?php if ($payment): ?>
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle">
                    <h3 class="text-headline-sm font-headline-sm">Pembayaran</h3>
                </div>
                <div class="p-stack-md space-y-3">
                    <div>
                        <span class="text-label-sm text-secondary uppercase tracking-wider">Metode</span>
                        <p class="text-body-sm font-medium mt-1"><?= ucwords(str_replace('_', ' ', $payment->payment_method)) ?></p>
                    </div>
                    <div>
                        <span class="text-label-sm text-secondary uppercase tracking-wider">Status</span>
                        <div class="mt-1">
                            <?php
                            $payBadge = match($payment->status) {
                                'verified' => ['bg-status-completed/10', 'text-status-completed', 'Terverifikasi'],
                                'rejected' => ['bg-status-cancelled/10', 'text-status-cancelled', 'Ditolak'],
                                default => ['bg-status-pending/10', 'text-status-pending', 'Menunggu'],
                            };
                            ?>
                            <span class="inline-block px-3 py-1 <?= $payBadge[0] ?> <?= $payBadge[1] ?> text-[11px] font-bold rounded uppercase"><?= $payBadge[2] ?></span>
                        </div>
                    </div>
                    <div>
                        <span class="text-label-sm text-secondary uppercase tracking-wider">Jumlah</span>
                        <p class="text-headline-sm font-bold text-primary mt-1">Rp <?= number_format($payment->amount_paid, 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>
            <?php elseif ($order->status === 'verified' && $order->due_date): ?>
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle">
                    <h3 class="text-headline-sm font-headline-sm">Pembayaran</h3>
                </div>
                <div class="p-stack-md">
                    <p class="text-body-sm text-secondary">Belum dibayar.</p>
                    <p class="text-body-sm text-secondary">Jatuh tempo: <?= date('d/m/Y', strtotime($order->due_date)) ?></p>
                    <a href="/orders/<?= $order->id ?>/payment" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all mt-3">
                        <?= svg_icon('credit_card', "icon text-[18px]") ?>
                        Bayar Sekarang
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Actions -->
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle">
                    <h3 class="text-headline-sm font-headline-sm">Aksi</h3>
                </div>
                <div class="p-stack-md space-y-3">
                    <a href="/po/cetak/<?= $order->id ?>" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 border border-status-processing text-status-processing rounded-lg font-label-md hover:bg-status-processing/5 transition-colors" target="_blank">
                        <?= svg_icon('print', "icon text-[18px]") ?>
                        Cetak PO
                    </a>
                    <?php if ($order->status === 'pending'): ?>
                    <a href="/po/edit/<?= $order->id ?>" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
                        <?= svg_icon('edit', "icon text-[18px]") ?>
                        Edit PO
                    </a>
                    <form action="/po/cancel/<?= $order->id ?>" method="post" onsubmit="return confirm('Yakin ingin membatalkan Purchase Order ini? Setelah dibatalkan, PO tidak dapat diproses kembali.')">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-status-cancelled text-on-error rounded-lg font-label-md hover:opacity-90 transition-all">
                            <?= svg_icon('close', "icon text-[18px]") ?>
                            Batalkan PO
                        </button>
                    </form>
                    <?php endif; ?>
                    <?php if ($order->status === 'completed'): ?>
                    <form action="/po/repeat/<?= $order->id ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-status-completed text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
                            <?= svg_icon('refresh', "icon text-[18px]") ?>
                            Buat PO Lagi
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function formatRelativeTime(timestamp) {
    const now = new Date();
    const then = new Date(timestamp);
    if (isNaN(then.getTime())) return '-';
    
    const diffMs = now - then;
    const diffSec = Math.floor(diffMs / 1000);
    const diffMin = Math.floor(diffSec / 60);
    const diffHour = Math.floor(diffMin / 60);
    const diffDay = Math.floor(diffHour / 24);

    if (diffSec < 0) return 'Baru saja';
    if (diffSec < 10) return 'Baru saja';
    if (diffSec < 60) return diffSec + ' detik yang lalu';
    if (diffMin < 60) return diffMin + ' menit yang lalu';
    if (diffHour < 24) return diffHour + ' jam yang lalu';
    if (diffDay < 7) return diffDay + ' hari yang lalu';

    const options = { day: 'numeric', month: 'short', year: 'numeric' };
    return then.toLocaleDateString('id-ID', options);
}

function updateRelativeTimestamps() {
    document.querySelectorAll('[data-relative]').forEach(el => {
        const ts = el.getAttribute('data-timestamp');
        if (ts) {
            el.textContent = formatRelativeTime(ts);
        }
    });
}

updateRelativeTimestamps();
setInterval(updateRelativeTimestamps, 1000);
</script>
<?= $this->endSection() ?>
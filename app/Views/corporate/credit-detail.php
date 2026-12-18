<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <header>
            <h2 class="text-headline-md font-headline-md text-primary">Rincian Kredit</h2>
            <p class="text-body-md font-body-md text-secondary">Informasi limit kredit dan tagihan perusahaan</p>
        </header>
        <a href="/dashboard" class="flex items-center gap-2 px-4 py-2 border border-border-subtle rounded-lg text-label-md hover:bg-surface-container-low transition-colors">
            <?= svg_icon('arrow_back', "icon text-[18px]") ?>
            Kembali
        </a>
    </div>

    <!-- Credit Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <!-- Credit Limit -->
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-label-sm text-secondary uppercase tracking-wider">Limit Kredit</span>
                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                    <?= svg_icon('account_balance', "icon text-primary") ?>
                </div>
            </div>
            <div class="text-headline-md font-bold text-on-surface"><?= $creditLimit ?></div>
            <p class="text-body-sm text-secondary mt-1">Maksimum total kredit</p>
        </div>

        <!-- Credit Used -->
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-label-sm text-secondary uppercase tracking-wider">Kredit Digunakan</span>
                <div class="w-10 h-10 bg-status-processing/10 rounded-lg flex items-center justify-center">
                    <?= svg_icon('trending_up', "icon text-status-processing") ?>
                </div>
            </div>
            <div class="text-headline-md font-bold text-on-surface"><?= $creditUsed ?></div>
            <p class="text-body-sm text-secondary mt-1">Sedang berjalan</p>
        </div>

        <!-- Credit Available -->
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-label-sm text-secondary uppercase tracking-wider">Tersedia</span>
                <div class="w-10 h-10 bg-status-verified/10 rounded-lg flex items-center justify-center">
                    <?= svg_icon('verified', "icon text-status-verified") ?>
                </div>
            </div>
            <div class="text-headline-md font-bold text-primary"><?= $creditAvailable ?></div>
            <p class="text-body-sm text-secondary mt-1">Sisa kredit tersedia</p>
        </div>
    </div>

    <!-- Credit Usage Bar -->
    <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-headline-sm font-headline-sm">Penggunaan Kredit</h3>
            <span class="text-label-sm text-secondary"><?= $creditPercentage ?>%</span>
        </div>
        <div class="w-full bg-outline-variant h-3 rounded-full overflow-hidden">
            <div class="bg-primary h-full rounded-full transition-all" style="width: <?= $creditPercentage ?>%"></div>
        </div>
        <div class="flex justify-between mt-2">
            <span class="text-body-sm text-secondary">Digunakan: <?= $creditUsed ?></span>
            <span class="text-body-sm text-secondary">Tersedia: <?= $creditAvailable ?></span>
        </div>
    </div>

    <!-- Payment Terms & Bills -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
        <!-- Payment Terms -->
        <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
            <div class="p-stack-md border-b border-border-subtle">
                <h3 class="text-headline-sm font-headline-sm">Term of Payment</h3>
            </div>
            <div class="p-stack-md space-y-4">
                <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                            <?= svg_icon('schedule', "icon text-primary") ?>
                        </div>
                        <div>
                            <p class="text-body-sm font-bold text-on-surface">Net 30 Days</p>
                            <p class="text-body-sm text-secondary">Jatuh tempo 30 hari dari tanggal invoice</p>
                        </div>
                    </div>
                    <div class="border-t border-border-subtle pt-3">
                        <p class="text-body-sm text-secondary">
                            Pembayaran harus dilakukan dalam jangka waktu <strong class="text-on-surface">30 hari kalender</strong> sejak tanggal invoice diterbitkan.
                        </p>
                    </div>
                </div>

                <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-status-pending/10 rounded-lg flex items-center justify-center">
                            <?= svg_icon('payments', "icon text-status-pending") ?>
                        </div>
                        <div>
                            <p class="text-body-sm font-bold text-on-surface">Tagihan Berjalan</p>
                            <p class="text-body-sm text-secondary">Jatuh tempo: <?= $dueDate ?></p>
                        </div>
                    </div>
                    <div class="border-t border-border-subtle pt-3">
                        <p class="text-headline-sm font-bold text-primary"><?= $runningBill ?></p>
                        <p class="text-body-sm text-secondary mt-1">Total tagihan yang belum dibayar</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Instructions -->
        <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
            <div class="p-stack-md border-b border-border-subtle">
                <h3 class="text-headline-sm font-headline-sm">Cara Pembayaran</h3>
            </div>
            <div class="p-stack-md space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-label-sm font-bold text-primary">1</span>
                    </div>
                    <div>
                        <p class="text-body-sm font-bold text-on-surface">Transfer Bank</p>
                        <p class="text-body-sm text-secondary">Transfer ke rekening CV SBT Industrial yang tertera pada invoice</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-label-sm font-bold text-primary">2</span>
                    </div>
                    <div>
                        <p class="text-body-sm font-bold text-on-surface">Upload Bukti Bayar</p>
                        <p class="text-body-sm text-secondary">Unggah bukti transfer melalui halaman pesanan Anda</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-label-sm font-bold text-primary">3</span>
                    </div>
                    <div>
                        <p class="text-body-sm font-bold text-on-surface">Verifikasi</p>
                        <p class="text-body-sm text-secondary">Tim kami akan memverifikasi pembayaran dalam 1x24 jam</p>
                    </div>
                </div>

                <div class="border-t border-border-subtle pt-4 mt-4">
                    <div class="p-4 bg-primary/5 rounded-lg border border-primary/20">
                        <div class="flex items-center gap-2 mb-2">
                            <?= svg_icon('info', "icon text-primary text-[18px]") ?>
                            <p class="text-body-sm font-bold text-primary">Informasi Penting</p>
                        </div>
                        <ul class="text-body-sm text-secondary space-y-1 list-disc list-inside">
                            <li>Pembayaran melewati jatuh tempo dapat dikenakan denda keterlambatan</li>
                            <li>Kredit akan dibekukan sementara jika melebihi limit</li>
                            <li>Hubungi bagian finance untuk perpanjangan jatuh tempo</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Unpaid Orders -->
    <?php if (!empty($unpaidOrders)): ?>
    <div class="bg-surface-container-lowest border border-border-subtle rounded-xl overflow-hidden card-shadow">
        <div class="p-stack-md border-b border-border-subtle">
            <h3 class="text-headline-sm font-headline-sm">Tagihan Belum Dibayar</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-label-sm font-bold text-secondary uppercase">
                    <tr>
                        <th class="px-6 py-4">Nomor Pesanan</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Jatuh Tempo</th>
                        <th class="px-6 py-4 text-right">Total</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    <?php foreach ($unpaidOrders as $order): ?>
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="px-6 py-4 font-label-md text-primary"><?= esc($order->order_number) ?></td>
                        <td class="px-6 py-4 text-body-sm"><?= date('d M Y', strtotime($order->created_at)) ?></td>
                        <td class="px-6 py-4 text-body-sm"><?= $order->due_date ? date('d M Y', strtotime($order->due_date)) : '-' ?></td>
                        <td class="px-6 py-4 text-right text-body-sm font-bold"><?= $order->getFormattedTotal() ?></td>
                        <td class="px-6 py-4 text-center">
                            <?php
                            $badge = match($order->status) {
                                'pending' => ['bg-status-pending/10', 'text-status-pending', 'MENUNGGU'],
                                'verified' => ['bg-status-processing/10', 'text-status-processing', 'TERVERIFIKASI'],
                                default => ['bg-gray-100', 'text-gray-600', strtoupper($order->status)],
                            };
                            ?>
                            <span class="px-3 py-1 <?= $badge[0] ?> <?= $badge[1] ?> text-[11px] font-bold rounded uppercase"><?= $badge[2] ?></span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="/orders/<?= $order->id ?>" class="text-primary hover:underline font-label-sm">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Paid Orders -->
    <?php if (!empty($paidOrders)): ?>
    <div class="bg-surface-container-lowest border border-border-subtle rounded-xl overflow-hidden card-shadow">
        <div class="p-stack-md border-b border-border-subtle">
            <h3 class="text-headline-sm font-headline-sm">Riwayat Pembayaran Terakhir</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-label-sm font-bold text-secondary uppercase">
                    <tr>
                        <th class="px-6 py-4">Nomor Pesanan</th>
                        <th class="px-6 py-4">Tanggal Selesai</th>
                        <th class="px-6 py-4 text-right">Total</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    <?php foreach ($paidOrders as $order): ?>
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="px-6 py-4 font-label-md text-primary"><?= esc($order->order_number) ?></td>
                        <td class="px-6 py-4 text-body-sm"><?= date('d M Y', strtotime($order->updated_at)) ?></td>
                        <td class="px-6 py-4 text-right text-body-sm font-bold"><?= $order->getFormattedTotal() ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 bg-status-completed/10 text-status-completed text-[11px] font-bold rounded uppercase">SELESAI</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="/orders/<?= $order->id ?>" class="text-primary hover:underline font-label-sm">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Contact Support -->
    <div class="bg-primary-container p-stack-md rounded-xl flex items-center justify-between text-on-primary">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center">
                <?= svg_icon('support_agent', "icon text-[32px]") ?>
            </div>
            <div>
                <h4 class="text-headline-sm font-headline-sm">Butuh bantuan terkait kredit?</h4>
                <p class="text-body-sm text-on-primary-container">Hubungi tim finance kami untuk pertanyaan tentang limit kredit atau perpanjangan jatuh tempo.</p>
            </div>
        </div>
        <a href="/products" class="px-6 py-3 bg-white text-primary font-bold rounded-lg hover:bg-opacity-90 transition-all">Hubungi Finance</a>
    </div>
</div>
<?= $this->endSection() ?>

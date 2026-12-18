<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <header>
            <h2 class="text-headline-md font-headline-md text-primary">Manajemen Pelanggan</h2>
            <p class="text-body-md font-body-md text-secondary">Kelola semua akun pelanggan</p>
        </header>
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

    <!-- Search & Filter -->
    <div class="bg-surface-container-lowest border border-border-subtle p-stack-md rounded-xl card-shadow">
        <form action="/admin/customers" method="get" class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
            <div class="flex-1">
                <input type="text" name="keyword" value="<?= esc($filters['keyword'] ?? '') ?>" placeholder="Cari nama atau email..."
                    class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
            </div>
            <div class="relative">
                <select name="user_type" class="w-full min-w-[160px] px-4 py-2.5 pr-8 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">Semua Tipe</option>
                    <option value="individual" <?= ($filters['user_type'] ?? '') === 'individual' ? 'selected' : '' ?>>Individu</option>
                    <option value="corporate" <?= ($filters['user_type'] ?? '') === 'corporate' ? 'selected' : '' ?>>Perusahaan</option>
                </select>
                <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-outline" width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M7 10l5 5 5-5z"/></svg>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
                    Cari
                </button>
                <a href="/admin/customers" class="px-5 py-2.5 border border-border-subtle rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Stats -->
    <?php
    $totalCustomers = count($customers);
    $individualCount = 0;
    $corporateCount = 0;
    $activeCount = 0;
    foreach ($customers as $c) {
        if ($c->user_type === 'individual') $individualCount++;
        if ($c->user_type === 'corporate') $corporateCount++;
        if ($c->status === 'active') $activeCount++;
    }
    ?>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter">
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-sm rounded-xl card-shadow">
            <span class="text-label-sm text-secondary uppercase tracking-wider">Total</span>
            <div class="text-headline-md font-bold text-on-surface mt-1"><?= $totalCustomers ?></div>
        </div>
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-sm rounded-xl card-shadow">
            <span class="text-label-sm text-status-verified uppercase tracking-wider">Aktif</span>
            <div class="text-headline-md font-bold text-status-verified mt-1"><?= $activeCount ?></div>
        </div>
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-sm rounded-xl card-shadow">
            <span class="text-label-sm text-status-processing uppercase tracking-wider">Individu</span>
            <div class="text-headline-md font-bold text-status-processing mt-1"><?= $individualCount ?></div>
        </div>
        <div class="bg-surface-container-lowest border border-border-subtle p-stack-sm rounded-xl card-shadow">
            <span class="text-label-sm text-primary uppercase tracking-wider">Perusahaan</span>
            <div class="text-headline-md font-bold text-primary mt-1"><?= $corporateCount ?></div>
        </div>
    </div>

    <!-- Customer Table -->
    <div class="bg-surface-container-lowest border border-border-subtle rounded-xl overflow-hidden card-shadow">
        <div class="p-stack-md border-b border-border-subtle">
            <h3 class="text-headline-sm font-headline-sm">Daftar Pelanggan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-label-sm font-bold text-secondary uppercase">
                    <tr>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Tipe</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Bergabung</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    <?php if (empty($customers)): ?>
                    <tr>
                        <td class="px-6 py-12 text-center text-on-surface-variant" colspan="6">
                            <?= svg_icon('inbox', "icon text-[40px] block mb-2 opacity-30") ?>
                            Tidak ada pelanggan ditemukan.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($customers as $c): ?>
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-primary-container flex items-center justify-center text-on-primary text-label-sm font-bold flex-shrink-0">
                                    <?= strtoupper(substr($c->full_name, 0, 2)) ?>
                                </div>
                                <span class="text-body-sm font-medium text-on-surface"><?= esc($c->full_name) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-body-sm text-on-surface-variant"><?= esc($c->email) ?></td>
                        <td class="px-6 py-4">
                            <?php
                            $typeBadge = match($c->user_type) {
                                'individual' => ['bg-status-processing/10', 'text-status-processing', 'INDIVIDU'],
                                'corporate'  => ['bg-primary/10', 'text-primary', 'PERUSAHAAN'],
                                default      => ['bg-gray-100', 'text-gray-600', strtoupper($c->user_type)],
                            };
                            ?>
                            <span class="px-3 py-1 <?= $typeBadge[0] ?> <?= $typeBadge[1] ?> text-[11px] font-bold rounded uppercase"><?= $typeBadge[2] ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                            $statusBadge = match($c->status) {
                                'active'   => ['bg-status-completed/10', 'text-status-completed', 'AKTIF'],
                                'inactive' => ['bg-status-cancelled/10', 'text-status-cancelled', 'NONAKTIF'],
                                default    => ['bg-gray-100', 'text-gray-600', strtoupper($c->status)],
                            };
                            ?>
                            <span class="px-3 py-1 <?= $statusBadge[0] ?> <?= $statusBadge[1] ?> text-[11px] font-bold rounded uppercase"><?= $statusBadge[2] ?></span>
                        </td>
                        <td class="px-6 py-4 text-body-sm text-on-surface-variant"><?= $c->created_at ? date('d M Y', strtotime($c->created_at)) : '-' ?></td>
                        <td class="px-6 py-4 text-right">
                            <a href="/admin/customers/<?= $c->id ?>" class="text-primary hover:underline font-label-sm">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

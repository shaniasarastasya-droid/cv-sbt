<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <header>
        <h2 class="text-headline-md font-headline-md text-primary">Profil Admin</h2>
        <p class="text-body-md font-body-md text-secondary">Kelola informasi akun dan keamanan Anda</p>
    </header>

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
        <!-- Profile Card -->
        <div class="lg:col-span-4">
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md text-center">
                    <div class="w-20 h-20 rounded-full bg-primary-container flex items-center justify-center text-on-primary text-headline-md font-bold mx-auto">
                        <?= strtoupper(substr($admin->full_name ?? 'A', 0, 2)) ?>
                    </div>
                    <h3 class="text-headline-sm font-headline-sm text-on-surface"><?= esc($admin->full_name ?? 'Admin') ?></h3>
                    <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Administrator</p>
                </div>
                <div class="p-stack-md border-t border-border-subtle space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Status Akun</span>
                        <span class="px-3 py-1 bg-status-completed/10 text-status-completed text-label-sm font-bold rounded">Aktif</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Email</span>
                        <span class="text-body-sm text-on-surface"><?= esc($admin->email ?? '-') ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Telepon</span>
                        <span class="text-body-sm text-on-surface"><?= esc($admin->phone_number ?? '-') ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Info & Security -->
        <div class="lg:col-span-8 space-y-gutter">
            <!-- Account Info -->
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle flex items-center gap-2">
                    <?= svg_icon('badge', "icon text-primary") ?>
                    <h3 class="text-headline-sm font-headline-sm">Informasi Akun</h3>
                </div>
                <div class="p-stack-md space-y-0">
                    <div class="flex justify-between py-stack-sm px-4 -mx-4 bg-surface-container-low/50 rounded-lg">
                        <span class="text-label-md text-on-surface-variant">Nama Lengkap</span>
                        <span class="text-body-md font-semibold text-on-surface"><?= esc($admin->full_name ?? '-') ?></span>
                    </div>
                    <div class="flex justify-between py-stack-sm px-4 -mx-4">
                        <span class="text-label-md text-on-surface-variant">Email</span>
                        <span class="text-body-md text-on-surface"><?= esc($admin->email ?? '-') ?></span>
                    </div>
                    <div class="flex justify-between py-stack-sm px-4 -mx-4 bg-surface-container-low/50 rounded-lg">
                        <span class="text-label-md text-on-surface-variant">No. Telepon</span>
                        <span class="text-body-md text-on-surface"><?= esc($admin->phone_number ?? '-') ?></span>
                    </div>
                    <div class="flex justify-between py-stack-sm px-4 -mx-4">
                        <span class="text-label-md text-on-surface-variant">Tipe Akun</span>
                        <span class="text-body-md font-semibold text-primary uppercase"><?= esc($admin->user_type ?? '-') ?></span>
                    </div>
                </div>
            </div>

            <!-- Change Password -->
            <form action="/admin/profile/change-password" method="post">
                <?= csrf_field() ?>
                <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                    <div class="p-stack-md border-b border-border-subtle flex items-center gap-2">
                        <?= svg_icon('security', "icon text-primary") ?>
                        <h3 class="text-headline-sm font-headline-sm">Ubah Password</h3>
                    </div>
                    <div class="p-stack-md space-y-4">
                        <div>
                            <label class="block text-label-md text-on-surface-variant mb-1">Password Lama <span class="text-status-cancelled">*</span></label>
                            <input type="password" name="current_password" required
                                class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                placeholder="Masukkan password lama Anda">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-label-md text-on-surface-variant mb-1">Password Baru <span class="text-status-cancelled">*</span></label>
                                <input type="password" name="new_password" required minlength="6"
                                    class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="Minimal 6 karakter">
                            </div>
                            <div>
                                <label class="block text-label-md text-on-surface-variant mb-1">Konfirmasi Password Baru <span class="text-status-cancelled">*</span></label>
                                <input type="password" name="confirm_password" required minlength="6"
                                    class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="Ulangi password baru">
                            </div>
                        </div>
                        <div class="p-4 bg-primary/5 rounded-lg border border-primary/20">
                            <div class="flex items-center gap-2 mb-2">
                                <?= svg_icon('info', "icon text-primary text-[18px]") ?>
                                <p class="text-body-sm font-bold text-primary">Tips Keamanan</p>
                            </div>
                            <ul class="text-body-sm text-secondary space-y-1 list-disc list-inside">
                                <li>Gunakan kombinasi huruf, angka, dan simbol</li>
                                <li>Minimal 6 karakter</li>
                                <li>Jangan gunakan password yang sama dengan akun lain</li>
                            </ul>
                        </div>
                    </div>
                    <div class="p-stack-md border-t border-border-subtle">
                        <button type="submit" class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
                            Ubah Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

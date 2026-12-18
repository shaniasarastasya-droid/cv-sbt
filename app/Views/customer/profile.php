<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <header>
        <h2 class="text-headline-md font-headline-md text-primary">Profil Saya</h2>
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
                        <?= strtoupper(substr($user->full_name ?? 'U', 0, 2)) ?>
                    </div>
                    <h3 class="text-headline-sm font-headline-sm text-on-surface"><?= esc($user->full_name) ?></h3>
                    <p class="text-label-sm text-on-surface-variant uppercase tracking-wider"><?= ucfirst($user->user_type) ?></p>
                </div>
                <div class="p-stack-md border-t border-border-subtle">
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Status Akun</span>
                        <?php
                        $statusBadge = match($user->status) {
                            'active' => ['bg-status-verified/10', 'text-status-verified', 'Aktif'],
                            'inactive' => ['bg-status-cancelled/10', 'text-status-cancelled', 'Nonaktif'],
                            default => ['bg-gray-100', 'text-gray-600', ucfirst($user->status)],
                        };
                        ?>
                        <span class="px-2 py-1 <?= $statusBadge[0] ?> <?= $statusBadge[1] ?> rounded text-label-sm font-bold uppercase"><?= $statusBadge[2] ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Terdaftar</span>
                        <span class="text-body-sm text-on-surface"><?= $user->created_at ? date('d M Y', strtotime($user->created_at)) : '-' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile & Password -->
        <div class="lg:col-span-8 space-y-gutter">
            <!-- Edit Profile Form -->
            <form action="/profile/update" method="post">
                <?= csrf_field() ?>
                <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                    <div class="p-stack-md border-b border-border-subtle flex items-center gap-2">
                        <?= svg_icon('badge', "icon text-primary") ?>
                        <h3 class="text-headline-sm font-headline-sm">Informasi Akun</h3>
                    </div>
                    <div class="p-stack-md space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-label-md text-on-surface-variant mb-1">Nama Lengkap <span class="text-status-cancelled">*</span></label>
                                <input type="text" name="full_name" value="<?= esc($user->full_name) ?>" required
                                    class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-label-md text-on-surface-variant mb-1">Email <span class="text-status-cancelled">*</span></label>
                                <input type="email" name="email" value="<?= esc($user->email) ?>" required
                                    class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                        </div>
                        <div>
                            <label class="block text-label-md text-on-surface-variant mb-1">No. Telepon</label>
                            <input type="text" name="phone_number" value="<?= esc($user->phone_number ?? '') ?>"
                                class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>

                        <!-- Type-specific profile fields -->
                        <?php if ($user->user_type === 'individual'): ?>
                            <div>
                                <label class="block text-label-md text-on-surface-variant mb-1">Alamat</label>
                                <textarea name="address" rows="3"
                                    class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?= esc($profile->address ?? '') ?></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-label-md text-on-surface-variant mb-1">Kota</label>
                                    <input type="text" name="city" value="<?= esc($profile->city ?? '') ?>"
                                        class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-label-md text-on-surface-variant mb-1">Kode Pos</label>
                                    <input type="text" name="postal_code" value="<?= esc($profile->postal_code ?? '') ?>"
                                        class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                            </div>
                        <?php elseif ($user->user_type === 'corporate'): ?>
                            <div>
                                <label class="block text-label-md text-on-surface-variant mb-1">Nama Perusahaan <span class="text-status-cancelled">*</span></label>
                                <input type="text" name="company_name" value="<?= esc($profile->company_name ?? '') ?>" required
                                    class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-label-md text-on-surface-variant mb-1">Alamat Perusahaan</label>
                                <textarea name="company_address" rows="3"
                                    class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"><?= esc($profile->company_address ?? '') ?></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-label-md text-on-surface-variant mb-1">Kota</label>
                                    <input type="text" name="city" value="<?= esc($profile->city ?? '') ?>"
                                        class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-label-md text-on-surface-variant mb-1">Kode Pos</label>
                                    <input type="text" name="postal_code" value="<?= esc($profile->postal_code ?? '') ?>"
                                        class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-label-md text-on-surface-variant mb-1">NPWP</label>
                                    <input type="text" name="tax_id" value="<?= esc($profile->tax_id ?? '') ?>"
                                        class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                            </div>
                            <div class="border-t border-border-subtle pt-4">
                                <p class="text-label-sm text-secondary uppercase tracking-wider mb-3">Person In Charge (PIC)</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-label-md text-on-surface-variant mb-1">Nama PIC <span class="text-status-cancelled">*</span></label>
                                        <input type="text" name="pic_name" value="<?= esc($profile->pic_name ?? '') ?>" required
                                            class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-label-md text-on-surface-variant mb-1">Telepon PIC</label>
                                        <input type="text" name="pic_phone" value="<?= esc($profile->pic_phone ?? '') ?>"
                                            class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-label-md text-on-surface-variant mb-1">Email PIC</label>
                                        <input type="email" name="pic_email" value="<?= esc($profile->pic_email ?? '') ?>"
                                            class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-stack-md border-t border-border-subtle">
                        <button type="submit" class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>

            <!-- Change Password Form -->
            <form action="/profile/change-password" method="post">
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

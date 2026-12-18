<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <header>
            <h2 class="text-headline-md font-headline-md text-primary">Detail Pelanggan</h2>
            <p class="text-body-md font-body-md text-secondary"><?= esc($user->full_name) ?></p>
        </header>
        <div class="flex items-center gap-3">
            <a href="/admin/customers/<?= $user->id ?>/edit" class="flex items-center gap-2 px-4 py-2 border border-border-subtle rounded-lg text-label-md hover:bg-surface-container-low transition-colors">
                <?= svg_icon('edit', "icon text-[18px]") ?>
                Edit
            </a>
            <a href="/admin/customers" class="flex items-center gap-2 px-4 py-2 border border-border-subtle rounded-lg text-label-md hover:bg-surface-container-low transition-colors">
                <?= svg_icon('arrow_back', "icon text-[18px]") ?>
                Kembali
            </a>
        </div>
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
        <!-- Account Info -->
        <div class="lg:col-span-4">
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md text-center">
                    <div class="w-20 h-20 rounded-full bg-primary-container flex items-center justify-center text-on-primary text-headline-md font-bold mx-auto">
                        <?= strtoupper(substr($user->full_name, 0, 2)) ?>
                    </div>
                    <h3 class="text-headline-sm font-headline-sm text-on-surface"><?= esc($user->full_name) ?></h3>
                    <p class="text-label-sm text-on-surface-variant"><?= esc($user->email) ?></p>
                </div>
                <div class="p-stack-md border-t border-border-subtle space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Tipe Akun</span>
                        <?php
                        $typeBadge = match($user->user_type) {
                            'individual' => ['bg-status-processing/10', 'text-status-processing', 'Individu'],
                            'corporate'  => ['bg-primary/10', 'text-primary', 'Perusahaan'],
                            default      => ['bg-gray-100', 'text-gray-600', ucfirst($user->user_type)],
                        };
                        ?>
                        <span class="px-3 py-1 <?= $typeBadge[0] ?> <?= $typeBadge[1] ?> text-label-sm font-bold rounded"><?= $typeBadge[2] ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Status</span>
                        <?php
                        $statusBadge = match($user->status) {
                            'active'   => ['bg-status-completed/10', 'text-status-completed', 'Aktif'],
                            'inactive' => ['bg-status-cancelled/10', 'text-status-cancelled', 'Nonaktif'],
                            default    => ['bg-gray-100', 'text-gray-600', ucfirst($user->status)],
                        };
                        ?>
                        <span class="px-3 py-1 <?= $statusBadge[0] ?> <?= $statusBadge[1] ?> text-label-sm font-bold rounded"><?= $statusBadge[2] ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Telepon</span>
                        <span class="text-body-sm text-on-surface"><?= esc($user->phone_number ?? '-') ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-label-sm text-on-surface-variant">Terdaftar</span>
                        <span class="text-body-sm text-on-surface"><?= $user->created_at ? date('d M Y', strtotime($user->created_at)) : '-' ?></span>
                    </div>
                </div>
                <div class="p-stack-md border-t border-border-subtle space-y-3">
                    <form action="/admin/customers/<?= $user->id ?>/toggle-status" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 border <?= $user->status === 'active' ? 'border-status-cancelled text-status-cancelled' : 'border-status-completed text-status-completed' ?> rounded-lg font-label-md hover:bg-surface-container-low transition-colors">
                            <?= svg_icon($user->status === 'active' ? 'block' : 'check_circle', 'icon text-[18px]') ?>
                            <?= $user->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                        </button>
                    </form>
                    <button type="button" onclick="openModal('resetPasswordModal')" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 border border-status-processing text-status-processing rounded-lg font-label-md hover:bg-status-processing/5 transition-colors">
                        <?= svg_icon('key', "icon text-[18px]") ?>
                        Reset Password
                    </button>
                    <button type="button" onclick="openModal('deleteModal')" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-status-cancelled text-on-error rounded-lg font-label-md hover:opacity-90 transition-all">
                        <?= svg_icon('delete', "icon text-[18px]") ?>
                        Hapus Akun
                    </button>
                </div>
            </div>
        </div>

        <!-- Profile Info -->
        <div class="lg:col-span-8 space-y-gutter">
            <?php if ($profile): ?>
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md border-b border-border-subtle flex items-center gap-2">
                    <?= svg_icon('business', "icon text-primary") ?>
                    <h3 class="text-headline-sm font-headline-sm">Profil <?= $user->user_type === 'individual' ? 'Individu' : 'Perusahaan' ?></h3>
                </div>
                <div class="p-stack-md">
                    <?php if ($user->user_type === 'individual'): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                            <span class="text-label-sm text-secondary uppercase tracking-wider">Alamat</span>
                            <p class="text-body-sm font-medium mt-1"><?= nl2br(esc($profile->address ?? '-')) ?></p>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                            <span class="text-label-sm text-secondary uppercase tracking-wider">Kota</span>
                            <p class="text-body-sm font-medium mt-1"><?= esc($profile->city ?? '-') ?></p>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                            <span class="text-label-sm text-secondary uppercase tracking-wider">Kode Pos</span>
                            <p class="text-body-sm font-medium mt-1"><?= esc($profile->postal_code ?? '-') ?></p>
                        </div>
                    </div>
                    <?php elseif ($user->user_type === 'corporate'): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                            <span class="text-label-sm text-secondary uppercase tracking-wider">Perusahaan</span>
                            <p class="text-body-sm font-medium mt-1"><?= esc($profile->company_name) ?></p>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                            <span class="text-label-sm text-secondary uppercase tracking-wider">Kota</span>
                            <p class="text-body-sm font-medium mt-1"><?= esc($profile->city ?? '-') ?></p>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle md:col-span-2">
                            <span class="text-label-sm text-secondary uppercase tracking-wider">Alamat Perusahaan</span>
                            <p class="text-body-sm font-medium mt-1"><?= nl2br(esc($profile->company_address)) ?></p>
                        </div>
                    </div>

                    <div class="border-t border-border-subtle pt-4 mt-4">
                        <p class="text-label-sm text-secondary uppercase tracking-wider mb-3">Person In Charge (PIC)</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                                <span class="text-label-sm text-secondary uppercase tracking-wider">Nama PIC</span>
                                <p class="text-body-sm font-medium mt-1"><?= esc($profile->pic_name) ?></p>
                            </div>
                            <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                                <span class="text-label-sm text-secondary uppercase tracking-wider">Telepon PIC</span>
                                <p class="text-body-sm font-medium mt-1"><?= esc($profile->pic_phone ?? '-') ?></p>
                            </div>
                            <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                                <span class="text-label-sm text-secondary uppercase tracking-wider">Email PIC</span>
                                <p class="text-body-sm font-medium mt-1"><?= esc($profile->pic_email ?? '-') ?></p>
                            </div>
                        </div>
                    </div>

                    <?php if ($profile->tax_id): ?>
                    <div class="p-4 bg-surface-container-low rounded-lg border border-border-subtle">
                        <span class="text-label-sm text-secondary uppercase tracking-wider">NPWP</span>
                        <p class="text-body-sm font-medium mt-1"><?= esc($profile->tax_id) ?></p>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                <div class="p-stack-md text-center">
                    <?= svg_icon('person_off', "icon text-outline text-[48px] block mb-2") ?>
                    <p class="text-body-sm text-secondary">Profil belum tersedia.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div id="resetPasswordModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('resetPasswordModal')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-surface-container-lowest rounded-xl border border-border-subtle shadow-lg">
        <form action="/admin/customers/<?= $user->id ?>/reset-password" method="post">
            <?= csrf_field() ?>
            <div class="p-stack-md border-b border-border-subtle">
                <div class="flex items-center justify-between">
                    <h3 class="text-headline-sm font-headline-sm">Reset Password</h3>
                    <button type="button" onclick="closeModal('resetPasswordModal')" class="p-1 hover:bg-surface-container-low rounded-lg transition-colors">
                        <?= svg_icon('close', "icon") ?>
                    </button>
                </div>
                <p class="text-body-sm text-secondary">Masukkan password baru untuk pelanggan ini.</p>
            </div>
            <div class="p-stack-md space-y-4">
                <div>
                    <label class="block text-label-md text-on-surface-variant mb-1">Password Baru <span class="text-status-cancelled">*</span></label>
                    <input type="password" name="new_password" required minlength="6"
                        class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                        placeholder="Minimal 6 karakter">
                </div>
                <div>
                    <label class="block text-label-md text-on-surface-variant mb-1">Konfirmasi Password <span class="text-status-cancelled">*</span></label>
                    <input type="password" name="confirm_password" required minlength="6"
                        class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                        placeholder="Ulangi password baru">
                </div>
            </div>
            <div class="p-stack-md border-t border-border-subtle flex justify-end gap-3">
                <button type="button" onclick="closeModal('resetPasswordModal')" class="px-5 py-2.5 border border-border-subtle rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-status-processing text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('deleteModal')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-surface-container-lowest rounded-xl border border-border-subtle shadow-lg">
        <form action="/admin/customers/<?= $user->id ?>/delete" method="post">
            <?= csrf_field() ?>
            <div class="p-stack-md border-b border-border-subtle">
                <div class="flex items-center justify-between">
                    <h3 class="text-headline-sm font-headline-sm text-status-cancelled">Hapus Akun</h3>
                    <button type="button" onclick="closeModal('deleteModal')" class="p-1 hover:bg-surface-container-low rounded-lg transition-colors">
                        <?= svg_icon('close', "icon") ?>
                    </button>
                </div>
            </div>
            <div class="p-stack-md">
                <div class="p-4 bg-status-cancelled/10 rounded-lg border border-status-cancelled/30">
                    <div class="flex items-start gap-3">
                        <?= svg_icon('warning', "icon text-status-cancelled mt-0.5") ?>
                        <div>
                            <p class="text-body-sm font-bold text-status-cancelled">Peringatan</p>
                            <p class="text-body-sm text-secondary mt-1">Akun pelanggan <strong><?= esc($user->full_name) ?></strong> akan dinonaktifkan. Pelanggan tidak akan bisa login ke sistem.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-stack-md border-t border-border-subtle flex justify-end gap-3">
                <button type="button" onclick="closeModal('deleteModal')" class="px-5 py-2.5 border border-border-subtle rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-status-cancelled text-on-error rounded-lg font-label-md hover:opacity-90 transition-all">
                    Ya, Nonaktifkan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>
<?= $this->endSection() ?>

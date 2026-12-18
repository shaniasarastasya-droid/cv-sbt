<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <header>
            <h2 class="text-headline-md font-headline-md text-primary">Edit Pelanggan</h2>
            <p class="text-body-md font-body-md text-secondary"><?= esc($user->full_name) ?></p>
        </header>
        <a href="/admin/customers/<?= $user->id ?>" class="flex items-center gap-2 px-4 py-2 border border-border-subtle rounded-lg text-label-md hover:bg-surface-container-low transition-colors">
            <?= svg_icon('arrow_back', "icon text-[18px]") ?>
            Kembali
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
    <div class="p-4 bg-status-cancelled/10 border border-status-cancelled/30 rounded-xl flex items-center gap-3">
        <?= svg_icon('error', "icon text-status-cancelled") ?>
        <p class="text-body-sm text-status-cancelled font-medium"><?= session()->getFlashdata('error') ?></p>
    </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
    <div class="p-4 bg-status-cancelled/10 border border-status-cancelled/30 rounded-xl">
        <ul class="space-y-1">
            <?php foreach (session()->getFlashdata('errors') as $e): ?>
            <li class="text-body-sm text-status-cancelled flex items-center gap-2">
                <?= svg_icon('error', "icon text-[16px]") ?>
                <?= esc($e) ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form action="/admin/customers/<?= $user->id ?>/update" method="post">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <!-- Account Info -->
            <div class="lg:col-span-5">
                <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                    <div class="p-stack-md border-b border-border-subtle flex items-center gap-2">
                        <?= svg_icon('badge', "icon text-primary") ?>
                        <h3 class="text-headline-sm font-headline-sm">Informasi Akun</h3>
                    </div>
                    <div class="p-stack-md space-y-4">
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
                        <div>
                            <label class="block text-label-md text-on-surface-variant mb-1">No. Telepon</label>
                            <input type="text" name="phone_number" value="<?= esc($user->phone_number ?? '') ?>"
                                class="w-full px-4 py-2.5 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-label-md text-on-surface-variant mb-1">Tipe Akun</label>
                            <input type="text" value="<?= ucfirst($user->user_type) ?>" disabled
                                class="w-full px-4 py-2.5 bg-surface-container-high border border-border-subtle rounded-lg text-body-sm text-on-surface-variant cursor-not-allowed">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="lg:col-span-7">
                <?php if ($user->user_type === 'individual'): ?>
                <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                    <div class="p-stack-md border-b border-border-subtle flex items-center gap-2">
                        <?= svg_icon('person', "icon text-primary") ?>
                        <h3 class="text-headline-sm font-headline-sm">Profil Individu</h3>
                    </div>
                    <div class="p-stack-md space-y-4">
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
                    </div>
                </div>

                <?php elseif ($user->user_type === 'corporate'): ?>
                <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                    <div class="p-stack-md border-b border-border-subtle flex items-center gap-2">
                        <?= svg_icon('business', "icon text-primary") ?>
                        <h3 class="text-headline-sm font-headline-sm">Profil Perusahaan</h3>
                    </div>
                    <div class="p-stack-md space-y-4">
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

        <div class="mt-stack-md flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
                Simpan Perubahan
            </button>
            <a href="/admin/customers/<?= $user->id ?>" class="px-6 py-2.5 border border-border-subtle rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

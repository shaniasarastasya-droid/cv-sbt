<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
<div class="lg:col-span-8 space-y-gutter">

<!-- Menu Utama -->
<div class="bento-card rounded-lg p-stack-md" id="menu-preferensi">
<div class="flex items-center gap-2 mb-stack-md">
<?= svg_icon('tune', "icon text-primary") ?>
<h3 class="text-headline-sm font-headline-sm text-on-surface">Preferensi Aplikasi</h3>
</div>
<div class="space-y-stack-sm">
<div onclick="showSection('notifikasi')" class="flex items-center justify-between p-stack-sm border border-border-subtle rounded-lg hover:border-primary/30 transition-all cursor-pointer">
<div class="flex items-center gap-3">
<?= svg_icon('notifications', "icon text-primary") ?>
<div>
<p class="text-body-sm font-semibold text-on-surface">Notifikasi</p>
<p class="text-label-sm text-on-surface-variant">Kelola preferensi notifikasi email dan push</p>
</div>
</div>
<?= svg_icon('chevron_right', "icon text-outline") ?>
</div>
<div onclick="showSection('keamanan')" class="flex items-center justify-between p-stack-sm border border-border-subtle rounded-lg hover:border-primary/30 transition-all cursor-pointer">
<div class="flex items-center gap-3">
<?= svg_icon('security', "icon text-primary") ?>
<div>
<p class="text-body-sm font-semibold text-on-surface">Keamanan</p>
<p class="text-label-sm text-on-surface-variant">Ubah kata sandi dan atur autentikasi dua faktor</p>
</div>
</div>
<?= svg_icon('chevron_right', "icon text-outline") ?>
</div>

</div>
</div>

<!-- Notifikasi Detail -->
<div class="bento-card rounded-lg p-stack-md hidden" id="section-notifikasi">
<div class="flex items-center justify-between mb-stack-md">
<div class="flex items-center gap-2">
<?= svg_icon('notifications', "icon text-primary") ?>
<h3 class="text-headline-sm font-headline-sm text-on-surface">Notifikasi</h3>
</div>
<button onclick="showMenu()" class="text-label-sm text-primary hover:underline cursor-pointer">Kembali</button>
</div>
<p class="text-body-sm text-on-surface-variant mb-stack-md">Kelola preferensi notifikasi email dan push untuk akun Anda.</p>
<div class="space-y-0">
<?php
$notifItems = [
    ['key' => 'notif_email', 'icon' => 'email', 'title' => 'Notifikasi Email', 'desc' => 'Terima notifikasi melalui email', 'default' => true],
    ['key' => 'notif_order_status', 'icon' => 'receipt_long', 'title' => 'Status Pesanan', 'desc' => 'Notifikasi saat status pesanan berubah', 'default' => true],
    ['key' => 'notif_payment', 'icon' => 'payments', 'title' => 'Pembayaran Baru', 'desc' => 'Notifikasi saat ada pembayaran masuk', 'default' => true],
    ['key' => 'notif_po', 'icon' => 'shopping_cart', 'title' => 'PO Masuk (Korporat)', 'desc' => 'Notifikasi saat ada purchase order baru', 'default' => true],
    ['key' => 'notif_stock', 'icon' => 'inventory_2', 'title' => 'Stok Habis', 'desc' => 'Notifikasi saat produk mencapai stok minimum', 'default' => true],
    ['key' => 'notif_push', 'icon' => 'notifications_active', 'title' => 'Push Notification', 'desc' => 'Notifikasi langsung di browser', 'default' => false],
];
foreach ($notifItems as $i => $item):
?>
<div class="flex items-center justify-between py-stack-sm <?= $i < count($notifItems)-1 ? 'border-b border-border-subtle' : '' ?>">
<div class="flex items-center gap-3">
<span class="text-on-surface-variant text-[20px]"><?= svg_icon($item['icon'], 'icon') ?></span>
<div>
<p class="text-body-sm font-semibold text-on-surface"><?= $item['title'] ?></p>
<p class="text-label-sm text-on-surface-variant"><?= $item['desc'] ?></p>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" class="sr-only peer toggle-switch" data-key="<?= $item['key'] ?>" <?= $item['default'] ? 'checked' : '' ?> onchange="toggleSwitch(this)">
<div class="w-11 h-6 bg-outline-variant rounded-full peer peer-checked:bg-primary peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
</label>
</div>
<?php endforeach; ?>
</div>
</div>

<!-- Keamanan Detail -->
<div class="bento-card rounded-lg p-stack-md hidden" id="section-keamanan">
<div class="flex items-center justify-between mb-stack-md">
<div class="flex items-center gap-2">
<?= svg_icon('security', "icon text-primary") ?>
<h3 class="text-headline-sm font-headline-sm text-on-surface">Keamanan</h3>
</div>
<button onclick="showMenu()" class="text-label-sm text-primary hover:underline cursor-pointer">Kembali</button>
</div>
<div class="mb-stack-md">
<h4 class="text-body-sm font-semibold text-on-surface mb-stack-sm flex items-center gap-2">
<?= svg_icon('lock', "icon text-[18px]") ?>Ubah Kata Sandi
</h4>
<form id="form-change-password" class="space-y-stack-sm">
<div>
<label class="text-label-sm text-on-surface-variant block mb-1">Kata Sandi Saat Ini</label>
<input type="password" id="current-password" class="w-full px-3 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:outline-none" placeholder="Masukkan kata sandi saat ini">
</div>
<div>
<label class="text-label-sm text-on-surface-variant block mb-1">Kata Sandi Baru</label>
<input type="password" id="new-password" class="w-full px-3 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:outline-none" placeholder="Masukkan kata sandi baru">
</div>
<div>
<label class="text-label-sm text-on-surface-variant block mb-1">Konfirmasi Kata Sandi Baru</label>
<input type="password" id="confirm-password" class="w-full px-3 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:outline-none" placeholder="Ulangi kata sandi baru">
</div>
<button type="button" onclick="changePassword()" class="px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md hover:opacity-90 transition-all">Simpan Kata Sandi</button>
</form>
</div>
<hr class="border-outline-variant">
<div class="flex items-center justify-between my-stack-md">
<div class="flex items-center gap-3">
<?= svg_icon('verified_user', "icon text-on-surface-variant text-[20px]") ?>
<div>
<p class="text-body-sm font-semibold text-on-surface">Autentikasi Dua Faktor (2FA)</p>
<p class="text-label-sm text-on-surface-variant">Tambahkan lapisan keamanan ekstra</p>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" class="sr-only peer toggle-switch" data-key="security_2fa" onchange="toggleSwitch(this)">
<div class="w-11 h-6 bg-outline-variant rounded-full peer peer-checked:bg-primary peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
</label>
</div>
<hr class="border-outline-variant">
<div class="my-stack-md">
<h4 class="text-body-sm font-semibold text-on-surface mb-stack-sm flex items-center gap-2">
<?= svg_icon('devices', "icon text-[18px]") ?>Sesi Aktif
</h4>
<div class="space-y-stack-sm" id="active-sessions">
<div class="flex items-center justify-between p-stack-sm bg-surface-container-low rounded-lg">
<div class="flex items-center gap-3">
<?= svg_icon('computer', "icon text-on-surface-variant") ?>
<div>
<p class="text-body-sm text-on-surface">Chrome on Windows</p>
<p class="text-label-sm text-on-surface-variant">Sesi saat ini</p>
</div>
</div>
<span class="text-label-sm text-primary font-semibold">Aktif</span>
</div>
</div>
</div>
<hr class="border-outline-variant">
<div class="mt-stack-md">
<h4 class="text-body-sm font-semibold text-on-surface mb-stack-sm flex items-center gap-2">
<?= svg_icon('history', "icon text-[18px]") ?>Riwayat Login Terakhir
</h4>
<div class="space-y-0" id="login-history">
<div class="flex items-center justify-between py-stack-xs border-b border-border-subtle">
<div class="flex items-center gap-2">
<?= svg_icon('check_circle', "icon text-on-surface-variant text-[16px]") ?>
<div><p class="text-body-sm text-on-surface">Berhasil - Chrome on Windows</p><p class="text-label-sm text-on-surface-variant">IP: 192.168.1.1</p></div>
</div>
<span class="text-label-sm text-on-surface-variant">Hari ini, 09:30</span>
</div>
<div class="flex items-center justify-between py-stack-xs border-b border-border-subtle">
<div class="flex items-center gap-2">
<?= svg_icon('check_circle', "icon text-on-surface-variant text-[16px]") ?>
<div><p class="text-body-sm text-on-surface">Berhasil - Chrome on Windows</p><p class="text-label-sm text-on-surface-variant">IP: 192.168.1.1</p></div>
</div>
<span class="text-label-sm text-on-surface-variant">Kemarin, 14:15</span>
</div>
<div class="flex items-center justify-between py-stack-xs">
<div class="flex items-center gap-2">
<?= svg_icon('cancel', "icon text-error text-[16px]") ?>
<div><p class="text-body-sm text-on-surface">Gagal - Unknown Device</p><p class="text-label-sm text-on-surface-variant">IP: 10.0.0.50</p></div>
</div>
<span class="text-label-sm text-on-surface-variant">2 hari lalu, 03:22</span>
</div>
</div>
</div>
</div>



</div>
<div class="lg:col-span-4 space-y-gutter">
<div class="bento-card rounded-lg p-stack-md">
<div class="flex items-center gap-2 mb-stack-md">
<?= svg_icon('help', "icon text-primary") ?>
<h3 class="text-headline-sm font-headline-sm text-on-surface">Bantuan</h3>
</div>
<p class="text-body-sm text-on-surface-variant mb-stack-sm">Butuh bantuan? Hubungi tim support kami.</p>
<a href="https://wa.me/6285345901675" target="_blank" class="block w-full py-2 border border-outline-variant rounded text-label-md text-on-surface hover:bg-surface-container-low transition-all text-center">Hubungi Support</a>
</div>
</div>
</div>
</div>

<script>
const activeClasses = 'border-primary text-primary bg-primary/5';
const inactiveClasses = 'border-outline-variant text-on-surface-variant hover:border-primary/30';

function showMenu() {
    ['menu-preferensi','section-notifikasi','section-keamanan'].forEach(id => {
        document.getElementById(id).classList.add('hidden');
    });
    document.getElementById('menu-preferensi').classList.remove('hidden');
}

function showSection(section) {
    ['menu-preferensi','section-notifikasi','section-keamanan'].forEach(id => {
        document.getElementById(id).classList.add('hidden');
    });
    document.getElementById('section-' + section).classList.remove('hidden');
}

function setActiveButton(key, value) {
    document.querySelectorAll('.btn-option[data-key="' + key + '"]').forEach(btn => {
        btn.className = btn.className.replace(activeClasses, inactiveClasses).replace(inactiveClasses, inactiveClasses);
        if (btn.dataset.value === value) {
            btn.classList.remove('border-outline-variant','text-on-surface-variant');
            btn.className += ' ' + activeClasses;
        }
    });
}

function setActiveColor(value) {
    document.querySelectorAll('.btn-color').forEach(btn => {
        btn.classList.remove('border-primary');
        btn.classList.add('border-transparent');
        if (btn.dataset.value === value) {
            btn.classList.remove('border-transparent');
            btn.classList.add('border-primary');
        }
    });
}

function selectOption(el, key, value) {
    setActiveButton(key, value);
    saveSetting(key, value);
}

function selectColor(el, value) {
    setActiveColor(value);
    saveSetting('accent_color', value);
}

function toggleSwitch(el) {
    saveSetting(el.dataset.key, el.checked ? '1' : '0');
}

function uploadLogo(input) {
    if (!input.files.length) return;
    const file = input.files[0];
    const formData = new FormData();
    formData.append('logo', file);
    showToast('Logo berhasil diupload');
}

function saveSetting(key, value) {
    fetch('/admin/settings/save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ key: key, value: value })
    })
    .then(r => r.json())
    .then(data => { if (data.success) showToast('Pengaturan tersimpan'); })
    .catch(() => showToast('Gagal menyimpan', 'error'));
}

function loadSettings() {
    fetch('/admin/settings/load', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json())
    .then(data => {
        if (!data.success) return;
        const s = data.settings;

        document.querySelectorAll('.toggle-switch').forEach(el => {
            const val = s[el.dataset.key];
            if (val !== undefined) el.checked = val === '1';
        });

        document.querySelectorAll('.btn-option').forEach(el => {
            const val = s[el.dataset.key];
            if (val && el.dataset.value === val) {
                setActiveButton(el.dataset.key, val);
            }
        });

        if (s.accent_color) setActiveColor(s.accent_color);
    })
    .catch(() => {});
}

function changePassword() {
    const current = document.getElementById('current-password').value;
    const newPass = document.getElementById('new-password').value;
    const confirm = document.getElementById('confirm-password').value;

    if (!current || !newPass || !confirm) return showToast('Semua field harus diisi', 'error');
    if (newPass !== confirm) return showToast('Konfirmasi tidak cocok', 'error');
    if (newPass.length < 8) return showToast('Minimal 8 karakter', 'error');

    fetch('/admin/settings/change-password', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ current_password: current, new_password: newPass })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) { showToast('Kata sandi berhasil diubah'); document.getElementById('form-change-password').reset(); }
        else showToast(data.message || 'Gagal', 'error');
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-4 right-4 px-4 py-2 rounded-lg text-label-md text-on-primary z-50 transition-all duration-300 ' + (type === 'error' ? 'bg-error' : 'bg-primary');
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

loadSettings();
</script>
<?= $this->endSection() ?>

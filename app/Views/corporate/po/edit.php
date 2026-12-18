<?= $this->extend('customer/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop space-y-stack-md max-w-container-max-width mx-auto w-full">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <header>
            <h2 class="text-headline-md font-headline-md text-primary">Edit PO #<?= esc($order->order_number) ?></h2>
            <p class="text-body-md font-body-md text-secondary">Perbarui item dan detail Purchase Order</p>
        </header>
        <a href="/po/<?= $order->id ?>" class="flex items-center gap-2 px-4 py-2 border border-border-subtle rounded-lg text-label-md hover:bg-surface-container-low transition-colors">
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

    <form action="/po/update/<?= $order->id ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <!-- Items Section -->
            <div class="lg:col-span-8">
                <div class="bg-surface-container-lowest border border-border-subtle rounded-xl overflow-hidden card-shadow">
                    <div class="p-stack-md border-b border-border-subtle">
                        <h3 class="text-headline-sm font-headline-sm">Item Pesanan</h3>
                    </div>
                    <div class="p-stack-md">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left" id="itemsTable">
                                <thead class="bg-surface-container-low text-label-sm font-bold text-secondary uppercase">
                                    <tr>
                                        <th class="px-6 py-3">Produk</th>
                                        <th class="px-6 py-3 text-right">Harga</th>
                                        <th class="px-6 py-3 text-center">Jumlah</th>
                                        <th class="px-6 py-3 text-right">Subtotal</th>
                                        <th class="px-6 py-3 w-12"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-subtle">
                                    <?php foreach ($items as $idx => $item): ?>
                                    <tr class="item-row">
                                        <td class="px-6 py-4">
                                            <select name="items[<?= $idx ?>][product_id]" class="w-full px-4 py-2 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:ring-2 focus:ring-primary focus:border-transparent product-select" required>
                                                <option value="">Pilih Produk</option>
                                                <?php foreach ($products as $p): ?>
                                                <option value="<?= $p->id ?>" data-price="<?= $p->unit_price ?>" <?= $p->id == $item->product_id ? 'selected' : '' ?>><?= esc($p->product_name) ?> (<?= esc($p->product_code) ?>)</option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="unit-price text-body-sm font-bold">Rp <?= number_format($item->unit_price, 0, ',', '.') ?></span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <input type="number" name="items[<?= $idx ?>][quantity]" class="w-20 px-3 py-2 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm text-center focus:ring-2 focus:ring-primary focus:border-transparent quantity" min="1" value="<?= $item->quantity ?>" required>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="subtotal text-body-sm font-bold">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <button type="button" class="p-2 text-status-cancelled hover:bg-status-cancelled/10 rounded-lg transition-colors remove-item">
                                                <?= svg_icon('delete', "icon text-[18px]") ?>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="border-t border-border-subtle">
                                    <tr>
                                        <td colspan="5" class="px-6 py-4">
                                            <button type="button" class="flex items-center gap-2 px-4 py-2 text-status-completed hover:bg-status-completed/10 rounded-lg transition-colors font-label-md" id="addItem">
                                                <?= svg_icon('add', "icon text-[18px]") ?>
                                                Tambah Produk
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="bg-surface-container-low">
                                        <td colspan="3" class="px-6 py-4 text-right font-bold text-on-surface">Total</td>
                                        <td class="px-6 py-4 text-right">
                                            <span id="grandTotal" class="text-headline-sm font-bold text-primary">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></span>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Section -->
            <div class="lg:col-span-4">
                <div class="bg-surface-container-lowest border border-border-subtle rounded-xl card-shadow">
                    <div class="p-stack-md border-b border-border-subtle">
                        <h3 class="text-headline-sm font-headline-sm">Pengiriman</h3>
                    </div>
                    <div class="p-stack-md space-y-stack-md">
                        <div>
                            <label class="block text-label-sm font-label-sm text-secondary uppercase tracking-wider mb-2">Alamat Pengiriman *</label>
                            <textarea name="shipping_address" class="w-full px-4 py-3 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:ring-2 focus:ring-primary focus:border-transparent" rows="4" required placeholder="Masukkan alamat pengiriman lengkap..."><?= esc(old('shipping_address', $order->shipping_address)) ?></textarea>
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm text-secondary uppercase tracking-wider mb-2">Catatan (opsional)</label>
                            <textarea name="notes" class="w-full px-4 py-3 bg-surface-container-low border border-border-subtle rounded-lg text-body-sm focus:ring-2 focus:ring-primary focus:border-transparent" rows="3" placeholder="Catatan tambahan untuk PO ini..."><?= esc(old('notes', $order->notes)) ?></textarea>
                        </div>
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-all">
                            <?= svg_icon('save', "icon text-[20px]") ?>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let itemIndex = <?= count($items) ?>;

document.getElementById('addItem')?.addEventListener('click', function() {
    const tbody = document.querySelector('#itemsTable tbody');
    const firstRow = document.querySelector('.item-row');
    const row = firstRow.cloneNode(true);
    row.querySelectorAll('select, input').forEach(el => {
        const name = el.getAttribute('name');
        if (name) el.setAttribute('name', name.replace(/\d+/, itemIndex));
        if (el.tagName === 'SELECT') el.value = '';
        if (el.tagName === 'INPUT') el.value = '1';
    });
    row.querySelector('.unit-price').textContent = '-';
    row.querySelector('.subtotal').textContent = '-';
    tbody.appendChild(row);
    itemIndex++;
});

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select')) {
        const opt = e.target.options[e.target.selectedIndex];
        const price = opt.dataset.price || 0;
        const row = e.target.closest('tr');
        row.querySelector('.unit-price').textContent = price ? 'Rp ' + Number(price).toLocaleString('id-ID') : '-';
        updateSubtotal(row);
        updateGrandTotal();
    }
});

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('quantity')) {
        const row = e.target.closest('tr');
        updateSubtotal(row);
        updateGrandTotal();
    }
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item') || e.target.closest('.remove-item')) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            e.target.closest('tr')?.remove();
            updateGrandTotal();
        }
    }
});

function updateSubtotal(row) {
    const priceEl = row.querySelector('.product-select');
    const qtyEl = row.querySelector('.quantity');
    const subtotalEl = row.querySelector('.subtotal');
    const opt = priceEl.options[priceEl.selectedIndex];
    const price = parseInt(opt.dataset.price || 0);
    const qty = parseInt(qtyEl.value || 0);
    const subtotal = price * qty;
    subtotalEl.textContent = subtotal ? 'Rp ' + subtotal.toLocaleString('id-ID') : '-';
}

function updateGrandTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal').forEach(el => {
        const val = el.textContent.replace(/[^0-9]/g, '');
        total += parseInt(val || 0);
    });
    document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
<?= $this->endSection() ?>
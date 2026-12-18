<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-header">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="title"><h4>Edit Purchase Order #<?= esc($order->order_number) ?></h4></div>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">Home</a></li><li class="breadcrumb-item"><a href="/po">Purchase Order</a></li><li class="breadcrumb-item"><a href="/po/<?= $order->id ?>"><?= esc($order->order_number) ?></a></li><li class="breadcrumb-item active">Edit</li></ol></nav>
        </div>
    </div>
</div>

<form action="/po/update/<?= $order->id ?>" method="post">
    <?= csrf_field() ?>
    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card-box pd-20">
                <h5 class="weight-600">Pilih Produk</h5>
                <hr>
                <div class="table-responsive">
                    <table class="table" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $index => $item): ?>
                                <tr class="item-row">
                                    <td>
                                        <select name="items[<?= $index ?>][product_id]" class="form-control product-select" required>
                                            <option value="">Pilih Produk</option>
                                            <?php foreach ($products as $p): ?>
                                                <option value="<?= $p->id ?>" data-price="<?= $p->unit_price ?>" <?= $p->id === $item->product_id ? 'selected' : '' ?>><?= esc($p->product_name) ?> (<?= esc($p->product_code) ?>)</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="unit-price text-right weight-600">Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
                                    <td><input type="number" name="items[<?= $index ?>][quantity]" class="form-control quantity" min="1" value="<?= $item->quantity ?>" required style="width:80px"></td>
                                    <td class="subtotal text-right weight-600">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
                                    <td><button type="button" class="btn btn-danger btn-sm remove-item"><i class="fa fa-trash"></i></button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5"><button type="button" class="btn btn-success btn-sm" id="addItem"><i class="fa fa-plus"></i> Tambah Produk</button></td>
                            </tr>
                            <tr class="weight-600">
                                <td colspan="3" class="text-right">Total</td>
                                <td id="grandTotal">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card-box pd-20">
                <h5 class="weight-600">Pengiriman</h5>
                <hr>
                <div class="form-group">
                    <label>Alamat Pengiriman</label>
                    <textarea name="shipping_address" class="form-control" rows="3" required><?= old('shipping_address', $order->shipping_address) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Catatan (opsional)</label>
                    <textarea name="notes" class="form-control" rows="3"><?= old('notes', $order->notes) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Simpan Perubahan</button>
                <a href="/po/<?= $order->id ?>" class="btn btn-outline-secondary btn-block mt-2">Batal</a>
            </div>
        </div>
    </div>
</form>

<?= $this->section('pageScripts') ?>
<script>
let itemIndex = <?= count($items) ?>;

document.getElementById('addItem')?.addEventListener('click', function() {
    const tbody = document.querySelector('#itemsTable tbody');
    const row = document.querySelector('.item-row').cloneNode(true);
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
    if (e.target.classList.contains('quantity')) {
        const row = e.target.closest('tr');
        updateSubtotal(row);
        updateGrandTotal();
    }
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item') || e.target.closest('.remove-item')) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) { e.target.closest('tr')?.remove(); updateGrandTotal(); }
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
<?= $this->endSection() ?>

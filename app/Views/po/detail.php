<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-header">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="title"><h4>Purchase Order #<?= esc($po->po_number ?? $order->order_number) ?></h4></div>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">Home</a></li><li class="breadcrumb-item"><a href="/po">Purchase Order</a></li><li class="breadcrumb-item active"><?= esc($po->po_number ?? $order->order_number) ?></li></ol></nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card-box pd-20 mb-4">
            <h5 class="weight-600">Item Pesanan</h5>
            <hr>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= esc($item->product_name ?? $item->product_code) ?></td>
                                <td>Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
                                <td><?= $item->quantity ?></td>
                                <td>Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="weight-600"><td colspan="3" class="text-right">Total</td><td><?= $order->getFormattedTotal() ?></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <?php if ($order->notes): ?>
            <div class="card-box pd-20 mb-4">
                <h5 class="weight-600">Catatan</h5>
                <hr>
                <p class="mb-0"><?= nl2br(esc($order->notes)) ?></p>
            </div>
        <?php endif; ?>
        <?php if (!empty($logs)): ?>
            <div class="card-box pd-20">
                <h5 class="weight-600">Riwayat Status</h5>
                <hr>
                <ul class="timeline-list">
                    <?php foreach ($logs as $log): ?>
                        <li class="mb-3">
                            <div class="d-flex justify-content-between">
                                <strong><?= $log->old_status ? ucwords(str_replace('_', ' ', $log->old_status)) . ' → ' : '' ?><?= ucwords(str_replace('_', ' ', $log->new_status)) ?></strong>
                                <span class="badge badge-light"><?= $log->created_at ?></span>
                            </div>
                            <?php if ($log->notes): ?><small class="text-muted"><?= esc($log->notes) ?></small><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card-box pd-20 mb-3">
            <h5 class="weight-600">Status PO</h5>
            <hr>
            <?php
                $poBadge = match ($po->status) {
                    'received' => 'success',
                    'rejected' => 'danger',
                    'submitted' => 'info',
                    default => 'secondary',
                };
            ?>
            <span class="badge badge-<?= $poBadge ?> font-16"><?= ucfirst($po->status) ?></span>
        </div>
        <div class="card-box pd-20 mb-3">
            <h5 class="weight-600">Status Pesanan</h5>
            <hr>
            <span class="badge badge-<?= $order->status === 'cancelled' ? 'danger' : ($order->status === 'completed' ? 'success' : ($order->status === 'shipped' ? 'info' : 'warning')) ?> font-16"><?= $order->getStatusLabel() ?></span>
        </div>
        <div class="card-box pd-20 mb-3">
            <h5 class="weight-600">Alamat Pengiriman</h5>
            <hr>
            <p class="mb-0"><?= nl2br(esc($order->shipping_address ?? '-')) ?></p>
        </div>
        <?php if ($payment): ?>
            <div class="card-box pd-20 mb-3">
                <h5 class="weight-600">Pembayaran</h5>
                <hr>
                <p>Metode: <?= ucwords(str_replace('_', ' ', $payment->payment_method)) ?></p>
                <p>Status: <span class="badge badge-<?= $payment->status === 'verified' ? 'success' : ($payment->status === 'rejected' ? 'danger' : 'warning') ?>"><?= ucfirst($payment->status) ?></span></p>
                <p>Jumlah: Rp <?= number_format($payment->amount_paid, 0, ',', '.') ?></p>
            </div>
        <?php else: ?>
            <?php if ($order->status === 'verified' && $order->due_date): ?>
                <div class="card-box pd-20 mb-3">
                    <h5 class="weight-600">Pembayaran</h5>
                    <hr>
                    <p>Belum dibayar. Jatuh tempo: <?= date('d/m/Y', strtotime($order->due_date)) ?></p>
                    <a href="/orders/<?= $order->id ?>/payment" class="btn btn-primary btn-block"><i class="fa fa-credit-card"></i> Bayar Sekarang</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<div class="d-flex justify-content-between">
    <a href="/po" class="btn btn-outline-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
    <div>
        <a href="/po/cetak/<?= $order->id ?>" class="btn btn-info" target="_blank"><i class="fa fa-print"></i> Cetak PO</a>
        <?php if ($order->status === 'pending'): ?>
            <form action="/po/cancel/<?= $order->id ?>" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin membatalkan Purchase Order ini?

Setelah dibatalkan, PO tidak dapat diproses kembali.')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger"><i class="fa fa-times"></i> Batalkan PO</button>
            </form>
        <?php endif; ?>
        <?php if ($order->status === 'pending'): ?>
            <a href="/po/edit/<?= $order->id ?>" class="btn btn-primary"><i class="fa fa-edit"></i> Edit PO</a>
        <?php endif; ?>
        <?php if ($order->status === 'completed'): ?>
            <form action="/po/repeat/<?= $order->id ?>" method="post" style="display:inline;">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-success"><i class="fa fa-refresh"></i> Buat PO Lagi</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

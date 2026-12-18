<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-header">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="title"><h4>Verifikasi Pembayaran</h4></div>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">Home</a></li><li class="breadcrumb-item"><a href="/admin">Admin</a></li><li class="breadcrumb-item active">Pembayaran</li></ol></nav>
        </div>
    </div>
</div>

<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Order ID</th>
                    <th>Metode</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td><?= $p->id ?></td>
                        <td><a href="/admin/orders/<?= $p->order_id ?>">#<?= $p->order_id ?></a></td>
                        <td><?= ucwords(str_replace('_', ' ', $p->payment_method)) ?></td>
                        <td>Rp <?= number_format($p->amount_paid, 0, ',', '.') ?></td>
                        <td><span class="badge badge-<?= $p->status === 'verified' ? 'success' : ($p->status === 'rejected' ? 'danger' : 'warning') ?>"><?= ucfirst($p->status) ?></span></td>
                        <td><?= $p->created_at ?></td>
                        <td>
                            <?php if ($p->status === 'pending'): ?>
                                <div class="btn-group">
                                    <form action="/admin/payments/<?= $p->id ?>/verify" method="post" class="mr-1" style="display:inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="verify">
                                        <button class="btn btn-success btn-sm" onclick="return confirm('Verifikasi pembayaran ini?')"><i class="fa fa-check"></i> Verifikasi</button>
                                    </form>
                                    <form action="/admin/payments/<?= $p->id ?>/verify" method="post" style="display:inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="reject">
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Tolak pembayaran ini?')"><i class="fa fa-times"></i> Tolak</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

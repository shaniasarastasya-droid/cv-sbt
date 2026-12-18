<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-header">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="title"><h4>Purchase Order</h4></div>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">Home</a></li><li class="breadcrumb-item active">Purchase Order</li></ol></nav>
        </div>
    </div>
</div>

<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
    <div class="text-right mb-3">
        <a href="/po/create" class="btn btn-primary"><i class="fa fa-plus"></i> Buat PO Baru</a>
    </div>
    <?php if (empty($pos)): ?>
        <div class="text-center py-4">
            <i class="fa fa-file-text fa-4x text-muted mb-3"></i>
            <p>Belum ada Purchase Order.</p>
            <a href="/po/create" class="btn btn-primary">Buat PO baru</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No. PO</th>
                        <th>No. Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status PO</th>
                        <th>Status Pesanan</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pos as $item): ?>
                        <tr>
                            <td><?= esc($item['po']->po_number ?? '-') ?></td>
                            <td><?= esc($item['order']->order_number) ?></td>
                            <td><?= $item['order']->created_at->format('d/m/Y H:i') ?></td>
                            <td><?= $item['order']->getFormattedTotal() ?></td>
                            <td><span class="badge badge-<?= $item['po']->status === 'received' ? 'success' : ($item['po']->status === 'rejected' ? 'danger' : 'warning') ?>"><?= ucfirst($item['po']->status) ?></span></td>
                            <td><span class="badge badge-<?= $item['order']->status === 'completed' ? 'success' : ($item['order']->status === 'shipped' ? 'info' : 'warning') ?>"><?= $item['order']->getStatusLabel() ?></span></td>
                            <td>
                                <a href="/po/<?= $item['order']->id ?>" class="btn btn-outline-primary btn-sm">Detail</a>
                                <?php if ($item['order']->status === 'pending'): ?>
                                    <a href="/po/edit/<?= $item['order']->id ?>" class="btn btn-outline-warning btn-sm"><i class="fa fa-edit"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

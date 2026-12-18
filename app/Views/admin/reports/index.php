<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="p-margin-desktop max-w-container-max-width mx-auto">

<!-- Filter & Table -->
<section class="bento-card rounded-xl overflow-hidden shadow-sm">
<div class="p-stack-md border-b border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-stack-md bg-surface-container-low">
<h4 class="text-headline-sm font-headline-sm text-primary">Daftar Dokumen PO</h4>
<form method="get" class="flex items-center gap-2">
<input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari PO / perusahaan..." class="px-3 py-2 border border-outline-variant rounded-lg font-body-sm text-body-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary w-48">
<button type="submit" class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all">
<?= svg_icon('search', "icon text-[18px]") ?>
Cari
</button>
</form>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant">
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">No PO</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">No Pesanan</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Perusahaan</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">PIC</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Total</th>
<th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
<?php if (empty($orders)): ?>
<tr>
<td class="px-6 py-12 text-center text-on-surface-variant font-body-sm text-body-sm" colspan="7">
<?= svg_icon('inbox', "icon text-[40px] block mb-2 opacity-30") ?>
Belum ada dokumen PO.
</td>
</tr>
<?php else: ?>
<?php foreach ($orders as $po): ?>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-6 py-4 font-label-sm text-label-sm text-primary font-bold"><?= esc($po->po_number ?? '-') ?></td>
<td class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant"><?= esc($po->order_number) ?></td>
<td class="px-6 py-4 font-body-sm text-body-sm font-semibold"><?= esc($po->company_name ?? '-') ?></td>
<td class="px-6 py-4 font-body-sm text-body-sm"><?= esc($po->pic_name ?? '-') ?></td>
<td class="px-6 py-4 font-body-sm text-body-sm"><?= $po->submitted_at ? date('d M Y', strtotime($po->submitted_at)) : '-' ?></td>
<td class="px-6 py-4 font-body-sm text-body-sm font-bold text-right">Rp <?= number_format($po->total_amount, 0, ',', '.') ?></td>
<td class="px-6 py-4 text-center">
<a href="/admin/orders/<?= $po->order_id ?>/print-po" target="_blank" class="bg-secondary-container text-on-secondary-container p-2 rounded-lg inline-flex items-center justify-center hover:bg-secondary-fixed-dim transition-colors" title="Cetak PO">
<?= svg_icon('print', "icon text-[20px]") ?>
</a>
</td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>
</section>

</div>
<?= $this->endSection() ?>

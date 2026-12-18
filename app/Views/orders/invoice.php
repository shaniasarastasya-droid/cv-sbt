<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?= esc($order->order_number) ?></title>
    <style>
        @page { margin: 2cm; size: A4; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.6; color: #000; margin: 0; padding: 0; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { font-size: 18pt; margin: 0 0 5px; text-transform: uppercase; text-decoration: underline; }
        .header p { margin: 2px 0; font-size: 11pt; }
        .line { border-top: 2px solid #000; margin: 10px 0; }
        .thin-line { border-top: 1px solid #000; margin: 5px 0; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { vertical-align: top; padding: 2px 10px 2px 0; }
        .info-table td:first-child { width: 120px; }
        .right { text-align: right; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .items-table th, .items-table td { border: 1px solid #000; padding: 6px 8px; }
        .items-table th { background: #f0f0f0; text-align: center; font-weight: bold; }
        .items-table td { text-align: center; }
        .items-table td:first-child { text-align: left; }
        .total-row td { font-weight: bold; }
        .status-paid { color: #28a745; font-weight: bold; }
        .status-unpaid { color: #dc3545; font-weight: bold; }
        .footer { margin-top: 40px; }
        .footer table { width: 100%; }
        .footer td { width: 33%; text-align: center; padding-top: 60px; }
        .signature-line { border-top: 1px solid #000; width: 200px; margin: 0 auto; padding-top: 5px; }
        @media print {
            .no-print { display: none; }
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
        .no-print { text-align: center; margin-bottom: 20px; }
        .no-print button { padding: 10px 30px; font-size: 14pt; cursor: pointer; background: #007bff; color: #fff; border: none; border-radius: 5px; margin: 0 5px; }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <button onclick="window.close()" style="background:#6c757d;">Tutup</button>
    </div>

    <div class="header">
        <h1>Invoice</h1>
        <p>CV SBT Industrial</p>
        <p>Rasau Jaya 1, Kubu Raya, Indonesia</p>
        <p>Telp: +62 853-4590-1675 | Email: shania.berkahtehnik@gmail.com</p>
    </div>

    <div class="line"></div>

    <table class="info-table">
        <tr>
            <td>No. Invoice</td>
            <td>: <strong><?= esc($order->order_number) ?></strong></td>
            <td class="right">Tanggal</td>
            <td>: <?= date('d/m/Y', strtotime($order->created_at)) ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: <span class="status-paid">LUNAS</span></td>
            <td class="right">Jatuh Tempo</td>
            <td>: <?= $order->due_date ? date('d/m/Y', strtotime($order->due_date)) : '-' ?></td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td colspan="3">: <?= esc($customer->nama_lengkap ?? $customer->company_name ?? '-') ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td colspan="3">: <?= nl2br(esc($order->shipping_address ?? '-')) ?></td>
        </tr>
    </table>

    <div class="thin-line"></div>

    <p>Dengan ini, kami menerangkan bahwa pembayaran untuk pesanan berikut telah diterima:</p>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width:50px;">No</th>
                <th>Nama Produk</th>
                <th style="width:80px;">Qty</th>
                <th style="width:120px;">Harga Satuan</th>
                <th style="width:120px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($items as $item): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($item->product_name ?? $item->product_code) ?></td>
                    <td><?= $item->quantity ?></td>
                    <td>Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">Total</td>
                <td>Rp <?= number_format($order->total_amount, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

    <?php if ($payment): ?>
        <p><strong>Pembayaran:</strong> <?= ucwords(str_replace('_', ' ', $payment->payment_method)) ?> — Rp <?= number_format($payment->amount_paid, 0, ',', '.') ?></p>
        <p><strong>Status:</strong> <span class="status-paid">LUNAS</span></p>
    <?php endif; ?>

    <div class="footer">
        <table>
            <tr>
                <td>Hormat Kami,</td>
                <td>Mengetahui,</td>
                <td>Kubu Raya, <?= date('d F Y') ?></td>
            </tr>
            <tr>
                <td><div class="signature-line">CV SBT Industrial</div></td>
                <td><div class="signature-line">( <?= esc($customer->nama_lengkap ?? $customer->pic_name ?? '') ?> )</div></td>
                <td><div class="signature-line">Administrasi</div></td>
            </tr>
        </table>
    </div>
</body>
</html>

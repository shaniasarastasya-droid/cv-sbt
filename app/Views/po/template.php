<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Template Purchase Order - CV SBT</title>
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
        .footer { margin-top: 40px; }
        .footer table { width: 100%; }
        .footer td { width: 33%; text-align: center; padding-top: 60px; }
        .signature-line { border-top: 1px solid #000; width: 200px; margin: 0 auto; padding-top: 5px; }
        .blank { border-bottom: 1px solid #000; display: inline-block; min-width: 150px; }
        @media print {
            .no-print { display: none; }
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
        .no-print { text-align: center; margin-bottom: 20px; padding: 20px; background: #f8f9fa; border-bottom: 1px solid #dee2e6; }
        .no-print button { padding: 10px 30px; font-size: 14pt; cursor: pointer; background: #1e3a8a; color: #fff; border: none; border-radius: 5px; margin: 0 5px; }
        .no-print button:hover { opacity: 0.9; }
        .no-print button.secondary { background: #6c757d; }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <button onclick="window.close()" class="secondary">Tutup</button>
        <p style="margin-top: 10px; font-size: 10pt; color: #666;">Gunakan "Save as PDF" di dialog cetak untuk menyimpan sebagai file PDF</p>
    </div>

    <div class="header">
        <h1>Purchase Order</h1>
        <p>CV SBT Industrial</p>
        <p>Rasau Jaya 1, Kubu Raya, Indonesia</p>
        <p>Telp: +62 853-4590-1675 | Email: shania.berkahtehnik@gmail.com</p>
    </div>

    <div class="line"></div>

    <table class="info-table">
        <tr>
            <td>Nomor PO</td>
            <td>: <strong><span class="blank">&nbsp;</span></strong></td>
            <td class="right">Tanggal</td>
            <td>: <span class="blank">&nbsp;</span></td>
        </tr>
        <tr>
            <td>No. Pesanan</td>
            <td>: <span class="blank">&nbsp;</span></td>
            <td class="right">Jatuh Tempo</td>
            <td>: <span class="blank">&nbsp;</span></td>
        </tr>
        <tr>
            <td>Kepada</td>
            <td colspan="3">: <span class="blank" style="min-width: 400px;">&nbsp;</span></td>
        </tr>
        <tr>
            <td>UP</td>
            <td colspan="3">: <span class="blank" style="min-width: 400px;">&nbsp;</span></td>
        </tr>
    </table>

    <div class="thin-line"></div>

    <p>Dengan ini, kami mengajukan purchase order sebagai berikut:</p>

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
            <tr>
                <td>1</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>2</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>3</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>4</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>5</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">Total</td>
                <td>&nbsp;</td>
            </tr>
        </tfoot>
    </table>

    <p><em>Pembayaran dilakukan melalui transfer bank ke rekening:<br>
    BCA: 123-456-7890 a.n. PT. CV SBT</em></p>

    <div class="footer">
        <table>
            <tr>
                <td>Pembuat,</td>
                <td>Mengetahui,</td>
                <td>Kubu Raya, <span class="blank">&nbsp;</span></td>
            </tr>
            <tr>
                <td><div class="signature-line">( <span class="blank">&nbsp;</span> )</div></td>
                <td><div class="signature-line">( <span class="blank">&nbsp;</span> )</div></td>
                <td><div class="signature-line">CV SBT Industrial</div></td>
            </tr>
        </table>
    </div>
</body>
</html>

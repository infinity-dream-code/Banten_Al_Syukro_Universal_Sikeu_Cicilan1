<script>
    (function (window) {
        const BULAN = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        function formatPeriodeLabel(periode) {
            const raw = (periode == null ? '' : String(periode)).trim();
            if (!/^\d{6}$/.test(raw)) return '';
            const month = parseInt(raw.substring(4, 6), 10);
            if (month < 1 || month > 12) return '';
            return BULAN[month - 1] + ' ' + raw.substring(0, 4);
        }

        function formatMoneyPlain(amount) {
            const value = Number(amount) || 0;
            return value.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
        }

        function formatTanggalShort(value) {
            if (!value || value === '0000-00-00 00:00:00') {
                return new Date().toLocaleDateString('en-GB', {
                    day: '2-digit', month: 'short', year: 'numeric'
                });
            }
            const parsed = new Date(value);
            if (Number.isNaN(parsed.getTime())) {
                return String(value);
            }
            return parsed.toLocaleDateString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric'
            });
        }

        function terbilang(angka) {
            const nilai = Math.floor(Math.abs(Number(angka) || 0));
            if (nilai === 0) return 'Nol Rupiah';

            const satuan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];

            function toWords(n) {
                n = Math.floor(n);
                if (n < 12) return satuan[n];
                if (n < 20) return satuan[n - 10] + ' Belas';
                if (n < 100) return satuan[Math.floor(n / 10)] + ' Puluh' + (n % 10 ? ' ' + satuan[n % 10] : '');
                if (n < 200) return 'Seratus' + (n % 100 ? ' ' + toWords(n % 100) : '');
                if (n < 1000) return satuan[Math.floor(n / 100)] + ' Ratus' + (n % 100 ? ' ' + toWords(n % 100) : '');
                if (n < 2000) return 'Seribu' + (n % 1000 ? ' ' + toWords(n % 1000) : '');
                if (n < 1000000) return toWords(Math.floor(n / 1000)) + ' Ribu' + (n % 1000 ? ' ' + toWords(n % 1000) : '');
                if (n < 1000000000) return toWords(Math.floor(n / 1000000)) + ' Juta' + (n % 1000000 ? ' ' + toWords(n % 1000000) : '');
                if (n < 1000000000000) return toWords(Math.floor(n / 1000000000)) + ' Miliar' + (n % 1000000000 ? ' ' + toWords(n % 1000000000) : '');
                return toWords(Math.floor(n / 1000000000000)) + ' Triliun' + (n % 1000000000000 ? ' ' + toWords(n % 1000000000000) : '');
            }

            return (toWords(nilai) + ' Rupiah').replace(/\s+/g, ' ').trim();
        }

        function deskripsiPembayaran(item) {
            const nama = String(item.BILLNM || item.billnm || '-').trim();
            const periode = formatPeriodeLabel(item.BILLAC || item.BTA || item.billac || item.bta || '');
            if (!periode) return nama;
            // "SPP Bulan Agustus 2026"
            if (/bulan/i.test(nama)) return nama + ' ' + periode;
            return nama + ' Bulan ' + periode;
        }

        function padFaktur(value, width) {
            const digits = String(value == null ? '' : value).replace(/\D/g, '');
            if (!digits) return '-';
            return digits.padStart(width || 8, '0');
        }

        /**
         * Body kuitansi gaya Al Syukro (BUKTI PEMBAYARAN).
         * options: { siswa, tagihans, bank, biayaLayanan, nomor, tanggal, tandaTangan, userName, formatMetode }
         */
        window.buildKuitansiAlSyukroBody = function (options) {
            options = options || {};
            const siswa = options.siswa || {};
            const tagihans = Array.isArray(options.tagihans) ? options.tagihans : [];
            const formatMetode = typeof options.formatMetode === 'function'
                ? options.formatMetode
                : function (v) { return v || '-'; };

            const namaSiswa = siswa.NMCUST || siswa.nmcust || '-';
            const kelas = String((siswa.DESC02 || '') + ' ' + (siswa.DESC03 || '')).trim() || '-';
            const unit = siswa.CODE02 || siswa.code02 || '-';
            const first = tagihans[0] || {};
            const paymentBank = options.bank || first.FIDBANK || '';
            const biayaLayanan = Number(options.biayaLayanan || 0);

            let totalNilai = 0;
            tagihans.forEach(function (item) {
                totalNilai += Number(
                    item.NOMINAL_BAYAR !== undefined && item.NOMINAL_BAYAR !== null
                        ? item.NOMINAL_BAYAR
                        : (item.BILLPAID || item.BILLAM || 0)
                );
            });

            const tanggalSumber = options.tanggal || first.PAIDDT || first.PAIDDT_ISO || new Date();
            const tanggalLabel = formatTanggalShort(tanggalSumber);
            const nomor = options.nomor
                || first.TRANSNO
                || first.BILL_TRANSNO
                || first.NOREFF
                || first.BILLCD
                || ('CR' + padFaktur(first.AA || siswa.CUSTID || '', 6));

            const hLineOnly = {
                hLineWidth: function (i, node) {
                    if (i === 0 || i === 1 || i === node.table.body.length) return 1;
                    return 0.4;
                },
                vLineWidth: function () { return 0; },
                paddingLeft: function () { return 4; },
                paddingRight: function () { return 4; },
                paddingTop: function () { return 4; },
                paddingBottom: function () { return 4; },
            };

            const infoTable = {
                table: {
                    widths: ['22%', '33%', '15%', '30%'],
                    body: [
                        [
                            { text: 'Telah Diterima Dari', bold: false },
                            { text: ': ' + namaSiswa },
                            { text: 'Nomor' },
                            { text: ': ' + nomor },
                        ],
                        [
                            { text: 'Kelas' },
                            { text: ': ' + kelas },
                            { text: 'Tanggal' },
                            { text: ': ' + tanggalLabel },
                        ],
                        [
                            { text: 'Unit' },
                            { text: ': ' + unit },
                            { text: '' },
                            { text: '' },
                        ],
                    ],
                },
                layout: 'noBorders',
                margin: [0, 4, 0, 8],
                fontSize: 10,
            };

            const tableBody = [[
                { text: 'Faktur No.', bold: true },
                { text: 'Untuk Pembayaran', bold: true },
                { text: 'Discount', bold: true, alignment: 'right' },
                { text: 'Nilai', bold: true, alignment: 'right' },
            ]];

            tagihans.forEach(function (item) {
                const nilai = Number(
                    item.NOMINAL_BAYAR !== undefined && item.NOMINAL_BAYAR !== null
                        ? item.NOMINAL_BAYAR
                        : (item.BILLPAID || item.BILLAM || 0)
                );
                tableBody.push([
                    { text: padFaktur(item.AA || item.BILLCD || '', 8) },
                    { text: deskripsiPembayaran(item) },
                    { text: formatMoneyPlain(0), alignment: 'right' },
                    { text: formatMoneyPlain(nilai), alignment: 'right' },
                ]);
            });

            if (!tagihans.length) {
                tableBody.push([
                    { text: '-' },
                    { text: '-' },
                    { text: formatMoneyPlain(0), alignment: 'right' },
                    { text: formatMoneyPlain(0), alignment: 'right' },
                ]);
            }

            const detailTable = {
                table: {
                    widths: ['18%', '*', '18%', '22%'],
                    body: tableBody,
                },
                layout: hLineOnly,
                margin: [0, 0, 0, 10],
                fontSize: 10,
            };

            const grandTotal = totalNilai + biayaLayanan;
            const tandaTangan = options.tandaTangan
                || (window.PDF_KOP_ASSETS && window.PDF_KOP_ASSETS.ttdLogo)
                || null;
            const userName = @json(config('app.nama_ttd_kuitansi', 'Cut Tia Andani, S.Ak.'));

            const footerBlock = {
                columns: [
                    {
                        width: '55%',
                        stack: [
                            { text: terbilang(grandTotal), italics: true, margin: [0, 0, 0, 16] },
                            tandaTangan
                                ? { image: tandaTangan, width: 90, margin: [0, 0, 0, 2] }
                                : { text: '\n\n\n', margin: [0, 0, 0, 2] },
                            {
                                text: userName,
                                decoration: 'underline',
                                margin: [0, 0, 0, 0],
                            },
                        ],
                    },
                    {
                        width: '45%',
                        table: {
                            widths: ['55%', '45%'],
                            body: [
                                [
                                    { text: 'Sub Total', alignment: 'left' },
                                    { text: 'Rp ' + formatMoneyPlain(totalNilai), alignment: 'right' },
                                ],
                                [
                                    { text: 'Biaya Lainnya', alignment: 'left' },
                                    { text: formatMoneyPlain(biayaLayanan), alignment: 'right' },
                                ],
                                [
                                    {
                                        text: 'Total',
                                        bold: true,
                                        alignment: 'left',
                                        border: [false, true, false, false],
                                        margin: [0, 4, 0, 0],
                                    },
                                    {
                                        text: formatMoneyPlain(grandTotal),
                                        bold: true,
                                        alignment: 'right',
                                        border: [false, true, false, false],
                                        margin: [0, 4, 0, 0],
                                    },
                                ],
                            ],
                        },
                        layout: {
                            hLineWidth: function (i) { return i === 2 ? 1 : 0; },
                            vLineWidth: function () { return 0; },
                            paddingLeft: function () { return 2; },
                            paddingRight: function () { return 2; },
                            paddingTop: function () { return 2; },
                            paddingBottom: function () { return 2; },
                        },
                        fontSize: 10,
                    },
                ],
                columnGap: 12,
                margin: [0, 4, 0, 0],
            };

            // unused but kept for future (metode label if needed)
            void formatMetode;
            void paymentBank;

            return [infoTable, detailTable, footerBlock];
        };

        window.KUITANSI_ALSYUKRO_TITLE = 'BUKTI PEMBAYARAN';
        // Web tagihan: .sheet max-width 800px, cetak A4 margin 12mm
        window.KUITANSI_ALSYUKRO_PAGE_SIZE = 'A4';
        window.KUITANSI_ALSYUKRO_PAGE_MARGINS = [34, 34, 34, 34];
        window.KUITANSI_ALSYUKRO_PDF_OPTIONS = {
            titleUnderline: true,
            skipFooter: true,
            pageSize: window.KUITANSI_ALSYUKRO_PAGE_SIZE,
            pageMargins: window.KUITANSI_ALSYUKRO_PAGE_MARGINS,
        };

        /**
         * Cetak kuitansi HTML identik web-tagihan (800px sheet, A4 print).
         * options sama dengan buildKuitansiAlSyukroBody.
         */
        window.printKuitansiAlSyukro = function (options) {
            options = options || {};
            const assets = window.PDF_KOP_ASSETS || {};
            const siswa = options.siswa || {};
            const tagihans = Array.isArray(options.tagihans) ? options.tagihans : [];
            const namaSiswa = siswa.NMCUST || siswa.nmcust || '-';
            const kelas = String((siswa.DESC02 || '') + ' ' + (siswa.DESC03 || '')).trim() || '-';
            const unit = siswa.CODE02 || siswa.code02 || '-';
            const first = tagihans[0] || {};
            const biayaLayanan = Number(options.biayaLayanan || 0);

            let totalNilai = 0;
            const rowsHtml = tagihans.map(function (item) {
                const nilai = Number(
                    item.NOMINAL_BAYAR !== undefined && item.NOMINAL_BAYAR !== null
                        ? item.NOMINAL_BAYAR
                        : (item.BILLPAID || item.BILLAM || 0)
                );
                totalNilai += nilai;
                return '<tr>'
                    + '<td>' + padFaktur(item.AA || item.BILLCD || '', 8) + '</td>'
                    + '<td>' + deskripsiPembayaran(item) + '</td>'
                    + '<td class="r">' + formatMoneyPlain(0) + '</td>'
                    + '<td class="r">' + formatMoneyPlain(nilai) + '</td>'
                    + '</tr>';
            }).join('') || '<tr><td>-</td><td>-</td><td class="r">0.00</td><td class="r">0.00</td></tr>';

            const grandTotal = totalNilai + biayaLayanan;
            const tanggalLabel = formatTanggalShort(options.tanggal || first.PAIDDT || first.PAIDDT_ISO || new Date());
            const nomor = options.nomor
                || first.TRANSNO
                || first.BILL_TRANSNO
                || first.NOREFF
                || first.BILLCD
                || ('CR' + padFaktur(first.AA || siswa.CUSTID || '', 6));
            const ttd = options.tandaTangan
                || assets.ttdLogo
                || '';
            const namaTtd = @json(config('app.nama_ttd_kuitansi', 'Cut Tia Andani, S.Ak.'));
            const namaInstansi = String(assets.namaInstansi || 'AL SYUKRO UNIVERSAL').toUpperCase();
            const alamat = assets.alamat || '';
            const logoSchool = assets.schoolLogo || '';
            const logoEdunesia = assets.edunesiaLogo || '';
            const logoDompet = assets.dompetLogo || '';

            const html = `<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<title>Bukti Pembayaran ${namaSiswa} | Al-Syukro</title>
<style>
*{box-sizing:border-box}
body{font-family:Verdana,Arial,Helvetica,sans-serif;font-size:13px;color:#111;margin:0;background:#f3f4f6}
.actions{max-width:800px;margin:16px auto 0;display:flex;gap:8px;justify-content:flex-end}
.actions button{padding:9px 16px;border-radius:8px;border:1px solid #14532d;background:#15803d;color:#fff;font-weight:600;cursor:pointer}
.actions button.ghost{background:#fff;color:#14532d}
.sheet{max-width:800px;margin:12px auto 24px;background:#fff;padding:28px 32px;box-shadow:0 4px 18px rgba(0,0,0,.08)}
.kop{width:100%;border-collapse:collapse;margin-bottom:6px}
.kop td{vertical-align:middle}
.kop .brand{text-align:center}
.kop h2{margin:0;font-size:18px;letter-spacing:.02em}
.kop .alamat{margin-top:4px;font-size:12px}
.kop img.school{max-height:72px;display:block;margin:auto}
.kop img.partner{max-height:38px;max-width:84px}
.partners{width:100%;border-collapse:collapse}
.partners td{text-align:center;padding:0 4px}
.double-hr{margin:8px 0 12px}
.double-hr .bold{height:3px;background:#000}
.double-hr .thin{height:1px;background:#666;margin-top:2px}
h3.title{text-align:center;margin:10px 0 14px;font-size:16px;letter-spacing:.04em;text-decoration:underline}
table.info,table.items,table.foot,table.totals{width:100%;border-collapse:collapse}
table.info td{padding:3px 4px;vertical-align:top;font-size:13px}
table.info td.lbl{width:22%}
table.info td.val{width:33%}
table.info td.lbl2{width:15%}
table.info td.val2{width:30%}
table.items{margin-top:8px}
table.items th,table.items td{padding:8px 6px;border-top:1px solid #000;border-bottom:1px solid #000;font-size:13px}
table.items th{text-align:left;font-weight:700;border-bottom:1px solid #999}
table.items td.r,table.items th.r{text-align:right}
table.foot{margin-top:14px}
table.foot td{vertical-align:top}
.terbilang{font-style:italic;margin-bottom:14px}
.ttd img{max-height:70px;margin:8px 0}
.ttd .nama{text-decoration:underline}
table.totals td{padding:3px 2px;font-size:13px}
table.totals td.r{text-align:right}
table.totals tr.grand td{border-top:1px solid #000;padding-top:6px;font-weight:700}
@media print{
  body{background:#fff}
  .sheet{box-shadow:none;margin:0;max-width:none;padding:0}
  .actions{display:none}
  @page{size:A4;margin:12mm}
}
</style></head><body>
<div class="actions">
  <button type="button" class="ghost" onclick="window.close()">Tutup</button>
  <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
</div>
<div class="sheet">
  <table class="kop"><tr>
    <td width="18%" align="center">${logoSchool ? `<img class="school" src="${logoSchool}" alt="logo">` : ''}</td>
    <td width="54%" class="brand"><h2>${namaInstansi}</h2><div class="alamat">${alamat}</div></td>
    <td width="28%"><table class="partners"><tr>
      <td>${logoEdunesia ? `<img class="partner" src="${logoEdunesia}" alt="edunesia">` : ''}</td>
      <td>${logoDompet ? `<img class="partner" src="${logoDompet}" alt="dompet">` : ''}</td>
    </tr></table></td>
  </tr></table>
  <div class="double-hr"><div class="bold"></div><div class="thin"></div></div>
  <h3 class="title">BUKTI PEMBAYARAN</h3>
  <table class="info">
    <tr><td class="lbl">Telah Diterima Dari</td><td class="val">: <strong>${namaSiswa}</strong></td><td class="lbl2">Nomor</td><td class="val2">: <strong>${nomor}</strong></td></tr>
    <tr><td class="lbl">Kelas</td><td class="val">: <strong>${kelas}</strong></td><td class="lbl2">Tanggal</td><td class="val2">: <strong>${tanggalLabel}</strong></td></tr>
    <tr><td class="lbl">Unit</td><td class="val">: <strong>${unit}</strong></td><td class="lbl2"></td><td class="val2"></td></tr>
  </table>
  <table class="items">
    <thead><tr><th style="width:18%">Faktur No.</th><th>Untuk Pembayaran</th><th class="r" style="width:18%">Discount</th><th class="r" style="width:22%">Nilai</th></tr></thead>
    <tbody>${rowsHtml}</tbody>
  </table>
  <table class="foot"><tr>
    <td width="55%">
      <div class="terbilang">${terbilang(grandTotal)}</div>
      <div class="ttd">${ttd ? `<img src="${ttd}" alt="ttd">` : '<br><br><br>'}<div class="nama">${namaTtd}</div></div>
    </td>
    <td width="45%">
      <table class="totals">
        <tr><td>Sub Total</td><td class="r">Rp ${formatMoneyPlain(totalNilai)}</td></tr>
        <tr><td>Biaya Lainnya</td><td class="r">${formatMoneyPlain(biayaLayanan)}</td></tr>
        <tr class="grand"><td>Total</td><td class="r">${formatMoneyPlain(grandTotal)}</td></tr>
      </table>
    </td>
  </tr></table>
</div>
</body></html>`;

            const win = window.open('', '_blank');
            if (!win) {
                alert('Popup diblokir. Izinkan pop-up untuk mencetak kuitansi.');
                return;
            }
            win.document.open();
            win.document.write(html);
            win.document.close();
        };
    })(window);
</script>

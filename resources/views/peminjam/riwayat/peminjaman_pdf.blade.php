<!DOCTYPE html>
<html>
<head>
    <title>Bukti Peminjaman - {{ $peminjaman->nama_pemilik }}</title>
    <style>
        @page { margin: 0; }
        body { 
            font-family: 'Inter', 'Segoe UI', Helvetica, Arial, sans-serif; 
            font-size: 11px; 
            color: #2d3436; 
            line-height: 1.5; 
            margin: 0;
            padding: 40px;
            background-color: #fff;
        }

        .accent-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 8px;
            height: 100%;
            background: #1a1a1a;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }
        .brand-logo { float: left; }
        .brand-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin: 0;
            color: #1a1a1a;
            text-transform: uppercase;
        }
        .brand-sub {
            font-size: 9px;
            color: #95a5a6;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 2px;
        }
        .doc-meta { float: right; text-align: right; }
        .doc-label {
            font-size: 10px;
            font-weight: 600;
            color: #d4af37;
            text-transform: uppercase;
            margin: 0;
        }
        .doc-number { font-size: 16px; font-weight: 700; margin: 0; }

        .grid-container { width: 100%; margin-bottom: 30px; border-spacing: 0; }
        .section-title {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #b2bec3;
            letter-spacing: 1px;
            margin-bottom: 12px;
            border-bottom: 1px solid #f1f1f1;
            padding-bottom: 5px;
        }

        .info-table { width: 100%; margin-bottom: 10px; }
        .info-table td { padding: 4px 0; vertical-align: top; }
        .label { color: #636e72; width: 100px; font-size: 10px; }
        .value { font-weight: 600; color: #2d3436; }
        
        .badge {
            display: inline-block;
            padding: 3px 10px;
            background: #f1f2f6;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th {
            background-color: #f8f9fa;
            color: #636e72;
            padding: 12px 10px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            border-top: 1px solid #eee;
            border-bottom: 2px solid #1a1a1a;
        }
        .data-table td { padding: 15px 10px; border-bottom: 1px solid #eee; font-size: 11px; }
        .item-code { font-family: monospace; color: #d4af37; font-weight: bold; }
        .item-name { font-weight: 700; font-size: 12px; display: block; }

        .notes-box {
            background: #fdfdfd;
            border: 1px solid #f1f1f1;
            padding: 15px;
            border-radius: 8px;
            font-style: italic;
            color: #636e72;
            margin-top: 30px;
        }
        .signature-section { margin-top: 50px; width: 100%; }
        .sig-box { width: 200px; text-align: center; }
        .sig-space { height: 60px; }
        .sig-name {
            font-weight: 700;
            border-bottom: 1.5px solid #1a1a1a;
            padding-bottom: 4px;
            text-transform: uppercase;
            font-size: 10px;
        }
        .clear { clear: both; }

        .print-footer {
            position: absolute;
            bottom: 40px;
            width: calc(100% - 80px);
            text-align: center;
            font-size: 8px;
            color: #b2bec3;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="accent-bar"></div>

    <div class="header">
        <div class="brand-logo">
            <h1 class="brand-name">Harmonic Studio</h1>
            <p class="brand-sub">Premium Gear & Instrument Rental</p>
        </div>
        <div class="doc-meta">
            <p class="doc-label">Bukti Peminjaman Resmi</p>
            <p class="doc-number">#{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</p>
            <div class="badge" style="margin-top: 5px;">{{ $peminjaman->status }}</div>
        </div>
        <div class="clear"></div>
    </div>

    <table class="grid-container">
        <tr>
            <td width="50%" style="padding-right: 20px; vertical-align: top;">
                <div class="section-title">Informasi Peminjam</div>
                <table class="info-table">
                    <tr>
                        <td class="label">Nama</td>
                        <td class="value">{{ $peminjaman->nama_pemilik }}</td>
                    </tr>
                    <tr>
                        <td class="label">ID Member</td>
                        <td class="value">HS-{{ $peminjaman->id_user }}</td>
                    </tr>
                    <tr>
                        <td class="label">Kontak</td>
                        <td class="value">{{ $peminjaman->telepon_pemilik }}</td>
                    </tr>
                </table>
            </td>
            <td width="50%" style="vertical-align: top;">
                <div class="section-title">Detail Jadwal & Validasi</div>
                <table class="info-table">
                    <tr>
                        <td class="label">Tgl Pinjam</td>
                        <td class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }} <span style="font-weight: normal; color: #95a5a6;">({{ $peminjaman->jam_pinjam }})</span></td>
                    </tr>
                    <tr>
                        <td class="label">Tgl Kembali</td>
                        <td class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }} <span style="font-weight: normal; color: #95a5a6;">({{ $peminjaman->jam_kembali }})</span></td>
                    </tr>
                    @if($peminjaman->tanggal_kembali_baru)
                    <tr>
                        <td class="label">Perpanjangan</td>
                        <td class="value" style="color: #d4af37;">S/D {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali_baru)->format('d M Y') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="label" style="padding-top: 8px;">Dikonfirmasi</td>
                        <td class="value" style="padding-top: 8px; color: #0984e3;">{{ $peminjaman->confirmedBy->name ?? 'Administrator' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="section-title">Daftar Inventaris</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Kode Asset</th>
                <th width="45%">Nama Alat</th>
                <th width="15%" style="text-align: center;">Jumlah</th>
                <th width="15%">Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman->items as $index => $item)
            <tr>
                <td style="color: #b2bec3;">{{ $index + 1 }}</td>
                <td class="item-code">{{ $item->kode_barang }}</td>
                <td>
                    <span class="item-name">{{ $peminjaman->alat->nama_alat }}</span>
                    <span style="font-size: 9px; color: #95a5a6;">Professional Grade Instrument</span>
                </td>
                <td style="text-align: center; font-weight: bold;">1 Unit</td>
                <td>
                    <span style="font-size: 10px; font-weight: 700; color: #27ae60;">
                        {{ strtoupper($peminjaman->kondisi_barang ?? 'BAIK') }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="notes-box">
        <span style="display: block; font-weight: 700; font-style: normal; font-size: 9px; text-transform: uppercase; margin-bottom: 5px; color: #1a1a1a;">Catatan Petugas:</span>
        {{ $peminjaman->catatan_petugas ?? 'Harap menjaga kebersihan dan keamanan alat. Kerusakan yang terjadi selama masa peminjaman menjadi tanggung jawab peminjam sepenuhnya.' }}
    </div>

    <div class="signature-section">
        <div class="sig-box" style="float: left;">
            <p style="margin-bottom: 5px; color: #95a5a6;">Peminjam Alat,</p>
            <div class="sig-space"></div>
            <div class="sig-name">{{ $peminjaman->nama_pemilik }}</div>
        </div>
        
        <div class="sig-box" style="float: right;">
            <p style="margin-bottom: 5px; color: #95a5a6;">Malang, {{ date('d F Y') }}</p>
            <div class="sig-space"></div>
            <div class="sig-name">{{ $peminjaman->confirmedBy->name ?? 'Petugas'}}</div>
            <p style="font-size: 8px; color: #b2bec3; margin-top: 4px;">Studio Officer</p>
        </div>
        <div class="clear"></div>
    </div>

    <div class="print-footer">
        Harap simpan bukti digital ini sebagai referensi pengambilan dan pengembalian alat.<br>
        Harmonic Studio - Malang, Jawa Timur | Printed: {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>
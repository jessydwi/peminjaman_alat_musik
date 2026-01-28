<!DOCTYPE html>
<html>
<head>
    <title>INTERNAL LOG - {{ $peminjaman->id }}</title>
    <style>
        @page { margin: 0; }
        body { 
            font-family: 'Inter', 'Segoe UI', Helvetica, Arial, sans-serif; 
            color: #1a1a1a; 
            line-height: 1.4; 
            font-size: 10px; 
            margin: 0;
            background-color: #fff;
        }

        /* Border Keamanan Dokumen */
        .page-border {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            border: 15px solid #1a1a1a;
            z-index: -1;
        }

        .watermark {
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 100px;
            color: rgba(0, 0, 0, 0.03);
            z-index: -1000;
            font-weight: 900;
            white-space: nowrap;
        }

        .container { padding: 45px; }

        /* Header Modern */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1a1a1a;
        }
        .header-left { float: left; width: 60%; }
        .header-right { float: right; width: 38%; text-align: right; }

        .internal-badge {
            background: #1a1a1a;
            color: #fff;
            padding: 4px 10px;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 9px;
            text-transform: uppercase;
        }

        .status-indicator {
            display: inline-block;
            padding: 4px 15px;
            background: #f1f2f6;
            border-radius: 20px;
            font-weight: bold;
            color: #2d3436;
            margin-top: 10px;
            border: 1px solid #dfe6e9;
        }

        /* Grid System */
        .section-title { 
            font-size: 10px;
            font-weight: 800; 
            background: #1a1a1a; 
            color: white;
            padding: 6px 12px; 
            margin: 20px 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .info-table td { 
            padding: 8px; 
            border-bottom: 1px solid #f1f1f1; 
            vertical-align: top;
        }
        .label { color: #636e72; text-transform: uppercase; font-size: 8px; font-weight: 700; width: 120px; }
        .value { font-weight: 600; color: #1a1a1a; }

        /* Gear Table - Compact & Focused */
        .gear-table th { 
            background-color: #f8f9fa; 
            color: #1a1a1a; 
            padding: 10px; 
            text-align: left; 
            font-size: 8px;
            text-transform: uppercase;
            border-bottom: 2px solid #1a1a1a;
        }
        .gear-table td { 
            padding: 10px; 
            border-bottom: 1px solid #eee; 
        }
        .sku-code { font-family: 'Courier New', monospace; font-weight: bold; color: #d4af37; }

        .notes-area {
            background: #fcfcfc;
            border: 1px solid #eee;
            padding: 15px;
            margin-top: 10px;
        }

        /* Alert Overdue */
        .overdue-banner {
            background: #c53030;
            color: white;
            padding: 10px;
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
            text-transform: uppercase;
        }

        /* Signatures */
        .footer-sig { margin-top: 50px; }
        .sig-box { float: left; width: 32%; text-align: center; }
        .sig-name { 
            margin-top: 60px; 
            font-weight: 800; 
            text-transform: uppercase; 
            border-bottom: 1px solid #1a1a1a;
            display: inline-block;
            width: 80%;
            padding-bottom: 3px;
        }
        .sig-role { font-size: 8px; color: #95a5a6; margin-top: 5px; font-weight: bold; }
        .clear { clear: both; }

        .audit-trail {
            margin-top: 60px;
            text-align: center;
            font-size: 7px;
            color: #b2bec3;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="page-border"></div>
    <div class="watermark">STRICTLY INTERNAL</div>

    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="internal-badge">Logistik Inventaris</div>
                <h1 style="margin:8px 0 0 0; font-size: 24px; letter-spacing: -1px;">HARMONIC STUDIO</h1>
                <p style="margin:0; color: #95a5a6; font-size: 9px;">Sistem Kontrol Aset & Manajemen Pengembalian</p>
            </div>
            <div class="header-right">
                <div class="status-indicator">STATUS: {{ strtoupper($peminjaman->status) }}</div>
                <p style="margin:10px 0 0 0;"><strong>ID:</strong> INT/{{ date('Y') }}/{{ $peminjaman->id }}</p>
                <p style="margin:0;"><strong>Tgl Cetak:</strong> {{ date('d/m/Y H:i') }}</p>
            </div>
            <div class="clear"></div>
        </div>

        <div class="section-title">I. Profil Pengguna & Verifikasi</div>
        <table class="info-table">
            <tr>
                <td class="label">Penyewa Utama</td>
                <td class="value">{{ $peminjaman->nama_pemilik }} (UID: {{ $peminjaman->id_user }})</td>
                <td class="label">Status Verifikasi</td>
                <td class="value" style="color: green;">✓ IDENTITAS TERVERIFIKASI</td>
            </tr>
            <tr>
                <td class="label">Kontak / WA</td>
                <td class="value">{{ $peminjaman->telepon_pemilik }}</td>
                <td class="label">Email Aktif</td>
                <td class="value">{{ $peminjaman->email_pemilik }}</td>
            </tr>
        </table>

        <div class="section-title">II. Kontrol Waktu Operasional</div>
        <table class="info-table">
            <tr>
                <td class="label">Check-Out Alat</td>
                <td class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }} | {{ $peminjaman->jam_pinjam }}</td>
                <td class="label">Batas Kembali (SOP)</td>
                <td class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d F Y') }} | {{ $peminjaman->jam_kembali }}</td>
            </tr>
            @if($peminjaman->tanggal_kembali_baru)
            <tr style="background: #fff5f5;">
                <td class="label" style="color:#c53030;">Deadline Baru</td>
                <td class="value" style="color:#c53030;">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali_baru)->format('d F Y') }}</td>
                <td class="label">Otoritas Perpanjang</td>
                <td class="value">{{ $peminjaman->confirmedBy->name ?? 'SYSTEM' }}</td>
            </tr>
            @endif
        </table>

        <div class="section-title">III. Manifes Asset (Tanpa Nilai Komersial)</div>
        <table class="gear-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Barcode/SKU</th>
                    <th width="45%">Deskripsi Asset</th>
                    <th width="15%">Kondisi Keluar</th>
                    <th width="15%">Posisi Aset</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="sku-code">{{ $item->kode_barang }}</td>
                    <td>
                        <div style="font-weight: bold; font-size: 11px;">{{ $peminjaman->alat->nama_alat }}</div>
                        <div style="font-size: 8px; color: #95a5a6;">Harmonic Inventory Division</div>
                    </td>
                    <td>{{ strtoupper($peminjaman->kondisi_barang ?? 'PREMIUM') }}</td>
                    <td style="font-weight: bold;">EXTERNAL</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="section-title">IV. Observasi Petugas & Riwayat</div>
        <div class="notes-area">
            <div style="margin-bottom: 8px;">
                <span class="label">Catatan User:</span> 
                <span class="value">{{ $peminjaman->catatan ?? 'N/A' }}</span>
            </div>
            <hr style="border:0; border-top: 1px solid #eee;">
            <div style="margin-top: 8px;">
                <span class="label">Instruksi Internal:</span> 
                <span class="value">{{ $peminjaman->catatan_petugas ?? 'Pastikan alat dicek kembali menggunakan teknisi saat masuk.' }}</span>
            </div>
        </div>

        @if($peminjaman->status == 'terlambat')
        <div class="overdue-banner">
            PERINGATAN: ASET OVERDUE - SEGERA HUBUNGI UNIT KOLEKTIF & KEAMANAN
        </div>
        @endif

        <div class="footer-sig">
            <div class="sig-box">
                <p style="margin:0;">Diserahkan Oleh,</p>
                <div class="sig-name">{{ auth()->user()->name }}</div>
                <div class="sig-role">WHS ADMIN - {{ auth()->user()->id }}</div>
            </div>

            <div class="sig-box" style="margin-left:2%;">
                <p style="margin:0;">Otoritas Verifikasi,</p>
                <div class="sig-name">{{ $peminjaman->confirmedBy->name ?? '.................' }}</div>
                <div class="sig-role">SUPERVISOR ON DUTY</div>
            </div>

            <div class="sig-box" style="float:right;">
                <p style="margin:0;">Penerima (Klien),</p>
                <div class="sig-name">{{ $peminjaman->nama_pemilik }}</div>
                <div class="sig-role">EXTERNAL CLIENT</div>
            </div>
            <div class="clear"></div>
        </div>

        <div class="audit-trail">
            SISTEM INFORMASI INVENTARIS HARMONIC STUDIO | DOKUMEN INI SAH TANPA STEMPEL BASAH JIKA DICETAK MELALUI JARINGAN INTERNAL STUDIO.
        </div>
    </div>
</body>
</html>
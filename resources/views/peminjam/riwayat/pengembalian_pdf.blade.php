<!DOCTYPE html>
<html>
<head>
    <title>Bukti Pengembalian Alat - {{ $peminjaman->id }}</title>
    <style>
        @page { margin: 0.8cm; }
        body { 
            font-family: 'Helvetica', Arial, sans-serif; 
            color: #2d3436; 
            line-height: 1.5; 
            font-size: 11px;
            margin: 0;
            padding: 10px;
        }
        .header { 
            border-bottom: 3px double #2d3436; 
            padding-bottom: 10px; 
            margin-bottom: 20px; 
            text-align: center;
        }
        .brand-name { font-size: 22px; font-weight: bold; color: #000; text-transform: uppercase; margin: 0; }
        .doc-type { 
            display: inline-block;
            background: #27ae60; 
            color: #fff; 
            padding: 4px 15px; 
            border-radius: 20px; 
            font-weight: bold; 
            margin-top: 5px;
            font-size: 10px;
        }
        
        .section-title { 
            background: #f8f9fa; 
            padding: 6px 10px; 
            font-weight: bold; 
            border-bottom: 1px solid #dee2e6;
            margin: 15px 0 10px 0; 
            text-transform: uppercase; 
            font-size: 10px; 
            color: #2d3436;
        }
        
        table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 5px; vertical-align: top; }
        .label { color: #636e72; width: 130px; font-weight: bold; }
        
        .data-table th { 
            background: #2d3436; 
            color: #fff; 
            padding: 10px; 
            text-align: left; 
            font-size: 10px;
        }
        .data-table td { padding: 10px; border-bottom: 1px solid #eee; }

        .summary-box { 
            border: 1px solid #eee; 
            background: #fdfdfd;
            padding: 15px; 
            margin-top: 10px; 
            border-radius: 8px;
        }
        
        .foto-container { margin-top: 20px; text-align: center; border: 1px dashed #ccc; padding: 10px; border-radius: 8px; }
        .bukti-img { max-height: 180px; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }

        .footer { margin-top: 40px; }
        .sig-box { float: left; width: 40%; text-align: center; }
        .sig-box-right { float: right; width: 40%; text-align: center; }
        .sig-space { height: 60px; }
        .sig-name { font-weight: bold; text-decoration: underline; text-transform: uppercase; font-size: 12px; }
        .clear { clear: both; }
        
        .badge { padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 9px; }
        .status-rusak { color: #fff; background: #e74c3c; }
        .status-baik { color: #fff; background: #2ecc71; }
        .status-telat { color: #fff; background: #f39c12; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="brand-name">Harmonic Studio</h1>
        <p style="margin: 2px 0; font-size: 10px; color: #636e72;">Laboratorium Musik & Inventaris Alat Kesenian</p>
        <div class="doc-type">BUKTI RESMI PENGEMBALIAN (PEMINJAM)</div>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">No. Transaksi</td>
            <td>: <strong>#{{ $peminjaman->id }}</strong></td>
            <td class="label">Nama Peminjam</td>
            <td>: {{ $peminjaman->user->name ?? $peminjaman->nama_pemilik }}</td>
        </tr>
        <tr>
            <td class="label">ID Member</td>
            <td>: HS-{{ $peminjaman->id_user ?? $peminjaman->user_id }}</td>
            <td class="label">Waktu Kembali</td>
            <td>: {{ \Carbon\Carbon::parse($peminjaman->pengembalian->tanggal_dikembalikan ?? now())->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
    </table>

    <div class="section-title">I. Detail Inventaris & Kondisi</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="20%">Kode Aset</th>
                <th width="50%">Nama Barang / Spesifikasi</th>
                <th width="30%">Kondisi Pengembalian</th>
            </tr>
        </thead>
        <tbody>
            {{-- Mengambil data dari relasi items jika ada, jika tidak ambil data alat langsung dari peminjaman --}}
            @if($peminjaman->items && $peminjaman->items->count() > 0)
                @foreach($peminjaman->items as $unit)
                <tr>
                    <td style="font-family: monospace; font-weight: bold;">{{ $unit->kode_barang }}</td>
                    <td>{{ $peminjaman->alat->nama_alat ?? $peminjaman->nama_alat }}</td>
                    <td>
                        <span class="badge {{ ($peminjaman->pengembalian->kondisi_barang ?? 'baik') == 'baik' ? 'status-baik' : 'status-rusak' }}">
                            {{ strtoupper($peminjaman->pengembalian->kondisi_barang ?? 'BAIK') }}
                        </span>
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td style="font-family: monospace; font-weight: bold;">{{ $peminjaman->kode_barang ?? ($peminjaman->alat->kode_alat ?? '-') }}</td>
                    <td>{{ $peminjaman->alat->nama_alat ?? $peminjaman->nama_alat }}</td>
                    <td>
                        <span class="badge {{ ($peminjaman->pengembalian->kondisi_barang ?? 'baik') == 'baik' ? 'status-baik' : 'status-rusak' }}">
                            {{ strtoupper($peminjaman->pengembalian->kondisi_barang ?? 'BAIK') }}
                        </span>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="section-title">II. Ringkasan Administrasi</div>
    <div class="summary-box">
        <table class="info-table">
            <tr>
                <td class="label">Status Waktu</td>
                <td>: 
                    @php
                        $deadline = \Carbon\Carbon::parse($peminjaman->tanggal_kembali);
                        $actual = \Carbon\Carbon::parse($peminjaman->pengembalian->tanggal_dikembalikan ?? now());
                    @endphp
                    @if($actual->gt($deadline))
                        <span class="badge status-telat">TERLAMBAT</span>
                    @else
                        <span class="badge status-baik">TEPAT WAKTU</span>
                    @endif
                </td>
                <td class="label">Total Denda</td>
                <td style="color: #e74c3c; font-weight: bold;">: Rp {{ number_format($peminjaman->pengembalian->denda ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Status Pembayaran</td>
                <td>: <strong>{{ strtoupper($peminjaman->pengembalian->status_pembayaran ?? 'LUNAS') }}</strong></td>
                <td class="label">Catatan Petugas</td>
                <td>: <em>{{ $peminjaman->pengembalian->catatan ?? 'Barang telah diterima dan diverifikasi.' }}</em></td>
            </tr>
        </table>
    </div>

    @if($peminjaman->pengembalian && $peminjaman->pengembalian->foto_bukti_kembali)
    <div class="foto-container">
        <div style="font-weight: bold; margin-bottom: 8px; font-size: 9px; text-transform: uppercase; color: #636e72;">Lampiran Foto Kondisi Saat Kembali:</div>
        <img src="data:image/png;base64,{{ base64_encode(@file_get_contents(public_path('storage/' . $peminjaman->pengembalian->foto_bukti_kembali))) }}" class="bukti-img">
    </div>
    @endif

    <div class="footer">
        <div class="sig-box">
            <p>Peminjam,</p>
            <div class="sig-space"></div>
            <div class="sig-name">{{ $peminjaman->user->name ?? $peminjaman->nama_pemilik }}</div>
        </div>
        <div class="sig-box-right">
            <p>Petugas Verifikasi,</p>
            <div class="sig-space"></div>
            <div class="sig-name">{{ $peminjaman->pengembalian->confirmedBy->name ?? 'Administrator' }}</div>
            <p style="font-size: 8px; color: #636e72;">ID Verifikator: {{ $peminjaman->pengembalian->confirmed_by ?? '-' }}</p>
        </div>
        <div class="clear"></div>
    </div>

    <div style="margin-top: 30px; padding: 10px; border: 1px solid #eee; font-size: 9px; color: #7f8c8d; border-radius: 5px;">
        <strong>Informasi:</strong><br>
        1. Simpan dokumen ini sebagai bukti sah pengembalian inventaris.<br>
        2. Segala komplain terkait denda/kondisi setelah dokumen ini diterbitkan tidak dapat dilayani.<br>
        3. Dokumen ini dicetak otomatis oleh Sistem Inventaris Harmonic Studio pada {{ now()->translatedFormat('d/m/Y H:i:s') }}.
    </div>
</body>
</html>
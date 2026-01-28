<!DOCTYPE html>
<html>
<head>
    <title>Berita Acara Pengembalian #{{ $peminjaman->id }}</title>
    <style>
        @page { margin: 1cm; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            color: #2d3436; 
            font-size: 10px; 
            line-height: 1.5;
            margin: 0;
        }
        /* Header Styling */
        .header { 
            border-bottom: 2px solid #2d3436; 
            padding-bottom: 10px; 
            margin-bottom: 20px; 
            position: relative;
        }
        .header h1 { 
            margin: 0; 
            font-size: 18px; 
            text-transform: uppercase; 
            letter-spacing: 2px;
            color: #000;
        }
        .header p { margin: 2px 0; font-size: 10px; color: #636e72; }
        .doc-label {
            position: absolute;
            top: 0;
            right: 0;
            background: #2d3436;
            color: #fff;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 9px;
            border-radius: 2px;
        }

        /* Section Styling */
        .section-title { 
            background: #f8f9fa; 
            padding: 6px 10px; 
            font-weight: bold; 
            border-left: 4px solid #27ae60; 
            margin: 15px 0 10px 0;
            text-transform: uppercase;
            font-size: 9px;
            color: #2d3436;
        }

        /* Table Styling */
        table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 4px 0; vertical-align: top; }
        .label { font-weight: bold; width: 110px; color: #636e72; }
        .value { color: #2d3436; font-weight: 500; }

        .data-table { width: 100%; margin-top: 5px; }
        .data-table th { 
            background-color: #f1f2f6; 
            color: #2d3436; 
            border: 1px solid #dfe6e9; 
            padding: 8px; 
            text-align: left; 
            font-size: 9px;
            text-transform: uppercase;
        }
        .data-table td { border: 1px solid #dfe6e9; padding: 8px; font-size: 10px; }

        /* Badge Styling */
        .badge {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-baik { background: #e6ffed; color: #27ae60; border: 1px solid #b7eb8f; }
        .badge-rusak { background: #fff1f0; color: #f5222d; border: 1px solid #ffa39e; }
        
        /* Summary Box */
        .summary-box { 
            margin-top: 10px; 
            border: 1px solid #dfe6e9; 
            border-radius: 4px;
            padding: 12px; 
            background-color: #fafafa;
        }

        /* Footer & Signature */
        .footer { margin-top: 50px; }
        .sig-container { float: right; width: 180px; text-align: center; }
        .sig-space { height: 60px; }
        .sig-name { font-weight: bold; text-decoration: underline; text-transform: uppercase; font-size: 11px; }
        
        .watermark {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8px;
            color: #b2bec3;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="doc-label">ARSIP INTERNAL PETUGAS</div>
    
    <div class="header">
        <h1>Harmonic Studio</h1>
        <p>Berita Acara Verifikasi & Pengembalian Inventaris</p>
        <p>No. Referensi: <strong>INV/{{ \Carbon\Carbon::parse($peminjaman->pengembalian->tanggal_dikembalikan)->format('Ymd') }}/{{ $peminjaman->id }}</strong></p>
    </div>

    <div class="section-title">I. Identitas Peminjam & Pemeriksa</div>
    <table class="info-table">
        <tr>
            <td class="label">Nama Peminjam</td>
            <td class="value">: {{ $peminjaman->nama_pemilik }}</td>
            <td class="label">Petugas Verifikasi</td>
            <td class="value">: {{ $peminjaman->pengembalian->confirmedBy->name ?? 'jessy' }}</td>
        </tr>
        <tr>
            <td class="label">ID Peminjam</td>
            <td class="value">: HS-{{ $peminjaman->id_user }}</td>
            <td class="label">ID Petugas</td>
            <td class="value">: {{ $peminjaman->pengembalian->confirmed_by }}</td>
        </tr>
    </table>

    <div class="section-title">II. Riwayat Transaksi & Jadwal</div>
    <table class="info-table">
        <tr>
            <td class="label">Tanggal Pinjam</td>
            <td class="value">: {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</td>
            <td class="label">Rencana Kembali</td>
            <td class="value">: {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Waktu Kembali</td>
            <td class="value" colspan="3">: {{ \Carbon\Carbon::parse($peminjaman->pengembalian->tanggal_dikembalikan)->format('d/m/Y H:i:s') }}</td>
        </tr>
    </table>

    <div class="section-title">III. Audit Kondisi Fisik Alat</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Kode Aset</th>
                <th width="40%">Deskripsi Barang</th>
                <th width="15%">Qty</th>
                <th width="20%">Kondisi Akhir</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td style="font-family: 'Courier', monospace; font-weight: bold;">
                    {{ $peminjaman->kode_barang ?? $peminjaman->alat->kode_alat ?? '-' }}
                </td>
                <td>{{ $peminjaman->nama_alat ?? $peminjaman->alat->nama_alat ?? 'Alat Musik' }}</td>
                <td>{{ $peminjaman->jumlah }} Unit</td>
                <td>
                    @php $kondisi = strtolower($peminjaman->pengembalian->kondisi_barang ?? 'baik'); @endphp
                    <span class="badge {{ $kondisi == 'baik' ? 'badge-baik' : 'badge-rusak' }}">
                        {{ strtoupper($kondisi) }}
                    </span>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">IV. Administrasi & Catatan Petugas</div>
    <div class="summary-box">
        <table class="info-table">
            <tr>
                <td class="label">Jenis Pelanggaran</td>
                <td class="value">: {{ strtoupper($peminjaman->pengembalian->jenis_denda ?? 'TIDAK ADA') }}</td>
                <td class="label">Total Denda</td>
                <td class="value" style="color: #f5222d;">: Rp {{ number_format($peminjaman->pengembalian->denda ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Status Bayar</td>
                <td class="value">: {{ str_replace('_', ' ', strtoupper($peminjaman->pengembalian->status_pembayaran ?? 'N/A')) }}</td>
                <td class="label">Catatan Teknis</td>
                <td class="value">: <em>{{ $peminjaman->pengembalian->catatan ?? 'Barang kembali dalam kondisi sesuai verifikasi.' }}</em></td>
            </tr>
        </table>
    </div>

    @if($peminjaman->pengembalian->foto_bukti_kembali)
    <div style="margin-top: 15px; border: 1px solid #dfe6e9; padding: 10px; border-radius: 4px;">
        <p style="font-weight: bold; margin-bottom: 5px; font-size: 9px; text-transform: uppercase;">Lampiran Foto Kondisi Barang:</p>
        <div style="text-align: center;">
            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('storage/' . $peminjaman->pengembalian->foto_bukti_kembali))) }}" style="max-height: 150px; border: 1px solid #eee;">
        </div>
    </div>
    @endif

    <div class="footer">
        <div style="float: left; width: 350px; font-size: 9px; color: #636e72;">
            <strong>Pernyataan:</strong><br>
            Dokumen ini dihasilkan secara otomatis oleh Sistem Inventaris Harmonic Studio dan sah sebagai bukti audit internal. Segala kerusakan yang tidak dilaporkan saat pengembalian menjadi tanggung jawab verifikator.
        </div>

        <div class="sig-container">
            <p>Malang, {{ \Carbon\Carbon::parse($peminjaman->pengembalian->tanggal_dikembalikan)->format('d F Y') }}</p>
            <p>Petugas Inventaris,</p>
            <div class="sig-space"></div>
            <div class="sig-name">{{ $peminjaman->pengembalian->confirmedBy->name ?? 'jessy' }}</div>
            <p style="font-size: 8px; color: #636e72; margin-top: 4px;">ID Petugas: {{ $peminjaman->pengembalian->confirmed_by }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="watermark">
        Dicetak oleh: {{ auth()->user()->name }} pada {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
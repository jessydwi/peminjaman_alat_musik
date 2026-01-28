<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Alat - {{ now()->format('d/m/Y') }}</title>
    <style>
        /* Pengaturan Kertas */
        @page { margin: 1cm; }
        
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 10pt; 
            color: #333;
            line-height: 1.4;
        }

        /* Header / Kop Surat */
        .header { 
            text-align: center; 
            border-bottom: 3px double #000; 
            padding-bottom: 10px; 
            margin-bottom: 20px; 
        }
        .header h1 { text-transform: uppercase; margin: 0; font-size: 18pt; }
        .header p { margin: 2px 0; font-size: 9pt; color: #555; }

        .report-title { 
            text-align: center; 
            margin-bottom: 20px; 
        }
        .report-title h2 { 
            margin: 0; 
            font-size: 14pt; 
            color: #000;
            text-decoration: underline;
        }

        /* Tabel Styling */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px; 
            table-layout: fixed;
        }
        th, td { 
            border: 0.5pt solid #ccc; 
            padding: 8px 5px; 
            word-wrap: break-word;
        }
        th { 
            background-color: #f2f2f2; 
            color: #000; 
            text-transform: uppercase; 
            font-size: 8pt;
            text-align: center;
        }
        
        tr:nth-child(even) { background-color: #fafafa; }

        .badge { 
            padding: 2px 5px; 
            background-color: #eee; 
            border-radius: 3px; 
            font-size: 7pt;
            border: 0.1pt solid #ccc;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        
        /* Tanda Tangan Tanpa NIP */
        .signature-wrapper {
            margin-top: 40px;
            width: 100%;
        }
        .signature-box {
            float: right;
            width: 250px;
            text-align: center;
        }
        .signature-name {
            margin-top: 60px; /* Ruang untuk tanda tangan tangan */
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 180px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SARANA DAN PRASARANA SMK</h1>
        <p>Jl. Alamat Sekolah No. 123, Kota Anda | Telp: (021) 123456</p>
        <p>Email: info@sekolah.sch.id | Website: www.sekolah.sch.id</p>
    </div>

    <div class="report-title">
        <h2>LAPORAN PEMINJAMAN & PENGEMBALIAN ALAT</h2>
        <p>Periode: {{ now()->translatedFormat('F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 90px;">Nama Peminjam</th>
                <th style="width: 80px;">Nama Alat</th>
                <th>Kode Barang</th>
                <th style="width: 30px;">Jml</th>
                <th style="width: 65px;">Tgl Pinjam</th>
                <th style="width: 65px;">Tgl Kembali</th>
                <th style="width: 60px;">Status</th>
                <th style="width: 80px;">Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="fw-bold">{{ $row->nama_pemilik }}</td>
                <td>{{ $row->alat->nama_alat ?? '-' }}</td>
                <td>
                    @if($row->items && $row->items->count())
                        @foreach($row->items as $item)
                            <span class="badge">{{ $item->kode_barang }}</span>
                        @endforeach
                    @else
                        <div class="text-center">-</div>
                    @endif
                </td>
                <td class="text-center">{{ $row->jumlah }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal_pinjam)->format('d/m/Y') }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal_kembali)->format('d/m/Y') }}</td>
                <td class="text-center fw-bold" style="font-size: 8pt;">{{ strtoupper($row->status) }}</td>
                <td class="text-center">
                    @if(($row->denda ?? 0) > 0)
                        <span class="fw-bold">Rp{{ number_format($row->denda, 0, ',', '.') }}</span>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature-wrapper">
        <div class="signature-box">
            <p>Malang, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Petugas Inventaris,</p>
            
            <div class="signature-name">
                {{-- Nama Petugas Bisa Diisi Manual Setelah Print atau Diambil dari Auth --}}
                @auth 
                    {{ auth()->user()->name }}
                @else
                    &nbsp;
                @endauth
            </div>
            <p style="margin-top: 5px;">Petugas Sarpras</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 5px;">
        <p><small><i>Laporan ini diterbitkan otomatis oleh Sistem Inventaris pada {{ now()->format('d/m/Y H:i') }}</i></small></p>
    </div>
</body>
</html>
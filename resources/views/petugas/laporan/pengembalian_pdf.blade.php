<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengembalian Alat - {{ now()->format('d/m/Y') }}</title>
    <style>
        /* Pengaturan Kertas Landscape */
        @page { 
            margin: 1cm;
            size: A4 landscape;
        }
        
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 9pt; 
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
        .header h1 { text-transform: uppercase; margin: 0; font-size: 16pt; }
        .header p { margin: 2px 0; font-size: 8pt; color: #555; }

        .report-title { 
            text-align: center; 
            margin-bottom: 20px; 
        }
        .report-title h2 { 
            margin: 0; 
            font-size: 13pt; 
            color: #000;
            text-decoration: underline;
            text-transform: uppercase;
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
            padding: 6px 4px; 
            word-wrap: break-word;
        }
        th { 
            background-color: #f2f2f2; 
            color: #000; 
            text-transform: uppercase; 
            font-size: 7.5pt;
            text-align: center;
        }
        
        tr:nth-child(even) { background-color: #fafafa; }

        .badge { 
            padding: 1px 4px; 
            background-color: #eee; 
            border-radius: 2px; 
            font-size: 7pt;
            border: 0.1pt solid #ccc;
        }
        
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .text-danger { color: #d9534f; }
        
        /* Tanda Tangan */
        .signature-wrapper {
            margin-top: 30px;
            width: 100%;
        }
        .signature-box {
            float: right;
            width: 220px;
            text-align: center;
        }
        .signature-line {
            margin-top: 50px;
            border-bottom: 1px solid #000;
            display: inline-block;
            width: 180px;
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
        <h2>Laporan Pengembalian Alat Inventaris</h2>
        <p>Periode Data: {{ now()->translatedFormat('F Y') }}</p>
    </div>

    <table>
    <thead>
        <tr>
            <th style="width: 20px;">#</th>
            <th style="width: 80px;">Peminjam</th>
            <th style="width: 80px;">Alat</th>
            <th style="width: 100px;">Kode Barang</th>
            <th style="width: 25px;">Jml</th>
            <th style="width: 85px;">Dikembalikan</th>
            <th style="width: 45px;">Kondisi</th>
            <th style="width: 80px;">Denda</th>
            <th style="width: 70px;">Status Denda</th> {{-- Kolom Baru --}}
            <th>Catatan</th>
            <th style="width: 70px;">Petugas</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pengembalian as $row)
        @php $p = $row->peminjaman; @endphp
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="fw-bold">{{ $p->nama_pemilik ?? '-' }}</td>
            <td>{{ $p->alat->nama_alat ?? '-' }}</td>
            <td class="text-center">
                @if($p->items && $p->items->count())
                    @foreach($p->items as $item)
                        <span class="badge">{{ $item->kode_barang }}</span>
                    @endforeach
                @else
                    -
                @endif
            </td>
            <td class="text-center">{{ $p->jumlah }}</td>
            <td class="text-center">
                {{ \Carbon\Carbon::parse($row->tanggal_dikembalikan)->translatedFormat('d/m/Y') }}<br>
                <small style="color: #666;">{{ \Carbon\Carbon::parse($row->tanggal_dikembalikan)->format('H:i') }} WIB</small>
            </td>
            <td class="text-center">
                <span style="text-transform: capitalize;">{{ $row->kondisi_barang ?? '-' }}</span>
            </td>
            <td class="text-center">
                @if(($row->denda ?? 0) > 0)
                    <span class="fw-bold">Rp{{ number_format($row->denda, 0, ',', '.') }}</span>
                    <br><small style="font-size: 7pt;">({{ $row->jenis_denda ?? 'Denda' }})</small>
                @else
                    <span style="color: #999;">-</span>
                @endif
            </td>
            
            {{-- BAGIAN STATUS PEMBAYARAN DENDA --}}
            <td class="text-center">
                @if(($row->denda ?? 0) > 0)
                    @if($row->status_pembayaran === 'lunas')
                        <span style="color: green; font-weight: bold; font-size: 8pt;">[ LUNAS ]</span>
                    @else
                        <span style="color: red; font-weight: bold; font-size: 8pt;">[ BELUM BAYAR ]</span>
                    @endif
                @else
                    <span style="color: #999;">-</span>
                @endif
            </td>

            <td style="font-size: 8pt; color: #555;">{{ $row->catatan ?? '-' }}</td>
            <td class="text-center small">{{ $row->confirmedBy->name ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

    <div class="signature-wrapper">
        <div class="signature-box">
            <p>Malang, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Petugas Inventaris,</p>
            
            <div class="signature-line">
                @auth 
                    {{ auth()->user()->name }}
                @else
                    &nbsp;
                @endauth
            </div>
            <p style="margin-top: 5px;">Bagian Sarpras</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div style="margin-top: 20px; border-top: 0.5pt solid #eee; padding-top: 5px;">
        <p><small><i>Laporan ini dicetak secara sistematis pada {{ now()->format('d/m/Y H:i') }} WIB.</i></small></p>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman & Pengembalian</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Laporan Peminjaman & Pengembalian</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Pemilik</th>
                <th>Alat</th>
                <th>Kode Barang</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Kondisi Barang</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama_pemilik }}</td>
                    <td>{{ $row->alat->nama_alat ?? '-' }}</td>
                    <td>
                        @if($row->items && $row->items->count())
                            @foreach($row->items as $item)
                                {{ $item->kode_barang }}<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $row->jumlah }}</td>
                    <td>{{ $row->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $row->tanggal_kembali->format('d/m/Y') }}</td>
                    <td>{{ strtoupper($row->status) }}</td>
                    <td>{{ $row->kondisi_barang ?? '-' }}</td>
                    <td>Rp {{ number_format($row->denda ?? 0, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

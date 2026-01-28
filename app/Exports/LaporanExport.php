<?php

namespace App\Exports;

use App\Models\Pengembalian;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    protected $filters;
    private $rowNumber = 0;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function query()
    {
        // Mengambil data pengembalian beserta relasi peminjamannya
        $query = Pengembalian::with(['peminjaman.alat', 'confirmedBy']);

        if (!empty($this->filters['search'])) {
            $query->whereHas('peminjaman', function($q) {
                $q->where('nama_pemilik', 'like', '%' . $this->filters['search'] . '%');
            });
        }

        if (!empty($this->filters['start_date']) && !empty($this->filters['end_date'])) {
            $query->whereBetween('tanggal_dikembalikan', [
                $this->filters['start_date'] . ' 00:00:00', 
                $this->filters['end_date'] . ' 23:59:59'
            ]);
        }

        return $query->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'NO',
            'NAMA PEMINJAM',
            'ALAT',
            'TGL DIKEMBALIKAN',
            'KONDISI BARANG',
            'JENIS DENDA',
            'NOMINAL DENDA',
            'STATUS BAYAR',
            'CATATAN PEMINJAM',
            'CATATAN PETUGAS',
            'DIKONFIRMASI OLEH',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $row->peminjaman->nama_pemilik ?? '-',
            $row->peminjaman->alat->nama_alat ?? '-',
            $row->tanggal_dikembalikan ? $row->tanggal_dikembalikan->format('d/m/Y H:i') : '-',
            strtoupper($row->kondisi_barang),
            $row->jenis_denda ?? 'Tidak Ada',
            $row->denda ?? 0,
            strtoupper($row->status_pembayaran ?? 'LUNAS'),
            $row->catatan_peminjam ?? '-',
            $row->catatan_petugas ?? '-',
            $row->confirmedBy->name ?? 'System',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E67E22'] // Warna Orange untuk Pengembalian
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $highestRow = $event->sheet->getHighestRow();
                $highestCol = $event->sheet->getHighestColumn();

                // Set Border
                $event->sheet->getStyle("A1:$highestCol$highestRow")->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);

                // Format Rupiah untuk Kolom Denda (Kolom G)
                $event->sheet->getStyle("G2:G$highestRow")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp "#,##0');

                // Beri warna merah jika ada denda > 0
                for ($i = 2; $i <= $highestRow; $i++) {
                    $dendaValue = $event->sheet->getCell("G$i")->getValue();
                    if ($dendaValue > 0) {
                        $event->sheet->getStyle("G$i")->getFont()->getColor()->setARGB('FFFF0000');
                    }
                }
            },
        ];
    }
}
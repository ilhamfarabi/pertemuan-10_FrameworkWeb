<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class ProductsExport implements FromCollection, WithHeadings, WithEvents
{
    public function collection()
    {
        return Product::select(
            'product_name',
            'unit',
            'type',
            'information',
            'qty',
            'producer',
            'created_at'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Unit',
            'Category',
            'Description',
            'Stock',
            'Supplier',
            'Barang Masuk',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Tambahkan tiga baris kosong di atas data
                $sheet->insertNewRowBefore(1, 3);
                
                $sheet->mergeCells('A1:A3');
                $sheet->getColumnDimension('A')->setWidth(18);

                $imageUrl = 'https://media.licdn.com/dms/image/v2/D5603AQF6uPUB9uWzug/profile-displayphoto-shrink_200_200/profile-displayphoto-shrink_200_200/0/1731418169261?e=2147483647&v=beta&t=Kz3TmVU0M7tJE9kSCQZVMMlXW4IJNnH6ezkpmPEf6Rs';
                $tempImage = tempnam(sys_get_temp_dir(), 'logo_') . '.jpg';
                file_put_contents($tempImage, file_get_contents($imageUrl));

                $drawing = new Drawing();
                $drawing->setName('Company Logo');
                $drawing->setDescription('Logo Perusahaan');
                $drawing->setPath($tempImage);
                $drawing->setHeight(70);
                $drawing->setCoordinates('A1');
                $drawing->setWorksheet($sheet);

                $sheet->setCellValue('B1', 'PT MENCARI CINTA SEJATI');
                $sheet->setCellValue('B2', 'Rekap Stock Produk Gudang');
                $sheet->mergeCells('B1:I1');
                $sheet->mergeCells('B2:I2');

                $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('B2')->getFont()->setBold(true)->setSize(13);
                $sheet->getStyle('B1:B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $oldest = Product::orderBy('created_at', 'asc')->value('created_at');
                $latest = Carbon::now();

                $oldestFormatted = $oldest ? Carbon::parse($oldest)->format('d-m-Y') : '-';
                $latestFormatted = $latest->format('d-m-Y');
                $periodeText = "Periode : {$oldestFormatted} s.d {$latestFormatted}";

                $sheet->setCellValue('B3', $periodeText);
                $sheet->mergeCells('B3:I3');
                $sheet->getStyle('B3')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $rowCount = Product::count();
                $footerStart = $rowCount + 6;

                // Baris keterangan rahasia
                $sheet->setCellValue("A{$footerStart}", "Data ini bersifat rahasia, tanggal cetak : {$latestFormatted}");
                $sheet->mergeCells("A{$footerStart}:I{$footerStart}");
                $sheet->getStyle("A{$footerStart}")->getFont()->setItalic(true);
                $sheet->getStyle("A{$footerStart}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Diketahui
                $sheet->setCellValue("G" . ($footerStart + 2), "Diketahui");
                $sheet->mergeCells("G" . ($footerStart + 2) . ":I" . ($footerStart + 2));
                $sheet->getStyle("G" . ($footerStart + 2))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Tambahkan jarak 4 baris kosong, baru tanda tangan
                $sheet->setCellValue("G" . ($footerStart + 6), "(....................................)");
                $sheet->mergeCells("G" . ($footerStart + 6) . ":I" . ($footerStart + 6));
                $sheet->getStyle("G" . ($footerStart + 6))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Kepala Logistik di bawah tanda tangan
                $sheet->setCellValue("G" . ($footerStart + 7), "Kepala Logistik");
                $sheet->mergeCells("G" . ($footerStart + 7) . ":I" . ($footerStart + 7));
                $sheet->getStyle("G" . ($footerStart + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G" . ($footerStart + 7))->getFont()->setBold(true);

                $dataRowStart = 4; // baris heading
                $dataRowEnd = $rowCount + $dataRowStart;

                // Merge kolom G–I (Barang Masuk)
                $sheet->mergeCells("G{$dataRowStart}:I{$dataRowStart}");
                for ($row = $dataRowStart + 1; $row <= $dataRowEnd; $row++) {
                    $sheet->mergeCells("G{$row}:I{$row}");
                }

                // Border tebal seluruh tabel (A–I)
                $tableRange = "A{$dataRowStart}:I{$dataRowEnd}";
                $sheet->getStyle($tableRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THICK,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                ]);

                // Semua isi tabel rata tengah (horizontal & vertikal)
                $sheet->getStyle($tableRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($tableRange)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                // Header ditebalkan
                $sheet->getStyle("A{$dataRowStart}:I{$dataRowStart}")->getFont()->setBold(true);

                // AUTO-SIZE SEMUA KOLOM
                foreach (range('A', 'I') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }
}

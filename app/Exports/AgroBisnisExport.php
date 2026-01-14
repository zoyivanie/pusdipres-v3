<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AgroBisnisExport implements FromArray, ShouldAutoSize, WithStyles
{
    protected $land;
    protected $row;

    public function __construct(array $land, array $row)
    {
        $this->land = $land;
        $this->row = $row;
    }

    public function array(): array
    {
        return $this->land;
    }

    public function styles(Worksheet $sheet)
    {
        foreach ($this->row['merge'] as $i => $row) {

            if (($i + 1) % 4 == 0) {
                continue;
            }
            $sheet->mergeCells("A{$row}:F{$row}");
            $sheet->mergeCells("A{$row}:F{$row}");
            $sheet->getStyle("A{$row}:F{$row}")->getFont()->setBold(true);

            $sheet->getStyle("A{$row}:F{$row}")->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('c4d8eb');


            $sheet->getStyle("A{$row}:F{$row}")->getBorders()
                ->getOutline()
                ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }

        foreach ($this->row['header'] as $i => $row) {
            $sheet->getStyle("A{$row}:F{$row}")->getFont()->setBold(true);

            $sheet->getStyle("A{$row}:F{$row}")->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('c4d8eb');


            $sheet->getStyle("A{$row}:F{$row}")->getBorders()
                ->getAllBorders()
                ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }

        foreach ($this->row['content'] as $i => $row) {

            $sheet->getStyle("A{$row}:F{$row}")->getFont()->setBold(false);

            $sheet->getStyle("A{$row}:F{$row}")->getBorders()
                ->getAllBorders()
                ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }
    }
}

<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class KunjunganExport implements FromCollection, WithColumnWidths, WithStyles, WithEvents
{
    public $data = [];

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $data = $this->data;
        
        // Custom header excel file
        $header = [
            [
                'No. Keputusan',
                'Nama Institusi', 
                'Nama Pemohon', 
                'Tanggal Kunjungan', 
                'Waktu / Jumlah Pengunjung', 
                'Tujuan Kunjungan', 
                'Kegiatan Kunjungan', 
                'Status', 'ID Pengajuan', 'Waktu Keputusan', 'Petugas'
            ]
        ];

        // Custom body excel file
        $body = [];

        foreach ($data['data'] as $key => $value) {
            
            // 1. Format Waktu & Jumlah Pengunjung
            $waktuText = $value->waktu_kunjungan ?? '-';
            $waktuJumlah = $waktuText . ' / ' . ($value->jumlah_pengunjung ?? '0') . ' Orang';

            // 2. Format Kegiatan Kunjungan (Title Case & Cek 'Lainnya')
            $kegiatanRaw = $value->kegiatan ?? '-';
            if (strtolower($kegiatanRaw) === 'lainnya') {
                $detailLainnya = !empty($value->tujuan_lainnya) ? ' (' . ucwords(strtolower($value->tujuan_lainnya)) . ')' : '';
                $kegiatanFormatted = 'Lainnya' . $detailLainnya;
            } else {
                $kegiatanFormatted = ucwords(strtolower($kegiatanRaw));
            }

            $body[] = [
                $value->nomor_keputusan ?? '-',
                $value->nama_institusi ?? '-',
                $value->user ? $value->user->name : 'Diinput oleh Admin',
                $value->tanggal_kunjungan ?? '-',
                $waktuJumlah,
                $value->tempat->nama ?? '-',
                $kegiatanFormatted,
                $this->getStatus($value->status),
                $value->referensi(),
                $value->waktuKeputusan(),
                $value->user_verifikasi->name ?? '-'
            ];
        }

        return collect(array_merge($header, $body));
    }

    public function getStatus($status)
    {
        if ($status == 'approved') {
            return 'Disetujui';
        } elseif ($status == 'rejected') {
            return 'Ditolak';
        } else {
            return 'Menunggu Persetujuan';
        }
    }

    /**
     * Mengatur lebar kolom agar tampilan pas dan tidak terpotong
     */
    public function columnWidths(): array
    {
        return [
            'A' => 20,   // No
            'B' => 30,  // Nama Institusi
            'C' => 25,  // Nama Pemohon
            'D' => 20,  // Tanggal Kunjungan
            'E' => 32,  // Waktu / Jumlah Pengunjung
            'F' => 25,  // Tujuan Kunjungan
            'G' => 35,  // Kegiatan Kunjungan
            'H' => 22, 'I' => 20, 'J' => 32, 'K' => 25,
        ];
    }

    /**
     * Mengatur styling seperti membuat baris Header (Baris 1) menjadi BOLD
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],
        ];
    }

    /**
     * Mengatur perataan teks (Alignment) untuk kolom tertentu
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Rata tengah untuk kolom No, Tanggal, dan Status
                $event->sheet->getStyle('A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('D')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('H')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}

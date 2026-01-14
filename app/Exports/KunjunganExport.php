<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class KunjunganExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public $data = [];

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $data = $this->data;
        
        // custom header excel file 
        $header = [
            ['No', 'Nama Pemohon', 'Nama Institusi', 'Waktu Kunjungan', 'Jumlah Pengunjung', 'Tempat', 'Status']
        ];

        // custom body excel file
        $body = [];
        $no = 1;
        foreach ($data['data'] as $key => $value) {
            $body[] = [
                $no++,
                $value->user ? $value->user->name : 'Diinput oleh Admin',
                $value->nama_institusi,
                $value->waktu_kunjungan == 'pagi' ? 'Pagi (09.00 - 12.00)' : 'Sore (14.00 - 16.00)',
                $value->jumlah_pengunjung,
                $value->tempat->nama,
                $this->getStatus($value->status)
            ];
        }

        return collect(array_merge($header, $body));
    }

    function getStatus($status)
    {
        if ($status == 'approved') {
            return 'Disetujui';
        } elseif ($status == 'rejected') {
            return 'Ditolak';
        } else {
            return 'Menunggu Persetujuan';
        }
    }
}

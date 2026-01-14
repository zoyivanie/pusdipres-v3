<?php

namespace App\Imports;

use App\Models\Field;
use App\Models\Struktur;
use App\Models\Sumur;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SumurImport implements ToCollection, WithStartRow, WithChunkReading
{
    public function startRow(): int
    {
        return 6;
    }

    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        // dd($collection);
        foreach ($collection as $row) 
        {
            if (is_null($row[1])) {
                dd($row);
                throw new ValidationException('Nama sumur tidak boleh kosong.');
            }
            if (is_null($row[2])) {
                throw new ValidationException('Nama struktur tidak boleh kosong.');
            }
            if (is_null($row[3])) {
                throw new ValidationException('Nama field tidak boleh kosong');
            }

            $struktur_id = $this->getStrukturId($row[2]);
            $field_id = $this->getFieldId($row[3]);

            $sumur = Sumur::whereRaw('LOWER(well_name) = ?', [strtolower($row[1])])->first();
            if (!$sumur) {
                $sumur = new Sumur();
            }
            $sumur->well_name = $row[1];
            $sumur->struktur_id = $struktur_id;
            $sumur->field_id = $field_id;
            $sumur->x = $row[4];
            $sumur->y = $row[5];
            $sumur->latitude = $this->formatCoordinate($row[6]);
            $sumur->longitude = $this->formatCoordinate($row[7]);
            $sumur->is_active = true;
            $sumur->save();
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    function getStrukturId($name)
    {
        $struktur = Struktur::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
        if (!$struktur) {
            $struktur =  Struktur::create(['name' => $name, 'is_active' => true]);
        }
        return $struktur->id;
    }

    function getFieldId($name)
    {
        $field = Field::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
        if (!$field) {
            $field =  Field::create(['name' => $name, 'is_active' => true]);
        }
        return $field->id;
    }

    function formatCoordinate($value)
    {
        return str_replace(',', '.', $value);
    }
}

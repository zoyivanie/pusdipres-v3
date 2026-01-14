<?php

namespace App\Imports;

use App\Models\PublikasiBerita;
use Dotenv\Exception\ValidationException;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class BeritaImport implements ToCollection
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        foreach ($collection as $key => $row) {
           

            if ($key > 0) {
                if ($row[0] != null) {
                    $judul = $row[1];
                    $thumbnail = $row[2];
                    $deskripsi = $row[3];
                    $tanggal_berita = $row[4];
                    $status = $row[5];
                                       
                    if (is_null($judul)) {
                        throw new ValidationException('Judul tidak boleh kosong.');
                    }

                    // check thumbnail is url accessible or not
                    if (!is_null($thumbnail) && !filter_var($thumbnail, FILTER_VALIDATE_URL)) {
                        throw new ValidationException('Thumbnail harus berupa URL.');
                    }

                    $berita = new PublikasiBerita();
                    $berita->judul = $judul;
                    $berita->slug = \Str::slug($judul);

                    if (!is_null($thumbnail)) {
                        // download image from url
                        $image = file_get_contents($thumbnail);
                        $image_name = time() . '_' . \Str::slug($judul) . '.jpg';
                        $path = public_path('uploads/berita/' . $image_name);
                        file_put_contents($path, $image);
                        $berita->thumbnail = $image_name;
                    }else{
                        $berita->thumbnail = null;
                    }

                    $berita->deskripsi = $deskripsi;
                    $berita->tanggal_berita = date('Y-m-d', strtotime($tanggal_berita));
                    $berita->is_active = $status == 'aktif' ? 1 : 0;
                    $berita->save();
                }
            }
        }

        // die();
    }
}

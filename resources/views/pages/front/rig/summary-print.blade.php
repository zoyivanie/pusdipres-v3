<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Summary Reservasi</title>
    <style>
        body {
            font-family: Arial, sans-serif; /* Change the font family */
        }

        table {
            width: 100%;
            margin-bottom: 15px;
            margin-top: 5px;
            border: 1px solid black; /* Add solid border to table */
        }

        table, th, td {
            border-collapse: collapse;
            border: 1px solid black; /* Add solid border to table headers and cells */
        }

        th, td {
            padding: 5px;
        }

        .page-break {
            page-break-after: always;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2 class="center"><b>Summary Reservasi</b></h2>
    
    <b>Informasi Sumur</b>
    <table class="table-borderless">
        <tr>
            <td width="20%">Nama Sumur</td>
            <td width="77%">{{ $temp->sumur->well_name }}</td>
        </tr>
        <tr>
            <td>Struktur</td>
            <td>{{ $temp->sumur->struktur->name }}</td>
        </tr>
        <tr>
            <td>Field</td>
            <td>{{ $temp->sumur->field->name }}</td>
        </tr>
        <tr>
            <td>Kedalaman Sumur</td>
            <td>{{ $temp->kedalaman_sumur }}</td>
        </tr>
    </table>

    
    <b>Informasi Pekerjaan</b>
    <table class="table-borderless">
        <tr>
            <td width="33%">Tanggal Mulai - Selesai</td>
            <td width="64%">
                {{ $savedReservasi ? $temp->tanggal_mulai_engineer : $temp->tanggal_mulai }} to {{ $savedReservasi ? $temp->tanggal_selesai_engineer : $temp->tanggal_selesai }}
            </td>
        </tr>
        <tr>
            <td>Estimasi hari Pekerjaan sumur</td>
            <td>{{ $savedReservasi ? $temp->estimasi_hari_engineer : $temp->hari_pekerjaan }}</td>
        </tr>
        <tr>
            <td>Rig Rating yang dibutuhkan (HP)</td>
            <td>{{ $savedReservasi ? $temp->rig_rating_dibutuhkan : $temp->rig_rating }}</td>
        </tr>
        <tr>
            <td>Jenis Pekerjaan</td>
            <td>{{ $temp->jenis_pekerjaan }}</td>
        </tr>
    </table>

    <b>Informasi Rig</b>
    @php
        $foto =
            $temp->rig->photo == null
                ? public_path('no-image.png')
                : public_path('rig/' . $temp->rig->photo);

    @endphp
    <div class="center">
        <img src="{{ $foto }}" style="max-height: 350px; object-fit: cover; margin: 10px 0px 10px 0px" alt="Foto Rig">
    </div>
    <table class="table-borderless">
        <tr>
            <td width="30%">Jarak (Km)</td>
            <td width="67%">{{ $dataRig['distance'] }}</td>
        </tr>
        <tr>
            <td>Estimasi Waktu Perjalanan</td>
            <td>{{ $dataRig['duration'] }}</td>
        </tr>
        <tr>
            <td>Aktual Waktu Perjalanan</td>
            <td>{{ $dataRig['waktu_tempuh_aktual'] }} Jam</td>
        </tr>
        <tr>
            <td>Nama Rig</td>
            <td>{{ $temp->rig->rig_name }}</td>
        </tr>
        <tr>
            <td>PLO</td>
            <td>{{ dateIndo($temp->rig->plo) }}</td>
        </tr>
        <tr>
            <td>Daya Rig (HP)</td>
            <td>{{ $temp->rig->hp }}</td>
        </tr>
        <tr>
            <td>THO</td>
            <td>{{ number_format($temp->rig->tho) }}</td>
        </tr>
        <tr>
            <td>Biaya Rig Perhari</td>
            <td>{{ number_format($temp->rig->biaya_rig) }}</td>
        </tr>
        <tr>
            <td>Konsumsi Soar Liter/hari</td>
            <td>{{ number_format($temp->rig->konsumsi_solar) }}</td>
        </tr>
        <tr>
            <td>Biaya Solar (Rp)</td>
            <td>{{ $savedReservasi ? "" : number_format($dataRig['biaya_solar']) }}</td>
        </tr>
        <tr>
            <td>Total Biaya Operasional (Rp)</td>
            <td>{{ $savedReservasi ? number_format($temp->total_biaya_operasional) : number_format($dataRig['biaya_operasional_total']) }}</td>
        </tr>
        <tr>
            <td>Jenis Pekerjaan</td>
            <td>{{ $temp->rig->specs?->pluck('specification')->implode(', ') ?? '-' }}</td>
        </tr>
    </table>
    
    <b>Peralatan</b>
    <table border="1">
        <tr>
            <th width="10%">No.</th>
            <th width="30%">Deskripsi</th>
            <th width="60%">Spesifikasi</th>
        </tr>
        @php
            $roman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
            $tools = $temp->rig->tools;
        @endphp
        @foreach ($toolsType as $key => $tools)
            <tr>
                <td class="center"><b>{{ $roman[$loop->index] }}</b></td>
                <td colspan="2"><b>{{ $tools->name }}</b></td>
            </tr>
            @if (count($tools->rig_tools($temp->rig->id)) == 0)
                <tr>
                    <td colspan="3" class="center">-</td>
                </tr>
            @else
                @foreach ($tools->rig_tools($temp->rig->id) as $tool)
                    <tr>
                        <td></td>
                        <td>{{ $tool->description }}</td>
                        <td>{{ $tool->specification }}</td>
                    </tr>
                @endforeach
            @endif
        @endforeach
    </table>

    <b>Rute</b>
    <img src="{{ $imageRute }}" alt="Rute Rig" style="width: 100%; height: auto;">
    <a href="{{ $dataRig['google_maps_link'] }}" target="_blank">Lihat di Google Maps</a>

    <br><br><br>
    <i>File dicetak pada {{ date('d-m-Y H:i:s') }}</i>
</body>
</html>
<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>R-SEA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Loader -->
    <!-- <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div> -->
    <!-- Loader -->
    <!-- Hero Start -->
    <div style="margin-top: 50px;">
        <table cellpadding="0" cellspacing="0"
            style="font-family: Nunito, sans-serif; font-size: 15px; font-weight: 400; max-width: 600px; border: none; margin: 0 auto; border-radius: 6px; overflow: hidden; background-color: #fff; box-shadow: 0 0 3px rgba(60, 72, 88, 0.15);">
            <thead>
                <tr
                    style="background-color: #4f5962; padding: 3px 0; border: none; line-height: 68px; text-align: center; color: #fff; font-size: 24px; letter-spacing: 1px;">
                    <th scope="col">Notifikasi Reservasi [DEVELOPMENT TEST]</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td style="padding: 48px 24px 0; color: #161c2d; font-size: 18px; font-weight: 600;">
                        Halo, {{ $user->name }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">
                        Ada Reservasi baru dari {{ $reservasi->user->name }} pada tanggal
                        {{ dateTimeIndo($reservasi->created_at) }}. Dengan detail sebagai berikut:
                    </td>
                </tr>
                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">
                        <ul style="  list-style-type: none;">
                            <li>Sumur : {{ $reservasi->sumur->well_name }}</li>
                            <li>Field : {{ $reservasi->sumur->field->name }}</li>
                            <li>Struktur : {{ $reservasi->sumur->struktur->name }}</li>
                            <li>Nama Rig : {{ $reservasi->rig->rig_name }}</li>
                            <li>JARAK RIG KE SUMUR</li>
                            <li>Jarak Tempuh : {{ $jarak->distance }}</li>
                            <li>Durasi Tempuh Google Maps : {{ $jarak->duration }}</li>
                            <li>Durasi Tempuh Aktual : {{ $jarak->waktu_tempuh_aktual }} Jam</li>
                            <li>Rute : </li>
                            <li><img src="{{ $gambar_rute }}" alt=""></li>
                            {{-- <li>Link Google Maps : <a href="{{ $rute->google_maps_link }}" target="_blank">Lihat</a> </li> --}}
                        </ul>

                    </td>
                </tr>


                <tr>
                    {{-- <td style="padding: 15px 24px;">
                            <a href="{{ route('verify',$user->email_token) }}" target="_blank" style="padding: 8px 20px; outline: none; text-decoration: none; font-size: 16px; letter-spacing: 0.5px; transition: all 0.3s; font-weight: 600; border-radius: 6px; background-color: #4f5962; border: 1px solid #4f5962; color: #ffffff;">Verifikasi Disini</a>
                        </td> --}}
                </tr>



                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">

                    </td>
                </tr>



                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">
                        *email ini dibuat secara otomatis, jangan membalas email ini.
                    </td>
                </tr>
                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">
                        {{ env('APP_NAME') }} <br>
                    </td>
                </tr>

                <tr>
                    <td style="padding: 16px 8px; color: #8492a6; background-color: #f8f9fc; text-align: center;">
                        ©
                        <script>
                            document.write(new Date().getFullYear())
                        </script> {{ env('APP_NAME') }}.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <!-- Hero End -->
</body>

</html>

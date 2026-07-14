
<!doctype html>
<html lang="en" dir="ltr">

    <head>
        <meta charset="utf-8">
        <title>Pusat Studi Arsip Statis Kepresidenan</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">
        
        <!-- Font -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700&display=swap" rel="stylesheet">
    </head>

    <body>
        <div style="margin-top: 50px;">
            <table cellpadding="0" cellspacing="0" style="font-family: Nunito, sans-serif; font-size: 15px; font-weight: 400; max-width: 600px; border: none; margin: 0 auto; border-radius: 6px; overflow: hidden; background-color: #fff; box-shadow: 0 0 3px rgba(60, 72, 88, 0.15);">
                <thead>
                    <tr style="background-color: #4f5962; padding: 3px 0; border: none; line-height: 68px; text-align: center; color: #fff; font-size: 24px; letter-spacing: 1px;">
                        <th scope="col">Informasi Permohonan Kunjungan</th>
                    </tr>
                </thead>
    
                <tbody>
                    <tr>
                        <td style="padding: 48px 24px 0; color: #161c2d; font-size: 18px; font-weight: 600;">
                            Informasi Kunjungan
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 15px 24px 15px; color: #8492a6;">
                            Berikut adalah informasi kunjungan yang baru saja diinput oleh pemohon
                        </td>
                    </tr>
    
                    <tr>
                        <td style="padding: 15px 24px 15px; color: #8492a6;">
                            <ul style="  list-style-type: none;">
                                <li>Nama Pengunjung : <?php echo e($nama_institusi); ?></li>
                                <li>Tanggal Kunjungan : <?php echo e($tanggal_kunjungan); ?></li>
                                <li>Waktu Kunjungan : <?php echo e($waktu_kunjungan); ?></li>
                                <li>Tujuan Kegiatan : <?php echo e($tujuan_kunjungan); ?></li>
                                <li>Kegiatan Kunjungan : <?php echo e($kegiatan_kunjungan); ?></li>
                            </ul>
                        </td>
                    </tr>

                   

                   
                    
    
                    <tr>
                        <td style="padding: 15px 24px 15px; color: #8492a6;">
                            *email ini dibuat secara otomatis, jangan membalas email ini.
                        </td>
                    </tr>
                   
    
                    <tr>
                        <td style="padding: 16px 8px; color: #8492a6; background-color: #f8f9fc; text-align: center;">
                            © <script>document.write(new Date().getFullYear())</script> .
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Hero End -->
    </body>
</html><?php /**PATH /var/www/resources/views/email/kunjungan.blade.php ENDPATH**/ ?>
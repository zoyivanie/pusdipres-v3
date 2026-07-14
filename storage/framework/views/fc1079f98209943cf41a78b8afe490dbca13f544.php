<div class="bg-white p-6 rounded-lg border border-black">
    <h1 class="text-lg font-semibold text-gray-800">Detail Kunjungan</h1>

    <div class="grid grid-cols-1 gap-6">
        
        <div>
            <label for="nama_institusi" class="text-sm font-medium text-gray-700">Nama Institusi</label>
            <input type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                value="<?php echo e($data->nama_institusi); ?>" disabled />
        </div>

        
        <div>
            <label class="text-sm font-medium text-gray-700">Nama Pemohon</label>
            <input type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                value="<?php echo e($data->user->name); ?>" disabled />
        </div>

        
        

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700">Tanggal Kunjungan</label>
                <input type="text"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                    value="<?php echo e(dateIndo($data->tanggal_kunjungan)); ?>" disabled />
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Waktu</label>
                <?php
                    $hariAngka = date('N', strtotime($data->tanggal_kunjungan));
                    $labelWaktu = '';

                    if ($hariAngka == 5) {
                        $labelWaktu =
                            $data->waktu_kunjungan == 'pagi' ? 'Pagi (09.00 - 11.00 WIB)' : 'Siang (13.30 - 15.00 WIB)';
                    } else {
                        $labelWaktu =
                            $data->waktu_kunjungan == 'pagi' ? 'Pagi (09.00 - 12.00 WIB)' : 'Siang (13.00 - 15.00 WIB)';
                    }
                ?>
                <input type="text"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                    value="<?php echo e($labelWaktu); ?>" disabled />
            </div>
        </div>

        
        <div>
            <label class="text-sm font-medium text-gray-700">Tujuan Kunjungan</label>
            <input type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                value="<?php echo e($data->tempat->nama); ?>" disabled />
        </div>

        
        <div>
            <label class="text-sm font-medium text-gray-700">Status</label>
            <div>
                <?php if($data->status == 'pending'): ?>
                    <span
                        class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-yellow-500 text-white">Menunggu
                        Verifikasi</span>
                <?php elseif($data->status == 'approved'): ?>
                    <span
                        class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-500 text-white">Disetujui</span>
                <?php elseif($data->status == 'rejected'): ?>
                    <span
                        class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-red-500 text-white">Ditolak</span>
                <?php endif; ?>
            </div>
        </div>

        
        <?php if($data->status == 'rejected'): ?>
            <div>
                <label class="text-sm font-medium text-gray-700">Catatan Penolakan</label>
                <textarea class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border" disabled><?php echo e($data->catatan_penolakan); ?></textarea>
            </div>
        <?php endif; ?>

        
        <?php if($data->approved_by != null): ?>
            <div>
                <label class="text-sm font-medium text-gray-700">Diverifikasi Oleh</label>
                <input type="text"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                    value="<?php echo e($data->user_verifikasi->name); ?>" disabled />
            </div>
        <?php endif; ?>
    </div>

</div>
<?php /**PATH /var/www/resources/views/pages/layanan-publik/kunjungan/detail-fe.blade.php ENDPATH**/ ?>
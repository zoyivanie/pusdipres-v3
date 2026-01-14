<div class="bg-white p-6 rounded-lg border border-black">
    <h1 class="text-lg font-semibold text-gray-800">Detail Kunjungan</h1>

    <div class="grid grid-cols-1 gap-6">
        {{-- Nama Institusi --}}
        <div>
            <label for="nama_institusi" class="text-sm font-medium text-gray-700">Nama Institusi</label>
            <input type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                value="{{ $data->nama_institusi }}" disabled />
        </div>

        {{-- Nama User --}}
        <div>
            <label class="text-sm font-medium text-gray-700">Nama Pemohon</label>
            <input type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                value="{{ $data->user->name }}" disabled />
        </div>

        {{-- Download Dokumen --}}
        {{-- <div>
            <a href="{{ url('uploads/layanan_publik/kunjungan/' . $data->dokumen) }}" target="_blank"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring focus:ring-black">
                <i class="bi-download mr-2"></i> Lihat Surat Permohonan
            </a>
        </div> --}}

        {{-- Tanggal & Waktu --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700">Tanggal Kunjungan</label>
                <input type="text"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                    value="{{ dateIndo($data->tanggal_kunjungan) }}" disabled />
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Waktu</label>
                @php
                    $hariAngka = date('N', strtotime($data->tanggal_kunjungan));
                    $labelWaktu = '';

                    if ($hariAngka == 5) {
                        $labelWaktu =
                            $data->waktu_kunjungan == 'pagi' ? 'Pagi (09.00 - 11.00 WIB)' : 'Siang (13.30 - 15.00 WIB)';
                    } else {
                        $labelWaktu =
                            $data->waktu_kunjungan == 'pagi' ? 'Pagi (09.00 - 12.00 WIB)' : 'Siang (13.00 - 15.00 WIB)';
                    }
                @endphp
                <input type="text"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                    value="{{ $labelWaktu }}" disabled />
            </div>
        </div>

        {{-- Tujuan --}}
        <div>
            <label class="text-sm font-medium text-gray-700">Tujuan Kunjungan</label>
            <input type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                value="{{ $data->tempat->nama }}" disabled />
        </div>

        {{-- Status --}}
        <div>
            <label class="text-sm font-medium text-gray-700">Status</label>
            <div>
                @if ($data->status == 'pending')
                    <span
                        class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-yellow-500 text-white">Menunggu
                        Verifikasi</span>
                @elseif ($data->status == 'approved')
                    <span
                        class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-500 text-white">Disetujui</span>
                @elseif ($data->status == 'rejected')
                    <span
                        class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-red-500 text-white">Ditolak</span>
                @endif
            </div>
        </div>

        {{-- Catatan Penolakan (Jika ada) --}}
        @if ($data->status == 'rejected')
            <div>
                <label class="text-sm font-medium text-gray-700">Catatan Penolakan</label>
                <textarea class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border" disabled>{{ $data->catatan_penolakan }}</textarea>
            </div>
        @endif

        {{-- Diverifikasi Oleh --}}
        @if ($data->approved_by != null)
            <div>
                <label class="text-sm font-medium text-gray-700">Diverifikasi Oleh</label>
                <input type="text"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
                    value="{{ $data->user_verifikasi->name }}" disabled />
            </div>
        @endif
    </div>

</div>

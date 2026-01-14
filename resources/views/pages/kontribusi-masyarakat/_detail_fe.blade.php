<div class="bg-white p-6 rounded-lg border border-black">

    <h1 class="text-lg font-semibold mb-6">Detail Artikel</h1>

    <div class="grid grid-cols-1 md:grid-cols-10 gap-6">

        <div class="md:col-span-3 mb-6 md:mb-0">
            <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Thumbnail</label>
            <img class="w-full h-60 rounded-lg mb-3 object-cover"
                src="{{ $data->thumbnail == null ? url('no-image.png') : url('uploads/kontribusi_masyarakat/thumbnail/' . $data->thumbnail) }} "
                id="preview_image_edit" alt="thumbnail img">
        </div>

        <div class="md:col-span-7">
            <div class="mb-4">
                <label for="judul" class="text-sm font-medium text-gray-700">Judul Artikel</label>
                <input type="text" id="judul" value="{{ $data->judul ?? 'Testing 1' }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border" readonly>
            </div>

            <div class="mb-4">
                <label for="nama" class="text-sm font-medium text-gray-700">Nama</label>
                <input type="text" id="nama" value="{{ $data->user->name ?? 'Ahmad Wal' }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border" readonly>
            </div>

            <a href="{{ url('uploads/kontribusi_masyarakat/dokumen/' . $data->dokumen) }}" target="_blank"
                class="inline-flex items-center px-4 py-2 space-x-1 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring focus:ring-black">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Unduh Dokumen</span>
            </a>
        </div>
    </div>

    <div class="mb-6 mt-6 pt-4">
        <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <span
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-3 border min-h-[100px] bg-gray-50 text-gray-700">{!! $data->deskripsi ?? 'Deskripsi Artikel...' !!}</span>
    </div>

    <div class="mb-6">
        <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal Diajukan</label>
        <input type="text" id="tanggal" value="{{ dateTimeIndo($data->created_at) }}"
            class="mt-1 block w-full md:w-1/2 min-w-[200px] rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border"
            readonly>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700">Status</label>
        @php
            $statusClass = [
                'pending' => 'bg-yellow-100 text-yellow-800',
                'approved' => 'bg-green-100 text-green-800',
                'rejected' => 'bg-red-100 text-red-800',
                'publish' => 'bg-blue-100 text-blue-800',
                'unpublish' => 'bg-red-100 text-red-800',
            ];
            $statusText = [
                'pending' => 'Menunggu Di Verifikasi',
                'approved' => 'Di Setujui',
                'rejected' => 'Di Tolak',
                'publish' => 'Di Publikasikan',
                'unpublish' => 'Draft',
                'default' => 'Unknown',
            ];
            $currentStatus = $data->status ?? 'default';
        @endphp
        <span
            class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium {{ $statusClass[$currentStatus] ?? 'bg-gray-100 text-gray-800' }}">
            {{ $statusText[$currentStatus] ?? 'Unknown' }}
        </span>
    </div>

    <div class="mt-8">
        <h2 class="text-sm font-medium text-gray-700 mb-4">Riwayat Status</h2>
        <div class="relative pl-4">
            <div class="absolute left-0 top-0 bottom-0 w-0.5 bg-gray-200"></div>

            @foreach ($data->riwayat_status ?? [] as $key => $item)
                @php
                    $status = $item->status;
                    $ringClass = [
                        'pending' => 'bg-yellow-500',
                        'approved' => 'bg-green-500',
                        'rejected' => 'bg-red-500',
                        'publish' => 'bg-blue-500',
                        'unpublish' => 'bg-red-500',
                    ];
                    $badgeClass = $statusClass[$status] ?? 'bg-gray-100 text-gray-800';
                    $displayStatus = $statusText[$status] ?? 'Unknown';
                @endphp

                <div class="mb-4 relative">
                    <div
                        class="absolute -left-2 top-1.5 w-2 h-2 {{ $ringClass[$status] ?? 'bg-gray-500' }} rounded-full ring-4 ring-white">
                    </div>
                    <div class="flex flex-col">
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $badgeClass }} w-fit">
                            {{ $displayStatus }}
                        </span>
                        <p class="text-xs text-gray-500 mt-1">{{ $item->user->name ?? 'System' }} -
                            {{ dateTimeIndo($item->created_at) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @if (($data->status ?? 'unknown') == 'rejected')
        <div class="mt-6 pt-4 border-t border-gray-200">
            <label class="block text-sm font-medium text-gray-700">Alasan Penolakan</label>
            <span
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-3 border min-h-[80px] bg-gray-50 text-gray-700">{!! $data->catatan_reject !!}</span>
        </div>
    @endif

</div>
<div class="flex justify-end mt-8">
    <button onclick="tutupDetail()"
        class="px-6 py-2 bg-black text-white text-base rounded-xl border !border-black hover:bg-white hover:!text-black hover:border-black
                                    transition duration-200 focus:outline-none">
        Tutup
    </button>
</div>

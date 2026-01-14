@foreach ($items as $item)
    <article class="entry event col-12 mb-0">
        <div class="grid-inner bg-white row g-0 p-3 border-0 rounded-5 shadow-sm h-shadow all-ts h-translate-y-sm">
            <div class="col-md-4 mb-md-0">
                <a href="{{ route('publikasi.top.detail',$item->slug) }}" class="entry-image mb-0 h-100">
                    <img src="{{ asset($item->thumbnail) }}" alt="{{ $item->judul }}" class="rounded-2 h-100 object-cover"
                        style="max-width: 100%; max-height: 250px; object-fit: cover;">
                </a>
            </div>
            <div class="col-md-8 p-4">
                <div class="entry-meta no-separator mb-1 mt-0">
                    <ul>
                        <li><a href="{{ route('publikasi.top.detail',$item->slug) }}" class="text-uppercase fw-medium"><i
                                    class="bi-calendar-event"></i>{{ dateTimeIndo($item->created_at) }}</a>
                        </li>
                    </ul>
                </div>

                <div class="entry-title nott text-dark">
                    <h5><a href="{{ route('publikasi.top.detail',$item->slug) }}" class="text-dark">{{ $item->judul }}</a></h5>
                </div>
                <div class="entry-content my-3 ">
                    <p class="mb-0">{!! limitDescription($item->deskripsi) !!}</p>
                </div>

                <div class="entry-meta no-separator">
                    <ul>
                        <li><a href="{{ route('publikasi.top.detail',$item->slug) }}" class="fw-normal"><i class="bi-arrow-right"></i>
                                Selengkapnya</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </article>
@endforeach
@if ($items->isEmpty())
    <div class="text-center">Data tidak ditemukan</div> 
@endif

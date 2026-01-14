@foreach ($items as $item)
    <div class="col-md-4 card-publication">
        <div class="p-0 text-center text-white montserrat"
            style="border-radius: 36px; overflow: hidden; background-image: url('{{ asset('assets-fe') }}/images/anri/card-bg.jpg'); width: 100%; height: auto; background-size: cover; background-repeat: no-repeat;">
            <img src="{{ asset('uploads/berita/'.$item->thumbnail) }}" class="card-img-top cover-image" alt="...">
            <div class="card-body p-4 py-5"
            style="min-height:450px;max-height:450px;"
            >
                <div class="lead text-white mb-0" style="font-size: 1.25rem;">
                    {{ limitDescription($item->judul,50) }}
                </div>
                <div class="d-flex align-items-center justify-content-center my-3" style="font-size: 12px; gap: 8px;">
                    <div class="d-flex align-items-center" style="gap: 4px;">
                        <i class="bi bi-calendar-event"></i>{{ dateIndo($item->tanggal_berita) }}
                    </div>

                    <div class="d-flex align-items-center" style="gap: 4px;">
                        <i class="bi bi-eye"></i>{{ $item->visit }}
                    </div>
                </div>
                <p class="mx-auto text-white" style="line-height: 24px; font-size: 14px; max-width: 300px;color:white !important">{!! limitDescription($item->deskripsi) !!}</p>
                <a href="{{ route('publikasi.berita.detail',$item->slug) }}" class="button button-large button-circle montserrat"
                    style="background-color: #4B4B4D;">Baca Selengkapnya</a>
            </div>
        </div>
    </div>
@endforeach

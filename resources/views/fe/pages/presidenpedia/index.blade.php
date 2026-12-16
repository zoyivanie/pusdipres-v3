@extends('fe.home-figma')
@section('title', 'Presiden Republik Indonesia — Pusdipres')
@section('page-class', 'pf-president-page')
@section('content')
@php
    $figmaPresidents = require resource_path('views/fe/parts/figma-presidents.php');
@endphp

@php
    $portrait = $figmaPresidents[$activeSlug] ?? null;
    $activeName = $listPresiden->firstWhere('slug', $activeSlug)?->nama_presiden ?? $data->nama_presiden;
    $presidentIndex = $listPresiden->search(fn ($president) => $president->slug === $activeSlug);
    $nextPresident = $listPresiden->get(($presidentIndex + 1) % max(1, $listPresiden->count()));
@endphp
<section class="pf-presidents"><div class="pf-president-heading"><div><h1>Presiden Republik Indonesia</h1><p>Kenali tokoh yang memimpin Indonesia sebagai kepala negara.</p></div>@if ($nextPresident)<a class="ph-button" href="{{ route('fe.presidenpedia.index', ['slug' => $nextPresident->slug]) }}">Presiden Selanjutnya <img src="{{ asset('assets-fe/figma-home/presidents/2-2460-imgVector.svg') }}" alt=""></a>@endif</div>
<div class="pf-president-grid">@foreach ($listPresiden as $president)@php
    $card = $figmaPresidents[$president->slug] ?? null;
@endphp
<a class="pf-president-card {{ $president->slug === $activeSlug ? 'is-selected' : '' }}" href="{{ route('fe.presidenpedia.index', ['slug' => $president->slug]) }}" @if($president->slug === $activeSlug) aria-current="page" @endif><div class="pf-portrait">@if ($card)<img src="{{ asset('assets-fe/figma-home/presidents/' . $card['image']) }}" alt="{{ $president->nama_presiden }}">@else<span>{{ $president->nama_presiden }}</span>@endif @if ($president->slug === $activeSlug)<span class="pf-selected">Dipilih</span>@endif</div><h2>{{ $president->nama_presiden }}</h2>@if ($card)<p>Presiden ke-{{ $card['order'] }} · {{ $card['period'] }}</p>@endif</a>@endforeach</div><p class="pf-grid-caption">Menampilkan {{ $listPresiden->count() }} presiden</p></section>
<div class="pf-encyclopedia">
<aside class="pf-toc"><h2><img src="{{ asset('assets-fe/figma-home/presidents/2-2552-imgSvg1.svg') }}" alt="">DAFTAR ISI</h2><nav aria-label="Daftar isi presiden">@foreach ($data->submenu as $item)<a class="pf-toc-link" href="#pres-section-{{ $item->id }}" data-section="pres-section-{{ $item->id }}">{{ $loop->iteration }}. {{ $item->nama_menu }}</a>@if ($item->submenu->count())<div class="pf-toc-children">@foreach ($item->submenu as $sub)<a class="pf-toc-link" href="#pres-sub-{{ $sub->id }}" data-section="pres-sub-{{ $sub->id }}">{{ $sub->nama_menu }}</a>@endforeach</div>@endif @endforeach</nav><a class="pf-source" href="{{ route('arsip.khazanah') }}"><img src="{{ asset('assets-fe/figma-home/presidents/2-2552-imgSvg2.svg') }}" alt=""><strong>Sumber Khazanah</strong><span>Kumpulan arsip dan referensi terkait Presiden Republik Indonesia</span></a></aside>
<article class="pf-narrative"><header class="pf-president-intro">@if ($portrait)<figure><img src="{{ asset('assets-fe/figma-home/presidents/' . $portrait['image']) }}" alt="{{ $activeName }}"><figcaption>{{ $activeName }} · {{ $portrait['period'] }}</figcaption></figure>@endif<div><p class="pf-eyebrow">PRESIDEN REPUBLIK INDONESIA</p><h2>{{ $activeName }}</h2><p>Jelajahi narasi dan arsip melalui daftar isi di samping.</p></div></header>
@forelse ($data->submenu as $item)
<section id="pres-section-{{ $item->id }}" class="pf-story" data-story data-title="{{ $item->nama_menu }}"><h2><span>{{ $loop->iteration }}</span>{{ $item->nama_menu }}</h2><div class="pf-story-body">{!! $item->konten !!}</div>
@if ($item->dokumen)<a class="pf-document" data-file="{{ asset($item->dokumen) }}" data-collection="Dokumen" href="{{ url('page-flipbook') . '?file_path=' . urlencode($item->dokumen) }}" target="_blank" rel="noopener">Buka dokumen {{ $item->nama_menu }} →</a><details class="pf-inline-document"><summary>Baca dokumen di halaman ini</summary><iframe loading="lazy" src="{{ url('page-flipbook') . '?file_path=' . urlencode($item->dokumen) }}" title="Dokumen {{ $item->nama_menu }}"></iframe></details>@endif
@if ($item->timeline->count())<a class="pf-document" data-collection="Linimasa" href="{{ url('page-timeline') . '?menu_id=' . $item->id . '&jenis=submenu' }}" target="_blank" rel="noopener">Buka linimasa {{ $item->nama_menu }} →</a><iframe class="pf-timeline" loading="lazy" src="{{ url('page-timeline') . '?menu_id=' . $item->id . '&jenis=submenu' }}" title="Linimasa {{ $item->nama_menu }}"></iframe>@endif
@if ($item->tags->count())<div class="pf-tags">@foreach ($item->tags as $tag)<a href="{{ route('search', ['tag' => $tag->tag]) }}">#{{ $tag->tag }}</a>@endforeach</div>@endif
</section>
@foreach ($item->submenu as $sub)<section id="pres-sub-{{ $sub->id }}" class="pf-story pf-substory" data-story data-title="{{ $sub->nama_menu }}"><h3>{{ $sub->nama_menu }}</h3><div class="pf-story-body">{!! $sub->konten !!}</div>
@if ($sub->dokumen)<a class="pf-document" data-file="{{ asset($sub->dokumen) }}" data-collection="Dokumen" href="{{ url('page-flipbook') . '?file_path=' . urlencode($sub->dokumen) }}" target="_blank" rel="noopener">Buka dokumen {{ $sub->nama_menu }} →</a><details class="pf-inline-document"><summary>Baca dokumen di halaman ini</summary><iframe loading="lazy" src="{{ url('page-flipbook') . '?file_path=' . urlencode($sub->dokumen) }}" title="Dokumen {{ $sub->nama_menu }}"></iframe></details>@endif
@if ($sub->timeline->count())<a class="pf-document" data-collection="Linimasa" href="{{ url('page-timeline') . '?menu_id=' . $sub->id . '&jenis=submenu_sub' }}" target="_blank" rel="noopener">Buka linimasa {{ $sub->nama_menu }} →</a><iframe class="pf-timeline" loading="lazy" src="{{ url('page-timeline') . '?menu_id=' . $sub->id . '&jenis=submenu_sub' }}" title="Linimasa {{ $sub->nama_menu }}"></iframe>@endif</section>@endforeach
@empty<p class="ph-empty">Narasi presiden belum tersedia.</p>@endforelse</article>
<aside class="pf-collections"><h2><img src="{{ asset('assets-fe/figma-home/presidents/2-2552-imgSvg.svg') }}" alt="">KOLEKSI ARSIP</h2><p id="pf-collection-title" aria-live="polite"></p><div id="pf-collection-items"><p>Pilih bagian pada daftar isi untuk melihat koleksinya.</p></div><div class="pf-study-cta"><h3>Perlu Dokumen Primer untuk Studi?</h3><p>Ajukan permohonan riset akademik dan penelusuran arsip fisik ke ruang baca Pusdipres ANRI.</p><a class="ph-button" href="{{ route('layanan.publik.permintaan-studi') }}">Ajukan Permintaan Studi →</a></div></aside></div>
<dialog id="pf-image-dialog" aria-labelledby="pf-image-caption">
    <button class="ph-close" data-close type="button" aria-label="Tutup pratinjau">×</button>
    <h2 id="pf-image-caption"></h2>
    <div id="pf-preview"></div>
    <a id="pf-open-file" target="_blank" rel="noopener noreferrer">Buka di tab baru ↗</a>
</dialog>
@endsection

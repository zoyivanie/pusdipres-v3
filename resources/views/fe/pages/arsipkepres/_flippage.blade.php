<div class="flipbook" id="flipbook">
    @foreach ($flipbook['images'] as $item)
        <div class="page page-image" id="page{{ $loop->iteration }}">
            <img src="{{ asset($item) }}" alt="Page {{ $loop->iteration }}">
        </div>
    @endforeach

    <button id="prevBtn"><i class="bi bi-arrow-left"></i></button>
    <button id="nextBtn"><i class="bi bi-arrow-right"></i></button>
    {{-- <div class="fullscreen-btn" onclick="toggleFullscreen()">Fullscreen</div> --}}
    
</div>
<div class="page-info mt-10" id="pageInfo">Page 1 of {{ $flipbook['totalPages'] }}</div>


@php
    $account = auth()->user();
    $placeholder = asset('assets-fe/images-new/anri/ic_account.png');
    $photo = $account->profile ? asset('profiles/' . $account->profile) : $placeholder;
@endphp
<link rel="stylesheet" href="{{ asset('assets-fe/figma-home/account-menu.css') }}">
<details class="ph-account" data-placeholder="{{ $placeholder }}">
    <summary aria-label="Akun Saya" title="Akun Saya">
        <img src="{{ $photo }}" alt="" width="36" height="36">
    </summary>
    <div class="ph-account-panel">
        <div class="ph-account-info">
            <img src="{{ $photo }}" alt="" width="54" height="54">
            <div>
                <strong>{{ $account->name }}</strong>
                <span>{{ $account->email }}</span>
            </div>
            <a href="{{ route('profil.edit') }}" aria-label="Edit profil">Edit
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16 12-12a3 3 0 0 1 4 4L8 20l-5 1zM14 6l4 4"/></svg>
            </a>
        </div>
        <div class="ph-account-links">
            <a href="{{ route('profil.kontribusi-masyarakat') }}">Kontribusi Masyarakat</a>
            <a href="{{ route('profil.riwayat-kontribusi') }}">Riwayat Kontribusi</a>
            <a href="{{ route('profil.riwayat-kunjungan') }}">Riwayat Kunjungan</a>
            <a href="{{ route('profil.riwayat-permintaan-studi') }}">Riwayat Permintaan Studi</a>
        </div>
        <a class="ph-account-exit" href="{{ route('logout') }}" aria-label="Keluar" title="Keluar">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 3H4v18h6M10 12h11m-5-5 5 5-5 5"/></svg>
        </a>
    </div>
</details>
<script src="{{ asset('assets-fe/figma-home/account-menu.js') }}" defer></script>

@extends('fe.home-figma')
@section('title', 'Layanan Kunjungan — Pusdipres')
@section('page-class', 'pf-visit-page')
@section('custom-css'){!! RecaptchaV3::initJs() !!}@endsection
@section('content')
<section class="pf-visit-hero"><p class="pf-eyebrow"><a href="{{ route('homepage') }}">BERANDA</a> / LAYANAN / KUNJUNGAN</p><h1>Temukan sejarah bangsa.<br>Rencanakan kunjungan Anda.</h1><p>Jelajahi Gedung Cagar Budaya ANRI dan Pameran Tetap Arsip Presiden Sukarno bersama Pusat Studi Arsip Statis Kepresidenan. Kunjungan menjadi ruang belajar untuk mengenal arsip, perjalanan kepemimpinan nasional, dan warisan sejarah Indonesia.</p></section>
<section class="pf-hours" aria-label="Informasi kunjungan"><article><h2>Senin–Kamis</h2><p>Pagi 09.00–12.00 WIB<br>Siang 13.00–15.00 WIB</p></article><article><h2>Jumat</h2><p>Pagi 09.00–11.00 WIB<br>Siang 13.30–15.00 WIB</p></article><article><h2>Rencanakan lebih mudah</h2><p>1 Pilih tanggal dan sesi<br>2 Lengkapi informasi kunjungan<br>3 Periksa kembali pengajuan</p></article></section>
<section class="pf-booking"><h2>Mulai rencanakan kunjungan</h2><p>Pilih tanggal, lalu lengkapi informasi rencana kunjungan sesuai jadwal yang tersedia.</p><button class="pf-text-button" data-open="pf-guide">Lihat panduan pengajuan →</button>
@if (session('success'))<p class="pf-alert pf-success" role="status">{{ session('success') }}</p>@endif
@if (session('error'))<p class="pf-alert" role="alert">{{ session('error') }}</p>@endif
@if ($errors->any())<div class="pf-alert" role="alert"><strong>Periksa kembali pengajuan:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="pf-booking-grid"><div class="pf-calendar-panel"><h3>01 Pilih tanggal kedatangan</h3><div class="pf-calendar-nav"><h4 id="pf-month" aria-live="polite"></h4><button type="button" id="pf-prev-month" aria-label="Bulan sebelumnya">‹</button><button type="button" id="pf-next-month" aria-label="Bulan berikutnya">›</button></div><div class="pf-weekdays" aria-hidden="true"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div><div id="pf-calendar" class="pf-calendar" aria-label="Pilih tanggal" data-events-url="{{ route('layanan.publik.kunjungan.data-calendar') }}"></div><p class="pf-calendar-legend">Biru: tanggal dipilih · Abu-abu: tidak dapat dipilih · Titik: ada kegiatan</p><p id="pf-date-label" aria-live="polite">Belum ada tanggal dipilih.</p><p id="pf-calendar-status" role="status">Memuat jadwal…</p><ul id="pf-day-events"></ul><p>Jadwal dan ketersediaan dikonfirmasi oleh petugas.</p></div>
<form class="pf-form pf-booking-form" id="pf-visit-form" method="post" action="{{ route('layanan.publik.kunjungan.store') }}">@csrf @honeypot<h3>02 Informasi kunjungan</h3>
<label for="tanggal_kunjungan">Tanggal kunjungan *</label><input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan') }}" required>
<label for="waktu_kunjungan">Sesi kunjungan *</label><select id="waktu_kunjungan" name="waktu_kunjungan" required><option value="">Pilih sesi</option><option value="pagi" {{ old('waktu_kunjungan') === 'pagi' ? 'selected' : '' }}>Pagi</option><option value="siang" {{ old('waktu_kunjungan') === 'siang' ? 'selected' : '' }}>Siang</option></select>
<label for="tujuan_kunjungan">Tujuan kegiatan *</label><select id="tujuan_kunjungan" name="tujuan_kunjungan" required><option value="">Pilih tujuan</option>@foreach ($tempatKunjungan as $item)<option value="{{ $item->id }}" {{ old('tujuan_kunjungan') == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>@endforeach</select>
<label for="kegiatan_kunjungan">Kegiatan kunjungan *</label><select id="kegiatan_kunjungan" name="kegiatan_kunjungan" required><option value="">Pilih kegiatan</option>@foreach (['kunjungan wisata' => 'Kunjungan Wisata', 'peliputan' => 'Peliputan', 'kegiatan fotografi (Nonkomersial)' => 'Kegiatan Fotografi (Nonkomersial)', 'lainnya' => 'Lainnya'] as $value => $label)<option value="{{ $value }}" {{ old('kegiatan_kunjungan') === $value ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select>
<div id="pf-other-purpose" @if(old('kegiatan_kunjungan') !== 'lainnya') hidden @endif><label for="tujuan_lainnya">Tujuan lainnya *</label><input id="tujuan_lainnya" name="tujuan_lainnya" value="{{ old('tujuan_lainnya') }}"></div>
<label for="jumlah_pengunjung">Jumlah pengunjung *</label><input id="jumlah_pengunjung" name="jumlah_pengunjung" type="number" min="1" step="1" value="{{ old('jumlah_pengunjung') }}" required>
<label for="nama_institusi">Nama instansi / komunitas / perorangan *</label><input id="nama_institusi" name="nama_institusi" value="{{ old('nama_institusi') }}" required>
@auth
<label for="pf-visit-name">Nama penanggung jawab</label><input id="pf-visit-name" value="{{ auth()->user()->name }}" readonly>
<label for="pf-visit-email">Email</label><input id="pf-visit-email" value="{{ auth()->user()->email }}" readonly>
<label for="pf-visit-wa">Nomor WhatsApp</label><input id="pf-visit-wa" value="{{ auth()->user()->no_wa ?? '' }}" readonly><small>Kontak mengikuti akun Anda. <a href="{{ route('profil.edit') }}">Perbarui profil</a> jika ada perubahan.</small>
@endauth
<p>Pastikan data yang Anda isi benar agar petugas dapat menghubungi Anda untuk konfirmasi.</p>{!! RecaptchaV3::field('register') !!}
@guest<a class="ph-button" href="{{ route('login') }}">Masuk untuk mengajukan kunjungan</a><a class="pf-text-button" href="{{ route('register') }}">Belum punya akun? Daftar</a>
@else @if (!auth()->user()->is_active)<p class="pf-alert">Akun Anda belum diverifikasi. Silakan tunggu verifikasi admin sebelum mengajukan kunjungan.</p>@else<button type="submit" class="ph-button">Ajukan Kunjungan</button>@endif @endguest
</form></div></section>
@endsection

<footer>
    <div class="footer">
        <div class="footer-grid">
            <!-- Top Section -->
            {{-- <div class="top-footer">
                <div class="organization-info">
                    <div class="organization-logo">
                        <img class="image-logo" src="{{ asset('assets-fe') }}/images-new/anri/logo-anri.png"
                            alt="Logo Organisasi">
                        <div class="organization-details">
                            <div class="organization-name-footer">{!! footerData()['judulFooter'] !!}</div>
                            <div class="organization-address">
                                {{ footerData()['alamatFooter'] }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="search-section">
                    <div class="search-container">
                        <div class="text-field-search">
                            <div class="footer-input-search">
                                <div class="icon-ionicons-sharp-search-sharp">
                                    <img src="{{ asset('assets-fe') }}/images-new/anri/ic_search.png" alt="Search Icon">
                                </div>
                                <input type="text" class="input-text" placeholder="Cari...">
                            </div>
                        </div>
                        <button class="button">
                            <span class="button-text">Cari</span>
                        </button>
                    </div>
                </div>
            </div> --}}
            <!-- Columns Section -->
            <div class="columns">
                <div class="menu-column">
                    <div class="menu-title">Navigasi</div>
                    <a href="{{ route('pameran.cagar-budaya') }}" class="menu-item">Gedung Cagar Budaya</a>
                    <a href="{{ route('fe.presidenpedia.index') }}" class="menu-item">Presidenpedia</a>
                    <a href="{{ route('arsip.khazanah') }}" class="menu-item">Khazanah Arsip</a>
                </div>

                <div class="menu-column">
                    <div class="menu-title">Akses cepat</div>
                    <a href="{{ route('layanan.publik.kunjungan') }}" class="menu-item">Jadwal Kunjungan</a>
                    <a href="{{ route('layanan.publik.permintaan-studi') }}" class="menu-item">Permintaan Studi</a>
                    <a href="https://arsipkepresidenan.anri.go.id/" target="_black" class="menu-item">Pameran
                        Virtual</a>
                    <a href="{{ route('publikasi.event') }}" class="menu-item">Event</a>
                </div>

                <div class="menu-column">
                    <div class="menu-title">Kontak kami</div>
                    <div class="menu-item-kontak">{{ footerData()['noTelponFooter'] }}</div>
                    <div class="menu-item-kontak">Email : {{ footerData()['emailFooter'] }}</div>
                    <div class="menu-item-kontak">Instagram : @arsipnasionalri</div>
                    <div class="menu-item-kontak">
                        Website : <a href="https://anri.go.id/" style="color: #000000;">https://anri.go.id/</a>
                    </div>
                </div>

                <div class="menu-column">
                    <div class="menu-title">Kunjungan Laman : {{ visitors() }}</div>
                    <div class="social-section">
                        <div class="social-title">SOSIAL MEDIA KAMI</div>
                        <div class="social-icons">
                            <a href="{{ footerData()['linkYoutubeFooter'] }}" class="social-icon" target="_blank">
                                <img src="{{ asset('assets-fe') }}/images-new/anri/youtube.svg" alt="YouTube"
                                    class="img-sosial-icon">
                            </a>
                            <a href="{{ footerData()['linkFacebookFooter'] }}" class="social-icon" target="_blank">
                                <img src="{{ asset('assets-fe') }}/images-new/anri/facebook.svg" alt="Facebook"
                                    class="img-sosial-icon">
                            </a>
                            <a href="{{ footerData()['linkTwitterFooter'] }}" class="social-icon" target="_blank">
                                <img src="{{ asset('assets-fe') }}/images-new/anri/twitter.svg" alt="Twitter"
                                    class="img-sosial-icon">
                            </a>
                            <a href="{{ footerData()['linkInstagramFooter'] }}" class="social-icon" target="_blank">
                                <img src="{{ asset('assets-fe') }}/images-new/anri/instagram.svg" alt="Instagram"
                                    class="img-sosial-icon">
                            </a>
                            <a href="{{ footerData()['linkInstagramFooter'] }}" class="social-icon" target="_blank">
                                <img src="{{ asset('assets-fe') }}/images-new/anri/tiktok.svg" alt="TikTok"
                                    class="img-sosial-icon">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="bottom-footer">
            <div class="copyright">
                {{ footerData()['copyRightFooter'] }}
            </div>
            <div class="footer-links">
                <a href="/" class="footer-link">Beranda</a>
                <a href="{{ route('profil.kontak') }}" class="footer-link">Hubungi Kami</a>
                <a href="{{ route('profil.tentang') }}" class="footer-link">Tentang Kami</a>
            </div>
        </div>

    </div>
</footer>

<footer>
    <div class="footer">
        <div class="footer-grid">
            <!-- Top Section -->
            
            <!-- Columns Section -->
            <div class="columns">
                <div class="menu-column">
                    <div class="menu-title">Navigasi</div>
                    <a href="<?php echo e(route('pameran.cagar-budaya')); ?>" class="menu-item">Gedung Cagar Budaya</a>
                    <a href="<?php echo e(route('fe.presidenpedia.index')); ?>" class="menu-item">Presidenpedia</a>
                    <a href="<?php echo e(route('arsip.khazanah')); ?>" class="menu-item">Khazanah Arsip</a>
                </div>

                <div class="menu-column">
                    <div class="menu-title">Akses cepat</div>
                    <a href="<?php echo e(route('layanan.publik.kunjungan')); ?>" class="menu-item">Jadwal Kunjungan</a>
                    <a href="<?php echo e(route('layanan.publik.permintaan-studi')); ?>" class="menu-item">Permintaan Studi</a>
                    <a href="https://arsipkepresidenan.anri.go.id/" target="_black" class="menu-item">Pameran
                        Virtual</a>
                    <a href="<?php echo e(route('publikasi.event')); ?>" class="menu-item">Event</a>
                </div>

                <div class="menu-column">
                    <div class="menu-title">Kontak kami</div>
                    <div class="menu-item-kontak"><?php echo e(footerData()['noTelponFooter']); ?></div>
                    <div class="menu-item-kontak">Email : <?php echo e(footerData()['emailFooter']); ?></div>
                    <div class="menu-item-kontak">Instagram : @arsipnasionalri</div>
                    <div class="menu-item-kontak">
                        Website : <a href="https://anri.go.id/" style="color: #000000;">https://anri.go.id/</a>
                    </div>
                </div>

                <div class="menu-column">
                    <div class="menu-title">Kunjungan Laman : <?php echo e(visitors()); ?></div>
                    <div class="social-section">
                        <div class="social-title">SOSIAL MEDIA KAMI</div>
                        <div class="social-icons">
                            <a href="<?php echo e(footerData()['linkYoutubeFooter']); ?>" class="social-icon" target="_blank">
                                <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/youtube.svg" alt="YouTube"
                                    class="img-sosial-icon">
                            </a>
                            <a href="<?php echo e(footerData()['linkFacebookFooter']); ?>" class="social-icon" target="_blank">
                                <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/facebook.svg" alt="Facebook"
                                    class="img-sosial-icon">
                            </a>
                            <a href="<?php echo e(footerData()['linkTwitterFooter']); ?>" class="social-icon" target="_blank">
                                <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/twitter.svg" alt="Twitter"
                                    class="img-sosial-icon">
                            </a>
                            <a href="<?php echo e(footerData()['linkInstagramFooter']); ?>" class="social-icon" target="_blank">
                                <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/instagram.svg" alt="Instagram"
                                    class="img-sosial-icon">
                            </a>
                            <a href="<?php echo e(footerData()['linkInstagramFooter']); ?>" class="social-icon" target="_blank">
                                <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/tiktok.svg" alt="TikTok"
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
                <?php echo e(footerData()['copyRightFooter']); ?>

            </div>
            <div class="footer-links">
                <a href="/" class="footer-link">Beranda</a>
                <a href="<?php echo e(route('profil.kontak')); ?>" class="footer-link">Hubungi Kami</a>
                <a href="<?php echo e(route('profil.tentang')); ?>" class="footer-link">Tentang Kami</a>
            </div>
        </div>

    </div>
</footer>
<?php /**PATH C:\laragon\www\Presidenpedia-v3\resources\views/fe/parts/footer.blade.php ENDPATH**/ ?>
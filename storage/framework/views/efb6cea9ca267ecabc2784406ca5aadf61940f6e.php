<header class="header">
    <!-- Top Section dengan Logo, Search, dan Login -->
    <div class="header-top">
        <a href="<?php echo e(route('homepage')); ?>" class="logo-link">
            <div class="logo-section">
                <img class="" src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/logo-anri-new.png" alt="Logo ANRI"
                    style="height: 60px; width: auto; object-fit: contain;">
                <div class="logo-text">
                    <div class="organization-name">
                        Pusat Studi Arsip<br>Statis Kepresidenan
                    </div>
                    <div class="unit-name">
                        Unit Mandiri Eselon II ANRI
                    </div>
                </div>
            </div>
        </a>

        <div class="mobile-menu-toggle" id="mobileMenuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="header-actions">
            <div class="search-container-header">
                <form class="d-flex search-form" action="<?php echo e(route('search')); ?>">
                    <input type="text" name="keyword" class="search-input" placeholder="Cari..." autocomplete="off">
                </form>

                <img class="search-icon" src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/ic_search.png" alt="Search">
            </div>
            <?php if(Auth::check()): ?>
                <?php if(Auth::user()->hasRole('Umum')): ?>
                    <!-- START: DROPDOWN AKUN -->
                    <div class="account-menu-wrapper">
                        <?php if(empty(Auth::user()->profile)): ?>
                            <img id="accountToggle" src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/ic_account.png"
                                alt="Account" class="img-account-profile">
                        <?php else: ?>
                            <img id="accountToggle" src="<?php echo e(asset('profiles/' . Auth::user()->profile)); ?>"
                                alt="Account" class="img-account-profile">
                        <?php endif; ?>
                        <div id="accountDropdown" class="account-dropdown-menu">

                            <!-- Top Section with User Info (Grup 323 Top) -->
                            <div class="user-info-container">
                                <div class="user-info-section">
                                    <?php if(empty(Auth::user()->profile)): ?>
                                        <img class="ellipse-3"
                                            src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/ic_account.png"
                                            alt="Profile Image" />
                                    <?php else: ?>
                                        <img class="ellipse-3" src="<?php echo e(asset('profiles/' . Auth::user()->profile)); ?>"
                                            alt="Profile Image" />
                                    <?php endif; ?>
                                    <div>
                                        <div class="nama-account"><?php echo e(Auth::user()->name); ?></div>
                                        <div class="alamat-email"><?php echo e(Auth::user()->email); ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="user-info-container">
                                <a href="<?php echo e(route('profil.edit')); ?>" class="edit-button">
                                    <!-- Edit Icon SVG (Union-1 equivalent) -->
                                    Edit
                                    &nbsp;&nbsp;
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                                        <path d="M17 3a2.85 2.85 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                    </svg>
                                </a>
                            </div>

                            <!-- Grup Kegiatan Pengguna (Group 186) -->
                            <div class="menu-items-group">
                                <a href="<?php echo e(route('profil.kontribusi-masyarakat')); ?>"
                                    class="menu-item-account">Kontribusi Masyarakat</a>
                                <a href="<?php echo e(route('profil.riwayat-kontribusi')); ?>" class="menu-item-account">Riwayat
                                    Kontribusi</a>
                                <a href="<?php echo e(route('profil.riwayat-kunjungan')); ?>" class="menu-item-account">Riwayat
                                    Kunjungan</a>
                                <a href="<?php echo e(route('profil.riwayat-permintaan-studi')); ?>"
                                    class="menu-item-account">Riwayat Permintaan Studi</a>
                            </div>

                            <!-- Logout (Log In 1 equivalent) -->
                            <div class="logout-item">
                                <!-- Logout Icon SVG -->
                                <a href="<?php echo e(route('logout')); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>
                                </a>
                            </div>

                        </div>
                    </div>
                    <!-- END: DROPDOWN AKUN -->
                <?php else: ?>
                    <a class="button-primary" href="<?php echo e(route('login')); ?>">Login</a>
                <?php endif; ?>
            <?php else: ?>
                <a class="button-primary" href="<?php echo e(route('login')); ?>">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Secondary Navigation -->
    <nav class="secondary-nav" id="secondaryNav">
        <ul class="secondary-nav-items">
            <li class="secondary-nav-item">
                <a class="" style="color: black" href="<?php echo e(route('homepage')); ?>">BERANDA</a>
            </li>
            <li class="secondary-nav-item">
                PROFIL
                <svg class="chevron-down" xmlns="http://www.w3.org/2000/svg" width="10" height="5"
                    viewBox="0 0 10 5" fill="none">
                    <path d="M0.5 0.5L4.5625 4.25L8.625 0.5" stroke="black" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <div class="submenu">
                    <a href="<?php echo e(route('profil.kontak')); ?>" class="submenu-item">Hubungi Kami</a>
                    <a href="<?php echo e(route('profil.tentang')); ?>" class="submenu-item">Tentang Pusdipres</a>
                    <a href="<?php echo e(route('profil.struktur')); ?>" class="submenu-item">Struktur Organisasi</a>
                </div>
            </li>
            <li class="secondary-nav-item">
                PAMERAN ARSIP
                <svg class="chevron-down" xmlns="http://www.w3.org/2000/svg" width="10" height="5"
                    viewBox="0 0 10 5" fill="none">
                    <path d="M0.5 0.5L4.5625 4.25L8.625 0.5" stroke="black" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <div class="submenu">
                    <a href="<?php echo e(route('pameran.arsip-tetap-soekarno')); ?>" class="submenu-item">MEMORY OF THE WORLD -
                        TO BUILD THE WORLD A NEW</a>
                    <a href="<?php echo e(route('pameran.arsip-hariini')); ?>" class="submenu-item">ARSIP PRESIDEN HARI INI</a>
                    <a href="<?php echo e(route('pameran.cagar-budaya')); ?>" class="submenu-item">GEDUNG CAGAR BUDAYA ANRI</a>
                    <a href="https://arsipkepresidenan.anri.go.id/" target="_black" class="submenu-item">PAMERAN
                        VIRTUAL ARSIP PRESIDEN SUKARNO</a>
                    <a href="<?php echo e(route('arsip.digital')); ?>" class="submenu-item">NASKAH SUMBER ARSIP</a>
                    <a href="<?php echo e(route('arsip.katalog')); ?>" class="submenu-item">KATALOG PAMERAN</a>
                </div>
            </li>
            <li class="secondary-nav-item">
                PUBLIKASI
                <svg class="chevron-down" xmlns="http://www.w3.org/2000/svg" width="10" height="5"
                    viewBox="0 0 10 5" fill="none">
                    <path d="M0.5 0.5L4.5625 4.25L8.625 0.5" stroke="black" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <div class="submenu">
                    <a href="<?php echo e(route('publikasi.jaspres')); ?>" class="submenu-item">Jasa Presiden</a>
                    <a href="<?php echo e(route('publikasi.top')); ?>" class="submenu-item">Top Secret</a>
                    <a href="<?php echo e(route('publikasi.diskusi')); ?>" class="submenu-item">Diskusi Online Pusdipres</a>
                    <a href="<?php echo e(route('publikasi.berita')); ?>" class="submenu-item">Berita</a>
                    <a href="<?php echo e(route('publikasi.event')); ?>" class="submenu-item">Event</a>
                </div>
            </li>
            <li class="secondary-nav-item">
                KONTRIBUSI MASYARAKAT
                <svg class="chevron-down" xmlns="http://www.w3.org/2000/svg" width="10" height="5"
                    viewBox="0 0 10 5" fill="none">
                    <path d="M0.5 0.5L4.5625 4.25L8.625 0.5" stroke="black" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <div class="submenu">
                    <a href="<?php echo e(route('kontribusi-masyarakat.pameran-arsip')); ?>" class="submenu-item">Artikel Dari
                        Masyarakat</a>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Main Navigation -->
    <nav class="main-nav" id="mainNav">
        <ul class="main-nav-items">
            <li class="main-nav-item">
                <a href="<?php echo e(route('layanan.publik.kunjungan')); ?>" style="color: white;">JADWAL KUNJUNGAN</a>
            </li>
            <li class="main-nav-item">
                PRESIDENPEDIA
                <img class="main-chevron-down" src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/chevron-down.svg"
                    alt="Dropdown">
                <div class="main-submenu">
                    <a href="<?php echo e(route('fe.presidenpedia.index', ['slug' => 'presiden-sukarno'])); ?>"
                        class="main-submenu-item">PRESIDEN SUKARNO</a>
                    <a href="<?php echo e(route('fe.presidenpedia.index', ['slug' => 'presiden-soeharto'])); ?>"
                        class="main-submenu-item">PRESIDEN SOEHARTO</a>
                    <a href="<?php echo e(route('fe.presidenpedia.index', ['slug' => 'presiden-bj-habibie'])); ?>"
                        class="main-submenu-item">PRESIDEN BJ HABIBIE</a>
                    <a href="<?php echo e(route('fe.presidenpedia.index', ['slug' => 'presiden-abdurrahman-wahid'])); ?>"
                        class="main-submenu-item">PRESIDEN ABDURRAHMAN WAHID</a>
                    <a href="<?php echo e(route('fe.presidenpedia.index', ['slug' => 'presiden-megawati-soekarnoputri'])); ?>"
                        class="main-submenu-item">PRESIDEN MEGAWATI SOEKARNOPUTRI</a>
                    <a href="<?php echo e(route('fe.presidenpedia.index', ['slug' => 'presiden-susilo-bambang-yudhoyono'])); ?>"
                        class="main-submenu-item">PRESIDEN SUSILO BAMBANG YUDHOYONO</a>
                    <a href="<?php echo e(route('fe.presidenpedia.index', ['slug' => 'presiden-joko-widodo'])); ?>"
                        class="main-submenu-item">PRESIDEN JOKO WIDODO</a>
                    <a href="<?php echo e(route('fe.presidenpedia.index', ['slug' => 'presiden-prabowo-subianto'])); ?>"
                        class="main-submenu-item">PRESIDEN PRABOWO SUBIANTO</a>
                </div>
            </li>
            <li class="main-nav-item">
                <a href="<?php echo e(route('arsip.khazanah')); ?>" style="color: white;"> KHAZANAH ARSIP</a>
            </li>
            <li class="main-nav-item">
                <a href="<?php echo e(route('layanan.publik.permintaan-studi')); ?>" style="color: white;"> PERMINTAAN STUDI</a>
            </li>
	     <li class="main-nav-item">
                <a href="https://perpustakaan.anri.go.id/" target="_blank"  style="color: white;"> PERPUSTAKAAN</a>
            </li>
        </ul>
    </nav>
</header>

<?php $__env->startPush('custome-scripts'); ?>
    <script>
        // Main Navigation Mobile Functionality
        class MainNavMobile {
            constructor() {
                this.mainNav = document.getElementById('mainNav');
                this.mainNavItems = document.querySelectorAll('.main-nav-item');
                this.isMobile = window.innerWidth <= 768;

                this.init();
            }

            init() {
                this.bindEvents();
                this.handleResize();
            }

            bindEvents() {
                // Main nav items dengan dropdown
                this.mainNavItems.forEach(item => {
                    const hasSubmenu = item.querySelector('.main-submenu');
                    if (hasSubmenu) {
                        item.addEventListener('click', (e) => this.handleMainNavClick(e, item));

                        // Submenu items - allow navigation
                        const submenuItems = item.querySelectorAll('.main-submenu-item');
                        submenuItems.forEach(subItem => {
                            subItem.addEventListener('click', (e) => this.handleSubmenuItemClick(e));
                        });
                    }
                });

                // Global events
                document.addEventListener('click', (e) => this.handleDocumentClick(e));
                window.addEventListener('resize', () => this.handleResize());
            }

            handleMainNavClick(e, item) {
                if (!this.isMobile) return;

                e.stopPropagation();
                e.preventDefault();

                const wasActive = item.classList.contains('active');
                const submenu = item.querySelector('.main-submenu');
                const chevron = item.querySelector('.main-chevron-down');

                if (!submenu) return;

                // Trigger event untuk menutup secondary nav
                this.notifySecondaryNavClose();

                // Close other main nav dropdowns
                this.closeOtherMainNavDropdowns(item);

                if (!wasActive) {
                    this.openMainNavDropdown(item, submenu, chevron);
                } else {
                    this.closeMainNavDropdown(item, submenu, chevron);
                }
            }

            handleSubmenuItemClick(e) {
                if (this.isMobile) {
                    e.stopPropagation();
                    setTimeout(() => {
                        this.closeAllMainNavDropdowns();
                    }, 100);
                }
            }

            handleDocumentClick(e) {
                if (!this.isMobile) return;

                const isClickInsideMainNav = this.mainNav.contains(e.target);

                if (!isClickInsideMainNav) {
                    this.closeAllMainNavDropdowns();
                }
            }

            handleResize() {
                const wasMobile = this.isMobile;
                this.isMobile = window.innerWidth <= 768;

                if (wasMobile !== this.isMobile) {
                    this.closeAllMainNavDropdowns();
                    this.resetMainNavStyles();
                }
            }

            openMainNavDropdown(item, submenu, chevron) {
                item.classList.add('active');

                const originalDisplay = submenu.style.display;
                const originalMaxHeight = submenu.style.maxHeight;

                submenu.style.display = 'block';
                submenu.style.maxHeight = 'none';
                const height = submenu.scrollHeight;

                submenu.style.display = originalDisplay;
                submenu.style.maxHeight = originalMaxHeight;

                // Animate chevron
                if (chevron) {
                    chevron.style.transform = 'rotate(180deg)';
                }

                requestAnimationFrame(() => {
                    submenu.style.maxHeight = height + 'px';
                });
            }

            closeMainNavDropdown(item, submenu, chevron) {
                item.classList.remove('active');
                submenu.style.maxHeight = '0';

                // Reset chevron
                if (chevron) {
                    chevron.style.transform = 'rotate(0deg)';
                }
            }

            closeOtherMainNavDropdowns(currentItem) {
                this.mainNavItems.forEach(item => {
                    if (item !== currentItem) {
                        const submenu = item.querySelector('.main-submenu');
                        const chevron = item.querySelector('.main-chevron-down');
                        if (submenu) {
                            this.closeMainNavDropdown(item, submenu, chevron);
                        }
                    }
                });
            }

            closeAllMainNavDropdowns() {
                this.mainNavItems.forEach(item => {
                    const submenu = item.querySelector('.main-submenu');
                    const chevron = item.querySelector('.main-chevron-down');
                    if (submenu) {
                        this.closeMainNavDropdown(item, submenu, chevron);
                    }
                });
            }

            resetMainNavStyles() {
                this.mainNavItems.forEach(item => {
                    const submenu = item.querySelector('.main-submenu');
                    const chevron = item.querySelector('.main-chevron-down');

                    if (submenu) {
                        submenu.style.maxHeight = '';
                        submenu.style.display = '';
                    }

                    if (chevron) {
                        chevron.style.transform = '';
                    }
                });
            }

            // Method untuk komunikasi dengan secondary nav
            notifySecondaryNavClose() {
                const event = new CustomEvent('mainNavOpened');
                document.dispatchEvent(event);
            }

            // Method untuk menerima perintah close dari secondary nav
            onSecondaryNavOpened() {
                this.closeAllMainNavDropdowns();
            }
        }

        // Secondary Navigation Mobile Functionality
        class SecondaryNavMobile {
            constructor() {
                this.secondaryNav = document.getElementById('secondaryNav');
                this.secondaryNavItems = document.querySelectorAll('.secondary-nav-item');
                this.isMobile = window.innerWidth <= 768;

                this.init();
            }

            init() {
                this.bindEvents();
                this.handleResize();
            }

            bindEvents() {
                // Secondary nav items
                this.secondaryNavItems.forEach(item => {
                    item.addEventListener('click', (e) => this.handleSecondaryNavClick(e, item));

                    const submenuItems = item.querySelectorAll('.submenu-item');
                    submenuItems.forEach(subItem => {
                        subItem.addEventListener('click', (e) => this.handleSubmenuItemClick(e));
                    });
                });

                // Listen events dari main nav
                document.addEventListener('mainNavOpened', () => this.onMainNavOpened());

                // Global events
                document.addEventListener('click', (e) => this.handleDocumentClick(e));
                window.addEventListener('resize', () => this.handleResize());
            }

            handleSecondaryNavClick(e, item) {
                if (!this.isMobile) return;

                e.stopPropagation();

                const submenu = item.querySelector('.submenu');
                // HANYA JIKA ADA SUBMENU, KITA CEGAH DEFAULT ACTION (NAVIGASI)
                if (submenu) {
                    e.preventDefault();
                    const wasActive = item.classList.contains('active');

                    // Trigger event untuk menutup main nav
                    this.notifyMainNavClose();

                    // Close other secondary nav dropdowns
                    this.closeOtherSecondaryNavDropdowns(item);

                    if (!wasActive) {
                        this.openSecondaryNavDropdown(item, submenu);
                    } else if (wasActive) {
                        this.closeSecondaryNavDropdown(item, submenu);
                    }
                }
            }

            handleSubmenuItemClick(e) {
                if (this.isMobile) {
                    e.stopPropagation();
                    setTimeout(() => {
                        this.closeAllSecondaryNavDropdowns();
                    }, 100);
                }
            }

            handleDocumentClick(e) {
                if (!this.isMobile) return;

                const isClickInsideSecondaryNav = this.secondaryNav.contains(e.target);

                if (!isClickInsideSecondaryNav) {
                    this.closeAllSecondaryNavDropdowns();
                }
            }

            handleResize() {
                const wasMobile = this.isMobile;
                this.isMobile = window.innerWidth <= 768;

                if (wasMobile !== this.isMobile) {
                    this.closeAllSecondaryNavDropdowns();
                    this.resetSecondaryNavStyles();
                }
            }

            openSecondaryNavDropdown(item, submenu) {
                item.classList.add('active');

                const originalDisplay = submenu.style.display;
                const originalMaxHeight = submenu.style.maxHeight;

                submenu.style.display = 'block';
                submenu.style.maxHeight = 'none';
                const height = submenu.scrollHeight;

                submenu.style.display = originalDisplay;
                submenu.style.maxHeight = originalMaxHeight;

                requestAnimationFrame(() => {
                    submenu.style.maxHeight = height + 'px';
                });
            }

            closeSecondaryNavDropdown(item, submenu) {
                item.classList.remove('active');
                submenu.style.maxHeight = '0';
            }

            closeOtherSecondaryNavDropdowns(currentItem) {
                this.secondaryNavItems.forEach(item => {
                    if (item !== currentItem) {
                        const submenu = item.querySelector('.submenu');
                        if (submenu) {
                            this.closeSecondaryNavDropdown(item, submenu);
                        }
                    }
                });
            }

            closeAllSecondaryNavDropdowns() {
                this.secondaryNavItems.forEach(item => {
                    const submenu = item.querySelector('.submenu');
                    if (submenu) {
                        this.closeSecondaryNavDropdown(item, submenu);
                    }
                });
            }

            resetSecondaryNavStyles() {
                this.secondaryNavItems.forEach(item => {
                    const submenu = item.querySelector('.submenu');
                    if (submenu) {
                        submenu.style.maxHeight = '';
                        submenu.style.display = '';
                    }
                });
            }

            // Method untuk komunikasi dengan main nav
            notifyMainNavClose() {
                const event = new CustomEvent('secondaryNavOpened');
                document.dispatchEvent(event);
            }

            // Method untuk menerima perintah close dari main nav
            onMainNavOpened() {
                this.closeAllSecondaryNavDropdowns();
            }
        }

        // Main Mobile Menu Controller
        class MobileMenuController {
            constructor() {
                this.mobileMenuToggle = document.getElementById('mobileMenuToggle');
                this.secondaryNav = document.getElementById('secondaryNav');
                this.mainNav = document.getElementById('mainNav');

                this.secondaryNavMobile = new SecondaryNavMobile();
                this.mainNavMobile = new MainNavMobile();
                this.isMobile = window.innerWidth <= 768;

                this.init();
            }

            init() {
                this.bindEvents();

                // Setup komunikasi antara main nav dan secondary nav
                this.setupNavigationCommunication();
            }

            bindEvents() {
                // Mobile menu toggle
                this.mobileMenuToggle.addEventListener('click', (e) => this.handleMenuToggle(e));

                // Global events
                document.addEventListener('click', (e) => this.handleDocumentClick(e));
                document.addEventListener('keydown', (e) => this.handleKeydown(e));
                window.addEventListener('resize', () => this.handleResize());
            }

            setupNavigationCommunication() {
                // When main nav opens, close secondary nav dropdowns
                document.addEventListener('mainNavOpened', () => {
                    this.secondaryNavMobile.onMainNavOpened();
                });

                // When secondary nav opens, close main nav dropdowns
                document.addEventListener('secondaryNavOpened', () => {
                    this.mainNavMobile.onSecondaryNavOpened();
                });
            }

            handleMenuToggle(e) {
                e.stopPropagation();
                const isActive = this.secondaryNav.classList.contains('active');

                if (isActive) {
                    this.closeAllMenus();
                } else {
                    this.openAllMenus();
                }
            }

            handleDocumentClick(e) {
                if (!this.isMobile) return;

                const isClickInsideNav = this.secondaryNav.contains(e.target) ||
                    this.mainNav.contains(e.target) ||
                    this.mobileMenuToggle.contains(e.target);

                if (!isClickInsideNav) {
                    this.closeAllMenus();
                }
            }

            handleKeydown(e) {
                if (e.key === 'Escape' && this.isMobile) {
                    this.closeAllMenus();
                }
            }

            handleResize() {
                const wasMobile = this.isMobile;
                this.isMobile = window.innerWidth <= 768;

                if (wasMobile !== this.isMobile) {
                    this.closeAllMenus();
                    this.resetAllStyles();
                }
            }

            openAllMenus() {
                this.secondaryNav.classList.add('active');
                this.mainNav.classList.add('active');
                this.animateHamburger(true);
                this.lockBodyScroll(true);
            }

            closeAllMenus() {
                this.secondaryNav.classList.remove('active');
                this.mainNav.classList.remove('active');

                // Close all dropdowns
                this.secondaryNavMobile.closeAllSecondaryNavDropdowns();
                this.mainNavMobile.closeAllMainNavDropdowns();

                this.animateHamburger(false);
                this.lockBodyScroll(false);
            }

            animateHamburger(isActive) {
                const spans = this.mobileMenuToggle.querySelectorAll('span');

                if (isActive) {
                    spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                    spans[1].style.opacity = '0';
                    spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
                } else {
                    spans[0].style.transform = 'none';
                    spans[1].style.opacity = '1';
                    spans[2].style.transform = 'none';
                }
            }

            lockBodyScroll(shouldLock) {
                if (this.isMobile) {
                    document.body.style.overflow = shouldLock ? 'hidden' : 'auto';
                    document.documentElement.style.overflow = shouldLock ? 'hidden' : 'auto';
                }
            }

            resetAllStyles() {
                this.secondaryNavMobile.resetSecondaryNavStyles();
                this.mainNavMobile.resetMainNavStyles();
            }
        }

        // Initialize mobile menu controller
        document.addEventListener('DOMContentLoaded', () => {
            new MobileMenuController();
        });

        //Account Toogle
        document.addEventListener('DOMContentLoaded', () => {
            const accountToggle = document.getElementById('accountToggle');
            const accountDropdown = document.getElementById('accountDropdown');
            const accountMenuWrapper = document.querySelector('.account-menu-wrapper');

            // Fungsi untuk menutup dropdown akun
            function closeAccountDropdown() {
                accountDropdown.classList.remove('active');
            }

            // Toggle dropdown akun saat ikon diklik
            if (accountToggle && accountDropdown) {
                accountToggle.addEventListener('click', (event) => {
                    event.stopPropagation();
                    // closeAccountDropdown(); // Tutup jika sudah aktif
                    accountDropdown.classList.toggle('active');
                });
            }

            // Menutup dropdown akun ketika klik di luar area dropdown
            document.addEventListener('click', (event) => {
                if (accountMenuWrapper && !accountMenuWrapper.contains(event.target)) {
                    closeAccountDropdown();
                }
            });

        });

        //Fleksibilitas Tinggi Header
        document.addEventListener('DOMContentLoaded', updateMainContentPadding);
        window.addEventListener('resize', updateMainContentPadding);
        window.addEventListener('orientationchange', updateMainContentPadding);
        window.addEventListener('load', updateMainContentPadding);

        function updateMainContentPadding() {
            var header = document.querySelector('.header');
            var mainContent = document.querySelector('.main-content');
            var carousel = document.querySelector('#myCarousel');

            // 1. TAMBAHKAN: Deklarasi dan inisialisasi screenWidth
            var screenWidth = window.innerWidth;

            // Deklarasi viewportHeight di sini agar bisa digunakan di manapun (tapi ini OK)
            var viewportHeight = window.innerHeight;

            // Tentukan breakpoint desktop.
            var desktopBreakpoint = 992;

            if (header && mainContent) {
                // Ambil tinggi header setelah semua kontennya dimuat dan di-layout
                var headerHeight = header.offsetHeight -3 ;

                // Terapkan tinggi header sebagai padding-top ke konten utama (ini selalu berjalan)
                mainContent.style.paddingTop = headerHeight + 'px';

                // Fleksibilitas tinggi untuk carousel
                if (carousel && screenWidth >= desktopBreakpoint) {

                    // Hitung tinggi carousel: Tinggi Viewport - Tinggi Header
                    var carouselHeight = viewportHeight - headerHeight;

                    // Terapkan tinggi baru ke carousel (untuk desktop)
                    carousel.style.height = carouselHeight + 'px';

                } else if (carousel && screenWidth < desktopBreakpoint) {
                    // JIKA LAYAR MOBILE/TABLET: Setel tinggi carousel ke 'auto'
                    carousel.style.height = 'auto';
                }
                return headerHeight;
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('submit', '.search-form', function(e) {
                e.preventDefault();

                // 'this' akan merujuk ke form yang sedang aktif dikirim
                const currentForm = $(this);
                const inputField = currentForm.find('input[name="keyword"]');
                const keywordValue = inputField.val().trim();
                const url = currentForm.attr('action');

                // Validasi
                if (keywordValue === "") {
                    inputField.attr('placeholder', "Keyword tidak boleh kosong!");
                    setTimeout(() => {
                        inputField.attr('placeholder', "Cari...");
                    }, 2000);
                    return;
                }

                window.location.href = url + "?keyword=" + encodeURIComponent(keywordValue);
            });

            $('.search-icon').on('click', function() {
                $('.search-form').submit();
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/parts/header.blade.php ENDPATH**/ ?>
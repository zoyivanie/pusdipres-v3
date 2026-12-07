1<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>

	<meta http-equiv="content-type" content="text/html; charset=utf-8">
	<meta http-equiv="x-ua-compatible" content="IE=edge">
	<meta name="author" content="SemiColonWeb">
	<meta name="description" content="Get Canvas to build powerful websites easily with the Highly Customizable &amp; Best Selling Bootstrap Template, today.">

	<!-- Core Style -->
	<link rel="stylesheet" href="{{ asset('assets-fe') }}/style.css">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets-fe') }}/images/anri/logo-anri-2.png">


	<!-- Font Icons -->
	<link rel="stylesheet" href="{{ asset('assets-fe') }}/css/font-icons.css">

	<!-- Plugins/Components CSS -->
	<link rel="stylesheet" href="{{ asset('assets-fe') }}/css/swiper.css">

	<!-- Custom CSS -->
	<link rel="stylesheet" href="{{ asset('assets-fe') }}/css/custom.css">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

	<!-- Document Title
	============================================= -->
	<title>Pusat Studi Arsip Statis Kepresidenan</title>

</head>

<body class="stretched">

	<!-- Document Wrapper
	============================================= -->
	<div id="wrapper">

		<!-- Header
		============================================= -->
		<header id="header" class="full-header">
			<div id="header-wrap">
				<div class="container">
					<div class="header-row">

						<!-- Logo
						============================================= -->
						<div id="logo" class="me-5 border-end">
							<a href="index.html">
								<img class="logo-default" srcset="{{ asset('assets-fe') }}/images/anri/logo-anri.png" src="{{ asset('assets-fe') }}/images/anri/logo-anri.png" alt="Canvas Logo">
							</a>
						</div><!-- #logo end -->

						<div class="primary-menu-trigger ms-auto">
							<button class="cnvs-hamburger" type="button" title="Open Mobile Menu">
								<span class="cnvs-hamburger-box"><span class="cnvs-hamburger-inner"></span></span>
							</button>
						</div>

						<!-- Primary Navigation
						============================================= -->
						<nav class="primary-menu mx-auto with-arrows" data-arrow-class="bi-chevron-down">

							<ul class="menu-container">
								<li class="menu-item">
									<a class="menu-link" href="index.html"><div>Beranda</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="index.html"><div>Profil</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="index.html"><div>Arsip Kepresidenan</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="index.html"><div>Pameran Arsip</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="index.html"><div>Publikasi</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="index.html"><div>Layanan Publik</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="index.html"><div>Kontribusi Masyarakat</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="index.html"><div>PresidenPedia</div></a>
								</li>
								<li class="menu-item menu-item-btn py-3">
									<button class="btn btn-primary">Login</button>
								</li>
							</ul>

						</nav>

						<button class="btn btn-primary px-3 btn-cta">Login</button>

					</div>
				</div>
			</div>
			<div class="header-wrap-clone"></div>
		</header>

		<section id="slider" class="slider-element slider-parallax swiper_wrapper min-vh-60 min-vh-md-100 py-0">
			<div class="slider-inner">

				<div class="swiper swiper-parent">
					<div class="swiper-wrapper">
						@foreach ($slider as $item)
						<div class="swiper-slide dark">
							<div class="container" style="position: relative;">
								<div class="headline" style="max-width: 493px; padding-top: 180px;">
									<h1 class="fw-bold mb-0" style="font-size: 2.25rem;">{{ $item->judul }}</h2>
									<p style="opacity: 0.7;">{{ $item->deskripsi }}</p>
									{{-- <a href="#" class="btn-cta-hero float-end button button-circle" style="background-color: #026CB8;">Selengkapnya</a> --}}
								</div>
								<!-- <div class="slider-caption slider-caption-center">
									<h2 data-animate="fadeInUp">Judul Slider</h2>
									<p class="d-none d-sm-block" data-animate="fadeInUp" data-delay="200">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut, veniam voluptates. Corrupti suscipit blanditiis eos repudiandae molestias voluptas a quo!</p>
									<a href="#" class="button button-circle button-blue" data-animate="fadeInUp" data-delay="400">Selengkapnya</a>
								</div> -->
							</div>
							<div class="swiper-slide-bg" style="background-image: url('{{ asset('uploads/cms/slider/'.$item->gambar) }}');"></div>
						</div>
						@endforeach

						{{-- <div class="swiper-slide dark">
							<div class="container">
								<div class="slider-caption slider-caption-center">
									<h2 data-animate="fadeInUp">Beautifully Flexible</h2>
									<p class="d-none d-sm-block" data-animate="fadeInUp" data-delay="200">Looks beautiful &amp; ultra-sharp on Retina Screen Displays. Powerful Layout with Responsive functionality that can be adapted to any screen size.</p>
								</div>
							</div>
							<div class="video-wrap no-placeholder">
								<video poster="{{ asset('assets-fe') }}/images/videos/deskwork.jpg" preload="auto" loop autoplay muted playsinline>
									<source src='{{ asset('assets-fe') }}/images/videos/deskwork.mp4' type='video/mp4'>
									<source src='{{ asset('assets-fe') }}/images/videos/deskwork.webm' type='video/webm'>
								</video>
								<div class="video-overlay" style="background-color: rgba(0,0,0,0.55);"></div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="container">
								<div class="slider-caption">
									<h2 data-animate="fadeInUp">Great Performance</h2>
									<p class="d-none d-sm-block" data-animate="fadeInUp" data-delay="200">You'll be surprised to see the Final Results of your Creation &amp; would crave for more.</p>
								</div>
							</div>
							<div class="swiper-slide-bg" style="background-image: url('{{ asset('assets-fe') }}/images/slider/swiper/3.jpg'); background-position: center top;"></div>
						</div> --}}
					</div>
					<div class="slider-arrow-left custom-left-arrow"><svg style="color: white;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="m8.5 12.8l5.7 5.6c.4.4 1 .4 1.4 0s.4-1 0-1.4l-4.9-5l4.9-5c.4-.4.4-1 0-1.4c-.2-.2-.4-.3-.7-.3s-.5.1-.7.3l-5.7 5.6c-.4.5-.4 1.1 0 1.6q0-.15 0 0"/></svg></div>
					<div class="slider-arrow-right custom-right-arrow"><svg style="color: white;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M15.54 11.29L9.88 5.64a1 1 0 0 0-1.42 0a1 1 0 0 0 0 1.41l4.95 5L8.46 17a1 1 0 0 0 0 1.41a1 1 0 0 0 .71.3a1 1 0 0 0 .71-.3l5.66-5.65a1 1 0 0 0 0-1.47"/></svg></div>
				</div>

			</div>
		</section>


		<section id="content">
			<div class="container">
				<h2 class="text-center section-title">Layanan Unggulan</h2>

				<!-- Carousel wrapper -->
				<div id="carouselMultiItemExample" data-mdb-carousel-init class="carousel slide carousel-dark text-center" data-mdb-ride="carousel">
					<!-- Controls -->
					<div class="d-flex align-items-center justify-content-between" style="width: 100%; gap: 8px; position: absolute; bottom: 50%; left: 0;">
						<button data-mdb-button-init type="button"
						data-mdb-target="#carouselMultiItemExample" data-mdb-slide="prev" class="carousel-control-prev position-relative btn d-flex align-items-center justify-content-center text-white c-btn-prev"><i class="uil uil-angle-left-b"></i></button>
						<button data-mdb-button-init type="button"
						data-mdb-target="#carouselMultiItemExample" data-mdb-slide="next" class="carousel-control-next position-relative btn d-flex align-items-center justify-content-center text-white c-btn-next"><i class="uil uil-angle-right-b"></i></button>
					</div>
					<!-- Inner -->
					<div class="carousel-inner py-4">
						<!-- Single item -->
						<div class="carousel-item active">
							<div class="container">
								<div class="row">
									<div class="col-lg-4">
										<div class="card text-center bg-primary" style="border-radius: 36px;">
											<div class="card-body" style="padding: 56px 0;">
												<img src="{{ asset('assets-fe') }}/images/anri/booking.png" alt="..." height="64" class="mb-2">
												<h3 class="fw-bold text-white" style="font-size: 28px;">LAYANAN 1</h3>
												<p class="text-white mx-auto my-3" style="max-width: 240px; font-size: 18px;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum sequi itaque placeat voluptates reiciendis ullam totam doloribus corporis vitae magnam.</p>
												<a href="#" class="button button-large button-circle button-white mt-3" style="color: #026CB8;">Selengkapnya</a>
											</div>
										</div>
									</div>

									<div class="col-lg-4 d-none d-lg-block">
										<div class="card text-center" style="border-radius: 36px;">
											<div class="card-body" style="padding: 56px 0;">
												<img src="{{ asset('assets-fe') }}/images/anri/complaint.png" alt="..." height="64" class="mb-2">
												<h3 class="fw-bold" style="font-size: 28px;">LAYANAN 2</h3>
												<p class="text-black mx-auto my-3" style="opacity: 0.5; max-width: 240px; font-size: 18px;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum sequi itaque placeat voluptates reiciendis ullam totam doloribus corporis vitae magnam.</p>
												<a href="#" class="button button-large button-circle mt-3" style="background-color: #026CB8;">Selengkapnya</a>
											</div>
										</div>
									</div>

									<div class="col-lg-4 d-none d-lg-block">
										<div class="card text-center bg-primary" style="border-radius: 36px;">
											<div class="card-body" style="padding: 56px 0;">
												<img src="{{ asset('assets-fe') }}/images/anri/booking.png" alt="..." height="64" class="mb-2">
												<h3 class="fw-bold text-white" style="font-size: 28px;">LAYANAN 3</h3>
												<p class="text-white mx-auto my-3" style="max-width: 240px; font-size: 18px;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum sequi itaque placeat voluptates reiciendis ullam totam doloribus corporis vitae magnam.</p>
												<a href="#" class="button button-large button-circle button-white mt-3" style="color: #026CB8;">Selengkapnya</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- Single item -->
						<div class="carousel-item">
							<div class="container">
								<div class="row">
									<div class="col-lg-4">
										<div class="card text-center bg-primary" style="border-radius: 36px;">
											<div class="card-body" style="padding: 56px 0;">
												<img src="{{ asset('assets-fe') }}/images/anri/booking.png" alt="..." height="64" class="mb-2">
												<h3 class="fw-bold text-white" style="font-size: 28px;">LAYANAN 4</h3>
												<p class="text-white mx-auto my-3" style="max-width: 240px; font-size: 18px;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum sequi itaque placeat voluptates reiciendis ullam totam doloribus corporis vitae magnam.</p>
												<a href="#" class="button button-large button-circle button-white mt-3" style="color: #026CB8;">Selengkapnya</a>
											</div>
										</div>
									</div>

									<div class="col-lg-4 d-none d-lg-block">
										<div class="card text-center" style="border-radius: 36px;">
											<div class="card-body" style="padding: 56px 0;">
												<img src="{{ asset('assets-fe') }}/images/anri/complaint.png" alt="..." height="64" class="mb-2">
												<h3 class="fw-bold" style="font-size: 28px;">LAYANAN 5</h3>
												<p class="text-black mx-auto my-3" style="opacity: 0.5; max-width: 240px; font-size: 18px;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum sequi itaque placeat voluptates reiciendis ullam totam doloribus corporis vitae magnam.</p>
												<a href="#" class="button button-large button-circle mt-3" style="background-color: #026CB8;">Selengkapnya</a>
											</div>
										</div>
									</div>

									<div class="col-lg-4 d-none d-lg-block">
										<div class="card text-center bg-primary" style="border-radius: 36px;">
											<div class="card-body" style="padding: 56px 0;">
												<img src="{{ asset('assets-fe') }}/images/anri/booking.png" alt="..." height="64" class="mb-2">
												<h3 class="fw-bold text-white" style="font-size: 28px;">LAYANAN 6</h3>
												<p class="text-white mx-auto my-3" style="max-width: 240px; font-size: 18px;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum sequi itaque placeat voluptates reiciendis ullam totam doloribus corporis vitae magnam.</p>
												<a href="#" class="button button-large button-circle button-white mt-3" style="color: #026CB8;">Selengkapnya</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- Inner -->
				</div>
				<!-- Carousel wrapper -->
			</div>
		</section>

		<!-- <section>
			<div class="container">

				<div id="oc-events" class="owl-carousel events-carousel carousel-widget" data-margin="0" data-pagi="false" data-items="1" data-items-lg="2" data-items-xl="2">

					<div class="oc-item">
						<div class="card text-center bg-primary" style="border-radius: 36px;">
							<div class="" style="padding: 56px 0;">
								<img src="{{ asset('assets-fe') }}/images/anri/booking.png" alt="..." height="64" width="64" class="mb-2" style="width: 64px !important;">
								<h3 class="fw-bold text-white" style="font-size: 28px;">LAYANAN 1</h3>
								<p class="text-white mx-auto my-3" style="max-width: 240px; font-size: 18px;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum sequi itaque placeat voluptates reiciendis ullam totam doloribus corporis vitae magnam.</p>
								<a href="#" class="button button-large button-circle button-white mt-3" style="color: #026CB8;">Selengkapnya</a>
							</div>
						</div>
					</div>
					<div class="oc-item">
						<div class="card text-center bg-primary" style="border-radius: 36px;">
							<div class="" style="padding: 56px 0;">
								<img src="{{ asset('assets-fe') }}/images/anri/booking.png" alt="..." height="64" width="64" class="mb-2" style="width: 64px !important;">
								<h3 class="fw-bold text-white" style="font-size: 28px;">LAYANAN 1</h3>
								<p class="text-white mx-auto my-3" style="max-width: 240px; font-size: 18px;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum sequi itaque placeat voluptates reiciendis ullam totam doloribus corporis vitae magnam.</p>
								<a href="#" class="button button-large button-circle button-white mt-3" style="color: #026CB8;">Selengkapnya</a>
							</div>
						</div>
					</div>

					<div class="oc-item">
						<article class="entry event p-3">
							<div class="grid-inner bg-contrast-0 row g-0 p-3 border-0 rounded-5 shadow-sm h-shadow all-ts h-translate-y-sm">
								<div class="col-12 mb-md-0">
									<a href="#" class="entry-image">
										<img src="https://source.unsplash.com/nF8xhLMmg0c/800x450" alt="Inventore voluptates velit totam ipsa tenetur" class="rounded-2">
										<div class="bg-overlay">
											<div class="bg-overlay-content justify-content-start align-items-start">
												<div class="badge bg-light text-dark rounded-pill">In-Person Event</div>
											</div>
										</div>
									</a>
								</div>
								<div class="col-12 p-4 pt-0">
									<div class="entry-meta no-separator mb-1 mt-0">
										<ul>
											<li><a href="#" class="text-uppercase fw-medium">Mon, Feb 12 @ 3:00PM</a></li>
										</ul>
									</div>

									<div class="entry-title nott">
										<h3><a href="#">Women's WordCamp 2022</a></h3>
									</div>
									<div class="entry-content my-3">
										<p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis.</p>
									</div>

									<div class="entry-meta no-separator">
										<ul>
											<li><a href="#" class="fw-normal"><i class="uil uil-map-marker"></i> Chiang Mai, Thailand</a></li>
										</ul>
									</div>
								</div>
							</div>
						</article>
					</div>

					<div class="oc-item">
						<article class="entry event p-3">
							<div class="grid-inner bg-contrast-0 row g-0 p-3 border-0 rounded-5 shadow-sm h-shadow all-ts h-translate-y-sm">
								<div class="col-12 mb-md-0">
									<a href="#" class="entry-image">
										<img src="https://source.unsplash.com/cd7i9vYIyeY/800x450" alt="Inventore voluptates velit totam ipsa tenetur" class="rounded-2">
										<div class="bg-overlay">
											<div class="bg-overlay-content justify-content-start align-items-start">
												<div class="badge bg-light text-dark rounded-pill">Private Event</div>
											</div>
										</div>
									</a>
								</div>
								<div class="col-12 p-4 pt-0">
									<div class="entry-meta no-separator mb-1 mt-0">
										<ul>
											<li><a href="#" class="text-uppercase fw-medium">Fri, Mar 5 @ 11:00AM</a></li>
										</ul>
									</div>

									<div class="entry-title nott">
										<h3><a href="#">London Product Conference</a></h3>
									</div>
									<div class="entry-content my-3">
										<p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis.</p>
									</div>

									<div class="entry-meta no-separator">
										<ul>
											<li><a href="#" class="fw-normal"><i class="uil uil-map-marker"></i> London, UK</a></li>
										</ul>
									</div>
								</div>
							</div>
						</article>
					</div>

					<div class="oc-item">
						<article class="entry event p-3">
							<div class="grid-inner bg-contrast-0 row g-0 p-3 border-0 rounded-5 shadow-sm h-shadow all-ts h-translate-y-sm">
								<div class="col-12 mb-md-0">
									<a href="#" class="entry-image">
										<img src="https://source.unsplash.com/nwLTVwb7DbU/800x450" alt="Inventore voluptates velit totam ipsa tenetur" class="rounded-2">
										<div class="bg-overlay">
											<div class="bg-overlay-content justify-content-start align-items-start">
												<div class="badge bg-light text-dark rounded-pill">Online Event</div>
											</div>
										</div>
									</a>
								</div>
								<div class="col-12 p-4 pt-0">
									<div class="entry-meta no-separator mb-1 mt-0">
										<ul>
											<li><a href="#" class="text-uppercase fw-medium">Fri, Jan 23 @ 5:30PM</a></li>
										</ul>
									</div>

									<div class="entry-title nott">
										<h3><a href="#">New York WordCamp 2022</a></h3>
									</div>
									<div class="entry-content my-3">
										<p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis.</p>
									</div>

									<div class="entry-meta no-separator">
										<ul>
											<li><a href="#" class="fw-normal"><i class="uil uil-map-marker"></i> New York, USA</a></li>
										</ul>
									</div>
								</div>
							</div>
						</article>
					</div>

				</div>
			</div>
		</section> -->

		<section style="background-color: #F2F7FF;">
			<div class="container">
				<div class="text-center mb-5">
					<h2 class="mb-2 section-title">Berita <span class="text-primary">Terbaru</span></h2>
					<p class="mx-auto" style="max-width: 675px; color: #4B4B4D;">Lorem ipsum dolor sit amet consectetur adipisicing elit. Autem qui repudiandae odio rerum, in quasi dicta illum fuga nostrum dolorum.</p>
				</div>

				<div class="row">
						<div class="col-md-4 card-publication">
							<div class="p-0 text-center text-white montserrat" style="border-radius: 36px; overflow: hidden; background-image: url('{{ asset('assets-fe') }}/images/anri/card-bg.jpg'); width: 100%; height: auto; background-size: cover; background-repeat: no-repeat;">
								<img src="{{ asset('assets-fe') }}/images/anri/card-image.jpg" class="card-img-top" alt="...">
								<div class="card-body p-4 py-5">
								  <div class="lead text-white mb-0" style="font-size: 24px;">ipsum dolor sit amet, consectetur</div>
								  <div class="d-flex align-items-center justify-content-center my-3" style="font-size: 12px; gap: 8px;">
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/calendar-2.png" alt="" srcset="">14 Okt 23</div>
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/user.png" alt="" srcset="">Lorem</div>
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/communication.png" alt="" srcset="">20</div>
								  </div>
								  <p class="mx-auto" style="line-height: 24px; font-size: 14px; max-width: 300px;">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Magnam optio quam veniam, laboriosam expedita qui facere sunt rem a maiores?</p>
								  <a href="#" class="button button-large button-circle montserrat" style="background-color: #4B4B4D;">Baca Selengkapnya</a>
								</div>
							  </div>
						</div>
						<div class="col-md-4 card-publication">
							<div class="p-0 text-center text-white montserrat" style="border-radius: 36px; overflow: hidden; background-image: url('{{ asset('assets-fe') }}/images/anri/card-bg.jpg'); width: 100%; height: auto; background-size: cover; background-repeat: no-repeat;">
								<img src="{{ asset('assets-fe') }}/images/anri/card-image.jpg" class="card-img-top" alt="...">
								<div class="card-body p-4 py-5">
								  <div class="lead text-white mb-0" style="font-size: 24px;">ipsum dolor sit amet, consectetur</div>
								  <div class="d-flex align-items-center justify-content-center my-3" style="font-size: 12px; gap: 8px;">
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/calendar-2.png" alt="" srcset="">14 Okt 23</div>
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/user.png" alt="" srcset="">Lorem</div>
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/communication.png" alt="" srcset="">20</div>
								  </div>
								  <p class="mx-auto" style="line-height: 24px; font-size: 14px; max-width: 300px;">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Magnam optio quam veniam, laboriosam expedita qui facere sunt rem a maiores?</p>
								  <a href="#" class="button button-large button-circle montserrat" style="background-color: #4B4B4D;">Baca Selengkapnya</a>
								</div>
							  </div>
						</div>
						<div class="col-md-4 card-publication">
							<div class="p-0 text-center text-white montserrat" style="border-radius: 36px; overflow: hidden; background-image: url('{{ asset('assets-fe') }}/images/anri/card-bg.jpg'); width: 100%; height: auto; background-size: cover; background-repeat: no-repeat;">
								<img src="{{ asset('assets-fe') }}/images/anri/card-image.jpg" class="card-img-top" alt="...">
								<div class="card-body p-4 py-5">
								  <div class="lead text-white mb-0" style="font-size: 24px;">ipsum dolor sit amet, consectetur</div>
								  <div class="d-flex align-items-center justify-content-center my-3" style="font-size: 12px; gap: 8px;">
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/calendar-2.png" alt="" srcset="">14 Okt 23</div>
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/user.png" alt="" srcset="">Lorem</div>
									<div class="d-flex align-items-center" style="gap: 4px;"><img src="{{ asset('assets-fe') }}/images/anri/communication.png" alt="" srcset="">20</div>
								  </div>
								  <p class="mx-auto" style="line-height: 24px; font-size: 14px; max-width: 300px;">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Magnam optio quam veniam, laboriosam expedita qui facere sunt rem a maiores?</p>
								  <a href="#" class="button button-large button-circle montserrat" style="background-color: #4B4B4D;">Baca Selengkapnya</a>
								</div>
							  </div>
						</div>
				</div>
				<div class="mt-5">
					<ul class="pagination pagination-circle" style="justify-content: center;">
						<li class="page-item"><a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#" aria-label="Previous"> <span aria-hidden="true">«</span></a></li>
						<li class="page-item active"><a style="background-color: #4B4B4D;" class="page-link border-0" href="#">1</a></li>
						<li class="page-item"><a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#">2</a></li>
						<li class="page-item"><a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#">3</a></li>
						<li class="page-item"><a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#">4</a></li>
						<li class="page-item"><a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#">5</a></li>
						<li class="page-item"><a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#" aria-label="Next"><span aria-hidden="true">»</span></a></li>
					  </ul>
				</div>
			</div>
		</section>

		<section>
			<div class="container">
				<div class="d-flex justify-content-between flex-column flex-md-row mb-4">
					<h2 class="mb-2 section-title">Publikasi Terbaru</h2>
					<div>
						<a href="#" class="button button-large button-circle button-purple" style="background-color: #2B2B5E;">Publikasi Lainnya</a>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 card-publication">
						<div class="shadow" style="border-radius: 36px; overflow: hidden;">
							<div class="card-body p-4 d-flex g-4">
								<div class="text-center me-4">
									<div class="mb-2" style="width: 100px; height: 100px; border-radius: 32px; background-color: #2B2B5E;"></div>
									<a  href="#" class="d-flex align-items-center justify-content-center mx-auto" style="width: 36px; height: 36px; background-color: #2B2B5E; border-radius: 100%;">
										<img src="{{ asset('assets-fe') }}/images/anri/location.png" alt="">
									</a>
								</div>
								<div>
									<div class="mb-0" style="font-size: 24px; font-weight: 700;">17 Mei 2024</div>
									<p class="card-text" style="opacity: 0.5;">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Magnam optio quam veniam, laboriosam expedita qui facere sunt rem a maiores?</p>
								</div>
							</div>
						  </div>
					</div>
					<div class="col-md-6 card-publication">
						<div class="shadow" style="border-radius: 36px; overflow: hidden;">
							<div class="card-body p-4 d-flex g-4">
								<div class="text-center me-4">
									<div class="mb-2" style="width: 100px; height: 100px; border-radius: 32px; background-color: #2B2B5E;"></div>
									<a  href="#" class="d-flex align-items-center justify-content-center mx-auto" style="width: 36px; height: 36px; background-color: #2B2B5E; border-radius: 100%;">
										<img src="{{ asset('assets-fe') }}/images/anri/location.png" alt="">
									</a>
								</div>
								<div>
									<div class="mb-0" style="font-size: 24px; font-weight: 700;">17 Mei 2024</div>
									<p class="card-text" style="opacity: 0.5;">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Magnam optio quam veniam, laboriosam expedita qui facere sunt rem a maiores?</p>
								</div>
							</div>
						  </div>
					</div>
					<div class="col-md-6 card-publication">
						<div class="shadow" style="border-radius: 36px; overflow: hidden;">
							<div class="card-body p-4 d-flex g-4">
								<div class="text-center me-4">
									<div class="mb-2" style="width: 100px; height: 100px; border-radius: 32px; background-color: #2B2B5E;"></div>
									<a  href="#" class="d-flex align-items-center justify-content-center mx-auto" style="width: 36px; height: 36px; background-color: #2B2B5E; border-radius: 100%;">
										<img src="{{ asset('assets-fe') }}/images/anri/location.png" alt="">
									</a>
								</div>
								<div>
									<div class="mb-0" style="font-size: 24px; font-weight: 700;">17 Mei 2024</div>
									<p class="card-text" style="opacity: 0.5;">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Magnam optio quam veniam, laboriosam expedita qui facere sunt rem a maiores?</p>
								</div>
							</div>
						  </div>
					</div>
					<div class="col-md-6 card-publication">
						<div class="shadow" style="border-radius: 36px; overflow: hidden;">
							<div class="card-body p-4 d-flex g-4">
								<div class="text-center me-4">
									<div class="mb-2" style="width: 100px; height: 100px; border-radius: 32px; background-color: #2B2B5E;"></div>
									<a  href="#" class="d-flex align-items-center justify-content-center mx-auto" style="width: 36px; height: 36px; background-color: #2B2B5E; border-radius: 100%;">
										<img src="{{ asset('assets-fe') }}/images/anri/location.png" alt="">
									</a>
								</div>
								<div>
									<div class="mb-0" style="font-size: 24px; font-weight: 700;">17 Mei 2024</div>
									<p class="card-text" style="opacity: 0.5;">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Magnam optio quam veniam, laboriosam expedita qui facere sunt rem a maiores?</p>
								</div>
							</div>
						  </div>
					</div>
				</div>
			</div>
		</section>

		<section>
			<div class="container">
				<h2 class="section-title">Link Terkait</h2>
				<div class="row">
					<div class="col-md-4 card-publication">
						<div class="card border-0" style="border-radius: 36px; overflow: hidden; height: 14rem; position: relative; background-color: #0C153E;">
							<div class="card-body d-flex align-items-center justify-content-center">
								<a href="#" class="button button-rounded button-purple" style="font-size: 18px; border-radius: 12px; background-color: rgba(225, 52, 50, 0.2);">Card 1</a>
							</div>
							<a href="#" class="btn rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; position: absolute; bottom: 24px; left:28px; z-index: 10; background-color: #636363;"><img src="{{ asset('assets-fe') }}/images/anri/publish.png" alt=""></a>
							<div style="width: 300px; height: 80px; background-color: #0098DB; transform: rotate(45deg); position: absolute; bottom: 8px; left: -140px; "></div>
						</div>
					</div>
					<div class="col-md-4 card-publication">
						<div class="card border-0" style="border-radius: 36px; overflow: hidden; height: 14rem; position: relative; background-color: #0C153E;">
							<div class="card-body d-flex align-items-center justify-content-center">
								<a href="#" class="button button-rounded button-purple" style="font-size: 18px; border-radius: 12px; background-color: rgba(225, 52, 50, 0.2);">Card 1</a>
							</div>
							<a href="#" class="btn rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; position: absolute; bottom: 24px; left:28px; z-index: 10; background-color: #636363;"><img src="{{ asset('assets-fe') }}/images/anri/publish.png" alt=""></a>
							<div style="width: 300px; height: 80px; background-color: #0098DB; transform: rotate(45deg); position: absolute; bottom: 8px; left: -140px; "></div>
						</div>
					</div>
					<div class="col-md-4 card-publication">
						<div class="card border-0" style="border-radius: 36px; overflow: hidden; height: 14rem; position: relative; background-color: #0C153E;">
							<div class="card-body d-flex align-items-center justify-content-center">
								<a href="#" class="button button-rounded button-purple" style="font-size: 18px; border-radius: 12px; background-color: rgba(225, 52, 50, 0.2);">Card 1</a>
							</div>
							<a href="#" class="btn rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; position: absolute; bottom: 24px; left:28px; z-index: 10; background-color: #636363;"><img src="{{ asset('assets-fe') }}/images/anri/publish.png" alt=""></a>
							<div style="width: 300px; height: 80px; background-color: #0098DB; transform: rotate(45deg); position: absolute; bottom: 8px; left: -140px; "></div>
						</div>
					</div>
					<div class="col-md-4 card-publication">
						<div class="card border-0" style="border-radius: 36px; overflow: hidden; height: 14rem; position: relative; background-color: #0C153E;">
							<div class="card-body d-flex align-items-center justify-content-center">
								<a href="#" class="button button-rounded button-purple" style="font-size: 18px; border-radius: 12px; background-color: rgba(225, 52, 50, 0.2);">Card 1</a>
							</div>
							<a href="#" class="btn rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; position: absolute; bottom: 24px; left:28px; z-index: 10; background-color: #636363;"><img src="{{ asset('assets-fe') }}/images/anri/publish.png" alt=""></a>
							<div style="width: 300px; height: 80px; background-color: #0098DB; transform: rotate(45deg); position: absolute; bottom: 8px; left: -140px; "></div>
						</div>
					</div>
					<div class="col-md-4 card-publication">
						<div class="card border-0" style="border-radius: 36px; overflow: hidden; height: 14rem; position: relative; background-color: #0C153E;">
							<div class="card-body d-flex align-items-center justify-content-center">
								<a href="#" class="button button-rounded button-purple" style="font-size: 18px; border-radius: 12px; background-color: rgba(225, 52, 50, 0.2);">Card 1</a>
							</div>
							<a href="#" class="btn rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; position: absolute; bottom: 24px; left:28px; z-index: 10; background-color: #636363;"><img src="{{ asset('assets-fe') }}/images/anri/publish.png" alt=""></a>
							<div style="width: 300px; height: 80px; background-color: #0098DB; transform: rotate(45deg); position: absolute; bottom: 8px; left: -140px; "></div>
						</div>
					</div>
					<div class="col-md-4 card-publication">
						<div class="card border-0" style="border-radius: 36px; overflow: hidden; height: 14rem; position: relative; background-color: #0C153E;">
							<div class="card-body d-flex align-items-center justify-content-center">
								<a href="#" class="button button-rounded button-purple" style="font-size: 18px; border-radius: 12px; background-color: rgba(225, 52, 50, 0.2);">Card 1</a>
							</div>
							<a href="#" class="btn rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; position: absolute; bottom: 24px; left:28px; z-index: 10; background-color: #636363;"><img src="{{ asset('assets-fe') }}/images/anri/publish.png" alt=""></a>
							<div style="width: 300px; height: 80px; background-color: #0098DB; transform: rotate(45deg); position: absolute; bottom: 8px; left: -140px; "></div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section>
			<div class="container">
				<div class="row">
					<div class="critic col-md-6">
						<div class="mb-4">
							<h2 class="mb-0 section-title" style="color: #026CB8;">Kritik dan Saran</h2>
							<div style="width: 72px; height: 4px; background-color: #026CB8;"></div>
						</div>
						<div class="text-black-50 mb-4">
							Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repudiandae molestias incidunt voluptates culpa tenetur minima voluptatibus id vitae et. Pariatur!
						</div>
						<form>
							<input class="form-control form-control-lg mb-3" type="text" placeholder="Name:">
							<input class="form-control form-control-lg mb-3" type="text" placeholder="Email:">
							<textarea class="form-control form-control-lg mb-3" id="exampleFormControlTextarea1" rows="8"></textarea>
							<button type="submit" class="button button-circle button-blue" style="width: 100%;">Send</button>
						</form>
					</div>
					<div class="col-md-6">
						<div class="mb-4">
							<h2 class="mb-0 section-title" style="color: #026CB8;">FAQ</h2>
							<div style="width: 72px; height: 4px; background-color: #026CB8;"></div>
						</div>
						<div class="text-black-50 mb-4">
							Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repudiandae molestias incidunt voluptates culpa tenetur minima voluptatibus id vitae et. Pariatur!
						</div>
						<div>
							<div class="toggle mb-3 px-4 py-3 shadow-sm" style="border-radius: 24px;">
								<div class="toggle-header flex-row-reverse">
									<div class="toggle-icon">
										<i class="toggle-closed uil uil-angle-right"></i>
										<i class="toggle-open uil uil-angle-down"></i>
									</div>
									<div class="toggle-title fw-medium">
										Lorem ipsum, dolor sit amet consectetur adipisicing elit?
									</div>
								</div>
								<div class="toggle-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Assumenda, dolorum, vero ipsum molestiae minima odio quo voluptate illum excepturi quam cum voluptates doloribus quae nisi tempore necessitatibus dolores ducimus enim libero eaque explicabo suscipit animi at quaerat aliquid ex expedita perspiciatis? Saepe, aperiam, nam unde quas beatae vero vitae nulla.</div>
							</div>
							<div class="toggle mb-3 px-4 py-3 shadow-sm" style="border-radius: 24px;">
								<div class="toggle-header flex-row-reverse">
									<div class="toggle-icon">
										<i class="toggle-closed uil uil-angle-right"></i>
										<i class="toggle-open uil uil-angle-down"></i>
									</div>
									<div class="toggle-title fw-medium">
										Lorem ipsum, dolor sit amet consectetur adipisicing elit?
									</div>
								</div>
								<div class="toggle-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Assumenda, dolorum, vero ipsum molestiae minima odio quo voluptate illum excepturi quam cum voluptates doloribus quae nisi tempore necessitatibus dolores ducimus enim libero eaque explicabo suscipit animi at quaerat aliquid ex expedita perspiciatis? Saepe, aperiam, nam unde quas beatae vero vitae nulla.</div>
							</div>
							<div class="toggle mb-3 px-4 py-3 shadow-sm" style="border-radius: 24px;">
								<div class="toggle-header flex-row-reverse">
									<div class="toggle-icon">
										<i class="toggle-closed uil uil-angle-right"></i>
										<i class="toggle-open uil uil-angle-down"></i>
									</div>
									<div class="toggle-title fw-medium">
										Lorem ipsum, dolor sit amet consectetur adipisicing elit?
									</div>
								</div>
								<div class="toggle-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Assumenda, dolorum, vero ipsum molestiae minima odio quo voluptate illum excepturi quam cum voluptates doloribus quae nisi tempore necessitatibus dolores ducimus enim libero eaque explicabo suscipit animi at quaerat aliquid ex expedita perspiciatis? Saepe, aperiam, nam unde quas beatae vero vitae nulla.</div>
							</div>
							<div class="toggle mb-3 px-4 py-3 shadow-sm" style="border-radius: 24px;">
								<div class="toggle-header flex-row-reverse">
									<div class="toggle-icon">
										<i class="toggle-closed uil uil-angle-right"></i>
										<i class="toggle-open uil uil-angle-down"></i>
									</div>
									<div class="toggle-title fw-medium">
										Lorem ipsum, dolor sit amet consectetur adipisicing elit?
									</div>
								</div>
								<div class="toggle-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Assumenda, dolorum, vero ipsum molestiae minima odio quo voluptate illum excepturi quam cum voluptates doloribus quae nisi tempore necessitatibus dolores ducimus enim libero eaque explicabo suscipit animi at quaerat aliquid ex expedita perspiciatis? Saepe, aperiam, nam unde quas beatae vero vitae nulla.</div>
							</div>
							<div class="toggle mb-3 px-4 py-3 shadow-sm" style="border-radius: 24px;">
								<div class="toggle-header flex-row-reverse">
									<div class="toggle-icon">
										<i class="toggle-closed uil uil-angle-right"></i>
										<i class="toggle-open uil uil-angle-down"></i>
									</div>
									<div class="toggle-title fw-medium">
										Lorem ipsum, dolor sit amet consectetur adipisicing elit?
									</div>
								</div>
								<div class="toggle-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Assumenda, dolorum, vero ipsum molestiae minima odio quo voluptate illum excepturi quam cum voluptates doloribus quae nisi tempore necessitatibus dolores ducimus enim libero eaque explicabo suscipit animi at quaerat aliquid ex expedita perspiciatis? Saepe, aperiam, nam unde quas beatae vero vitae nulla.</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<footer style="height: 460px; background-image: url('{{ asset('assets-fe') }}/images/anri/footer-bg.png'); background-repeat: no-repeat; background-size: cover;">
			<div style="height: 100%;">
				<div class="container" style="height: 100%; padding-bottom: 80px;">
				<div class="footer-body d-flex align-items-end justify-content-between px-5 px-sm-0 px-lg-5" style="height: 100%">
						<div class="d-flex align-items-center" style="gap: 24px;">
							<img src="{{ asset('assets-fe') }}/images/anri/logo-anri-2.png" alt="Logo ANRI">
						<div class="text-white mt-4">
							<p class="mb-2 fst-italic" style=" font-size: 18px;">Pusat Studi Arsip<br> Statis Kepresidenan ANRI</p>
							<p class="text-white-50" style="max-width: 320px; font-size: 14px;">Jl. Gajah Mada No.111, RT.1/RW.1, Krukut, Kec. Taman Sari, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11140</p>
						</div>
					</div>
					<div class="socmed text-white pb-4 mx-auto mx-md-0">
						<p>SOSIAL MEDIA KAMI</p>
						<div style="min-width: max-content">
							<img src="{{ asset('assets-fe') }}/images/anri/facebook.png" alt="Logo">
							<img src="{{ asset('assets-fe') }}/images/anri/twitter.png" alt="Logo">
							<img src="{{ asset('assets-fe') }}/images/anri/instagram.png" alt="Logo">
							<img src="{{ asset('assets-fe') }}/images/anri/youtube.png" alt="Logo">
						</div>
					</div>
					</div>

					<hr style="color: white;">
					<div class="copyright text-white flex-column flex-md-row d-flex align-items-center justify-content-between" style="font-size: 14px;">
						<div>pusdispres@anri.go.id | +62 21 7805851</div>
						<div>2025©Arsip Nasional Republik Indonesia</div>
					</div>
				</div>
			</div>
		</footer>

		<!-- Footer
		============================================= -->

	</div><!-- #wrapper end -->

	<!-- Go To Top
	============================================= -->
	<div id="gotoTop" class="uil uil-angle-up"></div>

	<!-- JavaScripts
	============================================= -->
	<script src="{{ asset('assets-fe') }}/js/plugins.min.js"></script>
	<script src="{{ asset('assets-fe') }}/js/functions.bundle.js"></script>

	<!-- MDB -->
    <script type="text/javascript" src="{{ asset('assets-fe') }}/js/mdb.umd.min.js"></script>

</body>
</html>

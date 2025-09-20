<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>E-Cycle</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">
    <!-- Favicon-->
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="{{ asset('assetsLanding/css/styles.css') }}" rel="stylesheet" />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">



</head>

<body id="page-top">
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#page-top">
                <img src="{{ asset('assets/images/gambar/E-Cycle-removebg-preview.png') }}" style="height: 60px"
                    alt="Logo" class="navbar-logo" />
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu
                <i class="fas fa-bars ms-1"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                    <!-- Existing Nav Items -->
                    <li class="nav-item"><a class="nav-link" href="#kegiatan">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Kolaborasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#diagram">Grafik</a></li>
                    <li class="nav-item"><a class="nav-link" href="#feedback">Feedback</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

                    <!-- New Nav Item (Conditional for Logged-In User) -->
                    @auth
                        <li class="nav-item">
                            <a href="{{ url('/dashboard') }}"
                                class="nav-link rounded-md px-3 py-2 ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                                Dashboard
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <!-- Button for Log in -->
                            <form action="{{ route('login') }}" method="get">
                                <button type="submit"
                                    class="btn btn-success px-3 py-2 transition hover:text-white focus:outline-none focus:ring-2 focus:ring-success">
                                    Login
                                </button>

                            </form>
                        </li>
                    @endauth
                </ul>
            </div>

        </div>
    </nav>
    <!-- Masthead-->
    <header class="masthead">
        <div class="container">
            <div class="masthead-heading text-uppercase">Komunitas Savior Environmental Rangers</div>
            <div class="masthead-subheading">Raihlah dalam melakukan pengelolaan sampah dengan cara mensedekah sampah
                yang bersih.</div>
        </div>
    </header>

    <section class="page-section bg-light" id="kegiatan">
        <div class="container">
            <div class="text-center">
                <h3 class="section-heading text-uppercase">Apa itu Komunitas Savior?</h3>
                <h3 class="section-subheading text-muted">Komunitas Savior adalah komunitas yang bergerak pada bidang
                    pengelolaan sampah.
                    <br>
                    Komunitas yang mempunyai inisiatif untuk mengedukasi dan
                    <br>
                    membantu jamaah atau masyarakat setempat untuk mengelola sampah dengan baik,
                    <br>
                    dan mempunyai tagline seperti "Dari Masjid untuk Bumi".
                    <br>
                </h3>
            </div>
            <div id="kegiatanCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <!-- kegiatan item 1 -->
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="kegiatan-item">
                                    <a class="kegiatan-link" data-bs-toggle="modal" href="#kegiatanModal1">
                                        <div class="kegiatan-hover">
                                            <div class="kegiatan-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/1.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="kegiatan-caption">
                                        <div class="kegiatan-caption-heading">Kegiatan 1</div>
                                        <div class="kegiatan-caption-subheading text-muted">Illustration</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="kegiatan-item">
                                    <a class="kegiatan-link" data-bs-toggle="modal" href="#kegiatanModal2">
                                        <div class="kegiatan-hover">
                                            <div class="kegiatan-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/2.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="kegiatan-caption">
                                        <div class="kegiatan-caption-heading">Kegiatan 2</div>
                                        <div class="kegiatan-caption-subheading text-muted">Graphic Design</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="kegiatan-item">
                                    <a class="kegiatan-link" data-bs-toggle="modal" href="#kegiatanModal3">
                                        <div class="kegiatan-hover">
                                            <div class="kegiatan-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/3.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="kegiatan-caption">
                                        <div class="kegiatan-caption-heading">Kegiatan 3</div>
                                        <div class="kegiatan-caption-subheading text-muted">Identity</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- kegiatan item 2 -->
                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="kegiatan-item">
                                    <a class="kegiatan-link" data-bs-toggle="modal" href="#kegiatanModal4">
                                        <div class="kegiatan-hover">
                                            <div class="kegiatan-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/4.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="kegiatan-caption">
                                        <div class="kegiatan-caption-heading">Kegiatan 4</div>
                                        <div class="kegiatan-caption-subheading text-muted">Branding</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="kegiatan-item">
                                    <a class="kegiatan-link" data-bs-toggle="modal" href="#kegiatanModal5">
                                        <div class="kegiatan-hover">
                                            <div class="kegiatan-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/5.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="kegiatan-caption">
                                        <div class="kegiatan-caption-heading">Kegiatan 5</div>
                                        <div class="kegiatan-caption-subheading text-muted">Website Design</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="kegiatan-item">
                                    <a class="kegiatan-link" data-bs-toggle="modal" href="#kegiatanModal6">
                                        <div class="kegiatan-hover">
                                            <div class="kegiatan-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/6.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="kegiatan-caption">
                                        <div class="kegiatan-caption-heading">Kegiatan 6</div>
                                        <div class="kegiatan-caption-subheading text-muted">Photography</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#kegiatanCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#kegiatanCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Services-->
    <!-- Services-->
    <section class="page-section" id="services">
        <div class="container px-4 px-md-5">
            <div class="row justify-content-center align-items-center">
                <!-- Kolom Kiri (Text) -->
                <div class="col-md-6">
                    <div class="d-flex flex-column justify-content-center">
                        <h2 class="text-warning">Kolaborasi:</h2>
                        <h3 class="fw-bold">
                            Memperbaiki
                            <br>
                            Lingkungan dengan
                            <br>
                            Mengelola Sampah
                        </h3>
                        <p class="text-muted">
                            Daftar sekarang guna melakukan pengelolaan sampah bersama.
                        </p>
                        <!-- Trigger button -->
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal"
                                data-bs-target="#kolaborasiModal">
                                Daftar Kolaborasi
                            </button>
                            <button type="button" class="btn btn-secondary btn-lg" data-bs-toggle="modal"
                                data-bs-target="#ulasanModal">
                                Isi Ulasan Kolaborasi
                            </button>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="kolaborasiModal" tabindex="-1"
                            aria-labelledby="kolaborasiModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="kolaborasiModalLabel">Daftar Sekarang!</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('kolaborasi.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p class="text-center" style="font-size: 1.4rem; ">Isi formulir
                                                dengan hati-hati</p>

                                            <div class="mb-3">
                                                <label for="nama_kolaborator" class="form-label">Nama Kolaborator
                                                    <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="nama_kolaborator"
                                                    placeholder="Isikan nama komunitas/instansi Anda" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email Kolaborator <span
                                                        class="text-danger">*</span></label>
                                                <input type="email" class="form-control" name="email"
                                                    placeholder="Isikan Email komunitas/instansi Anda" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="nama_acara" class="form-label">Nama Acara <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="nama_acara"
                                                    placeholder="Isikan nama Acara yang akan dikolaborasikan dengan komunitas kami"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-success">Kirim</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="ulasanModal" tabindex="-1" aria-labelledby="ulasanModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="ulasanModalLabel">Ulasan dan Rating</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('ulasanKolaborasi.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <!-- Asal -->
                                            <div class="mb-3">
                                                <label for="asal" class="form-label">Asal</label>
                                                <input class="form-control" id="asal" name="asal"
                                                    rows="3" required>
                                            </div>

                                            <!-- Rating Bintang -->
                                            <div class="mb-3">
                                                <label class="form-label">Bagaimana keseluruhan ratingmu?</label>
                                                <div class="rating-stars" id="rating-stars">
                                                    <span class="star" data-value="1">&#9733;</span>
                                                    <span class="star" data-value="2">&#9733;</span>
                                                    <span class="star" data-value="3">&#9733;</span>
                                                    <span class="star" data-value="4">&#9733;</span>
                                                    <span class="star" data-value="5">&#9733;</span>
                                                </div>
                                                <!-- Hidden input untuk rating -->
                                                <input type="hidden" id="rating" name="rating" value="1"
                                                    required>
                                            </div>

                                            <!-- Ulasan -->
                                            <div class="mb-3">
                                                <label for="ulasan" class="form-label">Ulasanmu</label>
                                                <textarea class="form-control" id="ulasan" name="ulasan" rows="3" placeholder="Ketik Ulasan Disini"
                                                    required></textarea>
                                            </div>

                                            <!-- Kritik dan Saran -->
                                            <div class="mb-3">
                                                <label for="kritik_saran" class="form-label">Kritik dan Saran</label>
                                                <textarea class="form-control" id="kritik_saran" name="kritik_saran" rows="3"
                                                    placeholder="Ketik Kritik dan Saran Disini"></textarea>
                                            </div>

                                            <!-- Penilaian Kolaborasi -->
                                            <div class="mb-3">
                                                <h5>
                                                    Penilaian Kolaborasi
                                                </h5>
                                                <hr>
                                                <label class="form-label">
                                                    Seberapa menarik Anda kolaborasi dengan kami?
                                                </label>
                                                <div class="d-flex justify-content-between">
                                                    <span style="opacity: 0.5;">Buruk</span>
                                                    <span class="ms-auto" style="opacity: 0.5;">Memuaskan</span>
                                                </div>
                                                <div class="p-3 d-flex justify-content-between">
                                                    @for ($i = 1; $i <= 10; $i++)
                                                        <div class="text-center">
                                                            <input class="form-check-input" type="radio"
                                                                name="nilai_kolab" value="{{ $i }}"
                                                                id="kolab-{{ $i }}"
                                                                {{ $i == 1 ? 'checked' : '' }}>
                                                            <label
                                                                for="kolab-{{ $i }}">{{ $i }}</label>
                                                        </div>
                                                    @endfor
                                                </div>
                                            </div>

                                            <!-- Penilaian Interaktif -->
                                            <div class="mb-3">
                                                <h5>
                                                    Penilaian Interaktif
                                                </h5>
                                                <hr>
                                                <label class="form-label">
                                                    Seberapa Interaktif Acara antar Kolaborasi dengan kami?
                                                </label>
                                                <div class="d-flex justify-content-between">
                                                    <span style="opacity: 0.5;">Buruk</span>
                                                    <span class="ms-auto" style="opacity: 0.5;">Memuaskan</span>
                                                </div>
                                                <div class="p-4 d-flex justify-content-between">
                                                    @for ($i = 1; $i <= 10; $i++)
                                                        <div class="text-center">
                                                            <input class="form-check-input" type="radio"
                                                                name="nilai_interak" value="{{ $i }}"
                                                                id="interak-{{ $i }}"
                                                                {{ $i == 1 ? 'checked' : '' }}>
                                                            <label
                                                                for="interak-{{ $i }}">{{ $i }}</label>
                                                        </div>
                                                    @endfor
                                                </div>
                                            </div>

                                            <!-- Penilaian Keseluruhan Acara -->
                                            <div class="mb-3">
                                                <h5>
                                                    Penilaian Keseluruhan Acara
                                                </h5>
                                                <hr>
                                                <label class="form-label">
                                                    Bagaimana Penilaian Keseluruhan Acara yang telah Diselenggarakan?
                                                </label>
                                                <div class="d-flex justify-content-between">
                                                    <span style="opacity: 0.5;">Buruk</span>
                                                    <span class="ms-auto" style="opacity: 0.5;">Memuaskan</span>
                                                </div>
                                                <div class="p-3 d-flex justify-content-between">
                                                    @for ($i = 1; $i <= 10; $i++)
                                                        <div class="text-center">
                                                            <input class="form-check-input" type="radio"
                                                                name="nilai_acara" value="{{ $i }}"
                                                                id="acara-{{ $i }}"
                                                                {{ $i == 1 ? 'checked' : '' }}>
                                                            <label
                                                                for="acara-{{ $i }}">{{ $i }}</label>
                                                        </div>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-success">Kirim</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <style>
                            .rating-stars {
                                display: flex;
                                gap: 0.5rem;
                            }

                            .rating-stars .star {
                                font-size: 2rem;
                                color: #ccc;
                                /* Warna default */
                                cursor: pointer;
                                transition: color 0.2s ease-in-out;
                            }

                            /* Warna bintang saat di-hover (dari kiri ke kanan) */
                            .rating-stars .star.hover {
                                color: #ff9900;
                            }

                            /* Warna bintang yang aktif setelah klik */
                            .rating-stars .star.active {
                                color: #ff9900;
                            }
                        </style>

                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const stars = document.querySelectorAll(".star");

                                stars.forEach((star, index) => {
                                    // Klik untuk menyimpan rating
                                    star.addEventListener("click", function() {
                                        const value = parseInt(this.getAttribute("data-value"));

                                        // Set semua bintang ke status default
                                        stars.forEach(s => s.classList.remove("active"));

                                        // Aktifkan bintang hingga nilai yang dipilih
                                        for (let i = 0; i < value; i++) {
                                            stars[i].classList.add("active");
                                        }

                                        // Simpan nilai rating
                                        document.getElementById("rating").value = value;
                                    });

                                    // Tambahkan efek hover (dari kiri ke kanan)
                                    star.addEventListener("mouseover", function() {
                                        // Reset semua bintang
                                        stars.forEach(s => s.classList.remove("hover"));

                                        // Tambahkan kelas hover untuk bintang hingga yang di-hover
                                        for (let i = 0; i <= index; i++) {
                                            stars[i].classList.add("hover");
                                        }
                                    });

                                    // Hapus efek hover saat mouse keluar
                                    star.addEventListener("mouseout", function() {
                                        stars.forEach(s => s.classList.remove("hover"));
                                    });
                                });
                            });
                        </script>
                    </div>
                </div>
                <!-- Kolom Kanan (Image) -->
                <div class="col-md-4 text-center">
                    <div class="image-container">
                        <img class="img-fluid rounded-circle shadow-lg"
                            src="{{ asset('assetsLanding/assets/img/portfolio/5.jpg') }}" alt="Kolaborasi Gambar" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Grid-->
    <section class="page-section bg-light" id="portfolio">
        <div class="container">
            <div class="text-center">
                <h3 class="section-heading text-uppercase">Layanan Kolaborasi</h3>
                <h3 class="section-subheading text-muted">Komunitas Savior menyediakan layanan untuk berkolaborasi
                    dalam
                    <br>
                    melakukan pengelolaan sampah, baik dalam segi edukasi dan juga aktivitas tertentu.
                </h3>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="portfolioModal1" tabindex="-1" aria-labelledby="portfolioModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="portfolioModalLabel">Layanan Kolaborasi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <!-- Centered Image -->
                            <img class="img-fluid" src="{{ asset('assetsLanding/assets/img/portfolio/1.jpg') }}"
                                alt="Portfolio Image" />
                        </div>
                    </div>
                </div>
            </div>

            <div id="portfolioCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <!-- Portfolio item 1 -->
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="portfolio-item">
                                    <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal1">
                                        <div class="portfolio-hover">
                                            <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/1.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="portfolio-caption">
                                        <div class="portfolio-caption-heading">Layanan Kolaborasi 1</div>
                                        <div class="portfolio-caption-subheading text-muted">Illustration</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="portfolio-item">
                                    <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal2">
                                        <div class="portfolio-hover">
                                            <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/2.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="portfolio-caption">
                                        <div class="portfolio-caption-heading">Layanan Kolaborasi 2</div>
                                        <div class="portfolio-caption-subheading text-muted">Graphic Design</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="portfolio-item">
                                    <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal3">
                                        <div class="portfolio-hover">
                                            <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/3.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="portfolio-caption">
                                        <div class="portfolio-caption-heading">Layanan Kolaborasi 3</div>
                                        <div class="portfolio-caption-subheading text-muted">Identity</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Portfolio item 2 -->
                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="portfolio-item">
                                    <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal4">
                                        <div class="portfolio-hover">
                                            <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/4.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="portfolio-caption">
                                        <div class="portfolio-caption-heading">Layanan Kolaborasi 4</div>
                                        <div class="portfolio-caption-subheading text-muted">Branding</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="portfolio-item">
                                    <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal5">
                                        <div class="portfolio-hover">
                                            <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/5.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="portfolio-caption">
                                        <div class="portfolio-caption-heading">Layanan Kolaborasi 5</div>
                                        <div class="portfolio-caption-subheading text-muted">Website Design</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mb-4">
                                <div class="portfolio-item">
                                    <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal6">
                                        <div class="portfolio-hover">
                                            <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i>
                                            </div>
                                        </div>
                                        <img class="img-fluid"
                                            src="{{ asset('assetsLanding/assets/img/portfolio/6.jpg') }}"
                                            alt="..." />
                                    </a>
                                    <div class="portfolio-caption">
                                        <div class="portfolio-caption-heading">Layanan Kolaborasi 6</div>
                                        <div class="portfolio-caption-subheading text-muted">Photography</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#portfolioCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#portfolioCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="page-section" id="diagram">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Grafik</h2>
                <h3 class="section-subheading text-muted">Pemilahan Data Sampah</h3>
            </div>
            <div class="col-12">
                <div class="row">
                    <!-- Filter dan Chart Batang (Bar Chart) in Card -->
                    <div class="col-8">
                        <div class="card shadow-sm border-0 rounded-3"
                            style="border-top: 4px solid #007BFF; background-color: #f8f9fc;">
                            <div
                                class="card-header bg-transparent d-flex align-items-center justify-content-between border-bottom-0">
                                <h6 class="fw-bold text-white mb-0"
                                    style="text-shadow: 1px 1px 2px black, -1px -1px 2px black;">
                                    Sampah Pertahun
                                </h6>
                                <select id="filter-bar-year" class="form-select form-select-sm w-auto">
                                    <option value="2024">2024</option>
                                    <option value="2023">2023</option>
                                    <option value="2022">2022</option>
                                </select>
                            </div>
                            <div class="card-body">
                                <div id="chart-pertahun" class="pt-3"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="card shadow-sm border-0 rounded-3"
                            style="border-top: 4px solid #007BFF; background-color: #f8f9fc;">
                            <div
                                class="card-header bg-transparent d-flex align-items-center justify-content-between border-bottom-0">
                                <h6 class="fw-bold text-white mb-0"
                                    style="text-shadow: 1px 1px 2px black, -1px -1px 2px black;">
                                    Sampah Perkilo
                                </h6>
                                <select id="filter-donut-year" class="form-select form-select-sm w-auto">
                                    <option value="2024">2024</option>
                                    <option value="2023">2023</option>
                                    <option value="2022">2022</option>
                                </select>
                            </div>
                            <div class="card-body">
                                <div id="chart-perkilo" class="pt-3"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="page-section bg-light" id="feedback">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Feedback</h2>
                <h3 class="section-subheading text-muted">Ulasan Masyarakat dan Kolaborator</h3>
            </div>
            <div class="row">
                <!-- Ulasan Masyarakat -->
                <div class="col-md-6 mb-4">
                    <div class="card border-light rounded-3 shadow-sm">
                        <div class="card-header bg-light border-bottom">
                            <h4>Masyarakat</h4>
                        </div>
                        <div class="card-body">
                            <div class="owl-carousel" id="carousel-masyarakat">
                                @foreach ($ulasanMasyarakat as $ulasan)
                                    <div class="feedback-item card p-3 rounded-2 border-light">
                                        <h5 class="fw-bold text-secondary">{{ $ulasan->asal }}</h5>
                                        <p class="text-muted">{{ $ulasan->ulasan }}</p>
                                        <p class="mb-0 text-warning">
                                            @for ($i = 0; $i < $ulasan->rating; $i++)
                                                ⭐
                                            @endfor
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card border-light rounded-3 shadow-sm">
                        <div class="card-header bg-light border-bottom">
                            <h4>Kolaborator</h4>
                        </div>
                        <div class="card-body">
                            <div class="owl-carousel" id="carousel-kolaborasi">
                                @foreach ($ulasanKolaborasi as $kolaborasi)
                                    <div class="feedback-item card p-3 rounded-2 border-light">
                                        <h5 class="fw-bold text-secondary">{{ $kolaborasi->asal }}</h5>
                                        <p class="text-muted">{{ $kolaborasi->ulasan }}</p>
                                        <p class="mb-0 text-warning">
                                            @for ($i = 0; $i < $kolaborasi->rating; $i++)
                                                ⭐
                                            @endfor
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Clients-->
    <div class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 col-sm-6 my-3">
                </div>
                <div class="col-md-3 col-sm-6 my-3">
                    <a href="#!"><img class="img-fluid img-brand d-block mx-auto"
                            src="{{ asset('assetsLanding/assets/img/logos/sponsor2.png') }}" style="height: 120px"
                            alt="..." aria-label="Google Logo" /></a>
                </div>
                <div class="col-md-3 col-sm-6 my-3">
                    <a href="#!"><img class="img-fluid img-brand d-block mx-auto"
                            src="{{ asset('assetsLanding/assets/img/logos/sponsor1.png') }}" style="height: 120px"
                            alt="..." aria-label="Facebook Logo" /></a>
                </div>
                <div class="col-md-3 col-sm-6 my-3">
                </div>
            </div>
        </div>
    </div>
    <!-- Contact-->
    <section class="page-section bg-light" id="contact">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <!-- Logo dan Tagline -->
                <div class="col-md-4 text-center">
                    <div>
                        <img src="{{ asset('assets/images/gambar/E-Cycle-removebg-preview.png') }}"
                            alt="E-Cycle Logo" class="img-fluid mb-3" style="max-width: 300px;">
                        <p class="text-muted">"Dari Masjid untuk Bumi"</p>
                    </div>
                </div>

                <!-- Informasi Kontak -->
                <div class="col-md-4">
                    <h5 class="fw-bold">Informasi Lebih Lanjut</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-instagram text-success"></i> @saviorangers</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt text-success"></i> Masjid Salman ITB</li>
                        <li class="mb-2"><i class="fas fa-phone-alt text-success"></i> 089712821919</li>
                    </ul>
                </div>

                <div class="col-md-4">
                    <h5 class="fw-bold">Isikan ulasan untuk kami!</h5>
                    <form action="{{ route('ulasan.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-2">
                            <label for="asal" class="form-label">Nama Anda</label>
                            <input type="text" id="asal" name="asal" class="form-control"
                                placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="form-group mb-2">
                            <label for="ulasan" class="form-label">Isi Ulasan Anda</label>
                            <textarea id="ulasan" name="ulasan" class="form-control" rows="3"
                                placeholder="Tulis ulasan Anda di sini..." required></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Bagaimana keseluruhan ratingmu?</label>
                            <div class="custom-rating-stars" id="custom-rating-stars">
                                <span class="custom-star" data-value="1">&#9733;</span>
                                <span class="custom-star" data-value="2">&#9733;</span>
                                <span class="custom-star" data-value="3">&#9733;</span>
                                <span class="custom-star" data-value="4">&#9733;</span>
                                <span class="custom-star" data-value="5">&#9733;</span>
                            </div>
                            <!-- Hidden input untuk rating -->
                            <input type="hidden" id="custom-rating" name="rating" value="1" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">Kirim</button>
                    </form>
                </div>

                <style>
                    .custom-rating-stars {
                        display: flex;
                        gap: 0.5rem;
                    }

                    /* Gaya khusus untuk rating stars */
                    .custom-rating-stars .custom-star {
                        font-size: 2rem;
                        color: #ccc;
                        /* Warna default */
                        cursor: pointer;
                        transition: color 0.2s ease-in-out;
                    }

                    .custom-rating-stars .custom-star:hover,
                    .custom-rating-stars .custom-star.hover {
                        color: #ff9900;
                    }

                    /* Warna bintang yang aktif setelah klik */
                    .custom-rating-stars .custom-star.active {
                        color: #ff9900;
                    }
                </style>

                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const stars = document.querySelectorAll(".custom-star");

                        stars.forEach((star, index) => {
                            // Klik untuk menyimpan rating
                            star.addEventListener("click", function() {
                                const value = parseInt(this.getAttribute("data-value"));

                                // Set semua bintang ke status default
                                stars.forEach(s => s.classList.remove("active"));

                                // Aktifkan bintang hingga nilai yang dipilih
                                for (let i = 0; i < value; i++) {
                                    stars[i].classList.add("active");
                                }

                                // Simpan nilai rating
                                document.getElementById("custom-rating").value = value;
                            });

                            // Tambahkan efek hover (dari kiri ke kanan)
                            star.addEventListener("mouseover", function() {
                                // Reset semua bintang
                                stars.forEach(s => s.classList.remove("hover"));

                                // Tambahkan kelas hover untuk bintang hingga yang di-hover
                                for (let i = 0; i <= index; i++) {
                                    stars[i].classList.add("hover");
                                }
                            });

                            // Hapus efek hover saat mouse keluar
                            star.addEventListener("mouseout", function() {
                                stars.forEach(s => s.classList.remove("hover"));
                            });
                        });
                    });
                </script>

            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // SweetAlert untuk konfirmasi saat mengirim ulasan
                    document.querySelector('form[action="{{ route('ulasan.store') }}"]').addEventListener('submit',
                        function(e) {
                            e.preventDefault(); // Mencegah submit otomatis
                            const form = this;

                            // Ambil data dari form
                            const asal = document.getElementById('asal').value;
                            const ulasan = document.getElementById('ulasan').value;
                            const rating = document.querySelector('input[name="rating"]').value;

                            // SweetAlert konfirmasi
                            Swal.fire({
                                title: 'Konfirmasi',
                                text: `Apakah Anda yakin ingin mengirim ulasan dengan nama: ${asal}, rating: ${rating}, dan isi ulasan: "${ulasan}"?`,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Ya, Kirim Ulasan!',
                                cancelButtonText: 'Batal'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    form.submit(); // Submit form jika konfirmasi diterima
                                }
                            });
                        });
                });
            </script>

            <!-- Footer -->
            <div class="text-center mt-4">
            </div>
        </div>
    </section>

    <!-- Footer-->
    <footer class="footer py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 text-lg-start"></div>
                <div class="col-lg-4 my-3 my-lg-0">
                    <p class="text-muted">&copy; 2024 Komunitas Savior - All rights reserved</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                </div>
            </div>
        </div>
    </footer>

    <!-- Portfolio item 1 modal popup-->
    <div class="portfolio-modal modal fade" id="portfolioModal1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: none; width: auto;">
            <div class="modal-content">
                <div class="close-modal" data-bs-dismiss="modal">
                    <img src="{{ asset('assetsLanding/assets/img/close-icon.svg') }}" alt="Close modal" />
                </div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="modal-body">
                                <!-- Project details-->
                                <img class="img-fluid d-block mx-auto"
                                    src="{{ asset('assetsLanding/assets/img/portfolio/1.jpg') }}" alt="..." />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="{{ asset('assetsLanding/js/scripts.js') }}"></script>
    <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
    <!-- * *                               SB Forms JS                               * *-->
    <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
    <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
    <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    <!-- Tambahkan library ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#carousel-masyarakat, #carousel-kolaborasi").owlCarousel({
                loop: true,
                margin: 15,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 3000,
                responsive: {
                    0: {
                        items: 1
                    }, // 1 item untuk layar kecil
                    768: {
                        items: 2
                    }, // 2 item untuk layar sedang
                    1200: {
                        items: 2
                    } // 2 item untuk layar besar
                }
            });
        });
    </script>


    <style>
        .feedback-item {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .owl-carousel .card {
            margin: 5px;
        }

        .owl-nav button {
            background: #007bff;
            color: #fff;
            border-radius: 50%;
            padding: 5px 10px;
        }

        .owl-dots .owl-dot {
            background: #007bff;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin: 5px;
        }
    </style>
    <script>
        // Data yang diterima dari server
        const barChartDataByYear = @json($barChartDataByYear);
        const donutChartDataByYear = @json($donutChartData);
        const jenisSampah = @json($jenisSampah); // ID dan nama jenis sampah

        // Tahun default
        const defaultBarYear = Object.keys(barChartDataByYear)[0] || new Date().getFullYear();
        const defaultDonutYear = Object.keys(donutChartDataByYear)[0] || new Date().getFullYear();

        // Konfigurasi Bar Chart
        const barChartOptions = {
            series: [{
                name: 'Jumlah Sampah',
                data: barChartDataByYear[defaultBarYear] || Array(12).fill(0),
            }],
            chart: {
                type: 'bar',
                height: 400,
            },
            title: {
                text: `Pemilahan Sampah Bulanan - ${defaultBarYear}`
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            },
            yaxis: {
                title: {
                    text: 'Jumlah (kg)'
                }
            },
            colors: ['#428a58']
        };

        // Render Bar Chart
        const barChart = new ApexCharts(document.querySelector("#chart-pertahun"), barChartOptions);
        barChart.render();

        // Event Listener untuk Filter Tahun Bar Chart
        document.getElementById('filter-bar-year').addEventListener('change', function() {
            const selectedBarYear = parseInt(this.value);
            barChart.updateOptions({
                series: [{
                    name: 'Jumlah Sampah',
                    data: barChartDataByYear[selectedBarYear] || Array(12).fill(0)
                }],
                title: {
                    text: `Pemilahan Sampah Bulanan - ${selectedBarYear}`
                }
            });
        });

        // Konfigurasi Donut Chart
        let defaultDonutData = donutChartDataByYear[defaultDonutYear] || {};
        let defaultDonutLabels = Object.keys(defaultDonutData).map(id => jenisSampah[id] || `Jenis ${id}`);

        const donutChartOptions = {
            series: Object.values(defaultDonutData),
            chart: {
                type: 'donut',
                height: 415,
            },
            labels: defaultDonutLabels,
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
            },
            colors: ['#00E396', '#FEB019', '#FF4560', '#775DD0', '#546E7A'],
            title: {
                text: `Komposisi Sampah - ${defaultDonutYear}`,
            }
        };

        // Render Donut Chart
        const donutChart = new ApexCharts(document.querySelector("#chart-perkilo"), donutChartOptions);
        donutChart.render();

        // Event Listener untuk Filter Tahun Donut Chart
        document.getElementById('filter-donut-year').addEventListener('change', function() {
            const selectedYear = parseInt(this.value);
            const updatedDonutData = donutChartDataByYear[selectedYear] || {};
            const updatedDonutLabels = Object.keys(updatedDonutData).map(id => jenisSampah[id] || `Jenis ${id}`);

            donutChart.updateOptions({
                series: Object.values(updatedDonutData),
                labels: updatedDonutLabels,
                title: {
                    text: `Komposisi Sampah - ${selectedYear}`
                }
            });
        });
    </script>


    <style>
        /* Optional: Styling for range input */
        .form-range {
            -webkit-appearance: none;
            appearance: none;
            width: 100%;
            height: 8px;
            background: #ddd;
            border-radius: 5px;
            outline: none;
            transition: background 0.3s ease;
        }

        .form-range:focus {
            background: #007bff;
        }
    </style>

</body>

</html>

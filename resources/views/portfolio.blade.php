<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MyPortfolio - Web Designer & Developer Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-md fixed-top bg-dark bg-opacity-75 border-bottom border-white border-opacity-10 backdrop-blur">
        <div class="container-xxl">
            <a class="navbar-brand fw-bold text-light" href="#home">MyPortfolio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <ul class="navbar-nav ms-auto gap-4">

                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#skills">Skills</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#journey">Journey</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#portfolio">Projects</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>

                <a href="/login" class="btn btn-primary-custom ms-md-4">
                    Admin Login
                </a>

            </ul>
        </div>
    </nav>

    <main class="container-xxl pt-5 mt-5">
        <section class="row min-vh-75 align-items-center py-5 fade-up" id="home">
            <div class="col-md-6">
                <p class="text-uppercase text-primary-custom fw-semibold tracking-widest">Welcome to my world</p>
                <h1 class="display-3 fw-bold">Hi, I'm <br /><span class="text-warning">نور شهر رمضاني</span></h1>
                <h2 class="h3 text-secondary">Website Developer & Designer</h2>
                <p class="lead my-4">"Setiap Aplikasi Hebat Dimulai Dari Ide Kecil, Dan Kode Adalah Jembatan Menuju Realisasi".</p>
                <div class="d-flex gap-3">
                    <a href="#contact" class="btn btn-primary-custom">
                        <i class="fa-solid fa-envelope"></i>
                        Contact Me
                    </a>
                </div>
            </div>
            <div class="col-md-6 text-center mt-5 mt-md-0">
                <div class="glass-panel p-3 d-inline-block">
                    <img src="{{ asset('images/dani.jpeg') }}"
                        style="width:400px; height:400px; object-fit:cover; border-radius:12px;">
                </div>
            </div>
        </section>

        <section class="py-5 fade-up" id="portfolio">
            <h2 class="text-center mb-5">Selected Works</h2>
            <div class="row g-4">
                @forelse($projects as $project)
                <div class="col-md-4">
                    <div class="glass-panel p-3 h-100">

                        @if($project->image_path)

                        <img src="{{ asset('storage/' . $project->image_path) }}"
                            class="img-fluid rounded mb-3"
                            style="height:220px;width:100%;object-fit:cover;">

                        @else

                        <img src="{{ asset('images/no-image.png') }}"
                            class="img-fluid rounded mb-3"
                            style="height:220px;width:100%;object-fit:cover;">

                        @endif

                        <h3 class="h5">
                            {{ $project->title }}
                        </h3>

                        <p class="text-secondary small">
                            {{ $project->description }}
                        </p>


                    </div>
                </div>
                @empty
                <p class="text-center">Belum ada proyek yang ditambahkan.</p>
                @endforelse
            </div>
        </section>
        <section id="about" class="py-5">
            <div class="container">

                <div class="text-center mb-5">
                    <h5 class="text-warning">ABOUT ME</h5>
                    <h2 class="fw-bold text-white">Who Am I?</h2>
                    <p class="text-secondary">
                        Sedikit cerita mengenai diri saya sebagai Website Developer.
                    </p>
                </div>

                <div class="row align-items-center">

                    <!-- Foto -->
                    <div class="col-lg-5 text-center mb-4 mb-lg-0">
                        <img src="{{ asset('images/dani2.jpeg') }}"
                            width="300" height="300" alt="Foto Nur Syahrur Ramadhani"
                            class="img-fluid rounded-4 shadow">
                    </div>

                    <!-- Deskripsi -->
                    <div class="col-lg-7">

                        <h2 class="fw-bold text-white mb-3">
                            Halo, Saya
                            <span class="text-warning">Nur Syahrur Ramadhani</span>
                        </h2>

                        <p class="text-light">
                            Saya merupakan mahasiswa yang memiliki minat besar
                            pada bidang Website Development, Backend Development,
                            serta Artificial Intelligence.
                        </p>

                        <p class="text-light">
                            Saya senang membangun website yang modern, responsif,
                            dan memiliki performa yang baik menggunakan Laravel,
                            Bootstrap, dan berbagai teknologi web lainnya.
                        </p>

                        <div class="row mt-4">

                            <div class="col-md-6 mb-3">
                                <strong class="text-warning">Nama</strong><br>
                                <span class="text-light">Nur Syahrur Ramadhani</span>
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong class="text-warning">Email</strong><br>
                                <span class="text-light">nursyahrur21@gmail.com</span>
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong class="text-warning">Domisili</strong><br>
                                <span class="text-light">Indonesia</span>
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong class="text-warning">Status</strong><br>
                                <span class="text-light">Mahasiswa</span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        <section id="skills" class="py-5">

            <div class="container">

                <div class="text-center mb-5">
                    <h5 class="text-warning">MY SKILLS</h5>
                    <h2 class="fw-bold text-white">Technical Skills</h2>
                    <p class="text-secondary">
                        Berikut beberapa teknologi yang saya kuasai.
                    </p>
                </div>

                <!-- HTML -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <span class="text-white">HTML</span>
                        <span class="text-warning">95%</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar skill-html"></div>
                    </div>
                </div>

                <!-- CSS -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <span class="text-white">CSS</span>
                        <span class="text-warning">85%</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar skill-css"></div>
                    </div>
                </div>

                <!-- Bootstrap -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <span class="text-white">Bootstrap</span>
                        <span class="text-warning">60%</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar skill-bootstrap"></div>
                    </div>
                </div>

                <!-- Laravel -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <span class="text-white">Laravel</span>
                        <span class="text-warning">55%</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar skill-laravel"></div>
                    </div>
                </div>

                <!-- Python -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <span class="text-white">Python</span>
                        <span class="text-warning">65%</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar skill-python"></div>
                    </div>
                </div>
                <!-- PHP -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <span class="text-white">PHP</span>
                        <span class="text-warning">70%</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar skill-PHP"></div>
                    </div>
                </div>
                <!-- JavaScript -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <span class="text-white">JavaScript</span>
                        <span class="text-warning">65%</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar skill-JavaScript"></div>
                    </div>
                </div>
            </div>

        </section>

        <section id="journey" class="py-5">

            <div class="container">

                <div class="text-center mb-5">
                    <h5 class="text-warning">MY JOURNEY</h5>
                    <h2 class="fw-bold text-white">Learning & Career Journey</h2>
                    <p class="text-secondary">
                        Perjalanan saya dalam mempelajari dunia teknologi dan pengembangan website.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-4">
                        <div class="card bg-dark text-white border-warning h-100">
                            <div class="card-body">
                                <h5 class="text-warning">2024</h5>
                                <h4>Memulai Belajar Pemrograman</h4>
                                <p>
                                    Mengenal dasar-dasar Python, HTML, CSS, JavaScript,
                                    serta mulai memahami konsep pengembangan website.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card bg-dark text-white border-warning h-100">
                            <div class="card-body">
                                <h5 class="text-warning">2025</h5>
                                <h4>Belajar Laravel & Backend</h4>
                                <p>
                                    Mempelajari Laravel, MySQL, CRUD,
                                    Authentication, dan membangun berbagai project web.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card bg-dark text-white border-warning h-100">
                            <div class="card-body">
                                <h5 class="text-warning">2026</h5>
                                <h4>Portfolio & Artificial Intelligence</h4>
                                <p>
                                    Mengembangkan portfolio berbasis Laravel,
                                    mempelajari AI, Python, Computer Vision,
                                    dan Machine Learning.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card bg-dark text-white border-warning h-100">
                            <div class="card-body">
                                <h5 class="text-warning">Next Goal</h5>
                                <h4>Full Stack Developer</h4>
                                <p>
                                    Terus mengembangkan kemampuan sebagai
                                    Full Stack Developer dan AI Engineer
                                    melalui project nyata dan pembelajaran berkelanjutan.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <footer id="contact" class="bg-dark text-white pt-5 pb-4">

            <div class="container">

                <div class="text-center">

                    <h2 class="fw-bold">
                        Let's Build Something Together 🚀
                    </h2>

                    <p class="text-secondary">
                        Terbuka untuk diskusi, kolaborasi,
                        maupun peluang project baru.
                    </p>

                    <!-- Email -->
                    <p>

                        <i class="fa-brands fa-instagram"></i>

                        <a href="https://www.instagram.com/zyahrurr_dluminorh"
                            class="text-warning text-decoration-none">

                            zyahrurr_dluminorh

                        </a>

                    </p>

                    <!-- WhatsApp -->
                    <p>

                        <!-- logo whatsapp -->
                        <i class="fa-brands fa-whatsapp"></i>
                        <!-- link ke wa -->
                        <a href="https://wa.me/6289601172878?text=Halo%20Syahrur,%20saya%20tertarik%20dengan%20portfolio%20Anda%20Apakah%20anda%20%20untuk%20diskusi%20lebih%20lanjut?"
                            target="_blank"
                            class="text-warning text-decoration-none">

                            Nur Syahrur Ramadani
                        </a>

                    </p>

                    <hr>

                    <!-- Logo Teknologi -->

                    <div class="d-flex justify-content-center gap-4 fs-1 mb-4">

                        <i class="fa-brands fa-html5 text-danger"></i>

                        <i class="fa-brands fa-bootstrap text-purple"></i>

                        <i class="fa-brands fa-css3-alt text-primary"></i>

                        <i class="fa-brands fa-js text-warning"></i>

                        <i class="fa-brands fa-laravel text-danger"></i>

                        <i class="fa-brands fa-python text-info"></i>

                        <i class="fa-brands fa-git-alt text-danger"></i>

                        <i class="fa-brands fa-node-js text-success"></i>

                    </div>

                    <small class="text-secondary">

                        © 2026 Nur Syahrur Ramadhani.
                        All Rights Reserved.

                    </small>

                </div>

            </div>

        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Intersection Observer untuk animasi
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, {
            threshold: 0.1
        });
        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
        
    </script>
</body>

</html>
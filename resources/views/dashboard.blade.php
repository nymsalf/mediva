@extends('layouts.app')

@section('content')
<div class="dashboard-page">

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-inner">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Mediva" class="logo-img">
            </a>

            <div class="nav-menu">
                <a href="{{ url('/') }}" class="nav-link">Dashboard</a>
                <a href="#feature" class="nav-link nav-link-fitur">Fitur</a>
                <a href="{{ url('/about-us') }}" class="nav-link nav-link-about">Tentang Kami</a>
                <a href="{{ url('/login') }}" class="login-button">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-overlay"></div>

        <div class="hero-inner">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Website Resmi Klinik Mediva
                </div>

                <h1>
                    Solusi Kesehatan di<br>
                    <span class="highlight">Tanganmu</span>
                </h1>

                <p>
                    Jelajahi layanan konsultasi dokter, toko kesehatan, dan janji temu di Website Resmi Klinik Mediva dengan mudah dan cepat.
                </p>

                <div class="hero-actions">
                    <a href="#feature" class="hero-button">MULAI</a>
                    <a href="{{ url('/patient/appointments') }}" class="hero-link">
                        Buat Janji Temu <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="hero-points">
                    <span class="hero-point">
                        <span class="hero-check">&#10003;</span> Konsultasi Online
                    </span>
                    <span class="hero-point">
                        <span class="hero-check">&#10003;</span> Toko Obat Resmi
                    </span>
                    <span class="hero-point">
                        <span class="hero-check">&#10003;</span> 3 Cabang Klinik
                    </span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-visual-inner">
                    <div class="hero-photo">
                        <img src="{{ asset('images/istockphoto-1238687200-612x612.jpg') }}" alt="Layanan Klinik Mediva">
                    </div>

                    <div class="hero-float">
                        <div class="hero-float-icon">+</div>
                        <div>
                            <p class="hero-float-label">Dipercaya Pasien</p>
                            <p class="hero-float-value">10+ Pengguna Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trusted Doctors -->
    <section class="trusted-section">
        <div class="trusted-card">
            <div class="trusted-body">
                <div class="trusted-doctors">
                    <div class="trusted-ring">
                        <img src="{{ asset('images/doctor-trusted.jpg') }}" alt="Dokter Terpercaya Mediva">
                    </div>
                </div>

                <div class="trusted-text">
                    <span class="section-tag section-tag-gold">Tim Medis Profesional</span>
                    <h2>Dokter Terpercaya</h2>
                    <p>
                        Lebih dari 10+ pengguna kami telah merasakan manfaat dari layanan kesehatan kami dengan pendampingan dokter yang ramah dan berpengalaman.
                    </p>

                    <div class="trusted-branches">
                        <span class="branch-pill">Mediva Pusat Plaju</span>
                        <span class="branch-pill">Unsri Bukit</span>
                        <span class="branch-pill">Unsri Indralaya</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features-section" id="feature">
        <div class="features-container">
            <div class="features-header">
                <span class="section-tag section-tag-pink">Layanan Kami</span>
                <h2>Fitur Unggulan</h2>
                <p>Pilih layanan kesehatan yang sesuai dengan kebutuhan Anda hari ini.</p>
            </div>

            <div class="features-grid">
                <a href="https://wa.me/6282180694895" target="_blank" rel="noopener" class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/doctor.png') }}" alt="Chat dengan Dokter">
                    </div>
                    <h3>Chat dengan Dokter</h3>
                    <p>Konsultasi kesehatan secara online dengan dokter terpercaya.</p>
                    <span class="feature-more">Mulai Konsultasi <span aria-hidden="true">&rarr;</span></span>
                </a>

                <a href="{{ url('/pharmacy') }}" class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/resep.png') }}" alt="Toko Kesehatan">
                    </div>
                    <h3>Toko Kesehatan</h3>
                    <p>Beli obat dan produk kesehatan dengan mudah dan cepat.</p>
                    <span class="feature-more">Kunjungi Toko <span aria-hidden="true">&rarr;</span></span>
                </a>

                <a href="{{ url('/patient/appointments') }}" class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/janji_temu_kalender.png') }}" alt="Jadwal Janji Temu">
                    </div>
                    <h3>Jadwal Janji Temu</h3>
                    <p>Atur janji temu dengan dokter sesuai jadwal Anda.</p>
                    <span class="feature-more">Atur Jadwal <span aria-hidden="true">&rarr;</span></span>
                </a>
            </div>
        </div>
    </section>

    @include('partial.footer')
</div>
@endsection

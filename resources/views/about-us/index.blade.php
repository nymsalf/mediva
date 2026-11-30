@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/about.css') }}">

@php
    // Ganti dengan nama file foto yang sama seperti di dashboard
    $foto = 'images/dokter.jpg';
@endphp

<div class="w-full min-h-screen bg-white overflow-x-hidden">

    <!-- Navbar -->
    <nav class="navbar">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Mediva" class="logo-img">
        </a>

        <div class="nav-menu">
            <a href="/">Dashboard</a>
            <a href="/login" class="login-button">Login</a>
        </div>
    </nav>

    <!-- Hero: apa itu Mediva -->
    <section class="about-hero">
        <div class="about-hero-text">
            <h1>Apa itu Mediva?</h1>
            <p>Mediva adalah aplikasi klinik digital berbasis website. Pasien bisa berkonsultasi dengan dokter, membuat janji temu, dan membeli obat dari satu tempat, tanpa harus datang dan antre.</p>
            <a href="/login" class="about-btn">MULAI</a>
        </div>
        <div class="about-hero-img">
            <img src="{{ asset('images/dokter-aboutus.jpg') }}" alt="Dokter Mediva">
        </div>
    </section>

    <!-- Fungsi / isi aplikasi -->
    <section class="about-section">
        <h2 class="about-title">Apa saja yang ada di dalam Mediva</h2>
        <div class="about-grid about-grid-4">
            <div class="about-card">
                <h3>Chat dengan Dokter</h3>
                <p><strong>Fungsi:</strong> konsultasi kesehatan online dengan dokter.</p>
            </div>
            <div class="about-card">
                <h3>Janji Temu</h3>
                <p><strong>Fungsi:</strong> memilih dokter dan mengatur jadwal kunjungan ke klinik.</p>
            </div>
            <div class="about-card">
                <h3>Apotek Mediva</h3>
                <p><strong>Fungsi:</strong> melihat daftar obat beserta stok dan harga, lalu membeli langsung.</p>
            </div>
            <div class="about-card">
                <h3>Akun Pengguna</h3>
                <p><strong>Fungsi:</strong> daftar dan login agar data dan riwayat layanan tersimpan.</p>
            </div>
        </div>
    </section>

    <!-- Manfaat -->
    <section class="about-section about-soft">
        <h2 class="about-title">Manfaat untuk pengguna</h2>
        <div class="about-grid about-grid-2">
            <div class="about-benefit">
                <h3>Hemat waktu</h3>
                <p>Tidak perlu antre. Konsultasi dan janji temu bisa diatur dari rumah.</p>
            </div>
            <div class="about-benefit">
                <h3>Mudah diakses</h3>
                <p>Cukup buka website dari HP atau komputer kapan saja.</p>
            </div>
            <div class="about-benefit">
                <h3>Obat lebih jelas</h3>
                <p>Stok dan harga obat terlihat sebelum membeli.</p>
            </div>
            <div class="about-benefit">
                <h3>Jadwal teratur</h3>
                <p>Waktu kunjungan sudah dipastikan sehingga tidak bentrok.</p>
            </div>
        </div>
    </section>

    <!-- Cara pakai -->
    <section class="about-section">
        <h2 class="about-title">Cara menggunakan</h2>
        <div class="about-grid about-grid-3">
            <div class="about-step">
                <span class="about-num">1</span>
                <h3>Daftar atau login</h3>
                <p>Buat akun lalu masuk ke Mediva.</p>
            </div>
            <div class="about-step">
                <span class="about-num">2</span>
                <h3>Pilih layanan</h3>
                <p>Chat dokter, buat janji temu, atau belanja di apotek.</p>
            </div>
            <div class="about-step">
                <span class="about-num">3</span>
                <h3>Selesai</h3>
                <p>Ikuti konsultasi, datang sesuai jadwal, atau terima obat Anda.</p>
            </div>
        </div>
    </section>

    <!-- Ajakan -->
    <section class="about-cta">
        <h2>Mulai gunakan Mediva</h2>
        <p>Klinik digital untuk warga Plaju, Palembang.</p>
        <a href="/login" class="about-btn about-btn-white">Login Sekarang</a>
    </section>

</div>

@include('partial.footer')
@endsection
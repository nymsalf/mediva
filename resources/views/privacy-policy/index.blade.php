@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/privacy.css') }}">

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

    <!-- Hero -->
    <section class="privacy-hero">
        <h1>Kebijakan Privasi</h1>
        <p>Cara Mediva mengumpulkan, menggunakan, dan melindungi data Anda.</p>
        <small>Terakhir diperbarui: 24 November 2026</small>
    </section>

    <div class="privacy-wrap">

        <!-- Ringkasan -->
        <div class="privacy-summary">
            <h2>Ringkasan singkat</h2>
            <ul>
                <li>Kami hanya meminta data yang diperlukan untuk layanan Mediva.</li>
                <li>Data Anda tidak dijual kepada pihak lain.</li>
                <li>Anda dapat meminta data Anda diperbaiki atau dihapus.</li>
            </ul>
        </div>

        <section class="privacy-section">
            <h2>Pendahuluan</h2>
            <p>Mediva adalah klinik digital di Plaju, Palembang, yang menyediakan konsultasi dokter online, janji temu, dan apotek. Kebijakan ini menjelaskan data apa yang kami kumpulkan saat Anda memakai website Mediva dan bagaimana kami menjaganya. Dengan menggunakan Mediva, Anda menyetujui kebijakan ini.</p>
        </section>

        <section class="privacy-section">
            <h2>Data yang kami kumpulkan</h2>
            <ul>
                <li><strong>Data akun:</strong> nama, alamat email, dan kata sandi saat Anda mendaftar.</li>
                <li><strong>Data layanan kesehatan:</strong> keluhan yang Anda tulis pada chat dokter, serta jadwal dan riwayat janji temu.</li>
                <li><strong>Data pembelian:</strong> obat yang Anda beli di Apotek Mediva.</li>
                <li><strong>Data teknis:</strong> informasi sesi login agar Anda tetap masuk saat berpindah halaman.</li>
            </ul>
            <p>Data kesehatan termasuk data pribadi yang bersifat spesifik, sehingga kami memperlakukannya dengan perlindungan yang lebih ketat.</p>
        </section>

        <section class="privacy-section">
            <h2>Tujuan penggunaan data</h2>
            <ul>
                <li>Membuat dan mengelola akun Anda.</li>
                <li>Menjalankan konsultasi, janji temu, dan pembelian obat.</li>
                <li>Menghubungi Anda terkait layanan, misalnya perubahan jadwal.</li>
                <li>Memperbaiki kualitas dan keamanan website.</li>
            </ul>
        </section>

        <section class="privacy-section">
            <h2>Pembagian data</h2>
            <p>Mediva tidak menjual atau menyewakan data Anda. Data hanya dapat diakses oleh:</p>
            <ul>
                <li>dokter dan tenaga medis yang menangani layanan Anda;</li>
                <li>petugas klinik yang membutuhkan data tersebut untuk menjalankan layanan;</li>
                <li>pihak berwenang, jika diwajibkan oleh hukum yang berlaku.</li>
            </ul>
        </section>

        <section class="privacy-section">
            <h2>Keamanan data</h2>
            <p>Kami menjaga data Anda dengan kata sandi yang disimpan dalam bentuk tersandi, pembatasan akses bagi petugas, dan pembaruan sistem secara berkala. Meski begitu, tidak ada sistem yang sepenuhnya bebas risiko. Anda juga perlu menjaga kerahasiaan kata sandi dan keluar dari akun saat memakai perangkat bersama.</p>
        </section>

        <section class="privacy-section">
            <h2>Lama penyimpanan</h2>
            <p>Data disimpan selama akun Anda aktif dan selama diperlukan untuk keperluan layanan serta kewajiban hukum. Setelah tidak diperlukan, data akan dihapus atau dianonimkan.</p>
        </section>

        <section class="privacy-section">
            <h2>Hak Anda</h2>
            <p>Anda berhak untuk:</p>
            <ul>
                <li>mengetahui dan mengakses data pribadi Anda;</li>
                <li>meminta perbaikan jika ada data yang salah;</li>
                <li>meminta penghapusan data atau akun Anda;</li>
                <li>menarik persetujuan penggunaan data, dengan konsekuensi sebagian layanan mungkin tidak dapat digunakan.</li>
            </ul>
            <p>Untuk mengajukan permintaan, hubungi petugas klinik Mediva melalui kontak di bawah.</p>
        </section>

        <section class="privacy-section">
            <h2>Cookie</h2>
            <p>Mediva menggunakan cookie sesi yang diperlukan agar login dan fitur website berfungsi. Anda dapat mengatur atau menghapus cookie lewat pengaturan browser, namun sebagian fitur bisa tidak berjalan dengan baik.</p>
        </section>

        <section class="privacy-section">
            <h2>Perubahan kebijakan</h2>
            <p>Kebijakan ini dapat diperbarui sewaktu-waktu. Tanggal pembaruan terakhir selalu tercantum di bagian atas halaman ini.</p>
        </section>

        <section class="privacy-section">
            <h2>Hubungi kami</h2>
            <p>Pertanyaan tentang kebijakan ini dapat disampaikan langsung ke:</p>
            <ul>
                <li>Mediva Pusat, Plaju, Palembang</li>
                <li>Mediva Unsri Bukit</li>
                <li>Mediva Unsri Indralaya</li>
            </ul>
            <p>Pertanyaan umum tentang penggunaan layanan ada di halaman <a href="/faq">FAQ</a>.</p>
        </section>
    </div>

</div>

@include('partial.footer')
@endsection
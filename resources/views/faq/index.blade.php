@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/faq.css') }}">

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
    <section class="faq-hero">
        <h1>Pertanyaan yang Sering Diajukan</h1>
        <p>Jawaban singkat seputar akun, chat dokter, janji temu, dan apotek di Mediva.</p>

        <div class="faq-chips">
            <a href="#umum">Umum</a>
            <a href="#akun">Akun</a>
            <a href="#chat">Chat Dokter</a>
            <a href="#janji">Janji Temu</a>
            <a href="#apotek">Apotek</a>
            <a href="#masalah">Kendala</a>
        </div>
    </section>

    <div class="faq-wrap">

        <!-- UMUM -->
        <section id="umum" class="faq-group">
            <h2>Umum</h2>

            <details class="faq-item">
                <summary>Apa itu Mediva?</summary>
                <p>Mediva adalah klinik digital berbasis website. Di sini Anda bisa berkonsultasi dengan dokter, membuat janji temu, dan membeli obat tanpa harus antre di klinik.</p>
            </details>

            <details class="faq-item">
                <summary>Di mana lokasi klinik Mediva?</summary>
                <p>Mediva Pusat berada di Plaju, Palembang. Cabang kami adalah Mediva Unsri Bukit dan Mediva Unsri Indralaya. Peta lokasi ada di bagian bawah halaman.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah Mediva bisa dibuka lewat HP?</summary>
                <p>Bisa. Mediva berupa website, jadi cukup dibuka lewat browser di HP, tablet, atau komputer tanpa perlu memasang aplikasi.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah mendaftar di Mediva berbayar?</summary>
                <p>Pembuatan akun tidak dipungut biaya. Biaya layanan atau harga obat, jika ada, ditampilkan sebelum Anda melanjutkan.</p>
            </details>
        </section>

        <!-- AKUN -->
        <section id="akun" class="faq-group">
            <h2>Akun</h2>

            <details class="faq-item">
                <summary>Bagaimana cara membuat akun?</summary>
                <p>Klik tombol Login di pojok kanan atas, pilih daftar, isi data yang diminta, lalu simpan. Setelah itu Anda bisa langsung masuk dengan akun tersebut.</p>
            </details>

            <details class="faq-item">
                <summary>Saya lupa password, apa yang harus dilakukan?</summary>
                <p>Gunakan opsi lupa password di halaman login jika tersedia. Jika belum bisa masuk, hubungi petugas klinik Mediva agar akun Anda dibantu dipulihkan.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah data saya aman?</summary>
                <p>Data Anda hanya digunakan untuk keperluan layanan di Mediva, seperti konsultasi, janji temu, dan pembelian obat. Jangan membagikan password Anda kepada siapa pun.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah saya harus login untuk memakai layanan?</summary>
                <p>Ya. Chat dokter, janji temu, dan pembelian obat memerlukan akun agar riwayat layanan Anda tercatat dengan benar.</p>
            </details>
        </section>

        <!-- CHAT DOKTER -->
        <section id="chat" class="faq-group">
            <h2>Chat dengan Dokter</h2>

            <details class="faq-item">
                <summary>Bagaimana cara berkonsultasi dengan dokter?</summary>
                <p>Login, buka menu Chat dengan Dokter, pilih dokter, lalu tulis keluhan Anda. Jelaskan gejala, sejak kapan muncul, dan obat yang sedang dikonsumsi agar dokter dapat membantu lebih tepat.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah dokter langsung membalas?</summary>
                <p>Balasan bergantung pada jadwal dan kesibukan dokter. Jika belum dibalas, mohon tunggu sebentar. Anda tidak perlu mengirim pesan berulang.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah chat bisa dipakai untuk kondisi darurat?</summary>
                <p>Tidak. Untuk kondisi darurat seperti sesak napas berat, nyeri dada, kejang, atau pingsan, segera ke IGD terdekat atau hubungi layanan darurat 119.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah konsultasi online bisa menggantikan pemeriksaan langsung?</summary>
                <p>Tidak selalu. Jika dokter menilai Anda perlu diperiksa langsung, Anda bisa membuat janji temu dan datang ke klinik Mediva.</p>
            </details>
        </section>

        <!-- JANJI TEMU -->
        <section id="janji" class="faq-group">
            <h2>Janji Temu</h2>

            <details class="faq-item">
                <summary>Bagaimana cara membuat janji temu?</summary>
                <p>Login, buka menu Jadwal Janji Temu, pilih dokter, tanggal, dan jam yang tersedia, lalu konfirmasi. Janji Anda akan muncul di daftar janji temu.</p>
            </details>

            <details class="faq-item">
                <summary>Di mana saya bisa melihat janji temu saya?</summary>
                <p>Semua janji temu Anda tercantum di halaman daftar janji temu setelah Anda login.</p>
            </details>

            <details class="faq-item">
                <summary>Bisakah saya mengubah atau membatalkan janji temu?</summary>
                <p>Bisa. Buka daftar janji temu, pilih janji yang ingin diubah, lalu edit jadwalnya atau batalkan. Lakukan sebelum waktu janji agar slot dapat dipakai pasien lain.</p>
            </details>

            <details class="faq-item">
                <summary>Bagaimana jika saya tidak datang sesuai jadwal?</summary>
                <p>Janji temu yang sudah melewati waktunya dapat dibatalkan otomatis oleh sistem. Jika masih membutuhkan layanan, buat janji temu baru.</p>
            </details>

            <details class="faq-item">
                <summary>Apa yang perlu dibawa saat datang ke klinik?</summary>
                <p>Bawa identitas diri dan tunjukkan bukti janji temu Anda dari halaman daftar janji temu. Datanglah sedikit lebih awal dari jadwal.</p>
            </details>
        </section>

        <!-- APOTEK -->
        <section id="apotek" class="faq-group">
            <h2>Apotek Mediva</h2>

            <details class="faq-item">
                <summary>Bagaimana cara membeli obat?</summary>
                <p>Buka halaman Apotek Mediva, pilih obat yang dibutuhkan, lalu klik tombol BELI. Setiap obat menampilkan gambar, nama, stok, dan harga.</p>
            </details>

            <details class="faq-item">
                <summary>Bagaimana jika stok obat habis?</summary>
                <p>Obat dengan stok habis tidak dapat dibeli. Anda bisa memilih obat lain atau menanyakan alternatif yang sesuai kepada dokter lewat chat.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah semua obat bisa dibeli tanpa resep?</summary>
                <p>Tidak. Beberapa obat hanya boleh digunakan dengan anjuran dokter. Jika ragu, konsultasikan dulu sebelum membeli.</p>
            </details>

            <details class="faq-item">
                <summary>Bagaimana pembayaran dan pengambilan obat?</summary>
                <p>Ikuti petunjuk yang muncul setelah Anda menekan tombol BELI. Jika ada yang kurang jelas, tanyakan kepada petugas klinik Mediva.</p>
            </details>

            <details class="faq-item">
                <summary>Apakah saya bisa minum obat sesuai keinginan sendiri?</summary>
                <p>Sebaiknya tidak. Gunakan obat sesuai aturan pakai di kemasan atau petunjuk dokter. Jika muncul reaksi seperti ruam, gatal, atau sesak, hentikan obat dan segera cari bantuan medis.</p>
            </details>
        </section>

        <!-- KENDALA -->
        <section id="masalah" class="faq-group">
            <h2>Kendala Penggunaan</h2>

            <details class="faq-item">
                <summary>Halaman tidak bisa dibuka atau muncul error, apa yang harus dilakukan?</summary>
                <p>Periksa koneksi internet, muat ulang halaman, atau coba login kembali. Jika masih bermasalah, hubungi petugas klinik Mediva dan sebutkan halaman yang bermasalah.</p>
            </details>

            <details class="faq-item">
                <summary>Bagaimana cara menghubungi Mediva?</summary>
                <p>Kunjungi klinik Mediva Pusat di Plaju atau salah satu cabang kami. Alamat dan peta ada di bagian bawah halaman.</p>
            </details>
        </section>
    </div>

    <!-- Ajakan -->
    <section class="faq-cta">
        <h2>Belum menemukan jawabannya?</h2>
        <p>Tanyakan langsung kepada dokter kami melalui chat.</p>
        <a href="/login" class="faq-btn">Login dan Tanya Dokter</a>
    </section>

</div>

@include('partial.footer')
@endsection
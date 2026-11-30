@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/status.css') }}">

@php
    $label = ['normal' => 'Normal', 'pemeliharaan' => 'Pemeliharaan', 'gangguan' => 'Gangguan'];
    $judul = [
        'normal'       => 'Semua layanan berjalan normal',
        'pemeliharaan' => 'Sebagian layanan sedang dalam pemeliharaan',
        'gangguan'     => 'Sedang ada gangguan pada sebagian layanan',
    ];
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

    <!-- Hero -->
    <section class="status-hero">
        <h1>Status Layanan Mediva</h1>
        <p>Pantau apakah chat dokter, janji temu, dan apotek sedang dapat digunakan.</p>
    </section>

    <div class="status-wrap">

        <!-- Status keseluruhan -->
        <div class="status-banner status-{{ $umum }}" role="status">
            <span class="status-dot"></span>
            <div>
                <h2>{{ $judul[$umum] }}</h2>
                <small>Diperbarui: {{ $diperbarui }}</small>
            </div>
        </div>

        <!-- Daftar layanan -->
        <h3 class="status-heading">Status per layanan</h3>

        <ul class="status-list">
            @foreach ($layanan as $item)
                <li class="status-row">
                    <div class="status-info">
                        <strong>{{ $item['nama'] }}</strong>
                        <span>{{ $item['deskripsi'] }}</span>
                    </div>
                    <span class="status-badge status-{{ $item['status'] }}">
                        <i class="status-dot"></i>{{ $label[$item['status']] }}
                    </span>
                </li>
            @endforeach
        </ul>

        <!-- Keterangan -->
        <div class="status-legend">
            <span class="status-badge status-normal"><i class="status-dot"></i>Normal</span> dapat digunakan seperti biasa.
            <span class="status-badge status-pemeliharaan"><i class="status-dot"></i>Pemeliharaan</span> sedang diperbaiki secara terjadwal.
            <span class="status-badge status-gangguan"><i class="status-dot"></i>Gangguan</span> sedang bermasalah.
        </div>

        <p class="status-help">
            Mengalami kendala yang tidak tercantum di sini? Lihat <a href="/faq">FAQ</a> atau hubungi petugas klinik Mediva.
        </p>
    </div>

</div>

@include('partial.footer')
@endsection
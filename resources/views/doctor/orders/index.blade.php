@extends('layouts.app')

@section('content')

<div class="doctor-page">

    {{-- Navbar --}}
    <nav class="doctor-navbar">
        <a class="navbar-brand" href="{{ url('/doctor') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Mediva" class="logo-img">
        </a>

        <div class="doctor-nav-right">
            <span class="doctor-name">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </nav>

    {{-- Konten utama --}}
    <main class="doctor-content">

        {{-- Header halaman --}}
        <header class="doctor-welcome">
            <p class="doctor-label">APOTEK &amp; PESANAN</p>
            <h1>Pesanan Obat Pasien</h1>
            <p class="doctor-welcome-text">
                Konfirmasi atau selesaikan pesanan obat pasien yang masuk melalui apotek.
            </p>
        </header>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Daftar pesanan --}}
        <div class="doctor-appointment-list">
            @forelse ($orders as $order)
                <article class="doctor-appointment-card">

                    <div class="doctor-appointment-info">
                        <span class="doctor-queue-number">💊</span>

                        <div>
                            <h3>{{ $order->medicine->name ?? 'Obat' }}</h3>
                            <p>
                                Pasien: <strong>{{ $order->user->name ?? 'Pasien' }}</strong>
                                &middot; {{ $order->quantity }} pcs
                            </p>
                        </div>
                    </div>

                    <div class="doctor-appointment-time">
                        <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                        <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                    </div>

                    <span class="doctor-status-badge">
                        {{ ucfirst($order->status) }}
                    </span>

                    <div class="doctor-appointment-actions">
                        @if ($order->status === 'pending')
                            <form method="POST" action="{{ route('doctor.orders.updateStatus', $order->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="dikonfirmasi">
                                <button type="submit" class="btn-confirm">
                                    Konfirmasi
                                </button>
                            </form>

                            <form method="POST" action="{{ route('doctor.orders.updateStatus', $order->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" class="btn-complete">
                                    Selesai
                                </button>
                            </form>
                        @elseif ($order->status === 'dikonfirmasi')
                            <form method="POST" action="{{ route('doctor.orders.updateStatus', $order->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" class="btn-complete">
                                    Selesai
                                </button>
                            </form>
                        @endif
                    </div>

                </article>
            @empty
                <div class="doctor-appointment-card">
                    <p>Belum ada pesanan obat dari pasien.</p>
                </div>
            @endforelse
        </div>

        {{-- Kembali ke dashboard --}}
        <div class="doctor-detail-actions">
            <a href="{{ url('/doctor') }}" class="cancel-button">
                &larr; Kembali ke Dashboard
            </a>
        </div>

    </main>

</div>

@endsection

@extends('layouts.app')

@section('content')
<div class="pharmacy-page">

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-inner">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Mediva" class="logo-img">
            </a>

            <div class="nav-menu">
                <a href="{{ url('/') }}">Dashboard</a>
                <a href="{{ route('patient.orders.index') }}">Riwayat Pesanan</a>
                <a href="{{ url('/login') }}" class="login-button">Login</a>
            </div>
        </div>
    </nav>

    <!-- Header Banner -->
    <section class="pharmacy-hero">
        <div class="pharmacy-hero-inner">
            <div class="pharmacy-hero-text">
                <span class="pharmacy-badge">
                    <span class="pharmacy-badge-dot"></span>
                    Toko Kesehatan Resmi
                </span>
                <h1>Apotek Mediva</h1>
                <p>Berikan obat dan produk kesehatan terbaik untuk keluarga Anda dengan kualitas terjamin.</p>
            </div>

            <div class="pharmacy-hero-actions">
                <a href="{{ route('patient.orders.index') }}" class="pharmacy-history-button">
                    Riwayat Pesanan <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <div class="pharmacy-container">

        {{-- Pesan sukses / error: sekali saja, di luar loop --}}
        @if (session('success'))
            <div class="pharmacy-alert pharmacy-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="pharmacy-alert pharmacy-alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="pharmacy-grid">
            @forelse ($medicines as $medicine)
                <article class="pharmacy-card">

                    <div class="pharmacy-image">
                        @if ($medicine->image)
                            <img
                                src="{{ asset('storage/' . $medicine->image) }}"
                                alt="{{ $medicine->name }}"
                            >
                        @else
                            <span class="pharmacy-placeholder">
                                Foto {{ $medicine->name }}
                            </span>
                        @endif

                        @if ($medicine->stock > 0)
                            <span class="pharmacy-stock-badge">
                                Tersedia {{ $medicine->stock }}
                            </span>
                        @else
                            <span class="pharmacy-stock-badge pharmacy-stock-empty">
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <div class="pharmacy-info">
                        <h3>{{ $medicine->name }}</h3>

                        <p class="pharmacy-description">
                            {{ $medicine->description ?? 'Produk kesehatan resmi Klinik Mediva.' }}
                        </p>

                        <div class="pharmacy-card-footer">
                            <div class="pharmacy-price">
                                <span class="pharmacy-price-value">Rp {{ number_format($medicine->price ?? 0, 0, ',', '.') }}</span>
                                <span class="pharmacy-price-unit">/pcs</span>
                            </div>

                            @if ($medicine->stock > 0)
                                @auth
                                    <form action="{{ route('pharmacy.buy', $medicine->id) }}" method="POST">
                                        @csrf
                                        <button class="pharmacy-buy-button" type="submit">
                                            Beli
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="pharmacy-buy-button">
                                        Beli
                                    </a>
                                @endauth
                            @else
                                <button
                                    class="pharmacy-buy-button pharmacy-buy-disabled"
                                    type="button"
                                    disabled
                                >
                                    Habis
                                </button>
                            @endif
                        </div>
                    </div>

                </article>
            @empty
                <div class="pharmacy-empty">
                    <h3>Belum ada obat tersedia.</h3>
                    <p>Produk obat akan ditampilkan di sini.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

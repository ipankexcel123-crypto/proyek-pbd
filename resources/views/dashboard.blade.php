@extends('layouts.app')

@section('title', 'Dashboard - Toko Handfone')
@section('page_title', 'Dashboard')
@section('container_class', 'container--flush')

@section('content')

    <!-- Banner sambutan -->
    <section class="dash-hero">
        <div class="hero-text">
            <span class="eyebrow">📱 Dashboard Sistem Inventori</span>
            <h2 class="hero-title">Selamat Datang di Toko Handfone</h2>
            <p>Ringkasan data master dan transaksi dari database <strong>uts_pbd</strong>.</p>
        </div>

        <svg class="hero-art" viewBox="0 0 220 250" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <linearGradient id="heroGrad" x1="0" y1="0" x2="1" y2="1">
                    <stop stop-color="#3b6bff"/>
                    <stop offset="1" stop-color="#8b5cff"/>
                </linearGradient>
                <linearGradient id="heroGlow" x1="0" y1="0" x2="1" y2="1">
                    <stop stop-color="#22d3ee"/>
                    <stop offset="1" stop-color="#3b6bff"/>
                </linearGradient>
            </defs>
            <circle cx="170" cy="50" r="26" fill="url(#heroGlow)" opacity=".35"/>
            <circle cx="40" cy="205" r="18" fill="#8b5cff" opacity=".3"/>
            <g transform="rotate(8 110 125)">
                <rect x="56" y="18" width="108" height="214" rx="24" fill="#0b1220" stroke="url(#heroGrad)" stroke-width="3"/>
                <rect x="66" y="36" width="88" height="178" rx="14" fill="url(#heroGrad)" opacity=".92"/>
                <rect x="92" y="24" width="36" height="5" rx="2.5" fill="#26324d"/>
                <rect x="76" y="52" width="22" height="22" rx="7" fill="#ffffff" opacity=".9"/>
                <rect x="104" y="52" width="22" height="22" rx="7" fill="#ffffff" opacity=".55"/>
                <rect x="132" y="52" width="12" height="22" rx="6" fill="#ffffff" opacity=".35"/>
                <rect x="76" y="82" width="22" height="22" rx="7" fill="#ffffff" opacity=".55"/>
                <rect x="104" y="82" width="22" height="22" rx="7" fill="#22d3ee" opacity=".9"/>
                <rect x="132" y="82" width="12" height="22" rx="6" fill="#ffffff" opacity=".55"/>
                <rect x="76" y="116" width="68" height="34" rx="9" fill="#ffffff" opacity=".18"/>
                <rect x="84" y="126" width="30" height="6" rx="3" fill="#ffffff" opacity=".85"/>
                <rect x="84" y="138" width="46" height="5" rx="2.5" fill="#ffffff" opacity=".45"/>
                <rect x="76" y="158" width="68" height="34" rx="9" fill="#ffffff" opacity=".12"/>
                <rect x="84" y="168" width="24" height="6" rx="3" fill="#ffffff" opacity=".7"/>
                <rect x="84" y="180" width="40" height="5" rx="2.5" fill="#ffffff" opacity=".4"/>
            </g>
        </svg>
    </section>

    <!-- Ringkasan angka -->
    <div class="stat-grid">
        <div class="stat-card stat-card--blue">
            <div class="stat-icon">📱</div>
            <div class="stat-label">Total Barang</div>
            <div class="stat-value">{{ $totalBarang }}</div>
        </div>

        <div class="stat-card stat-card--violet">
            <div class="stat-icon">🏢</div>
            <div class="stat-label">Total Vendor</div>
            <div class="stat-value">{{ $totalVendor }}</div>
        </div>

        <div class="stat-card stat-card--cyan">
            <div class="stat-icon">🚛</div>
            <div class="stat-label">Total Pengadaan</div>
            <div class="stat-value">{{ $totalPengadaan }}</div>
        </div>

        <div class="stat-card stat-card--green">
            <div class="stat-icon">💳</div>
            <div class="stat-label">Total Penjualan</div>
            <div class="stat-value">{{ $totalPenjualan }}</div>
        </div>
    </div>

    <!-- Akses cepat transaksi -->
    <h3 class="section-title">Akses Cepat</h3>
    <div class="quick-grid">
        <a href="{{ url('/pengadaan') }}" class="quick-card">
            <span class="q-ico q-ico--violet">🚛</span>
            <span>
                <strong>Pengadaan</strong>
                <small>Beli barang dari vendor</small>
            </span>
        </a>

        <a href="{{ url('/penerimaan') }}" class="quick-card">
            <span class="q-ico q-ico--cyan">📥</span>
            <span>
                <strong>Penerimaan</strong>
                <small>Terima barang masuk</small>
            </span>
        </a>

        <a href="{{ url('/kartu-stok') }}" class="quick-card">
            <span class="q-ico q-ico--green">📦</span>
            <span>
                <strong>Kartu Stok</strong>
                <small>Pantau &amp; input stok</small>
            </span>
        </a>

        <a href="{{ url('/penjualan') }}" class="quick-card">
            <span class="q-ico q-ico--navy">💳</span>
            <span>
                <strong>Kasir</strong>
                <small>Buka aplikasi penjualan</small>
            </span>
        </a>
    </div>

@endsection

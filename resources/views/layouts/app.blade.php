<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Handfone')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ filemtime(public_path('style.css')) }}">
    <style>
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }
        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }
        .user-role-tag {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }
        .btn-logout {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-logout:hover {
            background: #fecaca;
        }
        .alert-access-denied {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    @php
        // 1 = Super Admin, 2 = Kasir, 3 = Admin, 4 = Staff Gudang, 5 = Owner
        $roleId = (int) session('idrole');
    @endphp

    <div class="app">

        {{-- Saklar sidebar untuk layar kecil (tanpa JavaScript) --}}
        <input type="checkbox" id="navToggle" class="nav-toggle">

        <!-- ===== SIDEBAR KIRI ===== -->
        <aside class="sidebar">
            <a href="{{ url('/') }}" class="brand">
                <svg class="brand-logo" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <linearGradient id="logoGrad" x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#3b6bff"/>
                            <stop offset="1" stop-color="#7c4dff"/>
                        </linearGradient>
                    </defs>
                    <rect width="48" height="48" rx="14" fill="url(#logoGrad)"/>
                    <rect x="15" y="9" width="18" height="30" rx="4.5" stroke="#ffffff" stroke-width="2.4"/>
                    <path d="M21 13.5h6" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round"/>
                    <circle cx="24" cy="34" r="1.6" fill="#ffffff"/>
                    <path d="M37 10l1 2.4 2.4 1-2.4 1L37 17l-1-2.6-2.4-1 2.4-1z" fill="#22d3ee"/>
                </svg>
                <span>
                    <span class="brand-name">Toko Handfone</span>
                    <span class="brand-sub">Sistem Inventori</span>
                </span>
            </a>

            <div class="sidebar-title">Menu Utama</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                        <span>🏠</span> Dashboard
                    </a>
                </li>
            </ul>

            {{-- Data Master tampil hanya untuk Super Admin (1), Admin (3), dan Owner (5) --}}
            @if(in_array($roleId, [1, 3, 5], true))
                <div class="sidebar-title">Data Master</div>
                <ul class="sidebar-menu">
                    @if(in_array($roleId, [1, 3], true))
                        <li>
                            <a href="{{ url('/satuan') }}" class="{{ request()->is('satuan*') ? 'active' : '' }}">
                                <span>📏</span> Data Satuan
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/barang') }}" class="{{ request()->is('barang*') ? 'active' : '' }}">
                                <span>📱</span> Data Barang
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/vendor') }}" class="{{ request()->is('vendor*') ? 'active' : '' }}">
                                <span>🏢</span> Data Vendor
                            </a>
                        </li>
                    @endif

                    @if($roleId === 1)
                        <li>
                            <a href="{{ url('/role') }}" class="{{ request()->is('role*') ? 'active' : '' }}">
                                <span>🛡️</span> Data Role
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/user') }}" class="{{ request()->is('user*') ? 'active' : '' }}">
                                <span>👤</span> Data User
                            </a>
                        </li>
                    @endif

                    @if(in_array($roleId, [1, 3, 5], true))
                        <li>
                            <a href="{{ url('/margin') }}" class="{{ request()->is('margin*') ? 'active' : '' }}">
                                <span>📈</span> Margin Penjualan
                            </a>
                        </li>
                    @endif
                </ul>
            @endif

            <div class="sidebar-title">Transaksi</div>
            <ul class="sidebar-menu">
                @if(in_array($roleId, [1, 3, 4, 5], true))
                    <li>
                        <a href="{{ url('/pengadaan') }}" class="{{ request()->is('pengadaan*') ? 'active' : '' }}">
                            <span>🚛</span> Pengadaan
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/penerimaan') }}" class="{{ request()->is('penerimaan*') ? 'active' : '' }}">
                            <span>📥</span> Penerimaan
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/kartu-stok') }}" class="{{ (request()->is('kartu-stok*') || request()->is('kartu_stok*')) ? 'active' : '' }}">
                            <span>📦</span> Kartu Stok
                        </a>
                    </li>
                @endif

                @if(in_array($roleId, [1, 2, 3, 5], true))
                    <li>
                        <a href="{{ url('/penjualan') }}" class="{{ (request()->is('penjualan*') || request()->is('kasir*')) ? 'active' : '' }}">
                            <span>💳</span> Kasir
                        </a>
                    </li>
                @endif

                @if(in_array($roleId, [1, 3, 4, 5], true))
                    <li>
                        <a href="{{ url('/retur') }}" class="{{ request()->is('retur*') ? 'active' : '' }}">
                            <span>↩️</span> Retur
                        </a>
                    </li>
                @endif
            </ul>

            <div class="sidebar-foot">Toko Handfone &bull; Sistem Inventori</div>
        </aside>

        <label for="navToggle" class="sidebar-backdrop" aria-label="Tutup menu"></label>

        <!-- ===== AREA KONTEN ===== -->
        <div class="app-body">
            <header class="topbar">
                <div class="topbar-left">
                    <label for="navToggle" class="menu-btn" aria-label="Buka menu">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </label>
                    <div>
                        <div class="topbar-title">@yield('page_title', 'Sistem Inventori')</div>
                        <div class="topbar-sub">Toko Handfone</div>
                    </div>
                </div>

                @if(session()->has('iduser'))
                    <div class="topbar-user">
                        <span class="user-pill">
                            <span>👤 {{ session('username') }}</span>
                            <span class="user-role-tag">{{ session('nama_role') }}</span>
                        </span>
                        <form action="{{ url('/logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    </div>
                @endif
            </header>

            <main class="main-content">
                <div class="container @yield('container_class')">
                    @if(request()->is('/') && session('error'))
                        <div class="alert-access-denied">{{ session('error') }}</div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>

    </div>
</body>
</html>

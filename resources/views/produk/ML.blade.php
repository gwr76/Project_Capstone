<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>NEXAKUN - Mobile Legends</title>
        <link rel="stylesheet" href="{{ asset('css/ML.css') }}">
        <link rel="stylesheet" href="{{ asset('css/Pembeli_filter_kategori.css') }}">
        <link href="https://fonts.googleapis.com/css?family=Alfa+Slab+One&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Gurajada&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Funnel+Sans:wght@400;500;600;700;800&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <header class="navbar">
            <a href="{{ url('/pembeli/dashboard') }}" class="brand">
                <img src="{{ asset('images/v341_395.png') }}" alt="NEXAKUN">
            </a>

            <nav class="nav-links">
                <a href="{{ url('/pembeli/dashboard') }}">Beranda</a>
                <a href="{{ url('/pembeli/dashboard') }}#games" class="active">Game</a>
                <a href="{{ url('/about') }}">Tentang Kami</a>
                <a href="{{ url('/contact') }}">Kontak</a>
            </nav>

            <div class="nav-actions">
                <button type="button" class="icon-button" onclick="showNotification()" aria-label="Notifikasi">
                    <svg viewBox="0 0 24 24">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>
                </button>

                <button type="button" class="icon-button" id="btnProfil" aria-label="Profil">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </button>

                <div class="profile-menu" id="profilMenu">
                    <strong id="profilEmail">{{ auth()->user()->email ?? 'Akun Pembeli' }}</strong>
                    <a href="{{ url('/pembeli/profil') }}" data-menu="profil">Profil Saya</a>
                    <a href="{{ url('/pembeli/pesanan') }}" data-menu="pesanan">Pesanan Saya</a>
                    @if (in_array(auth()->user()->role ?? '', ['pembeli', 'calon_penjual'], true))
                    <a href="{{ url('/penjual/daftar') }}" id="menuDaftarPenjual" data-menu="penjual">Daftar Jadi Penjual</a>
                    @endif
                    <button type="button" id="logoutButton" onclick="logout(true)">Keluar</button>
                </div>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="hero-copy">
                    <h1>MOBILE LEGENDS</h1>

                    <p class="description">
                        Temukan akun Mobile Legends dengan berbagai pilihan hero,
                        skin eksklusif, dan rank tinggi.
                    </p>

                    <p class="tagline">
                        Choose your hero. Lead your team to victory.
                    </p>

                    <form class="search-box" id="searchForm">
                        <svg class="search-icon" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m16 16 5 5"></path>
                        </svg>

                        <input type="text" id="searchInput" placeholder="Cari akun Mobile Legends..." oninput="filterProduk()">

                        <button type="submit">Cari</button>
                    </form>
                </div>

                <div class="hero-art"></div>
            </section>

            <section class="catalog-section">
                <div class="section-heading">
                    <h2>Katalog Akun Mobile Legends</h2>
                    <p>Pilih akun Mobile Legends dengan hero dan skin favoritmu.</p>
                </div>

                <div class="category-catalog-layout">
                    <aside class="category-filter-panel" aria-label="Filter produk Mobile Legends">
                        <div class="category-filter-header">
                            <h3>Filter Produk</h3>
                            <button type="button" class="category-filter-reset" onclick="resetCategoryFilters()">Reset</button>
                        </div>

                        <div class="category-filter-group">
                            <label for="categoryRank">Rank / Tier</label>
                            <select id="categoryRank" onchange="filterProduk()">
                                <option value="all">Semua Rank</option>
                                <option value="epic">Epic</option>
                                <option value="legend">Legend</option>
                                <option value="mythic">Mythic</option>
                                <option value="glory">Mythical Glory</option>
                            </select>
                        </div>

                        <div class="category-filter-group">
                            <label for="categoryLevel">Minimal Level</label>
                            <select id="categoryLevel" onchange="filterProduk()">
                                <option value="0">Semua Level</option>
                                <option value="45">Min. Level 45+</option>
                                <option value="55">Min. Level 55+</option>
                                <option value="60">Min. Level 60+</option>
                                <option value="70">Min. Level 70+</option>
                            </select>
                        </div>

                        <div class="category-filter-group">
                            <label for="categorySkin">Koleksi Skin</label>
                            <select id="categorySkin" onchange="filterProduk()">
                                <option value="all">Semua Koleksi Skin</option>
                                <option value="collector">Skin Collector</option>
                                <option value="legend">Skin Legend</option>
                                <option value="hero">Koleksi Hero</option>
                                <option value="premium">Skin Premium</option>
                            </select>
                        </div>

                        <div class="category-filter-group">
                            <label>Range Harga (Rp)</label>
                            <div class="category-price-inputs">
                                <input type="number" id="categoryMinPrice" placeholder="Min" aria-label="Harga minimum"
                                    oninput="filterProduk()">
                                <input type="number" id="categoryMaxPrice" placeholder="Maks" aria-label="Harga maksimum"
                                    oninput="filterProduk()">
                            </div>
                        </div>

                        <button type="button" class="category-filter-apply" onclick="filterProduk()">Terapkan Filter</button>
                    </aside>

                    <div class="category-products">
                        <p class="category-product-count" aria-live="polite">
                            Menampilkan <strong id="categoryProductCount">{{ $produkList->count() }}</strong> akun Mobile Legends
                        </p>

                        <div class="product-grid" id="mlProductGrid">
                            @foreach ($produkList as $p)
                            @php
                            $gambar = $p->gambar
                            ? asset('storage/' . $p->gambar)
                            : asset('images/v1_994.png');
                            $urlDetail = url('/produk/detail_akun?id=' . $p->id_akungame);
                            @endphp
                            <article class="product-card" data-product-id="{{ $p->id_akungame }}"
                                data-url="{{ $urlDetail }}" style="cursor:pointer">
                                <img src="{{ $gambar }}" alt="{{ $p->nama_produk }}"
                                    onerror="this.onerror=null;this.src='{{ asset('images/v1_994.png') }}'">
                                <div class="product-info">
                                    <h3>{{ $p->nama_produk }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($p->deskripsi, 90) }}</p>
                                    <div class="product-bottom">
                                        <strong>Rp{{ number_format((float) $p->harga, 0, ',', '.') }}</strong>
                                        <button type="button">Beli Sekarang</button>
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        </div>

                        <p class="empty-message" id="emptyMessage">
                            {{ $produkList->isEmpty() ? 'Belum ada akun Mobile Legends yang tersedia.' : 'Akun tidak ditemukan.' }}
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <footer id="contact">
            <h2>NEXAKUN</h2>
            <p>Tempat jual beli akun game dengan mudah dan nyaman.</p>
            <p>© 2026 NEXAKUN. All Rights Reserved.</p>
        </footer>

        <script src="{{ asset('js/auth.js') }}"></script>
        <script>
            function showNotification() {
                alert("Belum ada notifikasi baru.");
            }

            // Klik kartu atau tombol Beli Sekarang -> halaman detail akun
            document.querySelectorAll("#mlProductGrid .product-card").forEach(function (card) {
                card.addEventListener("click", function () {
                    window.location.href = card.dataset.url;
                });
            });

            document.getElementById("searchForm").addEventListener("submit", function (event) {
                event.preventDefault();
                filterProduk();
            });

            function filterProduk() {
                const rank     = document.getElementById("categoryRank").value;
                const minLvl   = parseInt(document.getElementById("categoryLevel").value) || 0;
                const skin     = document.getElementById("categorySkin").value;
                const minPrice = parseInt(document.getElementById("categoryMinPrice").value) || 0;
                const maxPrice = parseInt(document.getElementById("categoryMaxPrice").value) || Infinity;
                const keyword  = document.getElementById("searchInput").value.toLowerCase().trim();

                const cards = document.querySelectorAll("#mlProductGrid .product-card");
                let found = 0;

                cards.forEach(function (card) {
                    const desc  = card.querySelector("p").textContent;
                    const text  = card.textContent.toLowerCase();
                    const price = parseInt(card.querySelector("strong").textContent.replace(/[^0-9]/g, "")) || 0;

                    const matchRank    = rank === "all" || text.includes(rank);
                    const matchSkin    = skin === "all" || text.includes(skin);
                    const matchPrice   = price >= minPrice && price <= maxPrice;
                    const matchKeyword = !keyword || text.includes(keyword);

                    // Kalau deskripsi tidak menyebut level, produk tidak disaring berdasarkan level
                    const lvlMatch = desc.match(/Level\s*(\d+)/i);
                    const matchLvl = lvlMatch ? parseInt(lvlMatch[1]) >= minLvl : true;

                    const show = matchRank && matchSkin && matchPrice && matchLvl && matchKeyword;
                    card.style.display = show ? "" : "none";
                    if (show) found++;
                });

                const emptyMsg = document.getElementById("emptyMessage");
                if (emptyMsg) emptyMsg.style.display = found === 0 ? "block" : "none";
                document.getElementById("categoryProductCount").textContent = found;
            }

            function resetCategoryFilters() {
                document.getElementById("categoryRank").value = "all";
                document.getElementById("categoryLevel").value = "0";
                document.getElementById("categorySkin").value = "all";
                document.getElementById("categoryMinPrice").value = "";
                document.getElementById("categoryMaxPrice").value = "";
                document.getElementById("searchInput").value = "";
                filterProduk();
            }

            document.addEventListener("DOMContentLoaded", filterProduk);
        </script>

    </body>

</html>
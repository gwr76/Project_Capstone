<!DOCTYPE html>
<html lang="id">

    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('partials.pwa')
        <title>NEXAKUN - PUBG Mobile</title>
        <link rel="stylesheet" href="{{ asset('css/PUBG.css') }}">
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
                <button class="icon-button" onclick="showNotification()" aria-label="Notifikasi">
                    <svg viewBox="0 0 24 24">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>
                </button>

                <button class="icon-button" onclick="toggleProfile()" aria-label="Profil">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </button>

                <div class="profile-menu" id="profileMenu">
                    <strong>Akun Pembeli</strong>
                    <a href="{{ url('/pembeli/profil') }}">Profil Saya</a>
                    <a href="{{ url('/pembeli/pesanan') }}">Pesanan Saya</a>
                    <a href="{{ url('/pembeli/daftarjadipenjual') }}">Daftar Jadi Penjual</a>
                    <button id="logoutButton" onclick="logout()">Keluar</button>
                </div>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="hero-copy">
                    <h1>PUBG MOBILE</h1>

                    <p class="description">
                        Temukan akun PUBG Mobile dengan skin senjata upgradable,
                        outfit langka, dan tier tinggi.
                    </p>

                    <p class="tagline">
                        Winner Winner Chicken Dinner. Gear up and dominate.
                    </p>

                    <form class="search-box" id="searchForm">
                        <svg class="search-icon" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m16 16 5 5"></path>
                        </svg>

                        <input type="text" id="searchInput" placeholder="Cari akun PUBG Mobile..." oninput="filterPUBG()">

                        <button type="submit">Cari</button>
                    </form>
                </div>

                <div class="hero-art"></div>
            </section>

            <section class="catalog-section">
                <div class="section-heading">
                    <h2>Katalog Akun PUBG Mobile</h2>
                    <p>Pilih akun PUBG Mobile dengan koleksi skin dan tier favoritmu.</p>
                </div>

                <div class="category-catalog-layout">
                    <aside class="category-filter-panel" aria-label="Filter produk PUBG Mobile">
                        <div class="category-filter-header">
                            <h3>Filter Produk</h3>
                            <button type="button" class="category-filter-reset" onclick="resetCategoryFilters()">Reset</button>
                        </div>

                        <div class="category-filter-group">
                            <label for="categoryRank">Rank / Tier</label>
                            <select id="categoryRank" onchange="filterPUBG()">
                                <option value="all">Semua Rank</option>
                                <option value="crown">Crown</option>
                                <option value="ace">Ace</option>
                                <option value="conqueror">Conqueror</option>
                            </select>
                        </div>

                        <div class="category-filter-group">
                            <label for="categoryLevel">Minimal Level</label>
                            <select id="categoryLevel" onchange="filterPUBG()">
                                <option value="0">Semua Level</option>
                                <option value="55">Min. Level 55+</option>
                                <option value="65">Min. Level 65+</option>
                                <option value="70">Min. Level 70+</option>
                                <option value="75">Min. Level 75+</option>
                            </select>
                        </div>

                        <div class="category-filter-group">
                            <label for="categorySkin">Koleksi Skin</label>
                            <select id="categorySkin" onchange="filterPUBG()">
                                <option value="all">Semua Koleksi</option>
                                <option value="glacier">Glacier / Upgradable</option>
                                <option value="x-suit">X-Suit</option>
                                <option value="old">Akun Old</option>
                                <option value="sultan">Sultan</option>
                            </select>
                        </div>

                        <div class="category-filter-group">
                            <label>Range Harga (Rp)</label>
                            <div class="category-price-inputs">
                                <input type="number" id="categoryMinPrice" placeholder="Min" aria-label="Harga minimum"
                                    oninput="filterPUBG()">
                                <input type="number" id="categoryMaxPrice" placeholder="Maks" aria-label="Harga maksimum"
                                    oninput="filterPUBG()">
                            </div>
                        </div>

                        <button type="button" class="category-filter-apply" onclick="filterPUBG()">Terapkan Filter</button>
                    </aside>

                    <div class="category-products">
                        <p class="category-product-count" aria-live="polite">
                            Menampilkan <strong id="categoryProductCount">0</strong> akun PUBG Mobile
                        </p>
                        <div class="product-grid" id="pubgProductGrid">

                            @forelse ($produkList as $produk)
                            <article
                                class="product-card"
                                data-product-id="{{ $produk->id_akungame }}"
                                data-account-key="{{ $produk->nama_produk }}"
                                data-seller-name="{{ $produk->penjual->nama ?? 'Penjual NEXAKUN' }}"
                                data-img2="{{ $produk->gambar_2 ? asset('storage/' . $produk->gambar_2) : asset('images/v1_693.png') }}"
                            >

                                <img
                                    src="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : asset('images/v1_693.png') }}"
                                    data-fallback="{{ asset('images/v1_693.png') }}"
                                    alt="{{ $produk->nama_produk ?? 'Akun PUBG Mobile' }}"
                                >

                                <div class="product-info">
                                    <h3>{{ $produk->nama_produk ?? 'Akun PUBG Mobile' }}</h3>

                                    <p>{{ $produk->deskripsi }}</p>

                                    <div class="product-bottom">
                                        <strong>
                                            Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                        </strong>

                                        <button type="button" onclick="buyAccount(this, event)">
                                            Beli Sekarang
                                        </button>
                                    </div>
                                </div>

                            </article>
                            @empty
                            {{-- Tidak ada produk PUBG yang tersedia --}}
                            @endforelse

                        </div>

                        <p class="empty-message" id="emptyMessage">Akun tidak ditemukan.</p>
                    </div>
                </div>
            </section>
        </main>

        <footer id="contact">
            <h2>NEXAKUN</h2>
            <p>Tempat jual beli akun game dengan mudah dan nyaman.</p>
            <p>© 2026 NEXAKUN. All Rights Reserved.</p>
        </footer>

        <script>
            const DETAIL_AKUN_URL  = "{{ url('/produk/detail_akun') }}";
            const DEFAULT_PUBG_IMG = "{{ asset('images/v1_693.png') }}";

            // Fungsi tunggal untuk mengarahkan kartu produk ke detail_akun.blade.php
            function goToDetailAkun(card) {
                if (!card) {
                    alert("Data akun tidak ditemukan!");
                    return;
                }

                const params = new URLSearchParams({
                    id: card.dataset.productId || "",
                    game: "PUBG Mobile"
                });

                window.location.href = `${DETAIL_AKUN_URL}?${params.toString()}`;
            }

            // Dipanggil saat tombol "Beli Sekarang" ditekan
            function buyAccount(button, event) {
                if (event) {
                    event.stopPropagation();
                }
                const card = button instanceof Element ? button.closest(".product-card") : null;
                goToDetailAkun(card);
            }
            function syncPUBGCatalog() {
                const grid = document.getElementById("pubgProductGrid");

                if (!grid) return;

                // Menghubungkan setiap kartu produk dari database
                // ke halaman detail akun.
                grid.querySelectorAll(".product-card").forEach(card => {

                    if (card.dataset.detailBound === "1") return;

                    card.dataset.detailBound = "1";
                    card.style.cursor = "pointer";

                    card.addEventListener("click", function () {
                        goToDetailAkun(card);
                    });
                });

                // Jalankan filter setelah produk ditampilkan
                filterPUBG();
            }

            function toggleProfile() {
                document.getElementById("profileMenu").classList.toggle("show");
            }

            document.addEventListener("click", function (event) {
                const menu   = document.getElementById("profileMenu");
                const button = document.querySelectorAll(".icon-button")[1];

                if (menu && button && !menu.contains(event.target) && !button.contains(event.target)) {
                    menu.classList.remove("show");
                }
            });

            async function logout() {
                if (!confirm("Apakah kamu yakin ingin logout?")) {
                    return;
                }

                try {
                    await fetch("{{ url('/auth/logout') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || "",
                            "Authorization": "Bearer " + (localStorage.getItem("token") || ""),
                            "Accept": "application/json"
                        }
                    });

                    localStorage.removeItem("token");
                    localStorage.removeItem("user");

                    window.location.href = "/index";

                } catch (error) {
                    console.error("Gagal logout:", error);
                    alert("Terjadi kesalahan saat logout.");
                }
            }

            function showNotification() {
                alert("Belum ada notifikasi baru.");
            }

            document.getElementById("searchForm").addEventListener("submit", function (event) {
                event.preventDefault();
                filterPUBG();
            });

            function filterPUBG() {
                const rank     = document.getElementById("categoryRank").value;
                const minLvl   = parseInt(document.getElementById("categoryLevel").value) || 0;
                const skin     = document.getElementById("categorySkin").value;
                const minPrice = parseInt(document.getElementById("categoryMinPrice").value) || 0;
                const maxPrice = parseInt(document.getElementById("categoryMaxPrice").value) || Infinity;
                const keyword  = document.getElementById("searchInput").value.toLowerCase().trim();

                const cards = document.querySelectorAll(".product-card");
                let found = 0;

                cards.forEach(function (card) {
                    const desc      = card.querySelector("p").textContent;
                    const text      = card.textContent.toLowerCase();
                    const priceText = card.querySelector("strong").textContent.replace(/[^0-9]/g, "");
                    const price     = parseInt(priceText) || 0;

                    const matchRank    = (rank === "all") || text.includes(rank);
                    const matchSkin    = (skin === "all") || text.includes(skin);
                    const matchPrice   = price >= minPrice && price <= maxPrice;
                    const matchKeyword = !keyword || text.includes(keyword);

                    const lvlMatch = desc.match(/Level\s*(\d+)/i);
                    const lvl      = lvlMatch ? parseInt(lvlMatch[1]) : 0;
                    const matchLvl = lvl >= minLvl;

                    if (matchRank && matchSkin && matchPrice && matchLvl && matchKeyword) {
                        card.style.display = "";
                        found++;
                    } else {
                        card.style.display = "none";
                    }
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
                filterPUBG();
            }
            document.querySelectorAll(".product-card img").forEach(img => {
                img.addEventListener("error", function () {
                    this.onerror = null;
                    this.src = this.dataset.fallback;
                });
            });

            document.addEventListener("DOMContentLoaded", syncPUBGCatalog);
        </script>

    </body>

</html>
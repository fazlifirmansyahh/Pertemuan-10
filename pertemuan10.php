<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veloce Studio — Curated Digital & Lifestyle Showcase</title>
    <style>
        :root {
            --bg-main: #0b0d12;
            --bg-card: #131722;
            --bg-elevated: #1a2030;
            --text-main: #f4f6fb;
            --text-muted: #9aa4b8;
            --accent: #38bdf8;
            --accent-hover: #0ea5e9;
            --border: rgba(255, 255, 255, 0.08);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            line-height: 1.6;
        }

        /* Navbar */
        header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(11, 13, 18, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: var(--text-main);
            text-decoration: none;
        }

        .brand span {
            color: var(--accent);
        }

        nav {
            display: flex;
            gap: 24px;
        }

        nav a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.2s ease;
        }

        nav a:hover {
            color: var(--text-main);
        }

        .cart-pill {
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: border-color 0.2s ease, transform 0.15s ease;
        }

        .cart-pill:hover {
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        /* Hero */
        .hero {
            max-width: 1120px;
            margin: 0 auto;
            padding: 72px 24px 48px;
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 32px;
            align-items: center;
        }

        .badge {
            display: inline-block;
            background: rgba(56, 189, 248, 0.12);
            color: var(--accent);
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .hero h1 {
            font-size: clamp(2rem, 4vw, 3.1rem);
            line-height: 1.15;
            margin-bottom: 16px;
            letter-spacing: -0.02em;
        }

        .hero p {
            color: var(--text-muted);
            font-size: 1.05rem;
            margin-bottom: 28px;
            max-width: 560px;
        }

        .btn-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-primary {
            background: var(--accent);
            color: #071018;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--border);
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            transition: border-color 0.2s ease;
        }

        .btn-secondary:hover {
            border-color: var(--text-muted);
        }

        .stats-box {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            display: grid;
            gap: 18px;
        }

        .stat-item strong {
            display: block;
            font-size: 1.45rem;
            color: var(--text-main);
        }

        .stat-item span {
            color: var(--text-muted);
            font-size: 0.88rem;
        }

        /* Catalog Section */
        .section {
            max-width: 1120px;
            margin: 0 auto;
            padding: 40px 24px 64px;
        }

        .section-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .section-head h2 {
            font-size: 1.6rem;
        }

        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-btn {
            background: var(--bg-card);
            color: var(--text-muted);
            border: 1px solid var(--border);
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 0.88rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--accent);
            color: #071018;
            border-color: var(--accent);
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            border-color: rgba(56, 189, 248, 0.35);
        }

        .tag {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--accent);
            font-weight: 700;
        }

        .card h3 {
            font-size: 1.15rem;
            margin-top: 6px;
            margin-bottom: 6px;
        }

        .card p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .price {
            font-weight: 700;
            font-size: 1rem;
        }

        .add-btn {
            background: var(--bg-elevated);
            color: var(--text-main);
            border: 1px solid var(--border);
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .add-btn:hover {
            background: var(--accent);
            color: #071018;
        }

        /* Newsletter / Contact */
        .cta-box {
            background: linear-gradient(135deg, #131b2e 0%, #101522 100%);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 36px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .cta-box h2 {
            font-size: 1.45rem;
            margin-bottom: 6px;
        }

        .cta-box p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .form-inline {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .form-inline input {
            background: var(--bg-main);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 0.92rem;
            min-width: 220px;
        }

        .form-inline input:focus {
            outline: none;
            border-color: var(--accent);
        }

        .status-msg {
            margin-top: 10px;
            font-size: 0.88rem;
            color: #4ade80;
            min-height: 20px;
        }

        footer {
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 24px;
            color: var(--text-muted);
            font-size: 0.88rem;
        }

        @media (max-width: 820px) {
            .hero {
                grid-template-columns: 1fr;
                padding-top: 48px;
            }
            nav {
                display: none;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="nav-inner">
            <a href="#" class="brand">VELOCE<span>.</span></a>
            <nav>
                <a href="#katalog">Katalog</a>
                <a href="#update">Update</a>
            </nav>
            <button class="cart-pill" id="cartButton" type="button">
                Keranjang: <span id="cartCount">0</span> item (<span id="cartTotal">Rp 0</span>)
            </button>
        </div>
    </header>

    <main>
        <section class="hero">
            <div>
                <span class="badge">Curated Essentials &amp; Workspace Gear</span>
                <h1>Desain Bersih untuk Kerja Fokus &amp; Gaya Hidup Modern.</h1>
                <p>
                    Contoh halaman web responsif dengan filter kategori real-time, kalkulasi keranjang belanja otomatis,
                    dan validasi formulir sederhana menggunakan HTML, CSS, dan JavaScript.
                </p>
                <div class="btn-row">
                    <a href="#katalog" class="btn-primary">Lihat Katalog</a>
                    <a href="#update" class="btn-secondary">Langganan Info</a>
                </div>
            </div>

            <div class="stats-box">
                <div class="stat-item">
                    <strong>4.9 / 5.0</strong>
                    <span>Rating kepuasan pengguna mingguan</span>
                </div>
                <div class="stat-item">
                    <strong>24 Jam</strong>
                    <span>Estimasi proses konfirmasi pesanan</span>
                </div>
                <div class="stat-item">
                    <strong>100% Terkurasi</strong>
                    <span>Pilihan produk fungsional &amp; ringkas</span>
                </div>
            </div>
        </section>

        <section class="section" id="katalog">
            <div class="section-head">
                <h2>Katalog Pilihan</h2>
                <div class="filter-group" id="filterGroup">
                    <button class="filter-btn active" data-category="all" type="button">Semua</button>
                    <button class="filter-btn" data-category="workspace" type="button">Workspace</button>
                    <button class="filter-btn" data-category="apparel" type="button">Apparel</button>
                </div>
            </div>
            <div class="grid" id="productGrid"></div>
        </section>

        <section class="section" id="update">
            <div class="cta-box">
                <div>
                    <h2>Dapatkan Info Rilis Terbaru</h2>
                    <p>Masukkan email Anda untuk menerima pemberitahuan stok baru dan promo khusus.</p>
                    <div class="status-msg" id="formStatus"></div>
                </div>
                <form class="form-inline" id="subscribeForm">
                    <input type="email" id="emailInput" placeholder="nama@email.com" required>
                    <button type="submit" class="btn-primary">Daftar</button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        &copy; 2026 Veloce Studio. Dibuat untuk latihan front-end web di Visual Studio Code.
    </footer>

    <script>
        const products = [
            {
                id: 1,
                name: "Minimalist Desk Mat",
                category: "workspace",
                price: 145000,
                desc: "Permukaan halus tahan air untuk mouse dan keyboard dengan tepi jahitan rapi."
            },
            {
                id: 2,
                name: "Heavyweight Oversized Tee",
                category: "apparel",
                price: 169000,
                desc: "Katun combed tebal yang jatuh natural, adem dipakai harian, dan tidak mudah melar."
            },
            {
                id: 3,
                name: "Aluminum Laptop Stand",
                category: "workspace",
                price: 235000,
                desc: "Meninggikan layar sejajar pandangan mata agar postur duduk lebih nyaman saat bekerja."
            },
            {
                id: 4,
                name: "Everyday Nylon Cap",
                category: "apparel",
                price: 115000,
                desc: "Material ringan cepat kering dengan strap yang mudah disesuaikan untuk aktivitas luar ruang."
            }
        ];

        let cartCount = 0;
        let cartTotal = 0;
        let activeFilter = "all";

        const productGrid = document.getElementById("productGrid");
        const filterButtons = document.querySelectorAll(".filter-btn");
        const cartCountEl = document.getElementById("cartCount");
        const cartTotalEl = document.getElementById("cartTotal");
        const cartButton = document.getElementById("cartButton");
        const subscribeForm = document.getElementById("subscribeForm");
        const emailInput = document.getElementById("emailInput");
        const formStatus = document.getElementById("formStatus");

        function formatRupiah(amount) {
            return "Rp " + amount.toLocaleString("id-ID");
        }

        function renderProducts() {
            const filtered = activeFilter === "all"
                ? products
                : products.filter((item) => item.category === activeFilter);

            productGrid.innerHTML = filtered.map((item) => `
                <article class="card">
                    <div>
                        <span class="tag">${item.category}</span>
                        <h3>${item.name}</h3>
                        <p>${item.desc}</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">${formatRupiah(item.price)}</span>
                        <button class="add-btn" type="button" onclick="addToCart(${item.price})">
                            + Keranjang
                        </button>
                    </div>
                </article>
            `).join("");
        }

        window.addToCart = function(price) {
            cartCount += 1;
            cartTotal += price;
            cartCountEl.textContent = cartCount;
            cartTotalEl.textContent = formatRupiah(cartTotal);
        };

        cartButton.addEventListener("click", () => {
            if (cartCount === 0) {
                alert("Keranjang Anda masih kosong. Klik '+ Keranjang' pada produk pilihan.");
                return;
            }
            alert(`Ringkasan Keranjang: ${cartCount} item | Total: ${formatRupiah(cartTotal)}`);
        });

        filterButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                filterButtons.forEach((b) => b.classList.remove("active"));
                btn.classList.add("active");
                activeFilter = btn.dataset.category;
                renderProducts();
            });
        });

        subscribeForm.addEventListener("submit", (e) => {
            e.preventDefault();
            const email = emailInput.value.trim();
            if (!email) return;
            formStatus.textContent = `Email ${email} berhasil terdaftar untuk info rilis berikutnya.`;
            emailInput.value = "";
        });

        renderProducts();
    </script>
</body>
</html>
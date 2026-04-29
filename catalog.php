<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog — AMBA Parfum</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'serif': ['Cormorant Garamond', 'serif'], 'sans': ['DM Sans', 'sans-serif'] },
                    colors: { 'cream': '#F5F0E8', 'gold': '#B8973B', 'gold-light': '#D4AF5A', 'dark': '#1A1612', 'muted': '#6B6259' }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-dark font-sans">

    <!-- NAVBAR -->
    <nav class="fixed top-0 w-full z-50 bg-cream/90 backdrop-blur-sm border-b border-gold/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="index.php" class="font-serif text-2xl font-light tracking-[0.3em] text-dark">AMBA</a>
                <div class="hidden md:flex items-center gap-8">
                    <a href="index.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors">Home</a>
                    <a href="catalog.php" class="text-sm tracking-widest uppercase text-gold font-medium">Katalog</a>
                    <a href="about.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors">Tentang</a>
                    <a href="contact.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors">Kontak</a>
                    <a href="admin.php" class="text-sm tracking-widest uppercase bg-dark text-cream px-4 py-2 hover:bg-gold transition-colors">Admin</a>
                </div>
                <button id="menuBtn" class="md:hidden p-2 text-dark">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
        <div id="mobileMenu" class="hidden md:hidden bg-cream border-t border-gold/20 px-4 py-4 flex flex-col gap-4">
            <a href="index.php" class="text-sm tracking-widest uppercase text-muted">Home</a>
            <a href="catalog.php" class="text-sm tracking-widest uppercase text-gold">Katalog</a>
            <a href="about.php" class="text-sm tracking-widest uppercase text-muted">Tentang</a>
            <a href="contact.php" class="text-sm tracking-widest uppercase text-muted">Kontak</a>
            <a href="admin.php" class="text-sm tracking-widest uppercase bg-dark text-cream px-4 py-2 text-center">Admin</a>
        </div>
    </nav>

    <!-- HEADER -->
    <div class="pt-24 pb-10 px-4 text-center border-b border-gold/20">
        <p class="text-xs tracking-[0.5em] uppercase text-gold mb-3">Maroon Company</p>
        <h1 class="font-serif text-5xl sm:text-6xl font-light">Katalog Parfum</h1>
    </div>

    <!-- FILTER & SEARCH -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex flex-col sm:flex-row gap-4 items-center justify-between">
            <!-- Search -->
            <div class="relative w-full sm:w-96">
                <input type="text" id="searchInput" placeholder="Cari nama atau brand..."
                    class="w-full bg-white border border-gold/30 px-4 py-3 pr-10 text-sm focus:outline-none focus:border-gold transition-colors placeholder:text-muted/50">
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
            </div>
            <!-- Filter Category -->
            <div class="flex gap-2 flex-wrap justify-center">
                <button onclick="filterCategory('')" class="filter-btn active px-5 py-2 text-xs tracking-widest uppercase border transition-all" data-cat="">Semua</button>
                <button onclick="filterCategory('Pria')" class="filter-btn px-5 py-2 text-xs tracking-widest uppercase border transition-all" data-cat="Pria">Pria</button>
                <button onclick="filterCategory('Wanita')" class="filter-btn px-5 py-2 text-xs tracking-widest uppercase border transition-all" data-cat="Wanita">Wanita</button>
                <button onclick="filterCategory('Unisex')" class="filter-btn px-5 py-2 text-xs tracking-widest uppercase border transition-all" data-cat="Unisex">Unisex</button>
            </div>
        </div>

        <!-- Result count -->
        <p id="resultCount" class="text-xs text-muted mt-4 tracking-wider"></p>
    </div>

    <!-- PRODUCTS GRID -->
    <div class="max-w-7xl mx-auto px-4 pb-20">
        <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <div class="col-span-full flex justify-center py-16">
                <div class="loader"></div>
            </div>
        </div>
        <div id="emptyState" class="hidden text-center py-20">
            <p class="font-serif text-4xl text-muted/30 mb-4">✦</p>
            <p class="font-serif text-2xl text-muted">Produk tidak ditemukan</p>
            <p class="text-sm text-muted/60 mt-2">Coba kata kunci atau filter yang berbeda</p>
        </div>
    </div>

    <!-- PRODUCT DETAIL MODAL -->
    <div id="productModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="modal-overlay absolute inset-0 bg-dark/70 backdrop-blur-sm" onclick="closeModal()"></div>
        <div class="modal-content relative bg-cream w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl animate-modal">
            <button onclick="closeModal()" class="absolute top-4 right-4 z-10 p-2 hover:text-gold transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <div id="modalContent"></div>
        </div>
    </div>

    <footer class="bg-dark text-cream py-8 px-4 text-center">
        <a href="index.php" class="font-serif text-2xl font-light tracking-[0.3em]">AMBA</a>
        <p class="text-cream/30 text-xs tracking-widest mt-3">© 2026 Maroon Company</p>
    </footer>

    <script src="assets/app.js"></script>
    <script>
        let currentCategory = '';
        let searchTimeout;

        // Cek URL param
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('category')) {
            currentCategory = urlParams.get('category');
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.cat === currentCategory);
            });
        }

        async function loadProducts(search = '', category = '') {
            const grid = document.getElementById('productsGrid');
            const empty = document.getElementById('emptyState');
            grid.innerHTML = '<div class="col-span-full flex justify-center py-16"><div class="loader"></div></div>';
            empty.classList.add('hidden');

            try {
                let url = `api/products.php?search=${encodeURIComponent(search)}`;
                if (category) url += `&category=${encodeURIComponent(category)}`;
                
                const res = await fetch(url);
                const data = await res.json();
                
                document.getElementById('resultCount').textContent = 
                    data.total > 0 ? `Menampilkan ${data.total} produk` : '';

                if (!data.success || data.data.length === 0) {
                    grid.innerHTML = '';
                    empty.classList.remove('hidden');
                    return;
                }
                grid.innerHTML = data.data.map(p => renderProductCard(p)).join('');
            } catch (e) {
                grid.innerHTML = '<p class="col-span-full text-center text-muted py-10">Gagal memuat produk.</p>';
            }
        }

        function filterCategory(cat) {
            currentCategory = cat;
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.cat === cat);
            });
            loadProducts(document.getElementById('searchInput').value, cat);
        }

        document.getElementById('searchInput').addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadProducts(e.target.value, currentCategory);
            }, 400);
        });

        async function openProductDetail(id) {
            document.getElementById('productModal').classList.remove('hidden');
            document.getElementById('modalContent').innerHTML = '<div class="flex justify-center py-20"><div class="loader"></div></div>';
            
            try {
                const res = await fetch(`api/products.php?id=${id}`);
                const data = await res.json();
                if (data.success) {
                    const p = data.data;
                    const imgUrl = p.image_url || 'https://images.unsplash.com/photo-1541643600914-78b084683702?w=600';
                    document.getElementById('modalContent').innerHTML = `
                        <div class="grid grid-cols-1 md:grid-cols-2">
                            <div class="relative h-64 md:h-auto overflow-hidden">
                                <img src="${imgUrl}" alt="${p.name}" class="w-full h-full object-cover" onerror="this.src='https://images.unsplash.com/photo-1541643600914-78b084683702?w=600'">
                                <div class="absolute top-3 left-3">
                                    <span class="category-badge text-xs tracking-widest uppercase px-3 py-1 bg-dark/70 text-cream">${p.category}</span>
                                </div>
                            </div>
                            <div class="p-8">
                                <p class="text-xs tracking-widest uppercase text-gold mb-1">${p.brand}</p>
                                <h2 class="font-serif text-3xl font-light mb-2">${p.name}</h2>
                                <p class="text-sm text-muted mb-4">${p.volume}</p>
                                <p class="font-serif text-2xl text-gold mb-4">${formatRupiah(p.price)}</p>
                                <p class="text-sm text-muted leading-relaxed mb-6">${p.description || '-'}</p>
                                ${p.top_notes || p.middle_notes || p.base_notes ? `
                                <div class="border-t border-gold/20 pt-4 mb-6">
                                    <p class="text-xs tracking-widest uppercase text-gold mb-3">Piramida Aroma</p>
                                    ${p.top_notes ? `<div class="mb-2"><span class="text-xs uppercase tracking-wider text-muted">Top: </span><span class="text-sm">${p.top_notes}</span></div>` : ''}
                                    ${p.middle_notes ? `<div class="mb-2"><span class="text-xs uppercase tracking-wider text-muted">Middle: </span><span class="text-sm">${p.middle_notes}</span></div>` : ''}
                                    ${p.base_notes ? `<div><span class="text-xs uppercase tracking-wider text-muted">Base: </span><span class="text-sm">${p.base_notes}</span></div>` : ''}
                                </div>` : ''}
                                <div class="flex items-center justify-between border-t border-gold/20 pt-4">
                                    <span class="text-sm text-muted">Stok: <strong class="${p.stock > 0 ? 'text-dark' : 'text-red-500'}">${p.stock > 0 ? p.stock + ' tersisa' : 'Habis'}</strong></span>
                                    <button class="bg-dark text-cream text-xs tracking-widest uppercase px-6 py-3 hover:bg-gold transition-colors ${p.stock === 0 ? 'opacity-50 cursor-not-allowed' : ''}">
                                        ${p.stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis'}
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }
            } catch(e) {
                document.getElementById('modalContent').innerHTML = '<p class="p-8 text-center text-muted">Gagal memuat detail produk.</p>';
            }
        }

        function closeModal() {
            document.getElementById('productModal').classList.add('hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });

        loadProducts('', currentCategory);
    </script>
</body>
</html>

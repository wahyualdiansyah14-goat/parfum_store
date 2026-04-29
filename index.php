<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMBA — Toko Parfum Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'serif': ['Cormorant Garamond', 'serif'],
                        'sans': ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        'cream': '#F5F0E8',
                        'gold': '#B8973B',
                        'gold-light': '#D4AF5A',
                        'dark': '#1A1612',
                        'muted': '#6B6259',
                    }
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
                <a href="index.php" class="font-serif text-2xl font-light tracking-[0.3em] text-dark">AMBA PERFUME</a>
                
                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="index.php" class="text-sm tracking-widest uppercase text-gold font-medium">Home</a>
                    <a href="catalog.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors">Katalog</a>
                    <a href="about.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors">Tentang</a>
                    <a href="contact.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors">Kontak</a>
                    <a href="admin.php" class="text-sm tracking-widest uppercase bg-dark text-cream px-4 py-2 hover:bg-gold transition-colors">Admin</a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="menuBtn" class="md:hidden p-2 text-dark">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menuIcon" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Nav -->
        <div id="mobileMenu" class="hidden md:hidden bg-cream border-t border-gold/20 px-4 py-4 flex flex-col gap-4">
            <a href="index.php" class="text-sm tracking-widest uppercase text-gold">Home</a>
            <a href="catalog.php" class="text-sm tracking-widest uppercase text-muted">Katalog</a>
            <a href="about.php" class="text-sm tracking-widest uppercase text-muted">Tentang</a>
            <a href="contact.php" class="text-sm tracking-widest uppercase text-muted">Kontak</a>
            <a href="admin.php" class="text-sm tracking-widest uppercase bg-dark text-cream px-4 py-2 text-center">Admin</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="min-h-screen flex items-center justify-center relative pt-16 overflow-hidden">
        <div class="hero-bg absolute inset-0 opacity-10"></div>
        <div class="relative text-center px-4 max-w-4xl mx-auto">
            <p class="text-xs tracking-[0.5em] uppercase text-gold mb-6 animate-fade-in">Maroon Company — Koleksi Eksklusif</p>
            <h1 class="font-serif text-6xl sm:text-7xl md:text-8xl lg:text-9xl font-light leading-none mb-6 animate-slide-up">
                Temukan<br><em class="text-gold">Aroma</em><br>Kamu
            </h1>
            <p class="text-muted text-sm sm:text-base max-w-md mx-auto mb-10 leading-relaxed animate-fade-in-delay">
                Koleksi parfum premium dari rumah parfum terkemuka dunia. Setiap tetes menceritakan sebuah kisah.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-delay">
                <a href="catalog.php" class="bg-dark text-cream px-8 py-3 text-sm tracking-widest uppercase hover:bg-gold transition-all duration-300">
                    Lihat Koleksi
                </a>
                <a href="about.php" class="border border-dark text-dark px-8 py-3 text-sm tracking-widest uppercase hover:bg-dark hover:text-cream transition-all duration-300">
                    Tentang Kami
                </a>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-muted">
            <span class="text-xs tracking-widest uppercase">Scroll</span>
            <div class="w-px h-10 bg-gold/50 animate-pulse"></div>
        </div>
    </section>

    <!-- FEATURED SECTION -->
    <section class="py-20 px-4 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-12 gap-4">
            <div>
                <p class="text-xs tracking-[0.4em] uppercase text-gold mb-2">Terbaru & Terpopuler</p>
                <h2 class="font-serif text-4xl sm:text-5xl font-light">Koleksi Pilihan</h2>
            </div>
            <a href="catalog.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors underline underline-offset-4">
                Lihat Semua →
            </a>
        </div>

        <div id="featuredProducts" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Diisi via JS -->
            <div class="col-span-full flex justify-center py-16">
                <div class="loader"></div>
            </div>
        </div>
    </section>

    <!-- CATEGORY SECTION -->
    <section class="py-16 bg-dark text-cream">
        <div class="max-w-7xl mx-auto px-4">
            <p class="text-xs tracking-[0.4em] uppercase text-gold text-center mb-12">Temukan berdasarkan kategori</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-0">
                <a href="catalog.php?category=Pria" class="category-card group relative overflow-hidden h-64 flex items-end p-8 cursor-pointer border border-cream/10">
                    <div class="category-bg absolute inset-0 bg-gradient-to-t from-dark to-transparent group-hover:from-gold/40 transition-all duration-500"></div>
                    <div class="relative">
                        <p class="text-xs tracking-widest uppercase text-gold/70 mb-1">Koleksi</p>
                        <h3 class="font-serif text-3xl font-light">Pria</h3>
                    </div>
                </a>
                <a href="catalog.php?category=Wanita" class="category-card group relative overflow-hidden h-64 flex items-end p-8 cursor-pointer border border-cream/10">
                    <div class="category-bg absolute inset-0 bg-gradient-to-t from-dark to-transparent group-hover:from-gold/40 transition-all duration-500"></div>
                    <div class="relative">
                        <p class="text-xs tracking-widest uppercase text-gold/70 mb-1">Koleksi</p>
                        <h3 class="font-serif text-3xl font-light">Wanita</h3>
                    </div>
                </a>
                <a href="catalog.php?category=Unisex" class="category-card group relative overflow-hidden h-64 flex items-end p-8 cursor-pointer border border-cream/10">
                    <div class="category-bg absolute inset-0 bg-gradient-to-t from-dark to-transparent group-hover:from-gold/40 transition-all duration-500"></div>
                    <div class="relative">
                        <p class="text-xs tracking-widest uppercase text-gold/70 mb-1">Koleksi</p>
                        <h3 class="font-serif text-3xl font-light">Unisex</h3>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- TAGLINE SECTION -->
    <section class="py-24 px-4 text-center">
        <blockquote class="font-serif text-3xl sm:text-4xl md:text-5xl font-light italic text-muted max-w-3xl mx-auto leading-relaxed">
            "Parfum adalah cara tak terlihat untuk meninggalkan kesan yang tak terlupakan."
        </blockquote>
        <p class="text-xs tracking-widest uppercase text-gold mt-6">— Coco Chanel</p>
    </section>

    <!-- FOOTER -->
    <footer class="bg-dark text-cream py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">
                <div>
                    <h3 class="font-serif text-3xl font-light mb-4">AMBA</h3>
                    <p class="text-cream/50 text-sm leading-relaxed">Menghadirkan pengalaman parfum premium untuk setiap momen berharga dalam hidupmu.</p>
                </div>
                <div>
                    <p class="text-xs tracking-widest uppercase text-gold mb-4">Navigasi</p>
                    <div class="flex flex-col gap-2">
                        <a href="index.php" class="text-cream/60 hover:text-cream text-sm transition-colors">Home</a>
                        <a href="catalog.php" class="text-cream/60 hover:text-cream text-sm transition-colors">Katalog</a>
                        <a href="about.php" class="text-cream/60 hover:text-cream text-sm transition-colors">Tentang</a>
                        <a href="contact.php" class="text-cream/60 hover:text-cream text-sm transition-colors">Kontak</a>
                    </div>
                </div>
                <div>
                    <p class="text-xs tracking-widest uppercase text-gold mb-4">Kontak</p>
                    <div class="flex flex-col gap-2 text-cream/60 text-sm">
                        <p>📍 Jakarta, Indonesia</p>
                        <p>📧 hello@ambaperfume.id</p>
                        <p>📱 +62 812-3456-7890</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-cream/10 pt-6 text-center">
                <p class="text-cream/30 text-xs tracking-widest">© 2026 AMBA PERFUME — Maroon Company. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/app.js"></script>
    <script>
        // Load featured products
        async function loadFeatured() {
            try {
                const res = await fetch('api/products.php');
                const data = await res.json();
                const container = document.getElementById('featuredProducts');
                
                if (!data.success || data.data.length === 0) {
                    container.innerHTML = '<p class="col-span-full text-center text-muted">Belum ada produk.</p>';
                    return;
                }
                
                const products = data.data.slice(0, 4);
                container.innerHTML = products.map(p => renderProductCard(p)).join('');
            } catch (e) {
                document.getElementById('featuredProducts').innerHTML = 
                    '<p class="col-span-full text-center text-muted">Gagal memuat produk.</p>';
            }
        }
        loadFeatured();
    </script>
</body>
</html>

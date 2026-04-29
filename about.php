<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami — AMBA Parfum</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'serif': ['Cormorant Garamond', 'serif'], 'sans': ['DM Sans', 'sans-serif'] },
                    colors: { 'cream': '#F5F0E8', 'gold': '#B8973B', 'dark': '#1A1612', 'muted': '#6B6259' }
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
                    <a href="catalog.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors">Katalog</a>
                    <a href="about.php" class="text-sm tracking-widest uppercase text-gold font-medium">Tentang</a>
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
            <a href="catalog.php" class="text-sm tracking-widest uppercase text-muted">Katalog</a>
            <a href="about.php" class="text-sm tracking-widest uppercase text-gold">Tentang</a>
            <a href="contact.php" class="text-sm tracking-widest uppercase text-muted">Kontak</a>
            <a href="admin.php" class="text-sm tracking-widest uppercase bg-dark text-cream px-4 py-2 text-center">Admin</a>
        </div>
    </nav>

    <!-- HERO -->
    <div class="pt-32 pb-20 px-4 text-center border-b border-gold/20 max-w-4xl mx-auto">
        <p class="text-xs tracking-[0.5em] uppercase text-gold mb-4">Cerita Kami</p>
        <h1 class="font-serif text-5xl sm:text-6xl md:text-7xl font-light leading-tight mb-6">
            Seni dalam<br><em>Setiap Tetes</em>
        </h1>
        <p class="text-muted text-base leading-relaxed max-w-xl mx-auto">
            AMBA lahir dari kecintaan mendalam terhadap seni penciuman. Kami percaya bahwa parfum bukan sekadar wewangian — melainkan ekspresi jiwa yang paling intim.
        </p>
    </div>

    <!-- STORY -->
    <section class="py-20 max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center mb-20">
            <div>
                <p class="text-xs tracking-widest uppercase text-gold mb-4">Asal Usul</p>
                <h2 class="font-serif text-4xl font-light mb-6">Dari Amba<br>untuk Dunia</h2>
                <p class="text-muted leading-relaxed mb-4">
                    Berawal dari sebuah garasi kecil di Jakarta pada 2018, Maroon Company didirikan oleh sekelompok pecinta parfum yang frustrasi dengan keterbatasan pilihan parfum berkualitas di pasar lokal.
                </p>
                <p class="text-muted leading-relaxed">
                    Kini, AMBA telah menjadi destinasi utama parfum premium di Indonesia, menghadirkan ribuan koleksi dari rumah parfum legendaris dunia langsung ke tangan para penggemar.
                </p>
            </div>
            <div class="relative">
                <div class="aspect-square bg-dark/5 overflow-hidden">
                    <img src="https://img-highend.okezone.com/okz/900/pictureArticle/images_y34Vg9k1_MKF988.jpeg" 
                        alt="Parfum Collection" class="w-full h-full object-cover opacity-80">
                </div>
                <div class="absolute -bottom-4 -left-4 bg-gold text-cream p-6 hidden md:block">
                    <p class="font-serif text-3xl font-light">7+</p>
                    <p class="text-xs tracking-widest uppercase opacity-80">Tahun Pengalaman</p>
                </div>
            </div>
        </div>

        <!-- VALUES -->
        <div class="border-t border-gold/20 pt-20">
            <p class="text-xs tracking-[0.5em] uppercase text-gold text-center mb-12">Nilai Kami</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-12 text-center">
                <div>
                    <div class="text-4xl mb-4">✦</div>
                    <h3 class="font-serif text-2xl font-light mb-3">Keaslian</h3>
                    <p class="text-muted text-sm leading-relaxed">Setiap produk dijamin 100% original dengan sertifikat keaslian dari distributor resmi internasional.</p>
                </div>
                <div>
                    <div class="text-4xl mb-4">◆</div>
                    <h3 class="font-serif text-2xl font-light mb-3">Keanggunan</h3>
                    <p class="text-muted text-sm leading-relaxed">Kami mengkurasi hanya parfum terbaik yang memenuhi standar kualitas dan estetika tertinggi.</p>
                </div>
                <div>
                    <div class="text-4xl mb-4">❋</div>
                    <h3 class="font-serif text-2xl font-light mb-3">Kepercayaan</h3>
                    <p class="text-muted text-sm leading-relaxed">Lebih dari 10.000 pelanggan setia mempercayai AMBA sebagai pilihan parfum mereka sejak 2018.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-dark text-cream py-20 px-4 text-center">
        <p class="text-xs tracking-[0.5em] uppercase text-gold mb-4">Mulai Perjalanan Aroma Kamu</p>
        <h2 class="font-serif text-4xl sm:text-5xl font-light mb-8">Temukan Parfum Impianmu</h2>
        <a href="catalog.php" class="inline-block bg-cream text-dark text-sm tracking-widest uppercase px-10 py-4 hover:bg-gold hover:text-cream transition-all duration-300">
            Jelajahi Katalog
        </a>
    </section>

    <footer class="bg-dark text-cream py-8 px-4 text-center border-t border-cream/10">
        <a href="index.php" class="font-serif text-2xl font-light tracking-[0.3em]">AMBA</a>
        <p class="text-cream/30 text-xs tracking-widest mt-3">© 2026 Maroon Company</p>
    </footer>

    <script src="assets/app.js"></script>
</body>
</html>

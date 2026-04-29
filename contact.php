<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak — AMBA Parfum</title>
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
                    <a href="about.php" class="text-sm tracking-widest uppercase text-muted hover:text-gold transition-colors">Tentang</a>
                    <a href="contact.php" class="text-sm tracking-widest uppercase text-gold font-medium">Kontak</a>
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
            <a href="about.php" class="text-sm tracking-widest uppercase text-muted">Tentang</a>
            <a href="contact.php" class="text-sm tracking-widest uppercase text-gold">Kontak</a>
            <a href="admin.php" class="text-sm tracking-widest uppercase bg-dark text-cream px-4 py-2 text-center">Admin</a>
        </div>
    </nav>

    <!-- HEADER -->
    <div class="pt-32 pb-16 px-4 text-center border-b border-gold/20">
        <p class="text-xs tracking-[0.5em] uppercase text-gold mb-4">Kami Siap Membantu</p>
        <h1 class="font-serif text-5xl sm:text-6xl font-light">Hubungi Kami</h1>
    </div>

    <section class="max-w-6xl mx-auto px-4 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            
            <!-- Info Kontak -->
            <div>
                <p class="text-xs tracking-widest uppercase text-gold mb-8">Informasi</p>
                
                <div class="space-y-8">
                    <div class="flex gap-4">
                        <div class="text-2xl mt-1">📍</div>
                        <div>
                            <p class="text-xs tracking-widest uppercase text-muted mb-1">Alamat</p>
                            <p class="font-serif text-xl font-light">Jl. Ciheleut No. 12</p>
                            <p class="text-muted text-sm">Bogor Kota, 10220</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="text-2xl mt-1">📧</div>
                        <div>
                            <p class="text-xs tracking-widest uppercase text-muted mb-1">Email</p>
                            <p class="font-serif text-xl font-light">hello@ambaperfume.id</p>
                            <p class="text-muted text-sm">Balasan dalam 1×24 jam</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="text-2xl mt-1">📱</div>
                        <div>
                            <p class="text-xs tracking-widest uppercase text-muted mb-1">WhatsApp</p>
                            <p class="font-serif text-xl font-light">+62 812-3456-7890</p>
                            <p class="text-muted text-sm">Senin–Sabtu, 09.00–18.00</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="text-2xl mt-1">🕐</div>
                        <div>
                            <p class="text-xs tracking-widest uppercase text-muted mb-1">Jam Operasional</p>
                            <p class="font-serif text-xl font-light">Senin – Sabtu</p>
                            <p class="text-muted text-sm">09.00 – 18.00 WIB</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gold/20 mt-10 pt-8">
                    <p class="text-xs tracking-widest uppercase text-gold mb-4">Ikuti Kami</p>
                    <div class="flex gap-4">
                        <a href="#" class="text-xs tracking-widest uppercase border border-dark px-4 py-2 hover:bg-dark hover:text-cream transition-colors">Instagram</a>
                        <a href="#" class="text-xs tracking-widest uppercase border border-dark px-4 py-2 hover:bg-dark hover:text-cream transition-colors">TikTok</a>
                    </div>
                </div>
            </div>

            <!-- Form Kontak -->
            <div>
                <p class="text-xs tracking-widest uppercase text-gold mb-8">Kirim Pesan</p>
                
                <div id="successMsg" class="hidden bg-gold/10 border border-gold/30 px-4 py-3 text-sm text-gold mb-6">
                    ✓ Pesan berhasil dikirim. Kami akan segera menghubungi kamu!
                </div>

                <div class="space-y-5">
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-muted mb-2">Nama Lengkap</label>
                        <input type="text" id="cName" class="w-full border border-gold/30 bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-gold transition-colors placeholder:text-muted/40" placeholder="Nama kamu">
                    </div>
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-muted mb-2">Email</label>
                        <input type="email" id="cEmail" class="w-full border border-gold/30 bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-gold transition-colors placeholder:text-muted/40" placeholder="email@kamu.com">
                    </div>
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-muted mb-2">Subjek</label>
                        <select id="cSubject" class="w-full border border-gold/30 bg-cream px-4 py-3 text-sm focus:outline-none focus:border-gold transition-colors text-dark">
                            <option value="">Pilih subjek...</option>
                            <option>Pertanyaan Produk</option>
                            <option>Pemesanan & Pengiriman</option>
                            <option>Keaslian Produk</option>
                            <option>Kerjasama / Partnership</option>
                            <option>Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs tracking-widest uppercase text-muted mb-2">Pesan</label>
                        <textarea id="cMessage" rows="5" class="w-full border border-gold/30 bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-gold transition-colors placeholder:text-muted/40 resize-none" placeholder="Tulis pesanmu di sini..."></textarea>
                    </div>
                    <button onclick="submitContact()" class="w-full bg-dark text-cream text-sm tracking-widest uppercase py-4 hover:bg-gold transition-colors duration-300">
                        Kirim Pesan
                    </button>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-cream py-8 px-4 text-center">
        <a href="index.php" class="font-serif text-2xl font-light tracking-[0.3em]">AMBA</a>
        <p class="text-cream/30 text-xs tracking-widest mt-3">© 2026 Maroon Company</p>
    </footer>

    <script src="assets/app.js"></script>
    <script>
        function submitContact() {
            const name = document.getElementById('cName').value;
            const email = document.getElementById('cEmail').value;
            const message = document.getElementById('cMessage').value;
            
            if (!name || !email || !message) {
                alert('Mohon isi semua field yang diperlukan.');
                return;
            }
            
            // Simulasi submit (tanpa backend email)
            document.getElementById('successMsg').classList.remove('hidden');
            document.getElementById('cName').value = '';
            document.getElementById('cEmail').value = '';
            document.getElementById('cSubject').value = '';
            document.getElementById('cMessage').value = '';
            
            setTimeout(() => {
                document.getElementById('successMsg').classList.add('hidden');
            }, 5000);
        }
    </script>
</body>
</html>

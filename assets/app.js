// assets/app.js

// ===== FORMAT RUPIAH =====
function formatRupiah(price) {
    return 'Rp ' + parseFloat(price).toLocaleString('id-ID');
}

// ===== RENDER PRODUCT CARD =====
function renderProductCard(p) {
    const imgUrl = p.image_url || 'https://images.unsplash.com/photo-1541643600914-78b084683702?w=400';
    const stockBadge = p.stock <= 0
        ? '<span class="text-xs text-red-500">Habis</span>'
        : p.stock <= 5
        ? `<span class="text-xs text-yellow-600">Sisa ${p.stock}</span>`
        : '';

    return `
        <div class="product-card" onclick="openProductDetail ? openProductDetail(${p.id}) : window.location.href='catalog.php'">
            <div class="product-img">
                <img src="${imgUrl}" alt="${p.name}" loading="lazy"
                    onerror="this.src='https://images.unsplash.com/photo-1541643600914-78b084683702?w=400'">
            </div>
            <div class="p-4">
                <div class="flex items-start justify-between mb-1">
                    <p class="text-xs tracking-widest uppercase text-gold">${p.brand}</p>
                    <span class="text-xs text-muted/60 tracking-wider">${p.volume}</span>
                </div>
                <h3 class="font-serif text-lg font-light text-dark mb-2">${p.name}</h3>
                <div class="flex items-center justify-between">
                    <p class="font-serif text-base text-dark">${formatRupiah(p.price)}</p>
                    ${stockBadge}
                </div>
                <div class="mt-3 flex items-center gap-2">
                    <span class="text-xs px-2 py-0.5 bg-dark/5 text-muted tracking-wider">${p.category}</span>
                </div>
            </div>
        </div>
    `;
}

// ===== MOBILE MENU =====
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    if (btn && menu) {
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    }
});

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — AMBA Parfum</title>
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
<body class="bg-gray-50 font-sans">

    <!-- TOP BAR -->
    <div class="bg-dark text-cream px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="index.php" class="font-serif text-xl tracking-[0.3em]">AMBA</a>
            <span class="text-cream/30">|</span>
            <span class="text-xs tracking-widest uppercase text-gold">Admin Panel</span>
        </div>
        <a href="index.php" class="text-xs tracking-widest uppercase text-cream/60 hover:text-cream transition-colors">← Ke Website</a>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="font-serif text-3xl font-light text-dark">Manajemen Produk</h1>
                <p class="text-muted text-sm mt-1">Tambah, edit, dan hapus produk parfum</p>
            </div>
            <button onclick="openAddModal()" 
                class="bg-dark text-cream text-xs tracking-widest uppercase px-6 py-3 hover:bg-gold transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Produk
            </button>
        </div>

        <!-- STATS -->
        <div id="statsBar" class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-4 border border-gray-100">
                <p class="text-xs uppercase tracking-wider text-muted mb-1">Total Produk</p>
                <p class="font-serif text-3xl font-light" id="statTotal">—</p>
            </div>
            <div class="bg-white p-4 border border-gray-100">
                <p class="text-xs uppercase tracking-wider text-muted mb-1">Produk Pria</p>
                <p class="font-serif text-3xl font-light" id="statPria">—</p>
            </div>
            <div class="bg-white p-4 border border-gray-100">
                <p class="text-xs uppercase tracking-wider text-muted mb-1">Produk Wanita</p>
                <p class="font-serif text-3xl font-light" id="statWanita">—</p>
            </div>
            <div class="bg-white p-4 border border-gray-100">
                <p class="text-xs uppercase tracking-wider text-muted mb-1">Produk Unisex</p>
                <p class="font-serif text-3xl font-light" id="statUnisex">—</p>
            </div>
        </div>

        <!-- SEARCH -->
        <div class="bg-white border border-gray-100 p-4 mb-6">
            <input type="text" id="adminSearch" placeholder="Cari produk..."
                class="w-full text-sm border border-gray-200 px-4 py-2 focus:outline-none focus:border-gold transition-colors">
        </div>

        <!-- TOAST -->
        <div id="toast" class="hidden fixed top-4 right-4 z-50 bg-dark text-cream px-6 py-3 text-sm shadow-lg transition-all">
            <span id="toastMsg"></span>
        </div>

        <!-- TABLE -->
        <div class="bg-white border border-gray-100 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-dark text-cream">
                    <tr>
                        <th class="text-left px-6 py-4 text-xs tracking-widest uppercase font-normal">Produk</th>
                        <th class="text-left px-4 py-4 text-xs tracking-widest uppercase font-normal hidden sm:table-cell">Brand</th>
                        <th class="text-left px-4 py-4 text-xs tracking-widest uppercase font-normal hidden md:table-cell">Kategori</th>
                        <th class="text-left px-4 py-4 text-xs tracking-widest uppercase font-normal">Harga</th>
                        <th class="text-left px-4 py-4 text-xs tracking-widest uppercase font-normal hidden lg:table-cell">Stok</th>
                        <th class="text-right px-6 py-4 text-xs tracking-widest uppercase font-normal">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productsTable">
                    <tr>
                        <td colspan="6" class="text-center py-12">
                            <div class="flex justify-center"><div class="loader"></div></div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ADD/EDIT MODAL -->
    <div id="formModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-dark/60 backdrop-blur-sm" onclick="closeFormModal()"></div>
        <div class="relative bg-white w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="bg-dark text-cream px-6 py-4 flex items-center justify-between">
                <h2 class="font-serif text-xl font-light" id="modalTitle">Tambah Produk</h2>
                <button onclick="closeFormModal()" class="hover:text-gold transition-colors">✕</button>
            </div>
            <form id="productForm" class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="hidden" id="productId">
                
                <div class="sm:col-span-2">
                    <label class="form-label">Nama Produk *</label>
                    <input type="text" id="fName" class="form-input" placeholder="Contoh: Bleu de Chanel" required>
                </div>
                <div>
                    <label class="form-label">Brand *</label>
                    <input type="text" id="fBrand" class="form-input" placeholder="Contoh: Chanel" required>
                </div>
                <div>
                    <label class="form-label">Kategori *</label>
                    <select id="fCategory" class="form-input" required>
                        <option value="Pria">Pria</option>
                        <option value="Wanita">Wanita</option>
                        <option value="Unisex">Unisex</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Harga (Rp) *</label>
                    <input type="number" id="fPrice" class="form-input" placeholder="1500000" min="0" required>
                </div>
                <div>
                    <label class="form-label">Stok *</label>
                    <input type="number" id="fStock" class="form-input" placeholder="10" min="0" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Volume *</label>
                    <input type="text" id="fVolume" class="form-input" placeholder="Contoh: 100ml" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Deskripsi</label>
                    <textarea id="fDescription" class="form-input" rows="3" placeholder="Deskripsi singkat parfum..."></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">URL Gambar</label>
                    <input type="text" id="fImageUrl" class="form-input" placeholder="https://...">
                </div>
                <div>
                    <label class="form-label">Top Notes</label>
                    <input type="text" id="fTopNotes" class="form-input" placeholder="Contoh: Bergamot, Lemon">
                </div>
                <div>
                    <label class="form-label">Middle Notes</label>
                    <input type="text" id="fMiddleNotes" class="form-input" placeholder="Contoh: Rose, Jasmine">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Base Notes</label>
                    <input type="text" id="fBaseNotes" class="form-input" placeholder="Contoh: Sandalwood, Musk">
                </div>
                
                <div class="sm:col-span-2 flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-dark text-cream text-xs tracking-widest uppercase py-3 hover:bg-gold transition-colors">
                        Simpan
                    </button>
                    <button type="button" onclick="closeFormModal()" class="flex-1 border border-dark text-dark text-xs tracking-widest uppercase py-3 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- DELETE CONFIRM MODAL -->
    <div id="deleteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-dark/60 backdrop-blur-sm" onclick="closeDeleteModal()"></div>
        <div class="relative bg-white p-8 max-w-sm w-full text-center shadow-2xl">
            <div class="text-4xl mb-4">🗑️</div>
            <h3 class="font-serif text-2xl font-light mb-2">Hapus Produk?</h3>
            <p class="text-muted text-sm mb-6">Produk <strong id="deleteProductName"></strong> akan dihapus permanen.</p>
            <div class="flex gap-3">
                <button onclick="confirmDelete()" class="flex-1 bg-red-600 text-white text-xs tracking-widest uppercase py-3 hover:bg-red-700 transition-colors">Hapus</button>
                <button onclick="closeDeleteModal()" class="flex-1 border border-dark text-dark text-xs tracking-widest uppercase py-3 hover:bg-gray-50 transition-colors">Batal</button>
            </div>
        </div>
    </div>

    <style>
        .form-label { display: block; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; color: #6B6259; margin-bottom: 0.4rem; }
        .form-input { width: 100%; border: 1px solid #e5e7eb; padding: 0.6rem 0.8rem; font-size: 0.875rem; font-family: 'DM Sans'; outline: none; transition: border-color 0.2s; }
        .form-input:focus { border-color: #B8973B; }
    </style>

    <script src="assets/app.js"></script>
    <script>
        let deleteId = null;
        let searchTimeout;
        let allProducts = [];

        async function loadProducts(search = '') {
            const tbody = document.getElementById('productsTable');
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-12"><div class="flex justify-center"><div class="loader"></div></div></td></tr>';
            
            try {
                const url = `api/products.php?search=${encodeURIComponent(search)}`;
                const res = await fetch(url);
                const data = await res.json();
                
                allProducts = data.data || [];
                updateStats(allProducts);
                
                if (!data.success || allProducts.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center py-12 text-muted">Belum ada produk</td></tr>';
                    return;
                }
                
                tbody.innerHTML = allProducts.map(p => `
                    <tr class="border-t border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="${p.image_url || 'https://images.unsplash.com/photo-1541643600914-78b084683702?w=100'}" 
                                    class="w-10 h-10 object-cover flex-shrink-0" 
                                    onerror="this.src='https://images.unsplash.com/photo-1541643600914-78b084683702?w=100'">
                                <div>
                                    <p class="font-medium text-dark">${p.name}</p>
                                    <p class="text-xs text-muted">${p.volume}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-muted hidden sm:table-cell">${p.brand}</td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            <span class="text-xs tracking-wider uppercase px-2 py-1 ${
                                p.category === 'Pria' ? 'bg-blue-50 text-blue-700' : 
                                p.category === 'Wanita' ? 'bg-pink-50 text-pink-700' : 
                                'bg-purple-50 text-purple-700'
                            }">${p.category}</span>
                        </td>
                        <td class="px-4 py-4 font-medium">${formatRupiah(p.price)}</td>
                        <td class="px-4 py-4 hidden lg:table-cell">
                            <span class="${p.stock > 5 ? 'text-green-600' : p.stock > 0 ? 'text-yellow-600' : 'text-red-500'}">${p.stock}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button onclick="editProduct(${p.id})" class="text-xs tracking-widest uppercase px-3 py-2 border border-dark hover:bg-dark hover:text-cream transition-colors">Edit</button>
                                <button onclick="openDeleteModal(${p.id}, '${p.name.replace(/'/g, "\\'")}')" class="text-xs tracking-widest uppercase px-3 py-2 border border-red-300 text-red-500 hover:bg-red-500 hover:text-white transition-colors">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } catch(e) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center py-12 text-red-500">Gagal memuat data</td></tr>';
            }
        }

        function updateStats(products) {
            document.getElementById('statTotal').textContent = products.length;
            document.getElementById('statPria').textContent = products.filter(p => p.category === 'Pria').length;
            document.getElementById('statWanita').textContent = products.filter(p => p.category === 'Wanita').length;
            document.getElementById('statUnisex').textContent = products.filter(p => p.category === 'Unisex').length;
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Produk';
            document.getElementById('productId').value = '';
            document.getElementById('productForm').reset();
            document.getElementById('formModal').classList.remove('hidden');
        }

        async function editProduct(id) {
            document.getElementById('modalTitle').textContent = 'Edit Produk';
            document.getElementById('formModal').classList.remove('hidden');
            
            try {
                const res = await fetch(`api/products.php?id=${id}`);
                const data = await res.json();
                if (data.success) {
                    const p = data.data;
                    document.getElementById('productId').value = p.id;
                    document.getElementById('fName').value = p.name;
                    document.getElementById('fBrand').value = p.brand;
                    document.getElementById('fCategory').value = p.category;
                    document.getElementById('fPrice').value = p.price;
                    document.getElementById('fStock').value = p.stock;
                    document.getElementById('fVolume').value = p.volume;
                    document.getElementById('fDescription').value = p.description || '';
                    document.getElementById('fImageUrl').value = p.image_url || '';
                    document.getElementById('fTopNotes').value = p.top_notes || '';
                    document.getElementById('fMiddleNotes').value = p.middle_notes || '';
                    document.getElementById('fBaseNotes').value = p.base_notes || '';
                }
            } catch(e) {
                showToast('Gagal memuat data produk', true);
            }
        }

    document.getElementById('productForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('productId').value;
    const isEdit = !!id;
    
    const payload = {
        name: document.getElementById('fName').value,
        brand: document.getElementById('fBrand').value,
        category: document.getElementById('fCategory').value,
        price: document.getElementById('fPrice').value,
        stock: document.getElementById('fStock').value,
        volume: document.getElementById('fVolume').value,
        description: document.getElementById('fDescription').value,
        image_url: document.getElementById('fImageUrl').value,
        top_notes: document.getElementById('fTopNotes').value,
        middle_notes: document.getElementById('fMiddleNotes').value,
        base_notes: document.getElementById('fBaseNotes').value,
    };
    if (isEdit) payload.id = id;
    
    console.log('Payload:', payload); // debug
    
    try {
        const res = await fetch('api/products.php', {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        
        console.log('Status:', res.status); // debug
        const text = await res.text();
        console.log('Response:', text); // debug
        
        const data = JSON.parse(text);
        if (data.success) {
            closeFormModal();
            showToast(data.message);
            loadProducts();
        } else {
            alert('Error: ' + data.message);
        }
    } catch(e) {
        alert('Fetch error: ' + e.message);
        console.error(e);
    }
});

        function openDeleteModal(id, name) {
            deleteId = id;
            document.getElementById('deleteProductName').textContent = name;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        async function confirmDelete() {
            if (!deleteId) return;
            try {
                const res = await fetch(`api/products.php?id=${deleteId}`, { method: 'DELETE' });
                const data = await res.json();
                closeDeleteModal();
                if (data.success) {
                    showToast(data.message);
                    loadProducts();
                } else {
                    showToast(data.message, true);
                }
            } catch(e) {
                showToast('Gagal menghapus produk', true);
            }
        }

        function closeFormModal() { document.getElementById('formModal').classList.add('hidden'); }
        function closeDeleteModal() { document.getElementById('deleteModal').classList.add('hidden'); deleteId = null; }

        function showToast(msg, isError = false) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMsg').textContent = msg;
            toast.className = `fixed top-4 right-4 z-50 px-6 py-3 text-sm shadow-lg ${isError ? 'bg-red-600' : 'bg-dark'} text-cream`;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3000);
        }

        document.getElementById('adminSearch').addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => loadProducts(e.target.value), 400);
        });

        loadProducts();
    </script>
</body>
</html>

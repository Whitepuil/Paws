<!DOCTYPE html>
<html class="light" lang="vi">
<head>
<?php include __DIR__ . '/../includes/partials/favicon.php'; ?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Quản lý Sản phẩm | Paws &amp; Petals Admin</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = { darkMode: "class", theme: { extend: {
            "colors": {
                "surface-variant": "#e9e1dc","on-error-container": "#93000a","on-error": "#ffffff",
                "on-tertiary-container": "#fdfaf3","surface-container-highest": "#e9e1dc","secondary-fixed-dim": "#d3c4b1",
                "primary-fixed": "#ffdbcd","outline": "#87736b","tertiary-fixed-dim": "#c9c6c0","tertiary": "#5c5b56",
                "on-tertiary-fixed-variant": "#474742","on-primary": "#ffffff","inverse-on-surface": "#f8efea",
                "background": "#fff8f5","primary-fixed-dim": "#ffb596","on-surface": "#1e1b18",
                "on-primary-fixed-variant": "#77320f","on-surface-variant": "#54433c","surface-container-lowest": "#ffffff",
                "on-tertiary": "#ffffff","inverse-surface": "#34302c","surface-container": "#f5ece7",
                "surface-container-low": "#fbf2ed","secondary": "#675d4d","primary": "#904521",
                "on-secondary-fixed": "#221a0e","on-background": "#1e1b18","secondary-container": "#f0e0cc",
                "secondary-fixed": "#f0e0cc","surface-bright": "#fff8f5","on-secondary-container": "#6e6353",
                "primary-container": "#af5d37","surface-dim": "#e1d8d4","surface-tint": "#954925",
                "tertiary-fixed": "#e5e2db","error": "#ba1a1a","on-primary-fixed": "#360f00",
                "on-primary-container": "#fff9f8","on-secondary": "#ffffff","outline-variant": "#dac1b8",
                "inverse-primary": "#ffb596","surface-container-high": "#efe6e2","error-container": "#ffdad6",
                "surface": "#fff8f5","on-secondary-fixed-variant": "#4f4537","on-tertiary-fixed": "#1c1c18",
                "tertiary-container": "#74736e","admin-blue": "#2563eb","admin-blue-dark": "#1d4ed8"
            },
            "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","2xl": "1rem","full": "9999px"},
            "spacing": {"gutter": "24px","container-max": "1280px","unit": "8px","margin-mobile": "16px","margin-desktop": "40px"}
      }}}
    </script>
<style>
        body { font-family: 'Be Vietnam Pro', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .sidebar-link.active, .nav-item-active { background-color: #2563eb; color: white; }
        .sidebar-link:not(.active):hover { background-color: rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="bg-gray-50 flex min-h-screen">

<?php $activeMenu = 'products'; include __DIR__ . '/partials/sidebar.php'; ?>

<main class="flex-1 flex flex-col">
<header class="h-16 bg-white shadow-sm flex items-center justify-between px-8 sticky top-0 z-40">
<h2 class="font-headline-md text-headline-md text-gray-900">Danh sách Sản phẩm</h2>
<div class="flex items-center gap-4">
<div class="h-8 w-[1px] bg-gray-200 mx-2"></div>
<div class="flex items-center gap-3">
<p class="text-xs font-semibold text-gray-900 js-admin-username">Admin</p>
</div>
</div>
</header>

<div class="p-8 max-w-container-max mx-auto w-full">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
<div>
<h1 class="font-headline-lg text-headline-lg text-gray-900">Danh sách Sản phẩm</h1>
<p class="font-body-md text-body-md text-gray-500">Quản lý thông tin và tồn kho một cách dễ dàng.</p>
</div>
<div class="flex items-center gap-3">
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
<input id="search-input" class="pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-admin-blue focus:border-transparent outline-none transition-all w-64" placeholder="Tìm kiếm sản phẩm..." type="text">
</div>
<button class="bg-admin-blue hover:bg-admin-blue-dark text-white font-label-md text-label-md px-6 py-2.5 rounded-xl flex items-center gap-2 transition-all shadow-md active:scale-95" onclick="openCreateModal()">
<span class="material-symbols-outlined text-lg">add</span>
    Thêm sản phẩm mới
</button>
</div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
<table class="w-full text-left">
<thead>
<tr class="bg-gray-50 border-b border-gray-100">
<th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Hình ảnh</th>
<th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tên sản phẩm</th>
<th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Danh mục</th>
<th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Giá bán</th>
<th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
<th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
</tr>
</thead>
<tbody class="divide-y divide-gray-50" id="products-table-body">
<tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">Đang tải...</td></tr>
</tbody>
</table>
</div>
</div>
</main>

<!-- Product Modal -->
<div class="fixed inset-0 z-[60] hidden" id="product-modal">
<div class="absolute inset-0 bg-black/40 backdrop-blur-[2px]" onclick="toggleModal()"></div>
<div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl px-4 max-h-[90vh] overflow-y-auto">
<div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
<div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
<h3 class="font-headline-md text-headline-md text-gray-900" id="modal-title">Thêm sản phẩm mới</h3>
<button class="text-gray-400 hover:text-gray-600 transition-colors" onclick="toggleModal()" type="button">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<form class="p-8 space-y-6" id="product-form">
<input type="hidden" id="product-id">
<div class="grid grid-cols-2 gap-6">
<div class="col-span-2 md:col-span-1 space-y-2">
<label class="block text-xs font-semibold text-gray-700">Tên sản phẩm</label>
<input id="field-name" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-admin-blue focus:border-transparent outline-none transition-all text-sm" placeholder="Ví dụ: Royal Canin 2kg" type="text" required>
</div>
<div class="col-span-2 md:col-span-1 space-y-2">
<label class="block text-xs font-semibold text-gray-700">Danh mục</label>
<select id="field-category" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-admin-blue focus:border-transparent outline-none transition-all text-sm appearance-none cursor-pointer">
<option>Thức ăn</option>
<option>Thức ăn khô</option>
<option>Phụ kiện</option>
<option>Vệ sinh</option>
<option>Đồ dùng điện</option>
<option>Đồ chơi</option>
<option>Nội thất</option>
</select>
</div>
<div class="col-span-2 md:col-span-1 space-y-2">
<label class="block text-xs font-semibold text-gray-700">Giá bán (VNĐ)</label>
<input id="field-price" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-admin-blue focus:border-transparent outline-none transition-all text-sm" placeholder="0" type="number" min="0" required>
</div>
<div class="col-span-2 md:col-span-1 space-y-2">
<label class="block text-xs font-semibold text-gray-700">Số lượng trong kho</label>
<input id="field-stock" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-admin-blue focus:border-transparent outline-none transition-all text-sm" placeholder="0" type="number" min="0" required>
</div>
<div class="col-span-2 space-y-2">
<label class="block text-xs font-semibold text-gray-700">Mô tả sản phẩm</label>
<textarea id="field-description" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-admin-blue focus:border-transparent outline-none transition-all text-sm" placeholder="Nhập mô tả chi tiết..." rows="3"></textarea>
</div>
<div class="col-span-2 space-y-2">
<label class="block text-xs font-semibold text-gray-700">Hình ảnh sản phẩm</label>
<div id="image-preview-wrap" class="mb-3 hidden">
<img id="image-preview" class="w-24 h-24 object-cover rounded-xl border border-gray-200">
</div>
<div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-admin-blue/50 transition-colors cursor-pointer group" onclick="document.getElementById('field-image-file').click()">
<span class="material-symbols-outlined text-4xl text-gray-300 group-hover:text-admin-blue mb-2 block">cloud_upload</span>
<p class="text-xs text-gray-500">Bấm để <span class="text-admin-blue font-semibold">chọn file</span> tải lên</p>
<p class="text-[10px] text-gray-400 mt-1">Hỗ trợ JPG, PNG (Tối đa 2MB)</p>
</div>
<input type="file" id="field-image-file" accept="image/*" class="hidden" onchange="handleImageUpload(event)">
<input type="hidden" id="field-imageUrl">
</div>
</div>
<p class="error-text text-error text-sm" id="form-error" style="display:none;"></p>
<div class="flex items-center justify-end gap-3 pt-4">
<button class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-all" onclick="toggleModal()" type="button">Hủy</button>
<button class="px-6 py-2.5 bg-admin-blue hover:bg-admin-blue-dark text-white rounded-xl text-sm font-semibold transition-all shadow-md active:scale-95" type="submit" id="submit-btn">Lưu sản phẩm</button>
</div>
</form>
</div>
</div>
</div>

<!-- Delete Confirm Modal -->
<div class="fixed inset-0 z-[70] hidden" id="delete-modal">
<div class="absolute inset-0 bg-black/40" onclick="closeDeleteModal()"></div>
<div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-sm px-4">
<div class="bg-white rounded-2xl shadow-2xl p-8 text-center">
<span class="material-symbols-outlined text-5xl text-red-500 mb-4">warning</span>
<h3 class="font-bold text-lg text-gray-900 mb-2">Xác nhận xóa</h3>
<p class="text-gray-500 text-sm mb-6">Bạn có chắc chắn muốn xóa sản phẩm này? Hành động này không thể hoàn tác.</p>
<div class="flex gap-3">
<button onclick="closeDeleteModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50">Hủy</button>
<button onclick="confirmDelete()" class="flex-1 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700">Xóa</button>
</div>
</div>
</div>
</div>

<script src="/assets/js/app.js"></script>
<script src="/assets/js/admin.js"></script>
<script>
    let allProducts = [];
    let pendingDeleteId = null;

    function toggleModal() {
        const modal = document.getElementById('product-modal');
        modal.classList.toggle('hidden');
        document.body.style.overflow = modal.classList.contains('hidden') ? '' : 'hidden';
        if (modal.classList.contains('hidden')) {
            document.getElementById('product-form').reset();
            document.getElementById('product-id').value = '';
            document.getElementById('field-imageUrl').value = '';
            document.getElementById('image-preview-wrap').classList.add('hidden');
            document.getElementById('form-error').style.display = 'none';
        }
    }

    function openCreateModal() {
        document.getElementById('modal-title').textContent = 'Thêm sản phẩm mới';
        document.getElementById('submit-btn').textContent = 'Lưu sản phẩm';
        toggleModal();
    }

    function openEditModal(productId) {
        const p = allProducts.find(x => x.productId === productId);
        if (!p) return;

        document.getElementById('modal-title').textContent = 'Sửa sản phẩm';
        document.getElementById('submit-btn').textContent = 'Cập nhật';
        document.getElementById('product-id').value = p.productId;
        document.getElementById('field-name').value = p.name;
        document.getElementById('field-category').value = p.category;
        document.getElementById('field-price').value = p.price;
        document.getElementById('field-stock').value = p.stockQuantity;
        document.getElementById('field-description').value = p.description || '';
        document.getElementById('field-imageUrl').value = p.imageUrl || '';

        if (p.imageUrl) {
            document.getElementById('image-preview').src = p.imageUrl;
            document.getElementById('image-preview-wrap').classList.remove('hidden');
        }

        document.getElementById('product-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    async function handleImageUpload(e) {
        const file = e.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('image', file);

        const token = Auth.getToken();
        const res = await fetch('/api/admin/upload-image', {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${token}` },
            body: formData,
        });
        const data = await res.json();

        if (!data.success) {
            showToast(data.message || 'Tải ảnh lên thất bại.', 'error');
            return;
        }

        document.getElementById('field-imageUrl').value = data.data.imageUrl;
        document.getElementById('image-preview').src = data.data.imageUrl;
        document.getElementById('image-preview-wrap').classList.remove('hidden');
        showToast('Tải ảnh lên thành công!');
    }

    function renderProductsTable(products) {
        const tbody = document.getElementById('products-table-body');

        if (products.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">Không có sản phẩm nào.</td></tr>';
            return;
        }

        tbody.innerHTML = products.map(p => {
            let statusHtml;
            if (p.stockQuantity <= 0) {
                statusHtml = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Hết hàng</span>`;
            } else if (p.stockQuantity <= 5) {
                statusHtml = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Sắp hết (${p.stockQuantity})</span>`;
            } else {
                statusHtml = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Còn hàng (${p.stockQuantity})</span>`;
            }

            return `
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4">
                    <img alt="${p.name}" class="w-12 h-12 rounded-lg object-cover bg-gray-100" src="${p.imageUrl || 'https://placehold.co/100x100?text=No+Image'}">
                </td>
                <td class="px-6 py-4">
                    <p class="text-sm font-semibold text-gray-900">${p.name}</p>
                    <p class="text-xs text-gray-400">ID: ${p.productId}</p>
                </td>
                <td class="px-6 py-4"><span class="text-xs text-gray-600 bg-gray-100 px-2 py-1 rounded-md">${p.category || '—'}</span></td>
                <td class="px-6 py-4"><p class="text-sm font-medium text-gray-900">${formatCurrency(p.price)}</p></td>
                <td class="px-6 py-4">${statusHtml}</td>
                <td class="px-6 py-4 text-right space-x-2">
                    <button onclick="openEditModal(${p.productId})" class="p-2 text-gray-400 hover:text-admin-blue transition-colors rounded-lg hover:bg-admin-blue/5">
                        <span class="material-symbols-outlined text-lg">edit</span>
                    </button>
                    <button onclick="openDeleteModal(${p.productId})" class="p-2 text-gray-400 hover:text-red-600 transition-colors rounded-lg hover:bg-red-50">
                        <span class="material-symbols-outlined text-lg">delete</span>
                    </button>
                </td>
            </tr>`;
        }).join('');
    }

    async function loadProducts(search = '') {
        const query = search ? `?search=${encodeURIComponent(search)}` : '';
        const res = await apiRequest(`/products${query}`);
        if (!res.success) {
            showToast(res.message || 'Không thể tải danh sách sản phẩm.', 'error');
            return;
        }
        allProducts = res.data;
        renderProductsTable(allProducts);
    }

    document.getElementById('search-input').addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();
        renderProductsTable(allProducts.filter(p => p.name.toLowerCase().includes(term)));
    });

    document.getElementById('product-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errorEl = document.getElementById('form-error');
        errorEl.style.display = 'none';

        const productId = document.getElementById('product-id').value;
        const payload = {
            name: document.getElementById('field-name').value.trim(),
            category: document.getElementById('field-category').value,
            price: parseFloat(document.getElementById('field-price').value),
            stockQuantity: parseInt(document.getElementById('field-stock').value, 10),
            description: document.getElementById('field-description').value.trim(),
            imageUrl: document.getElementById('field-imageUrl').value || null,
        };

        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.textContent = 'Đang lưu...';

        const res = productId
            ? await apiRequest(`/products/${productId}`, { method: 'PUT', body: JSON.stringify(payload) })
            : await apiRequest('/products', { method: 'POST', body: JSON.stringify(payload) });

        btn.disabled = false;
        btn.textContent = productId ? 'Cập nhật' : 'Lưu sản phẩm';

        if (!res.success) {
            errorEl.textContent = res.message || 'Có lỗi xảy ra.';
            errorEl.style.display = 'block';
            return;
        }

        showToast(productId ? 'Cập nhật sản phẩm thành công' : 'Thêm sản phẩm thành công');
        toggleModal();
        loadProducts();
    });

    function openDeleteModal(productId) {
        pendingDeleteId = productId;
        document.getElementById('delete-modal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        pendingDeleteId = null;
        document.getElementById('delete-modal').classList.add('hidden');
    }

    async function confirmDelete() {
        if (!pendingDeleteId) return;

        const res = await apiRequest(`/products/${pendingDeleteId}`, { method: 'DELETE' });
        closeDeleteModal();

        if (!res.success) {
            showToast(res.message || 'Xóa thất bại.', 'error');
            return;
        }

        showToast('Đã xóa sản phẩm.');
        loadProducts();
    }

    loadProducts();
</script>
</body>
</html>

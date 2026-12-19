@extends('templates.layoutApp')

@section('title', 'Order | ZieMarket')

@push('style')
    <style>
        .pos-product-card {
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .pos-product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.08);
        }
        .pos-product-grid {
            max-height: 620px;
            overflow-y: auto;
        }
    </style>
@endpush

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Order</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item">Transactions</li>
                        <li class="breadcrumb-item active" aria-current="page">Order</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @include('templates.alerts')

        <div class="row g-3">
            <!-- Left: Product Picker -->
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-7">
                                <input type="search" id="productSearch" class="form-control form-control-sm"
                                    placeholder="Cari nama produk…" autocomplete="off" />
                            </div>
                            <div class="col-md-5">
                                <select id="categoryFilter" class="form-select form-select-sm">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pos-product-grid">
                        <div id="productGrid" class="row g-2">
                            <div class="col-12 text-center text-body-secondary py-5">
                                Memuat daftar produk…
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Cart & Payment -->
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h3 class="card-title mb-0">
                            <i class="bi bi-cart3 me-1" aria-hidden="true"></i>
                            Keranjang Order
                        </h3>
                        <button type="button" id="clearCartBtn" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash me-1" aria-hidden="true"></i>
                            Kosongkan
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="orderMember" class="form-label small fw-semibold mb-1">Member (Opsional)</label>
                            <select id="orderMember" class="form-select form-select-sm">
                                <option value="">Walk-in / Umum</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}">
                                        {{ $member->member_code }} - {{ $member->name }} ({{ $member->points }} pts)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="table-responsive mb-3" style="max-height: 240px; overflow-y: auto;">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Produk</th>
                                        <th style="width: 118px;" class="text-center">Qty</th>
                                        <th class="text-end">Subtotal</th>
                                        <th style="width: 34px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="cartBody">
                                    <tr>
                                        <td colspan="4" class="text-center text-body-secondary py-4 small">
                                            Belum ada produk di keranjang.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-body-secondary">Subtotal</span>
                                <span class="fw-semibold" id="summarySubtotal">Rp 0</span>
                            </div>

                            <div class="row g-2 align-items-center mb-2">
                                <div class="col-5">
                                    <label for="orderDiscount" class="form-label small mb-0">Diskon (Rp)</label>
                                </div>
                                <div class="col-7">
                                    <input type="number" id="orderDiscount" class="form-control form-control-sm text-end"
                                        min="0" value="0" />
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center py-2 px-3 bg-body-secondary rounded mb-3">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold fs-5 text-primary" id="summaryTotal">Rp 0</span>
                            </div>

                            <div class="mb-2">
                                <label for="paymentMethod" class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
                                <select id="paymentMethod" class="form-select form-select-sm">
                                    <option value="Cash">Cash</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="Transfer">Transfer</option>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label for="paidAmount" class="form-label small fw-semibold mb-1">Nominal Bayar (Rp)</label>
                                <input type="number" id="paidAmount" class="form-control form-control-sm text-end"
                                    min="0" value="0" />
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 quick-pay" data-mode="exact">Uang Pas</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 quick-pay" data-amount="50000">50rb</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 quick-pay" data-amount="100000">100rb</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 quick-pay" data-amount="200000">200rb</button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-body-secondary">Kembalian</span>
                                <span class="fw-semibold text-success" id="summaryChange">Rp 0</span>
                            </div>

                            <div class="mb-3">
                                <label for="orderNotes" class="form-label small mb-1">Catatan (Opsional)</label>
                                <textarea id="orderNotes" class="form-control form-control-sm" rows="2" placeholder="Catatan order…"></textarea>
                            </div>

                            <button type="button" id="submitOrderBtn" class="btn btn-primary w-100" disabled>
                                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>
                                Proses Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('transactions.receipt-modal')
@endsection

@push('script')
    @include('templates.crud-helpers')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productsApiUrl = @json(route('orders.products.api'));
            const storeOrderUrl = @json(route('orders.store'));

            let products = [];
            let cart = [];

            const productGrid = document.getElementById('productGrid');
            const productSearch = document.getElementById('productSearch');
            const categoryFilter = document.getElementById('categoryFilter');
            const cartBody = document.getElementById('cartBody');
            const discountInput = document.getElementById('orderDiscount');
            const paidInput = document.getElementById('paidAmount');
            const paymentMethod = document.getElementById('paymentMethod');
            const memberSelect = document.getElementById('orderMember');
            const notesInput = document.getElementById('orderNotes');
            const submitBtn = document.getElementById('submitOrderBtn');

            MasterData.bindPrintReceipt();

            async function loadProducts() {
                try {
                    const response = await fetch(productsApiUrl, { headers: { 'Accept': 'application/json' } });
                    products = await response.json();
                    renderProducts();
                } catch {
                    productGrid.innerHTML = '<div class="col-12 text-center text-danger py-4">Gagal memuat data produk.</div>';
                }
            }

            function renderProducts() {
                const keyword = productSearch.value.trim().toLowerCase();
                const categoryId = categoryFilter.value;

                const filtered = products.filter((p) => {
                    const matchesName = !keyword || String(p.name).toLowerCase().includes(keyword);
                    const matchesCat = !categoryId || String(p.category_id) === categoryId;
                    return matchesName && matchesCat;
                });

                if (filtered.length === 0) {
                    productGrid.innerHTML = '<div class="col-12 text-center text-body-secondary py-5">Produk tidak ditemukan.</div>';
                    return;
                }

                productGrid.innerHTML = filtered.map((product) => {
                    const inCart = cart.find((item) => item.product_id === product.id)?.quantity || 0;
                    const remaining = product.stock - inCart;
                    const outOfStock = remaining <= 0;
                    const stockColor = product.stock === 0 ? 'danger' : (product.stock < 10 ? 'warning' : 'success');
                    const imgHtml = product.image_url
                        ? `<img src="${MasterData.escapeHtml(product.image_url)}" alt="${MasterData.escapeHtml(product.name)}" class="rounded mb-2 w-100" style="height: 90px; object-fit: cover;" />`
                        : `<div class="rounded mb-2 bg-body-secondary d-flex align-items-center justify-content-center text-body-secondary" style="height: 90px;"><i class="bi bi-image fs-3"></i></div>`;

                    return `
                        <div class="col-sm-6 col-md-4">
                            <div class="card pos-product-card h-100 border">
                                <div class="card-body p-2 d-flex flex-column">
                                    ${imgHtml}
                                    <div class="fw-semibold small text-truncate" title="${MasterData.escapeHtml(product.name)}">${MasterData.escapeHtml(product.name)}</div>
                                    <div class="mb-1">
                                        <span class="badge text-bg-light border small">${MasterData.escapeHtml(product.category_name)}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-1 mb-2">
                                        <span class="fw-bold text-primary small">${MasterData.formatRupiah(product.price)}</span>
                                        <span class="badge text-bg-${stockColor}">${product.stock}</span>
                                    </div>
                                    <button type="button" class="btn btn-sm ${outOfStock ? 'btn-secondary' : 'btn-primary'} w-100 btn-add-cart"
                                        data-id="${product.id}" ${outOfStock ? 'disabled' : ''}>
                                        <i class="bi ${outOfStock ? 'bi-x-circle' : 'bi-plus-lg'} me-1"></i>
                                        ${outOfStock ? 'Stok Habis' : 'Tambah'}
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            function getTotals() {
                const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const discount = Math.max(0, Number(discountInput.value || 0));
                const total = Math.max(0, subtotal - discount);
                const paid = Math.max(0, Number(paidInput.value || 0));
                const change = Math.max(0, paid - total);
                return { subtotal, discount, total, paid, change };
            }

            function renderCart() {
                if (cart.length === 0) {
                    cartBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center text-body-secondary py-4 small">
                                Belum ada produk di keranjang.
                            </td>
                        </tr>
                    `;
                } else {
                    cartBody.innerHTML = cart.map((item) => `
                        <tr>
                            <td>
                                <div class="small fw-semibold">${MasterData.escapeHtml(item.name)}</div>
                                <small class="text-body-secondary">${MasterData.formatRupiah(item.price)}</small>
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <button type="button" class="btn btn-outline-secondary btn-qty-dec" data-id="${item.product_id}">-</button>
                                    <input type="number" class="form-control text-center input-qty" data-id="${item.product_id}"
                                        min="1" max="${item.stock}" value="${item.quantity}" />
                                    <button type="button" class="btn btn-outline-secondary btn-qty-inc" data-id="${item.product_id}">+</button>
                                </div>
                            </td>
                            <td class="text-end small fw-semibold">${MasterData.formatRupiah(item.price * item.quantity)}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-item" data-id="${item.product_id}" aria-label="Hapus">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </td>
                        </tr>
                    `).join('');
                }

                updateSummary();
                renderProducts();
            }

            function updateSummary() {
                const { subtotal, discount, total, paid, change } = getTotals();
                document.getElementById('summarySubtotal').textContent = MasterData.formatRupiah(subtotal);
                document.getElementById('summaryTotal').textContent = MasterData.formatRupiah(total);

                const changeEl = document.getElementById('summaryChange');
                if (paid < total && cart.length > 0) {
                    changeEl.textContent = 'Kurang ' + MasterData.formatRupiah(total - paid);
                    changeEl.classList.remove('text-success');
                    changeEl.classList.add('text-danger');
                } else {
                    changeEl.textContent = MasterData.formatRupiah(change);
                    changeEl.classList.remove('text-danger');
                    changeEl.classList.add('text-success');
                }

                submitBtn.disabled = cart.length === 0 || discount > subtotal || paid < total;
            }

            function addToCart(productId) {
                const product = products.find((p) => p.id === productId);
                if (!product || product.stock <= 0) {
                    return;
                }

                const existing = cart.find((item) => item.product_id === productId);
                if (existing) {
                    if (existing.quantity >= product.stock) {
                        MasterData.showAlert('warning', `Stok "${product.name}" maksimal ${product.stock}.`);
                        return;
                    }
                    existing.quantity += 1;
                } else {
                    cart.push({
                        product_id: product.id,
                        name: product.name,
                        price: product.price,
                        stock: product.stock,
                        quantity: 1,
                    });
                }

                if (paymentMethod.value !== 'Cash') {
                    const { total } = getTotals();
                    paidInput.value = total;
                }

                renderCart();
            }

            productGrid.addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-add-cart');
                if (btn) {
                    addToCart(Number(btn.dataset.id));
                }
            });

            cartBody.addEventListener('click', (e) => {
                const decBtn = e.target.closest('.btn-qty-dec');
                const incBtn = e.target.closest('.btn-qty-inc');
                const removeBtn = e.target.closest('.btn-remove-item');

                if (decBtn) {
                    const id = Number(decBtn.dataset.id);
                    const item = cart.find((i) => i.product_id === id);
                    if (item) {
                        item.quantity -= 1;
                        if (item.quantity <= 0) {
                            cart = cart.filter((i) => i.product_id !== id);
                        }
                        renderCart();
                    }
                }

                if (incBtn) {
                    const id = Number(incBtn.dataset.id);
                    const item = cart.find((i) => i.product_id === id);
                    if (item && item.quantity < item.stock) {
                        item.quantity += 1;
                        renderCart();
                    }
                }

                if (removeBtn) {
                    const id = Number(removeBtn.dataset.id);
                    cart = cart.filter((i) => i.product_id !== id);
                    renderCart();
                }
            });

            cartBody.addEventListener('change', (e) => {
                const input = e.target.closest('.input-qty');
                if (!input) {
                    return;
                }
                const id = Number(input.dataset.id);
                const item = cart.find((i) => i.product_id === id);
                if (!item) {
                    return;
                }
                const nextQty = Math.min(item.stock, Math.max(1, Number(input.value || 1)));
                item.quantity = nextQty;
                renderCart();
            });

            productSearch.addEventListener('input', renderProducts);
            categoryFilter.addEventListener('change', renderProducts);
            discountInput.addEventListener('input', updateSummary);
            paidInput.addEventListener('input', updateSummary);
            paymentMethod.addEventListener('change', () => {
                if (paymentMethod.value !== 'Cash') {
                    paidInput.value = getTotals().total;
                    updateSummary();
                }
            });

            document.querySelectorAll('.quick-pay').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.dataset.mode === 'exact') {
                        paidInput.value = getTotals().total;
                    } else {
                        paidInput.value = Number(btn.dataset.amount || 0);
                    }
                    updateSummary();
                });
            });

            document.getElementById('clearCartBtn').addEventListener('click', () => {
                cart = [];
                discountInput.value = 0;
                paidInput.value = 0;
                notesInput.value = '';
                renderCart();
            });

            submitBtn.addEventListener('click', async () => {
                if (submitBtn.disabled) {
                    return;
                }

                submitBtn.disabled = true;

                try {
                    const response = await fetch(storeOrderUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': MasterData.csrfToken(),
                        },
                        body: JSON.stringify({
                            member_id: memberSelect.value || null,
                            discount: Number(discountInput.value || 0),
                            paid_amount: Number(paidInput.value || 0),
                            payment_method: paymentMethod.value,
                            notes: notesInput.value.trim() || null,
                            items: cart.map((item) => ({
                                product_id: item.product_id,
                                quantity: item.quantity,
                            })),
                        }),
                    });

                    const payload = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        const firstError = payload.errors
                            ? Object.values(payload.errors).flat()[0]
                            : payload.message;
                        MasterData.showAlert('danger', firstError || 'Gagal memproses order.');
                        updateSummary();
                        return;
                    }

                    MasterData.showAlert('success', payload.message || 'Order berhasil diproses.');
                    MasterData.showReceipt(payload.data);

                    cart = [];
                    memberSelect.value = '';
                    discountInput.value = 0;
                    paidInput.value = 0;
                    notesInput.value = '';
                    await loadProducts();
                    renderCart();
                } catch {
                    MasterData.showAlert('danger', 'Terjadi kesalahan jaringan saat memproses order.');
                    updateSummary();
                }
            });

            loadProducts();
        });
    </script>
@endpush

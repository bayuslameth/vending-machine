<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    /* ================================================
       CUSTOM STYLES - Vending Machine POS (Red/Black Theme)
    ================================================ */

    body {
        background-color: #f0f2f5; /* Kept light for readability, but can be changed to black if you want a dark mode */
        font-family: 'Segoe UI', sans-serif;
    }

    /* ---- HEADER ---- */
    .vm-header {
        background: #000000; /* Solid Black */
        padding: 1rem 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .vm-header h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #cc0000; /* Solid Red */
        letter-spacing: 1px;
        text-shadow: none; /* Removed the glowing shadow for a flatter look */
    }
    .vm-header p {
        color: #adb5bd;
        font-size: 0.85rem;
        margin: 0;
    }

    /* ---- PRODUCT CARD ---- */
    .product-card {
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 2px solid transparent;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        border-color: #cc0000; /* Solid Red border on hover */
    }
    .product-card.out-of-stock {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .product-card .card-img-top {
        height: 130px;
        object-fit: cover;
        background: #e9ecef;
    }
    /* Placeholder jika tidak ada gambar */
    .product-placeholder {
        height: 130px;
        background: #111111; /* Solid dark grey/black */
        color: #cc0000; /* Solid Red icon/text */
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }
    .product-card .card-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    .price-badge {
        background: #cc0000; /* Solid Red */
        color: white;
        border-radius: 20px;
        padding: 2px 10px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .stock-badge {
        font-size: 0.75rem;
    }

    /* Tombol aksi di card produk */
    .card-actions {
        display: flex;
        gap: 5px;
        margin-top: 5px;
    }
    .card-actions .btn {
        font-size: 0.75rem;
        padding: 3px 8px;
    }

    /* ---- CART SECTION ---- */
    .cart-section {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        position: sticky;
        top: 20px;
    }
    .cart-header {
        background: #000000; /* Solid Black */
        color: white;
        border-radius: 12px 12px 0 0;
        padding: 1rem;
    }
    .cart-header h5 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
    }
    #cart-items-container {
        max-height: 420px;
        overflow-y: auto;
    }

    /* Item dalam keranjang */
    .cart-item {
        border-bottom: 1px solid #f0f2f5;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cart-item:last-child { border-bottom: none; }
    .cart-item-name {
        font-size: 0.85rem;
        font-weight: 600;
        flex-grow: 1;
    }
    .cart-item-price {
        font-size: 0.75rem;
        color: #6c757d;
    }
    .qty-control {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .qty-control input {
        width: 50px;
        text-align: center;
        font-size: 0.85rem;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 3px;
    }
    .qty-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        font-size: 1rem;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    /* Changed to Red & Black theme for buttons */
    .qty-btn.minus { background: #cc0000; color: #ffffff; } /* Solid Red */
    .qty-btn.plus  { background: #000000; color: #ffffff; } /* Solid Black */

    /* Total & footer cart */
    .cart-footer {
        padding: 12px 15px;
        background: #f8f9fa;
        border-radius: 0 0 12px 12px;
    }
    .cart-total {
        font-size: 1.1rem;
        font-weight: 700;
        color: #cc0000; /* Solid Red */
    }
    .empty-cart {
        text-align: center;
        padding: 40px 20px;
        color: #adb5bd;
    }
    .empty-cart i {
        font-size: 3rem;
        display: block;
        margin-bottom: 10px;
    }

    /* ---- TOAST NOTIFICATION ---- */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }

    /* ---- LOADING OVERLAY ---- */
    .loading-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5); /* Slightly darkened for black theme */
        z-index: 9998;
        align-items: center;
        justify-content: center;
    }
    .loading-overlay.show { display: flex; }

    /* ---- SECTION TITLE ---- */
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #000000; /* Solid Black text */
        border-left: 4px solid #cc0000; /* Solid Red border */
        padding-left: 10px;
        margin-bottom: 1rem;
    }
</style>
</head>
<body>

<!-- ================================================
     TOAST NOTIFICATIONS (muncul di pojok kanan atas)
================================================ -->
<div class="toast-container" id="toastContainer"></div>

<!-- ================================================
     LOADING OVERLAY
================================================ -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner-border text-light" style="width:3rem;height:3rem;" role="status"></div>
</div>

<!-- ================================================
     SECTION 1: HEADER
================================================ -->
<header class="vm-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-cup-straw me-2"></i>Vending Machine POS</h1>
            <p>Sistem Point of Sale - Praktikum Web Programming</p>
        </div>
        <!-- Tombol buka modal tambah produk -->
        <button class="btn btn-danger" id="btnAddProduct">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk
        </button>
    </div>
</header>

<!-- ================================================
     MAIN CONTENT
================================================ -->
<div class="container-fluid mt-3 px-3">
    <div class="row">

        <!-- ============================================
             SECTION 2: DAFTAR PRODUK (kiri/utama)
        ============================================ -->
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="section-title mb-0">
                    <i class="bi bi-grid-3x3-gap me-1"></i> Pilih Produk
                </h5>
                <small class="text-muted">Klik card untuk menambahkan ke keranjang</small>
            </div>

            <!-- Grid produk — diisi via AJAX -->
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-3 row-cols-lg-4 g-3" id="productGrid">
                <!-- Skeleton loading placeholder -->
                <div class="col text-center py-5 text-muted" id="productLoadingMsg">
                    <div class="spinner-border spinner-border-sm me-2"></div> Memuat produk...
                </div>
            </div>
        </div>

        <!-- ============================================
             SECTION 3: KERANJANG (kanan/sidebar)
        ============================================ -->
        <div class="col-md-4">
            <h5 class="section-title"><i class="bi bi-cart3 me-1"></i> Keranjang Belanja</h5>

            <div class="cart-section">
                <!-- Header keranjang -->
                <div class="cart-header d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-bag-check me-2"></i>Pesanan Saat Ini</h5>
                    <span class="badge bg-danger" id="cartCount">0</span>
                </div>

                <!-- Daftar item keranjang -->
                <div id="cart-items-container">
                    <div class="empty-cart" id="emptyCartMsg">
                        <i class="bi bi-cart-x"></i>
                        Keranjang kosong.<br>
                        <small>Klik produk untuk menambahkan</small>
                    </div>
                </div>

                <!-- Footer keranjang: total & tombol checkout -->
                <div class="cart-footer">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">Total:</span>
                        <span class="cart-total" id="cartTotal">Rp 0</span>
                    </div>
                    <button class="btn btn-success w-100" id="btnCheckout" disabled>
                        <i class="bi bi-cash-coin me-1"></i> Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>

    </div><!-- /row -->
</div><!-- /container -->


<!-- ================================================
     MODAL: TAMBAH PRODUK
================================================ -->
<div class="modal fade" id="modalAddProduct" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalAddLabel">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Produk Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Form tambah produk (tidak menggunakan tag <form> biasa agar tidak submit reload) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="addProductName" placeholder="Contoh: Aqua 600ml">
                    <div class="invalid-feedback" id="errAddName"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="addProductPrice" placeholder="Contoh: 5000" min="0">
                    <div class="invalid-feedback" id="errAddPrice"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="addProductStock" placeholder="Contoh: 50" min="0">
                    <div class="invalid-feedback" id="errAddStock"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger" id="btnSaveProduct">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ================================================
     MODAL: EDIT PRODUK
================================================ -->
<div class="modal fade" id="modalEditProduct" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalEditLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Produk
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editProductId">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" class="form-control" id="editProductName">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" class="form-control" id="editProductPrice" min="0">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" class="form-control" id="editProductStock" min="0">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" id="btnUpdateProduct">
                    <i class="bi bi-save me-1"></i> Update
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ================================================
     MODAL: KONFIRMASI HAPUS PRODUK
================================================ -->
<div class="modal fade" id="modalDeleteProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p>Hapus produk <strong id="deleteProductName"></strong>?</p>
                <p class="text-muted small">Tindakan ini tidak bisa dibatalkan.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <input type="hidden" id="deleteProductId">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger btn-sm" id="btnConfirmDelete">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ================================================
     MODAL: CHECKOUT SUKSES
================================================ -->
<div class="modal fade" id="modalCheckoutSuccess" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div style="font-size:4rem;">🎉</div>
                <h5 class="fw-bold mt-2">Pembayaran Berhasil!</h5>
                <p id="checkoutTotalMsg" class="text-success fw-semibold"></p>
                <p class="text-muted small">Terima kasih telah berbelanja!</p>
                <button class="btn btn-success w-100" data-bs-dismiss="modal">
                    <i class="bi bi-check-circle me-1"></i> Selesai
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ================================================
     SCRIPTS (urutan: jQuery → Bootstrap → App)
================================================ -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 Bundle (termasuk Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ====================================================
   VENDING MACHINE POS — jQuery AJAX Script
   Semua interaksi halaman menggunakan AJAX (tanpa reload)
==================================================== */

// ---- KONFIGURASI BASE URL ----
// Sesuaikan dengan base URL CodeIgniter 4 kamu
const BASE_URL = '<?= base_url() ?>';

// ---- INISIALISASI MODAL BOOTSTRAP ----
const modalAddProduct      = new bootstrap.Modal('#modalAddProduct');
const modalEditProduct     = new bootstrap.Modal('#modalEditProduct');
const modalDeleteProduct   = new bootstrap.Modal('#modalDeleteProduct');
const modalCheckoutSuccess = new bootstrap.Modal('#modalCheckoutSuccess');

// ====================================================
// UTILITY FUNCTIONS
// ====================================================

/**
 * Tampilkan toast notifikasi (sukses/error/info)
 * @param {string} message - Pesan yang ditampilkan
 * @param {string} type    - 'success' | 'danger' | 'warning' | 'info'
 */
function showToast(message, type = 'success') {
    const id = 'toast_' + Date.now();
    const icons = {
        success : 'bi-check-circle-fill',
        danger  : 'bi-x-circle-fill',
        warning : 'bi-exclamation-triangle-fill',
        info    : 'bi-info-circle-fill',
    };
    const html = `
        <div id="${id}" class="toast align-items-center text-bg-${type} border-0 mb-2" role="alert" aria-live="assertive">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ${icons[type] || 'bi-info-circle'} me-2"></i>${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`;
    $('#toastContainer').append(html);
    const toastEl = new bootstrap.Toast(document.getElementById(id), { delay: 3000 });
    toastEl.show();
    // Hapus dari DOM setelah selesai
    $(`#${id}`).on('hidden.bs.toast', function () { $(this).remove(); });
}

/**
 * Format angka ke format Rupiah Indonesia
 * @param {number} amount
 * @returns {string} contoh: "Rp 5.000"
 */
function formatRupiah(amount) {
    return 'Rp ' + Number(amount).toLocaleString('id-ID');
}

/** Tampilkan/sembunyikan loading overlay */
function showLoading()  { $('#loadingOverlay').addClass('show'); }
function hideLoading()  { $('#loadingOverlay').removeClass('show'); }

/**
 * Ambil emoji berdasarkan nama produk (untuk placeholder visual)
 * Di lingkungan produksi bisa diganti dengan gambar nyata.
 */
function getProductEmoji(name) {
    const n = name.toLowerCase();
    if (n.includes('aqua') || n.includes('air'))    return '💧';
    if (n.includes('cola') || n.includes('soda'))   return '🥤';
    if (n.includes('teh') || n.includes('tea'))     return '🍵';
    if (n.includes('kopi') || n.includes('kopiko')) return '☕';
    if (n.includes('sprite') || n.includes('fanta'))return '🫧';
    if (n.includes('pocari') || n.includes('sport'))return '⚡';
    if (n.includes('indomie') || n.includes('mie')) return '🍜';
    if (n.includes('chitato') || n.includes('chip'))return '🍟';
    if (n.includes('oreo') || n.includes('biskuit'))return '🍪';
    if (n.includes('cokelat') || n.includes('silver'))return '🍫';
    if (n.includes('wafer') || n.includes('tango')) return '🧇';
    if (n.includes('redbull') || n.includes('energi'))return '🔋';
    return '🛒'; // default
}

// ====================================================
// PRODUCTS SECTION
// ====================================================

/**
 * Load semua produk dari server via AJAX.
 * Mengisi #productGrid dengan card produk.
 */
function loadProducts() {
    $.ajax({
        url  : BASE_URL + '/vending/getProducts',
        type : 'GET',
        dataType: 'json',
        success: function(res) {
            $('#productLoadingMsg').remove();
            $('#productGrid').empty();

            if (!res.products || res.products.length === 0) {
                $('#productGrid').html('<div class="col-12 text-center text-muted py-5">Belum ada produk.</div>');
                return;
            }

            // Buat card untuk setiap produk
            $.each(res.products, function(i, p) {
                const isOutOfStock = parseInt(p.stock) <= 0;
                const stockClass   = isOutOfStock ? 'out-of-stock' : '';
                const stockBadge   = isOutOfStock
                    ? '<span class="badge bg-danger stock-badge">Habis</span>'
                    : `<span class="badge bg-success stock-badge">Stok: ${p.stock}</span>`;
                const emoji = getProductEmoji(p.name);

                const card = `
                    <div class="col">
                        <div class="card product-card h-100 ${stockClass}"
                             data-id="${p.id}"
                             data-name="${p.name}"
                             data-price="${p.price}"
                             data-stock="${p.stock}">
                            <!-- Placeholder gambar dengan emoji -->
                            <div class="product-placeholder">
                                <span>${emoji}</span>
                            </div>
                            <div class="card-body p-2">
                                <h6 class="card-title">${p.name}</h6>
                                <div class="price-badge mb-1">${formatRupiah(p.price)}</div><br>
                                ${stockBadge}
                                <!-- Tombol edit & hapus (stop propagation agar tidak trigger addToCart) -->
                                <div class="card-actions mt-2">
                                    <button class="btn btn-outline-primary btn-edit-product"
                                            data-id="${p.id}" data-name="${p.name}"
                                            data-price="${p.price}" data-stock="${p.stock}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-delete-product"
                                            data-id="${p.id}" data-name="${p.name}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>`;
                $('#productGrid').append(card);
            });
        },
        error: function() {
            showToast('Gagal memuat produk.', 'danger');
        }
    });
}

// ---- Klik CARD produk → Tambah ke keranjang ----
// Delegasi event karena card dibuat dinamis
$(document).on('click', '.product-card', function(e) {
    // Jangan proses jika klik tombol edit/hapus di dalam card
    if ($(e.target).closest('.card-actions').length) return;

    const card = $(this);
    if (card.hasClass('out-of-stock')) {
        showToast('Stok produk ini sudah habis!', 'warning');
        return;
    }

    const productId = card.data('id');
    addToCart(productId, card);
});

/**
 * Kirim request AJAX untuk menambah produk ke keranjang.
 * @param {number} productId
 * @param {jQuery} cardEl - Elemen card produk (untuk animasi)
 */
function addToCart(productId, cardEl) {
    $.ajax({
        url  : BASE_URL + '/vending/addToCart',
        type : 'POST',
        data : { product_id: productId },
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                // Animasi singkat pada card
                cardEl.addClass('border-success');
                setTimeout(() => cardEl.removeClass('border-success'), 600);
                showToast(res.message, 'success');
                // Refresh produk (stok berubah) & keranjang
                loadProducts();
                loadCart();
            } else {
                showToast(res.message, 'danger');
            }
        },
        error: function() {
            showToast('Gagal menambahkan ke keranjang.', 'danger');
        }
    });
}

// ====================================================
// PRODUCT CRUD — TAMBAH, EDIT, HAPUS
// ====================================================

// ---- Buka Modal Tambah Produk ----
$('#btnAddProduct').on('click', function() {
    // Reset form
    $('#addProductName, #addProductPrice, #addProductStock').val('').removeClass('is-invalid');
    modalAddProduct.show();
});

// ---- Simpan Produk Baru ----
$('#btnSaveProduct').on('click', function() {
    const name  = $('#addProductName').val().trim();
    const price = $('#addProductPrice').val().trim();
    const stock = $('#addProductStock').val().trim();

    // Validasi sederhana di sisi klien
    let valid = true;
    if (!name)  { $('#addProductName').addClass('is-invalid');  $('#errAddName').text('Nama wajib diisi.');  valid = false; }
    if (!price) { $('#addProductPrice').addClass('is-invalid'); $('#errAddPrice').text('Harga wajib diisi.'); valid = false; }
    if (!stock) { $('#addProductStock').addClass('is-invalid'); $('#errAddStock').text('Stok wajib diisi.');  valid = false; }
    if (!valid) return;

    showLoading();
    $.ajax({
        url  : BASE_URL + '/vending/addProduct',
        type : 'POST',
        data : { name, price, stock },
        dataType: 'json',
        success: function(res) {
            hideLoading();
            if (res.status === 'success') {
                modalAddProduct.hide();
                showToast(res.message, 'success');
                loadProducts(); // Refresh grid produk
            } else {
                // Tampilkan error validasi dari server
                showToast(res.message || 'Gagal menyimpan produk.', 'danger');
            }
        },
        error: function() {
            hideLoading();
            showToast('Terjadi kesalahan server.', 'danger');
        }
    });
});

// Reset validasi saat input diubah
$('#addProductName, #addProductPrice, #addProductStock').on('input', function() {
    $(this).removeClass('is-invalid');
});

// ---- Buka Modal Edit Produk ----
$(document).on('click', '.btn-edit-product', function(e) {
    e.stopPropagation(); // Jangan trigger addToCart
    const btn = $(this);
    $('#editProductId').val(btn.data('id'));
    $('#editProductName').val(btn.data('name'));
    $('#editProductPrice').val(btn.data('price'));
    $('#editProductStock').val(btn.data('stock'));
    modalEditProduct.show();
});

// ---- Update Produk ----
$('#btnUpdateProduct').on('click', function() {
    showLoading();
    $.ajax({
        url  : BASE_URL + '/vending/updateProduct',
        type : 'POST',
        data : {
            id    : $('#editProductId').val(),
            name  : $('#editProductName').val(),
            price : $('#editProductPrice').val(),
            stock : $('#editProductStock').val(),
        },
        dataType: 'json',
        success: function(res) {
            hideLoading();
            if (res.status === 'success') {
                modalEditProduct.hide();
                showToast(res.message, 'success');
                loadProducts();
            } else {
                showToast(res.message || 'Gagal update produk.', 'danger');
            }
        },
        error: function() {
            hideLoading();
            showToast('Terjadi kesalahan server.', 'danger');
        }
    });
});

// ---- Buka Modal Konfirmasi Hapus ----
$(document).on('click', '.btn-delete-product', function(e) {
    e.stopPropagation();
    const btn = $(this);
    $('#deleteProductId').val(btn.data('id'));
    $('#deleteProductName').text(btn.data('name'));
    modalDeleteProduct.show();
});

// ---- Konfirmasi Hapus Produk ----
$('#btnConfirmDelete').on('click', function() {
    showLoading();
    $.ajax({
        url  : BASE_URL + '/vending/deleteProduct',
        type : 'POST',
        data : { id: $('#deleteProductId').val() },
        dataType: 'json',
        success: function(res) {
            hideLoading();
            modalDeleteProduct.hide();
            showToast(res.message, res.status === 'success' ? 'success' : 'danger');
            if (res.status === 'success') loadProducts();
        },
        error: function() {
            hideLoading();
            showToast('Terjadi kesalahan server.', 'danger');
        }
    });
});

// ====================================================
// CART SECTION — Keranjang Belanja
// ====================================================

/**
 * Load data keranjang dari server dan render di sidebar.
 */
function loadCart() {
    $.ajax({
        url  : BASE_URL + '/vending/getCart',
        type : 'GET',
        dataType: 'json',
        success: function(res) {
            renderCart(res.items, res.total);
        },
        error: function() {
            showToast('Gagal memuat keranjang.', 'danger');
        }
    });
}

/**
 * Render item keranjang ke dalam DOM.
 * @param {Array}  items - Array item keranjang dari server
 * @param {number} total - Total harga
 */
function renderCart(items, total) {
    const container = $('#cart-items-container');
    container.empty();

    if (!items || items.length === 0) {
        // Keranjang kosong
        container.html(`
            <div class="empty-cart" id="emptyCartMsg">
                <i class="bi bi-cart-x"></i>
                Keranjang kosong.<br>
                <small>Klik produk untuk menambahkan</small>
            </div>`);
        $('#cartCount').text(0);
        $('#cartTotal').text('Rp 0');
        $('#btnCheckout').prop('disabled', true);
        return;
    }

    // Hitung total item (jumlah qty)
    let totalQty = 0;

    $.each(items, function(i, item) {
        totalQty += parseInt(item.qty);
        const subtotal = parseInt(item.qty) * parseFloat(item.price);

        const html = `
            <div class="cart-item" id="cartItem_${item.id}">
                <!-- Nama & harga satuan -->
                <div class="flex-grow-1">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">${formatRupiah(item.price)} × ${item.qty} = ${formatRupiah(subtotal)}</div>
                </div>
                <!-- Kontrol qty: kurang, input, tambah -->
                <div class="qty-control">
                    <button class="qty-btn minus btn-minus" data-item-id="${item.id}" data-qty="${item.qty}">−</button>
                    <input type="number" class="qty-input" value="${item.qty}" min="1"
                           data-item-id="${item.id}" readonly>
                    <button class="qty-btn plus btn-plus" data-item-id="${item.id}" data-qty="${item.qty}">+</button>
                </div>
                <!-- Tombol hapus -->
                <button class="btn btn-sm text-danger btn-remove-item p-0 ms-1" data-item-id="${item.id}">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>`;
        container.append(html);
    });

    $('#cartCount').text(totalQty);
    $('#cartTotal').text(formatRupiah(total));
    $('#btnCheckout').prop('disabled', false);
}

// ---- Tombol KURANG qty ----
$(document).on('click', '.btn-minus', function() {
    const itemId  = $(this).data('item-id');
    const currQty = parseInt($(this).data('qty'));
    if (currQty <= 1) {
        // Jika qty sudah 1, tanya hapus atau tidak
        if (confirm('Hapus item dari keranjang?')) {
            removeCartItem(itemId);
        }
        return;
    }
    updateCartQty(itemId, currQty - 1);
});

// ---- Tombol TAMBAH qty ----
$(document).on('click', '.btn-plus', function() {
    const itemId  = $(this).data('item-id');
    const currQty = parseInt($(this).data('qty'));
    updateCartQty(itemId, currQty + 1);
});

/**
 * Kirim AJAX update qty ke server.
 * @param {number} itemId
 * @param {number} qty
 */
function updateCartQty(itemId, qty) {
    $.ajax({
        url  : BASE_URL + '/vending/updateQty',
        type : 'POST',
        data : { item_id: itemId, qty: qty },
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                loadCart();
                loadProducts(); // Refresh stok produk
            } else {
                showToast(res.message, 'warning');
            }
        },
        error: function() {
            showToast('Gagal update qty.', 'danger');
        }
    });
}

// ---- Tombol HAPUS item dari keranjang ----
$(document).on('click', '.btn-remove-item', function() {
    const itemId = $(this).data('item-id');
    removeCartItem(itemId);
});

/**
 * Kirim AJAX hapus item dari keranjang.
 * @param {number} itemId
 */
function removeCartItem(itemId) {
    $.ajax({
        url  : BASE_URL + '/vending/removeFromCart',
        type : 'POST',
        data : { item_id: itemId },
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                showToast(res.message, 'info');
                loadCart();
                loadProducts(); // Stok dikembalikan, refresh produk
            } else {
                showToast(res.message, 'danger');
            }
        },
        error: function() {
            showToast('Gagal menghapus item.', 'danger');
        }
    });
}

// ---- Tombol CHECKOUT ----
$('#btnCheckout').on('click', function() {
    if (!confirm('Konfirmasi pembayaran?')) return;
    showLoading();
    $.ajax({
        url  : BASE_URL + '/vending/checkout',
        type : 'POST',
        dataType: 'json',
        success: function(res) {
            hideLoading();
            if (res.status === 'success') {
                $('#checkoutTotalMsg').text('Total: ' + formatRupiah(res.total));
                modalCheckoutSuccess.show();
                loadCart();
                loadProducts();
            } else {
                showToast(res.message, 'danger');
            }
        },
        error: function() {
            hideLoading();
            showToast('Checkout gagal.', 'danger');
        }
    });
});

// ====================================================
// INISIALISASI HALAMAN
// Saat halaman pertama kali dibuka, load produk & keranjang
// ====================================================
$(document).ready(function() {
    loadProducts(); // Muat data produk
    loadCart();     // Muat data keranjang
});

</script>
</body>
</html>
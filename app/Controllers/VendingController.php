<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartModel;
use CodeIgniter\Controller;

/**
 * VendingController
 * 
 * Controller utama untuk Vending Machine POS System.
 * Semua request AJAX diarahkan ke sini.
 * Semua method mengembalikan JSON kecuali index().
 */
class VendingController extends BaseController
{
    protected ProductModel $productModel;
    protected CartModel    $cartModel;
    protected string       $sessionId;
    protected int          $cartId;

    public function __construct()
    {
        // Inisialisasi model
        $this->productModel = new ProductModel();
        $this->cartModel    = new CartModel();
    }

    /**
     * Inisialisasi session & cart.
     * Dipanggil manual di setiap method yang butuh cart.
     */
    private function initCart(): void
    {
        $session         = session();
        $this->sessionId = $session->get('cart_session_id') ?? '';

        if (empty($this->sessionId)) {
            // Buat session ID unik untuk user ini
            $this->sessionId = uniqid('vm_', true);
            $session->set('cart_session_id', $this->sessionId);
        }

        $this->cartId = $this->cartModel->getOrCreateCart($this->sessionId);
    }

    // ============================================================
    // INDEX - Tampilkan halaman utama (satu-satunya halaman)
    // ============================================================

    /**
     * Halaman utama SPA Vending Machine
     * Route: GET /vending
     */
    public function index(): string
    {
        $this->initCart();

        return view('vending_machine', [
            'title' => 'Vending Machine POS System',
        ]);
    }

    // ============================================================
    // PRODUCTS - CRUD Produk
    // ============================================================

    /**
     * Ambil semua produk (untuk ditampilkan sebagai card).
     * Route: GET /vending/getProducts
     * Response: JSON array produk
     */
    public function getProducts(): \CodeIgniter\HTTP\ResponseInterface
    {
        $products = $this->productModel->orderBy('name', 'ASC')->findAll();

        return $this->response->setJSON([
            'status'   => 'success',
            'products' => $products,
        ]);
    }

    /**
     * Tambah produk baru.
     * Route: POST /vending/addProduct
     * Input: name, price, stock (dari form modal)
     */
    public function addProduct(): \CodeIgniter\HTTP\ResponseInterface
    {
        $data = [
            'name'  => $this->request->getPost('name'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
        ];

        // Validasi menggunakan aturan di model
        if (!$this->productModel->save($data)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $this->productModel->errors(),
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Produk berhasil ditambahkan!',
        ]);
    }

    /**
     * Update data produk.
     * Route: POST /vending/updateProduct
     * Input: id, name, price, stock
     */
    public function updateProduct(): \CodeIgniter\HTTP\ResponseInterface
    {
        $id   = (int) $this->request->getPost('id');
        $data = [
            'id'    => $id,
            'name'  => $this->request->getPost('name'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
        ];

        if (!$this->productModel->save($data)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Update gagal.',
                'errors'  => $this->productModel->errors(),
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Produk berhasil diupdate!',
        ]);
    }

    /**
     * Hapus produk.
     * Route: POST /vending/deleteProduct
     * Input: id
     */
    public function deleteProduct(): \CodeIgniter\HTTP\ResponseInterface
    {
        $id = (int) $this->request->getPost('id');

        if (!$this->productModel->delete($id)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menghapus produk.',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Produk berhasil dihapus!',
        ]);
    }

    // ============================================================
    // CART - Kelola Keranjang Belanja
    // ============================================================

    /**
     * Ambil semua item di keranjang + total harga.
     * Route: GET /vending/getCart
     */
    public function getCart(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initCart();

        $items = $this->cartModel->getCartItems($this->cartId);
        $total = $this->cartModel->getCartTotal($this->cartId);

        return $this->response->setJSON([
            'status' => 'success',
            'items'  => $items,
            'total'  => $total,
        ]);
    }

    /**
     * Tambah produk ke keranjang saat card diklik.
     * Route: POST /vending/addToCart
     * Input: product_id
     */
    public function addToCart(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initCart();

        $productId = (int) $this->request->getPost('product_id');
        $product   = $this->productModel->find($productId);

        // Cek produk ada
        if (!$product) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Produk tidak ditemukan.',
            ]);
        }

        // Cek stok tersedia
        if ($product['stock'] <= 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Stok produk habis!',
            ]);
        }

        // Tambah ke keranjang
        $this->cartModel->addItem($this->cartId, $productId, $product['price']);

        // Kurangi stok produk
        $this->productModel->decreaseStock($productId, 1);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => "{$product['name']} ditambahkan ke keranjang!",
        ]);
    }

    /**
     * Update qty item di keranjang.
     * Route: POST /vending/updateQty
     * Input: item_id, qty
     */
    public function updateQty(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initCart();

        $itemId = (int) $this->request->getPost('item_id');
        $qty    = (int) $this->request->getPost('qty');

        // Ambil item saat ini untuk hitung selisih stok
        $currentItem = $this->cartModel->getItem($itemId);
        if (!$currentItem) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Item tidak ditemukan.',
            ]);
        }

        $product  = $this->productModel->find($currentItem['product_id']);
        $qtyDiff  = $qty - $currentItem['qty']; // Positif = tambah, negatif = kurang

        // Jika qty bertambah, cek stok cukup
        if ($qtyDiff > 0 && $product['stock'] < $qtyDiff) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Stok tidak cukup! Tersisa: ' . $product['stock'],
            ]);
        }

        // Update stok produk sesuai selisih
        if ($qtyDiff > 0) {
            $this->productModel->decreaseStock($currentItem['product_id'], $qtyDiff);
        } elseif ($qtyDiff < 0) {
            $this->productModel->increaseStock($currentItem['product_id'], abs($qtyDiff));
        }

        // Update qty di cart
        $this->cartModel->updateItemQty($itemId, $qty);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Qty berhasil diupdate.',
        ]);
    }

    /**
     * Hapus item dari keranjang.
     * Route: POST /vending/removeFromCart
     * Input: item_id
     */
    public function removeFromCart(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initCart();

        $itemId = (int) $this->request->getPost('item_id');

        // Ambil item sebelum dihapus (untuk restore stok)
        $item = $this->cartModel->getItem($itemId);
        if (!$item) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Item tidak ditemukan.',
            ]);
        }

        // Kembalikan stok produk
        $this->productModel->increaseStock($item['product_id'], $item['qty']);

        // Hapus item dari cart
        $this->cartModel->removeItem($itemId);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Item dihapus dari keranjang.',
        ]);
    }

    /**
     * Checkout: kosongkan keranjang.
     * Route: POST /vending/checkout
     */
    public function checkout(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initCart();

        $total = $this->cartModel->getCartTotal($this->cartId);

        // Kosongkan cart items
        $this->cartModel->clearCart($this->cartId);

        // Update status cart menjadi completed
        $this->cartModel->update($this->cartId, ['status' => 'completed']);

        // Reset session cart supaya cart baru dibuat saat reload
        session()->remove('cart_session_id');

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Pembayaran berhasil! Total: Rp ' . number_format($total, 0, ',', '.'),
            'total'   => $total,
        ]);
    }
}
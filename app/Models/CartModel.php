<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * CartModel
 * 
 * Model untuk mengelola data keranjang belanja.
 * Mengelola relasi antara tabel carts dan cart_items.
 */
class CartModel extends Model
{
    protected $table      = 'carts';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['session_id', 'status'];
    protected $useTimestamps = true;

    /**
     * Ambil atau buat cart aktif berdasarkan session_id.
     * Konsep: setiap browser punya 1 cart aktif.
     *
     * @param string $sessionId
     * @return int $cartId
     */
    public function getOrCreateCart(string $sessionId): int
    {
        $cart = $this->where('session_id', $sessionId)
                     ->where('status', 'active')
                     ->first();

        if (!$cart) {
            // Belum ada cart aktif, buat baru
            $cartId = $this->insert(['session_id' => $sessionId, 'status' => 'active']);
            return $cartId;
        }

        return $cart['id'];
    }

    /**
     * Ambil semua item dalam cart beserta detail produknya.
     * Menggunakan JOIN agar dapat nama & info produk.
     *
     * @param int $cartId
     * @return array
     */
    public function getCartItems(int $cartId): array
    {
        return $this->db->table('cart_items ci')
            ->select('ci.id, ci.cart_id, ci.product_id, ci.qty, ci.price, p.name, p.stock, (ci.qty * ci.price) as subtotal')
            ->join('products p', 'p.id = ci.product_id')
            ->where('ci.cart_id', $cartId)
            ->get()
            ->getResultArray();
    }

    /**
     * Hitung total harga semua item dalam cart.
     *
     * @param int $cartId
     * @return float
     */
    public function getCartTotal(int $cartId): float
    {
        // Gunakan select() manual karena selectSum() tidak support ekspresi qty * price
        $result = $this->db->table('cart_items')
            ->select('SUM(qty * price) AS total')
            ->where('cart_id', $cartId)
            ->get()
            ->getRowArray();

        return (float)($result['total'] ?? 0);
    }

    /**
     * Tambah produk ke keranjang.
     * Jika produk sudah ada, update qty-nya saja (tidak duplikat).
     *
     * @param int $cartId
     * @param int $productId
     * @param float $price
     * @return bool
     */
    public function addItem(int $cartId, int $productId, float $price): bool
    {
        // Cek apakah produk sudah ada di cart
        $existing = $this->db->table('cart_items')
            ->where('cart_id', $cartId)
            ->where('product_id', $productId)
            ->get()
            ->getRowArray();

        if ($existing) {
            // Sudah ada → tambah qty + 1
            return $this->db->table('cart_items')
                ->where('id', $existing['id'])
                ->update(['qty' => $existing['qty'] + 1, 'updated_at' => date('Y-m-d H:i:s')]);
        }

        // Belum ada → insert baru
        return $this->db->table('cart_items')->insert([
            'cart_id'    => $cartId,
            'product_id' => $productId,
            'qty'        => 1,
            'price'      => $price,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Update qty item tertentu di cart.
     *
     * @param int $itemId  (id di tabel cart_items)
     * @param int $qty
     * @return bool
     */
    public function updateItemQty(int $itemId, int $qty): bool
    {
        return $this->db->table('cart_items')
            ->where('id', $itemId)
            ->update(['qty' => $qty, 'updated_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Hapus 1 item dari cart berdasarkan item id.
     *
     * @param int $itemId
     * @return bool
     */
    public function removeItem(int $itemId): bool
    {
        return $this->db->table('cart_items')
            ->where('id', $itemId)
            ->delete();
    }

    /**
     * Ambil 1 item cart berdasarkan id.
     * Berguna untuk mendapatkan product_id & qty sebelum dihapus.
     *
     * @param int $itemId
     * @return array|null
     */
    public function getItem(int $itemId): ?array
    {
        return $this->db->table('cart_items')
            ->where('id', $itemId)
            ->get()
            ->getRowArray();
    }

    /**
     * Kosongkan semua item dalam cart (checkout / reset).
     *
     * @param int $cartId
     * @return bool
     */
    public function clearCart(int $cartId): bool
    {
        return $this->db->table('cart_items')
            ->where('cart_id', $cartId)
            ->delete();
    }
}
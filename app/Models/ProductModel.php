<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ProductModel
 * 
 * Model untuk mengelola data produk vending machine.
 * Menggunakan fitur bawaan CI4 Model (CRUD otomatis).
 */
class ProductModel extends Model
{
    // Nama tabel di database
    protected $table      = 'products';

    // Primary key
    protected $primaryKey = 'id';

    // Tipe return data (object / array)
    protected $returnType = 'array';

    // Kolom yang boleh diisi (whitelist untuk keamanan)
    protected $allowedFields = ['name', 'price', 'stock', 'image'];

    // Auto timestamp created_at & updated_at
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi data input
    protected $validationRules = [
        'name'  => 'required|min_length[2]|max_length[100]',
        'price' => 'required|numeric|greater_than[0]',
        'stock' => 'required|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'name'  => ['required' => 'Nama produk wajib diisi.'],
        'price' => ['required' => 'Harga produk wajib diisi.', 'numeric' => 'Harga harus berupa angka.'],
        'stock' => ['required' => 'Stok wajib diisi.', 'integer' => 'Stok harus berupa bilangan bulat.'],
    ];

    /**
     * Kurangi stok produk sebanyak qty yang dibeli.
     * Dipanggil saat produk ditambahkan ke keranjang.
     *
     * @param int $productId
     * @param int $qty
     * @return bool
     */
    public function decreaseStock(int $productId, int $qty): bool
    {
        return $this->db->table('products')
            ->where('id', $productId)
            ->where('stock >=', $qty)  // Pastikan stok cukup
            ->update(['stock' => "stock - {$qty}"], null, false); // Raw SQL decrement
    }

    /**
     * Tambah kembali stok produk (saat item dihapus dari keranjang).
     *
     * @param int $productId
     * @param int $qty
     * @return bool
     */
    public function increaseStock(int $productId, int $qty): bool
    {
        return $this->db->table('products')
            ->where('id', $productId)
            ->update(['stock' => "stock + {$qty}"], null, false);
    }
}
<?php

class TransaksiService {

    private $transaksiModel;

    public function __construct() {
        $this->transaksiModel = new Transaksi();
    }

    /**
     * Ambil semua transaksi
     */
    public function getAllTransaksi() {
        return $this->transaksiModel->getAll();
    }

    /**
     * Tambah transaksi baru
     */
    public function tambahTransaksi($data) {

        // VALIDASI (Business Rule)
        if (
            empty($data['produk_id']) ||
            empty($data['jumlah']) ||
            empty($data['harga']) ||
            empty($data['pembeli'])
        ) {
            throw new Exception("Data transaksi tidak lengkap");
        }

        if ($data['jumlah'] <= 0) {
            throw new Exception("Jumlah harus lebih dari 0");
        }

        // LOGIKA BISNIS (APPLICATION TIER)
        $total = $data['harga'] * $data['jumlah'];

        $transaksi = [
            'produk_id' => $data['produk_id'],
            'jumlah'    => $data['jumlah'],
            'total'     => $total,
            'pembeli'   => $data['pembeli']
        ];

        return $this->transaksiModel->insert($transaksi);
    }

    /**
     * Hapus transaksi
     */
    public function hapusTransaksi($id) {
        if (empty($id)) {
            throw new Exception("ID transaksi tidak valid");
        }
        return $this->transaksiModel->delete($id);
    }

    /**
     * Ambil transaksi berdasarkan ID
     */
    public function getTransaksiById($id) {
        return $this->transaksiModel->findById($id);
    }
}

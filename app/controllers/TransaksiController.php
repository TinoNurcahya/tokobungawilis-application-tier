<?php

class TransaksiController extends Controller {

    private $service;

    public function __construct() {
        $this->service = new TransaksiService();
    }

    /**
     * Menampilkan semua data transaksi
     */
    public function index() {
        $data['transaksi'] = $this->service->getAllTransaksi();
        $this->view('transaksi/index', $data);
    }

    /**
     * Menyimpan transaksi baru
     */
    public function store() {
        try {
            $this->service->tambahTransaksi($_POST);
            header("Location: /transaksi");
            exit;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    /**
     * Menghapus transaksi
     */
    public function delete($id) {
        try {
            $this->service->hapusTransaksi($id);
            header("Location: /transaksi");
            exit;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
}

<?php

class Transaksi extends Model {

    protected $table = 'transaksi';

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM transaksi");
        return $stmt->fetchAll();
    }

    public function insert($data) {
        $sql = "INSERT INTO transaksi (produk_id, jumlah, total, pembeli)
                VALUES (:produk_id, :jumlah, :total, :pembeli)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'produk_id' => $data['produk_id'],
            'jumlah'    => $data['jumlah'],
            'total'     => $data['total'],
            'pembeli'   => $data['pembeli']
        ]);
    }

    public function update($data) {
        $sql = "UPDATE transaksi
                SET produk_id=:produk_id, jumlah=:jumlah, total=:total, pembeli=:pembeli
                WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM transaksi WHERE id=:id");
        return $stmt->execute(['id' => $id]);
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM transaksi WHERE id=:id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}

<?php
/**
 * Barang Model
 */
class Barang {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Get all barang
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM barang ORDER BY nama_barang ASC");
        return $stmt->fetchAll();
    }
    
    // Find barang by ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM barang WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    // Create new barang
    public function create($data) {
        $sql = "INSERT INTO barang (nama_barang, stok, satuan) VALUES (:nama_barang, :stok, :satuan)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nama_barang' => $data['nama_barang'],
            'stok' => $data['stok'] ?? 0,
            'satuan' => $data['satuan']
        ]);
    }
    
    // Update barang
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $params[$key] = $value;
        }
        
        $sql = "UPDATE barang SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Delete barang
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM barang WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    // Update stock
    public function updateStock($id, $jumlah, $operation = 'add') {
        if ($operation === 'add') {
            $sql = "UPDATE barang SET stok = stok + :jumlah WHERE id = :id";
        } else {
            $sql = "UPDATE barang SET stok = stok - :jumlah WHERE id = :id AND stok >= :jumlah";
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'jumlah' => $jumlah,
            'id' => $id
        ]);
    }
    
    // Check stock
    public function checkStock($id) {
        $barang = $this->findById($id);
        return $barang ? $barang['stok'] : 0;
    }
    
    // Search barang
    public function search($keyword) {
        $stmt = $this->db->prepare("SELECT * FROM barang WHERE nama_barang LIKE :keyword ORDER BY nama_barang ASC");
        $stmt->execute(['keyword' => "%$keyword%"]);
        return $stmt->fetchAll();
    }
}
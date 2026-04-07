<?php
/**
 * StokKeluar Model
 */
class StokKeluar {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Get all stok_keluar with barang info
    public function getAll() {
        $sql = "SELECT sk.*, b.nama_barang, b.satuan 
                FROM stok_keluar sk 
                JOIN barang b ON sk.barang_id = b.id 
                ORDER BY sk.tanggal DESC, sk.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    // Get stok_keluar by ID
    public function findById($id) {
        $sql = "SELECT sk.*, b.nama_barang, b.satuan 
                FROM stok_keluar sk 
                JOIN barang b ON sk.barang_id = b.id 
                WHERE sk.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    // Get stok_keluar by date range
    public function getByDateRange($start_date, $end_date) {
        $sql = "SELECT sk.*, b.nama_barang, b.satuan 
                FROM stok_keluar sk 
                JOIN barang b ON sk.barang_id = b.id 
                WHERE sk.tanggal BETWEEN :start_date AND :end_date 
                ORDER BY sk.tanggal DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);
        return $stmt->fetchAll();
    }
    
    // Create new stok_keluar
    public function create($data) {
        try {
            $this->db->beginTransaction();
            
            // Check stock availability
            $barang = new Barang();
            $currentStock = $barang->checkStock($data['barang_id']);
            
            if ($currentStock < $data['jumlah']) {
                throw new Exception("Stok tidak mencukupi");
            }
            
            // Insert stok_keluar record
            $sql = "INSERT INTO stok_keluar (barang_id, jumlah, tanggal, keterangan) 
                    VALUES (:barang_id, :jumlah, :tanggal, :keterangan)";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                'barang_id' => $data['barang_id'],
                'jumlah' => $data['jumlah'],
                'tanggal' => $data['tanggal'],
                'keterangan' => $data['keterangan'] ?? null
            ]);
            
            // Update barang stock
            if ($result) {
                $barang->updateStock($data['barang_id'], $data['jumlah'], 'subtract');
            }
            
            $this->db->commit();
            return $result;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    // Delete stok_keluar
    public function delete($id) {
        try {
            $this->db->beginTransaction();
            
            $stokKeluar = $this->findById($id);
            if ($stokKeluar) {
                // Add back stock
                $barang = new Barang();
                $barang->updateStock($stokKeluar['barang_id'], $stokKeluar['jumlah'], 'add');
                
                // Delete record
                $stmt = $this->db->prepare("DELETE FROM stok_keluar WHERE id = :id");
                $result = $stmt->execute(['id' => $id]);
                
                $this->db->commit();
                return $result;
            }
            
            $this->db->rollBack();
            return false;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    // Get total stock out by barang
    public function getTotalByBarang($barang_id) {
        $stmt = $this->db->prepare("SELECT SUM(jumlah) as total FROM stok_keluar WHERE barang_id = :barang_id");
        $stmt->execute(['barang_id' => $barang_id]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}
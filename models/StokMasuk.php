<?php
/**
 * StokMasuk Model
 */
class StokMasuk {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Get all stok_masuk with barang info
    public function getAll() {
        $sql = "SELECT sm.*, b.nama_barang, b.satuan 
                FROM stok_masuk sm 
                JOIN barang b ON sm.barang_id = b.id 
                ORDER BY sm.tanggal DESC, sm.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    // Get stok_masuk by ID
    public function findById($id) {
        $sql = "SELECT sm.*, b.nama_barang, b.satuan 
                FROM stok_masuk sm 
                JOIN barang b ON sm.barang_id = b.id 
                WHERE sm.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    // Get stok_masuk by date range
    public function getByDateRange($start_date, $end_date) {
        $sql = "SELECT sm.*, b.nama_barang, b.satuan 
                FROM stok_masuk sm 
                JOIN barang b ON sm.barang_id = b.id 
                WHERE sm.tanggal BETWEEN :start_date AND :end_date 
                ORDER BY sm.tanggal DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);
        return $stmt->fetchAll();
    }
    
    // Create new stok_masuk
    public function create($data) {
        try {
            $this->db->beginTransaction();
            
            // Insert stok_masuk record
            $sql = "INSERT INTO stok_masuk (barang_id, jumlah, tanggal, keterangan) 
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
                $barang = new Barang();
                $barang->updateStock($data['barang_id'], $data['jumlah'], 'add');
            }
            
            $this->db->commit();
            return $result;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    // Delete stok_masuk
    public function delete($id) {
        try {
            $this->db->beginTransaction();
            
            $stokMasuk = $this->findById($id);
            if ($stokMasuk) {
                // Reduce stock
                $barang = new Barang();
                $barang->updateStock($stokMasuk['barang_id'], $stokMasuk['jumlah'], 'subtract');
                
                // Delete record
                $stmt = $this->db->prepare("DELETE FROM stok_masuk WHERE id = :id");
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
    
    // Get total stock in by barang
    public function getTotalByBarang($barang_id) {
        $stmt = $this->db->prepare("SELECT SUM(jumlah) as total FROM stok_masuk WHERE barang_id = :barang_id");
        $stmt->execute(['barang_id' => $barang_id]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}
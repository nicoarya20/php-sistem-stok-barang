<?php
/**
 * Permintaan Model
 */
class Permintaan {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Get all permintaan with related data
    public function getAll() {
        $sql = "SELECT p.*, b.nama_barang, b.satuan, u.nama as nama_user 
                FROM permintaan p 
                JOIN barang b ON p.barang_id = b.id 
                JOIN users u ON p.user_id = u.id 
                ORDER BY p.tanggal DESC, p.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    // Get permintaan by ID
    public function findById($id) {
        $sql = "SELECT p.*, b.nama_barang, b.satuan, u.nama as nama_user, u.email as email_user
                FROM permintaan p 
                JOIN barang b ON p.barang_id = b.id 
                JOIN users u ON p.user_id = u.id 
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    // Get permintaan by user
    public function getByUserId($user_id) {
        $sql = "SELECT p.*, b.nama_barang, b.satuan 
                FROM permintaan p 
                JOIN barang b ON p.barang_id = b.id 
                WHERE p.user_id = :user_id 
                ORDER BY p.tanggal DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll();
    }
    
    // Get permintaan by status
    public function getByStatus($status) {
        $sql = "SELECT p.*, b.nama_barang, b.satuan, u.nama as nama_user 
                FROM permintaan p 
                JOIN barang b ON p.barang_id = b.id 
                JOIN users u ON p.user_id = u.id 
                WHERE p.status = :status 
                ORDER BY p.tanggal DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll();
    }
    
    // Create new permintaan
    public function create($data) {
        try {
            $this->db->beginTransaction();
            
            // Check stock availability
            $barang = new Barang();
            $currentStock = $barang->checkStock($data['barang_id']);
            
            if ($currentStock < $data['jumlah']) {
                setFlash('error', 'Stok tidak mencukupi untuk permintaan ini');
                $this->db->rollBack();
                return false;
            }
            
            // Insert permintaan record
            $sql = "INSERT INTO permintaan (barang_id, user_id, jumlah, status, tanggal, keterangan) 
                    VALUES (:barang_id, :user_id, :jumlah, :status, :tanggal, :keterangan)";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                'barang_id' => $data['barang_id'],
                'user_id' => $data['user_id'],
                'jumlah' => $data['jumlah'],
                'status' => 'pending',
                'tanggal' => $data['tanggal'],
                'keterangan' => $data['keterangan'] ?? null
            ]);
            
            $this->db->commit();
            return $result;
        } catch (Exception $e) {
            $this->db->rollBack();
            setFlash('error', $e->getMessage());
            return false;
        }
    }
    
    // Approve permintaan
    public function approve($id) {
        try {
            $this->db->beginTransaction();
            
            $permintaan = $this->findById($id);
            
            if (!$permintaan) {
                throw new Exception("Permintaan tidak ditemukan");
            }
            
            if ($permintaan['status'] !== 'pending') {
                throw new Exception("Permintaan sudah diproses");
            }
            
            // Check stock again
            $barang = new Barang();
            $currentStock = $barang->checkStock($permintaan['barang_id']);
            
            if ($currentStock < $permintaan['jumlah']) {
                throw new Exception("Stok tidak mencukupi");
            }
            
            // Update status
            $sql = "UPDATE permintaan SET status = 'disetujui' WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            
            // Reduce stock
            $barang->updateStock($permintaan['barang_id'], $permintaan['jumlah'], 'subtract');
            
            // Insert stok_keluar record
            $stokKeluar = new StokKeluar();
            $stokKeluarSql = "INSERT INTO stok_keluar (barang_id, jumlah, tanggal, keterangan) 
                              VALUES (:barang_id, :jumlah, :tanggal, :keterangan)";
            $stmt = $this->db->prepare($stokKeluarSql);
            $stmt->execute([
                'barang_id' => $permintaan['barang_id'],
                'jumlah' => $permintaan['jumlah'],
                'tanggal' => date('Y-m-d'),
                'keterangan' => 'Permintaan disetujui - ' . $permintaan['nama_user']
            ]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            setFlash('error', $e->getMessage());
            return false;
        }
    }
    
    // Reject permintaan
    public function reject($id) {
        $sql = "UPDATE permintaan SET status = 'ditolak' WHERE id = :id AND status = 'pending'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    // Delete permintaan
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM permintaan WHERE id = :id AND status = 'pending'");
        return $stmt->execute(['id' => $id]);
    }
    
    // Count permintaan by status
    public function countByStatus($status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM permintaan WHERE status = :status");
        $stmt->execute(['status' => $status]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}
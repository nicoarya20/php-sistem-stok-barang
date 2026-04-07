<?php
/**
 * User Model
 */
class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Find user by email
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    // Find user by ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    // Get all users
    public function getAll() {
        $stmt = $this->db->query("SELECT id, nama, email, role, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    // Create new user
    public function create($data) {
        $sql = "INSERT INTO users (nama, email, password, role) VALUES (:nama, :email, :password, :role)";
        $stmt = $this->db->prepare($sql);
        
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        
        return $stmt->execute([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => $hashedPassword,
            'role' => $data['role']
        ]);
    }
    
    // Update user
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        foreach ($data as $key => $value) {
            if ($key === 'password') {
                $fields[] = "$key = :$key";
                $params[$key] = password_hash($value, PASSWORD_HASH_ALGO);
            } else {
                $fields[] = "$key = :$key";
                $params[$key] = $value;
            }
        }
        
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Delete user
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    // Verify password
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    // Login user
    public function login($email, $password) {
        $user = $this->findByEmail($email);
        
        if ($user && $this->verifyPassword($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            return $user;
        }
        
        return false;
    }
    
    // Logout user
    public function logout() {
        session_unset();
        session_destroy();
    }
    
    // Get users by role
    public function getByRole($role) {
        $stmt = $this->db->prepare("SELECT id, nama, email, role, created_at FROM users WHERE role = :role ORDER BY nama ASC");
        $stmt->execute(['role' => $role]);
        return $stmt->fetchAll();
    }
}
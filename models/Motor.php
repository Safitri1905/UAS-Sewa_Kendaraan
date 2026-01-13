<?php
class Motor {
    private $conn;
    private $table = 'motor';

    public $id;
    public $merk;
    public $model;
    public $tahun;
    public $warna;
    public $harga_sewa;
    public $status;
    public $gambar;
    public $deskripsi;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all motors with pagination
    public function getAll($page = 1, $limit = 5, $search = '') {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT * FROM " . $this->table;
        
        if (!empty($search)) {
            $query .= " WHERE merk LIKE :search OR model LIKE :search OR warna LIKE :search";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $search_param = "%$search%";
            $stmt->bindParam(':search', $search_param);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // Count total motors
    public function countAll($search = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        
        if (!empty($search)) {
            $query .= " WHERE merk LIKE :search OR model LIKE :search OR warna LIKE :search";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $search_param = "%$search%";
            $stmt->bindParam(':search', $search_param);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }

    // Get single motor
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt;
    }

    // Create motor
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 SET merk = :merk, 
                     model = :model, 
                     tahun = :tahun, 
                     warna = :warna, 
                     harga_sewa = :harga_sewa, 
                     status = :status, 
                     deskripsi = :deskripsi";
        
        $stmt = $this->conn->prepare($query);
        
        $this->merk = htmlspecialchars(strip_tags($this->merk));
        $this->model = htmlspecialchars(strip_tags($this->model));
        $this->tahun = htmlspecialchars(strip_tags($this->tahun));
        $this->warna = htmlspecialchars(strip_tags($this->warna));
        $this->harga_sewa = htmlspecialchars(strip_tags($this->harga_sewa));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->deskripsi = htmlspecialchars(strip_tags($this->deskripsi));
        
        $stmt->bindParam(':merk', $this->merk);
        $stmt->bindParam(':model', $this->model);
        $stmt->bindParam(':tahun', $this->tahun);
        $stmt->bindParam(':warna', $this->warna);
        $stmt->bindParam(':harga_sewa', $this->harga_sewa);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':deskripsi', $this->deskripsi);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update motor
    public function update() {
        $query = "UPDATE " . $this->table . " 
                 SET merk = :merk, 
                     model = :model, 
                     tahun = :tahun, 
                     warna = :warna, 
                     harga_sewa = :harga_sewa, 
                     status = :status, 
                     deskripsi = :deskripsi
                 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->merk = htmlspecialchars(strip_tags($this->merk));
        $this->model = htmlspecialchars(strip_tags($this->model));
        $this->tahun = htmlspecialchars(strip_tags($this->tahun));
        $this->warna = htmlspecialchars(strip_tags($this->warna));
        $this->harga_sewa = htmlspecialchars(strip_tags($this->harga_sewa));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->deskripsi = htmlspecialchars(strip_tags($this->deskripsi));
        
        $stmt->bindParam(':merk', $this->merk);
        $stmt->bindParam(':model', $this->model);
        $stmt->bindParam(':tahun', $this->tahun);
        $stmt->bindParam(':warna', $this->warna);
        $stmt->bindParam(':harga_sewa', $this->harga_sewa);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':deskripsi', $this->deskripsi);
        $stmt->bindParam(':id', $this->id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete motor
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
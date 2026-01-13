# 🏍️ Sistem Sewa Motor - PHP OOP dengan Bootstrap

## **Deskripsi Proyek**
Sistem penyewaan kendaraan motor berbasis web yang dibangun dengan:
- **PHP OOP** (Object-Oriented Programming)
- **MVC Pattern** (Model-View-Controller)
- **Bootstrap 5** untuk responsive design
- **MySQL Database**
- **.htaccess Routing**

##  **Fitur Utama**
✅ **Sistem Login dengan Dual Role** (Admin & User)  
✅ **CRUD Lengkap** (Create, Read, Update, Delete)  
✅ **Pagination** (5 data per halaman)  
✅ **Search & Filter** real-time  
✅ **Responsive Design** mobile-first  
✅ **Session Management** yang aman  
✅ **Modular Code Structure**  

## **Target Pembelajaran**
Proyek ini cocok untuk:
- Mahasiswa yang belajar PHP OOP
- Developer pemula yang ingin memahami MVC
- Siapapun yang ingin membuat aplikasi web dengan fitur lengkap

---

## **Instalasi & Setup**

### **Prerequisites:**
1. XAMPP (Apache & MySQL)
2. PHP 7.4+
3. MySQL 5.7+
4. Web Browser

### **Step-by-Step Installation:**

#### **1. Setup Database:**
- Buka phpMyAdmin (http://localhost/phpmyadmin)
- Buat database baru: sewa_motor
```
CREATE DATABASE sewa_motor;
USE sewa_motor;

-- Tabel users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel motor
CREATE TABLE motor (
    id INT PRIMARY KEY AUTO_INCREMENT,
    merk VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    tahun INT NOT NULL,
    warna VARCHAR(50) NOT NULL,
    harga_sewa DECIMAL(10,2) NOT NULL,
    status ENUM('tersedia','disewa','servis') DEFAULT 'tersedia',
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default data
INSERT INTO users (username, password, email, role) VALUES
('admin', 'admin123', 'admin@sewamotor.com', 'admin'),
('user1', 'user123', 'user1@example.com', 'user');

INSERT INTO motor (merk, model, tahun, warna, harga_sewa, status, deskripsi) VALUES
('Honda', 'Beat', 2023, 'Merah', 50000, 'tersedia', 'Motor matic ekonomis'),
('Yamaha', 'NMAX', 2022, 'Hitam', 100000, 'tersedia', 'Motor matic premium'),
('Suzuki', 'GSX-R150', 2021, 'Biru', 120000, 'disewa', 'Motor sport'),
('Kawasaki', 'Ninja 250', 2023, 'Hijau', 150000, 'tersedia', 'Motor sport 250cc'),
('Vespa', 'Primavera', 2022, 'Putih', 180000, 'tersedia', 'Motor klasik');
```

#### **2. Struktur Folder & Penjelasan**
```
sewa-motor/
├── .htaccess              # URL Rewriting untuk routing
├── index.php              # Entry point aplikasi
├── config/
│   └── database.php       # Koneksi database
├── controllers/           # Business logic
│   ├── AuthController.php # Handle login/register/logout
│   ├── HomeController.php # Halaman utama
│   └── MotorController.php# CRUD motor
├── models/                # Data layer
│   ├── User.php          # Model untuk users
│   └── Motor.php         # Model untuk motor
└── views/                 # Presentation layer
    ├── layouts/          # Template
    │   ├── header.php    # Header template
    │   └── footer.php    # Footer template
    ├── auth/             # Halaman auth
    │   ├── login.php     # Form login
    │   └── register.php  # Form register
    └── motor/            # Halaman motor
        ├── index.php     # Daftar motor + pagination
        ├── create.php    # Form tambah motor
        ├── edit.php      # Form edit motor
        └── show.php      # Detail motor
 
```

### **Fitur Teknis Detail**

#### **1. Routing System (.htaccess)**
```
RewriteEngine On
RewriteBase /sewa-motor/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
```

#### **2. MVC Architecture**
- Model (models/Motor.php):
```
class Motor {
    // Properties
    public $merk, $model, $tahun, $warna, $harga_sewa;
    
    // Methods untuk CRUD
    public function getAll() { /* ... */ }
    public function create() { /* ... */ }
    public function update() { /* ... */ }
    public function delete() { /* ... */ }
}
```

- View (views/motor/index.php):
```
<?php foreach($motors as $motor): ?>
    <div class="card">
        <h5><?php echo $motor['merk']; ?></h5>
        <p>Harga: Rp <?php echo number_format($motor['harga_sewa']); ?></p>
    </div>
<?php endforeach; ?>
```

- Controller (controllers/MotorController.php):
```
class MotorController {
    public function index() {
        // 1. Ambil data dari Model
        $motor = new Motor($db);
        $motors = $motor->getAll();
        
        // 2. Kirim ke View
        require_once 'views/motor/index.php';
    }
}
```

#### **3. Pagination System**
```
// Logic di Model
public function getAll($page = 1, $limit = 5) {
    $offset = ($page - 1) * $limit;
    $query = "SELECT * FROM motor LIMIT $limit OFFSET $offset";
    // ...
}

// Logic di Controller
$page = $_GET['page'] ?? 1;
$total = $motor->countAll();
$total_pages = ceil($total / $limit);
```

#### **4. Search Functionality**
```
// Di Model
public function getAll($search = '') {
    $query = "SELECT * FROM motor WHERE merk LIKE :search OR model LIKE :search";
    // ...
}

// Di View
<form action="motor" method="GET">
    <input type="text" name="search" placeholder="Cari motor...">
    <button type="submit">Cari</button>
</form>
```

#### **5. Session & Authentication**
```
// Login
if ($username == 'admin' && $password == 'admin123') {
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['logged_in'] = true;
}

// Middleware untuk proteksi halaman
private function checkAuth() {
    if (!isset($_SESSION['logged_in'])) {
        header('Location: ' . BASE_URL . 'auth/login');
        exit();
    }
}
```

## **Doc Hasil**
### **1. Login**
admin = admin123

📸

<img src="docs/login.png" width="500">

### **2. Dashboard**
📸

<img src="docs/dashboard.png" width="500">

### **3. Tambah Motor**
📸

<img src="docs/create.png" width="400">

<img src="docs/create2.png" width="400">

### **4. Edit**
📸

<img src="docs/before_edit.png" width="400">

<img src="docs/after_edit.png" width="400">

### **5. Delete**
📸

<img src="docs/delete.png" width="400">

<img src="docs/done_delete.png" width="450">


### **6. View/Detail**
📸

<img src="docs/detail.png" width="400">

### **7. Search**
📸

<img src="docs/search.png" width="400">

## Author
**Nama: Safitri Eka Ramadhani**

**NIM: 312410431**

**Kelas: TI.24.A.3**
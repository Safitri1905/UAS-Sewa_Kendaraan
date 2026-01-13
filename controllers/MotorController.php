<?php
class MotorController {
    
    private function getDatabase() {
        require_once 'config/database.php';
        $database = new Database();
        return $database->getConnection();
    }

    private function checkAuth() {
        if (!isset($_SESSION['logged_in'])) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit();
        }
    }

    private function checkAdmin() {
        $this->checkAuth();
        if ($_SESSION['role'] !== 'admin') {
            $_SESSION['error'] = 'Akses ditolak! Hanya admin yang bisa mengakses.';
            header('Location: ' . BASE_URL . 'motor');
            exit();
        }
    }

    public function index() {
        $this->checkAuth();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $limit = 5;
        
        $db = $this->getDatabase();
        require_once 'models/Motor.php';
        
        $motor = new Motor($db);
        
        // Calculate pagination
        $total = $motor->countAll($search);
        $total_pages = ceil($total / $limit);
        
        // Validate page
        if ($page < 1) $page = 1;
        if ($page > $total_pages && $total_pages > 0) $page = $total_pages;
        
        // Get motors
        $stmt = $motor->getAll($page, $limit, $search);
        $motors = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once 'views/layouts/header.php';
        ?>
        <div class="container">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-motorcycle"></i> Daftar Motor
                </h2>
                
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="<?php echo BASE_URL; ?>motor/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Motor
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Search Form -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="<?php echo BASE_URL; ?>motor" class="row g-3">
                        <div class="col-md-10">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Cari motor..." value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Notifications -->
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <!-- Motors List -->
            <?php if(empty($motors)): ?>
                <div class="alert alert-info text-center">
                    <h4><i class="fas fa-info-circle"></i> Tidak ada data motor</h4>
                    <?php if(!empty($search)): ?>
                        <p>Tidak ditemukan motor dengan kata kunci "<?php echo htmlspecialchars($search); ?>"</p>
                        <a href="<?php echo BASE_URL; ?>motor" class="btn btn-outline-primary">Reset Pencarian</a>
                    <?php else: ?>
                        <p>Belum ada motor yang ditambahkan.</p>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <a href="<?php echo BASE_URL; ?>motor/create" class="btn btn-primary">Tambah Motor Pertama</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Pagination Info -->
                <div class="alert alert-light d-flex justify-content-between align-items-center mb-3">
                    <div>
                        Menampilkan <strong><?php echo ($page-1)*$limit + 1; ?>-<?php echo min($page*$limit, $total); ?></strong> 
                        dari <strong><?php echo $total; ?></strong> motor
                    </div>
                    <div class="badge bg-primary fs-6">
                        Halaman <?php echo $page; ?> dari <?php echo $total_pages; ?>
                    </div>
                </div>
                
                <!-- Motors Grid -->
                <div class="row">
                    <?php foreach($motors as $motor_item): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0"><?php echo htmlspecialchars($motor_item['merk'] . ' ' . $motor_item['model']); ?></h5>
                                        <span class="badge bg-<?php 
                                            echo $motor_item['status'] == 'tersedia' ? 'success' : 
                                                ($motor_item['status'] == 'disewa' ? 'danger' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($motor_item['status']); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p><i class="fas fa-calendar"></i> Tahun: <?php echo $motor_item['tahun']; ?></p>
                                    <p><i class="fas fa-palette"></i> Warna: <?php echo $motor_item['warna']; ?></p>
                                    <p><i class="fas fa-tag"></i> Harga: Rp <?php echo number_format($motor_item['harga_sewa'], 0, ',', '.'); ?>/hari</p>
                                    <p class="card-text"><?php echo substr($motor_item['deskripsi'], 0, 100); ?>...</p>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between">
                                        <a href="<?php echo BASE_URL; ?>motor/show/<?php echo $motor_item['id']; ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        
                                        <?php if($_SESSION['role'] == 'admin'): ?>
                                            <div>
                                                <a href="<?php echo BASE_URL; ?>motor/edit/<?php echo $motor_item['id']; ?>" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="<?php echo BASE_URL; ?>motor/delete/<?php echo $motor_item['id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Yakin hapus motor ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo BASE_URL; ?>motor?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">
                                    &laquo; Sebelumnya
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo BASE_URL; ?>motor?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo BASE_URL; ?>motor?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">
                                    Selanjutnya &raquo;
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
                
            <?php endif; ?>
        </div>
        <?php
        require_once 'views/layouts/footer.php';
    }

    public function create() {
        $this->checkAdmin();
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $merk = $_POST['merk'] ?? '';
            $model = $_POST['model'] ?? '';
            $tahun = $_POST['tahun'] ?? '';
            $warna = $_POST['warna'] ?? '';
            $harga_sewa = $_POST['harga_sewa'] ?? '';
            $status = $_POST['status'] ?? 'tersedia';
            $deskripsi = $_POST['deskripsi'] ?? '';
            
            if (empty($merk) || empty($model) || empty($tahun) || empty($warna) || empty($harga_sewa)) {
                $error = 'Semua field wajib diisi!';
            } else {
                $db = $this->getDatabase();
                require_once 'models/Motor.php';
                
                $motor = new Motor($db);
                $motor->merk = $merk;
                $motor->model = $model;
                $motor->tahun = $tahun;
                $motor->warna = $warna;
                $motor->harga_sewa = $harga_sewa;
                $motor->status = $status;
                $motor->deskripsi = $deskripsi;
                
                if ($motor->create()) {
                    $_SESSION['success'] = 'Motor berhasil ditambahkan!';
                    header('Location: ' . BASE_URL . 'motor');
                    exit();
                } else {
                    $error = 'Gagal menambahkan motor!';
                }
            }
        }
        
        require_once 'views/layouts/header.php';
        ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0"><i class="fas fa-plus"></i> Tambah Motor Baru</h4>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($error)): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Merk</label>
                                        <input type="text" name="merk" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Model</label>
                                        <input type="text" name="model" class="form-control" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Tahun</label>
                                        <input type="number" name="tahun" class="form-control" min="2000" max="2024" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Warna</label>
                                        <input type="text" name="warna" class="form-control" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Harga Sewa per Hari</label>
                                        <input type="number" name="harga_sewa" class="form-control" min="0" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="tersedia">Tersedia</option>
                                            <option value="disewa">Disewa</option>
                                            <option value="servis">Servis</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="<?php echo BASE_URL; ?>motor" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once 'views/layouts/footer.php';
    }

    public function edit($id = null) {
        $this->checkAdmin();
        
        if (!$id) {
            header('Location: ' . BASE_URL . 'motor');
            exit();
        }
        
        $db = $this->getDatabase();
        require_once 'models/Motor.php';
        
        $motor = new Motor($db);
        $stmt = $motor->getById($id);
        $motor_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$motor_data) {
            $_SESSION['error'] = 'Motor tidak ditemukan!';
            header('Location: ' . BASE_URL . 'motor');
            exit();
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $merk = $_POST['merk'] ?? '';
            $model = $_POST['model'] ?? '';
            $tahun = $_POST['tahun'] ?? '';
            $warna = $_POST['warna'] ?? '';
            $harga_sewa = $_POST['harga_sewa'] ?? '';
            $status = $_POST['status'] ?? 'tersedia';
            $deskripsi = $_POST['deskripsi'] ?? '';
            
            if (empty($merk) || empty($model) || empty($tahun) || empty($warna) || empty($harga_sewa)) {
                $error = 'Semua field wajib diisi!';
            } else {
                $motor->id = $id;
                $motor->merk = $merk;
                $motor->model = $model;
                $motor->tahun = $tahun;
                $motor->warna = $warna;
                $motor->harga_sewa = $harga_sewa;
                $motor->status = $status;
                $motor->deskripsi = $deskripsi;
                
                if ($motor->update()) {
                    $_SESSION['success'] = 'Motor berhasil diperbarui!';
                    header('Location: ' . BASE_URL . 'motor');
                    exit();
                } else {
                    $error = 'Gagal memperbarui motor!';
                }
            }
        }
        
        require_once 'views/layouts/header.php';
        ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Motor</h4>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($error)): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Merk</label>
                                        <input type="text" name="merk" class="form-control" 
                                               value="<?php echo htmlspecialchars($motor_data['merk']); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Model</label>
                                        <input type="text" name="model" class="form-control" 
                                               value="<?php echo htmlspecialchars($motor_data['model']); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Tahun</label>
                                        <input type="number" name="tahun" class="form-control" 
                                               value="<?php echo $motor_data['tahun']; ?>" min="2000" max="2024" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Warna</label>
                                        <input type="text" name="warna" class="form-control" 
                                               value="<?php echo htmlspecialchars($motor_data['warna']); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Harga Sewa per Hari</label>
                                        <input type="number" name="harga_sewa" class="form-control" 
                                               value="<?php echo $motor_data['harga_sewa']; ?>" min="0" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="tersedia" <?php echo $motor_data['status'] == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                                            <option value="disewa" <?php echo $motor_data['status'] == 'disewa' ? 'selected' : ''; ?>>Disewa</option>
                                            <option value="servis" <?php echo $motor_data['status'] == 'servis' ? 'selected' : ''; ?>>Servis</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="3"><?php echo htmlspecialchars($motor_data['deskripsi']); ?></textarea>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="<?php echo BASE_URL; ?>motor" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once 'views/layouts/footer.php';
    }

    public function show($id = null) {
        $this->checkAuth();
        
        if (!$id) {
            header('Location: ' . BASE_URL . 'motor');
            exit();
        }
        
        $db = $this->getDatabase();
        require_once 'models/Motor.php';
        
        $motor = new Motor($db);
        $stmt = $motor->getById($id);
        $motor_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$motor_data) {
            $_SESSION['error'] = 'Motor tidak ditemukan!';
            header('Location: ' . BASE_URL . 'motor');
            exit();
        }
        
        require_once 'views/layouts/header.php';
        ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="mb-0"><i class="fas fa-info-circle"></i> Detail Motor</h4>
                                <span class="badge bg-<?php 
                                    echo $motor_data['status'] == 'tersedia' ? 'success' : 
                                        ($motor_data['status'] == 'disewa' ? 'danger' : 'warning'); 
                                ?>">
                                    <?php echo ucfirst($motor_data['status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-primary"><?php echo htmlspecialchars($motor_data['merk'] . ' ' . $motor_data['model']); ?></h5>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Tahun</th>
                                            <td><?php echo $motor_data['tahun']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Warna</th>
                                            <td><?php echo htmlspecialchars($motor_data['warna']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Harga Sewa</th>
                                            <td class="text-success fw-bold">Rp <?php echo number_format($motor_data['harga_sewa'], 0, ',', '.'); ?> /hari</td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $motor_data['status'] == 'tersedia' ? 'success' : 
                                                        ($motor_data['status'] == 'disewa' ? 'danger' : 'warning'); 
                                                ?>">
                                                    <?php echo ucfirst($motor_data['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary">Deskripsi</h6>
                                    <p><?php echo nl2br(htmlspecialchars($motor_data['deskripsi'])); ?></p>
                                    
                                    <?php if($motor_data['status'] == 'tersedia'): ?>
                                        <div class="alert alert-success">
                                            <i class="fas fa-check-circle"></i> Motor ini tersedia untuk disewa.
                                        </div>
                                    <?php elseif($motor_data['status'] == 'disewa'): ?>
                                        <div class="alert alert-danger">
                                            <i class="fas fa-times-circle"></i> Motor ini sedang disewa.
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-warning">
                                            <i class="fas fa-wrench"></i> Motor ini sedang dalam perawatan.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <a href="<?php echo BASE_URL; ?>motor" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                                </a>
                                
                                <?php if($_SESSION['role'] == 'admin'): ?>
                                    <a href="<?php echo BASE_URL; ?>motor/edit/<?php echo $motor_data['id']; ?>" 
                                       class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once 'views/layouts/footer.php';
    }

    public function delete($id = null) {
        $this->checkAdmin();
        
        if (!$id) {
            header('Location: ' . BASE_URL . 'motor');
            exit();
        }
        
        $db = $this->getDatabase();
        require_once 'models/Motor.php';
        
        $motor = new Motor($db);
        $motor->id = $id;
        
        if ($motor->delete()) {
            $_SESSION['success'] = 'Motor berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus motor!';
        }
        
        header('Location: ' . BASE_URL . 'motor');
        exit();
    }
}
?>
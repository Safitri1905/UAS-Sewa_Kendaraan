<?php
class AuthController {
    
    private function getDatabase() {
        require_once 'config/database.php';
        $database = new Database();
        return $database->getConnection();
    }

    public function index() {
        $this->login();
    }

    public function login() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                $error = 'Username dan password harus diisi!';
            } else {
                $db = $this->getDatabase();
                
                // Untuk demo, kita gunakan hardcoded users
                if ($username == 'admin' && $password == 'admin123') {
                    $_SESSION['user_id'] = 1;
                    $_SESSION['username'] = 'admin';
                    $_SESSION['role'] = 'admin';
                    $_SESSION['logged_in'] = true;
                    header('Location: ' . BASE_URL . 'motor');
                    exit();
                } 
                elseif ($username == 'user1' && $password == 'user123') {
                    $_SESSION['user_id'] = 2;
                    $_SESSION['username'] = 'user1';
                    $_SESSION['role'] = 'user';
                    $_SESSION['logged_in'] = true;
                    header('Location: ' . BASE_URL . 'motor');
                    exit();
                }
                else {
                    $error = 'Username atau password salah!';
                }
            }
        }
        
        require_once 'views/layouts/header.php';
        ?>
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0"><i class="fas fa-sign-in-alt"></i> Login</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if(!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                           required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </button>
                            </div>
                            
                            <div class="text-center mt-3">
                                <a href="<?php echo BASE_URL; ?>auth/register" class="text-decoration-none">
                                    Belum punya akun? Daftar disini
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once 'views/layouts/footer.php';
    }

    public function register() {
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $email = $_POST['email'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if (empty($username) || empty($password) || empty($email) || empty($confirm_password)) {
                $error = 'Semua field harus diisi!';
            } elseif ($password !== $confirm_password) {
                $error = 'Password tidak cocok!';
            } elseif (strlen($password) < 6) {
                $error = 'Password minimal 6 karakter!';
            } else {
                $db = $this->getDatabase();
                require_once 'models/User.php';
                
                $user = new User($db);
                $user->username = $username;
                $user->password = $password;
                $user->email = $email;
                $user->role = 'user';
                
                // Cek apakah username sudah ada
                $check = $db->prepare("SELECT id FROM users WHERE username = ?");
                $check->execute([$username]);
                
                if ($check->rowCount() > 0) {
                    $error = 'Username sudah digunakan!';
                } else {
                    if ($user->create()) {
                        $success = 'Registrasi berhasil! Silakan login.';
                    } else {
                        $error = 'Registrasi gagal! Silakan coba lagi.';
                    }
                }
            }
        }
        
        require_once 'views/layouts/header.php';
        ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0"><i class="fas fa-user-plus"></i> Register</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if(!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if(!empty($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" id="username" name="username" 
                                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                               required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                               required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="confirm_password" 
                                               name="confirm_password" required minlength="6">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus"></i> Register
                                </button>
                                <a href="<?php echo BASE_URL; ?>auth/login" class="btn btn-outline-secondary">
                                    <i class="fas fa-sign-in-alt"></i> Sudah punya akun? Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once 'views/layouts/footer.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . 'auth/login');
        exit();
    }
}
?>
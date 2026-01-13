<?php
class HomeController {
    public function index() {
        // If logged in, redirect to motor page
        if (isset($_SESSION['logged_in'])) {
            header('Location: ' . BASE_URL . 'motor');
            exit();
        }
        
        require_once 'views/layouts/header.php';
        ?>
        <div class="container">
            <div class="text-center py-5">
                <h1 class="display-4 text-primary mb-4">
                    <i class="fas fa-motorcycle"></i> Sewa Motor Online
                </h1>
                <p class="lead mb-4">
                    Sistem penyewaan motor terpercaya dengan berbagai pilihan terbaik.
                </p>
                
                <div class="row mt-5 justify-content-center">
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 border-primary">
                            <div class="card-body text-center">
                                <i class="fas fa-bolt fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Cepat</h5>
                                <p class="card-text">Proses sewa mudah dan cepat.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 border-danger">
                            <div class="card-body text-center">
                                <i class="fas fa-shield-alt fa-3x text-danger mb-3"></i>
                                <h5 class="card-title">Aman</h5>
                                <p class="card-text">Transaksi aman terjamin.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 border-primary">
                            <div class="card-body text-center">
                                <i class="fas fa-motorcycle fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Lengkap</h5>
                                <p class="card-text">Berbagai pilihan motor.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 border-success">
                            <div class="card-body text-center">
                                <i class="fas fa-headset fa-3x text-success mb-3"></i>
                                <h5 class="card-title">Support</h5>
                                <p class="card-text">Customer service 24/7.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5">
                    <a href="<?php echo BASE_URL; ?>auth/login" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-sign-in-alt"></i> Login Sekarang
                    </a>
                    <a href="<?php echo BASE_URL; ?>auth/register" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-user-plus"></i> Daftar Akun
                    </a>
                </div>
                
                <div class="mt-5 alert alert-info">
                    <h5><i class="fas fa-info-circle"></i> Akun Demo:</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Admin:</strong><br>
                            Username: <code>admin</code><br>
                            Password: <code>admin123</code></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>User:</strong><br>
                            Username: <code>user1</code><br>
                            Password: <code>user123</code></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once 'views/layouts/footer.php';
    }
}
?>
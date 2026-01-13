<?php $title = 'Beranda'; ?>
<div class="text-center py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="display-4 text-primary mb-4">
                <i class="fas fa-motorcycle"></i> Selamat Datang di Sewa Motor
            </h1>
            <p class="lead mb-4">
                Sistem penyewaan kendaraan motor online yang mudah, cepat, dan terpercaya. 
                Temukan motor impian Anda dan sewa sekarang juga!
            </p>
            
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-primary">
                        <div class="card-body text-center">
                            <i class="fas fa-bolt fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Cepat</h5>
                            <p class="card-text">Proses sewa yang cepat dan mudah dalam beberapa menit saja.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-danger">
                        <div class="card-body text-center">
                            <i class="fas fa-shield-alt fa-3x text-danger mb-3"></i>
                            <h5 class="card-title">Aman</h5>
                            <p class="card-text">Sistem keamanan terjamin untuk kenyamanan bertransaksi.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-primary">
                        <div class="card-body text-center">
                            <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Lengkap</h5>
                            <p class="card-text">Berbagai pilihan motor dari berbagai merk terbaik.</p>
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
        </div>
    </div>
</div>
<?php 
$title = 'Daftar Motor';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary">
        <i class="fas fa-motorcycle"></i> Daftar Motor Tersedia
        <?php if(isset($search) && !empty($search)): ?>
            <small class="text-muted fs-5"> - Pencarian: "<?php echo htmlspecialchars($search); ?>"</small>
        <?php endif; ?>
    </h2>
    
    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <a href="<?php echo BASE_URL; ?>motor/create" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Tambah Motor
        </a>
    <?php endif; ?>
</div>

<!-- Search Form -->
<div class="card mb-4 border-primary">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>motor" class="row g-3">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Cari motor berdasarkan merk, model, warna, atau tahun..." 
                           value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Cari
                </button>
                <?php if(isset($search) && !empty($search)): ?>
                    <a href="<?php echo BASE_URL; ?>motor" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="fas fa-times"></i> Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Info Pagination -->
<?php if(isset($total) && $total > 0): ?>
<div class="alert alert-info d-flex justify-content-between align-items-center">
    <div>
        <i class="fas fa-info-circle"></i> 
        Menampilkan data <strong><?php echo min(($page-1)*$limit + 1, $total); ?></strong> 
        sampai <strong><?php echo min($page*$limit, $total); ?></strong> 
        dari <strong><?php echo $total; ?></strong> data motor
    </div>
    <div class="badge bg-primary fs-6">
        Halaman <?php echo $page; ?> dari <?php echo $total_pages; ?>
    </div>
</div>
<?php endif; ?>

<!-- Motor List -->
<?php if(empty($motors)): ?>
    <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
        <h4>Tidak ada data motor yang ditemukan</h4>
        <?php if(isset($search) && !empty($search)): ?>
            <p>Silakan coba dengan kata kunci pencarian yang lain.</p>
        <?php else: ?>
            <p>Silakan tambahkan data motor baru.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach($motors as $motor): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 text-primary"><?php echo htmlspecialchars($motor['merk'] . ' ' . $motor['model']); ?></h5>
                            <span class="status-badge bg-<?php echo $motor['status']; ?>">
                                <?php echo ucfirst($motor['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="motor-info mb-3">
                            <div class="row">
                                <div class="col-6">
                                    <p class="mb-2"><i class="fas fa-calendar text-primary"></i> <strong>Tahun:</strong></p>
                                    <p class="mb-2"><i class="fas fa-palette text-primary"></i> <strong>Warna:</strong></p>
                                    <p class="mb-0"><i class="fas fa-tag text-primary"></i> <strong>Harga:</strong></p>
                                </div>
                                <div class="col-6">
                                    <p class="mb-2"><?php echo htmlspecialchars($motor['tahun']); ?></p>
                                    <p class="mb-2"><?php echo htmlspecialchars($motor['warna']); ?></p>
                                    <p class="mb-0 text-success fw-bold">Rp <?php echo number_format($motor['harga_sewa'], 0, ',', '.'); ?>/hari</p>
                                </div>
                            </div>
                        </div>
                        
                        <p class="card-text">
                            <?php 
                            $deskripsi = $motor['deskripsi'];
                            if(strlen($deskripsi) > 100) {
                                echo substr(htmlspecialchars($deskripsi), 0, 100) . '...';
                            } else {
                                echo htmlspecialchars($deskripsi);
                            }
                            ?>
                        </p>
                    </div>
                    
                    <div class="card-footer bg-white border-top-0">
                        <div class="d-flex justify-content-between">
                            <a href="<?php echo BASE_URL; ?>motor/show/<?php echo $motor['id']; ?>" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <div>
                                    <a href="<?php echo BASE_URL; ?>motor/edit/<?php echo $motor['id']; ?>" 
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>motor/delete/<?php echo $motor['id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
    
    <!-- PAGINATION COMPONENT -->
    <?php if($total_pages > 1): ?>
    <nav aria-label="Page navigation" class="mt-5">
        <ul class="pagination justify-content-center">
            <!-- First Page -->
            <?php if($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo BASE_URL; ?>motor?page=1&search=<?php echo urlencode($search); ?>">
                        <i class="fas fa-angle-double-left"></i> First
                    </a>
                </li>
            <?php else: ?>
                <li class="page-item disabled">
                    <span class="page-link"><i class="fas fa-angle-double-left"></i> First</span>
                </li>
            <?php endif; ?>
            
            <!-- Previous Page -->
            <?php if($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo BASE_URL; ?>motor?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">
                        <i class="fas fa-angle-left"></i> Prev
                    </a>
                </li>
            <?php else: ?>
                <li class="page-item disabled">
                    <span class="page-link"><i class="fas fa-angle-left"></i> Prev</span>
                </li>
            <?php endif; ?>
            
            <!-- Page Numbers -->
            <?php 
            // Tentukan range halaman yang ditampilkan
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            // Jika di awal, tampilkan lebih banyak halaman setelahnya
            if ($start_page == 1) {
                $end_page = min($total_pages, 5);
            }
            
            // Jika di akhir, tampilkan lebih banyak halaman sebelumnya
            if ($end_page == $total_pages) {
                $start_page = max(1, $total_pages - 4);
            }
            
            for ($i = $start_page; $i <= $end_page; $i++): 
            ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a class="page-link" href="<?php echo BASE_URL; ?>motor?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>
            
            <!-- Next Page -->
            <?php if($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo BASE_URL; ?>motor?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">
                        Next <i class="fas fa-angle-right"></i>
                    </a>
                </li>
            <?php else: ?>
                <li class="page-item disabled">
                    <span class="page-link">Next <i class="fas fa-angle-right"></i></span>
                </li>
            <?php endif; ?>
            
            <!-- Last Page -->
            <?php if($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo BASE_URL; ?>motor?page=<?php echo $total_pages; ?>&search=<?php echo urlencode($search); ?>">
                        Last <i class="fas fa-angle-double-right"></i>
                    </a>
                </li>
            <?php else: ?>
                <li class="page-item disabled">
                    <span class="page-link">Last <i class="fas fa-angle-double-right"></i></span>
                </li>
            <?php endif; ?>
        </ul>
        
        <!-- Page Info -->
        <div class="text-center mt-2">
            <small class="text-muted">
                Go to page: 
                <form method="GET" action="<?php echo BASE_URL; ?>motor" class="d-inline">
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    <input type="number" name="page" min="1" max="<?php echo $total_pages; ?>" 
                           value="<?php echo $page; ?>" style="width: 60px;" class="form-control d-inline">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Go</button>
                </form>
            </small>
        </div>
    </nav>
    <?php endif; ?>
    <!-- END PAGINATION -->
    
<?php endif; ?>

<!-- Summary -->
<div class="card mt-4 border-info">
    <div class="card-body">
        <h5 class="card-title text-info"><i class="fas fa-chart-bar"></i> Statistik Motor</h5>
        <div class="row text-center">
            <div class="col-md-3">
                <div class="p-3 border rounded bg-light">
                    <h3 class="text-primary"><?php echo isset($total) ? $total : 0; ?></h3>
                    <p class="mb-0">Total Motor</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 border rounded bg-success bg-opacity-10">
                    <h3 class="text-success">
                        <?php 
                        if(isset($motors)) {
                            $tersedia = 0;
                            foreach($motors as $m) {
                                if($m['status'] == 'tersedia') $tersedia++;
                            }
                            echo $tersedia;
                        } else {
                            echo 0;
                        }
                        ?>
                    </h3>
                    <p class="mb-0">Tersedia</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 border rounded bg-danger bg-opacity-10">
                    <h3 class="text-danger">
                        <?php 
                        if(isset($motors)) {
                            $disewa = 0;
                            foreach($motors as $m) {
                                if($m['status'] == 'disewa') $disewa++;
                            }
                            echo $disewa;
                        } else {
                            echo 0;
                        }
                        ?>
                    </h3>
                    <p class="mb-0">Disewa</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 border rounded bg-warning bg-opacity-10">
                    <h3 class="text-warning">
                        <?php 
                        if(isset($motors)) {
                            $servis = 0;
                            foreach($motors as $m) {
                                if($m['status'] == 'servis') $servis++;
                            }
                            echo $servis;
                        } else {
                            echo 0;
                        }
                        ?>
                    </h3>
                    <p class="mb-0">Servis</p>
                </div>
            </div>
        </div>
    </div>
</div>
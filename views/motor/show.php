<?php $title = 'Detail Motor'; ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-info-circle"></i> Detail Motor
                    </h4>
                    <span class="status-badge bg-<?php echo $motor_data['status']; ?>">
                        <?php echo ucfirst($motor_data['status']); ?>
                    </span>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="text-primary border-bottom pb-2"><?php echo $motor_data['merk'] . ' ' . $motor_data['model']; ?></h5>
                        
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%"><i class="fas fa-calendar text-primary"></i> Tahun</th>
                                <td><?php echo $motor_data['tahun']; ?></td>
                            </tr>
                            <tr>
                                <th><i class="fas fa-palette text-primary"></i> Warna</th>
                                <td><?php echo $motor_data['warna']; ?></td>
                            </tr>
                            <tr>
                                <th><i class="fas fa-tag text-primary"></i> Harga Sewa</th>
                                <td class="text-success fw-bold">Rp <?php echo number_format($motor_data['harga_sewa'], 0, ',', '.'); ?> /hari</td>
                            </tr>
                            <tr>
                                <th><i class="fas fa-info-circle text-primary"></i> Status</th>
                                <td>
                                    <span class="status-badge bg-<?php echo $motor_data['status']; ?>">
                                        <?php echo ucfirst($motor_data['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-primary border-bottom pb-2">Deskripsi</h6>
                        <p class="text-muted"><?php echo nl2br($motor_data['deskripsi']); ?></p>
                        
                        <div class="mt-4">
                            <h6 class="text-primary border-bottom pb-2">Informasi Status</h6>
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
                                    <i class="fas fa-wrench"></i> Motor ini sedang dalam perawatan/servis.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>motor" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                        </a>
                        
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                            <div>
                                <a href="<?php echo BASE_URL; ?>motor/edit/<?php echo $motor_data['id']; ?>" 
                                   class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
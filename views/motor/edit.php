<?php $title = 'Edit Motor'; ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> Edit Data Motor
                </h4>
            </div>
            <div class="card-body p-4">
                <?php if(isset($error) && !empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>motor/edit/<?php echo $motor_data['id']; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="merk" class="form-label">Merk Motor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="merk" name="merk" 
                                   value="<?php echo isset($_POST['merk']) ? $_POST['merk'] : $motor_data['merk']; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="model" name="model" 
                                   value="<?php echo isset($_POST['model']) ? $_POST['model'] : $motor_data['model']; ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="tahun" name="tahun" 
                                   value="<?php echo isset($_POST['tahun']) ? $_POST['tahun'] : $motor_data['tahun']; ?>" 
                                   min="2000" max="2024" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="warna" class="form-label">Warna <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="warna" name="warna" 
                                   value="<?php echo isset($_POST['warna']) ? $_POST['warna'] : $motor_data['warna']; ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga_sewa" class="form-label">Harga Sewa per Hari (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="harga_sewa" name="harga_sewa" 
                                   value="<?php echo isset($_POST['harga_sewa']) ? $_POST['harga_sewa'] : $motor_data['harga_sewa']; ?>" 
                                   min="0" step="1000" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="tersedia" <?php echo ((isset($_POST['status']) && $_POST['status'] == 'tersedia') || $motor_data['status'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="disewa" <?php echo ((isset($_POST['status']) && $_POST['status'] == 'disewa') || $motor_data['status'] == 'disewa') ? 'selected' : ''; ?>>Disewa</option>
                                <option value="servis" <?php echo ((isset($_POST['status']) && $_POST['status'] == 'servis') || $motor_data['status'] == 'servis') ? 'selected' : ''; ?>>Servis</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?php echo isset($_POST['deskripsi']) ? $_POST['deskripsi'] : $motor_data['deskripsi']; ?></textarea>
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
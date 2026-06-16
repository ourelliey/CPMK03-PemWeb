<h4>Edit Alumni</h4>
<a href="<?php echo site_url('alumni'); ?>" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card">
    <div class="card-body">
        <form action="<?php echo site_url('alumni/update/'.$alumni['id']); ?>" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>NIM <span class="text-danger">*</span></label>
                    <input type="text" name="nim" class="form-control" value="<?php echo $alumni['nim']; ?>">
                    <?php echo form_error('nim', '<small class="text-danger">', '</small>'); ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $alumni['nama']; ?>">
                    <?php echo form_error('nama', '<small class="text-danger">', '</small>'); ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Angkatan <span class="text-danger">*</span></label>
                    <input type="number" name="angkatan" class="form-control" value="<?php echo $alumni['angkatan']; ?>">
                    <?php echo form_error('angkatan', '<small class="text-danger">', '</small>'); ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jurusan <span class="text-danger">*</span></label>
                    <input type="text" name="jurusan" class="form-control" value="<?php echo $alumni['jurusan']; ?>">
                    <?php echo form_error('jurusan', '<small class="text-danger">', '</small>'); ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?php echo $alumni['no_hp']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $alumni['email']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Pekerjaan</label>
                    <input type="text" name="pekerjaan" class="form-control" value="<?php echo $alumni['pekerjaan']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Perusahaan</label>
                    <input type="text" name="perusahaan" class="form-control" value="<?php echo $alumni['perusahaan']; ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-warning">Update</button>
        </form>
    </div>
</div>
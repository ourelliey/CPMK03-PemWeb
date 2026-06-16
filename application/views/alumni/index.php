<h4>Data Alumni</h4>
<a href="<?php echo site_url('alumni/tambah'); ?>" class="btn btn-success mb-3">+ Tambah Alumni</a>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Angkatan</th>
            <th>Jurusan</th>
            <th>No HP</th>
            <th>Email</th>
            <th>Pekerjaan</th>
            <th>Perusahaan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($alumni)): ?>
            <?php $no = 1; foreach ($alumni as $a): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $a['nim']; ?></td>
                <td><?php echo $a['nama']; ?></td>
                <td><?php echo $a['angkatan']; ?></td>
                <td><?php echo $a['jurusan']; ?></td>
                <td><?php echo $a['no_hp']; ?></td>
                <td><?php echo $a['email']; ?></td>
                <td><?php echo $a['pekerjaan']; ?></td>
                <td><?php echo $a['perusahaan']; ?></td>
                <td>
                    <a href="<?php echo site_url('alumni/edit/'.$a['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?php echo site_url('alumni/hapus/'.$a['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="10" class="text-center">Belum ada data alumni</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php $this->load->view('templates/header', ['title' => 'Edit Data p3mi']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Edit Data Perusahaan Penempatan Pekerja Migran Indonesia (P3MI)</h2>

    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Form Edit Data P3MI</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('p3mi/edit/'.$p3mi['id_p3mi']); ?>" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_p3mi" class="form-label">Nama P3MI</label>
                            <input type="text" class="form-control" id="nama_p3mi" name="nama_p3mi" value="<?= $p3mi['nama_p3mi']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email" value="<?= $p3mi['email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="sip3mi" class="form-label">SIP3MI</label>
                            <input type="text" class="form-control" id="sip3mi" name="sip3mi" value="<?= $p3mi['sip3mi']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Kontak</label>
                            <input type="text" class="form-control" id="kontak" name="kontak" value="<?= $p3mi['kontak']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" required><?= $p3mi['alamat']; ?></textarea>
                        </div>

                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('p3mi'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="fas fa-save"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

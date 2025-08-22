<?php $this->load->view('templates/header', ['title' => 'Tambah Data p3mi']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Tambah Data Perusahaan Penempatan Pekerja Migran Indonesia (P3MI)</h2>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Tambah Data P3MI</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('p3mi/tambah'); ?>" method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_p3mi" class="form-label">Nama P3MI</label>
                            <input type="text" class="form-control" id="nama_p3mi" name="nama_p3mi" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="emai" required>
                        </div>
                        <div class="mb-3">
                            <label for="sip3mi" class="form-label">SIP3MI</label>
                            <input type="text" class="form-control" id="sip3mi" name="sip3mi" required>
                        </div>
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Kontak</label>
                            <input type="text" class="form-control" id="kontak" name="kontak" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" required></textarea>
                        </div>

                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('p3mi'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

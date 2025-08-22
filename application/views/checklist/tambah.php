<?php $this->load->view('templates/header', ['title' => 'Data CPMI']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container">
    <h2>Tambah Checklist Berkas</h2>
    <form action="<?= base_url('checklist/simpan') ?>" method="post">
        <div class="form-group">
            <label for="id_cpmi">Nama CPMI</label>
            <select name="id_cpmi" id="id_cpmi" class="form-control" required>
                <option value="">-- Pilih CPMI --</option>
                <?php foreach ($cpmi as $row) : ?>
                    <option value="<?= $row['id_cpmi'] ?>"><?= $row['nama_cpmi'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <label>Berkas yang Diserahkan:</label>
        <?php
        $berkas = [
            'ektp' => 'E-KTP',
            'fotocopi_kk' => 'Fotokopi KK',
            'fotocopi_akte_lahir' => 'Fotokopi Akte Lahir',
            'fotocopi_surat_nikah' => 'Fotokopi Surat Nikah',
            'fotocopy_sertifikat_kompetensi' => 'Fotokopi Sertifikat Kompetensi',
            'surat_izin_keluarga' => 'Surat Izin Keluarga',
            'perjanjian_penempatan' => 'Perjanjian Penempatan',
            'surat_pernyataan_cpmi' => 'Surat Pernyataan CPMI'
        ];
        ?>

        <?php foreach ($berkas as $key => $label) : ?>
            <div class="form-check">
                <input class="form-check-input berkas-checkbox" type="checkbox" name="<?= $key ?>" value="1" id="<?= $key ?>">
                <label class="form-check-label" for="<?= $key ?>"><?= $label ?></label>
            </div>
        <?php endforeach; ?>

        <!-- Kolom Catatan, defaultnya tersembunyi -->
        <div class="form-group" id="catatan-container" style="display: none;">
            <label for="catatan">Catatan (Jika ada)</label>
            <textarea name="catatan" id="catatan" class="form-control"></textarea>
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= base_url('checklist'); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Data
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let checkboxes = document.querySelectorAll('.berkas-checkbox');
        let catatanContainer = document.getElementById('catatan-container');

        function cekBerkas() {
            let totalBerkas = <?= count($berkas) ?>;
            let checkedCount = document.querySelectorAll('.berkas-checkbox:checked').length;
            
            // Jika semua berkas dicentang, sembunyikan catatan
            catatanContainer.style.display = (checkedCount < totalBerkas) ? 'block' : 'none';
        }

        // Event listener untuk setiap checkbox
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', cekBerkas);
        });

        // Pengecekan awal saat halaman dimuat
        cekBerkas();
    });
</script>

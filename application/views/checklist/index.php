<?php $this->load->view('templates/header', ['title' => 'Data CPMI']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container">
    <h2>Checklist Berkas</h2>
    <a href="<?= base_url('checklist/tambah') ?>" class="btn btn-primary mb-3">Tambah Checklist</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama CPMI</th>
                <th>Status</th>
                <th>Berkas Tidak Lengkap</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($checklist as $c) : ?>
                <tr>
                    <td><?= $c->nama_cpmi ?></td>
                    <td>
                        <a href="<?= base_url('checklist/edit/'.$c->id_checklist) ?>" 
                        class="btn <?= ($c->total == 8) ? 'btn-success' : 'btn-warning' ?>">
                            <?= ($c->total == 8) ? 'Lengkap' : 'Belum Lengkap' ?>
                        </a>
                    </td>

                    <td>
                        <?php
                            $berkas = ['ektp', 'fotocopi_kk', 'fotocopi_akte_lahir', 'fotocopi_surat_nikah', 'fotocopy_sertifikat_kompetensi', 'surat_izin_keluarga', 'perjanjian_penempatan', 'surat_pernyataan_cpmi'];
                            $kurang = [];
                            foreach ($berkas as $b) {
                                if ($c->$b == 0) $kurang[] = ucfirst(str_replace('_', ' ', $b));
                            }
                            echo $kurang ? implode(', ', $kurang) : '-';
                        ?>
                    </td>
                    <td>
                        <?= !empty($c->catatan) ? $c->catatan : 'Tidak ada catatan'; ?>
                    </td>

                    <td>
                        <a href="<?= base_url('checklist/hapus/'.$c->id_checklist) ?>" class="btn btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $this->load->view('templates/header', ['title' => 'Data CPMI']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-5">
	<h2>Daftar Surat Pernyataan</h2>
	<a href="<?= base_url('suratpernyataan/tambah'); ?>" class="btn btn-primary mb-3">Tambah Surat</a>
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Nama CPMI</th>
				<th>Negara Tujuan</th>
				<th>Biaya Penempatan</th>
				<th>Cara Pembayaran</th>
				<th>Masa Kontrak</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			<?php $no = 1;
			foreach ($suratpernyataan as $s): ?>
				<tr>
					<td><?= $no++; ?></td>
					<td><?= $s['nama_cpmi']; ?></td>
					<td><?= $s['negara_tujuan']; ?></td>
					<td><?= $s['biaya_penempatan']; ?></td>
					<td class="text-center"><?= $s['cara_membayar'] ?? '-' ?></td>
					<td><?= $s['masa_kontrak']; ?> Tahun</td>
					<td>
						<a href="<?= base_url('suratpernyataan/edit/' . $s['id_surat']); ?>"
							class="btn btn-warning">Edit</a>
						<a href="<?= base_url('suratpernyataan/delete/' . $s['id_surat']); ?>" class="btn btn-danger"
							onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
						<?php $cetakLink = $s['biaya_penempatan'] == 'Ya' ? base_url('suratpernyataan/cetak_ada/' . $s['id_surat']) : base_url('suratpernyataan/cetak_tidak_ada/' . $s['id_surat']); ?>
						<a href="<?= $cetakLink ?>" class="btn btn-primary">Cetak</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>

<?php $this->load->view('templates/footer'); ?>
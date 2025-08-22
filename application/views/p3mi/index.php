<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
	<h2 class="text-center">Data Perusahaan Penempatan Pekerja Migran Indonesia (P3MI)</h2>

	<?php if ($this->session->userdata('role') === 'admin'): ?>
		<!-- Tombol Tambah Data -->
		<div class="d-flex justify-content-end mb-3">
			<a href="<?= base_url('p3mi/tambah'); ?>" class="btn btn-primary">
				<i class="fas fa-plus"></i> Tambah Data P3MI
			</a>
		</div>
	<?php endif; ?>

	<!-- Tabel Data p3mi -->
	<div class="card shadow">
		<div class="card-header bg-primary text-white">
			<h5 class="mb-0">Daftar P3MI</h5>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-striped table-hover">
					<thead class="bg-dark text-white">
						<tr>
							<th>No</th>
							<th>Nama P3MI</th>
							<th>Email</th>
							<th>SIP3MI</th>
							<th>Kontak</th>
							<th>Alamat</th>
							<?php if ($this->session->userdata('role') === 'admin'): ?>
								<th>Aksi</th>
							<?php endif; ?>
						</tr>
					</thead>
					<tbody>
						<?php $no = 1;
						foreach ($p3mi as $row): ?>
							<tr>
								<td><?= $no++; ?></td>
								<td><?= $row['nama_p3mi']; ?></td>
								<td><?= $row['email']; ?></td>
								<td><?= $row['sip3mi']; ?></td>
								<td><?= $row['kontak']; ?></td>
								<td><?= $row['alamat']; ?></td>
								<?php if ($this->session->userdata('role') === 'admin'): ?>
									<td>
										<a href="<?= base_url('p3mi/edit/' . $row['id_p3mi']); ?>"
											class="btn btn-sm btn-warning">
											<i class="fas fa-edit"></i> Edit
										</a>
										<a href="<?= base_url('p3mi/hapus/' . $row['id_p3mi']); ?>"
											class="btn btn-sm btn-danger"
											onclick="return confirm('Yakin ingin menghapus?');">
											<i class="fas fa-trash"></i> Hapus
										</a>
									</td>
								<?php endif; ?>
							</tr>
						<?php endforeach; ?>
						<?php if (empty($p3mi)): ?>
							<tr>
								<td colspan="16" class="text-center">Data P3MI tidak tersedia</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
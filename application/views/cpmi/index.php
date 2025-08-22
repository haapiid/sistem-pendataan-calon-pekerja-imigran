<?php $this->load->view('templates/header', ['title' => 'Data CPMI']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
	<h2 class="text-center">Data Calon Pekerja Migran Indonesia (CPMI)</h2>

	<!-- Form Pencarian -->
	<form method="get" action="<?= base_url('cpmi'); ?>" class="mb-3">
		<div class="input-group">
			<input type="text" class="form-control" name="search"
				placeholder="Cari Nama, NIK, Negara Tujuan, Status Verifikasi (Sudah, Belum, Tidak) atau Status Checklist"
				value="<?= isset($keyword) ? htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') : ''; ?>">
			<div class="input-group-append">
				<button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
				<a href="<?= base_url('cpmi'); ?>" class="btn btn-secondary">Reset</a>
			</div>
		</div>
	</form>

	<?php if ($this->session->userdata('role') === 'admin'): ?>
		<!-- Tombol Tambah Data -->
		<div class="d-flex justify-content-end mb-3">
			<a href="<?= base_url('cpmi/tambah'); ?>" class="btn btn-primary">
				<i class="fas fa-plus"></i> Tambah Data CPMI
			</a>
		</div>
	<?php endif; ?>

	<!-- Tabel Data CPMI -->
	<div class="card shadow">
		<div class="card-header bg-primary text-white">
			<h5 class="mb-0">Daftar CPMI</h5>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-striped table-hover">
					<thead class="bg-dark text-white">
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>NIK</th>
							<th>Tempat Tanggal Lahir</th>
							<th>JK</th>
							<th>Alamat</th>
							<th>Agama</th>
							<th>Status Pernikahan</th>
							<th>Pekerjaan</th>
							<th>No. Telepon</th>
							<th>No. Telepon Keluarga</th>
							<th>Jenis Pekerjaan</th>
							<th>Pendidikan Terakhir</th>
							<th>Negara Tujuan</th>
							<th>Status Checklist</th>
							<th>Status Verifikasi</th>
							<th>Status Pengesahan</th>
							<th>Catatan</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php if (!empty($cpmi)): ?>
							<?php $no = $start + 1;
							foreach ($cpmi as $row): ?>
								<tr>
									<td><?= $no++ ?></td>
									<td><?= htmlspecialchars($row['nama_cpmi'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
									<td><?= htmlspecialchars($row['nik'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
									<td>
										<?= htmlspecialchars($row['tempat_lahir'] ?? '', ENT_QUOTES, 'UTF-8') ?>,
										<?= isset($row['tanggal_lahir']) ? date('d-m-Y', strtotime($row['tanggal_lahir'])) : '' ?>
									</td>
									<td><?= htmlspecialchars(($row['jk'] ?? '') === 'Laki-laki' ? 'L' : 'P', ENT_QUOTES, 'UTF-8'); ?>
									</td>
									<td>
										<?= htmlspecialchars($row['jalan'] ?? '', ENT_QUOTES, 'UTF-8') ?>,
										Kelurahan
										<?= htmlspecialchars($row['nama_kelurahan'] ?? '', ENT_QUOTES, 'UTF-8') ?>,
										Kecamatan
										<?= htmlspecialchars($row['nama_kecamatan'] ?? '', ENT_QUOTES, 'UTF-8') ?>
									</td>
									<td><?= htmlspecialchars($row['agama'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
									<td><?= htmlspecialchars($row['status_pernikahan'] ?? '', ENT_QUOTES, 'UTF-8') ?>
									</td>
									<td><?= htmlspecialchars($row['pekerjaan'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
									<td><?= htmlspecialchars($row['no_tlp'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
									<td>
										<?= htmlspecialchars($row['no_tlp_keluarga'] ?? '', ENT_QUOTES, 'UTF-8') ?> -
										<?= htmlspecialchars($row['hubungan_keluarga'] ?? '', ENT_QUOTES, 'UTF-8') ?>
									</td>
									<td><?= htmlspecialchars($row['jenis_pekerjaan'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
									<td><?= htmlspecialchars($row['pendidikan_terakhir'] ?? '', ENT_QUOTES, 'UTF-8') ?>
									</td>
									<td><?= htmlspecialchars($row['negara_tujuan'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
									<td>
										<a href="<?= base_url('cpmi/edit_checklist/' . ($row['id_cpmi'] ?? '')); ?>"
											class="btn btn-sm <?= ($row['status_checklist'] ?? '') == 'Lengkap' ? 'btn-success' : 'btn-danger'; ?>">
											<?= htmlspecialchars($row['status_checklist'] ?? '', ENT_QUOTES, 'UTF-8') ?>
										</a>
									</td>
									<td>
										<p
											class="fw-bold <?= ($row['status'] ?? '') === 'Sudah' ? 'text-success' : (($row['status'] ?? '') === 'Belum' ? 'text-warning' : 'text-danger') ?>">
											<?= htmlspecialchars(($row['status'] ?? '') . ' terverifikasi', ENT_QUOTES, 'UTF-8') ?>
										</p>
									</td>
									<td>
										<p
											class="fw-bold <?= ($row['status_pengesahan'] ?? '') === 'Disahkan' ? 'text-success' : (($row['status_pengesahan'] ?? '') === 'Belum' ? 'text-warning' : 'text-danger') ?>">
											<?= htmlspecialchars(($row['status_pengesahan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
										</p>
									</td>
									<td>
										<?php
										if (empty($row['catatan']) || trim($row['catatan'] ?? '') === '' || ($row['catatan'] ?? '') === '{}') {
											echo 'Tidak ada catatan';
										} else {
											$catatan = json_decode($row['catatan'] ?? '', true);

											if (json_last_error() === JSON_ERROR_NONE && is_array($catatan)) {
												$isAllEmpty = true;
												foreach ($catatan as $value) {
													if (!empty($value)) {
														$isAllEmpty = false;
														break;
													}
												}

												if ($isAllEmpty) {
													echo 'Tidak ada catatan';
												} else {
													echo '<ul>';
													foreach ($catatan as $key => $value) {
														if (!empty($value)) {
															echo '<li>' . ucfirst(str_replace('_', ' ', htmlspecialchars($key, ENT_QUOTES, 'UTF-8'))) . ': ' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</li>';
														}
													}
													echo '</ul>';
												}
											} else {
												echo 'Tidak ada catatan';
											}
										}
										?>
									</td>
									<?php if ($this->session->userdata('role') === 'admin'): ?>
										<td>
											<a href="<?= base_url('cpmi/edit/' . ($row['id_cpmi'] ?? '')); ?>"
												class="btn btn-sm btn-warning">
												<i class="fas fa-edit"></i> Edit
											</a>
											<a href="<?= base_url('cpmi/hapus/' . ($row['id_cpmi'] ?? '')); ?>"
												class="btn btn-sm btn-danger"
												onclick="return confirm('Yakin ingin menghapus?');">
												<i class="fas fa-trash"></i> Hapus
											</a>
											<a <?= ($row['status_checklist'] ?? '') == 'Belum Lengkap' || ($row['status'] ?? '') === 'Belum' || ($row['status'] ?? '') === 'Tidak' ? 'style="pointer-events: none; opacity: 0.6;" aria-disabled="true"' : '' ?>
												href="<?= base_url('cpmi/detail/' . ($row['id_cpmi'] ?? '')); ?>"
												class="btn btn-primary">Detail</a>
										</td>
									<?php elseif ($this->session->userdata('role') === 'fpk'): ?>
										<td>
											<button data-id="<?= $row['id_cpmi'] ?? '' ?>"
												class="tindakan btn btn-primary">Verifikasi/Tidak</button>
										</td>
									<?php elseif ($this->session->userdata('role') === 'kepala_bidang'): ?>
										<td>
											<button <?= ($row['status'] ?? '') === 'Belum' || ($row['status'] ?? '') === 'Tidak' ? 'disabled="disabled"' : '' ?> data-id="<?= $row['id_cpmi'] ?? '' ?>"
												class="pengesahan btn btn-primary">Pengesahan</button>
										</td>
									<?php endif; ?>
								</tr>
							<?php endforeach; ?>
						<?php else: ?>
							<tr>
								<td colspan="18" class="text-center">Tidak ada data tersedia</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<!-- Pagination -->
			<div class="d-flex justify-content-center">
				<?= $pagination ?? '' ?>
			</div>
		</div>
	</div>
</div>

<?php if ($this->session->userdata('role') === 'fpk' || $this->session->userdata('role') == 'kepala_bidang'): ?>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>

		document.addEventListener('DOMContentLoaded', function () {
			document.addEventListener('click', function (event) {
				if (event.target.classList.contains('tindakan')) {
					Swal.fire({
						title: "Verifikasi / Tidak?",
						text: "Pilih tindakan untuk data CPMI ini",
						icon: "question",
						showDenyButton: true,
						showCancelButton: true,
						confirmButtonText: "Verifikasi",
						denyButtonText: "Tolak",
						cancelButtonText: "Batal"
					}).then((result) => {
						if (result.isConfirmed) {
							updateStatus(event.target.dataset.id, "Sudah");
						} else if (result.isDenied) {
							updateStatus(event.target.dataset.id, "Tidak");
						}
					});
				}
			});

			document.addEventListener('click', function (event) {
				if (event.target.classList.contains('pengesahan')) {
					const id = event.target.dataset.id;
					Swal.fire({
						title: "Apakah Anda yakin?",
						text: "Data yang telah disahkan tidak bisa dikembalikan!",
						icon: "warning",
						showCancelButton: true,
						confirmButtonColor: "#3085d6",
						cancelButtonColor: "#d33",
						confirmButtonText: "Ya, Sahkan!"
					}).then((result) => {
						if (result.isConfirmed) {
							updatePengesahan(id, 'Disahkan');
						}
					});
				}
			});

			function updateStatus(id, value) {
				const formData = new FormData();
				formData.append('id_cpmi', id);
				formData.append('status', value);

				fetch(`<?= base_url('cpmi/updateStatus'); ?>`, {
					method: 'POST',
					body: formData,
					headers: {
						'X-Requested-With': 'XMLHttpRequest'
					}
				})
					.then(response => response.json())
					.then(data => {
						if (data.success) {
							Swal.fire({
								title: "Sukses!",
								text: "Data berhasil diperbarui.",
								icon: "success"
							}).then(() => {
								location.reload();
							});
						} else {
							Swal.fire({
								title: "Gagal!",
								text: "Gagal memperbarui data: " + (data.message || 'Tidak ada pesan error'),
								icon: "error"
							});
						}
					})
					.catch(error => {
						console.error('Error:', error);
						Swal.fire({
							title: "Error!",
							text: "Terjadi kesalahan saat mengupdate data.",
							icon: "error"
						});
					});
			}

			function updatePengesahan(id, value) {
				const form = new FormData;
				form.append('id_cpmi', id);
				form.append('pengesahan', value);

				fetch(`<?= base_url('cpmi/updatePengesahan'); ?>`, {
					method: 'POST',
					body: form,
					headers: {
						'X-Requested-With': 'XMLHttpRequest'
					}
				})
					.then(response => response.json())
					.then(data => {
						if (data.success) {
							Swal.fire({
								title: "Sukses!",
								text: "Data berhasil diperbarui.",
								icon: "success"
							}).then(() => {
								location.reload();
							});
						} else {
							Swal.fire({
								title: "Gagal!",
								text: "Gagal memperbarui data: " + (data.message || 'Tidak ada pesan error'),
								icon: "error"
							});
						}
					})
					.catch(error => {
						console.error('Error:', error);
						Swal.fire({
							title: "Error!",
							text: "Terjadi kesalahan saat mengupdate data.",
							icon: "error"
						});
					});
			}
		});
	</script>
<?php endif; ?>

<?php $this->load->view('templates/footer'); ?>
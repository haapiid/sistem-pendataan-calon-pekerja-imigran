<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
	<h2 class="mb-3">Laporan CPMI</h2>

	<!-- Form Pencarian -->
	<form method="get" action="<?= base_url('laporan/periode'); ?>" class="mb-3">
		<div class="input-group">
			<input type="text" class="form-control" name="search"
				placeholder="Cari Nama, NIK, Negara Tujuan, atau Status Checklist"
				value="<?= isset($keyword) ? htmlspecialchars($keyword) : ''; ?>">
			<div class="input-group-append">
				<button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
				<a href="<?= base_url('laporan/periode'); ?>" class="btn btn-secondary">Reset</a>
			</div>
		</div>
	</form>

	<!-- Form Filter periode dan Cetak -->
	<div class="card mb-4">
		<div class="card-body">
			<h5 class="card-title">Filter Laporan</h5>
			<form method="GET" action="<?= base_url('laporan/periode') ?>" id="filterForm">
				<div class="row g-3 align-items-end">
					<!-- Bulan Filter -->
					<div class="col-md-3">
						<label for="bulan" class="form-label">Bulan</label>
						<select name="bulan" class="form-control">
							<option value="">Semua Bulan</option>
							<?php for ($i = 1; $i <= 12; $i++): ?>
								<option value="<?= $i ?>" <?= ($bulan == $i) ? 'selected' : '' ?>>
									<?= date('F', mktime(0, 0, 0, $i, 1)) ?>
								</option>
							<?php endfor; ?>
						</select>
					</div>

					<!-- Tahun Filter -->
					<div class="col-md-3">
						<label for="tahun" class="form-label">Tahun</label>
						<input type="number" name="tahun" class="form-control" placeholder="Tahun" min="2000"
							max="<?= date('Y') + 1 ?>" value="<?= isset($tahun) ? $tahun : '' ?>">
					</div>

					<!-- Submit Button -->
					<div class="col-md-2">
						<button type="submit" class="btn btn-primary w-100">
							<i class="fas fa-filter me-1"></i> Filter
						</button>
					</div>

					<!-- Print Buttons -->
					<div class="col-md-4">
						<div class="d-flex flex-column">
							<a href="<?= base_url('laporan/export_pdf') ?>" class="btn btn-secondary mb-2">
								<i class="fas fa-print me-1"></i> Cetak Data
							</a>
							<a href="<?= base_url('laporan/rekap_bulanan_pdf') ?>"
								class="btn btn-outline-secondary mb-2">
								<i class="fas fa-print me-1"></i> Cetak Jumlah CPMI bulanan
							</a>
							<a href="<?= base_url('laporan/rekap_jumlah_perkategori_pdf') ?>"
								class="btn btn-outline-secondary">
								<i class="fas fa-calculator me-1"></i> Cetak Jumlah Per Kategori
							</a>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>

	<?php if (!empty($laporan)): ?>
		<div class="table-responsive">
			<table class="table table-bordered">
				<thead class="thead-dark">
					<tr>
						<th>No</th>
						<th>Nama</th>
						<th>NIK</th>
						<th>Jenis Kelamin</th>
						<th>No HP</th>
						<th>Pendidikan</th>
						<th>Tempat Lahir</th>
						<th>Tempat Tinggal</th>
						<th>P3MI</th>
						<th>Negara Tujuan</th>
						<th>Jabatan</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					<?php $no = 1;
					$jumlah_abk = 0;
					$jumlah_non_abk = 0;
					foreach ($laporan as $row):
						if (isset($row['jenis_pekerjaan']) && strtolower($row['jenis_pekerjaan']) == 'nelayan') {
							$jumlah_abk++;
						} else {
							$jumlah_non_abk++;
						}
						?>
						<tr>
							<td><?= $no++ ?></td>
							<td><?= htmlspecialchars($row['nama_cpmi'] ?? '-') ?></td>
							<td><?= htmlspecialchars($row['nik'] ?? '-') ?></td>
							<td><?= htmlspecialchars($row['jk'] ?? '-') ?></td>
							<td><?= htmlspecialchars($row['no_tlp'] ?? '-') ?></td>
							<td><?= htmlspecialchars($row['pendidikan_terakhir'] ?? '-') ?></td>
							<td>
								<?= htmlspecialchars($row['tempat_lahir'] ?? '', ENT_QUOTES, 'UTF-8') ?>,
								<?= isset($row['tanggal_lahir']) ? date('d-m-Y', strtotime($row['tanggal_lahir'])) : '' ?>
							</td>
							<td>
								<?= htmlspecialchars($row['jalan'] ?? '', ENT_QUOTES, 'UTF-8') ?>,
								Kelurahan
								<?= htmlspecialchars($row['kelurahan'] ?? '', ENT_QUOTES, 'UTF-8') ?>,
								Kecamatan
								<?= htmlspecialchars($row['kecamatan'] ?? '', ENT_QUOTES, 'UTF-8') ?>
							</td>
							<td><?= htmlspecialchars($row['nama_p3mi'] ?? '-') ?></td>
							<td><?= htmlspecialchars($row['negara_tujuan'] ?? '-') ?></td>
							<td><?= htmlspecialchars($row['jabatan'] ?? '-') ?></td>
							<td><?= htmlspecialchars('NEW') ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php else: ?>
		<div class="alert alert-warning">Tidak ada data untuk periode ini.</div>
	<?php endif; ?>

	<!-- Pagination -->
	<div class="d-flex justify-content-center mt-3">
		<?= $pagination ?>
	</div>

</div>

<?php $this->load->view('templates/footer'); ?>
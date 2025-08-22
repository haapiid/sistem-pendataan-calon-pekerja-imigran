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
			<th>Pekerjaan Dilamar</th>
		</tr>
	</thead>
	<tbody>
		<?php if (!empty($cpmi)): ?>
			<?php $no = 1;
			foreach ($cpmi as $row): ?>
				<tr>
					<td><?= $no++ ?></td>
					<td><?= htmlspecialchars($row['nama_cpmi'] ?? '', ENT_QUOTES, 'UTF-8') ?>
					</td>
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
					<td><?= htmlspecialchars($row['pekerjaan'] ?? '', ENT_QUOTES, 'UTF-8') ?>
					</td>
					<td><?= htmlspecialchars($row['no_tlp'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
					<td>
						<?= htmlspecialchars($row['no_tlp_keluarga'] ?? '', ENT_QUOTES, 'UTF-8') ?>
						-
						<?= htmlspecialchars($row['hubungan_keluarga'] ?? '', ENT_QUOTES, 'UTF-8') ?>
					</td>
					<td><?= htmlspecialchars($row['jenis_pekerjaan'] ?? '', ENT_QUOTES, 'UTF-8') ?>
					</td>
					<td><?= htmlspecialchars($row['pendidikan_terakhir'] ?? '', ENT_QUOTES, 'UTF-8') ?>
					</td>
					<td><?= htmlspecialchars($row['negara_tujuan'] ?? '', ENT_QUOTES, 'UTF-8') ?>
					</td>
					<td><?= htmlspecialchars($row['jabatan']) ?></td>
				</tr>
			<?php endforeach; ?>
		<?php else: ?>
			<tr>
				<td colspan="18" class="text-center">Tidak ada data tersedia</td>
			</tr>
		<?php endif; ?>
	</tbody>
</table>
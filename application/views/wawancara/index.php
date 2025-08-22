<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container">
	<h2>Daftar Wawancara</h2>
	<a href="<?= base_url('wawancara/tambah') ?>" class="btn btn-primary mb-3">Tambah Wawancara</a>
	<table class="table table-striped">
		<thead>
			<tr>
				<th>No</th>
				<th>Nama CPMI</th>
				<th>Hasil Wawancara</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			<?php $no = 1;
			foreach ($wawancara as $w): ?>
				<tr>
					<td><?= $no++ ?></td>
					<td>
						<?php
						$cpmi_name = 'Tidak ditemukan';
						foreach ($cpmi_object as $c) {
							if ($c->id_cpmi == $w->id_cpmi) {
								$cpmi_name = $c->nama_cpmi;
								break;
							}
						}
						echo $cpmi_name;
						?>
					</td>
					<td>
						<?php
						$hasil_wawancara = json_decode($w->hasil_wawancara, true);
						$pertanyaan = [
							"Apakah Anda pernah bekerja di luar negeri? Di mana dan kapan?",
							"Dari mana Anda mendapat informasi lowongan kerja?",
							"Apa motivasi Anda ingin bekerja di luar negeri?",
							"Bagaimana kondisi kesehatan Anda saat ini?",
							"Apakah Anda sudah mendapat izin keluarga? Dari siapa?"
						];
						echo "<ul>";
						foreach ($pertanyaan as $index => $p) {
							$jawaban = isset($hasil_wawancara[$index]) ? $hasil_wawancara[$index] : 'Tidak ada jawaban';
							echo "<li><strong>$p</strong><br>$jawaban</li>";
						}
						echo "</ul>";
						?>
					</td>
					<td>
						<a href="<?= base_url('wawancara/edit/' . $w->id_wawancara) ?>"
							class="btn btn-warning btn-sm">Edit</a>
						<a href="<?= base_url('wawancara/hapus/' . $w->id_wawancara) ?>" class="btn btn-danger btn-sm"
							onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</a>
						<a href="<?= base_url('wawancara/cetak/' . $w->id_cpmi) ?>"
							class="btn btn-primary btn-sm">Cetak</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>

<?php $this->load->view('templates/footer'); ?>
<?php $this->load->view('templates/header') ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container">
	<h2>Edit Wawancara</h2>
	<form action="<?= base_url('wawancara/update/' . $wawancara->id_wawancara) ?>" method="post">
		<div class="form-group">
			<label for="id_cpmi">Nama CPMI</label>
			<select name="id_cpmi" class="form-control" required>
				<?php foreach ($cpmi as $row): ?>
					<!-- Akses dengan tanda kurung siku untuk array -->
					<option value="<?= $row['id_cpmi'] ?>"><?= $row['nama_cpmi'] ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<h4>Jawaban Wawancara</h4>
		<?php
		$pertanyaan = [
			"Apakah Anda pernah bekerja di luar negeri? Di mana dan kapan?",
			"Dari mana Anda mendapat informasi lowongan kerja?",
			"Apa motivasi Anda ingin bekerja di luar negeri?",
			"Bagaimana kondisi kesehatan Anda saat ini?",
			"Apakah Anda sudah mendapat izin keluarga? Dari siapa?",
			"Petugas"
		];
		$jawaban = json_decode($wawancara->hasil_wawancara, true);
		foreach ($pertanyaan as $index => $p): ?>
			<div class="form-group">
				<label><?= $p ?></label>
				<input type="text" name="hasil_wawancara[<?= $index ?>]" class="form-control"
					value="<?= $jawaban[$index] ?? '' ?>" required>
			</div>
		<?php endforeach; ?>

		<div class="d-flex justify-content-between">
			<a href="<?= base_url('wawancara'); ?>" class="btn btn-secondary">
				<i class="fas fa-arrow-left"></i> Kembali
			</a>
			<button type="submit" class="btn btn-success">
				<i class="fas fa-save"></i> Simpan Data
			</button>
		</div>
	</form>
</div>

<?= $this->load->view('templates/footer'); ?>
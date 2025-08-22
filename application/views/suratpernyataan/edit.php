<?php $this->load->view('templates/header', ['title' => 'Data CPMI']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-5">
	<pre>
		<?= print_r($surat) ?>
	</pre>
	<h2>Edit Surat Pernyataan</h2>
	<form action="<?= base_url('suratpernyataan/edit/' . $surat['id_surat']); ?>" method="post">
		<div class="form-group">
			<label>Nama CPMI</label>
			<select class="form-control" name="id_cpmi" required>
				<?php foreach ($cpmi as $c): ?>
					<option value="<?= $c['id_cpmi']; ?>" <?= ($c['id_cpmi'] == $surat['id_cpmi']) ? 'selected' : ''; ?>>
						<?= $c['nama_cpmi']; ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Negara Tujuan</label>
			<input type="text" class="form-control" value="<?= $surat['negara_tujuan']; ?>" readonly>
		</div>
		<div class="form-group">
			<label for="biaya_penempatan" class="form-label">Biaya Penempatan</label>
			<select class="form-control" id="biaya_penempatan" name="biaya_penempatan" required>
				<option value="">-- Pilih Biaya Penempatan --</option>
				<?php foreach ($biaya_penempatan as $biaya): ?>
					<option value="<?= $biaya['value']; ?>" <?= ($surat['biaya_penempatan'] == $biaya['value']) ? 'selected' : ''; ?>>
						<?= $biaya['biaya']; ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div id="paymentMethodWrapper" class="mb-3 form-group">
			<label for="cara_membayar" class="form-label">Cara Membayar</label>
			<select class="form-control" id="cara_membayar" name="cara_membayar">
				<option value="" selected disabled>-- Pilih Cara Membayar --</option>
				<?php foreach ($cara_pembayaran as $method): ?>
					<option value="<?= $method ?>" <?= $method === $surat['cara_membayar'] ? 'selected' : '' ?>>
						<?= $method ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Masa Kontrak (Tahun)</label>
			<input type="number" class="form-control" name="masa_kontrak" value="<?= $surat['masa_kontrak']; ?>"
				required>
		</div>
		<button type="submit" class="btn btn-primary">Update</button>
		<a href="<?= base_url('suratpernyataan'); ?>" class="btn btn-secondary">Kembali</a>
	</form>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function () {
		let selectBiaya = document.getElementById('biaya_penempatan');
		let paymentWrapper = document.getElementById('paymentMethodWrapper');

		function togglePaymentMethod() {
			if (selectBiaya.value === 'Tidak') {
				paymentWrapper.style.display = 'none';
				document.getElementById('cara_membayar').value = null;
			} else {
				paymentWrapper.style.display = 'block';
			}
		}
		togglePaymentMethod();

		selectBiaya.addEventListener('change', togglePaymentMethod);
	});

</script>

<?php $this->load->view('templates/footer'); ?>
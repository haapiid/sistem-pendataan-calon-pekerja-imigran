<?php $this->load->view('templates/header', ['title' => 'Data CPMI']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-5">
	<h2>Tambah Surat Pernyataan</h2>
	<form action="<?= base_url('suratpernyataan/tambah'); ?>" method="post">
		<div class="form-group">
			<label>Nama CPMI</label>
			<select class="form-control" name="id_cpmi" id="id_cpmi" required>
				<option value="">-- Pilih CPMI --</option>
				<?php foreach ($cpmi as $c): ?>
					<option value="<?= $c['id_cpmi']; ?>"><?= $c['nama_cpmi']; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Negara Tujuan</label>
			<input type="text" class="form-control" id="negara_tujuan" readonly>
		</div>
		<div class="mb-3 form-group">
			<label for="biaya_penempatan" class="form-label">Biaya Penempatan</label>
			<select class="form-control" id="biaya_penempatan" name="biaya_penempatan" required>
				<option value="" selected disabled>-- Pilih Biaya Penempatan --</option>
				<option value="Ya">Adanya biaya penempatan</option>
				<option value="Tidak">Tidak Ada</option>
			</select>
		</div>
		<div id="paymentMethodWrapper" class="mb-3 form-group">
			<label for="cara_membayar" class="form-label">Cara Membayar</label>
			<select class="form-control" id="cara_membayar" name="cara_membayar">
				<option value="" selected disabled>-- Pilih Cara Membayar --</option>
				<option value="Bayar Awal">Bayar Awal</option>
				<option value="Potong Gaji">Potong Gaji</option>
			</select>
		</div>
		<div class="form-group">
			<label>Masa Kontrak (Tahun)</label>
			<input type="number" class="form-control" name="masa_kontrak" required>
		</div>
		<button type="submit" class="btn btn-primary">Simpan</button>
		<a href="<?= base_url('suratpernyataan'); ?>" class="btn btn-secondary">Kembali</a>
	</form>
</div>

<script>
	let idCpmi = document.getElementById('id_cpmi');
	idCpmi.addEventListener('change', function () {
		let id = this.value;
		fetch(`<?= base_url('suratpernyataan/get_cpmi_data'); ?>/${id}`)
			.then(response => response.json())
			.then(data => {
				console.log(data);
				if (data.success) {
					document.getElementById('negara_tujuan').value = data.cpmi.negara_tujuan;
				} else {
					alert('Data CPMI tidak ditemukan');
				}
			})
			.catch(error => console.log('error: ', error));
	});

	let selectBiaya = document.getElementById('biaya_penempatan');
	selectBiaya.addEventListener('change', function () {
		let biayaPenempatan = this.value;

		if (biayaPenempatan === "Ya") {
			document.getElementById('paymentMethodWrapper').style.display = 'block';
		} else {
			document.getElementById('paymentMethodWrapper').style.display = 'none';
		}
	});

</script>

<?php $this->load->view('templates/footer'); ?>
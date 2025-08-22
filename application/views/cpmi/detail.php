<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>
<div class="container mt-5">
	<h2>Tambah Surat Pernyataan</h2>
	<form action="<?= base_url('suratpernyataan/tambah'); ?>" method="post">
		<div class="form-group">
			<label>Nama CPMI</label>
			<select class="form-control" id="id_cpmi" name="id_cpmi" style="pointer-events: none;">
				<?php foreach ($semua_cpmi as $c): ?>
					<option value="<?= $cpmi['id_cpmi'] ?>" <?= $cpmi['id_cpmi'] === $c['id_cpmi'] ? 'selected' : 'disabled' ?>>
						<?= $c['nama_cpmi'] ?>
					</option>
				<?php endforeach ?>
			</select>
		</div>
		<div class="form-group">
			<label>Negara Tujuan</label>
			<input type="text" class="form-control" id="negara_tujuan" name="negara_tujuan"
				value="<?= $cpmi['negara_tujuan'] ?>" readonly>
		</div>
		<div class="mb-3">
			<label for="biaya_penempatan" class="form-label">Biaya Penempatan</label>
			<select required id="biaya_penempatan" name="biaya_penempatan">
				<option value="" selected disabled>Pilih Biaya Penempatan</option>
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
		<a href="<?= base_url('cpmi/index'); ?>" class="btn btn-secondary">Kembali</a>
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
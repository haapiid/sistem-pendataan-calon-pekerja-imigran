<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
	<h2 class="text-center mb-4">Edit Data Calon Pekerja Migran Indonesia (CPMI)</h2>
	<div class="card shadow">
		<div class="card-header bg-warning text-white">
			<h5 class="mb-0">Form Edit Data CPMI</h5>
		</div>
		<div class="card-body">
			<form action="<?= base_url('cpmi/update'); ?>" method="POST">
				<input type="hidden" name="id_cpmi" value="<?= $cpmi['id_cpmi']; ?>">

				<div class="row">
					<div class="col-md-6">
						<div class="mb-3">
							<label for="nama_cpmi" class="form-label">Nama Lengkap</label>
							<input type="text" class="form-control" id="nama_cpmi" name="nama_cpmi"
								value="<?= htmlspecialchars($cpmi['nama_cpmi']); ?>" required>
						</div>
						<div class="mb-3">
							<label for="nik" class="form-label">NIK</label>
							<input type="text" class="form-control" id="nik" name="nik" maxlength="16"
								pattern="\d{16}" title="Harus 16 digit angka"
								value="<?= htmlspecialchars($cpmi['nik']); ?>" required>
						</div>
						<div class="mb-3">
							<label for="tempat_lahir" class="form-label">Tempat Lahir</label>
							<input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
								value="<?= htmlspecialchars($cpmi['tempat_lahir']); ?>" required>
						</div>
						<div class="mb-3">
							<label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
							<input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
								value="<?= $cpmi['tanggal_lahir']; ?>" required>
						</div>
						<div class="mb-3">
							<label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
							<select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
								<option selected disabled value="">Pilih Jenis Kelamin</option>
								<?php foreach ($jenis_kelamin as $jk): ?>
									<option value="<?= $jk; ?>" <?= ($cpmi['jk'] == $jk) ? 'selected' : ''; ?>>
										<?= $jk; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="jalan" class="form-label">Jalan</label>
							<input value="<?= $cpmi['jalan'] ?>" type="text" class="form-control" id="jalan"
								name="jalan" required>
						</div>
						<div class="mb-3">
							<label for="kecamatan" class="form-label">Kecamatan</label>
							<select class="form-control" id="kecamatan" name="kecamatan" required>
								<option selected disabled value="">-- Pilih Kecamatan --</option>
								<?php foreach ($kecamatan_list as $kec): ?>
									<option value="<?= $kec['id_kecamatan'] ?>"
										<?= $kec['id_kecamatan'] == $cpmi['kecamatan_id'] ? 'selected' : '' ?>>
										<?= $kec['kecamatan'] ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="kelurahan" class="form-label">Kelurahan</label>
							<select class="form-control" id="kelurahan" name="kelurahan" required>
								<option selected disabled value="">-- Pilih Kelurahan --</option>
								<?php foreach ($kelurahan_list as $kel): ?>
									<option value="<?= $kel['id_kelurahan'] ?>"
										<?= $kel['id_kelurahan'] == $cpmi['kelurahan_id'] ? 'selected' : '' ?>>
										<?= $kel['kelurahan'] ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="mb-3">
							<label for="agama" class="form-label">Agama</label>
							<select class="form-control" id="agama" name="agama" required>
								<option value="">-- Pilih Agama --</option>
								<?php foreach ($agama_list as $agama): ?>
									<option value="<?= $agama; ?>" <?= ($cpmi['agama'] == $agama) ? 'selected' : ''; ?>>
										<?= $agama; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="status_pernikahan" class="form-label">Status Pernikahan</label>
							<select class="form-control" id="status_pernikahan" name="status_pernikahan"
								required>
								<option value="">-- Pilih Status Pernikahan --</option>
								<?php foreach ($status_pernikahan_list as $status): ?>
									<option value="<?= $status ?>" <?= $status == $cpmi['status_pernikahan'] ? 'selected' : '' ?>><?= $status ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="pekerjaan" class="form-label">Pekerjaan</label>
							<input type="text" class="form-control" id="pekerjaan" name="pekerjaan"
								value="<?= $cpmi['pekerjaan']; ?>" required>
						</div>
						<div class="mb-3">
							<label for="no_tlp" class="form-label">No Telepon</label>
							<input type="text" class="form-control" id="no_tlp" name="no_tlp"
								value="<?= $cpmi['no_tlp']; ?>" required>
						</div>
						<div class="mb-3">
							<label for="no_tlp_keluarga" class="form-label">No Telepon Keluarga</label>
							<input type="text" class="form-control" id="no_tlp_keluarga" name="no_tlp_keluarga"
								value="<?= $cpmi['no_tlp']; ?>" required>
						</div>
						<div class="mb-3">
							<label for="hubungan_keluarga" class="form-label">Hubungan Keluarga</label>
							<select class="form-control" onchange="toggleLainnya()" id="hubungan_keluarga"
								name="hubungan_keluarga" required>
								<option value="">-- Pilih Hubungan Keluarga --</option>
								<?php foreach ($hubungan_keluarga as $hubungan): ?>
									<option value="<?= $hubungan; ?>" <?= ($cpmi['hubungan_keluarga'] == $hubungan) ? 'selected' : ''; ?>><?= $hubungan; ?></option>
								<?php endforeach; ?>
							</select>
							<div class="mt-2" id="lainnya-input" style="display: none;">
								<input type="text" class="form-control" name="hubungan_keluarga_lainnya"
									placeholder="Isi hubungan lainnya">
							</div>
						</div>
						<div class="mb-3">
							<label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
							<select class="form-control" id="pendidikan_terakhir" name="pendidikan_terakhir"
								required>
								<option value="">-- Pilih Pendidikan Terakhir --</option>
								<?php foreach ($pendidikan_terakhir as $pendidikan): ?>
									<option value="<?= $pendidikan; ?>"
										<?= ($cpmi['pendidikan_terakhir'] == $pendidikan) ? 'selected' : ''; ?>>
										<?= $pendidikan; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="negara_tujuan" class="form-label">Negara Tujuan</label>
							<input type="text" class="form-control" id="negara_tujuan" name="negara_tujuan"
								value="<?= htmlspecialchars($cpmi['negara_tujuan']); ?>" required>
						</div>
						<div class="mb-3">
							<label for="id_p3mi" class="form-label">Nama P3MI</label>
							<select name="id_p3mi" id="id_p3mi" class="form-control" required>
								<option value="">-- Pilih P3MI --</option>
								<?php foreach ($p3mi as $c): ?>
									<option value="<?= $c['id_p3mi'] ?>" <?= ($c['id_p3mi'] == $cpmi['id_p3mi']) ? 'selected' : '' ?>>
										<?= $c['nama_p3mi'] ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="pekerjaan_dilamar" class="form-label">Pekerjaan ingin dilamar</label>
							<select class="form-control" id="pekerjaan_dilamar" name="pekerjaan_dilamar"
								required>
								<option value="" selected disabled>Pilih pekerjaan yang ingin dilamar</option>
								<?php foreach ($jabatan as $jb): ?>
									<option <?= $jb['id_jabatan'] === $cpmi['jabatan_id'] ? 'selected' : '' ?>
										value="<?= $jb['id_jabatan'] ?>"><?= $jb['jabatan'] ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="d-flex justify-content-between">
					<a href="<?= base_url('cpmi'); ?>" class="btn btn-secondary">
						<i class="fas fa-arrow-left"></i> Kembali
					</a>
					<button type="submit" class="btn btn-success">
						<i class="fas fa-save"></i> Simpan Perubahan
					</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
	$(document).ready(function() {
		$('#id_kecamatan').change(function() {
			var id_kecamatan = $(this).val();
			$.ajax({
				url: "<?= base_url('cpmi/get_kelurahan'); ?>",
				method: "POST",
				data: {
					id_kecamatan: id_kecamatan
				},
				dataType: "json",
				success: function(data) {
					var options = '<option value="">Pilih Kelurahan</option>';
					$.each(data, function(index, value) {
						options += '<option value="' + value.id_kelurahan + '">' + value.nama_kelurahan + '</option>';
					});
					$('#id_kelurahan').html(options);
				}
			});
		});
	});
</script>

<script>
	function toggleLainnya() {
		const hubunganSelect = document.getElementById("hubungan_keluarga");
		const lainnyaInput = document.getElementById("lainnya-input");

		if (hubunganSelect.value === "Lainnya") {
			lainnyaInput.style.display = "block";
		} else {
			lainnyaInput.style.display = "none";
			lainnyaInput.querySelector("input").value = "";
		}
	}

	document.addEventListener("DOMContentLoaded", function() {
		toggleLainnya();
	});
</script>

<script>
	document.addEventListener("DOMContentLoaded", function() {
		document.querySelectorAll(".berkas-checkbox").forEach(function(checkbox) {
			checkbox.addEventListener("change", function() {
				let catatanInput = document.getElementById("catatan-" + this.id.replace('berkas[', '').replace(']', ''));

				if (this.checked) {
					catatanInput.disabled = true;
					catatanInput.value = "";
				} else {
					catatanInput.disabled = false;
				}
			});
		});
	});
</script>

<?php $this->load->view('templates/footer'); ?>
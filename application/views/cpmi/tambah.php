<?php $this->load->view('templates/header', ['title' => 'Tambah Data CPMI']); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container-fluid mt-4">
	<h2 class="text-center mb-4">Tambah Data Calon Pekerja Migran Indonesia (CPMI)</h2>

	<div class="card shadow">
		<div class="card-header bg-primary text-white">
			<h5 class="mb-0">Form Tambah Data CPMI</h5>
		</div>
		<div class="card-body">
			<!-- Pesan Sukses atau Error -->
			<?php if ($this->session->flashdata('success')): ?>
				<div class="alert alert-success">
					<?= $this->session->flashdata('success') ?>
				</div>
			<?php endif; ?>
			<?php if ($this->session->flashdata('error')): ?>
				<div class="alert alert-danger">
					<?= $this->session->flashdata('error') ?>
				</div>
			<?php endif; ?>

			<form action="<?= base_url('cpmi/tambah'); ?>" method="POST">
				<!-- CSRF Token untuk Keamanan -->
				<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>"
					value="<?= $this->security->get_csrf_hash() ?>">

				<div class="row">
					<!-- Kolom Kiri -->
					<div class="col-md-6">
						<div class="mb-3">
							<label for="nama_cpmi" class="form-label">Nama Lengkap</label>
							<input type="text" class="form-control" id="nama_cpmi" name="nama_cpmi" required>
						</div>
						<div class="mb-3">
							<label for="nik" class="form-label">NIK</label>
							<input type="text" class="form-control" id="nik" name="nik" maxlength="16"
								pattern="\d{16}" title="Harus 16 digit angka" required>
						</div>
						<div class="mb-3">
							<label for="tempat_lahir" class="form-label">Tempat Lahir</label>
							<input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
								required>
						</div>
						<div class="mb-3">
							<label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
							<input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
								required>
						</div>
						<div class="mb-3">
							<label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
							<select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
								<option value="" selected disabled> Pilih Jenis Kelamin</option>
								<option value="Laki-laki">Laki-laki</option>
								<option value="Perempuan">Perempuan</option>
							</select>
						</div>
						<div class="mb-3">
							<label for="jalan" class="form-label">Jalan</label>
							<input type="text" class="form-control" id="jalan" name="jalan" required>
						</div>
						<div class="mb-3">
							<label for="kecamatan_id">Kecamatan</label>
							<select name="kecamatan_id" id="kecamatan_id" class="form-control" required>
								<option value="">Pilih Kecamatan</option>
								<?php if (!empty($kecamatan)): ?>
									<?php foreach ($kecamatan as $row): ?>
										<option value="<?= $row['id_kecamatan'] ?>"><?= $row['kecamatan']; ?></option>
									<?php endforeach; ?>
								<?php else: ?>
									<option value="">Tidak ada data kecamatan</option>
								<?php endif; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="kelurahan_id">Kelurahan</label>
							<select name="kelurahan_id" id="kelurahan_id" class="form-control" required>
								<option value="">Pilih Kelurahan</option>
								<?php if (isset($kelurahan)): ?>
									<?php foreach ($kelurahan as $row): ?>
										<option value="<?= $row['id_kelurahan'] ?>"><?= $row['kelurahan']; ?></option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="agama" class="form-label">Agama</label>
							<select class="form-control" id="agama" name="agama" required>
								<option value="">Pilih Agama</option>
								<option value="Islam">Islam</option>
								<option value="Kristen">Kristen</option>
								<option value="Katolik">Katolik</option>
								<option value="Hindu">Hindu</option>
								<option value="Buddha">Buddha</option>
								<option value="Konghucu">Konghucu</option>
							</select>
						</div>
					</div>

					<!-- Kolom Kanan -->
					<div class="col-md-6">
						<div class="mb-3">
							<label for="status_pernikahan" class="form-label">Status Pernikahan</label>
							<select class="form-control" id="status_pernikahan" name="status_pernikahan"
								required>
								<option value="">Pilih Status</option>
								<option value="Belum Menikah">Belum Menikah</option>
								<option value="Menikah">Menikah</option>
								<option value="Cerai Hidup">Cerai Hidup</option>
								<option value="Cerai Mati">Cerai Mati</option>
							</select>
						</div>
						<div class="mb-3">
							<label for="pekerjaan" class="form-label">Pekerjaan</label>
							<input type="text" class="form-control" id="pekerjaan" name="pekerjaan" required>
						</div>
						<div class="mb-3">
							<label for="no_tlp" class="form-label">No. Telepon</label>
							<input type="text" class="form-control" id="no_tlp" name="no_tlp" required>
						</div>
						<div class="mb-3">
							<label for="no_tlp_keluarga" class="form-label">No. Telepon Keluarga</label>
							<input type="text" class="form-control" id="no_tlp_keluarga" name="no_tlp_keluarga"
								required>
						</div>
						<div class="mb-3">
							<label for="hubungan_keluarga" class="form-label">Hubungan dengan Keluarga</label>
							<select class="form-control" id="hubungan_keluarga" name="hubungan_keluarga" required
								onchange="toggleLainnya()">
								<option value="">Pilih Hubungan</option>
								<option value="Suami">Suami</option>
								<option value="Istri">Istri</option>
								<option value="Anak">Anak</option>
								<option value="Orang Tua">Orang Tua</option>
								<option value="Adik">Adik</option>
								<option value="Kakak">Kakak</option>
								<option value="Lainnya">Lainnya</option>
							</select>
							<div class="mt-2" id="lainnya-input" style="display: none;">
								<input type="text" class="form-control" name="hubungan_keluarga_lainnya"
									placeholder="Isi hubungan lainnya">
							</div>
						</div>
						<div class="mb-3">
							<label for="jenis_pekerjaan" class="form-label">Jenis Pekerjaan</label>
							<input type="text" class="form-control" id="jenis_pekerjaan" name="jenis_pekerjaan"
								required>
						</div>
						<div class="mb-3">
							<label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
							<select class="form-control" id="pendidikan_terakhir" name="pendidikan_terakhir"
								required>
								<option value="">Pilih Pendidikan</option>
								<option value="SD">SD</option>
								<option value="SMP">SMP</option>
								<option value="SMA/SMK">SMA/SMK</option>
								<option value="Diploma">Diploma</option>
								<option value="Sarjana">Sarjana</option>
							</select>
						</div>
						<div class="mb-3">
							<label for="negara_tujuan" class="form-label">Negara Tujuan</label>
							<input type="text" class="form-control" id="negara_tujuan" name="negara_tujuan"
								required>
						</div>
						<div class="form-group">
							<label for="id_p3mi">P3MI</label>
							<select name="id_p3mi" id="id_p3mi" class="form-control" required>
								<option value="">Pilih P3MI</option>
								<?php foreach ($p3mi as $row): ?>
									<option value="<?= $row['id_p3mi']; ?>"><?= $row['nama_p3mi']; ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="pekerjaan_dilamar" class="form-label">Pekerjaan ingin dilamar</label>
							<select class="form-control" id="pekerjaan_dilamar" name="pekerjaan_dilamar"
								required>
								<option value="" selected disabled>Pilih pekerjaan yang ingin dilamar</option>
								<?php foreach ($jabatan as $jb): ?>
									<option value="<?= $jb['id_jabatan'] ?>"><?= $jb['jabatan'] ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<!-- Tabel Berkas -->
				<label>Berkas yang Diserahkan:</label>
				<?php
				$berkas = [
					'ektp' => 'E-KTP',
					'fotocopi_kk' => 'Fotokopi KK',
					'fotocopi_akte_lahir' => 'Fotokopi Akte Lahir',
					'fotocopi_surat_nikah' => 'Fotokopi Surat Nikah',
					'fotocopy_sertifikat_kompetensi' => 'Fotokopi Sertifikat Kompetensi',
					'surat_izin_keluarga' => 'Surat Izin Keluarga',
					'perjanjian_penempatan' => 'Perjanjian Penempatan',
					'surat_pernyataan_cpmi' => 'Surat Pernyataan CPMI'
				];
				?>
				<div class="table-responsive">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Berkas</th>
								<th>Checklist</th>
								<th>Catatan</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($berkas as $key => $label): ?>
								<tr>
									<td><?= $label ?></td>
									<td class="text-center">
										<input class="form-check-input berkas-checkbox" type="checkbox"
											name="berkas[<?= $key ?>]" value="1" id="<?= $key ?>">
									</td>
									<td>
										<input type="text" name="catatan[<?= $key ?>]" id="catatan-<?= $key ?>"
											class="form-control catatan-input">
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<!-- Tombol Aksi -->
				<div class="d-flex justify-content-between">
					<a href="<?= base_url('cpmi'); ?>" class="btn btn-secondary">
						<i class="fas fa-arrow-left"></i> Kembali
					</a>
					<button type="submit" class="btn btn-success">
						<i class="fas fa-save"></i> Simpan Data
					</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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

	document.addEventListener("DOMContentLoaded", function () {
		toggleLainnya();
	});
</script>

<script>
	document.addEventListener("DOMContentLoaded", function () {
		document.querySelectorAll(".berkas-checkbox").forEach(function (checkbox) {
			checkbox.addEventListener("change", function () {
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

<!-- Script untuk Validasi Form -->
<script>
	document.querySelector('form').addEventListener('submit', function (e) {
		let isValid = true;
		const requiredFields = document.querySelectorAll('input[required], select[required], textarea[required]');

		requiredFields.forEach(function (field) {
			if (!field.value.trim()) {
				isValid = false;
				field.classList.add('is-invalid');
			} else {
				field.classList.remove('is-invalid');
			}
		});

		if (!isValid) {
			e.preventDefault();
			alert('Harap lengkapi semua field yang wajib diisi.');
		}
	});
</script>

<?php $this->load->view('templates/footer'); ?>
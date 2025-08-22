<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container">
	<h2>Edit Checklist Berkas</h2>

	<form action="<?= base_url('cpmi/update_checklist/' . ($checklist['id_cpmi'] ?? '')) ?>" method="post">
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
									name="berkas[<?= $key ?>]" value="1" id="<?= $key ?>" <?= isset($checklist[$key]) && $checklist[$key] == 1 ? 'checked' : '' ?>
									<?= ($this->session->userdata('role') === 'kepala_bidang' || $this->session->userdata('role') === 'fpk') ? 'disabled="disabled"' : '' ?>>
							</td>
							<td>
								<input type="text" name="catatan[<?= $key ?>]" id="catatan-<?= $key ?>"
									class="form-control catatan-input"
									value="<?= isset($checklist['catatan'][$key]) ? $checklist['catatan'][$key] : '' ?>"
									<?= ($this->session->userdata('role') === 'kepala_bidang' || $this->session->userdata('role') === 'fpk') ? 'disabled="disabled"' : '' ?>>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<?php if ($this->session->userdata('role') === 'admin'): ?>
			<div class="d-flex justify-content-between mt-3">
				<a href="<?= base_url('cpmi'); ?>" class="btn btn-secondary">
					<i class="fas fa-arrow-left"></i> Kembali
				</a>
				<button type="submit" class="btn btn-success">
					<i class="fas fa-save"></i> Simpan Perubahan
				</button>
			</div>
		<?php endif; ?>
	</form>
</div>

<script>
	document.addEventListener("DOMContentLoaded", function() {
		document.querySelectorAll(".berkas-checkbox").forEach(function(checkbox) {
			checkbox.addEventListener("change", function() {
				let catatanInput = document.getElementById("catatan-" + this.id);

				if (this.checked) {
					catatanInput.style.display = "none";
					catatanInput.value = "";
				} else {
					catatanInput.style.display = "block";
				}
			});

			let catatanInput = document.getElementById("catatan-" + checkbox.id);
			if (checkbox.checked) {
				catatanInput.style.display = "none";
			}
		});
	});

	document.addEventListener("DOMContentLoaded", function() {
		const catatanData = {
			"ektp": "",
			"fotocopi_kk": "",
			"fotocopi_akte_lahir": "",
			"fotocopi_surat_nikah": "",
			"fotocopy_sertifikat_kompetensi": "ghfkgjfas",
			"surat_izin_keluarga": "bjasah",
			"perjanjian_penempatan": "",
			"surat_pernyataan_cpmi": ""
		};

		// Set nilai catatan
		Object.entries(catatanData).forEach(([key, val]) => {
			const input = document.getElementById("catatan-" + key);
			if (input) {
				input.value = val;
				if (document.getElementById(key) && document.getElementById(key).checked) {
					input.style.display = "none";
				}
			}
		});
	});

	const catatanData = <?= json_encode($checklist['catatan'] ?? []) ?>;
	console.log("Catatan Debug:", catatanData);
</script>

<?php $this->load->view('templates/footer'); ?>
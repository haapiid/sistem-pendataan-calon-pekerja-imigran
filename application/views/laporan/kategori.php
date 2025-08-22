<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
	<!-- Navigation Tabs -->
	<ul class="nav nav-tabs" id="reportTabs">
		<li class="nav-item">
			<a role="button" class="nav-link active" data-target="content1">Jenis Kelamin</a>
		</li>
		<li class="nav-item">
			<a role="button" class="nav-link" data-target="content2">Jabatan</a>
		</li>
		<li class="nav-item">
			<a role="button" class="nav-link" data-target="content3">Negara Tujuan</a>
		</li>
		<li class="nav-item">
			<a role="button" class="nav-link" data-target="content4">Kecamatan</a>
		</li>
		<li class="nav-item">
			<a role="button" class="nav-link" data-target="content5">Pendidikan</a>
		</li>
	</ul>

	<!-- Tab Contents -->
	<div class="tab-content-container mt-3">
		<!-- Tab 1 - Jenis Kelamin -->
		<div id="content1" class="tab-content active">
			<div class="card">
				<div class="card-header bg-primary text-white">
					<div class="row align-items-center">
						<div class="col-md-6">
							<h4 class="mb-0">Data Berdasarkan Jenis Kelamin</h4>
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-8">
									<select class="form-control form-control-sm" id="jkFilter">
										<option value="all">Semua Jenis Kelamin</option>
										<option value="Laki-laki">Laki-laki</option>
										<option value="Perempuan">Perempuan</option>
									</select>
								</div>
								<div class="col-4">
									<button class="btn btn-sm btn-light"
										onclick="filterData('jkFilter', 'jenis_kelamin')">
										<i class="fas fa-filter"></i> Filter
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<div id="tableContainer1">
							<?php $this->load->view('partials/table-kategori', $cpmi); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Tab 2 - Jabatan -->
		<div id="content2" class="tab-content">
			<div class="card">
				<div class="card-header bg-primary text-white">
					<div class="row align-items-center">
						<div class="col-md-6">
							<h4 class="mb-0">Data Berdasarkan Jabatan</h4>
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-8">
									<select class="form-control form-control-sm" id="jabatanFilter">
										<option value="all">Semua Jabatan</option>
										<?php foreach ($jabatan as $jbtn): ?>
											<option value="<?= $jbtn['id_jabatan'] ?>"><?= $jbtn['jabatan'] ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="col-4">
									<button class="btn btn-sm btn-light"
										onclick="filterData('jabatanFilter', 'jabatan')">
										<i class="fas fa-filter"></i> Filter
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<div id="tableContainer2">
							<?php $this->load->view('partials/table-kategori', $cpmi); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Tab 3 - Negara Tujuan -->
		<div id="content3" class="tab-content">
			<div class="card">
				<div class="card-header bg-primary text-white">
					<div class="row align-items-center">
						<div class="col-md-6">
							<h4 class="mb-0">Data Berdasarkan Negara Tujuan</h4>
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-8">
									<select class="form-control form-control-sm" id="negaraFilter">
										<option value="all">Semua Negara</option>
										<?php foreach ($negara_tujuan as $negara): ?>
											<option value="<?= $negara['negara_tujuan'] ?>">
												<?= $negara['negara_tujuan'] ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="col-4">
									<button class="btn btn-sm btn-light"
										onclick="filterData('negaraFilter', 'negara_tujuan')">
										<i class="fas fa-filter"></i> Filter
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<div id="tableContainer3">
							<?php $this->load->view('partials/table-kategori', $cpmi); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Tab 4 - Kecamatan -->
		<div id="content4" class="tab-content">
			<div class="card">
				<div class="card-header bg-primary text-white">
					<div class="row align-items-center">
						<div class="col-md-6">
							<h4 class="mb-0">Data Berdasarkan Kecamatan</h4>
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-8">
									<select class="form-control form-control-sm" id="kecamatanFilter">
										<option value="all">Semua Kecamatan</option>
										<?php foreach ($kecamatan as $kc): ?>
											<option value="<?= $kc['id_kecamatan'] ?>">
												<?= $kc['kecamatan'] ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="col-4">
									<button class="btn btn-sm btn-light"
										onclick="filterData('kecamatanFilter', 'kecamatan')">
										<i class="fas fa-filter"></i> Filter
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<div id="tableContainer4">
							<?php $this->load->view('partials/table-kategori', $cpmi); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Tab 5 - Pendidikan -->
		<div id="content5" class="tab-content">
			<div class="card">
				<div class="card-header bg-primary text-white">
					<div class="row align-items-center">
						<div class="col-md-6">
							<h4 class="mb-0">Data Berdasarkan Pendidikan</h4>
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-8">
									<select class="form-control form-control-sm" id="pendidikanFilter">
										<option value="all">Semua Pendidikan</option>
										<?php foreach ($pendidikan as $pdk): ?>
											<option value="<?= $pdk ?>"><?= $pdk ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="col-4">
									<button class="btn btn-sm btn-light"
										onclick="filterData('pendidikanFilter', 'pendidikan')">
										<i class="fas fa-filter"></i> Filter
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<div id="tableContainer5">
							<?php $this->load->view('partials/table-kategori', $cpmi); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function () {
		let tabs = document.querySelectorAll('.nav-link');
		let contents = document.querySelectorAll('.tab-content');

		tabs.forEach(tab => {
			tab.addEventListener('click', function () {
				tabs.forEach(t => t.classList.remove('active'));
				this.classList.add("active");

				contents.forEach(content => { content.classList.remove('active') });
				let target = document.getElementById(this.getAttribute('data-target'));
				if (target) {
					target.classList.add('active');
				}
			});
		});
	});

	function filterData(filterId, filterType) {
		const filterValue = document.getElementById(filterId).value;
		const activeTab = document.querySelector('.tab-content.active');
		const tabIndex = Array.from(document.querySelectorAll('.tab-content')).indexOf(activeTab) + 1;
		const tableContainer = document.getElementById(`tableContainer${tabIndex}`);

		tableContainer.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Memuat data...</p></div>';

		const xhr = new XMLHttpRequest();
		xhr.open('POST', '<?= site_url("laporan/filter_data") ?>', true);
		xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

		xhr.onreadystatechange = function () {
			if (xhr.readyState === 4) {
				if (xhr.status === 200) {
					tableContainer.innerHTML = xhr.responseText;
				} else {
					tableContainer.innerHTML = '<div class="alert alert-danger">Gagal memuat data. Silakan coba lagi.</div>';
				}
			}
		};

		xhr.send(`filter_type=${filterType}&filter_value=${filterValue}`);
	}
</script>

<?php $this->load->view('templates/footer'); ?>
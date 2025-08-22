<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
	<a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard') ?>">
		<div class="sidebar-brand-icon">
			<img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo" width="40">
		</div>
		<div class="sidebar-brand-text mx-3">Pengelolaan Data CPMI</div>
	</a>
	<hr class="sidebar-divider my-0">
	<li class="nav-item active">
		<a class="nav-link" href="<?= base_url('dashboard') ?>">
			<i class="fas fa-fw fa-tachometer-alt"></i>
			<span>Dashboard</span></a>
	</li>
	<hr class="sidebar-divider">
	<!-- Data Master -->
	<div class="sidebar-heading">Data Master</div>

	<!-- Submenu Data CPMI -->
	<li class="nav-item">
		<a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#dataCPMI" aria-expanded="true"
			aria-controls="dataCPMI">
			<i class="fas fa-fw fa-user-tie"></i>
			<span>Data CPMI</span>
		</a>
		<div id="dataCPMI" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
			<div class="bg-white py-2 collapse-inner rounded">
				<a class="collapse-item" href="<?= base_url('cpmi') ?>">Data CPMI</a>
				<?php if ($this->session->userdata('role') === 'admin'): ?>
					<a class="collapse-item" href="<?= base_url('wawancara') ?>">Wawancara</a>
					<a class="collapse-item" href="<?= base_url('suratpernyataan') ?>">Surat Pernyataan</a>
				<?php endif; ?>
			</div>
		</div>
	</li>

	<li class="nav-item">
		<a class="nav-link" href="<?= base_url('p3mi') ?>">
			<i class="fas fa-fw fa-building"></i>
			<span>Data P3MI</span>
		</a>
	</li>

	<hr class="sidebar-divider">

	<!-- Submenu Laporan -->
	<div class="sidebar-heading">Laporan</div>

	<li class="nav-item">
		<a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#laporanMenu" aria-expanded="true"
			aria-controls="laporanMenu">
			<i class="fas fa-fw fa-chart-bar"></i>
			<span>Laporan</span>
		</a>
		<div id="laporanMenu" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
			<div class="bg-white py-2 collapse-inner rounded">
				<a class="collapse-item" href="<?= base_url('laporan/kategori') ?>">Kategori</a>
				<a class="collapse-item" href="<?= base_url('laporan/periode') ?>">Periode</a>
			</div>
		</div>
	</li>

	<?php if ($this->session->userdata('role') === 'admin'): ?>
		<hr class="sidebar-divider">
		<div class="sidebar-heading">Pengguna</div>
		<li class="nav-item">
			<a class="nav-link" href="<?= base_url('user') ?>">
				<i class="fas fa-fw fa-user"></i>
				<span>User</span></a>
		</li>
	<?php endif; ?>
</ul>
<!-- End of Sidebar -->

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
	<div id="content">

		<!-- Sidebar Toggler (Sidebar) -->
		<div class="text-center d-none d-md-inline">
			<button class="rounded-circle border-0" id="sidebarToggle"></button>
		</div>
		</ul>
		<!-- End of Sidebar -->

		<!-- Content Wrapper -->
		<div id="content-wrapper" class="d-flex flex-column">

			<!-- Main Content -->
			<div id="content">

				<!-- Topbar -->
				<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

					<!-- Sidebar Toggle (Topbar) -->
					<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
						<i class="fa fa-bars"></i>
					</button>
					<!-- Topbar Navbar -->
					<ul class="navbar-nav ml-auto">
						<div class="topbar-divider d-none d-sm-block"></div>

						<!-- Nav Item - User Information -->
						<li class="nav-item dropdown no-arrow">
							<a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
								data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<span
									class="mr-2 d-none d-lg-inline text-gray-600 small"><?= $this->session->userdata('nama_user') ?></span>
								<i class="fa fa-user"></i>
								<!-- <img class="img-profile rounded-circle" src="img/undraw_profile.svg"> -->
							</a>
							<!-- Dropdown - User Information -->
							<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
								aria-labelledby="userDropdown">
								<a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
									<i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
									Logout
								</a>
							</div>
						</li>

					</ul>

				</nav>

				<!-- Main Content -->
				<div class="container-fluid">
					<h1 class="h3 mb-4 text-gray-800"><?= $title ?? '' ?></h1>
				</div>
				<!-- End of Main Content -->
			</div>
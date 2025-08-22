<!-- Menyertakan file CSS -->
<link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="container mt-4">
	<?php
	$user = '';
	if ($this->session->userdata('role') === 'admin') {
		$user = 'Admin';
	} else if ($this->session->userdata('role') === 'kepala_bidang') {
		$user = 'Kepala Bidang';
	} else {
		$user = 'FPK';
	}
	?>
	<h2 class="mb-4 text-center">Dashboard <?= $user ?></h2>
	<div class="row">
		<!-- Card Statistik -->
		<?php
		$cards = [
			['title' => 'Total CPMI', 'icon' => 'fas fa-users', 'count' => $total_cpmi, 'color' => 'primary', 'url' => 'cpmi'],
			//['title' => 'Total Laporan', 'icon' => 'fas fa-file-alt', 'count' => $total_laporan, 'color' => 'warning', 'url' => 'laporan'],
			['title' => 'Total User', 'icon' => 'fas fa-user', 'count' => $total_user, 'color' => 'success', 'url' => 'user'],
			['title' => 'Total P3MI', 'icon' => 'fas fa-building', 'count' => $total_p3mi, 'color' => 'danger', 'url' => 'p3mi'],
		];
		foreach ($cards as $card): ?>
			<div class="col-md-3 col-sm-6 mb-3">
				<a href="<?= base_url($card['url']); ?>" class="text-decoration-none">
					<div class="card text-white bg-<?= $card['color']; ?> shadow-sm">
						<div class="card-body text-center">
							<i class="<?= $card['icon']; ?> fa-2x"></i>
							<h5 class="card-title mt-2"><?= $card['count']; ?></h5>
							<p class="card-text"><?= $card['title']; ?></p>
						</div>
					</div>
				</a>
			</div>
		<?php endforeach; ?>
	</div>

	<!-- Grafik Statistik CPMI berdasarkan Negara Tujuan -->
	<div class="card mt-4 shadow-sm">
		<div class="card-header bg-dark text-white">
			<h6 class="mb-0 text-center">Statistik CPMI Berdasarkan Negara Tujuan</h6>
		</div>
		<div class="card-body">
			<canvas id="grafikCPMI" style="max-height: 200px;"></canvas>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
	document.addEventListener("DOMContentLoaded", function () {
		var ctx = document.getElementById('grafikCPMI').getContext('2d');
		var chartData = {
			labels: [<?php foreach ($grafik_cpmi as $data) {
				echo '"' . $data['negara_tujuan'] . '",';
			} ?>],
			datasets: [{
				label: 'Jumlah CPMI',
				data: [<?php foreach ($grafik_cpmi as $data) {
					echo $data['total'] . ',';
				} ?>],
				backgroundColor: 'rgba(54, 162, 235, 0.7)',
				borderColor: 'rgba(54, 162, 235, 1)',
				borderWidth: 1
			}]
		};

		new Chart(ctx, {
			type: 'bar',
			data: chartData,
			options: {
				responsive: true,
				maintainAspectRatio: false,
				scales: {
					y: { beginAtZero: true }
				},
				plugins: {
					legend: { display: false }
				}
			}
		});
	});
</script>
<!DOCTYPE html>
<html>

<head>
	<style>
		body {
			font-family: Arial;
			font-size: 10pt;
		}

		h1 {
			text-align: center;
			font-size: 14pt;
			text-transform: uppercase;
		}

		table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 15px;
		}

		th,
		td {
			border: 1px solid #000;
			padding: 8px;
			text-align: center;
		}

		th {
			background-color: #f2f2f2;
		}

		.total-row {
			font-weight: bold;
			background-color: #e6e6e6;
		}
	</style>
</head>

<body>
	<h1>REKAPITULASI CPMI TAHUN <?= $tahun ?></h1>

	<table>
		<thead>
			<tr>
				<th>BULAN</th>
				<th>ABK (NELAYAN)</th>
				<th>NON-ABK</th>
				<th>TOTAL CPMI</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$total_abk = 0;
			$total_non_abk = 0;

			foreach ($rekap as $row):
				$nama_bulan = date('F', mktime(0, 0, 0, $row['bulan'], 1));
				$total_abk += $row['abk'];
				$total_non_abk += $row['non_abk'];
				?>
				<tr>
					<td><?= strtoupper($nama_bulan) ?></td>
					<td><?= $row['abk'] ?></td>
					<td><?= $row['non_abk'] ?></td>
					<td><?= $row['total'] ?></td>
				</tr>
			<?php endforeach; ?>

			<tr class="total-row">
				<td>TOTAL</td>
				<td><?= $total_abk ?></td>
				<td><?= $total_non_abk ?></td>
				<td><?= $total_tahunan ?></td>
			</tr>
		</tbody>
	</table>
</body>

</html>
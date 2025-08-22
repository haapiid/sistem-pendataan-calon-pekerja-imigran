<!DOCTYPE html>
<html>

<head>
	<style>
		body {
			font-family: Arial;
			font-size: 10pt;
			margin: 15px;
		}

		h1 {
			text-align: center;
			font-size: 14pt;
			text-transform: uppercase;
			margin-bottom: 20px;
		}

		h2 {
			font-size: 12pt;
			margin-top: 20px;
			margin-bottom: 10px;
			border-bottom: 1px solid #000;
			padding-bottom: 3px;
		}

		table {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 15px;
			border: 1px solid #000;
		}

		th,
		td {
			border: 1px solid #000;
			padding: 6px;
			text-align: center;
		}

		.data-table {
			width: auto;
			margin-left: 0;
			margin-bottom: 15px;
		}

		.data-table th,
		.data-table td {
			text-align: left;
			padding: 5px 10px;
		}

		.total-row {
			font-weight: bold;
			background-color: #f2f2f2;
		}

		.kecamatan-group {
			margin-left: 15px;
			margin-bottom: 5px;
		}
	</style>
</head>

<body>
	<h1><?= $title ?></h1>

	<h2>PENDIDIKAN</h2>
	<table>
		<tr>
			<th>SD</th>
			<th>SMP</th>
			<th>SMA</th>
			<th>SMK</th>
			<th>D III</th>
			<th>JML CPMI</th>
		</tr>
		<tr>
			<td><?= $pendidikan['SD'] ?></td>
			<td><?= $pendidikan['SMP'] ?></td>
			<td><?= $pendidikan['SMA'] ?></td>
			<td><?= $pendidikan['SMK'] ?></td>
			<td><?= $pendidikan['D III'] ?></td>
			<td class="total-row"><?= $pendidikan['Total'] ?></td>
		</tr>
	</table>

	<h2>NEGARA TUJUAN</h2>
	<table class="data-table">
		<?php foreach ($negara_tujuan as $negara): ?>
			<tr>
				<td><strong><?= strtoupper($negara['negara_tujuan']) ?></strong></td>
				<td><?= $negara['total'] ?></td>
			</tr>
		<?php endforeach; ?>
		<tr class="total-row">
			<td><strong>JML CPMI</strong></td>
			<td><?= $pendidikan['Total'] ?></td>
		</tr>
	</table>

	<h2>KECAMATAN</h2>
	<table class="data-table">
		<?php foreach ($kecamatan as $kec): ?>
			<tr>
				<td><strong><?= strtoupper($kec['kecamatan']) ?></strong></td>
				<td><?= $kec['total'] ?></td>
			</tr>
		<?php endforeach; ?>
		<tr class="total-row">
			<td><strong>JML CPMI</strong></td>
			<td><?= $pendidikan['Total'] ?></td>
		</tr>
	</table>

	<h2>JENIS KELAMIN</h2>
	<table class="data-table">
		<tr>
			<td><strong>LAKI-LAKI</strong></td>
			<td><?= $jenis_kelamin['Laki-laki'] ?></td>
		</tr>
		<tr>
			<td><strong>PEREMPUAN</strong></td>
			<td><?= $jenis_kelamin['Perempuan'] ?></td>
		</tr>
		<tr class="total-row">
			<td><strong>JML CPMI</strong></td>
			<td><?= $jenis_kelamin['Total'] ?></td>
		</tr>
	</table>

	<h2>JABATAN</h2>
	<table class="data-table">
		<?php foreach ($jabatan as $jab): ?>
			<tr>
				<td><strong><?= strtoupper($jab['jabatan']) ?></strong></td>
				<td><?= $jab['total'] ?></td>
			</tr>
		<?php endforeach; ?>
		<tr class="total-row">
			<td><strong>JML CPMI</strong></td>
			<td><?= $pendidikan['Total'] ?></td>
		</tr>
	</table>
</body>

</html>
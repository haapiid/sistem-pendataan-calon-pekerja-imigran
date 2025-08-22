<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<title><?= $title ?></title>
	<style>
		body {
			font-family: Arial;
			font-size: 9pt;
		}

		table {
			border-collapse: collapse;
			width: 100%;
		}

		th,
		td {
			border: 1px solid #000;
			padding: 3px;
		}

		th {
			background-color: #f2f2f2;
			text-align: center;
		}

		.header {
			text-align: center;
			margin-bottom: 10px;
			font-weight: bold;
		}

		.footer {
			margin-top: 10px;
		}

		.no {
			width: 30px;
		}

		.nama {
			width: 120px;
		}

		.nik {
			width: 100px;
		}

		.jk {
			width: 30px;
		}

		.hp {
			width: 80px;
		}

		.pendidikan {
			width: 80px;
		}

		.kecamatan {
			width: 80px;
		}

		.p3mi {
			width: 120px;
		}

		.negara {
			width: 80px;
		}

		.jabatan {
			width: 80px;
		}

		.status {
			width: 60px;
		}
	</style>
</head>

<body>
	<div class="header">
		<?= $title ?>
	</div>

	<table>
		<thead>
			<tr>
				<th class="no">No</th>
				<th class="nama">NAMA</th>
				<th class="nik">NIK</th>
				<th class="jk">L/P</th>
				<th class="hp">NO HP</th>
				<th class="pendidikan">PENDIDIKAN</th>
				<th class="kecamatan">KECAMATAN</th>
				<th class="p3mi">P3MI</th>
				<th class="negara">NEGARA</th>
				<th class="jabatan">JABATAN</th>
			</tr>
		</thead>
		<tbody>
			<?php $no = 1;
			foreach ($laporan as $row): ?>
				<tr>
					<td class="no" align="center"><?= $no++ ?></td>
					<td class="nama"><?= strtoupper($row['nama_cpmi']) ?></td>
					<td class="nik"><?= $row['nik'] ?></td>
					<td class="jk" align="center"><?= ($row['jk'] == 'Laki-laki') ? 'L' : 'P' ?></td>
					<td class="hp"><?= $row['no_tlp'] ?></td>
					<td class="pendidikan"><?= $row['pendidikan_terakhir'] ?></td>
					<td class="kecamatan"><?= $row['kecamatan'] ?></td>
					<td class="p3mi"><?= $row['nama_p3mi'] ?></td>
					<td class="negara"><?= $row['negara_tujuan'] ?></td>
					<td class="jabatan"><?= $row['jabatan'] ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
		<div style="margin-top: 5px;">
			<p>Jumlah Abk : <?= $jumlah_abk ?></p>
			<p>Jumlah Non Abk : <?= $jumlah_non_abk ?></p>
		</div>

	</table>
</body>

</html>
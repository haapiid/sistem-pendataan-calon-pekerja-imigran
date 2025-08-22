<!DOCTYPE html>
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>SURAT PERNYATAAN CPMI</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			line-height: 1.3;
			margin: 1cm;
		}

		.header {
			text-align: center;
			font-weight: bold;
			margin-bottom: 20px;
			text-decoration: underline;
			font-size: 16px;
		}

		table {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 10px;
		}

		tr td:first-child {
			width: 40%;
			font-weight: bold;
			vertical-align: top;
		}

		.point {
			margin-top: 15px;
			text-align: justify;
		}

		.point-number {
			font-weight: bold;
			margin-right: 5px;
		}

		.signature {
			margin-top: 50px;
			text-align: right;
			width: 300px;
			float: right;
		}

		.underline {
			border-bottom: 1px solid black;
			display: inline-block;
			width: 200px;
			margin-top: 40px;
		}
	</style>
</head>

<body>
	<div class="header">SURAT PERNYATAAN CALON PEKERJA MIGRAN INDONESIA</div>

	<table>
		<tr>
			<td>1. NAMA CPMI</td>
			<td>: <?= strtoupper($surat['nama_cpmi']) ?></td>
		</tr>
		<tr>
			<td>2. NIK</td>
			<td>: <?= $surat['nik'] ?></td>
		</tr>
		<tr>
			<td>3. TEMPAT, TGL LAHIR</td>
			<td>: <?= strtoupper($surat['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($surat['tanggal_lahir'])) ?>
			</td>
		</tr>
		<tr>
			<td>4. ALAMAT</td>
			<td>: <?= strtoupper($surat['jalan'] . ', ') ?> KEL.<?= strtoupper($surat["kelurahan"] . ' ') ?>
				KEC.<?= strtoupper($surat['kecamatan']) ?></td>
		</tr>
		<tr>
			<td>5. AGAMA</td>
			<td>: <?= strtoupper($surat['agama']) ?></td>
		</tr>
		<tr>
			<td>6. STATUS</td>
			<td>: <?= strtoupper($surat['status_pernikahan']) ?></td>
		</tr>
		<tr>
			<td>7. PEKERJAAN</td>
			<td>: <?= strtoupper($surat['pekerjaan']) ?></td>
		</tr>
		<tr>
			<td>8. NO TLP</td>
			<td>: <?= $surat['no_tlp'] ?></td>
		</tr>
		<tr>
			<td>9. NO TLP KELUARGA</td>
			<td>: <?= $surat['no_tlp_keluarga'] ?> (<?= strtoupper($surat['hubungan_keluarga']) ?>)</td>
		</tr>
		<tr>
			<td>10. JENIS PEKERJAAN YANG DILAMAR</td>
			<td>: <?= strtoupper($surat['jabatan']) ?></td>
		</tr>
		<tr>
			<td>11. PENDIDIKAN TERAKHIR</td>
			<td>: <?= strtoupper($surat['pendidikan_terakhir']) ?></td>
		</tr>
	</table>

	<div class="point">
		<span class="point-number">6.</span> Saya akan bekerja di Luar Negeri dengan Negara Penempatan
		<?= strtoupper($surat['negara_tujuan']) ?> selama masa kontrak <?= $surat['masa_kontrak'] ?> Tahun
	</div>

	<div class="point">
		<span class="point-number">7.</span> Bahwa saya sudah membaca perjanjian penempatan dalam proses penempatan ke
		luar negeri.
	</div>

	<div class="point">
		<span class="point-number">8.</span> Bahwa dokumen yang saya serahkan kepada petugas Disnakerin Kota Tegal
		adalah benar, apabila dikemudian hari dokumen tersebut dinyatakan palsu maka saya bersedia dibawa ke
		pengadilan.
	</div>

	<div class="point">
		<span class="point-number">9.</span> Bahwa jika terjadi permasalahan dengan phlak P3MI baik didalam maupun
		diluar negeri maka saya akan menyelesaikan secara kekeluargaan dan tidak akan melibatkan phlak dinas karena
		proses penempatan ini adalah pilihan saya
	</div>

	<div class="point">
		<span class="point-number">10.</span> Surat pernyataan ini saya buat dengan sebenar-benarnya untuk digunakan
		seperlunya
	</div>

	<div class="signature">
		<?php
		$bulan = [
			1 => 'Januari',
			'Februari',
			'Maret',
			'April',
			'Mei',
			'Juni',
			'Juli',
			'Agustus',
			'September',
			'Oktober',
			'November',
			'Desember'
		];
		$tanggal = date('d') . ' ' . $bulan[date('n')] . ' ' . date('Y');
		?>

		Tegal, <?= $tanggal ?><br><br>
		Yang menyatakan,<br><br><br>
		<div class="underline"></div><br>
		<strong><?= strtoupper($surat['nama_cpmi']) ?></strong>
	</div>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>CETAK PDF</title>
	<style>
		/* PDF-SPECIFIC STYLES */
		@page {
			margin: 1cm;
			/* Mengurangi margin */
			size: A4 portrait;
		}

		body {
			font-family: "DejaVu Sans", "Arial Unicode MS", Arial, sans-serif;
			margin: 0;
			padding: 0;
			text-transform: uppercase;
			font-size: 10pt;
			line-height: 1.3;
		}

		/* PAGE BREAK CONTROL - HAPUS SEMUA PAGE BREAK */
		.page-break,
		.no-break {
			page-break-inside: avoid;
			page-break-after: avoid;
		}

		/* LAYOUT STYLES */
		.header {
			text-align: center;
			margin-bottom: 10px;
			/* Mengurangi margin */
		}

		.header h1 {
			margin: 0;
			font-size: 14pt;
			/* Mengurangi ukuran font */
			font-weight: bold;
		}

		.header h2 {
			margin: 3px 0 0 0;
			/* Mengurangi margin */
			font-size: 12pt;
			/* Mengurangi ukuran font */
		}

		.section {
			margin-bottom: 10px;
			/* Mengurangi margin */
		}

		.section h3 {
			margin: 0 0 5px 0;
			/* Mengurangi margin */
			font-size: 11pt;
			/* Mengurangi ukuran font */
			text-decoration: underline;
		}

		.section ul {
			list-style-type: none;
			padding: 0;
			margin: 0 0 5px 0;
			/* Mengurangi margin */
		}

		.section ul li {
			margin-bottom: 5px;
			/* Mengurangi margin */
		}

		.section table {
			width: 100%;
			border-collapse: collapse;
			margin: 5px 0;
			/* Mengurangi margin */
			font-size: 9pt;
			/* Mengurangi ukuran font tabel */
		}

		.section table th,
		.section table td {
			border: 1px solid #000;
			padding: 4px;
			/* Mengurangi padding */
			text-align: left;
		}

		/* FOOTER STYLING */
		.footer-container {
			margin-top: 100px;
			/* Mengurangi margin */
			position: relative;
			/* Ubah dari fixed ke relative */
			bottom: auto;
			width: 100%;
		}

		.footer-date {
			text-align: right;
			width: 100%;
			margin-bottom: 5px;
			font-size: 9pt;
		}

		.signature-row {
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
			align-items: center;
		}

		.signature-column {
			width: 50%;
			flex: 1;
			text-align: center;
			border: 3px green solid;
			box-sizing: border-box;
		}

		.signature-title {
			margin-bottom: 10px;
			font-size: 9pt;
		}

		.signature-line {
			width: 150px;
			/* Mengurangi panjang garis */
			border-top: 1px solid #000;
			margin: 40px auto 5px auto;
			/* Mengurangi margin atas */
		}

		.signature-name {
			margin-top: 5px;
			font-size: 9pt;
			/* Mengurangi ukuran font */
		}

		/* FIX FOR CHECKMARKS IN PDF */
		li:after {
			content: "✔ ";
			font-size: 8pt;
			/* Mengurangi ukuran font */
		}
	</style>
</head>

<body>
	<div class="header no-break">
		<h1><?= strtoupper($wawancara['nama_p3mi']) ?></h1>
		<h2>NEGARA TUJUAN: <?= strtoupper($wawancara['negara_tujuan']) ?></h2>
	</div>

	<div class="section no-break">
		<h3>CEK LIST BERKAS CPMI</h3>
		<ul>
			<li>1. EKTP</li>
			<li>2. FOTOCOPI KK</li>
			<li>3. FOTOCOPI AKTE LAHIR</li>
			<li>4. FOTOCOPI SURAT NIKAH/ AKTE CERAI MATI</li>
			<li>5. FOTOCOPY SERTIFIKAT KOMPETENSI</li>
			<li>6. SURAT IZIN KELUARGA</li>
			<li>7. PERJANJIAN PENEMPATAN</li>
			<li>8. SURAT PERNYATAAN CPMI</li>
		</ul>
	</div>

	<div class="section no-break">
		<h3>IDENTITAS CPMI</h3>
		<table>
			<tr>
				<th>1. NAMA CPMI</th>
				<td><?= strtoupper($wawancara['nama_cpmi']) ?></td>
			</tr>
			<tr>
				<th>2. NIK</th>
				<td><?= $wawancara['nik'] ?></td>
			</tr>
			<tr>
				<th>3. TEMPAT, TGL LAHIR</th>
				<td>
					<?= strtoupper($wawancara['tempat_lahir']) . ', ' . strtoupper(date('d F Y', strtotime($wawancara['tanggal_lahir']))); ?>
				</td>
			</tr>
			<tr>
				<th>4. ALAMAT</th>
				<td><?= strtoupper($wawancara['jalan'] . ', ') ?>
					KEL.<?= strtoupper($wawancara["kelurahan"] . ' ') ?> KEC.
					<?= strtoupper($wawancara['kecamatan']) ?>
				</td>
			</tr>
			<tr>
				<th>5. AGAMA</th>
				<td><?= strtoupper($wawancara['agama']) ?></td>
			</tr>
			<tr>
				<th>6. STATUS</th>
				<td><?= strtoupper($wawancara['status_pernikahan']) ?></td>
			</tr>
			<tr>
				<th>7. PEKERJAAN</th>
				<td><?= strtoupper($wawancara['pekerjaan']) ?></td>
			</tr>
			<tr>
				<th>8. NO TLP</th>
				<td><?= $wawancara['no_tlp'] ?></td>
			</tr>
			<tr>
				<th>9. NO TLP KELUARGA</th>
				<td><?= $wawancara['no_tlp_keluarga'] ?> (<?= strtoupper($wawancara['hubungan_keluarga']) ?>)</td>
			</tr>
			<tr>
				<th>10. JENIS PEKERJAAN YANG DILAMAR</th>
				<td><?= strtoupper($wawancara['jabatan']) ?></td>
			</tr>
			<tr>
				<th>11. PENDIDIKAN TERAKHIR</th>
				<td><?= strtoupper($wawancara['pendidikan_terakhir']) ?></td>
			</tr>
		</table>
	</div>

	<div class="section no-break">
		<h3>WAWANCARA CPMI</h3>
		<ul>
			<?php
			$hasil = json_decode($wawancara['hasil_wawancara'], true);
			?>
			<?php if ($hasil[0] === "Tidak"): ?>
				<li>1. CPMI BELUM PERNAH BEKERJA KE LUAR NEGERI</li>
			<?php endif; ?>
			<li>2. CPMI MENDAPATKAN INFORMASI LOWONGAN KERJA DARI <?= strtoupper($hasil[1]) ?></li>
			<li>3. MOTIVASI CPMI INGIN BEKERJA DILUAR NEGERI KARENA <?= strtoupper($hasil[2]) ?></li>
			<li>4. BERDASARKAN PENGAKUAN CPMI SAAT INI BERADA DALAM KONDISI YANG SEHAT DAN BAIK SECARA JASMANI DAN
				ROHANI</li>
			<li>5. CPMI SUDAH DAPAT IJIN DARI <?= strtoupper($hasil[4]) ?></li>
		</ul>
	</div>

	<div class="footer-container no-break">
		<div class="footer-date">
			TEGAL, <?= strtoupper(date('d F Y')) ?>
		</div>

		<table style="width: 100%; margin-top: 60px;">
			<tr>
				<td style="width: 50%; text-align: center;">
					<div style="margin-bottom: 80px; font-size: 9pt;">CALON PEKERJA MIGRAN</div>
					<div style="width: 150px; border-top: 1px solid #000; margin: 0 auto;"></div>
					<div style="margin-top: 5px; font-size: 9pt;">(<?= strtoupper($wawancara['nama_cpmi']) ?>)
					</div>
				</td>
				<td style="width: 50%; text-align: center;">
					<div style="margin-bottom: 80px; font-size: 9pt;">PEWAWANCARA</div>
					<div style="width: 150px; border-top: 1px solid #000; margin: 0 auto;"></div>
					<div style="margin-top: 5px; font-size: 9pt;">(<?= strtoupper($hasil[5]) ?>)</div>
				</td>
			</tr>
		</table>
	</div>
</body>

</html>
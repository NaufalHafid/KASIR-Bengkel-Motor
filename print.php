<?php
@ob_start();
session_start();
if (empty($_SESSION['admin'])) {
	echo '<script>window.location="login.php";</script>';
	exit;
}
require 'config.php';
include $view;
$lihat = new view($config);
$toko = $lihat->toko();
$hsl = $lihat->penjualan();
?>
<!DOCTYPE html>
<html>

<head>
	<title>Print Struk</title>
	<link rel="stylesheet" href="assets/css/bootstrap.css">
	<style>
		body {
			font-size: 16px;
		}

		.struk-container {
			max-width: 700px;
			margin: 0 auto;
			border: 1px solid #ddd;
			padding: 20px;
		}

		.table-bordered th,
		.table-bordered td {
			border: 1px solid black !important;
		}

		.text-center {
			text-align: center;
		}

		.text-right {
			text-align: right;
		}

		.footer-note {
			margin-top: 20px;
			font-size: 18px;
		}
	</style>
</head>

<body onload="window.print();">
	<div class="struk-container">
		<div class="text-center">
			<p style="font-size: 25px; font-weight: bold;"><?php echo $toko['nama_toko']; ?></p>
			<p style="font-size: 20px;"><?php echo $toko['alamat_toko']; ?></p>
			<p style="font-size: 18px;">Tanggal: <?php echo date("j F Y, G:i"); ?></p>
			<p style="font-size: 18px;">Kasir: <?php echo htmlentities($_GET['nm_member']); ?></p>
		</div>

		<hr>

		<table class="table table-bordered">
			<thead>
				<tr style="background-color:#f0f0f0;">
					<th>No.</th>
					<th>Barang</th>
					<th>Jumlah</th>
					<th>Total</th>
				</tr>
			</thead>
			<tbody>
				<?php $no = 1;
				foreach ($hsl as $isi) { ?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo $isi['nama_barang']; ?></td>
						<td><?php echo $isi['jumlah']; ?></td>
						<td>Rp.<?php echo number_format($isi['total']); ?></td>
					</tr>
				<?php } ?>
			</tbody>
		</table>

		<div class="text-right" style="margin-top: 10px; font-size: 18px;">
			<?php $hasil = $lihat->jumlah(); ?>
			<p>Total : Rp.<?php echo number_format($hasil['bayar']); ?>,-</p>
			<p>Bayar : Rp.<?php echo number_format(htmlentities($_GET['bayar'])); ?>,-</p>
			<p>Kembali : Rp.<?php echo number_format(htmlentities($_GET['kembali'])); ?>,-</p>
		</div>

		<div class="text-center footer-note">
			<p>Terima Kasih Telah Berbelanja di Toko Kami!</p>
		</div>

		<div class="text-right" style="margin-top: 40px;">
			<p>Padang, <?php echo date('d-m-Y'); ?></p>
			<br><br><br>
			<h5>Faras Motor</h5>
		</div>
	</div>
</body>

</html>

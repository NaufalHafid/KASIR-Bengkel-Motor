<?php
$bulan_tes = array(
	'01' => "Januari",
	'02' => "Februari",
	'03' => "Maret",
	'04' => "April",
	'05' => "Mei",
	'06' => "Juni",
	'07' => "Juli",
	'08' => "Agustus",
	'09' => "September",
	'10' => "Oktober",
	'11' => "November",
	'12' => "Desember"
);
?>
<div class="row">
	<div class="col-md-12">
		<h4>
			<?php if (!empty($_GET['cari'])) { ?>
				Data Laporan Jasa <?= $bulan_tes[$_POST['bln']]; ?> <?= $_POST['thn']; ?>
				<?php if (!empty($_POST['kasir'])) { ?> - Kasir: <?= $_POST['kasir']; ?><?php } ?>
				<?php } elseif (!empty($_GET['hari'])) { ?>
					Data Laporan Jasa <?= $_POST['hari']; ?>
					<?php if (!empty($_POST['kasir'])) { ?> - Kasir: <?= $_POST['kasir']; ?><?php } ?>
					<?php } else { ?>
						Data Laporan Jasa <?= $bulan_tes[date('m')]; ?> <?= date('Y'); ?>
						<?php if (!empty($_POST['kasir'])) { ?> - Kasir: <?= $_POST['kasir']; ?><?php } ?>
						<?php } ?>
		</h4>
		<br />
		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<h5 class="card-title m-0 font-weight-bold text-primary">Filter Laporan Jasa</h5>
			</div>
			<div class="card-body">
				<form method="post" action="index.php?page=laporan-jasa&cari=ok">
					<div class="row g-3 align-items-end mb-3">
						<div class="col-md-2 col-sm-6">
							<label for="selectMonth" class="form-label">Pilih Bulan</label>
							<select name="bln" id="selectMonth" class="form-control">
								<?php
								$current_month = date('m');
								foreach ($bulan_tes as $key => $value) {
									$selected = ($key == $current_month) ? 'selected="selected"' : '';
									echo "<option value='$key' $selected>$value</option>";
								}
								?>
							</select>
						</div>
						<div class="col-md-2 col-sm-6">
							<label for="selectYear" class="form-label">Pilih Tahun</label>
							<?php
							$now = date('Y');
							$current_year = date('Y');
							echo "<select name='thn' id='selectYear' class='form-control'>";
							for ($a = 2017; $a <= $now; $a++) {
								$selected = ($a == $current_year) ? 'selected="selected"' : '';
								echo "<option value='$a' $selected>$a</option>";
							}
							echo "</select>";
							?>
						</div>
						<div class="col-md-2 col-sm-6"> <label for="selectKasirMonthly" class="form-label">Pilih Kasir</label>
							<select name="kasir" id="selectKasirMonthly" class="form-control">
								<option value="">Semua Kasir</option>
								<?php
								// Pastikan $lihat->get_all_kasir() tersedia di PHP backend Anda
								// Jika tidak, Anda perlu mendefinisikannya atau menggunakan data lain
								$kasir_list = isset($lihat) && method_exists($lihat, 'get_all_kasir') ? $lihat->get_all_kasir() : [];
								foreach ($kasir_list as $kasir) {
									$selected = (!empty($_POST['kasir']) && $_POST['kasir'] == $kasir['id_member']) ? 'selected' : '';
									echo "<option value='{$kasir['id_member']}' $selected>" . htmlspecialchars($kasir['nm_member']) . "</option>";
								}
								?>
							</select>
						</div>
						<div class="col-md-4 col-sm-12 d-flex align-items-end justify-content-start"> <input type="hidden" name="periode" value="ya">
							<button class="btn btn-primary m-1">
								<i class="fa fa-search"></i> <span class="d-none d-md-inline">Cari</span>
							</button>
							<a href="index.php?page=laporan-jasa" class="btn btn-success m-1">
								<i class="fa fa-retweet"></i> <span class="d-none d-md-inline">Refresh</span>
							</a>
							<?php if (!empty($_GET['cari'])) { ?>
								<a href="excel-jasa.php?cari=yes&bln=<?= htmlspecialchars($_POST['bln']); ?>&thn=<?= htmlspecialchars($_POST['thn']); ?>&kasir=<?= !empty($_POST['kasir']) ? htmlspecialchars($_POST['kasir']) : ''; ?>" class="btn btn-info m-1">
									<i class="fa fa-download"></i> <span class="d-none d-md-inline">Excel</span>
								</a>
							<?php } else { ?>
								<a href="excel-jasa.php" class="btn btn-info m-1"><i class="fa fa-download"></i> <span class="d-none d-md-inline">Excel</span></a>
							<?php } ?>
						</div>
					</div>
				</form>

				<hr class="my-4">

				<form method="post" action="index.php?page=laporan-jasa&hari=cek">
					<div class="row g-3 align-items-end">
						<div class="col-md-3 col-sm-6">
							<label for="selectDay" class="form-label">Pilih Hari</label>
							<input type="date" value="<?= date('Y-m-d'); ?>" class="form-control" name="hari" id="selectDay">
						</div>
						<div class="col-md-3 col-sm-6"> <label for="selectKasirDaily" class="form-label">Pilih Kasir</label>
							<select name="kasir" id="selectKasirDaily" class="form-control">
								<option value="">Semua Kasir</option>
								<?php
								// Pastikan $lihat->get_all_kasir() tersedia di PHP backend Anda
								foreach ($kasir_list as $kasir) {
									$selected = (!empty($_POST['kasir']) && $_POST['kasir'] == $kasir['id_member']) ? 'selected' : '';
									echo "<option value='{$kasir['id_member']}' $selected>" . htmlspecialchars($kasir['nm_member']) . "</option>";
								}
								?>
							</select>
						</div>
						<div class="col-md-5 col-sm-12 d-flex align-items-end justify-content-start"> <input type="hidden" name="periode" value="ya">
							<button class="btn btn-primary m-1">
								<i class="fa fa-search"></i> <span class="d-none d-md-inline">Cari</span>
							</button>
							<a href="index.php?page=laporan-jasa" class="btn btn-success m-1">
								<i class="fa fa-retweet"></i> <span class="d-none d-md-inline">Refresh</span>
							</a>
							<?php if (!empty($_GET['hari'])) { ?>
								<a href="excel-jasa.php?hari=cek&tgl=<?= htmlspecialchars($_POST['hari']); ?>&kasir=<?= !empty($_POST['kasir']) ? htmlspecialchars($_POST['kasir']) : ''; ?>" class="btn btn-info m-1">
									<i class="fa fa-download"></i> <span class="d-none d-md-inline"> Excel</span>
								</a>
							<?php } else { ?>
								<a href="excel-jasa.php" class="btn btn-info m-1"><i class="fa fa-download"></i><span class="d-none d-md-inline"> Excel</span></a>
							<?php } ?>
						</div>
					</div>
				</form>
			</div>
		</div>
		<br />
		<br />
		<!-- view jasa -->
		<div class="card">
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered w-100 table-sm" id="example1">
						<thead>
							<tr style="background:#DFF0D8;color:#333;">
								<th>No</th>
								<th>ID Jasa</th>
								<th>Nama Jasa</th>
								<th>Harga</th>
								<th>Kasir</th>
								<th>Tanggal Input</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$no = 1;
							$total_harga = 0;
							if (!empty($_GET['cari'])) {
								$periode = $_POST['bln'] . '-' . $_POST['thn'];
								$kasir = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
								$hasil = $lihat->periode_jasa($periode, $kasir);
							} elseif (!empty($_GET['hari'])) {
								$hari = $_POST['hari'];
								$kasir = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
								$hasil = $lihat->hari_jasa($hari, $kasir);
							} else {
								$kasir = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
								$hasil = $lihat->jasa($kasir);
							}

							if (!empty($hasil)) {
								foreach ($hasil as $isi) {
									$total_harga += $isi['harga'];
							?>
									<tr>
										<td><?= $no; ?></td>
										<td><?= $isi['id_jasa']; ?></td>
										<td><?= $isi['nama_jasa']; ?></td>
										<td>Rp.<?= number_format($isi['harga']); ?>,-</td>
										<td><?= $isi['nm_member'] ?? '-'; ?></td>
										<td><?= $isi['tgl_input']; ?></td>
									</tr>
								<?php $no++;
								}
							} else { ?>
								<tr>
									<td colspan="6" class="text-center">Tidak ada data ditemukan</td>
								</tr>
							<?php } ?>
						</tbody>
						<tfoot>
							<tr>
								<th colspan="3">Total Jasa</th>
								<th style="background:#0bb365;color:#fff;">Rp.<?= number_format($total_harga); ?>,-</th>
								<th colspan="2"></th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
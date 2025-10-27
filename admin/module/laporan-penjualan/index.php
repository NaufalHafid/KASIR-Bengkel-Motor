<?php
// Array untuk nama bulan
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

// Nilai default untuk bulan dan tahun saat ini yang akan ditampilkan
$current_month_display = date('m');
$current_year_display = date('Y');

// Menentukan judul laporan dan parameter pengambilan data berdasarkan filter GET atau POST
if (!empty($_GET['cari'])) {
	$bulan_laporan = $_POST['bln'];
	$tahun_laporan = $_POST['thn'];
	$kasir_laporan = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
	$judul_laporan = "Data Laporan Penjualan " . $bulan_tes[$bulan_laporan] . " " . $tahun_laporan;
	if ($kasir_laporan) {
		// Idealnya, tampilkan nama kasir jika tersedia, bukan hanya ID
		$judul_laporan .= " - Kasir: " . htmlspecialchars($_POST['kasir']);
	}
} elseif (!empty($_GET['hari'])) {
	$hari_laporan = $_POST['hari'];
	$kasir_laporan = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
	$judul_laporan = "Data Laporan Penjualan " . htmlspecialchars($hari_laporan);
	if ($kasir_laporan) {
		$judul_laporan .= " - Kasir: " . htmlspecialchars($_POST['kasir']);
	}
} else {
	// Default: Judul untuk bulan dan tahun sekarang
	$bulan_laporan = $current_month_display;
	$tahun_laporan = $current_year_display;
	$kasir_laporan = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
	$judul_laporan = "Data Laporan Penjualan " . $bulan_tes[$bulan_laporan] . " " . $tahun_laporan;
	if ($kasir_laporan) {
		$judul_laporan .= " - Kasir: " . htmlspecialchars($_POST['kasir']);
	}
}

// Asumsikan objek $lihat sudah diinisialisasi dan memiliki metode yang diperlukan.
// Contoh: $lihat = new NamaKelasDatabaseAnda();
?>
<div class="row">
	<div class="col-md-12">
		<h4><?= htmlspecialchars($judul_laporan); ?></h4>
		<br />
		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<h5 class="card-title m-0 font-weight-bold text-primary">Filter Laporan Penjualan Bulanan/Tahunan</h5>
			</div>
			<div class="card-body">
				<form method="post" action="index.php?page=laporan-penjualan&cari=ok">
					<div class="row g-3 align-items-end mb-3">
						<div class="col-md-2 col-sm-6">
							<label for="selectMonth" class="form-label">Pilih Bulan</label>
							<select name="bln" id="selectMonth" class="form-control">
								<?php
								// Menentukan bulan yang terpilih di dropdown, utamakan dari POST, jika tidak ada gunakan bulan sekarang
								$selected_month = !empty($_POST['bln']) ? $_POST['bln'] : $current_month_display;
								foreach ($bulan_tes as $key => $value) {
									$selected = ($key == $selected_month) ? 'selected="selected"' : '';
									echo "<option value='$key' $selected>$value</option>";
								}
								?>
							</select>
						</div>
						<div class="col-md-2 col-sm-6">
							<label for="selectYear" class="form-label">Pilih Tahun</label>
							<?php
							$now = date('Y');
							// Menentukan tahun yang terpilih, utamakan dari POST, jika tidak ada gunakan tahun sekarang
							$selected_year = !empty($_POST['thn']) ? $_POST['thn'] : $current_year_display;
							echo "<select name='thn' id='selectYear' class='form-control'>";
							for ($a = 2017; $a <= $now; $a++) {
								$selected = ($a == $selected_year) ? 'selected="selected"' : '';
								echo "<option value='$a' $selected>$a</option>";
							}
							echo "</select>";
							?>
						</div>
						<div class="col-md-2 col-sm-6"> <label for="selectKasirMonthly" class="form-label">Pilih Kasir</label>
							<select name="kasir" id="selectKasirMonthly" class="form-control">
								<option value="">Semua Kasir</option>
								<?php
								$kasir_list = $lihat->get_all_kasir(); // Ambil daftar kasir
								$selected_kasir_post = !empty($_POST['kasir']) ? $_POST['kasir'] : '';
								foreach ($kasir_list as $kasir_item) {
									$selected = ($selected_kasir_post == $kasir_item['id_member']) ? 'selected' : '';
									echo "<option value='{$kasir_item['id_member']}' $selected>" . htmlspecialchars($kasir_item['nm_member']) . "</option>";
								}
								?>
							</select>
						</div>
						<div class="col-md-4 col-sm-12 d-flex align-items-end justify-content-start"> <input type="hidden" name="periode" value="ya">
							<button class="btn btn-primary m-1">
								<i class="fas fa-search"></i>
								<span class="d-none d-md-inline">Cari</span>
							</button>
							<a href="index.php?page=laporan-penjualan" class="btn btn-success m-1">
								<i class="fa fa-retweet"></i> <span class="d-none d-md-inline">Refresh</span>
							</a>
							<?php if (!empty($_GET['cari'])) { ?>
								<a href="excel-penjualan.php?cari=yes&bln=<?= htmlspecialchars($_POST['bln']); ?>&thn=<?= htmlspecialchars($_POST['thn']); ?>&kasir=<?= !empty($_POST['kasir']) ? htmlspecialchars($_POST['kasir']) : ''; ?>" class="btn btn-info m-1">
									<i class="fa fa-download"></i> <span class="d-none d-md-inline">Excel</span>
								</a>
							<?php } elseif (!empty($_GET['hari'])) { ?>
								<a href="excel-penjualan.php?hari=cek&tgl=<?= htmlspecialchars($_POST['hari']); ?>&kasir=<?= !empty($_POST['kasir']) ? htmlspecialchars($_POST['kasir']) : ''; ?>" class="btn btn-info m-1">
									<i class="fa fa-download"></i> <span class="d-none d-md-inline">Excel</span>
								</a>
							<?php } else { ?>
								<a href="excel-penjualan.php?cari=yes&bln=<?= $current_month_display; ?>&thn=<?= $current_year_display; ?>&kasir=" class="btn btn-info m-1">
									<i class="fa fa-download"></i> <span class="d-none d-md-inline">Excel</span>
								</a>
							<?php } ?>
						</div>
					</div>
				</form>

				<hr class="my-4">

				<form method="post" action="index.php?page=laporan-penjualan&hari=cek">
					<div class="row g-3 align-items-end">
						<div class="col-md-3 col-sm-6">
							<label for="selectDay" class="form-label">Pilih Hari</label>
							<input type="date" value="<?= !empty($_POST['hari']) ? htmlspecialchars($_POST['hari']) : date('Y-m-d'); ?>" class="form-control" name="hari" id="selectDay">
						</div>
						<div class="col-md-3 col-sm-6"> <label for="selectKasirDaily" class="form-label">Pilih Kasir</label>
							<select name="kasir" id="selectKasirDaily" class="form-control">
								<option value="">Semua Kasir</option>
								<?php
								// $kasir_list sudah diambil di atas
								foreach ($kasir_list as $kasir_item) {
									$selected = ($selected_kasir_post == $kasir_item['id_member']) ? 'selected' : '';
									echo "<option value='{$kasir_item['id_member']}' $selected>" . htmlspecialchars($kasir_item['nm_member']) . "</option>";
								}
								?>
							</select>
						</div>
						<div class="col-md-5 col-sm-12 d-flex align-items-end justify-content-start"> <input type="hidden" name="filter_tipe" value="harian">
							<button class="btn btn-primary m-1">
								<i class="fa fa-search"></i> <span class="d-none d-md-inline">Cari</span>
							</button>
							<a href="index.php?page=laporan-penjualan" class="btn btn-success m-1">
								<i class="fa fa-retweet"></i> <span class="d-none d-md-inline">Refresh</span>
							</a>
							<?php if (!empty($_GET['hari'])) { ?>
								<a href="excel-penjualan.php?hari=cek&tgl=<?= htmlspecialchars($_POST['hari']); ?>&kasir=<?= !empty($_POST['kasir']) ? htmlspecialchars($_POST['kasir']) : ''; ?>" class="btn btn-info m-1">
									<i class="fa fa-download"></i> Excel
								</a>
							<?php } else if (empty($_GET['cari'])) { // Tombol Excel Harian default jika tidak ada filter lain aktif
							?>
								<a href="excel-penjualan.php?hari=cek&tgl=<?= date('Y-m-d'); ?>&kasir=" class="btn btn-info m-1">
									<i class="fa fa-download"></i><span class="d-none d-md-inline"> Excel</span>
								</a>
							<?php } ?>
						</div>
					</div>
				</form>
			</div>
		</div>
		<br />
		<br />

		<div class="card">
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered table-sm" id="example1">
						<thead>
							<tr style="background:#DFF0D8;color:#333;">
								<th>No</th>
								<th>ID Barang</th>
								<th>Nama Barang</th>
								<th style="width:10%;">Jumlah</th>
								<th style="width:10%;">Modal</th>
								<th style="width:10%;">Total</th>
								<th>Keuntungan</th>
								<th>Kasir</th>
								<th>Tanggal Input</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$no = 1;
							$jumlah_total_item = 0;
							$bayar_total = 0;
							$modal_keseluruhan = 0;
							$hasil = []; // Inisialisasi $hasil sebagai array kosong

							if (!empty($_GET['cari'])) {
								$periode = $_POST['bln'] . '-' . $_POST['thn'];
								$kasir_filter = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
								$hasil = $lihat->periode_jual($periode, $kasir_filter);
							} elseif (!empty($_GET['hari'])) {
								$hari_filter = $_POST['hari'];
								$kasir_filter = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
								$hasil = $lihat->hari_jual($hari_filter, $kasir_filter);
							} else {
								// DEFAULT: Tampilkan data untuk bulan dan tahun sekarang
								$periode_sekarang = date('m') . '-' . date('Y');
								// Periksa apakah ada filter kasir dari form POST meskipun tidak ada ?cari atau ?hari di URL
								// Ini berguna jika pengguna memilih kasir lalu menghapus parameter URL.
								$kasir_filter_default = !empty($_POST['kasir']) && empty($_GET['cari']) && empty($_GET['hari']) ? $_POST['kasir'] : null;
								$hasil = $lihat->periode_jual($periode_sekarang, $kasir_filter_default);
							}

							if (!empty($hasil)) {
								foreach ($hasil as $isi) {
									$modal_per_transaksi = $isi['harga_beli'] * $isi['jumlah'];
									$keuntungan_per_transaksi = $isi['total'] - $modal_per_transaksi;

									$bayar_total += $isi['total'];
									$modal_keseluruhan += $modal_per_transaksi;
									$jumlah_total_item += $isi['jumlah'];
							?>
									<tr>
										<td><?php echo $no; ?></td>
										<td><?php echo htmlspecialchars($isi['id_barang']); ?></td>
										<td><?php echo htmlspecialchars($isi['nama_barang']); ?></td>
										<td><?php echo htmlspecialchars($isi['jumlah']); ?> </td>
										<td>Rp.<?php echo number_format($modal_per_transaksi); ?>,-</td>
										<td>Rp.<?php echo number_format($isi['total']); ?>,-</td>
										<td>Rp.<?php echo number_format($keuntungan_per_transaksi); ?>,-</td>
										<td><?php echo htmlspecialchars($isi['nm_member']); ?></td>
										<td><?php echo htmlspecialchars($isi['tanggal_input']); ?></td>
										<td>
											<a href="fungsi/hapus/hapus.php?nota=hapus&id=<?php echo $isi['id_nota']; ?>"
												class="btn btn-danger btn-sm"
												onclick="return confirm('Yakin ingin menghapus data ini?')">
												<button class="btn btn-danger btn-sm">
													<i class="fas fa-trash d-md-none"></i>
													<span class="d-none d-md-inline">Hapus</span>
												</button>
											</a>
										</td>
									</tr>
								<?php $no++;
								}
							} else { ?>
								<tr>
									<td colspan="9" class="text-center">Tidak ada data ditemukan untuk periode/filter yang dipilih.</td>
								</tr>
							<?php } ?>
						</tbody>
						<tfoot>
							<tr>
								<th colspan="3">Total Terjual</th>
								<th><?php echo $jumlah_total_item; ?></th>
								<th>Rp.<?php echo number_format($modal_keseluruhan); ?>,-</th>
								<th>Rp.<?php echo number_format($bayar_total); ?>,-</th>
								<th colspan="2">Total Keuntungan</th>
								<th style="background:#0bb365;color:#fff;"> Rp.<?php echo number_format($bayar_total - $modal_keseluruhan); ?>,-</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
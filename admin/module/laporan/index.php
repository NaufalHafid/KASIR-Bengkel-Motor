<?php
// Pastikan file koneksi dan class view sudah di-include
// require_once 'path/to/koneksi.php'; // Sesuaikan path jika perlu
// require_once 'path/to/class/view.php'; // Sesuaikan path jika perlu

// Inisialisasi objek $lihat (asumsi ini sudah ada di lingkungan Anda)
// $lihat = new View($db); // Contoh inisialisasi jika 'View' adalah class Anda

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

// Mendapatkan list kasir (diambil sekali saja)
// Pastikan fungsi ini tersedia dan mengembalikan array
// Contoh data dummy jika belum terhubung ke database
// $kasir_list = [
//     ['id_member' => 'admin', 'nm_member' => 'Admin'],
//     ['id_member' => 'kasir1', 'nm_member' => 'Kasir A'],
//     ['id_member' => 'kasir2', 'nm_member' => 'Kasir B'],
// ];
// Jika menggunakan database, gunakan:
// $kasir_list = $lihat->get_all_kasir();
?>
<div class="row">
    <div class="col-md-12">
        <h4>
            <?php if (!empty($_GET['cari'])) { ?>
                Data Laporan Toko <?= $bulan_tes[$_POST['bln']]; ?> <?= $_POST['thn']; ?>
                <!-- <?php if (!empty($_POST['kasir'])) {
                            // Cari nama kasir dari $kasir_list
                            $selected_kasir_name = '';
                            foreach ($kasir_list as $k) {
                                if ($k['id_member'] == $_POST['kasir']) {
                                    $selected_kasir_name = $k['nm_member'];
                                    break;
                                }
                            }
                        ?> - Kasir: <?= $selected_kasir_name; ?><?php } ?> -->
            <?php } elseif (!empty($_GET['hari'])) { ?>
                Data Laporan Toko Tanggal <?= $_POST['hari']; ?>
                <!-- <?php if (!empty($_POST['kasir'])) {
                            $selected_kasir_name = '';
                            foreach ($kasir_list as $k) {
                                if ($k['id_member'] == $_POST['kasir']) {
                                    $selected_kasir_name = $k['nm_member'];
                                    break;
                                }
                            }
                        ?> - Kasir: <?= $selected_kasir_name; ?><?php } ?> -->
            <?php } else { ?>
                Data Laporan Toko <?= $bulan_tes[date('m')]; ?> <?= date('Y'); ?>
                <?php if (!empty($_POST['kasir'])) {
                    $selected_kasir_name = '';
                    foreach ($kasir_list as $k) {
                        if ($k['id_member'] == $_POST['kasir']) {
                            $selected_kasir_name = $k['nm_member'];
                            break;
                        }
                    }
                ?> - Kasir: <?= $selected_kasir_name; ?><?php } ?>
                <?php } ?>
        </h4>
        <br />
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h5 class="card-title m-0 font-weight-bold text-primary">Filter Laporan Toko</h5>
            </div>
            <div class="card-body">
                <form method="post" action="index.php?page=laporan&cari=ok">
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
                            <a href="index.php?page=laporan" class="btn btn-success m-1">
                                <i class="fa fa-retweet"></i> <span class="d-none d-md-inline">Refresh</span>
                            </a>
                            <?php if (!empty($_GET['cari'])) { ?>
                                <a href="excel-laporan.php?cari=yes&bln=<?= htmlspecialchars($_POST['bln']); ?>&thn=<?= htmlspecialchars($_POST['thn']); ?>&kasir=<?= !empty($_POST['kasir']) ? htmlspecialchars($_POST['kasir']) : ''; ?>" class="btn btn-info m-1">
                                    <i class="fa fa-download"></i> <span class="d-none d-md-inline">Excel</span>
                                </a>
                            <?php } else { ?>
                                <a href="excel-laporan.php" class="btn btn-info m-1"><i class="fa fa-download"></i> <span class="d-none d-md-inline">Excel</span></a>
                            <?php } ?>
                        </div>
                    </div>
                </form>

                <hr class="my-4">

                <form method="post" action="index.php?page=laporan&hari=cek">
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
                            <a href="index.php?page=laporan" class="btn btn-success m-1">
                                <i class="fa fa-retweet"></i> <span class="d-none d-md-inline">Refresh</span>
                            </a>
                            <?php if (!empty($_GET['hari'])) { ?>
                                <a href="excel-laporan.php?hari=cek&tgl=<?= htmlspecialchars($_POST['hari']); ?>&kasir=<?= !empty($_POST['kasir']) ? htmlspecialchars($_POST['kasir']) : ''; ?>" class="btn btn-info m-1">
                                    <i class="fa fa-download"></i> <span class="d-none d-md-inline"> Excel</span>
                                </a>
                            <?php } else { ?>
                                <a href="excel-laporan.php" class="btn btn-info m-1"><i class="fa fa-download"></i><span class="d-none d-md-inline"> Excel</span></a>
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
                <h5 class="card-title">Laporan Penjualan</h5>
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
        <br />

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Laporan Pengeluaran</h5>
                <div class="table-responsive">
                    <table class="table table-bordered w-100 table-sm" id="example2">
                        <thead>
                            <tr style="background:#DFF0D8;color:#333;">
                                <th style="width:5%;">No</th>
                                <th style="width:12%;">ID Pengeluaran</th>
                                <th style="width:25%;">Nama Pengeluaran</th>
                                <th style="width:8%;">Jumlah</th>
                                <th style="width:12%;">Harga Satuan</th>
                                <th style="width:12%;">Total Harga</th>
                                <th style="width:14%;">Kasir</th>
                                <th style="width:12%;">Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $bayar_pengeluaran = 0; // Total harga pengeluaran
                            $jumlah_item_pengeluaran = 0; // Total jumlah item pengeluaran
                            $hasil_pengeluaran = []; // Inisialisasi $hasil_pengeluaran

                            if (!empty($_GET['cari'])) {
                                $periode = $_POST['bln'] . '-' . $_POST['thn'];
                                $kasir_id = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
                                // Asumsi: $lihat->periode_pengeluaran($periode, $kasir_id) mengembalikan data
                                // $hasil_pengeluaran = [['id_pengeluaran' => 'OUT001', 'nama_pengeluaran' => 'Uang Makan', 'jumlah' => 2, 'harga' => 15000, 'nm_member' => 'Kasir A', 'tgl_input' => '2025-05-20'],];
                                $hasil_pengeluaran = $lihat->periode_pengeluaran($periode, $kasir_id);
                            } elseif (!empty($_GET['hari'])) {
                                $hari_pilih = $_POST['hari'];
                                $kasir_id = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
                                // Asumsi: $lihat->hari_pengeluaran($hari_pilih, $kasir_id) mengembalikan data
                                // $hasil_pengeluaran = [['id_pengeluaran' => 'OUT002', 'nama_pengeluaran' => 'Token Listrik', 'jumlah' => 1, 'harga' => 100000, 'nm_member' => 'Kasir B', 'tgl_input' => '2025-05-25'],];
                                $hasil_pengeluaran = $lihat->hari_pengeluaran($hari_pilih, $kasir_id);
                            } else {
                                $kasir_id = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
                                // Asumsi: $lihat->pengeluaran1($kasir_id) mengembalikan data
                                // $hasil_pengeluaran = [['id_pengeluaran' => 'OUT003', 'nama_pengeluaran' => 'Pembelian ATK', 'jumlah' => 5, 'harga' => 5000, 'nm_member' => 'Admin', 'tgl_input' => '2025-05-24'],];
                                $hasil_pengeluaran = $lihat->pengeluaran1($kasir_id);
                            }

                            if (!empty($hasil_pengeluaran)) {
                                foreach ($hasil_pengeluaran as $isi) {
                                    $total_pengeluaran_per_item = $isi['harga'] * $isi['jumlah'];
                                    $bayar_pengeluaran += $total_pengeluaran_per_item;
                                    $jumlah_item_pengeluaran += $isi['jumlah'];
                            ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td><?php echo $isi['id_pengeluaran']; ?></td>
                                        <td><?php echo $isi['nama_pengeluaran']; ?></td>
                                        <td><?php echo $isi['jumlah']; ?></td>
                                        <td>Rp.<?php echo number_format($isi['harga']); ?>,-</td>
                                        <td>Rp.<?php echo number_format($total_pengeluaran_per_item); ?>,-</td>
                                        <td><?php echo $isi['nm_member']; ?></td>
                                        <td><?php echo $isi['tgl_input']; ?></td>
                                    </tr>
                                <?php $no++;
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data ditemukan</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total Pengeluaran</th>
                                <th><?php echo $jumlah_item_pengeluaran; ?></th>
                                <th></th>
                                <th colspan="3" style="background:#0bb365;color:#fff;">Rp.<?php echo number_format($bayar_pengeluaran); ?>,-</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <br />

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Laporan Jasa</h5>
                <div class="table-responsive">
                    <table class="table table-bordered w-100 table-sm" id="example3">
                        <thead>
                            <tr style="background:#DFF0D8;color:#333;">
                                <th style="width:5%;">No</th>
                                <th style="width:15%;">ID Jasa</th>
                                <th style="width:30%;">Nama Jasa</th>
                                <th style="width:15%;">Harga</th>
                                <th style="width:20%;">Kasir</th>
                                <th style="width:15%;">Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $total_harga_jasa = 0;
                            $hasil_jasa = []; // Inisialisasi $hasil_jasa

                            if (!empty($_GET['cari'])) {
                                $periode = $_POST['bln'] . '-' . $_POST['thn'];
                                $kasir_id = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
                                // Asumsi: $lihat->periode_jasa($periode, $kasir_id) mengembalikan data
                                // $hasil_jasa = [['id_jasa' => 'JSA001', 'nama_jasa' => 'Pasang Ban', 'harga' => 40000, 'nm_member' => 'Kasir A', 'tgl_input' => '2025-05-20'],];
                                $hasil_jasa = $lihat->periode_jasa($periode, $kasir_id);
                            } elseif (!empty($_GET['hari'])) {
                                $hari_pilih = $_POST['hari'];
                                $kasir_id = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
                                // Asumsi: $lihat->hari_jasa($hari_pilih, $kasir_id) mengembalikan data
                                // $hasil_jasa = [['id_jasa' => 'JSA002', 'nama_jasa' => 'Ganti Oli', 'harga' => 50000, 'nm_member' => 'Kasir B', 'tgl_input' => '2025-05-25'],];
                                $hasil_jasa = $lihat->hari_jasa($hari_pilih, $kasir_id);
                            } else {
                                $kasir_id = !empty($_POST['kasir']) ? $_POST['kasir'] : null;
                                // Asumsi: $lihat->jasa($kasir_id) mengembalikan data
                                // $hasil_jasa = [['id_jasa' => 'JSA003', 'nama_jasa' => 'Isi Angin', 'harga' => 1000, 'nm_member' => 'Admin', 'tgl_input' => '2025-05-24'],];
                                $hasil_jasa = $lihat->jasa($kasir_id);
                            }

                            if (!empty($hasil_jasa)) {
                                foreach ($hasil_jasa as $isi) {
                                    $total_harga_jasa += $isi['harga'];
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
                                <th colspan="3" class="text-right">Total Jasa</th>
                                <th style="background:#0bb365;color:#fff;">Rp.<?= number_format($total_harga_jasa); ?>,-</th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Total Keseluruhan</h5>
        <div class="table-responsive">
            <table class="table table-bordered w-100 table-sm" id="overallSummary">
                <tr>
                    <th class="text-right">Total Keuntungan Penjualan Barang</th>
                    <th style="background:#DFF0D8;color:#333;"> Rp.<?php echo number_format($bayar_total - $modal_keseluruhan); ?>,-</th>
                </tr>
                <tr>
                    <th class="text-right">Total Pengeluaran</th>
                    <th style="background:#DFF0D8;color:#333;">Rp.<?php echo number_format($bayar_pengeluaran); ?>,-</th>
                </tr>
                <tr>
                    <th class="text-right">Total Pendapatan Jasa</th>
                    <th style="background:#DFF0D8;color:#333;">Rp.<?= number_format($total_harga_jasa); ?>,-</th>
                </tr>
                <tr>
                    <th class="text-right">Total Keuntungan Bersih</th>
                    <th style="background:#0bb365;color:#fff;"> Rp.<?php echo number_format(($bayar_total - $modal_keseluruhan) + $total_harga_jasa - $bayar_pengeluaran); ?>,-</th>
                </tr>
            </table>
        </div>
    </div>
</div>
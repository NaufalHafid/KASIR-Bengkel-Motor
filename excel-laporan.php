<?php
// Pastikan file koneksi dan class view sudah di-include
require 'config.php';
require 'fungsi/view/view.php'; // Sesuaikan path jika perlu

// Inisialisasi objek $db (asumsi koneksi database sudah dibuat di koneksi.php)
// Contoh inisialisasi jika koneksi Anda mengembalikan objek PDO
// $db = new PDO('mysql:host=localhost;dbname=nama_database', 'user', 'password');

$lihat = new view($config); // Inisialisasi objek View

// --- HEADER UNTUK FILE EXCEL ---
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Toko_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

$bulan_tes = array(
    '01' => "Januari", '02' => "Februari", '03' => "Maret", '04' => "April",
    '05' => "Mei", '06' => "Juni", '07' => "Juli", '08' => "Agustus",
    '09' => "September", '10' => "Oktober", '11' => "November", '12' => "Desember"
);

// Mendapatkan list kasir (diambil sekali saja)
$kasir_list = $lihat->get_all_kasir(); // Asumsi ada fungsi ini di class View Anda

$judul_laporan = "Data Laporan Toko ";
$periode_display = "";
$kasir_display = "";

// Ambil parameter filter
$bln = isset($_GET['bln']) ? $_GET['bln'] : date('m');
$thn = isset($_GET['thn']) ? $_GET['thn'] : date('Y');
$hari_pilih = isset($_GET['tgl']) ? $_GET['tgl'] : date('Y-m-d');
$kasir_id = isset($_GET['kasir']) && $_GET['kasir'] != '' ? $_GET['kasir'] : null;

// Tentukan judul laporan berdasarkan filter
if (isset($_GET['cari']) && $_GET['cari'] == 'yes') {
    $periode_display = $bulan_tes[$bln] . " " . $thn;
    $judul_laporan .= "Bulan " . $periode_display;
} elseif (isset($_GET['hari']) && $_GET['hari'] == 'cek') {
    $periode_display = $hari_pilih;
    $judul_laporan .= "Tanggal " . $periode_display;
} else {
    $periode_display = $bulan_tes[date('m')] . " " . date('Y');
    $judul_laporan .= $periode_display;
}

if ($kasir_id) {
    $selected_kasir_name = '';
    foreach ($kasir_list as $k) {
        if ($k['id_member'] == $kasir_id) {
            $selected_kasir_name = $k['nm_member'];
            break;
        }
    }
    $kasir_display = " - Kasir: " . $selected_kasir_name;
    $judul_laporan .= $kasir_display;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Toko</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #DFF0D8;
            color: #333;
        }
        .text-right {
            text-align: right;
        }
        .bg-green {
            background-color: #0bb365;
            color: #fff;
        }
    </style>
</head>
<body>

    <center>
        <h3><?= $judul_laporan; ?></h3>
    </center>

    <br>

    <h4>Laporan Penjualan</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Modal</th>
                <th>Total Jual</th>
                <th>Keuntungan</th>
                <th>Kasir</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $bayar = 0; // Total jual
            $jumlah = 0; // Total jumlah barang
            $modal = 0; // Total modal
            $hasil = [];

            if (isset($_GET['cari']) && $_GET['cari'] == 'yes') {
                $periode = $bln . '-' . $thn;
                $hasil = $lihat->periode_jual($periode, $kasir_id);
            } elseif (isset($_GET['hari']) && $_GET['hari'] == 'cek') {
                $hasil = $lihat->hari_jual($hari_pilih, $kasir_id);
            } else {
                $hasil = $lihat->jual($kasir_id);
            }

            if (!empty($hasil)) {
                foreach ($hasil as $isi) {
                    $keuntungan_per_transaksi = $isi['total'] - ($isi['harga_beli'] * $isi['jumlah']);
                    $bayar += $isi['total'];
                    $modal += $isi['harga_beli'] * $isi['jumlah'];
                    $jumlah += $isi['jumlah'];
            ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $isi['id_barang']; ?></td>
                        <td><?= $isi['nama_barang']; ?></td>
                        <td><?= $isi['jumlah']; ?></td>
                        <td>Rp.<?= number_format($isi['harga_beli'] * $isi['jumlah']); ?>,-</td>
                        <td>Rp.<?= number_format($isi['total']); ?>,-</td>
                        <td>Rp.<?= number_format($keuntungan_per_transaksi); ?>,-</td>
                        <td><?= $isi['nm_member']; ?></td>
                        <td><?= $isi['tanggal_input']; ?></td>
                    </tr>
            <?php
                    $no++;
                }
            } else {
            ?>
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data ditemukan</td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Penjualan</th>
                <th><?= $jumlah; ?></th>
                <th>Rp.<?= number_format($modal); ?>,-</th>
                <th>Rp.<?= number_format($bayar); ?>,-</th>
                <th colspan="3" class="bg-green">Rp.<?= number_format($bayar - $modal); ?>,-</th>
            </tr>
        </tfoot>
    </table>

    <br>

    <h4>Laporan Pengeluaran</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pengeluaran</th>
                <th>Nama Pengeluaran</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total Harga</th>
                <th>Kasir</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $bayar_pengeluaran = 0; // Total harga pengeluaran
            $jumlah_item_pengeluaran = 0; // Total jumlah item pengeluaran
            $hasil_pengeluaran = [];

            if (isset($_GET['cari']) && $_GET['cari'] == 'yes') {
                $periode = $bln . '-' . $thn;
                $hasil_pengeluaran = $lihat->periode_pengeluaran($periode, $kasir_id);
            } elseif (isset($_GET['hari']) && $_GET['hari'] == 'cek') {
                $hasil_pengeluaran = $lihat->hari_pengeluaran($hari_pilih, $kasir_id);
            } else {
                $hasil_pengeluaran = $lihat->pengeluaran1($kasir_id);
            }

            if (!empty($hasil_pengeluaran)) {
                foreach ($hasil_pengeluaran as $isi) {
                    $total_pengeluaran_per_item = $isi['harga'] * $isi['jumlah'];
                    $bayar_pengeluaran += $total_pengeluaran_per_item;
                    $jumlah_item_pengeluaran += $isi['jumlah'];
            ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $isi['id_pengeluaran']; ?></td>
                        <td><?= $isi['nama_pengeluaran']; ?></td>
                        <td><?= $isi['jumlah']; ?></td>
                        <td>Rp.<?= number_format($isi['harga']); ?>,-</td>
                        <td>Rp.<?= number_format($total_pengeluaran_per_item); ?>,-</td>
                        <td><?= $isi['nm_member']; ?></td>
                        <td><?= $isi['tgl_input']; ?></td>
                    </tr>
            <?php
                    $no++;
                }
            } else {
            ?>
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data ditemukan</td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Pengeluaran</th>
                <th><?= $jumlah_item_pengeluaran; ?></th>
                <th></th>
                <th colspan="3" class="bg-green">Rp.<?= number_format($bayar_pengeluaran); ?>,-</th>
            </tr>
        </tfoot>
    </table>

    <br>

    <h4>Laporan Jasa</h4>
    <table>
        <thead>
            <tr>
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
            $total_harga_jasa = 0;
            $hasil_jasa = [];

            if (isset($_GET['cari']) && $_GET['cari'] == 'yes') {
                $periode = $bln . '-' . $thn;
                $hasil_jasa = $lihat->periode_jasa($periode, $kasir_id);
            } elseif (isset($_GET['hari']) && $_GET['hari'] == 'cek') {
                $hasil_jasa = $lihat->hari_jasa($hari_pilih, $kasir_id);
            } else {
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
            <?php
                    $no++;
                }
            } else {
            ?>
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data ditemukan</td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Jasa</th>
                <th class="bg-green">Rp.<?= number_format($total_harga_jasa); ?>,-</th>
                <th colspan="2"></th>
            </tr>
        </tfoot>
    </table>

    <br>

    <h4>Total Keseluruhan</h4>
    <table>
        <tr>
            <th class="text-right">Total Keuntungan Penjualan</th>
            <th class="bg-green">Rp.<?= number_format($bayar - $modal); ?>,-</th>
        </tr>
        <tr>
            <th class="text-right">Total Pengeluaran</th>
            <th class="bg-green">Rp.<?= number_format($bayar_pengeluaran); ?>,-</th>
        </tr>
        <tr>
            <th class="text-right">Total Jasa</th>
            <th class="bg-green">Rp.<?= number_format($total_harga_jasa); ?>,-</th>
        </tr>
        <tr>
            <th class="text-right">Total Bersih</th>
            <th class="bg-green">Rp.<?= number_format(($bayar - $modal) + $total_harga_jasa - $bayar_pengeluaran); ?>,-</th>
        </tr>
    </table>

</body>
</html>
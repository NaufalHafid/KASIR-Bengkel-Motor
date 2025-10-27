<?php
require 'config.php';
require 'fungsi/view/view.php';

$lihat = new view($config);

// Set headers untuk download file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Penjualan_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Fungsi untuk konversi bulan
function bulan($bln)
{
    $bulan = array(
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
    return $bulan[$bln];
}

// Ambil parameter filter
$filter_periode = '';
$filter_kasir = '';

if (isset($_GET['cari'])) {
    $bln = $_GET['bln'] ?? date('m');
    $thn = $_GET['thn'] ?? date('Y');
    $filter_periode = bulan($bln) . ' ' . $thn;
    $kasir = $_GET['kasir'] ?? '';

    if (!empty($kasir)) {
        $sql_kasir = "SELECT nm_member FROM member WHERE id_member = ?";
        $row_kasir = $config->prepare($sql_kasir);
        $row_kasir->execute([$kasir]);
        $data_kasir = $row_kasir->fetch();
        $filter_kasir = $data_kasir['nm_member'] ?? '';
    }

    $hasil = $lihat->periode_jual($bln . '-' . $thn, $kasir);
} elseif (isset($_GET['hari'])) {
    $tgl = $_GET['tgl'] ?? date('Y-m-d');
    $filter_periode = date('d F Y', strtotime($tgl));
    $kasir = $_GET['kasir'] ?? '';

    if (!empty($kasir)) {
        $sql_kasir = "SELECT nm_member FROM member WHERE id_member = ?";
        $row_kasir = $config->prepare($sql_kasir);
        $row_kasir->execute([$kasir]);
        $data_kasir = $row_kasir->fetch();
        $filter_kasir = $data_kasir['nm_member'] ?? '';
    }

    $hasil = $lihat->hari_jual($tgl, $kasir);
} else {
    $filter_periode = bulan(date('m')) . ' ' . date('Y');
    $hasil = $lihat->jual();
}

// Hitung total
$total_penjualan = 0;
$total_jumlah = 0;
$total_modal = 0;
$total_keuntungan = 0;

foreach ($hasil as $data) {
    $subtotal_modal = $data['harga_beli'] * $data['jumlah'];
    $keuntungan = $data['total'] - $subtotal_modal;

    $total_penjualan += $data['total'];
    $total_jumlah += $data['jumlah'];
    $total_modal += $subtotal_modal;
    $total_keuntungan += $keuntungan;
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        .total {
            font-weight: bold;
            background-color: #e6e6e6;
        }

        .keuntungan {
            background-color: #0bb365;
            color: #fff;
        }
    </style>
</head>

<body>
    <h2>Laporan Penjualan</h2>

    <?php if (!empty($filter_periode)): ?>
        <p>Periode: <?= $filter_periode ?></p>
    <?php endif; ?>

    <?php if (!empty($filter_kasir)): ?>
        <p>Kasir: <?= $filter_kasir ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Modal</th>
                <th>Total</th>
                <th>Keuntungan</th>
                <th>Kasir</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($hasil as $row): ?>
                <?php
                $modal = $row['harga_beli'] * $row['jumlah'];
                $keuntungan = $row['total'] - $modal;
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['id_barang'] ?></td>
                    <td><?= $row['nama_barang'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>Rp <?= number_format($modal, 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($keuntungan, 0, ',', '.') ?></td>
                    <td><?= $row['nm_member'] ?? '-' ?></td>
                    <td><?= $row['tanggal_input'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="3">Total Terjual</td>
                <td><?= $total_jumlah ?></td>
                <td>Rp <?= number_format($total_modal, 0, ',', '.') ?></td>
                <td>Rp <?= number_format($total_penjualan, 0, ',', '.') ?></td>
                <td class="keuntungan">Rp <?= number_format($total_keuntungan, 0, ',', '.') ?></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <p>Dicetak pada: <?= date('d F Y H:i:s') ?></p>
</body>

</html>
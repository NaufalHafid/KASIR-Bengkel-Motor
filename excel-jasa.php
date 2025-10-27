<?php
require 'config.php';
require 'fungsi/view/view.php';

$lihat = new view($config);

// Set headers untuk download file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Jasa_" . date('Y-m-d') . ".xls");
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

    $hasil = $lihat->periode_jasa($bln . '-' . $thn, $kasir);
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

    $hasil = $lihat->hari_jasa($tgl, $kasir);
} else {
    $filter_periode = bulan(date('m')) . ' ' . date('Y');
    $hasil = $lihat->jasa();
}

// Hitung total
$total_jasa = 0;
foreach ($hasil as $data) {
    $total_jasa += $data['harga'];
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Jasa</title>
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
    </style>
</head>

<body>
    <h2>Laporan Jasa</h2>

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
                <th>ID Jasa</th>
                <th>Nama Jasa</th>
                <th>Harga</th>
                <th>Kasir</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($hasil as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['id_jasa'] ?></td>
                    <td><?= $row['nama_jasa'] ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= $row['nm_member'] ?? '-' ?></td>
                    <td><?= $row['tgl_input'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="3">Total Jasa</td>
                <td>Rp <?= number_format($total_jasa, 0, ',', '.') ?></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <p>Dicetak pada: <?= date('d F Y H:i:s') ?></p>
</body>

</html>
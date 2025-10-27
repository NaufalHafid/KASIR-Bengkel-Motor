<?php
session_start();
if (!empty($_SESSION['admin'])) {
    require '../../config.php';

    if (!empty($_GET['jasa'])) {
        try {
            // Validasi input
            $id = htmlentities($_POST['id'] ?? '');
            $nama = htmlentities($_POST['nama'] ?? '');
            $harga = htmlentities($_POST['harga'] ?? 0);
            $tgl = htmlentities($_POST['tgl'] ?? '');
            $id_member = $_SESSION['admin']['id_member'] ?? '';

            // Validasi data wajib
            if (empty($id) || empty($nama) || empty($tgl)) {
                throw new Exception("Data tidak lengkap!");
            }

            // Validasi harga harus angka positif
            if (!is_numeric($harga) || $harga < 0) {
                throw new Exception("Harga tidak valid!");
            }

            // Persiapkan data
            $data = [
                $id,
                $nama,
                $harga,
                $tgl,
                $id_member // Tambahkan id_member
            ];

            // Query dengan parameter binding
            $sql = 'INSERT INTO jasa (id_jasa, nama_jasa, harga, tgl_input, id_member) 
                    VALUES (?, ?, ?, ?, ?)';

            $row = $config->prepare($sql);

            if (!$row->execute($data)) {
                throw new Exception("Gagal menyimpan data!");
            }

            // Redirect dengan notifikasi sukses
            $_SESSION['success_message'] = "Data jasa berhasil ditambahkan";
            header("Location: ../../index.php?page=jasa&success=tambah-data");
            exit();
        } catch (Exception $e) {
            // Tangani error dan redirect dengan notifikasi
            $_SESSION['error_message'] = $e->getMessage();
            header("Location: ../../index.php?page=jasa&error=true");
            exit();
        }
    }

    // Bagian untuk penjualan (tetap sama)
    if (!empty($_GET['jual'])) {
        $id = $_GET['id'] ?? '';

        if (empty($id)) {
            echo '<script>alert("ID Barang tidak valid!");window.location="../../index.php?page=jual"</script>';
            exit();
        }

        $sql = 'SELECT * FROM barang WHERE id_barang = ?';
        $row = $config->prepare($sql);
        $row->execute([$id]);
        $hsl = $row->fetch();

        if (!$hsl) {
            echo '<script>alert("Barang tidak ditemukan!");window.location="../../index.php?page=jual"</script>';
            exit();
        }

        if ($hsl['stok'] > 0) {
            $kasir = $_GET['id_kasir'] ?? '';
            $jumlah = 1;
            $total = $hsl['harga_jual'];
            $tgl = date("j F Y, G:i");

            $data1 = [
                $id,
                $kasir,
                $jumlah,
                $total,
                $tgl
            ];

            $sql1 = 'INSERT INTO penjualan (id_barang, id_member, jumlah, total, tanggal_input) 
                     VALUES (?, ?, ?, ?, ?)';

            $row1 = $config->prepare($sql1);

            if ($row1->execute($data1)) {
                header("Location: ../../index.php?page=jual&success=tambah-data");
            } else {
                echo '<script>alert("Gagal menambahkan ke keranjang!");window.location="../../index.php?page=jual"</script>';
            }
        } else {
            echo '<script>alert("Stok Barang Anda Telah Habis!");window.location="../../index.php?page=jual#keranjang"</script>';
        }
    }
} else {
    header("Location: ../../index.php");
    exit();
}

<?php
session_start();
if (!empty($_SESSION['admin'])) {
    require '../../config.php';

    // Hapus pengeluaran
    if (isset($_GET['pengeluaran'])) {
        $id = isset($_GET['id']) ? htmlentities($_GET['id']) : '';
        if (!empty($id)) {
            $data[] = $id;
            $sql = 'DELETE FROM pengeluaran WHERE id_pengeluaran=?';
            $row = $config->prepare($sql);
            $row->execute($data);
            echo '<script>window.location="../../index.php?page=pengeluaran&&remove=hapus-data"</script>';
        }
    }

    // Hapus 
    if (isset($_GET['jasa'])) {
        $id = isset($_GET['id']) ? htmlentities($_GET['id']) : '';
        if (!empty($id)) {
            $data[] = $id;
            $sql = 'DELETE FROM jasa WHERE id_jasa=?';
            $row = $config->prepare($sql);
            $row->execute($data);
            echo '<script>window.location="../../index.php?page=jasa&&remove=hapus-data"</script>';
        }
    }

    // Hapus Kategori
    if (isset($_GET['kategori'])) {
        $id = isset($_GET['id']) ? htmlentities($_GET['id']) : '';
        if (!empty($id)) {
            $data[] = $id;
            $sql = 'DELETE FROM kategori WHERE id_kategori=?';
            $row = $config->prepare($sql);
            $row->execute($data);
            echo '<script>window.location="../../index.php?page=kategori&&remove=hapus-data"</script>';
        }
    }

    // Hapus Barang
    if (isset($_GET['barang'])) {
        $id = isset($_GET['id']) ? htmlentities($_GET['id']) : '';
        if (!empty($id)) {
            $data[] = $id;
            $sql = 'DELETE FROM barang WHERE id_barang=?';
            $row = $config->prepare($sql);
            $row->execute($data);
            echo '<script>window.location="../../index.php?page=barang&&remove=hapus-data"</script>';
        }
    }

    // Hapus nota
    if (isset($_GET['nota'])) {
        $id = isset($_GET['id']) ? htmlentities($_GET['id']) : '';
        if (!empty($id)) {
            $data[] = $id;
            $sql = 'DELETE FROM nota WHERE id_nota=?';
            $row = $config->prepare($sql);
            $row->execute($data);
            echo '<script>window.location="../../index.php?page=laporan-penjualan&&remove=hapus-data"</script>';
        }
    }


    // Hapus Item Penjualan
    if (isset($_GET['jual'])) {
        $brg = isset($_GET['brg']) ? htmlentities($_GET['brg']) : '';
        $id = isset($_GET['id']) ? htmlentities($_GET['id']) : '';

        if (!empty($brg) && !empty($id)) {
            $dataI[] = $brg;
            $sqlI = 'SELECT * FROM barang WHERE id_barang=?';
            $rowI = $config->prepare($sqlI);
            $rowI->execute($dataI);
            $hasil = $rowI->fetch();

            $data[] = $id;
            $sql = 'DELETE FROM penjualan WHERE id_penjualan=?';
            $row = $config->prepare($sql);
            $row->execute($data);
            echo '<script>window.location="../../index.php?page=jual"</script>';
        }
    }

    // Reset Penjualan
    if (isset($_GET['penjualan'])) {
        $sql = 'DELETE FROM penjualan';
        $row = $config->prepare($sql);
        $row->execute();
        echo '<script>window.location="../../index.php?page=jual"</script>';
    }

    // Hapus Laporan
    if (isset($_GET['laporan'])) {
        $sql = 'DELETE FROM nota';
        $row = $config->prepare($sql);
        $row->execute();
        echo '<script>window.location="../../index.php?page=laporan&remove=hapus"</script>';
    }
}

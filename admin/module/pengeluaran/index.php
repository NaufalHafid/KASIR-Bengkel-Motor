<h4>Data Pengeluaran FARRAS MOTOR</h4>
<br />
<?php if (isset($_GET['success-stok'])) { ?>
    <div class="alert alert-success">
        <p>Tambah Stok Berhasil !</p>
    </div>
<?php } ?>
<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success">
        <p>Tambah Data Berhasil !</p>
    </div>
<?php } ?>
<?php if (isset($_GET['remove'])) { ?>
    <div class="alert alert-danger">
        <p>Hapus Data Berhasil !</p>
    </div>
<?php } ?>

<!-- Trigger the modal with a button -->
<button type="button" class="btn btn-primary btn-md mr-2 col-lg-2 col-sm-12 mt-1" data-toggle="modal" data-target="#myModal">
    <i class="fa fa-plus"></i> Insert Data</button>
<a href="index.php?page=pengeluaran" class="btn btn-success btn-md col-lg-2 col-sm-12 mt-1">
    <i class="fa fa-retweet"></i> Refresh Data</a>
<div class="clearfix"></div>
<br />

<!-- view barang -->
<div class="card card-body">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm" id="example1">
            <thead>
                <tr style="background:#DFF0D8;color:#333;">
                    <th>No</th>
                    <th>ID Pengeluaran</th>
                    <th>Nama Pengeluaran</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Kasir</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $bayar = 0;
                $jumlah = 0;
                $no = 1;
                $hasil = $lihat->pengeluaran();
                foreach ($hasil as $isi) {
                    $total = $isi['harga'] * $isi['jumlah'];
                    $bayar += $total;
                    $jumlah += $isi['jumlah'];
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $isi['id_pengeluaran']; ?></td>
                        <td><?php echo $isi['nama_pengeluaran']; ?></td>
                        <td><?php echo $isi['jumlah']; ?></td>
                        <td>Rp.<?php echo number_format($isi['harga']); ?>,-</td>
                        <td>Rp.<?php echo number_format($total); ?>,-</td>
                        <td><?php echo $isi['nm_member']; ?></td>
                        <td><?php echo $isi['tgl_input']; ?></td>
                        <td>
                            <!-- <a href="fungsi/edit/edit-pengeluaran.php?id=<?php echo $isi['id_pengeluaran']; ?>" class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a> -->
                            <a href="fungsi/hapus/hapus.php?pengeluaran=hapus&id=<?php echo $isi['id_pengeluaran']; ?>"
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
                } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total Pengeluaran</th>
                    <th><?php echo $jumlah; ?></th>
                    <th></th>
                    <th colspan="4" style="background:#0bb365;color:#fff;">Rp.<?php echo number_format($bayar); ?>,-</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Modal Tambah Data -->
<div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:0px;">
            <div class="modal-header" style="background:#285c64;color:#fff;">
                <h5 class="modal-title"><i class="fa fa-plus"></i> Tambah Pengeluaran</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="fungsi/tambah/tambah-pengeluaran.php?pengeluaran=tambah" method="POST">
                <div class="modal-body">
                    <table class="table table-striped bordered">
                        <?php
                        $format = $lihat->pengeluaran_id();
                        $kasir_id = $_SESSION['admin']['id_member'];
                        $kasir_nama = $_SESSION['admin']['nm_member'];
                        ?>
                        <tr>
                            <td>ID Pengeluaran</td>
                            <td><input type="text" readonly required value="<?php echo $format; ?>" class="form-control" name="id"></td>
                        </tr>
                        <tr>
                            <td>Kasir</td>
                            <td>
                                <input type="hidden" name="id_member" value="<?php echo $kasir_id; ?>">
                                <input type="text" readonly class="form-control" value="<?php echo $kasir_nama; ?>">
                            </td>
                        </tr>
                        <tr>
                            <td>Nama Pengeluaran</td>
                            <td><input type="text" placeholder="Nama Pengeluaran" required class="form-control" name="nama"></td>
                        </tr>
                        <tr>
                            <td>Harga</td>
                            <td><input type="number" placeholder="Harga" required class="form-control" name="harga"></td>
                        </tr>
                        <tr>
                            <td>Jumlah</td>
                            <td><input type="number" required Placeholder="Jumlah" class="form-control" name="jumlah"></td>
                        </tr>
                        <tr>
                            <td>Tanggal Input</td>
                            <td><input type="text" required readonly class="form-control" value="<?php echo date("j F Y, G:i"); ?>" name="tgl"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Insert Data</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<h4>Data Jasa</h4>
<br />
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
    <i class="fa fa-plus"></i> Tambah Data</button>
<a href="index.php?page=jasa" class="btn btn-success btn-md col-lg-2 col-sm-12 mt-1">
    <i class="fa fa-retweet"></i> Refresh Data</a>
<div class="clearfix"></div>
<br />

<!-- view jasa -->
<div class="card card-body">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm" id="example1">
            <thead>
                <tr style="background:#DFF0D8;color:#333;">
                    <th>No.</th>
                    <th>ID Jasa</th>
                    <th>Nama Jasa</th>
                    <th>Harga</th>
                    <th>Kasir</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totalHarga = 0;
                $hasil = $lihat->jasa();
                $no = 1;
                foreach ($hasil as $isi) {
                ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $isi['id_jasa']; ?></td>
                        <td><?= $isi['nama_jasa']; ?></td>
                        <td>Rp.<?= number_format($isi['harga']); ?>,-</td>
                        <td><?= $isi['nm_member'] ?? '-'; ?></td>
                        <td><?= $isi['tgl_input']; ?></td>
                        <td>
                            <!-- <a href="fungsi/edit/edit-jasa.php?id=<?= $isi['id_jasa']; ?>" class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a> -->
                            <a href="fungsi/hapus/hapus.php?jasa=hapus&id=<?php echo $isi['id_jasa']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash d-md-none"></i>
                                    <span class="d-none d-md-inline">Hapus</span>
                                </button>
                            </a>
                        </td>
                    </tr>
                <?php
                    $no++;
                    $totalHarga += $isi['harga'];
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total</th>
                    <th>Rp.<?= number_format($totalHarga); ?>,-</th>
                    <th colspan="3"></th>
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
                <h5 class="modal-title"><i class="fa fa-plus"></i> Tambah Jasa</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="fungsi/tambah/tambah-jasa.php?jasa=tambah" method="POST">
                <div class="modal-body">
                    <table class="table table-striped bordered">
                        <?php
                        $format = $lihat->jasa_id();
                        $kasir_id = $_SESSION['admin']['id_member'];
                        $kasir_nama = $_SESSION['admin']['nm_member'];
                        ?>
                        <tr>
                            <td>ID Jasa</td>
                            <td><input type="text" readonly required value="<?= $format; ?>" class="form-control" name="id"></td>
                        </tr>
                        <tr>
                            <td>Kasir</td>
                            <td>
                                <input type="hidden" name="id_member" value="<?= $kasir_id; ?>">
                                <input type="text" readonly class="form-control" value="<?= $kasir_nama; ?>">
                            </td>
                        </tr>
                        <tr>
                            <td>Nama Jasa</td>
                            <td><input type="text" placeholder="Nama Jasa" required class="form-control" name="nama"></td>
                        </tr>
                        <tr>
                            <td>Harga</td>
                            <td><input type="number" required placeholder="Harga Jasa" class="form-control" name="harga"></td>
                        </tr>
                        <tr>
                            <td>Tanggal Input</td>
                            <td><input type="text" required readonly class="form-control" value="<?= date("j F Y, G:i"); ?>" name="tgl"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Data</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>
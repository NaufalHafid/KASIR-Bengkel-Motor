<?php 
	$id = $_GET['jasa'];
	$hasil = $lihat -> jasa_edit($id);
?>
<a href="index.php?page=jasa" class="btn btn-primary mb-3"><i class="fa fa-angle-left"></i> Balik </a>
<h4>Details Barang</h4>
<?php if(isset($_GET['success-stok'])){?>
<div class="alert alert-success">
	<p>Tambah Stok Berhasil !</p>
</div>
<?php }?>
<?php if(isset($_GET['success'])){?>
<div class="alert alert-success">
	<p>Tambah Data Berhasil !</p>
</div>
<?php }?>
<?php if(isset($_GET['remove'])){?>
<div class="alert alert-danger">
	<p>Hapus Data Berhasil !</p>
</div>
<?php }?>
<div class="card card-body">
	<div class="table-responsive">
		<table class="table table-striped">
			<tr>
				<td>ID Jasa</td>
				<td><?php echo $hasil['id_jasa'];?></td>
			</tr>
			<tr>
				<td>Nama Jasa</td>
				<td><?php echo $hasil['nama_jasa'];?></td>
			</tr>
			<tr>
				<td>Harga</td>
				<td><?php echo $hasil['harga'];?></td>
			</tr>			
			<tr>
				<td>Tanggal Input</td>
				<td><?php echo $hasil['tgl_input'];?></td>
			</tr>			
		</table>
	</div>
</div>
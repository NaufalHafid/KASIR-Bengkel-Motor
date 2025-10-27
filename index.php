<?php
@ob_start();
session_start();

require 'config.php';
include $view;
$lihat = new view($config);
$toko = $lihat->toko();

// Periksa apakah session admin/role sudah ada
if (!isset($_SESSION['admin'])) {
	// Redirect ke halaman login jika belum login
	header("Location: login.php");
	exit();
}

// Ambil role dengan pengecekan isset
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 0;

if ($role == 1) {
	include 'admin/template/header.php';
	include 'admin/template/sidebar.php';
	if (!empty($_GET['page'])) {
		include 'admin/module/' . $_GET['page'] . '/index.php';
	} else {
		include 'admin/template/home.php';
	}
	include 'admin/template/footer.php';
} elseif ($role == 2) {
	include 'kasir-motor/template/header.php';
	include 'kasir-motor/template/sidebar.php';
	$page = isset($_GET['page']) ? $_GET['page'] : '';
	$module_path = 'kasir-motor/module/' . $page . '/index.php';

	if ($page != '' && file_exists($module_path)) {
		include $module_path;
	} else {
		include 'kasir-motor/template/home.php';
	}

	include 'kasir-motor/template/footer.php';
} elseif ($role == 3) {
	include 'kasir-mobil/template/header.php';
	include 'kasir-mobil/template/sidebar.php';
	$page = isset($_GET['page']) ? $_GET['page'] : '';
	$module_path = 'kasir-mobil/module/' . $page . '/index.php';

	if ($page != '' && file_exists($module_path)) {
		include $module_path;
	} else {
		include 'kasir-mobil/template/home.php';
	}
	include 'kasir-mobil/template/footer.php';
} else {
	// Jika role tidak valid, redirect ke login
	header("Location: login.php");
	exit();
}

<?php
require_once __DIR__.'/../config/auth.php'; wajib_login();
$pageTitle = $pageTitle ?? 'Dashboard';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($pageTitle)?> - SIM Kendaraan Dinas</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-dark topbar px-3"><a class="navbar-brand fw-bold" href="dashboard.php">🚘 SIM Kendaraan Dinas</a><div class="text-white small">Administrator: <?=h($_SESSION['admin_nama'] ?? 'Admin')?> <a class="btn btn-sm btn-outline-light ms-2" href="logout.php">Keluar</a></div></nav>
<div class="container-fluid"><div class="row"><aside class="col-lg-2 sidebar p-3"><div class="small text-uppercase text-secondary fw-bold mb-2">Menu Utama</div>
<a class="nav-link <?= $current==='dashboard.php'?'active':'' ?>" href="dashboard.php">▦ Dashboard</a>
<a class="nav-link <?= $current==='kendaraan.php'?'active':'' ?>" href="kendaraan.php">🚘 Data Kendaraan</a>
<a class="nav-link <?= $current==='pns.php'?'active':'' ?>" href="pns.php">👤 Data PNS</a>
<a class="nav-link <?= $current==='pd.php'?'active':'' ?>" href="pd.php">🏢 Perangkat Daerah</a>
<a class="nav-link" href="laporan.php">▤ Laporan Kendaraan</a>
</aside><main class="col-lg-10 p-4">

<?php
require_once __DIR__.'/config/database.php';
$pageTitle='Dashboard';
$total=(int)$pdo->query('SELECT COUNT(*) FROM kendaraan')->fetchColumn();
$baik=(int)$pdo->query("SELECT COUNT(*) FROM kendaraan WHERE kondisi='Baik'")->fetchColumn();
$ringan=(int)$pdo->query("SELECT COUNT(*) FROM kendaraan WHERE kondisi='Rusak Ringan'")->fetchColumn();
$berat=(int)$pdo->query("SELECT COUNT(*) FROM kendaraan WHERE kondisi='Rusak Berat'")->fetchColumn();
$jumlahPns=(int)$pdo->query('SELECT COUNT(*) FROM pns')->fetchColumn();
$jumlahPd=(int)$pdo->query('SELECT COUNT(*) FROM perangkat_daerah')->fetchColumn();
$recent=$pdo->query("SELECT k.nomor_polisi,k.merk,k.model,k.kondisi,p.nama_pd FROM kendaraan k LEFT JOIN perangkat_daerah p ON p.id=k.pd_id ORDER BY k.id DESC LIMIT 5")->fetchAll();
require __DIR__.'/partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><h3 class="page-heading mb-1">Dashboard</h3><div class="text-secondary">Ringkasan inventaris kendaraan dinas pemerintah daerah.</div></div><a href="kendaraan.php?action=create" class="btn btn-primary">+ Tambah Kendaraan</a></div>
<div class="row g-3 mb-4">
<?php foreach([['Total Kendaraan',$total,'🚘','primary'],['Kondisi Baik',$baik,'✓','success'],['Rusak Ringan',$ringan,'⚠','warning'],['Rusak Berat',$berat,'!','danger'],['PNS',$jumlahPns,'👤','info'],['Perangkat Daerah',$jumlahPd,'🏢','secondary']] as $s):?>
<div class="col-6 col-md-4 col-xl-2"><div class="card stat-card h-100"><div class="card-body"><div class="text-secondary small"><?=$s[2]?> <?=$s[0]?></div><div class="stat-number text-<?=$s[3]?>"><?=$s[1]?></div></div></div></div>
<?php endforeach;?></div>
<div class="card content-card"><div class="card-body"><div class="d-flex justify-content-between mb-3"><h5 class="fw-bold mb-0">Kendaraan Terbaru</h5><a href="kendaraan.php">Lihat semua</a></div><div class="table-responsive"><table class="table"><thead><tr><th>Nomor Polisi</th><th>Merk / Model</th><th>Perangkat Daerah</th><th>Kondisi</th></tr></thead><tbody>
<?php if(!$recent):?><tr><td colspan="4" class="text-center text-secondary py-4">Belum ada data kendaraan.</td></tr><?php endif;?>
<?php foreach($recent as $r):?><tr><td class="fw-semibold"><?=h($r['nomor_polisi'])?></td><td><?=h($r['merk'].' '.$r['model'])?></td><td><?=h($r['nama_pd']??'-')?></td><td><?=h($r['kondisi'])?></td></tr><?php endforeach;?>
</tbody></table></div></div></div>
<?php require __DIR__.'/partials/footer.php';?>

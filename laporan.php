<?php
require_once __DIR__.'/config/database.php';
$pageTitle='Laporan Kendaraan'; require __DIR__.'/partials/header.php';
$rows=$pdo->query("SELECT k.*,p.nama_pd,pn.nama nama_pns,pn.nip FROM kendaraan k LEFT JOIN perangkat_daerah p ON p.id=k.pd_id LEFT JOIN pns pn ON pn.id=k.pns_id ORDER BY p.nama_pd,k.nomor_polisi")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><h3 class="page-heading mb-1">Laporan Kendaraan Dinas</h3><div class="text-secondary">Daftar inventaris kendaraan beserta pengguna dan penanggung jawab.</div></div><button onclick="window.print()" class="btn btn-outline-primary">Cetak / Simpan PDF</button></div>
<div class="card content-card"><div class="card-body"><div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>No</th><th>Nomor Polisi</th><th>Merk / Model</th><th>Tahun</th><th>Kondisi</th><th>Perangkat Daerah</th><th>Penanggung Jawab</th><th>NIP</th></tr></thead><tbody>
<?php foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><td><?=h($r['nomor_polisi'])?></td><td><?=h($r['merk'].' '.$r['model'])?></td><td><?=h($r['tahun_produksi'])?></td><td><?=h($r['kondisi'])?></td><td><?=h($r['nama_pd']??'-')?></td><td><?=h($r['nama_pns']??'-')?></td><td><?=h($r['nip']??'-')?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="8" class="text-center">Belum ada data.</td></tr><?php endif;?></tbody></table></div><div class="small text-secondary">Total kendaraan: <?=count($rows)?></div></div></div>
<style>@media print{.topbar,.sidebar,.btn{display:none!important}main{width:100%!important}.container-fluid{padding:0!important}.card{box-shadow:none!important}}</style>
<?php require __DIR__.'/partials/footer.php';?>

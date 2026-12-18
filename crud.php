<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/config/auth.php'; wajib_login();
$entities = [
'pd'=>['title'=>'Perangkat Daerah','table'=>'perangkat_daerah','fields'=>[
'kode_pd'=>['Kode PD','text',true], 'nama_pd'=>['Nama Perangkat Daerah','text',true], 'kepala_pd'=>['Kepala Perangkat Daerah','text',false], 'alamat'=>['Alamat','textarea',false], 'telepon'=>['Nomor Telepon','text',false], 'keterangan'=>['Keterangan','textarea',false]]],
'pns'=>['title'=>'PNS Penanggung Jawab','table'=>'pns','fields'=>[
'nama'=>['Nama Pegawai','text',true], 'nip'=>['NIP','text',true], 'jabatan'=>['Jabatan','text',false], 'pangkat'=>['Pangkat','text',false], 'golongan'=>['Golongan','text',false], 'pd_id'=>['Perangkat Daerah','pd',false], 'no_hp'=>['Nomor HP','text',false], 'status_pegawai'=>['Status Pegawai','status',true]]],
'kendaraan'=>['title'=>'Kendaraan Dinas','table'=>'kendaraan','fields'=>[
'nomor_polisi'=>['Nomor Polisi','text',true], 'merk'=>['Merk Kendaraan','text',true], 'model'=>['Tipe / Model','text',false], 'tahun_produksi'=>['Tahun Produksi','year',false], 'warna'=>['Warna','text',false], 'nomor_rangka'=>['Nomor Rangka','text',false], 'nomor_mesin'=>['Nomor Mesin','text',false], 'nomor_bpkb'=>['Nomor BPKB','text',false], 'kondisi'=>['Kondisi','kondisi',true], 'status_penggunaan'=>['Status Penggunaan','penggunaan',true], 'pd_id'=>['Perangkat Daerah','pd',false], 'pns_id'=>['PNS Penanggung Jawab','pns',false], 'keterangan'=>['Keterangan','textarea',false]]]
];
$key=$_GET['entity']??'kendaraan';
if(!isset($entities[$key])) exit('Modul tidak ditemukan.');
$cfg=$entities[$key]; $table=$cfg['table']; $fields=$cfg['fields'];
function options_for($pdo,$type){ if($type==='pd')return $pdo->query('SELECT id,nama_pd label FROM perangkat_daerah ORDER BY nama_pd')->fetchAll(); if($type==='pns')return $pdo->query('SELECT id,nama label FROM pns ORDER BY nama')->fetchAll(); if($type==='kondisi')return array_map(fn($x)=>['id'=>$x,'label'=>$x],['Baik','Rusak Ringan','Rusak Berat']); if($type==='penggunaan')return array_map(fn($x)=>['id'=>$x,'label'=>$x],['Digunakan','Tidak Digunakan']); if($type==='status')return array_map(fn($x)=>['id'=>$x,'label'=>$x],['Aktif','Tidak Aktif']); return []; }
$action=$_GET['action']??'list'; $id=(int)($_GET['id']??0); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $postedId=(int)($_POST['id']??0); $values=[];
  foreach($fields as $name=>$meta){$values[$name]=trim($_POST[$name]??''); if($values[$name]==='')$values[$name]=null;}
  try{
    if(isset($_POST['delete_id'])){$st=$pdo->prepare("DELETE FROM `$table` WHERE id=?");$st->execute([(int)$_POST['delete_id']]);header("Location: {$key}.php?deleted=1");exit;}
    if($postedId){$sets=implode(',',array_map(fn($f)=>"`$f`=?",array_keys($values)));$st=$pdo->prepare("UPDATE `$table` SET $sets WHERE id=?");$st->execute([...array_values($values),$postedId]);}
    else{$cols=implode(',',array_map(fn($f)=>"`$f`",array_keys($values)));$marks=implode(',',array_fill(0,count($values),'?'));$st=$pdo->prepare("INSERT INTO `$table` ($cols) VALUES ($marks)");$st->execute(array_values($values));}
    header("Location: {$key}.php?saved=1");exit;
  }catch(PDOException $e){$error='Data gagal disimpan. Pastikan kode/NIP/nomor polisi tidak duplikat dan relasi sudah benar.';}
}
$record=null;
if($action==='edit'){ $st=$pdo->prepare("SELECT * FROM `$table` WHERE id=?");$st->execute([$id]);$record=$st->fetch();if(!$record)$action='list';}
if($action==='create'||$action==='edit'){
  $pageTitle=($action==='create'?'Tambah ':'Ubah ').$cfg['title']; require __DIR__.'/partials/header.php';
?>
<div class="mb-4"><a href="<?=$key?>.php" class="text-decoration-none">← Kembali</a><h3 class="page-heading mt-2"><?=$pageTitle?></h3></div>
<div class="card content-card"><div class="card-body p-4"><form method="post"><input type="hidden" name="id" value="<?=h($record['id']??0)?>"><div class="row g-3">
<?php foreach($fields as $name=>$meta): [$label,$type,$required]=$meta; $value=$record[$name]??''; ?>
<div class="col-md-6"><label class="form-label"><?=h($label)?> <?=$required?'<span class="text-danger">*</span>':''?></label>
<?php if($type==='textarea'):?><textarea name="<?=$name?>" class="form-control" rows="3"><?=h($value)?></textarea>
<?php elseif(in_array($type,['pd','pns','kondisi','penggunaan','status'])):?><select name="<?=$name?>" class="form-select" <?=$required?'required':''?>><option value="">-- Pilih --</option><?php foreach(options_for($pdo,$type) as $o):?><option value="<?=h($o['id'])?>" <?=((string)$value===(string)$o['id'])?'selected':''?>><?=h($o['label'])?></option><?php endforeach;?></select>
<?php else:?><input class="form-control" name="<?=$name?>" type="<?=$type==='year'?'number':'text'?>" <?=$type==='year'?'min="1900" max="2099"':''?> value="<?=h($value)?>" <?=$required?'required':''?>><?php endif;?>
</div><?php endforeach;?></div><?php if($error):?><div class="alert alert-danger mt-3"><?=h($error)?></div><?php endif;?><div class="mt-4"><button class="btn btn-primary">Simpan</button> <a class="btn btn-light" href="<?=$key?>.php">Batal</a></div></form></div></div>
<?php require __DIR__.'/partials/footer.php'; exit; }
$pageTitle=$cfg['title']; require __DIR__.'/partials/header.php';
$search=trim($_GET['q']??''); $where=''; $params=[];
if($search!==''){$searchFields=array_keys($fields);$where=' WHERE '.implode(' OR ',array_map(fn($f)=>"`$f` LIKE ?",array_filter($searchFields,fn($f)=>!in_array($f,['pd_id','pns_id']))));$params=array_fill(0,substr_count($where,'?'),"%$search%");}
$sql="SELECT * FROM `$table`".$where." ORDER BY id DESC";$st=$pdo->prepare($sql);$st->execute($params);$rows=$st->fetchAll();
$labels=[];if($key==='kendaraan'){$labels=$pdo->query('SELECT k.id,p.nama_pd,pn.nama FROM kendaraan k LEFT JOIN perangkat_daerah p ON p.id=k.pd_id LEFT JOIN pns pn ON pn.id=k.pns_id')->fetchAll();} elseif($key==='pns'){$labels=$pdo->query('SELECT x.id,p.nama_pd FROM pns x LEFT JOIN perangkat_daerah p ON p.id=x.pd_id')->fetchAll();}
$lookup=[];foreach($labels as $l)$lookup[$l['id']]=$l;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><div><h3 class="page-heading mb-1">Data <?=$cfg['title']?></h3><div class="text-secondary">Kelola data: tambah, lihat, ubah, dan hapus.</div></div><a href="<?=$key?>.php?action=create" class="btn btn-primary">+ Tambah Data</a></div>
<?php if(isset($_GET['saved'])):?><div class="alert alert-success">Data berhasil disimpan.</div><?php elseif(isset($_GET['deleted'])):?><div class="alert alert-success">Data berhasil dihapus.</div><?php endif;?>
<div class="card content-card"><div class="card-body"><form class="row g-2 mb-3"><div class="col-md-5"><input class="form-control" name="q" value="<?=h($search)?>" placeholder="Cari data..."></div><div class="col-auto"><button class="btn btn-outline-primary">Cari</button> <a class="btn btn-light" href="<?=$key?>.php">Reset</a></div></form>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th>No.</th><?php foreach($fields as $meta):?><th><?=h($meta[0])?></th><?php endforeach;?><th>Aksi</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="<?=count($fields)+2?>" class="text-center text-secondary py-4">Belum ada data.</td></tr><?php endif;?>
<?php foreach($rows as $i=>$row):?><tr><td><?=$i+1?></td><?php foreach($fields as $name=>$meta):?><td><?php if($name==='pd_id'):?><?=h($lookup[$row['id']]['nama_pd']??'-')?><?php elseif($name==='pns_id'):?><?=h($lookup[$row['id']]['nama']??'-')?><?php else:?><?=h($row[$name]??'-')?><?php endif;?></td><?php endforeach;?><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?=$key?>.php?action=edit&id=<?=$row['id']?>">Ubah</a><form method="post" class="d-inline" onsubmit="return confirm('Hapus data ini?')"><input type="hidden" name="delete_id" value="<?=$row['id']?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr><?php endforeach;?>
</tbody></table></div><div class="small text-secondary">Jumlah data: <?=count($rows)?></div></div></div>
<?php require __DIR__.'/partials/footer.php';?>

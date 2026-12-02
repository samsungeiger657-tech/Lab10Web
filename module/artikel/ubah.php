<?php
$db=new Database(); $id=(int)($_GET['id']??0); $row=$db->getArticle($id);
if(!$row){echo '<p>Artikel tidak ditemukan.</p>';return;}
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $judul=trim($_POST['judul']??'');$isi=trim($_POST['isi']??'');$kategori=(int)($_POST['kategori_id']??0);$status=$_POST['status']??'draft';$tag=trim($_POST['tag']??'');
 if($judul===''||$isi===''||!in_array($status,['draft','publish'],true))$msg='Judul, isi, dan status valid wajib diisi.';
 else {try{$db->saveArticle($judul,$kategori?:null,$status,$tag,$isi,$id);$row=$db->getArticle($id);$msg='Artikel berhasil diperbarui.';}catch(Throwable $e){$msg='Gagal memperbarui artikel.';error_log($e->getMessage());}}
}
$form=new Form('', 'Perbarui Artikel');$form->addField('judul','Judul','text',[],true,$row['judul']);$form->addField('kategori_id','Kategori','select',array_column($db->getCategories(),'nama','id'),true,$row['kategori_id']);$form->addField('status','Status','radio',['draft'=>'Draft','publish'=>'Publish'],true,$row['status']);$form->addField('tag','Tag','text',[],false,$row['tag']);$form->addField('isi','Isi','textarea',[],true,$row['isi']);
?><h2>Ubah Artikel</h2><?php if($msg): ?><p class="message"><?= htmlspecialchars($msg,ENT_QUOTES,'UTF-8') ?></p><?php endif ?><?php $form->displayForm($_POST?:[]); ?>

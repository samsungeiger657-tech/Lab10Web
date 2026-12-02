<?php
$db=new Database(); $msg=''; $values=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $values=$_POST; $judul=trim($_POST['judul']??''); $isi=trim($_POST['isi']??''); $kategori=(int)($_POST['kategori_id']??0); $status=$_POST['status']??'draft'; $tag=trim($_POST['tag']??'');
 if($judul===''||$isi===''||!in_array($status,['draft','publish'],true)) $msg='Judul, isi, dan status yang valid wajib diisi.';
 else {try{$db->saveArticle($judul,$kategori?:null,$status,$tag,$isi);$msg='Artikel berhasil disimpan.';$values=[];}catch(Throwable $e){$msg='Gagal menyimpan. Periksa kategori dan database.';error_log($e->getMessage());}}
}
$form=new Form('', 'Simpan Artikel'); $form->addField('judul','Judul','text',[],true); $form->addField('kategori_id','Kategori','select',array_column($db->getCategories(),'nama','id'),true); $form->addField('status','Status','radio',['draft'=>'Draft','publish'=>'Publish'],true,'draft'); $form->addField('tag','Tag (pisahkan koma)'); $form->addField('isi','Isi','textarea',[],true);
?>
<h2>Tambah Artikel</h2><?php if($msg): ?><p class="message"><?= htmlspecialchars($msg,ENT_QUOTES,'UTF-8') ?></p><?php endif ?><?php $form->displayForm($values); ?>

<?php $db=new Database(); $rows=$db->getArticles(); ?>
<h2>Daftar Artikel</h2><p><a class="btn" href="<?= BASE_URL ?>/artikel/tambah">Tambah artikel</a></p>
<table><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= htmlspecialchars($r['judul'],ENT_QUOTES,'UTF-8') ?></td><td><?= htmlspecialchars($r['kategori']??'-',ENT_QUOTES,'UTF-8') ?></td><td><?= htmlspecialchars($r['status'],ENT_QUOTES,'UTF-8') ?></td><td><?= htmlspecialchars($r['tag'],ENT_QUOTES,'UTF-8') ?></td><td class="actions"><a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$r['id'] ?>">Ubah</a><form class="inline" method="post" action="<?= BASE_URL ?>/artikel/hapus" onsubmit="return confirm('Hapus artikel ini?')"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button>Hapus</button></form></td></tr><?php endforeach ?>
</table>

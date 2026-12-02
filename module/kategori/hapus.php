<?php if($_SERVER['REQUEST_METHOD']==='POST')(new Database())->deleteCategory((int)($_POST['id']??0));header('Location: '.BASE_URL.'/kategori/index');exit;

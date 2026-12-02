<?php
if($_SERVER['REQUEST_METHOD']==='POST'){(new Database())->deleteArticle((int)($_POST['id']??0));}
header('Location: '.BASE_URL.'/artikel/index'); exit;

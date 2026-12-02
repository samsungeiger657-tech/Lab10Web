<?php
class Database {
    protected $conn;
    public function __construct() {
        $config=require __DIR__.'/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
        $this->conn=new mysqli($config['host'],$config['username'],$config['password'],$config['db_name']);
        $this->conn->set_charset('utf8mb4');
    }
    public function query($sql) { return $this->conn->query($sql); }
    public function getAllUsers() { return $this->conn->query('SELECT id,nama,email FROM users ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC); }
    public function insertUser($nama,$email) {
        $s=$this->conn->prepare('INSERT INTO users(nama,email) VALUES(?,?)'); $s->bind_param('ss',$nama,$email); return $s->execute();
    }
    public function deleteUser($id) { $s=$this->conn->prepare('DELETE FROM users WHERE id=?'); $s->bind_param('i',$id); return $s->execute(); }
    public function getArticles() {
        return $this->conn->query('SELECT a.*,k.nama AS kategori FROM artikel a LEFT JOIN kategori k ON k.id=a.kategori_id ORDER BY a.id DESC')->fetch_all(MYSQLI_ASSOC);
    }
    public function getArticle($id) {
        $s=$this->conn->prepare('SELECT * FROM artikel WHERE id=?'); $s->bind_param('i',$id); $s->execute(); return $s->get_result()->fetch_assoc();
    }
    public function saveArticle($judul,$kategori,$status,$tag,$isi,$id=null) {
        if($id) { $s=$this->conn->prepare('UPDATE artikel SET judul=?,kategori_id=?,status=?,tag=?,isi=? WHERE id=?'); $s->bind_param('sisssi',$judul,$kategori,$status,$tag,$isi,$id); }
        else { $s=$this->conn->prepare('INSERT INTO artikel(judul,kategori_id,status,tag,isi) VALUES(?,?,?,?,?)'); $s->bind_param('sisss',$judul,$kategori,$status,$tag,$isi); }
        return $s->execute();
    }
    public function deleteArticle($id) { $s=$this->conn->prepare('DELETE FROM artikel WHERE id=?'); $s->bind_param('i',$id); return $s->execute(); }
    public function getCategories() { return $this->conn->query('SELECT * FROM kategori ORDER BY nama')->fetch_all(MYSQLI_ASSOC); }
    public function saveCategory($nama,$id=null) {
        if($id) { $s=$this->conn->prepare('UPDATE kategori SET nama=? WHERE id=?'); $s->bind_param('si',$nama,$id); }
        else { $s=$this->conn->prepare('INSERT INTO kategori(nama) VALUES(?)'); $s->bind_param('s',$nama); }
        return $s->execute();
    }
    public function getCategory($id) { $s=$this->conn->prepare('SELECT * FROM kategori WHERE id=?'); $s->bind_param('i',$id); $s->execute(); return $s->get_result()->fetch_assoc(); }
    public function deleteCategory($id) { $s=$this->conn->prepare('DELETE FROM kategori WHERE id=?'); $s->bind_param('i',$id); return $s->execute(); }
}

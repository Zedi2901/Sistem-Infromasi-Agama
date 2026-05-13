<?php
// backend/models/Pengajian.php
class Pengajian {
    private $conn;
    private $table = 'pengajian';
    public function __construct($conn) { $this->conn = $conn; }

    public function all() {
        return $this->conn->query("SELECT * FROM {$this->table} ORDER BY tanggal DESC")->fetch_all(MYSQLI_ASSOC);
    }
    public function upcoming($limit=5) {
        $sql = "SELECT * FROM {$this->table} WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT $limit";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i',$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function create($d) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (tema_pengajian, pemateri, tanggal, waktu, lokasi, deskripsi) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('ssssss', $d['tema_pengajian'], $d['pemateri'], $d['tanggal'], $d['waktu'], $d['lokasi'], $d['deskripsi']);
        return $stmt->execute();
    }
    public function update($id,$d) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET tema_pengajian=?, pemateri=?, tanggal=?, waktu=?, lokasi=?, deskripsi=? WHERE id=?");
        $stmt->bind_param('ssssssi', $d['tema_pengajian'], $d['pemateri'], $d['tanggal'], $d['waktu'], $d['lokasi'], $d['deskripsi'], $id);
        return $stmt->execute();
    }
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i',$id); return $stmt->execute();
    }
}

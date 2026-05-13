<?php
// backend/models/Infaq.php
class Infaq {
    private $conn;
    private $table = 'infaq';
    public function __construct($conn) { $this->conn = $conn; }

    public function all() {
        $sql = "SELECT i.*, u.nama_lengkap AS petugas FROM {$this->table} i
                LEFT JOIN users u ON i.petugas_input=u.id
                ORDER BY i.tanggal DESC, i.id DESC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i',$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function create($d) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (tanggal, jumlah, keterangan, petugas_input) VALUES (?,?,?,?)");
        $stmt->bind_param('sdsi', $d['tanggal'], $d['jumlah'], $d['keterangan'], $d['petugas_input']);
        return $stmt->execute();
    }
    public function update($id,$d) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET tanggal=?, jumlah=?, keterangan=? WHERE id=?");
        $stmt->bind_param('sdsi', $d['tanggal'], $d['jumlah'], $d['keterangan'], $id);
        return $stmt->execute();
    }
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        $stmt->bind_param('i',$id); return $stmt->execute();
    }
    public function totalMingguIni() {
        $sql = "SELECT COALESCE(SUM(jumlah),0) t FROM {$this->table}
                WHERE YEARWEEK(tanggal,1)=YEARWEEK(CURDATE(),1)";
        return (float)$this->conn->query($sql)->fetch_assoc()['t'];
    }
    public function totalBulanIni() {
        $sql = "SELECT COALESCE(SUM(jumlah),0) t FROM {$this->table}
                WHERE YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())";
        return (float)$this->conn->query($sql)->fetch_assoc()['t'];
    }
    public function rekapMingguan() {
        $sql = "SELECT YEARWEEK(tanggal,1) minggu,
                       MIN(tanggal) mulai, MAX(tanggal) selesai,
                       SUM(jumlah) total
                FROM {$this->table}
                GROUP BY YEARWEEK(tanggal,1)
                ORDER BY minggu DESC LIMIT 12";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}

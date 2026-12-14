<?php
class Database {
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $port;
    protected $conn;

    public function __construct() {
        $this->getConfig();
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name, $this->port);
        $this->conn->set_charset('utf8mb4');
    }

    private function getConfig() {
        $this->host = defined('DB_HOST') ? DB_HOST : 'localhost';
        $this->user = defined('DB_USER') ? DB_USER : 'root';
        $this->password = defined('DB_PASS') ? DB_PASS : '';
        $this->db_name = defined('DB_NAME') ? DB_NAME : 'latihan1';
        $this->port = defined('DB_PORT') ? DB_PORT : 3306;
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }

    public function escape($str) {
        return $this->conn->real_escape_string($str);
    }

    // Method publik khusus API (menjaga enkapsulasi $conn)
    public function getAllArticles() {
        $sql = "SELECT id, judul, isi, created_at, updated_at FROM artikel ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getArticleById($id) {
        $stmt = $this->conn->prepare("SELECT id, judul, isi, created_at, updated_at FROM artikel WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_assoc();
    }

    public function createArticle($judul, $isi) {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param('ss', $judul, $isi);
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        return false;
    }

    public function updateArticle($id, $judul, $isi) {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param('ssi', $judul, $isi, $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    public function deleteArticle($id) {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    public function getUserByUsername($username) {
        $stmt = $this->conn->prepare("SELECT id, username, password, nama, role FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}

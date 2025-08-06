<?php

class LevelModel {
    private $table = 'level';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT * FROM {$this->table}");
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM {$this->table} WHERE id_level = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambah($data) {
        $this->db->query("INSERT INTO {$this->table} (nama_level) VALUES (:nama_level)");
        $this->db->bind('nama_level', $data['nama_level']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubah($data) {
        $this->db->query("UPDATE {$this->table} SET nama_level = :nama_level WHERE id_level = :id");
        $this->db->bind('nama_level', $data['nama_level']);
        $this->db->bind('id', $data['id_level']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapus($id) {
        $this->db->query("DELETE FROM {$this->table} WHERE id_level = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}

?>

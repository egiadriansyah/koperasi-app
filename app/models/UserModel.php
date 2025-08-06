<?php

class UserModel {
    private $table = 'user';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $this->db->query("SELECT user.*, level.nama_level FROM user
                          JOIN level ON user.level_id = level.id_level");
        return $this->db->resultSet();
    }

    public function getByUsername($username)
{
    $this->db->query("SELECT u.*, l.nama_level as level
                      FROM user u
                      JOIN level l ON u.level_id = l.id_level
                      WHERE u.username = :username");
    $this->db->bind(':username', $username);
    return $this->db->single();
}
public function getById($id)
{
    $this->db->query("SELECT u.*, l.nama_level AS level
                      FROM user u
                      JOIN level l ON u.level_id = l.id_level
                      WHERE u.id_user = :id");
    $this->db->bind(':id', $id);
    return $this->db->single();
}

    // public function getById($id) {
    //     $this->db->query("SELECT * FROM {$this->table} WHERE id_user = :id");
    //     $this->db->bind('id', $id);
    //     return $this->db->single();
    // }

    public function tambah($data) {
        $this->db->query("INSERT INTO {$this->table} (nama_user, username, password, level_id)
                          VALUES (:nama_user, :username, :password, :level_id)");
        $this->db->bind('nama_user', $data['nama_user']);
        $this->db->bind('username', $data['username']);
        $this->db->bind('password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind('level_id', $data['level_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubah($data) {
        $query = "UPDATE {$this->table} SET
                  nama_user = :nama_user,
                  username = :username,
                  level_id = :level_id";

        if (!empty($data['password'])) {
            $query .= ", password = :password";
        }

        $query .= " WHERE id_user = :id_user";

        $this->db->query($query);
        $this->db->bind('nama_user', $data['nama_user']);
        $this->db->bind('username', $data['username']);
        $this->db->bind('level_id', $data['level_id']);
        $this->db->bind('id_user', $data['id_user']);
        if (!empty($data['password'])) {
            $this->db->bind('password', password_hash($data['password'], PASSWORD_DEFAULT));
        }
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapus($id) {
        $this->db->query("DELETE FROM {$this->table} WHERE id_user = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}

?>

<?php

class ItemModel
{
    private $table = 'item';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAll()
    {
        $this->db->query("SELECT * FROM {$this->table} ORDER BY id_item DESC");
        return $this->db->resultSet();
    }

    public function getById($id)
    {
        $this->db->query("SELECT * FROM {$this->table} WHERE id_item = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahData($data)
    {
        $this->db->query("INSERT INTO {$this->table} (nama_item, uom, harga_beli, harga_jual)
                          VALUES (:nama_item, :uom, :harga_beli, :harga_jual)");
        $this->db->bind('nama_item', $data['nama_item']);
                $this->db->bind('uom', $data['uom']);
        $this->db->bind('harga_beli', $data['harga_beli']);
        $this->db->bind('harga_jual', $data['harga_jual']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahData($data)
    {
        $this->db->query("UPDATE {$this->table} SET
                          nama_item = :nama_item,
                          uom = :uom,
                          harga_beli = :harga_beli,
                          harga_jual = :harga_jual
                          WHERE id_item = :id");
        $this->db->bind('nama_item', $data['nama_item']);
        $this->db->bind('uom', $data['uom']);
        $this->db->bind('harga_beli', $data['harga_beli']);
        $this->db->bind('harga_jual', $data['harga_jual']);
        $this->db->bind('id', $data['id_item']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusData($id)
    {
        $this->db->query("DELETE FROM {$this->table} WHERE id_item = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}


?>

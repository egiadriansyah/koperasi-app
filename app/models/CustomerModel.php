<?php

class CustomerModel
{
    private $table = 'customer';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAll()
    {
        $this->db->query("SELECT * FROM $this->table");
        return $this->db->resultSet();
    }

    public function getById($id)
    {
        $this->db->query("SELECT * FROM $this->table WHERE id_customer = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function simpanData($data)
    {
        $query = "INSERT INTO $this->table (nama_customer, alamat, telp, fax, email)
                  VALUES (:nama, :alamat, :telp, :fax, :email)";
        $this->db->query($query);
        $this->db->bind('nama', $data['nama_customer']);
        $this->db->bind('alamat', $data['alamat']);
        $this->db->bind('telp', $data['telp']);
        $this->db->bind('fax', $data['fax']);
        $this->db->bind('email', $data['email']);

        return $this->db->execute();
    }

    public function updateData($data)
    {
        $query = "UPDATE $this->table SET
                    nama_customer = :nama,
                    alamat = :alamat,
                    telp = :telp,
                    fax = :fax,
                    email = :email
                  WHERE id_customer = :id";
        $this->db->query($query);
        $this->db->bind('id', $data['id_customer']);
        $this->db->bind('nama', $data['nama_customer']);
        $this->db->bind('alamat', $data['alamat']);
        $this->db->bind('telp', $data['telp']);
        $this->db->bind('fax', $data['fax']);
        $this->db->bind('email', $data['email']);

        return $this->db->execute();
    }

    public function hapusData($id)
    {
        $this->db->query("DELETE FROM $this->table WHERE id_customer = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }
}

<?php

class IdentitasModel
{
    private $table = 'identitas';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getIdentitas()
    {
        $this->db->query("SELECT * FROM $this->table LIMIT 1");
        return $this->db->single();
    }

    public function updateIdentitas($data)
    {
        $this->db->query("UPDATE $this->table SET
            nama_identitas = :nama_identitas,
            badan_hukum = :badan_hukum,
            npwp = :npwp,
            email = :email,
            url = :url,
            alamat = :alamat,
            telp = :telp,
            fax = :fax,
            rekening = :rekening,
            foto = :foto
            WHERE id_identitas = :id");

        $this->db->bind('id', $data['id_identitas']);
        $this->db->bind('nama_identitas', $data['nama_identitas']);
        $this->db->bind('badan_hukum', $data['badan_hukum']);
        $this->db->bind('npwp', $data['npwp']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('url', $data['url']);
        $this->db->bind('alamat', $data['alamat']);
        $this->db->bind('telp', $data['telp']);
        $this->db->bind('fax', $data['fax']);
        $this->db->bind('rekening', $data['rekening']);
        $this->db->bind('foto', $data['foto']);
        $this->db->execute();

        return $this->db->rowCount();
    }
}

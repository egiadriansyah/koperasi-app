<?php

class SalesModel
{
    private $table = 'sales';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAll()
    {
        $this->db->query("SELECT sales.*, customer.nama_customer
                          FROM sales
                          JOIN customer ON sales.id_customer = customer.id_customer
                          ORDER BY tgl_sales DESC");
        return $this->db->resultSet();
    }

    public function getById($id)
    {
        $this->db->query("SELECT * FROM sales WHERE id_sales = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahData($data)
    {
        $query = "INSERT INTO sales (tgl_sales, id_customer, do_number, status)
                  VALUES (:tgl_sales, :id_customer, :do_number, :status)";
        $this->db->query($query);
        $this->db->bind('tgl_sales', $data['tgl_sales']);
        $this->db->bind('id_customer', $data['id_customer']);
        $this->db->bind('do_number', $data['do_number']);
        $this->db->bind('status', $data['status']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahData($data)
    {
        $query = "UPDATE sales SET
                  tgl_sales = :tgl_sales,
                  id_customer = :id_customer,
                  do_number = :do_number,
                  status = :status
                  WHERE id_sales = :id_sales";
        $this->db->query($query);
        $this->db->bind('tgl_sales', $data['tgl_sales']);
        $this->db->bind('id_customer', $data['id_customer']);
        $this->db->bind('do_number', $data['do_number']);
        $this->db->bind('status', $data['status']);
        $this->db->bind('id_sales', $data['id_sales']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusData($id)
    {
        $this->db->query("DELETE FROM sales WHERE id_sales = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}

<?php

class TransactionModel
{
    private $table = 'transaction';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAll()
    {
        $this->db->query("SELECT t.*, i.nama_item, s.do_number
                          FROM {$this->table} t
                          JOIN item i ON t.id_item = i.id_item
                          JOIN sales s ON t.id_sales = s.id_sales
                          ORDER BY t.id_transaction DESC");
        return $this->db->resultSet();
    }

    public function getById($id)
    {
        $this->db->query("SELECT * FROM {$this->table} WHERE id_transaction = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahData($data)
    {
        $amount = $data['quantity'] * $data['price'];
        $this->db->query("INSERT INTO {$this->table} (id_item, quantity, price, amount, id_sales)
                          VALUES (:id_item, :quantity, :price, :amount, :id_sales)");
        $this->db->bind('id_item', $data['id_item']);
        $this->db->bind('quantity', $data['quantity']);
        $this->db->bind('price', $data['price']);
        $this->db->bind('amount', $amount);
        $this->db->bind('id_sales', $data['id_sales']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahData($data)
    {
        $amount = $data['quantity'] * $data['price'];
        $this->db->query("UPDATE {$this->table} SET
                            id_item = :id_item,
                            quantity = :quantity,
                            price = :price,
                            amount = :amount,
                            id_sales = :id_sales
                          WHERE id_transaction = :id");
        $this->db->bind('id_item', $data['id_item']);
        $this->db->bind('quantity', $data['quantity']);
        $this->db->bind('price', $data['price']);
        $this->db->bind('amount', $amount);
        $this->db->bind('id_sales', $data['id_sales']);
        $this->db->bind('id', $data['id_transaction']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusData($id)
    {
        $this->db->query("DELETE FROM {$this->table} WHERE id_transaction = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}

<?php

class Transaction extends Controller
{
    public function index()
    {
        $data['title'] = 'Transaction';
        $data['transactions'] = $this->model('TransactionModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('transaction/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Transaction';
        $data['items'] = $this->model('ItemModel')->getAll();
        $data['sales'] = $this->model('SalesModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('transaction/tambah', $data);
        $this->view('templates/footer');
    }

    public function simpan()
    {
        if ($this->model('TransactionModel')->tambahData($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/transaction');
        exit;
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Transaction';
        $data['transaction'] = $this->model('TransactionModel')->getById($id);
        $data['items'] = $this->model('ItemModel')->getAll();
        $data['sales'] = $this->model('SalesModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('transaction/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        if ($this->model('TransactionModel')->ubahData($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/transaction');
        exit;
    }

    public function hapus($id)
    {
        if ($this->model('TransactionModel')->hapusData($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
        }
        header('Location: ' . BASEURL . '/transaction');
        exit;
    }
}

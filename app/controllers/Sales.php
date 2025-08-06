<?php

class Sales extends Controller
{
    public function index()
    {
        $data['title'] = 'Sales';
        $data['sales'] = $this->model('SalesModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar', $data);
        $this->view('sales/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('SalesModel')->tambahData($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/sales');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('SalesModel')->hapusData($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/sales');
            exit;
        }
    }

    public function getubah()
    {
        echo json_encode($this->model('SalesModel')->getById($_POST['id']));
    }

    public function ubah()
    {
        if ($this->model('SalesModel')->ubahData($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/sales');
            exit;
        }
    }
}

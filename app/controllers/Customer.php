<?php

class Customer extends Controller
{
    public function index()
    {
        //
        $data['title'] = 'Customer';
        $data['customer'] = $this->model('CustomerModel')->getAll();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar', $data);
        $this->view('customer/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Customer';
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('customer/tambah');
        $this->view('templates/footer');
    }

    public function simpan()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $this->model('CustomerModel')->simpanData($_POST);
        Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        header('Location: ' . BASEURL . '/customer');
        exit;
    }
}


    public function edit($id)
    {
        $data['title'] = 'Edit Customer';
        $data['customer'] = $this->model('CustomerModel')->getById($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar', $data);
        $this->view('customer/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $this->model('CustomerModel')->updateData($_POST);
        Flasher::setFlash('berhasil', 'diubah', 'success');
        header('Location: ' . BASEURL . '/customer');
        exit;
    }

    }

    public function hapus($id)
    {
        if ($this->model('CustomerModel')->hapusData($id)) {
            header('Location: ' . BASEURL . '/customer');
            exit;
        }
    }
}
?>

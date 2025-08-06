<?php

class Item extends Controller
{
    public function index()
    {
        $data['title'] = 'Item';
        $data['items'] = $this->model('ItemModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('item/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Item';
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('item/tambah');
        $this->view('templates/footer');
    }

    public function simpan()
    {
        if ($this->model('ItemModel')->tambahData($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/item');
        exit;
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Item';
        $data['item'] = $this->model('ItemModel')->getById($id);
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('item/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        if ($this->model('ItemModel')->ubahData($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/item');
        exit;
    }

    public function hapus($id)
    {
        if ($this->model('ItemModel')->hapusData($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
        }
        header('Location: ' . BASEURL . '/item');
        exit;
    }
}

?>

<?php

class Level extends Controller
{
    public function index()
    {
        $data['title'] = 'Level';
        $data['levels'] = $this->model('LevelModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('level/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Level';
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('level/tambah');
        $this->view('templates/footer');
    }

    public function simpan()
    {
        if ($this->model('LevelModel')->tambah($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/level');
        exit;
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Level';
        $data['level'] = $this->model('LevelModel')->getById($id);
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('level/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        if ($this->model('LevelModel')->ubah($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
        }
        header('Location: ' . BASEURL . '/level');
        exit;
    }

    public function hapus($id)
    {
        if ($this->model('LevelModel')->hapus($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
        }
        header('Location: ' . BASEURL . '/level');
        exit;
    }
}

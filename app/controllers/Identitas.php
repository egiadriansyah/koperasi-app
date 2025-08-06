<?php

class Identitas extends Controller
{
    public function index()
    {
        $model = $this->model('IdentitasModel');
        $identitas = $model->getIdentitas();

        // Jika data tidak ada, set data default kosong
        if (!$identitas) {
            $identitas = [
                'id_identitas'   => '',
                'nama_identitas' => '',
                'badan_hukum'    => '',
                'npwp'           => '',
                'email'          => '',
                'url'            => '',
                'alamat'         => '',
                'telp'           => '',
                'fax'            => '',
                'rekening'       => '',
                'foto'           => ''
            ];
        }

        $data['title'] = 'Identitas';
        $data['identitas'] = $identitas;
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar', $data);
        $this->view('identitas/index', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->model('IdentitasModel')->updateIdentitas($_POST) > 0) {
                Flasher::setFlash('berhasil', 'diupdate', 'success');
            } else {
                Flasher::setFlash('gagal', 'diupdate', 'danger');
            }
        }

        header('Location: ' . BASEURL . '/identitas');
        exit;
    }
}

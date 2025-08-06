<?php

class Profile extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASEURL . "/login");
            exit;
        }

        $userModel = $this->model('UserModel');
        $user = $userModel->getById($_SESSION['user_id']);

        $data['title'] = 'Profil Saya';
        $data['user'] = $user;

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar', $data);
        $this->view('profile/index', $data);
        $this->view('templates/footer');
    }
}

<?php

class Auth extends Controller
{
    public function login()
    {
        $data['title'] = 'Login';
        $this->view('templates/auth_header', $data);
        $this->view('auth/login', $data);
        $this->view('templates/auth_footer');
    }

    public function process()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model('UserModel')->getByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id_user'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['level_id']  = $user['level_id'];
                $_SESSION['logged_in'] = true;

                if ($user['level_id'] == 1) {
                    header("Location: " . BASEURL . "/dashboard");
                } else {
                    header("Location: " . BASEURL . "/transaction");
                }
                exit;
            } else {
                $_SESSION['error'] = "Username atau password salah!";
                header("Location: " . BASEURL . "/login");
                exit;
            }
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: " . BASEURL . "/login");
        exit;
    }
}

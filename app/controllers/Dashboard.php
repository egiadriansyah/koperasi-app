<?php
class Dashboard extends Controller
{
    public function index()
{
    $this->isLoggedIn();

    $data['title'] = 'Dashboard';
    $this->view('templates/header', $data);
    $this->view('templates/sidebar', $data);
    $this->view('templates/topbar');
    $this->view('dashboard', $data);
    $this->view('templates/footer');
}

}

?>

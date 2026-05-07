<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index() {
        // Tambahkan 'index.php/' di sini agar tidak 404
        if($this->session->userdata('status') == "login"){
            redirect('index.php/dashboard'); 
        }
        $this->load->view('login_view');
    }

    public function login_aksi() {
        $user = $this->input->post('username');
        $pass = $this->input->post('password');

        $where = array(
            'username' => $user,
            'password' => $pass
        );
        $cek = $this->db->get_where("user", $where)->row();

        if($cek){
            $data_session = array(
                'id_user' => $cek->id_user,
                'nama'    => $cek->nama, 
                'status'  => "login"
            );
            $this->session->set_userdata($data_session);
            
            // WAJIB pakai index.php/ agar halaman dashboard terbuka
            redirect('index.php/dashboard');
        } else {
            $this->session->set_flashdata('pesan', 'Username atau Password Salah!');
            redirect('index.php/auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('index.php/auth');
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function login($username, $password) {
        return $this->db->get_where('user', [
            'username' => $username,
            'password' => sha1($password),
            
        ])->row();
    }
}

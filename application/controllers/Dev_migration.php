<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dev Migration controller
 * - Designed to run migration safely via CLI or by admin user
 * - Only allow execution via CLI or when logged-in as admin (session)
 */
class Dev_migration extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function run() {
        // allow only CLI or admin user
        if (!is_cli() && $this->session->userdata('status') != 'login') {
            show_error('Not allowed');
            return;
        }

        $this->load->library('migration');
        // try to run our migration file(s)
        if ($this->migration->version(1) === FALSE) {
            echo 'Migration failed: ' . $this->migration->error_string();
            log_message('error', 'Dev_migration::run - migration failed: ' . $this->migration->error_string());
            return;
        }

        echo "Migration executed: pembayaran_log & tanggal column ensured\n";
    }
}

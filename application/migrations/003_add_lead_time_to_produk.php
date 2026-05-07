<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_lead_time_to_produk extends CI_Migration {

    public function up() {
        // add lead_time (integer days) if not exists
        $exists = $this->db->query("SHOW COLUMNS FROM produk LIKE 'lead_time'")->num_rows();
        if ($exists == 0) {
            $this->db->query("ALTER TABLE produk ADD COLUMN lead_time INT NOT NULL DEFAULT 0");
            log_message('info', 'Migration: menambahkan kolom produk.lead_time');
        }
    }

    public function down() {
        $exists = $this->db->query("SHOW COLUMNS FROM produk LIKE 'lead_time'")->num_rows();
        if ($exists > 0) {
            $this->dbforge->drop_column('produk', 'lead_time');
            log_message('info', 'Migration: menghapus kolom produk.lead_time');
        }
    }
}

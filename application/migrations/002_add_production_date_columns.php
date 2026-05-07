<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_production_date_columns extends CI_Migration {

    public function up() {
        // add tanggal_mulai, estimasi_selesai, tanggal_selesai
        $exists = $this->db->query("SHOW COLUMNS FROM pesanan LIKE 'tanggal_mulai'")->num_rows();
        if ($exists == 0) {
            $fields = array(
                'tanggal_mulai' => array('type' => 'DATE', 'null' => TRUE, 'default' => NULL),
                'estimasi_selesai' => array('type' => 'DATE', 'null' => TRUE, 'default' => NULL),
                'tanggal_selesai' => array('type' => 'DATE', 'null' => TRUE, 'default' => NULL)
            );
            $this->dbforge->add_column('pesanan', $fields);
        }
    }

    public function down() {
        $exists = $this->db->query("SHOW COLUMNS FROM pesanan LIKE 'tanggal_mulai'")->num_rows();
        if ($exists > 0) {
            $this->dbforge->drop_column('pesanan', 'tanggal_mulai');
            $this->dbforge->drop_column('pesanan', 'estimasi_selesai');
            $this->dbforge->drop_column('pesanan', 'tanggal_selesai');
        }
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_pembayaran_log_and_tanggal_pesanan extends CI_Migration {

    public function up() {
        // create pembayaran_log if not exists
        if ( ! $this->db->table_exists('pembayaran_log')) {
            $fields = array(
                'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned'=>TRUE, 'auto_increment' => TRUE),
                'id_pesanan' => array('type' => 'INT', 'constraint' => 11, 'unsigned'=>TRUE),
                'nominal' => array('type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0),
                'tanggal' => array('type' => 'DATE', 'null' => TRUE)
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('id_pesanan');
            $this->dbforge->create_table('pembayaran_log', TRUE);
        }

        // add tanggal column to pesanan if missing
        $exists = $this->db->query("SHOW COLUMNS FROM pesanan LIKE 'tanggal'")->num_rows();
        if ($exists == 0) {
            $fields = array(
                'tanggal' => array('type' => 'DATE', 'null' => TRUE, 'default' => NULL)
            );
            $this->dbforge->add_column('pesanan', $fields);
        }
    }

    public function down() {
        // drop pembayaran_log
        if ($this->db->table_exists('pembayaran_log')) {
            $this->dbforge->drop_table('pembayaran_log');
        }
        // remove tanggal column if exists
        $exists = $this->db->query("SHOW COLUMNS FROM pesanan LIKE 'tanggal'")->num_rows();
        if ($exists > 0) {
            $this->dbforge->drop_column('pesanan', 'tanggal');
        }
    }
}

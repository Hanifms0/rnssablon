<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if($this->session->userdata('status') != "login") redirect('Auth');
    }

    public function index() {
        
        $filter = $this->input->get('filter');
        // ================= DATA PESANAN =================
        $this->db->select('pesanan.*, produk.nama_produk');
        $this->db->from('pesanan');
        $this->db->join('produk', 'produk.id = pesanan.produk_id', 'left');
        
        // Terapkan filter tanggal (Mingguan: 7 Hari lalu, Bulanan: Bulan Ini)
        if ($filter == 'mingguan') {
            $this->db->where('tanggal >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($filter == 'bulanan') {
            $this->db->where('MONTH(tanggal)', date('m'));
            $this->db->where('YEAR(tanggal)', date('Y'));
        }
        
        $this->db->order_by('id_pesanan', 'DESC');
        $data['laporan'] = $this->db->get()->result();

        // ================= TOTAL PENDAPATAN (REAL DARI TOTAL BAYAR PESANAN) =================
        if ($filter == 'mingguan') {
            $this->db->where('tanggal >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($filter == 'bulanan') {
            $this->db->where('MONTH(tanggal)', date('m'));
            $this->db->where('YEAR(tanggal)', date('Y'));
        }
        
        $this->db->select_sum('total_bayar');
        $total = $this->db->get('pesanan')->row();
        $data['total_pendapatan'] = $total->total_bayar ?? 0;
        
        $data['active_filter'] = $filter;

        // ================= (STOK DAN EVALUASI TELAH DIHAPUS DARI VIEW) =================


        $this->load->view('Admin/Laporan_view', $data);
    }

    // ================= SET BAYAR / CICIL =================
    public function proses_bayar() {
        $id = $this->input->post('id_pesanan');
        $nominal = $this->input->post('harga_baru');

        // pastikan tabel pembayaran_log ada (untuk keamanan jika belum ada migration)
        $this->db->query("CREATE TABLE IF NOT EXISTS pembayaran_log (
            id INT NOT NULL AUTO_INCREMENT,
            id_pesanan INT NOT NULL,
            nominal DECIMAL(15,2) NOT NULL DEFAULT 0,
            tanggal DATE,
            PRIMARY KEY (id),
            KEY (id_pesanan)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // simpan ke log pembayaran
        $this->db->insert('pembayaran_log', [
            'id_pesanan' => $id,
            'nominal' => $nominal,
            'tanggal' => date('Y-m-d')
        ]);

        // cek total bayar dari log
        $this->db->select_sum('nominal');
        $this->db->where('id_pesanan', $id);
        $total_bayar = $this->db->get('pembayaran_log')->row()->nominal ?? 0;

        // harga total pesanan (gunakan kolom total jika ada, fallback ke estimasi)
        $pesanan = $this->db->get_where('pesanan',['id_pesanan'=>$id])->row();
        $harga_total = $pesanan->total ?? ($pesanan->jumlah * 75000);

        $sisa = $harga_total - $total_bayar;
        $status = ($total_bayar >= $harga_total) ? 'Lunas' : (($total_bayar > 0) ? 'Cicil' : 'Belum Bayar');

        // update pesanan agar laporan sinkron
        $this->db->where('id_pesanan',$id)->update('pesanan',[
            'total_bayar' => $total_bayar,
            'sisa' => ($sisa < 0) ? 0 : $sisa,
            'pembayaran' => $status
        ]);

        $this->session->set_flashdata('success', 'Pembayaran tersimpan dan status diperbarui.');
        redirect('Laporan');
    }

    // ================= SINKRONISASI PEMBAYARAN =================
    public function sinkronisasi_pembayaran() {
        // terima POST konfirmasi atau jalankan dari CLI
        if (!is_cli() && ($this->input->method() !== 'post' || $this->input->post('confirm') !== 'yes')) {
            $this->session->set_flashdata('error', 'Sinkronisasi dibatalkan atau metode tidak valid.');
            redirect('Laporan');
        }

        $pesanans = $this->db->get('pesanan')->result();
        $inserted = 0; $updated = 0; $corrected_total = 0;

        // gunakan transaksi agar sinkronisasi atomic
        $this->db->trans_start();

        // pastikan kolom 'tanggal' ada untuk mencatat tanggal pesanan
        if ($this->db->query("SHOW COLUMNS FROM pesanan LIKE 'tanggal'")->num_rows() == 0) {
            $this->db->query("ALTER TABLE pesanan ADD COLUMN tanggal DATE DEFAULT NULL");
        }

        foreach ($pesanans as $p) {
            $this->db->select_sum('nominal');
            $this->db->where('id_pesanan', $p->id_pesanan);
            $paid = $this->db->get('pembayaran_log')->row()->nominal ?? 0;

            // import pembayaran historis jika ada total_bayar namun belum ada log
            if ($paid == 0 && (int)$p->total_bayar > 0) {
                $this->db->insert('pembayaran_log', [
                    'id_pesanan' => $p->id_pesanan,
                    'nominal' => $p->total_bayar,
                    'tanggal' => date('Y-m-d')
                ]);
                $paid = $p->total_bayar;
                $inserted++;
                log_message('info', "Sinkronisasi: ditambahkan pembayaran_log untuk pesanan {$p->id_pesanan} nominal={$p->total_bayar}");
            }

            // jika tanggal pesanan kosong, coba isi dari pembayaran_log (tanggal pertama), atau sekarang sebagai fallback
            if (empty($p->tanggal)) {
                $this->db->select_min('tanggal');
                $this->db->where('id_pesanan', $p->id_pesanan);
                $minDate = $this->db->get('pembayaran_log')->row()->tanggal;
                $newTanggal = $minDate ?: date('Y-m-d');
                $this->db->where('id_pesanan', $p->id_pesanan)->update('pesanan', ['tanggal' => $newTanggal]);
            }

            $total = $p->total ?? ($p->jumlah * 75000);

            // Jika sisa di DB lebih besar dari total, itu tidak logis: perbaiki total = paid + sisa
            $corrected = false;
            if (isset($p->sisa) && $p->sisa > $total) {
                $new_total = $paid + $p->sisa;
                $this->db->where('id_pesanan', $p->id_pesanan)->update('pesanan', ['total' => $new_total]);
                $total = $new_total;
                $corrected = true;
                $corrected_total++;
                $this->db->query(''); // no-op to ensure last_query pointer consistent
                log_message('warning', "Sinkronisasi: perbaikan total untuk pesanan {$p->id_pesanan}: total semula={$p->total} diperbarui menjadi={$new_total} karena sisa={$p->sisa}");
            }

            // Perbaiki tanggal untuk pesanan baru yang keliru tercatat kemarin (mis. karena timezone)
            // Atur ulang jika tanggal == yesterday dan id termasuk 50 pesanan terbaru
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $is_recent = $this->db->where('id_pesanan >= (SELECT IFNULL(MAX(id_pesanan),0)-50 FROM pesanan)', null, false)->where('id_pesanan', $p->id_pesanan)->count_all_results('pesanan');
            if ($p->tanggal == $yesterday && $is_recent) {
                $this->db->where('id_pesanan', $p->id_pesanan)->update('pesanan', ['tanggal' => date('Y-m-d')]);
                log_message('info', "Sinkronisasi: memperbarui tanggal pesanan {$p->id_pesanan} dari {$yesterday} menjadi hari ini");
            }

            $sisa = $total - $paid;
            $status = ($paid >= $total) ? 'Lunas' : (($paid > 0) ? 'Cicil' : 'Belum Bayar');

            if ($p->total_bayar != $paid || $p->sisa != (($sisa < 0) ? 0 : $sisa) || $p->pembayaran != $status || $corrected) {
                $this->db->where('id_pesanan', $p->id_pesanan)->update('pesanan', [
                    'total_bayar' => $paid,
                    'sisa' => ($sisa < 0) ? 0 : $sisa,
                    'pembayaran' => $status
                ]);
                $updated++;
                log_message('info', "Sinkronisasi: memperbarui pesanan {$p->id_pesanan} paid={$paid} sisa={$sisa} status={$status}");
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            log_message('error', 'Sinkronisasi pembayaran gagal: transaksi DB gagal.');
            $this->session->set_flashdata('error', 'Sinkronisasi gagal. Periksa log server.');
            redirect('Laporan');
        }

        $msg = "Sinkronisasi selesai. Log baru: $inserted. Pesanan diperbarui: $updated. Total diperbaiki: $corrected_total.";
        log_message('info', 'Sinkronisasi pembayaran selesai: ' . $msg);

        // tampilkan pesan (CLI -> echo)
        if (is_cli()) {
            echo $msg . PHP_EOL;
            return;
        }

        $this->session->set_flashdata('success', $msg);
        redirect('Laporan');
    }

    // ================= STOK =================
    public function tambah_stok() {
        $this->db->insert('stok_bahan',[
            'nama_bahan'=>$this->input->post('nama_bahan'),
            'jumlah'=>$this->input->post('jumlah')
        ]);
        $this->session->set_flashdata('active_tab', 'tab_stok');
        redirect('Laporan?tab=tab_stok');
    }

    public function edit_stok() {
        $this->db->where('id',$this->input->post('id'))->update('stok_bahan',[
            'nama_bahan'=>$this->input->post('nama_bahan'),
            'jumlah'=>$this->input->post('jumlah')
        ]);
        $this->session->set_flashdata('active_tab', 'tab_stok');
        redirect('Laporan?tab=tab_stok');
    }

    public function hapus_stok($id){
        $this->db->delete('stok_bahan',['id'=>$id]);
        $this->session->set_flashdata('active_tab', 'tab_stok');
        redirect('Laporan?tab=tab_stok');
    }

    // ================= EVALUASI =================
    public function simpan_evaluasi() {
        $this->db->empty_table('pengaturan');
        $this->db->insert('pengaturan',[
            'id'=>1,
            'evaluasi'=>$this->input->post('catatan')
        ]);
        $this->session->set_flashdata('active_tab', 'tab_evaluasi');
        redirect('Laporan?tab=tab_evaluasi');
    }

    // ================ PERBAIKI TANGGAL RECENT ================
    public function perbaiki_tanggal_recent() {
        if ($this->input->method() !== 'post' || $this->input->post('confirm') !== 'yes') {
            $this->session->set_flashdata('error', 'Perbaikan dibatalkan atau metode tidak valid.');
            redirect('Laporan');
        }

        // target pesanan di 50 id terakhir
        $recent = $this->db->order_by('id_pesanan','DESC')->limit(50)->get('pesanan')->result();
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $today = date('Y-m-d');

        $updated = 0; $ids = [];
        foreach ($recent as $p) {
            if ($p->tanggal == $yesterday) {
                $this->db->where('id_pesanan', $p->id_pesanan)->update('pesanan', ['tanggal' => $today]);
                $updated++; $ids[] = $p->id_pesanan;
                log_message('info', "PerbaikiTanggal: ubah tanggal pesanan {$p->id_pesanan} dari $yesterday ke $today");
            }
        }

        $this->session->set_flashdata('success', "Perbaikan tanggal selesai. Baris diperbarui: $updated. IDs: " . implode(',', $ids));
        redirect('Laporan');
    }
}

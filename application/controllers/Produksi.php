<?php
class Produksi extends CI_Controller {
    public function index() {
        // Ambil semua pesanan yang belum selesai (progress_produksi < 9)
        $produksi = $this->db->select('pesanan.*, produk.nama_produk')
            ->from('pesanan')
            ->join('produk', 'produk.id = pesanan.produk_id', 'left')
            ->where('pesanan.progress_produksi <', 9)
            ->order_by('pesanan.progress_produksi', 'ASC')
            ->order_by('pesanan.id_pesanan', 'DESC')
            ->get()
            ->result();

        // statistik sederhana: jumlah per langkah
        $counts = $this->db->select('progress_produksi, COUNT(*) as cnt')
            ->where('progress_produksi <', 9)
            ->group_by('progress_produksi')
            ->get('pesanan')
            ->result();
        $stats = array_fill(1, 9, 0);
        foreach ($counts as $r) {
            $stats[intval($r->progress_produksi)] = intval($r->cnt);
        }

        // upcoming estimasi dalam 7 hari
        $upcoming = $this->db
            ->where("estimasi_selesai IS NOT NULL", null, false)
            ->where('estimasi_selesai <=', date('Y-m-d', strtotime('+7 days')))
            ->where('progress_produksi <', 9)
            ->order_by('estimasi_selesai', 'ASC')
            ->get('pesanan')
            ->result();

        $data['produksi_aktif'] = $produksi;
        $data['stats'] = $stats;
        $data['upcoming'] = $upcoming;

        $this->load->view('Admin/produksi_view', $data);
    }

    public function update_status() {
        // 1. Ambil data dari form/modal
        $id = $this->input->post('id_pesanan');
        $step = (int)$this->input->post('status');

        // 2. Update progress_produksi di tabel pesanan (lebih konsisten dengan sistem)
        $this->db->where('id_pesanan', $id);
        $this->db->update('pesanan', ['progress_produksi' => $step]);

        // 3. Kembalikan ke halaman produksi setelah sukses
        redirect('Produksi');
    }
}

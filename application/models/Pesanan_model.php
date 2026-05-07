<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pesanan_model extends CI_Model {

    // 1. Fungsi menghitung total baris di tabel pesanan
    public function hitung_total_pesanan() {
        return $this->db->count_all('pesanan'); 
    }

    // 2. Fungsi menghitung total produksi (Contoh: jika ada kolom status 'diproduksi')
    public function hitung_total_produksi() {
        // Jika Anda belum punya logika spesifik, kita hitung semua dulu agar tidak error
        return $this->db->count_all('pesanan'); 
    }

    // 3. Fungsi mengambil semua data untuk tabel di dashboard
    public function get_semua_pesanan() {
        $query = $this->db->get('pesanan');
        return $query->result(); // Mengembalikan data dalam bentuk array objek
    }
    // Tambahkan fungsi ini di dalam class pesanan_model
    public function simpan_pesanan($data) {
        return $this->db->insert('pesanan', $data);
}

    public function hapus_pesanan($id) {
        $this->db->where('id_pesanan', $id);
        return $this->db->delete('pesanan');
}
    public function tambah_data($data) {
    return $this->db->insert('pesanan', $data); // Memasukkan ke tabel pesanan
}
    public function cek_resi($resi) {
    return $this->db->get_where('pesanan', ['no_resi' => $resi])->row_array();
}
}
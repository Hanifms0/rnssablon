<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function index() {
        $keyword = $this->input->get('keyword');
        $data['pesanan'] = null;

        if ($keyword) {
            // Mencari data berdasarkan nama atau No Resi
            $this->db->select('pesanan.*, produk.nama_produk');
            $this->db->from('pesanan');
            $this->db->join('produk', 'produk.id = pesanan.produk_id', 'left');
            $this->db->group_start();
            $this->db->like('pesanan.nama_pelanggan', $keyword);
            $this->db->or_where('pesanan.id_pesanan', $keyword);
            $this->db->or_where('pesanan.no_resi', $keyword);
            $this->db->group_end();
            $data['pesanan'] = $this->db->get()->result();

            // Sinkronisasi singkat: hitung total pembayaran dari pembayaran_log untuk setiap pesanan
            if ($data['pesanan']) {
                foreach ($data['pesanan'] as &$p) {
                    $this->db->select_sum('nominal');
                    $this->db->where('id_pesanan', $p->id_pesanan);
                    $paid = $this->db->get('pembayaran_log')->row()->nominal ?? 0;
                    $total = (isset($p->total) && $p->total > 0) ? $p->total : ($p->jumlah * 75000);
                    $sisa = $total - $paid;
                    $p->paid = $paid;
                    $p->sisa = ($sisa < 0) ? 0 : $sisa;
                    $p->pembayaran = ($paid >= $total) ? 'Lunas' : (($paid > 0) ? 'Cicil' : 'Belum Bayar');
                }
                unset($p);
            }
        }

        // Data Produk Terpusat (slug used for URL)
        $data['katalog'] = $this->_get_products();

        // Memanggil file view yang berada di folder views/Cek_view.php
        $this->load->view('cek_view', $data);
    }

    public function detail($slug) {
        $products = $this->_get_products();
        $found = null;
        foreach($products as $p) {
            if($p['slug'] === $slug) {
                $found = $p;
                break;
            }
        }

        if(!$found) {
            redirect('welcome');
        }

        $data['p'] = $found;
        $this->load->view('detail_produk_view', $data);
    }

    private function _get_products() {
        return [
            ['slug'=>'kaos', 'name'=>'Kaos', 'img'=>'kaos.jfif', 'desc'=>'Sablon Berkualitas', 'long_desc'=>'Kaos cotton combed premium dengan sablon plastisol yang awet dan tahan lama. Cocok untuk event, komunitas, atau brand clothing Anda.', 'price'=>'Mulai Rp 65.000'],
            ['slug'=>'polo', 'name'=>'Polo', 'img'=>'polo3.jfif', 'desc'=>'Elegan & Formal', 'long_desc'=>'Kaos Polo Lacoste Pique yang memberikan kesan rapi dan profesional. Pilihan tepat untuk seragam kantor atau acara semi-formal.', 'price'=>'Mulai Rp 85.000'],
            ['slug'=>'hodie', 'name'=>'Hodie', 'img'=>'hodie2.jfif', 'desc'=>'Nyaman & Hangat', 'long_desc'=>'Hoodie fleece tebal yang nyaman dipakai harian. Sablon atau bordir komputer presisi untuk logo komunitas Anda.', 'price'=>'Mulai Rp 125.000'],
            ['slug'=>'varsity', 'name'=>'Varsity Jaket', 'img'=>'varsity.jfif', 'desc'=>'Desain Klasik', 'long_desc'=>'Jaket Varsity klasik dengan kombinasi bahan fleece dan kulit sintetis. Tampil sporty dan stylish untuk angkatan sekolah atau kampus.', 'price'=>'Mulai Rp 185.000'],
            ['slug'=>'vest', 'name'=>'Vest', 'img'=>'vest.jfif', 'desc'=>'Rompi Keren', 'long_desc'=>'Rompi lapangan atau vest motor dengan bahan taslan waterproof. Dilengkapi banyak saku fungsional.', 'price'=>'Mulai Rp 110.000'],
            ['slug'=>'workshirt', 'name'=>'Workshirt', 'img'=>'workshirt.jfif', 'desc'=>'Seragam Kerja', 'long_desc'=>'Kemeja kerja lapangan (PDL) atau kantor (PDH) dengan bahan drill berkualitas. Kuat, adem, dan terlihat profesional.', 'price'=>'Mulai Rp 115.000'],
            ['slug'=>'jersey', 'name'=>'Jersey', 'img'=>'jersey.jfif', 'desc'=>'Bahan Dry-fit', 'long_desc'=>'Jersey full printing dengan bahan dry-fit milano yang menyerap keringat. Bebas custom desain untuk tim futsal atau e-sport.', 'price'=>'Mulai Rp 95.000'],
            ['slug'=>'totebag', 'name'=>'Totebag', 'img'=>'totebag.jfif', 'desc'=>'Simpel & Praktis', 'long_desc'=>'Totebag kanvas tebal (drill/canvas) dengan sablon estetik. Souvenir ramah lingkungan yang bermanfaat.', 'price'=>'Mulai Rp 35.000'],
            ['slug'=>'stringbag', 'name'=>'Stringbag', 'img'=>'stringbag.jfif', 'desc'=>'Tas Serut', 'long_desc'=>'Tas serut praktis bahan taslan atau kanvas. Cocok untuk gym, futsal, atau merchandise event lari.', 'price'=>'Mulai Rp 25.000'],
            ['slug'=>'crewneck', 'name'=>'Crewneck', 'img'=>'crewneck.jfif', 'desc'=>'Casual Style', 'long_desc'=>'Sweater crewneck minimalis bahan fleece. Simpel tapi tetap trendy untuk outfit harian.', 'price'=>'Mulai Rp 105.000'],
            ['slug'=>'kemeja', 'name'=>'Kemeja', 'img'=>'kemeja.jfif', 'desc'=>'Formal & Rapi', 'long_desc'=>'Kemeja formal bahan katun atau tropical. Fitting slim fit atau regular, jahitan butik yang rapi.', 'price'=>'Mulai Rp 135.000'],
            ['slug'=>'custom', 'name'=>'Custom', 'img'=>'kao.jpg', 'desc'=>'Desain Bebas', 'long_desc'=>'Punya ide produk lain? Konsultasikan dengan kami! Kami siap mewujudkan merchandise impian Anda dengan kualitas terbaik.', 'price'=>'Hubungi Admin']
        ];
    }
}
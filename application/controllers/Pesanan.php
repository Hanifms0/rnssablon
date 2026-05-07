<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends CI_Controller {

    public function index()
    {
        // Meta Migration check
        $cols = ['no_resi', 'harga_satuan', 'diskon', 'estimasi_selesai'];
        foreach($cols as $c) {
            if ($this->db->query("SHOW COLUMNS FROM pesanan LIKE '$c'")->num_rows() == 0) {
                if ($c == 'no_resi') {
                    $this->db->query("ALTER TABLE pesanan ADD COLUMN no_resi VARCHAR(20) AFTER id_pesanan");
                } else {
                    $type = ($c == 'estimasi_selesai') ? 'DATE' : 'INT DEFAULT 0';
                    $this->db->query("ALTER TABLE pesanan ADD COLUMN $c $type");
                }
            }
        }

        $this->db->select('pesanan.*, produk.nama_produk');
        $this->db->from('pesanan');
        $this->db->join('produk', 'produk.id = pesanan.produk_id', 'left');
        $this->db->order_by('id_pesanan', 'DESC');

        $data['semua_pesanan'] = $this->db->get()->result();
        $data['produk'] = $this->db->get('produk')->result();

        $this->load->view('Admin/kelola_pesanan_view', $data);
    }

    public function tambah()
    {
        $data['produk'] = $this->db->get('produk')->result();
        $this->load->view('Admin/tambah_pesanan', $data);
    }

    public function simpan()
    {
        // Migration check for target columns if they don't exist
        $cols = ['no_resi', 'harga_satuan', 'diskon', 'estimasi_selesai'];
        foreach($cols as $c) {
            if ($this->db->query("SHOW COLUMNS FROM pesanan LIKE '$c'")->num_rows() == 0) {
                if ($c == 'no_resi') {
                    $this->db->query("ALTER TABLE pesanan ADD COLUMN no_resi VARCHAR(20) AFTER id_pesanan");
                } else {
                    $type = ($c == 'estimasi_selesai') ? 'DATE' : 'INT DEFAULT 0';
                    $this->db->query("ALTER TABLE pesanan ADD COLUMN $c $type");
                }
            }
        }

        $desain_depan = '';
        $desain_belakang = '';
        $upload_dir = './assets/uploads/desain/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, TRUE);
        }

        // Upload Desain Depan (Native PHP)
        if (!empty($_FILES['desain_depan']['name'])) {
            $tmp_name = $_FILES['desain_depan']['tmp_name'];
            $name     = $_FILES['desain_depan']['name'];
            $ext      = pathinfo($name, PATHINFO_EXTENSION);
            
            if ($_FILES['desain_depan']['error'] === UPLOAD_ERR_OK) {
                $new_name = 'depan_' . time() . '_' . rand(100,999) . '.' . $ext;
                if (move_uploaded_file($tmp_name, $upload_dir . $new_name)) {
                    $desain_depan = $new_name;
                } else {
                    log_message('error', 'Native Upload Failed for Desain Depan');
                }
            }
        }
        
        // Upload Desain Belakang (Native PHP)
        if (!empty($_FILES['desain_belakang']['name'])) {
            $tmp_name = $_FILES['desain_belakang']['tmp_name'];
            $name     = $_FILES['desain_belakang']['name'];
            $ext      = pathinfo($name, PATHINFO_EXTENSION);
            
            if ($_FILES['desain_belakang']['error'] === UPLOAD_ERR_OK) {
                $new_name = 'belakang_' . time() . '_' . rand(100,999) . '.' . $ext;
                if (move_uploaded_file($tmp_name, $upload_dir . $new_name)) {
                    $desain_belakang = $new_name;
                } else {
                    log_message('error', 'Native Upload Failed for Desain Belakang');
                }
            }
        }

        // Collect PO Details
        $po_details = [
            'print_type'    => $this->input->post('print_type'),
            'size_depan'    => $this->input->post('size_depan'),
            'size_belakang' => $this->input->post('size_belakang'),
            'finishing'     => $this->input->post('finishing'),
            'material'      => $this->input->post('material'),
            'gramasi'       => $this->input->post('gramasi'),
            'warna'         => $this->input->post('warna'),
            'desain_belakang' => $desain_belakang,
            'sizes' => []
        ];

        // Collect Sizes
        $sizes = ['xs', 's', 'm', 'l', 'xl', 'xxl', 'xxxl', '4xl', '5xl'];
        $types = ['pendek', 'panjang', 'tunik', 'anak'];
        foreach ($sizes as $s) {
            foreach ($types as $t) {
                $val = $this->input->post("size_{$s}_{$t}");
                if (!empty($val)) {
                    $po_details['sizes'][$s][$t] = $val;
                }
            }
        }

        $produk_id    = $this->input->post('produk_id');
        $jumlah       = (int)$this->input->post('jumlah');
        $harga_satuan = (int)$this->input->post('harga_satuan');
        $diskon       = (int)$this->input->post('diskon');
        $total        = ($jumlah * $harga_satuan) - $diskon;
        if($total < 0) $total = 0;

        // Generate No Resi
        $prefixes = [
            1 => 'BJ', // Kaos/Baju
            2 => 'PL', // Polo
            3 => 'HD', // Hoodie
            4 => 'VR', // Varsity
            5 => 'VS', // Vest
            6 => 'WS', // Workshirt
            7 => 'JS', // Jersey
            8 => 'TB', // Totebag
            9 => 'SB', // Stringbag
            10 => 'CN', // Crewneck
            11 => 'KM', // Kemeja
            12 => 'CS', // Custom
        ];
        $prefix = $prefixes[$produk_id] ?? 'PS';
        
        // Find last number for this prefix
        $this->db->like('no_resi', $prefix, 'after');
        $this->db->order_by('no_resi', 'DESC');
        $last = $this->db->get('pesanan', 1)->row();
        
        $num = 1;
        if ($last && !empty($last->no_resi)) {
            $last_num = (int) substr($last->no_resi, strlen($prefix));
            $num = $last_num + 1;
        }
        $no_resi = $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);

        $data = [
            'no_resi'           => $no_resi,
            'nama_pelanggan'    => $this->input->post('nama'),
            'produk_id'         => $produk_id,
            'jenis_sablon'      => 'Custom', 
            'detail_sablon'     => json_encode($po_details),
            'catatan'           => $this->input->post('catatan'),
            'jumlah'            => $jumlah,
            'desain'            => $desain_depan,
            'progress_produksi' => 1,
            'tanggal'           => date('Y-m-d'),
            'estimasi_selesai'  => $this->input->post('deadline'),
            'harga_satuan'      => $harga_satuan,
            'diskon'            => $diskon,
            'total'             => $total,
            'sisa'              => $total,
            'total_bayar'       => 0,
            'pembayaran'        => 'Belum Bayar'
        ];


        $this->db->insert('pesanan', $data);
        redirect('Pesanan');
    }

    /**
     * UPDATE PROGRESS (DIPAKAI 2 HALAMAN)
     * - Kelola Pesanan -> balik ke Pesanan
     * - Produksi       -> balik ke Produksi
     */
    public function update_progress($id, $step, $from = null)
    {
        $step = (int)$step;

        $p = $this->db->get_where('pesanan', ['id_pesanan' => $id])->row();

        // Pastikan kolom tanggal produksi ada (safe on-the-fly migration)
        $exists = $this->db->query("SHOW COLUMNS FROM pesanan LIKE 'tanggal_mulai'")->num_rows();
        if ($exists == 0) {
            // tambahkan tiga kolom jika belum ada
            $this->db->query("ALTER TABLE pesanan 
                ADD COLUMN tanggal_mulai DATE DEFAULT NULL, 
                ADD COLUMN estimasi_selesai DATE DEFAULT NULL, 
                ADD COLUMN tanggal_selesai DATE DEFAULT NULL");
            log_message('warning', "Pesanan::update_progress - menambahkan kolom tanggal_mulai/estimasi_selesai/tanggal_selesai karena belum ada");
            // refresh object supaya properti tersedia
            $p = $this->db->get_where('pesanan', ['id_pesanan' => $id])->row();
        }

        // Pastikan kolom progress_updated_at ada (untuk menandai waktu update progress)
        $exists2 = $this->db->query("SHOW COLUMNS FROM pesanan LIKE 'progress_updated_at'")->num_rows();
        if ($exists2 == 0) {
            $this->db->query("ALTER TABLE pesanan ADD COLUMN progress_updated_at DATETIME DEFAULT NULL");
            log_message('warning', "Pesanan::update_progress - menambahkan kolom progress_updated_at karena belum ada");
            $p = $this->db->get_where('pesanan', ['id_pesanan' => $id])->row();
        }

        // map langkah produksi untuk set status teks
        $map = [
            1=>'Masuk',2=>'Pembelian Bahan',3=>'Cutting',4=>'Proofing',
            5=>'Printing',6=>'Finishing',7=>'Jahit',8=>'Packing',9=>'Selesai'
        ];

        // set tanggal_mulai saat proses dimulai (step >= 2)
        if ($step >= 2 && empty($p->tanggal_mulai)) {
            $this->db->where('id_pesanan', $id)->update('pesanan', ['tanggal_mulai' => date('Y-m-d')]);
            // set estimasi selesai 7 hari dari mulai (simple heuristic)
            $estimasi = date('Y-m-d', strtotime('+7 days'));
            $this->db->where('id_pesanan', $id)->update('pesanan', ['estimasi_selesai' => $estimasi]);
            log_message('info', "Pesanan {$id} mulai produksi: tanggal_mulai set, estimasi_selesai={$estimasi}");
        }

        // set tanggal_selesai saat step == 9 (selesai)
        if ($step === 9 && empty($p->tanggal_selesai)) {
            $this->db->where('id_pesanan', $id)->update('pesanan', ['tanggal_selesai' => date('Y-m-d')]);
            log_message('info', "Pesanan {$id} selesai: tanggal_selesai set");
        }

        // update progress + waktu update + status teks
        $now = date('Y-m-d H:i:s');
        $status_text = isset($map[$step]) ? $map[$step] : 'Dalam Proses';
        $this->db->where('id_pesanan', $id);
        $this->db->update('pesanan', [
            'progress_produksi' => $step,
            'progress_updated_at' => $now,
            'status' => $status_text
        ]);

        $this->session->set_flashdata('success', "Status produksi pesanan #{$id} diperbarui ke: {$status_text}");

        if ($from === 'produksi') {
            redirect('Produksi');
        } else {
            redirect('Pesanan');
        }
    }

    // Set estimasi_selesai manual dari UI Produksi
    public function set_estimasi($id)
    {
        $date = $this->input->post('estimasi_selesai');
        if (empty($date)) {
            $this->session->set_flashdata('error', 'Tanggal estimasi tidak boleh kosong');
            redirect('Produksi');
        }
        $this->db->where('id_pesanan', $id)->update('pesanan', ['estimasi_selesai' => $date]);
        $this->session->set_flashdata('success', 'Estimasi selesai diperbarui.');
        redirect('Produksi');
    }

    public function proses_bayar()
    {
        $id    = $this->input->post('id_pesanan');
        $bayar = (int)$this->input->post('total_bayar');

        $p = $this->db->get_where('pesanan', [
            'id_pesanan' => $id
        ])->row();

        // pastikan tabel pembayaran_log ada (tidak pakai migration agar minimal perubahan)
        $this->db->query("CREATE TABLE IF NOT EXISTS pembayaran_log (
            id INT NOT NULL AUTO_INCREMENT,
            id_pesanan INT NOT NULL,
            nominal DECIMAL(15,2) NOT NULL DEFAULT 0,
            tanggal DATE,
            PRIMARY KEY (id),
            KEY (id_pesanan)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // simpan ke log pembayaran agar catatan historis tersedia
        $this->db->insert('pembayaran_log', [
            'id_pesanan' => $id,
            'nominal'    => $bayar,
            'tanggal'    => date('Y-m-d')
        ]);
        // hitung ulang total bayar dari log untuk sinkronisasi
        $this->db->select_sum('nominal');
        $this->db->where('id_pesanan', $id);
        $total_bayar = $this->db->get('pembayaran_log')->row()->nominal ?? 0;

        $sisa = $p->total - $total_bayar;

        // jika sisa di DB lebih besar dari total, perbaiki total agar konsisten (total = paid + sisa)
        if (isset($p->sisa) && $p->sisa > $p->total) {
            $new_total = $total_bayar + $p->sisa;
            $this->db->where('id_pesanan', $id)->update('pesanan', ['total' => $new_total]);
            $p->total = $new_total;
            log_message('warning', "Pembayaran: memperbaiki total untuk pesanan {$id}: set total={$new_total} karena sisa={$p->sisa}");
            $sisa = $p->total - $total_bayar; // recompute sisa
        }

        $status = ($total_bayar >= $p->total) ? 'Lunas' : 'Cicil';

        $this->db->where('id_pesanan', $id);
        $this->db->update('pesanan', [
            'total_bayar' => $total_bayar,
            'sisa'        => ($sisa < 0) ? 0 : $sisa,
            'pembayaran'  => $status
        ]);

        redirect('Pesanan');
    }

    public function hapus($id)
    {
        $this->db->where('id_pesanan', $id);
        $this->db->delete('pesanan');
        redirect('Pesanan');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if ($this->session->userdata('status') != "login") {
            redirect('Auth');
        }
    }

    public function index() {

    // ================== STATISTIK ==================
    $data['total_pesanan'] = $this->db->count_all('pesanan');

    // jumlah pesanan di status MASUK (progress_produksi == 1)
    $data['pesanan_masuk'] = $this->db
        ->where('progress_produksi', 1)
        ->count_all_results('pesanan');

    // cari logo yang tersedia (cari file yang mengandung kata 'logo' di assets/img)
    $dir = FCPATH . 'assets/img';
    $data['logo_url'] = '';
    if (is_dir($dir)) {
        $files = scandir($dir);
        foreach ($files as $f) {
            if (preg_match('/logo/i', $f)) { $data['logo_url'] = base_url('assets/img/' . $f); break; }
        }
    }

    $data['total_proses'] = $this->db
        ->where('progress_produksi >=', 2)
        ->where('progress_produksi <=', 8)
        ->count_all_results('pesanan');

    $data['total_selesai'] = $this->db
        ->where('progress_produksi', 9)
        ->count_all_results('pesanan');

    // ================== PESANAN TERBARU ==================
    $data['semua_pesanan'] = $this->db
        ->order_by('id_pesanan', 'DESC')
        ->limit(5)
        ->get('pesanan')
        ->result();

    // ================== PRODUKSI AKTIF ==================
    $produksi = $this->db
        ->where('progress_produksi <', 9)
        ->order_by('progress_produksi', 'ASC')
        ->get('pesanan')
        ->result();

    foreach ($produksi as $p) {
        $p->progress_persen = round(($p->progress_produksi / 9) * 100);
    }

    $data['produksi_aktif'] = $produksi;

    // ================== CHART HARIAN (JUMLAH PESANAN / HARI) ==================
    // pastikan kolom tanggal tersedia
    if ($this->db->query("SHOW COLUMNS FROM pesanan LIKE 'tanggal'")->num_rows() == 0) {
        $this->db->query("ALTER TABLE pesanan ADD COLUMN tanggal DATE DEFAULT NULL");
    }

    $chart = [];
    $days = [];
    for ($i = 6; $i >= 0; $i--) {
        $dt = date('Y-m-d', strtotime("-{$i} days"));
        $days[] = $dt;
    }

    // ambil hitungan per tanggal
    $start = $days[0];
    $rows = $this->db
        ->select("DATE(tanggal) as hari, COUNT(*) as total")
        ->where("tanggal >=", $start)
        ->group_by('DATE(tanggal)')
        ->order_by('DATE(tanggal)', 'ASC')
        ->get('pesanan')
        ->result();

    $map = [];
    foreach ($rows as $r) $map[$r->hari] = (int)$r->total;

    // Jika ada pesanan tanpa tanggal (NULL), anggap sebagai pesanan hari ini
    $today = date('Y-m-d');
    $null_count = $this->db->where('tanggal IS NULL', null, false)->count_all_results('pesanan');
    if ($null_count > 0) {
        $map[$today] = ($map[$today] ?? 0) + $null_count;
        log_message('warning', "Dashboard: $null_count pesanan tanpa tanggal dihitung pada hari ini untuk chart. Jalankan sinkronisasi untuk memperbaiki data.");
    }

    $map_hari = ['Mon'=>'Sen','Tue'=>'Sel','Wed'=>'Rab','Thu'=>'Kam','Fri'=>'Jum','Sat'=>'Sab','Sun'=>'Min'];

    foreach ($days as $d) {
        $label = $map_hari[date('D', strtotime($d))] ?? date('D', strtotime($d));
        $chart[] = ['hari' => $label, 'total' => $map[$d] ?? 0];
    }

    $data['chart_mingguan'] = $chart;

    $this->load->view('Admin/Dashboard_view', $data);
}

    // upload logo (POST)
    public function upload_logo()
    {
        if ($this->session->userdata('status') != 'login') redirect('Auth');

        if (empty($_FILES['logo']['name'])) {
            $this->session->set_flashdata('error', 'Pilih file logo terlebih dahulu');
            redirect('Dashboard');
        }

        $allowed = ['png','jpg','jpeg','svg','webp','gif'];
        $name = $_FILES['logo']['name'];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $this->session->set_flashdata('error', 'Format file tidak didukung. Gunakan png/jpg/svg/webp.');
            redirect('Dashboard');
        }

        // hapus logo lama jika ada
        foreach ($allowed as $a) { $p = FCPATH . "assets/img/logo.$a"; if (file_exists($p)) @unlink($p); }

        $target = FCPATH . "assets/img/logo.$ext";

        if (!move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
            $this->session->set_flashdata('error', 'Gagal menyimpan file. Pastikan folder assets/img dapat ditulis.');
            redirect('Dashboard');
        }

        // set permission
        @chmod($target, 0644);

        $this->session->set_flashdata('success', 'Logo berhasil diunggah.');
        redirect('Dashboard');
    }

    // hapus logo
    public function delete_logo()
    {
        if ($this->session->userdata('status') != 'login') redirect('Auth');
        $removed = false;
        $allowed = ['png','jpg','jpeg','svg','webp','gif'];
        foreach ($allowed as $a) { $p = FCPATH . "assets/img/logo.$a"; if (file_exists($p)) { @unlink($p); $removed = true; } }
        if ($removed) {
            $this->session->set_flashdata('success', 'Logo dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Logo tidak ditemukan.');
        }
        redirect('Dashboard');
    }

}

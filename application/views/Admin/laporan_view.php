<?php $this->load->view('Admin/header'); ?>
<style>
<style>
/* ================= WARNA PROGRESS PRODUKSI (Dari Kelola Pesanan) ================= */
.badge-progress-1 { background:#007bff; }   /* Masuk */
.badge-progress-2, .badge-progress-3, .badge-progress-4 { background:#17a2b8; }   /* Persiapan */
.badge-progress-5, .badge-progress-6, .badge-progress-7 { background:#fd7e14; }   /* Produksi */
.badge-progress-8 { background:#6c757d; }   /* Packing */
.badge-progress-9 { background:#28a745; }   /* Selesai */

/* Print settings */
@media print {
    .no-print { display: none !important; }
    .card { box-shadow: none !important; border: none !important; }
    .table td, .table th { padding: 4px !important; font-size: 11pt !important; }
    body { background-color: white; }
}
</style>

<div class="container-fluid">
    
    <!-- HEADER BAR: TITLE, FILTERS, TOTAL PENDAPATAN, & ACTION BUTTONS -->
    <div class="d-flex justify-content-between align-items-end mb-4 animate-up no-print">
        <div>
            <h4 class="font-weight-bold mb-2">Laporan Rekapitulasi & Keuangan</h4>
            
            <div class="btn-group shadow-sm">
                <a href="<?= base_url('index.php/Laporan?filter=semua') ?>" class="btn btn-sm <?= ($active_filter == 'semua') ? 'btn-primary' : 'btn-light border' ?>">Semua</a>
                <a href="<?= base_url('index.php/Laporan?filter=bulanan') ?>" class="btn btn-sm <?= ($active_filter == 'bulanan') ? 'btn-primary' : 'btn-light border' ?>">Bulan Ini</a>
                <a href="<?= base_url('index.php/Laporan?filter=mingguan') ?>" class="btn btn-sm <?= ($active_filter == 'mingguan') ? 'btn-primary' : 'btn-light border' ?>">Minggu Ini</a>
            </div>
            
            <span class="ml-3 text-muted" style="font-size:0.9rem;">
                Pendapatan Real: <strong class="text-success" style="font-size:1.1rem;">Rp <?= number_format($total_pendapatan,0,',','.') ?></strong>
            </span>
        </div>
        
        <div>
            <button class="btn btn-warning btn-sm shadow-sm" data-toggle="modal" data-target="#mSync">
                <i class="fas fa-sync-alt mr-1"></i> Sync DB
            </button>
            <button onclick="window.print()" class="btn btn-dark btn-sm shadow-sm ml-1">
                <i class="fas fa-print mr-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm rounded mb-3 py-2 px-3"><?php echo $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <!-- MAIN TABLE CLONED FROM KELOLA PESANAN -->
    <div class="card border-0 shadow-sm animate-up delay-1" style="border-radius:20px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover border-0 m-0" style="min-width:900px">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="border-top-0 py-3">Resi & Tgl</th>
                            <th class="border-top-0 py-3">Pelanggan</th>
                            <th class="border-top-0 py-3 text-center">Qty</th>
                            <th class="border-top-0 py-3 text-right">Total Harga</th>
                            <th class="border-top-0 py-3 text-right">Telah Bayar</th>
                            <th class="border-top-0 py-3 text-center">Status Keuangan</th>
                            <th class="border-top-0 py-3 text-center">Status Produksi</th>
                            <th class="border-top-0 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(!empty($laporan)): foreach($laporan as $p): 
                        // Perhitungan
                        $estimasi = $p->jumlah * 75000;
                        $final = (isset($p->total) && $p->total > 0) ? $p->total : (($p->harga > 0) ? $p->harga : $estimasi);
                        $telah_bayar = $p->total_bayar ?? 0;
                        $sisa = $p->sisa ?? ($final - $telah_bayar);
                        
                        // Status Bayar
                        $pembayaran_label = $p->pembayaran ?: 'Belum Bayar';
                        $bayar_badge = ($pembayaran_label=='Lunas') ? 'success' : (($pembayaran_label=='Cicil') ? 'warning' : 'danger'); 
                        
                        // Pemetaan Nama Progress Produksi
                        $mapProgress = [
                            1=>'Masuk',2=>'Pembelian Bahan',3=>'Cutting',4=>'Proofing',
                            5=>'Printing',6=>'Finishing',7=>'Jahit',8=>'Packing',9=>'Selesai'
                        ];
                        
                        $prog_id = $p->progress_produksi ?? 1;
                        $status_prod_label = $p->status ?? ($mapProgress[$prog_id] ?? 'Masuk');
                    ?>
                        <tr>
                            <td class="font-weight-bold text-primary">
                                <?= $p->no_resi ?? ('#'.$p->id_pesanan) ?><br>
                                <small class="text-muted font-weight-normal"><?= !empty($p->tanggal) ? date('d/m/Y', strtotime($p->tanggal)) : '-' ?></small>
                            </td>
                            <td><?= $p->nama_pelanggan ?></td>
                            <td class="text-center font-weight-bold"><?= $p->jumlah ?></td>
                            <td class="text-right">Rp <?= number_format($final,0,',','.') ?></td>
                            <td class="text-right text-success font-weight-bold">Rp <?= number_format($telah_bayar,0,',','.') ?></td>
                            <td class="text-center">
                                <span class="badge badge-<?= $bayar_badge ?>"><?= $pembayaran_label ?></span>
                                <?php if($sisa > 0 && $pembayaran_label !== 'Lunas'): ?>
                                    <div class="small text-danger mt-1">Sisa: Rp <?= number_format($sisa,0,',','.') ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-progress-<?= $prog_id ?> text-white">
                                    <?= $status_prod_label ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded no-print" data-toggle="modal" data-target="#modalPO<?= $p->id_pesanan ?>" title="Cetak PO">
                                    <i class="fas fa-print"></i>
                                </button>
                            </td>
                        </tr>

                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data laporan pada rentang waktu ini.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- LOOP MODAL PO PENCETAKAN (DIPINDAH KE LUAR TABEL AGAR TIDAK ERROR BROWSER) -->
<?php if(!empty($laporan)): foreach($laporan as $p): ?>
<div class="modal fade" id="modalPO<?= $p->id_pesanan ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:15px;">
            <div class="modal-header border-0 bg-light py-2">
                <h6 class="modal-title font-weight-bold">PO #<?= $p->no_resi ?? $p->id_pesanan ?></h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-0">
                <?php $this->load->view('Admin/po_modal_partial', ['p' => $p]); ?>
            </div>
            <div class="modal-footer border-0 py-2">
                <button class="btn btn-primary btn-sm px-3 font-weight-bold" onclick="window.print()"><i class="fas fa-print mr-1"></i> Print / PDF</button>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; endif; ?>

<?php $this->load->view('Admin/footer'); ?>

<!-- MODAL SINKRONISASI PEMBAYARAN -->
<div class="modal fade" id="mSync">
    <div class="modal-dialog">
        <form action="<?= base_url('Laporan/sinkronisasi_pembayaran') ?>" method="post" class="modal-content">
            <div class="modal-body">
                <p>Konfirmasi sinkronisasi pembayaran. Ini akan menambahkan log untuk pembayaran historis dan memperbarui status pesanan (Lunas / Cicil / Belum Bayar).</p>
                <input type="hidden" name="confirm" value="yes">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Jalankan Sinkronisasi</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL FIX TANGGAL RECENT -->
<div class="modal fade" id="mFixDate">
    <div class="modal-dialog">
        <form action="<?= base_url('Laporan/perbaiki_tanggal_recent') ?>" method="post" class="modal-content">
            <div class="modal-body">
                <p>Perbaiki tanggal pesanan terbaru yang keliru tercatat ke hari sebelumnya (mis. karena timezone). Hanya mempengaruhi pesanan dalam 50 ID terakhir dan hanya yang tanggalnya besok/kemarin.</p>
                <input type="hidden" name="confirm" value="yes">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Jalankan Perbaikan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalEditStok(id,nama,jumlah){
    $('#edit_id_s').val(id);
    $('#edit_nama_s').val(nama);
    $('#edit_jumlah_s').val(jumlah);
    $('#modalEditStok').modal('show');
}

// Aktifkan tab sesuai fragment hash jika ada, dan hindari halaman melompat
// Tidak dibutuhkan tab lagi
</script>

<?php $this->load->view('Admin/footer'); ?>

<?php $this->load->view('Admin/header'); ?>

<style>
/* ================= WARNA PROGRESS PRODUKSI ================= */
.badge-progress-1 { background:#007bff; }   /* Masuk */
.badge-progress-2,
.badge-progress-3,
.badge-progress-4 { background:#17a2b8; }   /* Persiapan */

.badge-progress-5,
.badge-progress-6,
.badge-progress-7 { background:#fd7e14; }   /* Produksi */

.badge-progress-8 { background:#6c757d; }   /* Packing */
.badge-progress-9 { background:#28a745; }   /* Selesai */

/* Konsistensi tombol aksi */
.action-toolbar .btn, .action-toolbar .btn a {
    min-width:44px;
    border-radius:10px;
    padding:6px 10px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}
.action-toolbar .btn i { margin-right:6px; }
.btn-sm.btn-outline-danger { border-width:1.4px; }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 animate-up">
        <h4 class="font-weight-bold">Daftar Semua Pesanan</h4>
        <a href="<?= base_url('index.php/Pesanan/tambah'); ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus mr-2"></i> Tambah Pesanan Baru
        </a>
    </div>

    <div class="card border-0 shadow-sm animate-up delay-1" style="border-radius:20px;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover border-0" style="min-width:900px">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th>ID</th>
                            <th>Resi</th>
                            <th>Mockup</th>
                            <th>Nama Pelanggan</th>
                            <th>Produk</th>
                            <th>Jenis Sablon</th>
                            <th>Jumlah</th>
                            <th>Progress</th>
                            <th>Terakhir Update</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $mapProgress = [
                        1=>'Masuk',2=>'Pembelian Bahan',3=>'Cutting',4=>'Proofing',
                        5=>'Printing',6=>'Finishing',7=>'Jahit',8=>'Packing',9=>'Selesai'
                    ];
                    ?>

                    <?php if(!empty($semua_pesanan)): foreach($semua_pesanan as $p): ?>
                        <tr>
                            <td class="font-weight-bold text-primary">#<?= $p->id_pesanan ?></td>
                            <td class="font-weight-bold text-primary"><?= $p->no_resi ?? '-' ?></td>
                            <td>
                                <?php if(!empty($p->desain)): ?>
                                    <img src="<?= base_url('assets/uploads/desain/'.$p->desain) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:8px; border:1px solid #ddd;" alt="Mockup">
                                <?php else: ?>
                                    <div style="width:50px; height:50px; background:#f0f0f0; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#ccc;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?= $p->nama_pelanggan ?></td>
                            <td><?= $p->nama_produk ?? '-' ?></td>
                            <td><?= $p->jenis_sablon ?></td>
                            <td><?= $p->jumlah ?> pcs</td>
                            <td>
                                <span class="badge badge-progress-<?= $p->progress_produksi ?>">
                                    <?= $mapProgress[$p->progress_produksi] ?? 'Masuk' ?>
                                </span>
                            </td>
                            <td class="small text-muted text-center"><?= (!empty($p->progress_updated_at)) ? date('d M Y H:i', strtotime($p->progress_updated_at)) : '-' ?></td>
                            <td>
                                <div class="action-toolbar d-flex justify-content-center">
                                    <button class="btn btn-sm btn-outline-success mr-1" title="Pembayaran"
                                        onclick="bayarPesanan(
                                            '<?= $p->id_pesanan ?>',
                                            '<?= $p->total ?>',
                                            '<?= $p->total_bayar ?>',
                                            '<?= $p->sisa ?>'
                                        )">
                                        <i class="fas fa-wallet"></i>
                                    </button>

                                    <div class="btn-group mr-1">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-toggle="dropdown" title="Update Progress">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <div class="dropdown-menu shadow border-0">
                                            <?php foreach ($mapProgress as $k => $v): ?>
                                                <a class="dropdown-item" href="<?= base_url("Pesanan/update_progress/$p->id_pesanan/$k") ?>">
                                                    <?= $v ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <a href="<?= base_url("Pesanan/hapus/$p->id_pesanan") ?>" onclick="return confirm('Hapus pesanan ini?')" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">Belum ada data.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH PESANAN ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:15px;">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title font-weight-bold">Tambah Pesanan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>

            <form action="<?= base_url('Pesanan/simpan'); ?>" method="POST">
                <div class="modal-body p-4">

                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Produk</label>
                        <select name="produk_id" id="produk" class="form-control" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach($produk as $pr): ?>
                                <option value="<?= $pr->id ?>"><?= $pr->nama_produk ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jenis Sablon</label>
                        <select name="jenis_sablon" id="jenis_sablon" class="form-control" required>
                            <option value="">-- Pilih Produk Dulu --</option>
                        </select>
                    </div>

                    <div id="custom_area" style="display:none;">
                        <div class="form-group">
                            <label>Detail Custom / Request Khusus</label>
                            <input type="text" name="detail_sablon" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea name="catatan" class="form-control" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Harga Satuan</label>
                            <input type="number" name="harga_satuan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Diskon</label>
                            <input type="number" name="diskon" class="form-control" value="0">
                        </div>
                    </div>

                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                        Simpan Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL BAYAR ================= -->
<div class="modal fade" id="modalBayar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:15px;">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title font-weight-bold">Pembayaran Pesanan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>

            <form id="formBayar" action="<?= base_url('Pesanan/proses_bayar'); ?>" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_pesanan" id="bayar_id">

                    <div class="mb-3">
                        <div><strong>Total</strong> : <span id="info_total">Rp 0</span></div>
                        <div><strong>Sudah Dibayar</strong> : <span id="info_bayar">Rp 0</span></div>
                        <div><strong>Sisa</strong> : <span id="info_sisa" class="text-danger">Rp 0</span></div>
                    </div>

                    <hr>

                    <div class="form-group">
                        <label>Bayar Sekarang</label>
                        <input type="text" name="total_bayar" id="bayar_nominal" class="form-control" placeholder="Rp 0" required onkeyup="this.value = formatRupiah(this.value)">
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success btn-block font-weight-bold">
                        Simpan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function bayarPesanan(id, total, sudahBayar, sisa) {
    document.getElementById('bayar_id').value = id;
    document.getElementById('info_total').innerText = 'Rp ' + Number(total).toLocaleString('id-ID');
    document.getElementById('info_bayar').innerText = 'Rp ' + Number(sudahBayar).toLocaleString('id-ID');
    document.getElementById('info_sisa').innerText  = 'Rp ' + Number(sisa).toLocaleString('id-ID');
    document.getElementById('bayar_nominal').value = '';
    $('#modalBayar').modal('show');
}

// PRODUK → SABLON
document.addEventListener('DOMContentLoaded', function () {
    const produk = document.getElementById('produk');
    const jenis  = document.getElementById('jenis_sablon');
    const custom = document.getElementById('custom_area');

    const map = {
        1:['DTF','Plastisol','Rubber','Custom'],
        2:['Bordir','DTF','Custom'],
        3:['DTF','Bordir','Custom'],
        4:['Bordir','DTF','Custom'],
        5:['Bordir','Custom'],
        6:['Bordir','DTF','Custom'],
        7:['DTF','Sublim','Custom'],
        8:['DTF','Custom'],
        9:['DTF','Custom'],
        10:['DTF','Plastisol','Custom']
    };

    produk.addEventListener('change', function () {
        jenis.innerHTML = '<option value="">-- Pilih Jenis --</option>';
        custom.style.display = 'none';
        if (!map[this.value]) return;
        map[this.value].forEach(j => {
            const opt = document.createElement('option');
            opt.value = j;
            opt.textContent = j;
            jenis.appendChild(opt);
        });
    });

    jenis.addEventListener('change', function () {
        custom.style.display = (this.value === 'Custom') ? 'block' : 'none';
    });
});

// Helper Format Rupiah (Real-time typed)
function formatRupiah(angka) {
    if (!angka) return '';
    var number_string = angka.toString().replace(/[^,\d]/g, '').toString(),
        split         = number_string.split(','),
        sisa          = split[0].length % 3,
        rupiah        = split[0].substr(0, sisa),
        ribuan        = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        var separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return rupiah;
}

// Helper Parse/Unformat Rupiah
function parseRupiah(angkaStr) {
    if (!angkaStr) return 0;
    return parseInt(angkaStr.toString().replace(/\./g, '')) || 0;
}

// Bersihkan format saat submit form pembayaran
document.getElementById('formBayar').addEventListener('submit', function(e) {
    const inputBayar = document.getElementById('bayar_nominal');
    if (inputBayar.value) {
        inputBayar.value = parseRupiah(inputBayar.value);
    }
});
</script>

<?php $this->load->view('Admin/footer'); ?>

<?php $this->load->view('Admin/header'); ?>

<style>
    /* BLUE BRANDING THEME */
    :root {
        --po-primary: #0061f2;
        --po-secondary: #69707a;
        --po-border: #333;
    }

    .po-container {
        max-width: 900px;
        margin: 20px auto;
        background: #fff;
        padding: 40px;
        border: 1px solid #ddd;
        box-shadow: 0 0 30px rgba(0,0,0,0.1);
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #333;
    }

    .po-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 4px solid var(--po-primary);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .po-title {
        background: var(--po-primary);
        color: white;
        padding: 5px 20px;
        font-size: 32px;
        font-weight: 900;
        border: 2px solid var(--po-border);
    }

    .po-brand {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .po-brand img {
        height: 50px;
    }

    .po-brand span {
        font-size: 28px;
        font-weight: bold;
        font-style: italic;
    }

    .info-section {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 40px;
    }

    .info-group {
        flex: 1;
    }

    .info-label-box {
        background: var(--po-primary);
        color: white;
        padding: 2px 10px;
        display: inline-block;
        font-weight: bold;
        margin-bottom: 5px;
        font-size: 14px;
    }

    .info-row {
        display: flex;
        margin-bottom: 5px;
        align-items: center;
    }

    .info-row label {
        width: 120px;
        margin-bottom: 0;
        font-weight: bold;
    }

    .info-row input, .info-row select {
        border: none;
        border-bottom: 1px dotted #333;
        width: 100%;
        padding: 0 5px;
        background: transparent;
        outline: none;
    }

    .mockup-section {
        border: 2px solid var(--po-border);
        padding: 15px;
        margin-bottom: 20px;
        display: flex;
        gap: 20px;
    }

    .mockup-item {
        flex: 1;
        text-align: center;
    }

    .mockup-item h3 {
        color: var(--po-primary);
        font-weight: 800;
        margin-bottom: 10px;
        font-size: 16px;
    }

    .mockup-placeholder {
        background: #fdfdfd;
        border: 2px dashed #ddd;
        height: 250px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
        transition: 0.3s;
    }

    .mockup-placeholder:hover {
        border-color: var(--po-primary);
        background: #f8faff;
    }

    .mockup-placeholder img {
        max-width: 100%;
        max-height: 100%;
        display: none;
    }

    .details-row {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .details-col {
        flex: 1;
    }

    /* MODERN SECTIONS STYLING */
    .po-section-card {
        border: 2px solid var(--po-border);
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .po-section-header {
        background: var(--po-primary);
        color: white;
        padding: 8px 15px;
        font-weight: 800;
        font-size: 13px;
        letter-spacing: 1px;
    }

    .po-section-body {
        padding: 15px;
        background: #fff;
    }

    .po-input-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .po-input-group {
        display: flex;
        flex-direction: column;
    }

    .po-input-group label {
        font-size: 11px;
        font-weight: 800;
        color: #555;
        margin-bottom: 2px;
        text-transform: uppercase;
    }

    .po-input-group input, .po-input-group select {
        border: 1px solid #ddd;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 13px;
        background: #fdfdfd;
        width: 100%;
        outline: none;
        transition: 0.2s;
    }

    .po-input-group input:focus, .po-input-group select:focus {
        border-color: var(--po-primary);
        background: #fff;
    }

    .full-width {
        grid-column: span 2;
    }

    .calculation-box {
        background: #f8f9fc;
        border-left: 4px solid var(--po-primary);
        padding: 15px;
        margin-top: 15px;
    }

    .po-textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 10px;
        font-size: 13px;
        min-height: 100px;
        outline: none;
        resize: none;
    }

    .size-matrix-table {
        width: 100%;
        border-collapse: collapse;
    }

    .size-matrix-table th {
        background: var(--po-primary);
        color: white;
        border: 1px solid var(--po-border);
        padding: 5px;
        font-size: 12px;
    }

    .size-matrix-table td {
        border: 1px solid var(--po-border);
        padding: 5px;
        text-align: center;
    }

    .size-matrix-table input {
        width: 100%;
        border: none;
        text-align: center;
        background: transparent;
        outline: none;
    }

    .nb-text {
        font-size: 10px;
        margin-top: 10px;
        line-height: 1.4;
        color: #666;
    }

    .footer-section {
        display: flex;
        justify-content: flex-end;
        margin-top: 30px;
        gap: 50px;
    }

    .signature-box {
        text-align: center;
        width: 150px;
    }

    .signature-label {
        background: #ffff00;
        border: 1px solid var(--po-border);
        font-weight: 800;
        padding: 2px;
        margin-bottom: 5px;
        font-size: 12px;
    }

    .signature-line {
        border: 1px solid var(--po-border);
        height: 60px;
    }

    .btn-save-po {
        background: var(--po-primary);
        color: white;
        padding: 12px 50px;
        font-weight: 900;
        border: none;
        cursor: pointer;
        margin-top: 20px;
        font-size: 18px;
        transition: 0.3s;
        box-shadow: 0 4px 10px rgba(0, 97, 242, 0.3);
    }

    .btn-save-po:hover {
        background: #004ecc;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .info-section, .mockup-section, .details-row {
            flex-direction: column;
            gap: 20px;
        }
        .po-input-grid {
            grid-template-columns: 1fr;
        }
        .full-width {
            grid-column: span 1;
        }
        .po-container {
            padding: 20px;
        }
    }
</style>

<div class="po-container animate-up">
    <form id="poForm" action="<?= base_url('Pesanan/simpan'); ?>" method="POST" enctype="multipart/form-data">
        <div class="po-header">
            <div class="po-title">PURCHASE ORDER</div>
            <div class="po-brand">
                <img src="<?= base_url('assets/img/logo_fix.jpeg') ?>" onerror="this.onerror=null; this.src='https://via.placeholder.com/50x50?text=RNR'" alt="LOGO">
                <span>RNS<em>SABLON.CO</em></span>
            </div>
        </div>

        <div class="info-section">
            <div class="info-group">
                <div class="info-label-box">Ordered By.</div>
                <div class="info-row">
                    <label>Produk :</label>
                    <select name="produk_id" id="produk_id" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach($produk as $p): ?>
                            <option value="<?= $p->id ?>"><?= $p->nama_produk ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="info-row">
                    <label>Nama :</label>
                    <input type="text" name="nama" placeholder="" required>
                </div>
                <div class="info-row">
                    <label>No. Hp :</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx">
                </div>
            </div>
            <div class="info-group">
                <div class="info-label-box">Deadline</div>
                <div class="info-row">
                    <label>Tanggal Order :</label>
                    <input type="text" name="tanggal_order" value="<?= date('d F Y') ?>" readonly>
                </div>
                <div class="info-row">
                    <label>Tanggal Selesai :</label>
                    <input type="date" name="deadline" required>
                </div>
            </div>
        </div>

        <div class="mockup-section">
            <div class="mockup-item">
                <h3>DEPAN</h3>
                <div class="mockup-placeholder" onclick="document.getElementById('img_depan').click()">
                    <i class="fas fa-camera fa-3x text-muted"></i>
                    <p class="text-muted mt-2">Upload Depan</p>
                    <img id="preview_depan" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
                    <input type="file" name="desain_depan" id="img_depan" style="display:none;" onchange="previewImage(this, 'preview_depan')" required>
                </div>
            </div>
            <div class="mockup-item">
                <h3>BELAKANG</h3>
                <div class="mockup-placeholder" onclick="document.getElementById('img_belakang').click()">
                    <i class="fas fa-camera fa-3x text-muted"></i>
                    <p class="text-muted mt-2">Upload Belakang</p>
                    <img id="preview_belakang" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
                    <input type="file" name="desain_belakang" id="img_belakang" style="display:none;" onchange="previewImage(this, 'preview_belakang')">
                </div>
            </div>
        </div>

        <div class="details-row">
            <div class="details-col">
                <div class="po-section-card">
                    <div class="po-section-header">
                        <i class="fas fa-info-circle mr-2"></i> KETERANGAN DETAIL
                    </div>
                    <div class="po-section-body">
                        <div class="po-input-grid mb-3">
                            <div class="po-input-group full-width">
                                <label>Method</label>
                                <select name="print_type" id="methodSelect">
                                    <option value="Plastisol" selected>Plastisol</option>
                                    <option value="Rubber">Rubber</option>
                                    <option value="DTF">DTF</option>
                                    <option value="Custom">Custom</option>
                                    <option value="Bordir">Bordir</option>
                                </select>
                            </div>
                            <div class="po-input-group">
                                <label>Ukuran Depan</label>
                                <input type="text" name="size_depan" placeholder="... cm">
                            </div>
                            <div class="po-input-group">
                                <label>Ukuran Belakang</label>
                                <input type="text" name="size_belakang" placeholder="... cm">
                            </div>
                            <div class="po-input-group">
                                <label>Material</label>
                                <input type="text" name="material" placeholder="Cotton Combed">
                            </div>
                            <div class="po-input-group">
                                <label>Gramasi</label>
                                <input type="text" name="gramasi" placeholder="24s / 30s">
                            </div>
                            <div class="po-input-group full-width">
                                <label>Warna Bahan / Finishing</label>
                                <input type="text" name="warna" placeholder="Warna spesifik / Dope / Glossy">
                            </div>
                        </div>

                        <!-- PRICING LOGIC -->
                        <div class="calculation-box">
                            <div class="po-input-grid">
                                <div class="po-input-group">
                                    <label style="color:var(--po-primary)">Harga Satuan</label>
                                    <input type="text" name="harga_satuan" id="harga_satuan" placeholder="Rp 0" class="font-weight-bold" onkeyup="this.value = formatRupiah(this.value)">
                                </div>
                                <div class="po-input-group">
                                    <label style="color:var(--po-primary)">Diskon</label>
                                    <input type="text" name="diskon" id="diskon" placeholder="Rp 0" class="font-weight-bold" onkeyup="this.value = formatRupiah(this.value)">
                                </div>
                                <div class="po-input-group full-width">
                                    <label style="color:var(--po-primary)">Total Tagihan</label>
                                    <input type="text" id="total_pembayaran_display" value="Rp 0" class="form-control text-primary font-weight-bold" style="font-size: 22px; border:none; background:transparent; padding:0;" readonly>
                                </div>
                            </div>
                        </div>

                        <label class="mt-3 font-weight-bold" style="font-size: 11px; text-transform: uppercase;">Catatan Khusus :</label>
                        <textarea name="catatan" id="catatanKhusus" class="po-textarea" placeholder="Tulis instruksi tambahan detail di sini..."></textarea>
                    </div>
                </div>
            </div>

            <div class="details-col">
                <table class="size-matrix-table">
                    <thead>
                        <tr><th colspan="5">KETERANGAN SIZE DAN JUMLAH</th></tr>
                        <tr>
                            <th>Size</th>
                            <th>Short</th>
                            <th>Long</th>
                            <th>Tunik</th>
                            <th>Kids</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', '4XL', '5XL']; ?>
                        <?php foreach($sizes as $s): ?>
                        <tr>
                            <td><?= $s ?></td>
                            <td><input type="number" name="size_<?= strtolower($s) ?>_pendek" class="size-input"></td>
                            <td><input type="number" name="size_<?= strtolower($s) ?>_panjang" class="size-input"></td>
                            <td><input type="number" name="size_<?= strtolower($s) ?>_tunik" class="size-input"></td>
                            <td><input type="number" name="size_<?= strtolower($s) ?>_anak" class="size-input"></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="nb-text">
                    <strong>NB : Harap perhatikan PO dengan seksama dan teliti</strong><br>
                    Kesalahan pengerjaan yang diluar PO ditanggung konsumen. Kesalahan pengerjaan yang sesuai PO akan kami ganti 100%.
                </div>

                <div class="footer-section">
                    <div class="signature-box">
                        <div class="signature-label">Ordered By.</div>
                        <div class="signature-line"></div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-label">Admin.</div>
                        <div class="signature-line"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hidden data -->
        <input type="hidden" name="jenis_sablon" value="Custom">
        <input type="hidden" name="jumlah" id="total_jumlah" value="0">

        <div class="text-center">
            <button type="submit" class="btn-save-po">SIMPAN DAN CETAK PO</button>
            <a href="<?= base_url('index.php/Pesanan'); ?>" class="btn btn-secondary ml-3" style="padding: 12px 40px; font-weight: bold; border-radius: 4px; font-size: 18px; background: #6c757d; border: none; color:white; text-decoration:none;">BATAL</a>
        </div>
    </form>
</div>

<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById(previewId);
                preview.src = e.target.result;
                preview.style.display = 'block';
                input.parentElement.querySelector('i').style.display = 'none';
                input.parentElement.querySelector('p').style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Logic Elements
    const hargaInput = document.getElementById('harga_satuan');
    const diskonInput = document.getElementById('diskon');
    const totalDisplay = document.getElementById('total_pembayaran_display');
    const totalQtyInput = document.getElementById('total_jumlah');
    const sizeInputs = document.querySelectorAll('.size-input');
    const methodSelect = document.getElementById('methodSelect');
    const catatanKhusus = document.getElementById('catatanKhusus');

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

    function calculateTotal() {
        let qty = parseInt(totalQtyInput.value) || 0;
        let harga = parseRupiah(hargaInput.value);
        let diskon = parseRupiah(diskonInput.value);
        let total = (qty * harga) - diskon;
        if (total < 0) total = 0;
        totalDisplay.value = 'Rp ' + formatRupiah(total.toString());
    }

    // Auto calculate total qty
    sizeInputs.forEach(input => {
        input.addEventListener('input', function() {
            let total = 0;
            sizeInputs.forEach(si => {
                total += parseInt(si.value) || 0;
            });
            totalQtyInput.value = total;
            calculateTotal();
        });
    });

    hargaInput.addEventListener('input', calculateTotal);
    diskonInput.addEventListener('input', calculateTotal);

    // Method Templates
    const templates = {
        'Custom': 'Detail Custom:\n- Jenis:\n- Posisi:\n- Keterangan Lain:\n',
        'Bordir': 'Detail Bordir:\n- Jenis Bordir:\n- Posisi:\n- Ukuran:\n- Warna Benang:\n'
    };

    methodSelect.addEventListener('change', function() {
        if (templates[this.value]) {
            catatanKhusus.value = templates[this.value];
        } else {
            catatanKhusus.value = '';
        }
    });

    // Validasi submit
    document.getElementById('poForm').addEventListener('submit', function(e) {
        let qty = parseInt(totalQtyInput.value) || 0;
        if (qty === 0) {
            e.preventDefault();
            alert('Harap isi minimal 1 jumlah ukuran!');
            return;
        }
        
        const requiredFields = this.querySelectorAll('[required]');
        let missing = false;
        requiredFields.forEach(f => {
            if (!f.value) missing = true;
        });
        
        if (missing) {
            e.preventDefault();
            alert('Harap lengkapi semua field wajib (Produk, Nama, Deadline, Desain Depan)');
            return;
        }

        // UNFORMAT NUMBER (Hapus titik) SEBELUM SUBMIT KE PHP
        if (hargaInput.value) hargaInput.value = parseRupiah(hargaInput.value);
        if (diskonInput.value) diskonInput.value = parseRupiah(diskonInput.value);
    });
</script>

<?php $this->load->view('Admin/footer'); ?>
<?php
$page_title = 'Dashboard User - Cek Status Gizi';
require_once '../../includes/user_header.php';
requireUser(); // Hanya user yang bisa akses
?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-heart-pulse-fill"></i> Cek Status Gizi Anak</h2>
        <p class="text-muted">Masukkan data antropometri untuk mengecek status gizi berdasarkan 4 indeks klasifikasi</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clipboard-data-fill"></i> Form Input Data</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="hasil_klasifikasi.php" id="formCekGizi">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nama_anak" class="form-label">Nama Anak <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_anak" name="nama_anak" required>
                        </div>
                        <div class="col-md-6">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="usia_bulan" class="form-label">Usia (bulan) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="usia_bulan" name="usia_bulan" min="1" max="60" required>
                            <small class="text-muted">1-60 bulan</small>
                        </div>
                        <div class="col-md-4">
                            <label for="berat_badan" class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="berat_badan" name="berat_badan" min="0.1" required>
                            <small class="text-muted">Contoh: 10.5</small>
                        </div>
                        <div class="col-md-4">
                            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="tinggi_badan" name="tinggi_badan" min="0.1" required>
                            <small class="text-muted">Contoh: 75.0</small>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3"><i class="bi bi-info-circle"></i> Atau masukkan Z-Score langsung (opsional):</h6>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="zscore_bbu" class="form-label">Z-Score BB/U</label>
                            <input type="number" step="0.01" class="form-control" id="zscore_bbu" name="zscore_bbu" placeholder="Kosongkan untuk auto-calculate">
                            <small class="text-muted">Berat Badan menurut Umur</small>
                        </div>
                        <div class="col-md-6">
                            <label for="zscore_tbu" class="form-label">Z-Score TB/U</label>
                            <input type="number" step="0.01" class="form-control" id="zscore_tbu" name="zscore_tbu" placeholder="Kosongkan untuk auto-calculate">
                            <small class="text-muted">Tinggi Badan menurut Umur</small>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="zscore_bbtb" class="form-label">Z-Score BB/TB</label>
                            <input type="number" step="0.01" class="form-control" id="zscore_bbtb" name="zscore_bbtb" placeholder="Kosongkan untuk auto-calculate">
                            <small class="text-muted">Berat Badan menurut Tinggi Badan</small>
                        </div>
                        <div class="col-md-6">
                            <label for="zscore_imtu" class="form-label">Z-Score IMT/U</label>
                            <input type="number" step="0.01" class="form-control" id="zscore_imtu" name="zscore_imtu" placeholder="Kosongkan untuk auto-calculate">
                            <small class="text-muted">Indeks Massa Tubuh menurut Umur</small>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-calculator-fill"></i> Cek Status Gizi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-info-circle-fill"></i> Informasi Indeks</h6>
            </div>
            <div class="card-body">
                <h6>1. BB/U (Berat Badan menurut Umur)</h6>
                <p class="small text-muted">Mengidentifikasi masalah gizi berupa kekurangan atau sangat kekurangan gizi. Langkah awal dalam skrining gizi.</p>
                
                <h6>2. TB/U (Tinggi Badan menurut Umur)</h6>
                <p class="small text-muted">Mendeteksi kondisi stunting (gangguan pertumbuhan). Penting untuk pemantauan jangka panjang.</p>
                
                <h6>3. BB/TB (Berat Badan menurut Tinggi Badan)</h6>
                <p class="small text-muted">Menunjukkan keseimbangan antara berat dan tinggi badan. Mengidentifikasi wasting, obesitas, atau malnutrisi akut.</p>
                
                <h6>4. IMT/U (Indeks Massa Tubuh menurut Umur)</h6>
                <p class="small text-muted">Menilai status gizi dengan mempertimbangkan berat badan dan tinggi badan terhadap usia. Sensitif untuk prediksi risiko obesitas.</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="bi bi-exclamation-triangle-fill"></i> Catatan</h6>
            </div>
            <div class="card-body">
                <ul class="small mb-0">
                    <li>Pastikan data yang diinput sudah benar</li>
                    <li>Usia dalam satuan bulan (1-60 bulan)</li>
                    <li>Berat badan dalam kilogram (kg)</li>
                    <li>Tinggi badan dalam sentimeter (cm)</li>
                    <li>Z-Score akan dihitung otomatis jika dikosongkan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/user_footer.php'; ?>


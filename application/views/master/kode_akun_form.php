    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white">
          <p class="lumina-form-subtitle">Informasi rekening akuntansi dan saldo awal</p>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Master/simpan_akun') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <label class="form-control-label text-xs" for="akun-kode">Kode Akun <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" name="kode_akun" id="akun-kode" class="form-control" required maxlength="20" placeholder="Mis. 5225" value="<?= $item ? html_escape($item->kode_akun) : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-9 mb-3">
                <label class="form-control-label text-xs" for="akun-nama">Nama Akun <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" name="nama_akun" id="akun-nama" class="form-control" required maxlength="150" placeholder="Mis. Beban Internet" value="<?= $item ? html_escape($item->nama_akun) : '' ?>">
              </div>
            </div>

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="akun-pos-saldo">Pos Saldo</label>
                <select name="pos_saldo" id="akun-pos-saldo" class="form-control">
                  <?php foreach (array('DEBET', 'KREDIT', '-') as $ps): ?>
                    <option value="<?= $ps ?>" <?= ($item && $item->pos_saldo === $ps) ? 'selected' : '' ?>><?= $ps ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="akun-pos-lap">Pos Laporan</label>
                <select name="pos_laporan" id="akun-pos-lap" class="form-control">
                  <?php foreach (array('NERACA' => 'NERACA', 'LABA RUGI' => 'LABA RUGI', 'LAPORAN PERUBAHAN EKUITAS' => 'PERUBAHAN EKUITAS', '-' => '-') as $val => $lbl): ?>
                    <option value="<?= $val ?>" <?= ($item && $item->pos_laporan === $val) ? 'selected' : '' ?>><?= $lbl ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-sm-12 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="akun-kelas">Kelas</label>
                <select name="kelas" id="akun-kelas" class="form-control">
                  <?php foreach (array('LAIN', 'PEND', 'BEBAN', 'KAS', 'BANK', 'PIUTANG', 'UTANG', 'PERLENGKAPAN', 'ASET', 'AKUM') as $kl): ?>
                    <option value="<?= $kl ?>" <?= ($item && $item->kelas === $kl) ? 'selected' : '' ?>><?= $kl ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <?php if (rbac_can('saldo_awal', 'ubah')): ?>
              <div class="form-row">
                <div class="col-12 col-sm-6 col-lg-4 mb-2">
                  <label class="form-control-label text-xs" for="akun-saldo-debet">Saldo Awal Debet (Rp)</label>
                  <input type="text" inputmode="numeric" name="saldo_debet" id="akun-saldo-debet" class="form-control text-right lumina-rupiah" value="<?= isset($saldo_awal['debet']) ? (float) $saldo_awal['debet'] : 0 ?>">
                </div>
                <div class="col-12 col-sm-6 col-lg-4 mb-2">
                  <label class="form-control-label text-xs" for="akun-saldo-kredit">Saldo Awal Kredit (Rp)</label>
                  <input type="text" inputmode="numeric" name="saldo_kredit" id="akun-saldo-kredit" class="form-control text-right lumina-rupiah" value="<?= isset($saldo_awal['kredit']) ? (float) $saldo_awal['kredit'] : 0 ?>">
                </div>
                <div class="col-12 mb-3">
                  <small class="form-text" style="color: #475569;">Opsional per <?= date('d/m/Y', strtotime($tgl_awal)) ?>. Isi salah satu kolom (Debet atau Kredit), atau biarkan 0 untuk memulai dari nol.</small>
                </div>
              </div>
            <?php endif; ?>

            <div class="mb-3">
              <label class="mb-0 text-sm">
                <input type="checkbox" name="aktif" value="1" <?= ( ! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>> Aktif (tampilkan di pilihan Input Transaksi)
              </label>
            </div>

            <div class="lumina-form-actions">
              <a href="<?= site_url('KodeAkun') ?>" class="btn btn-outline-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan Akun</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php if (rbac_can('saldo_awal', 'ubah')): ?>
      <script>
        window.addEventListener('DOMContentLoaded', function() {
          var debetEl = document.getElementById('akun-saldo-debet');
          var kreditEl = document.getElementById('akun-saldo-kredit');
          if (!debetEl || !kreditEl || !window.LuminaRupiah) return;

          debetEl.addEventListener('input', function() {
            if (window.LuminaRupiah.getValue(debetEl) > 0 && window.LuminaRupiah.getValue(kreditEl) > 0) {
              window.LuminaRupiah.setValue(kreditEl, 0);
            }
          });
          kreditEl.addEventListener('input', function() {
            if (window.LuminaRupiah.getValue(kreditEl) > 0 && window.LuminaRupiah.getValue(debetEl) > 0) {
              window.LuminaRupiah.setValue(debetEl, 0);
            }
          });
        });
      </script>
    <?php endif; ?>

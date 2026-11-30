    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-0" style="color: #0f172a;"><?= html_escape($title) ?></h2>
          </div>
          <a href="<?= site_url('KodeAkun') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Daftar
          </a>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Master/simpan_akun') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="akun-kode">Kode Akun</label>
                <input type="text" name="kode_akun" id="akun-kode" class="form-control form-control-sm" required maxlength="20" placeholder="Mis. 5225" value="<?= $item ? html_escape($item->kode_akun) : '' ?>">
              </div>
              <div class="col-md-4 col-sm-8 mb-3">
                <label class="form-control-label text-xs" for="akun-nama">Nama Akun</label>
                <input type="text" name="nama_akun" id="akun-nama" class="form-control form-control-sm" required maxlength="150" placeholder="Mis. Beban Internet" value="<?= $item ? html_escape($item->nama_akun) : '' ?>">
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="akun-pos-saldo">Pos Saldo</label>
                <select name="pos_saldo" id="akun-pos-saldo" class="form-control form-control-sm">
                  <?php foreach (array('DEBET', 'KREDIT', '-') as $ps): ?>
                    <option value="<?= $ps ?>" <?= ($item && $item->pos_saldo === $ps) ? 'selected' : '' ?>><?= $ps ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="akun-pos-lap">Pos Laporan</label>
                <select name="pos_laporan" id="akun-pos-lap" class="form-control form-control-sm">
                  <?php foreach (array('NERACA' => 'NERACA', 'LABA RUGI' => 'LABA RUGI', 'LAPORAN PERUBAHAN EKUITAS' => 'PERUBAHAN EKUITAS', '-' => '-') as $val => $lbl): ?>
                    <option value="<?= $val ?>" <?= ($item && $item->pos_laporan === $val) ? 'selected' : '' ?>><?= $lbl ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="akun-kelas">Kelas</label>
                <select name="kelas" id="akun-kelas" class="form-control form-control-sm">
                  <?php foreach (array('LAIN', 'PEND', 'BEBAN', 'KAS', 'BANK', 'PIUTANG', 'UTANG', 'PERLENGKAPAN', 'ASET', 'AKUM') as $kl): ?>
                    <option value="<?= $kl ?>" <?= ($item && $item->kelas === $kl) ? 'selected' : '' ?>><?= $kl ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <?php if (rbac_can('saldo_awal', 'ubah')): ?>
              <div class="form-row">
                <div class="col-md-3 col-sm-6 mb-3">
                  <label class="form-control-label text-xs" for="akun-saldo-debet">Saldo Awal Debet (Rp)</label>
                  <input type="text" inputmode="numeric" name="saldo_debet" id="akun-saldo-debet" class="form-control form-control-sm text-right lumina-rupiah" value="<?= isset($saldo_awal['debet']) ? (float) $saldo_awal['debet'] : 0 ?>">
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                  <label class="form-control-label text-xs" for="akun-saldo-kredit">Saldo Awal Kredit (Rp)</label>
                  <input type="text" inputmode="numeric" name="saldo_kredit" id="akun-saldo-kredit" class="form-control form-control-sm text-right lumina-rupiah" value="<?= isset($saldo_awal['kredit']) ? (float) $saldo_awal['kredit'] : 0 ?>">
                </div>
                <div class="col-md-6 mb-3 d-flex align-items-end">
                  <small class="mb-2" style="color: #475569;">Opsional (per <?= date('d/m/Y', strtotime($tgl_awal)) ?>). Biarkan 0 jika memulai pembukuan dari nol.</small>
                </div>
              </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 1rem;">
              <label class="mb-0 text-sm">
                <input type="checkbox" name="aktif" value="1" <?= ( ! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>> Aktif (tampilkan di pilihan Input Transaksi)
              </label>
              <div class="ml-auto d-flex" style="gap: 0.5rem;">
                <button type="submit" class="btn btn-primary btn-sm">Simpan Akun</button>
                <a href="<?= site_url('KodeAkun') ?>" class="btn btn-outline-secondary btn-sm">Batal</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

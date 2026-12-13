    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white">
          <p class="lumina-form-subtitle">Data stok perlengkapan dan pemetaan akun akuntansi</p>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Operasional/simpan_perlengkapan') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-2 mb-3">
                <label class="form-control-label text-xs" for="plk-kode">Kode Item <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" name="kode" id="plk-kode" class="form-control" required maxlength="30" placeholder="PLK-04" value="<?= $item ? html_escape($item->kode) : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="plk-nama">Nama Perlengkapan <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" name="nama_perlengkapan" id="plk-nama" class="form-control" required maxlength="150" placeholder="Contoh: Baterai AA" value="<?= $item ? html_escape($item->nama_perlengkapan) : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <label class="form-control-label text-xs" for="plk-akun-stok">Akun Stok (Aset) <span class="text-danger" aria-hidden="true">*</span></label>
                <select name="akun_stok_id" id="plk-akun-stok" class="form-control" required>
                  <option value="">-- Pilih Akun Stok --</option>
                  <?php foreach ($akun_stok as $a): ?>
                    <option value="<?= (int) $a['id'] ?>" <?= ($item && (int) $item->akun_stok_id === (int) $a['id']) ? 'selected' : '' ?>>
                      <?= html_escape($a['kode_akun'] . ' - ' . $a['nama_akun']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <label class="form-control-label text-xs" for="plk-akun-beban">Akun Beban Pemakaian <span class="text-danger" aria-hidden="true">*</span></label>
                <select name="akun_beban_id" id="plk-akun-beban" class="form-control" required>
                  <option value="">-- Pilih Akun Beban --</option>
                  <?php foreach ($akun_beban as $a): ?>
                    <option value="<?= (int) $a['id'] ?>" <?= ($item && (int) $item->akun_beban_id === (int) $a['id']) ? 'selected' : '' ?>>
                      <?= html_escape($a['kode_akun'] . ' - ' . $a['nama_akun']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-2 mb-3">
                <label class="form-control-label text-xs" for="plk-qty-awal">Qty Awal</label>
                <input type="number" step="0.01" min="0" name="qty_awal" id="plk-qty-awal" class="form-control" value="<?= $item ? (float) $item->qty_awal : 0 ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <label class="form-control-label text-xs" for="plk-nilai-awal">Nilai Awal (Rp)</label>
                <input type="text" inputmode="numeric" name="nilai_awal" id="plk-nilai-awal" class="form-control text-right lumina-rupiah" value="<?= $item ? (float) $item->nilai_awal : 0 ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-2 mb-3">
                <label class="form-control-label text-xs" for="plk-stok-min">Batas Minimum Stok</label>
                <input type="number" step="0.01" min="0" name="stok_minimum" id="plk-stok-min" class="form-control" placeholder="Kosong = ikut default" value="<?= ($item && $item->stok_minimum !== NULL) ? (float) $item->stok_minimum : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-2 mb-3">
                <label class="form-control-label text-xs" for="plk-satuan">Satuan</label>
                <input type="text" name="satuan" id="plk-satuan" class="form-control" maxlength="30" value="<?= $item ? html_escape($item->satuan) : 'unit' ?>" placeholder="lembar / botol / unit">
              </div>
              <div class="col-12 col-lg-3 mb-3">
                <label class="form-control-label text-xs" for="plk-ket">Keterangan</label>
                <input type="text" name="keterangan" id="plk-ket" class="form-control" maxlength="255" placeholder="Catatan opsional" value="<?= $item ? html_escape((string) $item->keterangan) : '' ?>">
              </div>
            </div>

            <div class="mb-3">
              <small class="form-text" style="color: #475569;">Jika mengisi Qty Awal di atas 0, samakan nominal saldo akun stok pada menu Saldo Awal.</small>
            </div>

            <div class="mb-3">
              <label class="mb-0 text-sm">
                <input type="checkbox" name="aktif" value="1" <?= ( ! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>> Aktif (tampilkan di pilihan Input Transaksi)
              </label>
            </div>

            <div class="lumina-form-actions">
              <a href="<?= site_url('Perlengkapan') ?>" class="btn btn-outline-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan Perlengkapan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

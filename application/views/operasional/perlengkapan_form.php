    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-1" style="color: #0f172a;"><?= html_escape($title) ?></h2>
            <p class="text-xs mb-0" style="color: #475569;">Digunakan saat mencatat pembelian atau pemakaian perlengkapan habis pakai.</p>
          </div>
          <a href="<?= site_url('Perlengkapan') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Daftar
          </a>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Operasional/simpan_perlengkapan') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="plk-kode">Kode Item</label>
                <input type="text" name="kode" id="plk-kode" class="form-control form-control-sm" required maxlength="30" placeholder="PLK-04" value="<?= $item ? html_escape($item->kode) : '' ?>">
              </div>
              <div class="col-md-4 col-sm-8 mb-3">
                <label class="form-control-label text-xs" for="plk-nama">Nama Perlengkapan</label>
                <input type="text" name="nama_perlengkapan" id="plk-nama" class="form-control form-control-sm" required maxlength="150" placeholder="Contoh: Baterai AA" value="<?= $item ? html_escape($item->nama_perlengkapan) : '' ?>">
              </div>
              <div class="col-md-3 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="plk-akun-stok">Akun Stok (Aset)</label>
                <select name="akun_stok_id" id="plk-akun-stok" class="form-control form-control-sm" required>
                  <option value="">-- Pilih Akun Stok --</option>
                  <?php foreach ($akun_stok as $a): ?>
                    <option value="<?= (int) $a['id'] ?>" <?= ($item && (int) $item->akun_stok_id === (int) $a['id']) ? 'selected' : '' ?>>
                      <?= html_escape($a['kode_akun'] . ' - ' . $a['nama_akun']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-3 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="plk-akun-beban">Akun Beban Pemakaian</label>
                <select name="akun_beban_id" id="plk-akun-beban" class="form-control form-control-sm" required>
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
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="plk-qty-awal">Qty Awal</label>
                <input type="number" step="0.01" min="0" name="qty_awal" id="plk-qty-awal" class="form-control form-control-sm" value="<?= $item ? (float) $item->qty_awal : 0 ?>">
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="plk-nilai-awal">Nilai Awal (Rp)</label>
                <input type="text" inputmode="numeric" name="nilai_awal" id="plk-nilai-awal" class="form-control form-control-sm text-right lumina-rupiah" value="<?= $item ? (float) $item->nilai_awal : 0 ?>">
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="plk-stok-min">Batas Minimum Stok</label>
                <input type="number" step="0.01" min="0" name="stok_minimum" id="plk-stok-min" class="form-control form-control-sm" placeholder="Kosong = ikut default" value="<?= ($item && $item->stok_minimum !== NULL) ? (float) $item->stok_minimum : '' ?>">
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="plk-satuan">Satuan</label>
                <input type="text" name="satuan" id="plk-satuan" class="form-control form-control-sm" maxlength="30" value="<?= $item ? html_escape($item->satuan) : 'unit' ?>" placeholder="lembar / botol / unit">
              </div>
              <div class="col-md-4 col-sm-8 mb-3">
                <label class="form-control-label text-xs" for="plk-ket">Keterangan</label>
                <input type="text" name="keterangan" id="plk-ket" class="form-control form-control-sm" maxlength="255" placeholder="Catatan opsional" value="<?= $item ? html_escape((string) $item->keterangan) : '' ?>">
              </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between mt-2" style="gap: 0.75rem;">
              <small style="color: #475569;">Tip: Jika mengisi Qty Awal di atas 0, pastikan nominal saldo akun stok di menu Saldo Awal juga sesuai.</small>
              <div class="d-flex align-items-center" style="gap: 0.75rem;">
                <label class="mb-0 text-sm">
                  <input type="checkbox" name="aktif" value="1" <?= ( ! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>> Aktif (tampilkan di pilihan Input Transaksi)
                </label>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perlengkapan</button>
                <a href="<?= site_url('Perlengkapan') ?>" class="btn btn-outline-secondary btn-sm">Batal</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white">
          <p class="lumina-form-subtitle">Data pelanggan, pemasok, dan mitra transaksi</p>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Master/simpan_bantu') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <label class="form-control-label text-xs" for="bantu-kode">Kode Bantu <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" name="kode_bantu" id="bantu-kode" class="form-control" required maxlength="30" placeholder="CS-063 / SP-001" value="<?= $item ? html_escape($item->kode_bantu) : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-6 mb-3">
                <label class="form-control-label text-xs" for="bantu-nama">Nama Pihak <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" name="nama" id="bantu-nama" class="form-control" required maxlength="150" value="<?= $item ? html_escape($item->nama) : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <label class="form-control-label text-xs" for="bantu-status">Jenis</label>
                <select name="status" id="bantu-status" class="form-control">
                  <option value="PIUTANG" <?= ($item && $item->status === 'PIUTANG') ? 'selected' : '' ?>>PIUTANG (Pelanggan)</option>
                  <option value="UTANG" <?= ($item && $item->status === 'UTANG') ? 'selected' : '' ?>>UTANG (Pemasok)</option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="bantu-telp">Telepon</label>
                <input type="text" name="telepon" id="bantu-telp" class="form-control" maxlength="30" value="<?= $item ? html_escape((string) $item->telepon) : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="bantu-email">Email</label>
                <input type="email" name="email" id="bantu-email" class="form-control" maxlength="120" value="<?= $item ? html_escape((string) $item->email) : '' ?>">
              </div>
              <div class="col-12 col-sm-12 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="bantu-alamat">Alamat (Opsional)</label>
                <input type="text" name="alamat" id="bantu-alamat" class="form-control" placeholder="Alamat lengkap" value="<?= $item ? html_escape((string) $item->alamat) : '' ?>">
              </div>
            </div>

            <div class="mb-3">
              <label class="mb-0 text-sm">
                <input type="checkbox" name="aktif" value="1" <?= ( ! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>> Aktif (tampilkan di pilihan Input Transaksi)
              </label>
            </div>

            <div class="lumina-form-actions">
              <a href="<?= site_url('KodeBantu') ?>" class="btn btn-outline-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan Pihak</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-0" style="color: #0f172a;"><?= html_escape($title) ?></h2>
          </div>
          <a href="<?= site_url('KodeBantu') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Daftar
          </a>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Master/simpan_bantu') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="bantu-kode">Kode Bantu</label>
                <input type="text" name="kode_bantu" id="bantu-kode" class="form-control form-control-sm" required maxlength="30" placeholder="CS-063 / SP-001" value="<?= $item ? html_escape($item->kode_bantu) : '' ?>">
              </div>
              <div class="col-md-4 col-sm-8 mb-3">
                <label class="form-control-label text-xs" for="bantu-nama">Nama Pihak</label>
                <input type="text" name="nama" id="bantu-nama" class="form-control form-control-sm" required maxlength="150" value="<?= $item ? html_escape($item->nama) : '' ?>">
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="bantu-status">Jenis</label>
                <select name="status" id="bantu-status" class="form-control form-control-sm">
                  <option value="PIUTANG" <?= ($item && $item->status === 'PIUTANG') ? 'selected' : '' ?>>PIUTANG (Pelanggan)</option>
                  <option value="UTANG" <?= ($item && $item->status === 'UTANG') ? 'selected' : '' ?>>UTANG (Pemasok)</option>
                </select>
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="bantu-telp">Telepon</label>
                <input type="text" name="telepon" id="bantu-telp" class="form-control form-control-sm" maxlength="30" value="<?= $item ? html_escape((string) $item->telepon) : '' ?>">
              </div>
              <div class="col-md-2 col-sm-4 mb-3">
                <label class="form-control-label text-xs" for="bantu-email">Email</label>
                <input type="email" name="email" id="bantu-email" class="form-control form-control-sm" maxlength="120" value="<?= $item ? html_escape((string) $item->email) : '' ?>">
              </div>
            </div>

            <div class="form-row align-items-center mt-1">
              <div class="col-md-8 mb-3 mb-md-0">
                <label class="form-control-label text-xs" for="bantu-alamat">Alamat (Opsional)</label>
                <input type="text" name="alamat" id="bantu-alamat" class="form-control form-control-sm" placeholder="Alamat lengkap" value="<?= $item ? html_escape((string) $item->alamat) : '' ?>">
              </div>
              <div class="col-md-4 d-flex align-items-center justify-content-md-end mt-md-3" style="gap: 0.75rem;">
                <label class="mb-0 text-sm">
                  <input type="checkbox" name="aktif" value="1" <?= ( ! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>> Aktif (tampilkan di pilihan Input Transaksi)
                </label>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                <a href="<?= site_url('KodeBantu') ?>" class="btn btn-outline-secondary btn-sm">Batal</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

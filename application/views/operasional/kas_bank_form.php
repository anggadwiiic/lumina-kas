    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-1" style="color: #0f172a;"><?= html_escape($title) ?></h2>
            <p class="text-xs mb-0" style="color: #4/*  */75569;">Hubungkan rekening kas tunai atau bank operasional ke akun terkait pada Kode Akun.</p>
          </div>
          <a href="<?= site_url('KasBank') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Daftar
          </a>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Operasional/simpan_kas_bank') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-md-5 col-sm-12 mb-3">
                <label class="form-control-label text-xs" for="kb-akun">Akun Kas / Bank (dari Kode Akun)</label>
                <select name="akun_id" id="kb-akun" class="form-control form-control-sm" data-searchable="true" required>
                  <option value="">-- Pilih Akun --</option>
                  <?php foreach ($akun_list as $a): ?>
                    <option value="<?= (int) $a['id'] ?>" <?= ($item && (int) $item->akun_id === (int) $a['id']) ? 'selected' : '' ?>>
                      <?= html_escape($a['kode_akun'] . ' - ' . $a['nama_akun']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-3 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="kb-jenis">Jenis</label>
                <select name="jenis" id="kb-jenis" class="form-control form-control-sm" required>
                  <option value="Bank" <?= ( ! $item || $item->jenis === 'Bank') ? 'selected' : '' ?>>Bank</option>
                  <option value="Kas" <?= ($item && $item->jenis === 'Kas') ? 'selected' : '' ?>>Kas</option>
                </select>
              </div>
              <div class="col-md-4 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="kb-ket">Keterangan / No. Rekening</label>
                <input type="text" name="keterangan" id="kb-ket" class="form-control form-control-sm" maxlength="150" placeholder="Contoh: BCA 1234567890" value="<?= $item ? html_escape($item->keterangan) : '' ?>">
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-4 col-sm-6 mb-3">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input" id="kb-default" name="rekening_default" value="1" <?= ($item && (int) $item->rekening_default === 1) ? 'checked' : '' ?>>
                  <label class="custom-control-label text-sm" for="kb-default">Jadikan rekening default</label>
                </div>
              </div>
              <div class="col-md-4 col-sm-6 mb-3">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input" id="kb-aktif" name="aktif" value="1" <?= ( ! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>>
                  <label class="custom-control-label text-sm" for="kb-aktif">Rekening aktif</label>
                </div>
              </div>
            </div>

            <div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
              <button type="submit" class="btn btn-sm btn-primary">Simpan Rekening</button>
              <a href="<?= site_url('KasBank') ?>" class="btn btn-sm btn-outline-secondary">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2">
          <h2 class="h4 mb-1" style="color: #0f172a;">Kebijakan Akuntansi Perusahaan</h2>
          <p class="text-sm mb-0" style="color: #475569;">Mengubah parameter ini akan memengaruhi batas kapitalisasi aset, peringatan jatuh tempo, dan stok minimum default.</p>
        </div>
        <div class="card-body">
          <?php if ($p): ?>
            <form method="post" action="<?= site_url('Sistem/simpan_pengaturan') ?>" class="lumina-submit-lock">
              <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
              <div class="form-row">
                <div class="col-md-6 mb-3">
                  <label class="form-control-label text-xs" for="set-nama">Nama Perusahaan</label>
                  <input type="text" name="nama_perusahaan" id="set-nama" class="form-control form-control-sm" value="<?= html_escape($p->nama_perusahaan) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-control-label text-xs" for="set-sub">Subjudul</label>
                  <input type="text" name="subjudul_perusahaan" id="set-sub" class="form-control form-control-sm" value="<?= html_escape((string) $p->subjudul_perusahaan) ?>">
                </div>
              </div>
              <div class="form-row">
                <div class="col-md-3 col-sm-6 mb-3">
                  <label class="form-control-label text-xs" for="set-tgl">Tanggal Awal Pembukuan</label>
                  <input type="date" name="tgl_awal_pembukuan" id="set-tgl" class="form-control form-control-sm" value="<?= html_escape($p->tgl_awal_pembukuan) ?>" required>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                  <label class="form-control-label text-xs" for="set-kap">Batas Kapitalisasi Aset (Rp)</label>
                  <input type="text" inputmode="numeric" name="batas_kapitalisasi" id="set-kap" class="form-control form-control-sm text-right lumina-rupiah" value="<?= (float) $p->batas_kapitalisasi ?>" required>
                </div>
                <div class="col-md-2 col-sm-4 mb-3">
                  <label class="form-control-label text-xs" for="set-tempo">Peringatan Tempo (Hari)</label>
                  <input type="number" min="1" name="hari_peringatan_jatuh_tempo" id="set-tempo" class="form-control form-control-sm" value="<?= (int) $p->hari_peringatan_jatuh_tempo ?>" required>
                </div>
                <div class="col-md-2 col-sm-4 mb-3">
                  <label class="form-control-label text-xs" for="set-stok">Stok Min. Default</label>
                  <input type="number" step="1" min="0" name="stok_minimum_default" id="set-stok" class="form-control form-control-sm" value="<?= (float) $p->stok_minimum_default ?>" required>
                </div>
                <div class="col-md-2 col-sm-4 mb-3">
                  <label class="form-control-label text-xs" for="set-umur">Umur Aset (Thn)</label>
                  <input type="number" min="1" name="umur_manfaat_default" id="set-umur" class="form-control form-control-sm" value="<?= (int) $p->umur_manfaat_default ?>" required>
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center flex-wrap">
                <small style="color: #475569;">
                  Metode penyusutan: <strong><?= html_escape($p->metode_penyusutan) ?></strong> |
                  Diposting sampai: <strong><?= $p->penyusutan_diposting_sampai ? date('d/m/Y', strtotime($p->penyusutan_diposting_sampai)) : '-' ?></strong>
                </small>
                <?php if (rbac_can('pengaturan', 'ubah')): ?>
                  <button type="submit" class="btn btn-primary btn-sm mt-2 mt-sm-0">Simpan Pengaturan</button>
                <?php endif; ?>
              </div>
            </form>
          <?php endif; ?>
        </div>
      </div>

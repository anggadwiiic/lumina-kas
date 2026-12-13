<?php
$nama_bulan = array(
	1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
	5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
	9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
);
$def_tahun = $item ? (int) $item->tahun : (int) date('Y', strtotime($periode['tgl_lap']));
$def_bulan = $item ? (int) $item->bulan : (int) date('n', strtotime($periode['tgl_lap']));
?>
    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white">
          <p class="lumina-form-subtitle">Target anggaran bulanan per akun dan proyek</p>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Laporan/simpan_anggaran') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-2 mb-3">
                <label class="form-control-label text-xs" for="ang-tahun">Tahun <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="number" name="tahun" id="ang-tahun" class="form-control" required min="2000" max="2100" value="<?= $def_tahun ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-2 mb-3">
                <label class="form-control-label text-xs" for="ang-bulan">Bulan <span class="text-danger" aria-hidden="true">*</span></label>
                <select name="bulan" id="ang-bulan" class="form-control" required>
                  <?php foreach ($nama_bulan as $num => $label): ?>
                    <option value="<?= $num ?>" <?= $num === $def_bulan ? 'selected' : '' ?>><?= html_escape($label) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="ang-akun">Akun Pendapatan / Beban <span class="text-danger" aria-hidden="true">*</span></label>
                <select name="akun_id" id="ang-akun" class="form-control" required>
                  <option value="">-- Pilih Akun --</option>
                  <?php foreach ($akun_list as $a): ?>
                    <option value="<?= (int) $a['id'] ?>" <?= ($item && (int) $item->akun_id === (int) $a['id']) ? 'selected' : '' ?>>
                      <?= html_escape($a['kode_akun'] . ' - ' . $a['nama_akun']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="ang-proyek">Proyek / Kegiatan <span class="text-danger" aria-hidden="true">*</span></label>
                <select name="proyek_id" id="ang-proyek" class="form-control" required>
                  <?php foreach ($proyek_list as $p): ?>
                    <?php
                      $selected = $item
                        ? ((int) $item->proyek_id === (int) $p['id'])
                        : ((int) $p['proyek_umum_default'] === 1);
                    ?>
                    <option value="<?= (int) $p['id'] ?>" <?= $selected ? 'selected' : '' ?>>
                      <?= html_escape($p['nama_proyek']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="ang-nilai">Nilai Anggaran (Rp) <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" inputmode="numeric" name="nilai_anggaran" id="ang-nilai" class="form-control text-right lumina-rupiah" required placeholder="0" value="<?= $item ? (float) $item->nilai_anggaran : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-8 mb-3">
                <label class="form-control-label text-xs" for="ang-ket">Keterangan (Opsional)</label>
                <input type="text" name="keterangan" id="ang-ket" class="form-control" maxlength="255" placeholder="Catatan rencana anggaran" value="<?= $item ? html_escape((string) $item->keterangan) : '' ?>">
              </div>
            </div>

            <div class="lumina-form-actions">
              <a href="<?= site_url('Anggaran') ?>" class="btn btn-outline-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan Anggaran</button>
            </div>
          </form>
        </div>
      </div>
    </div>

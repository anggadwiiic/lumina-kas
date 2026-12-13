<?php
$nama_bulan = array(
	1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
	5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
	9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
);
?>
    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <div class="card mb-4">
        <?php $this->load->view('laporan/_header', array(
          'title'      => $title,
          'subtitle'   => 'Perbandingan rencana anggaran terhadap realisasi jurnal umum per bulan, akun, dan proyek.',
          'pengaturan' => $pengaturan,
          'periode'    => $periode,
          'modul_kode' => 'anggaran',
        )); ?>
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-end justify-content-between mb-4 no-print" style="gap: 0.75rem;">
            <form method="get" action="<?= site_url('Anggaran') ?>" class="form-row align-items-end flex-grow-1">
              <div class="col-sm-4 col-md-3 mb-2 mb-sm-0">
                <label class="form-control-label text-xs mb-1" for="filter-tahun">Filter Tahun</label>
                <input type="number" name="tahun" id="filter-tahun" class="form-control form-control-sm" min="2000" max="2100" value="<?= $tahun_filter > 0 ? $tahun_filter : '' ?>" placeholder="Semua tahun">
              </div>
              <div class="col-sm-4 col-md-3 mb-2 mb-sm-0">
                <label class="form-control-label text-xs mb-1" for="filter-bulan">Filter Bulan</label>
                <select name="bulan" id="filter-bulan" class="form-control form-control-sm">
                  <option value="">Semua Bulan</option>
                  <?php foreach ($nama_bulan as $num => $label): ?>
                    <option value="<?= $num ?>" <?= $bulan_filter === $num ? 'selected' : '' ?>><?= html_escape($label) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-sm-4 col-md-4 d-flex" style="gap: 0.5rem;">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
                <a href="<?= site_url('Anggaran') ?>" class="btn btn-outline-secondary btn-sm">Semua</a>
              </div>
            </form>
            <?php if (rbac_can('anggaran', 'tambah')): ?>
              <a href="<?= site_url('Laporan/anggaran_form') ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah Anggaran
              </a>
            <?php endif; ?>
          </div>

          <?php if (empty($rows)): ?>
            <div class="text-center py-4" style="color: #475569;">
              <p class="mb-1">Belum ada data anggaran pada filter ini.</p>
              <small>Klik Tambah Anggaran untuk membuat target anggaran baru atau ubah filter bulan/tahun.</small>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-items-center">
                <thead class="thead-light">
                  <tr>
                    <th>Periode</th>
                    <th>Akun</th>
                    <th>Proyek</th>
                    <th class="text-right">Anggaran</th>
                    <th class="text-right">Realisasi</th>
                    <th class="text-right">Selisih</th>
                    <th class="text-right">Capaian</th>
                    <th>Status</th>
                    <?php if (rbac_can('anggaran', 'ubah') || rbac_can('anggaran', 'hapus')): ?>
                      <th class="no-print">Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rows as $r): ?>
                    <?php $bln_nama = isset($nama_bulan[(int) $r['bulan']]) ? $nama_bulan[(int) $r['bulan']] : (string) $r['bulan']; ?>
                    <tr>
                      <td><?= html_escape($bln_nama . ' ' . $r['tahun']) ?></td>
                      <td>
                        <strong><?= html_escape($r['kode_akun'] . ' - ' . $r['nama_akun']) ?></strong>
                        <?php if ( ! empty($r['keterangan'])): ?>
                          <br><small style="color: #64748b;"><?= html_escape($r['keterangan']) ?></small>
                        <?php endif; ?>
                      </td>
                      <td><?= html_escape($r['nama_proyek']) ?></td>
                      <td class="text-right">Rp <?= number_format((float) $r['nilai_anggaran'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format((float) $r['realisasi'], 0, ',', '.') ?></td>
                      <td class="text-right font-weight-bold <?= $r['selisih'] >= 0 ? 'text-success' : 'text-danger' ?>">
                        Rp <?= number_format((float) $r['selisih'], 0, ',', '.') ?>
                      </td>
                      <td class="text-right"><?= number_format((float) $r['persen'], 1, ',', '.') ?>%</td>
                      <td><span class="badge <?= html_escape($r['badge_class']) ?>"><?= html_escape($r['status_label']) ?></span></td>
                      <?php if (rbac_can('anggaran', 'ubah') || rbac_can('anggaran', 'hapus')): ?>
                        <td class="no-print">
                          <div class="d-flex flex-wrap" style="gap: 0.35rem;">
                            <?php if (rbac_can('anggaran', 'ubah')): ?>
                              <a href="<?= site_url('Laporan/anggaran_form/' . (int) $r['id']) ?>"
                                class="btn btn-sm btn-outline-primary"
                                title="Ubah"
                                aria-label="Ubah anggaran">
                                <i class="fas fa-edit" aria-hidden="true"></i>
                              </a>
                            <?php endif; ?>
                            <?php if (rbac_can('anggaran', 'hapus')): ?>
                              <form method="post" action="<?= site_url('Laporan/hapus_anggaran') ?>" class="d-inline"
                                    data-confirm-variant="danger"
                                    data-confirm-title="Hapus baris anggaran ini?"
                                    data-confirm-message="Data anggaran yang dihapus tidak dapat dikembalikan."
                                    data-cancel-text="Batal"
                                    data-confirm-text="Ya, Hapus"
                                    data-loading-text="Menghapus...">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <button type="submit"
                                  class="btn btn-sm btn-outline-danger"
                                  title="Hapus"
                                  aria-label="Hapus anggaran">
                                  <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                </button>
                              </form>
                            <?php endif; ?>
                          </div>
                        </td>
                      <?php endif; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

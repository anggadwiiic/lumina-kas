<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header bg-white pb-2">
          <div class="row align-items-center">
            <div class="col-md-7">
              <h2 class="h4 mb-1" style="color: #0f172a;"><?= html_escape($title) ?></h2>
              <p class="text-sm mb-0" style="color: #475569;"><?= html_escape($subtitle) ?></p>
            </div>
            <div class="col-md-5 text-md-right mt-2 mt-md-0 d-flex flex-wrap align-items-center justify-content-md-end" style="gap: 0.5rem;">
              <?php if (! empty($periode)): ?>
                <span class="badge badge-primary px-3 py-2">
                  Periode: <?= date('d/m/Y', strtotime($periode['tgl_mulai'])) ?> &ndash; <?= date('d/m/Y', strtotime($periode['tgl_lap'])) ?>
                </span>
              <?php endif; ?>
              <?php if (! empty($modul_kode) && rbac_can($modul_kode, 'print')): ?>
                <button type="button" class="btn btn-sm btn-outline-primary no-print" onclick="window.print()">
                  <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
                </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="card-body pt-2">
          <?php $this->load->view('partials/year_chips', array('year_filter' => $year_filter, 'base_url' => site_url('Jurnal'))); ?>
          <?php if (empty($month_groups)): ?>
            <div class="text-center py-4 text-muted">
              <p class="mb-0">Belum ada data jurnal untuk ditampilkan.</p>
            </div>
          <?php else: ?>
            <div class="lumina-month-accordion" id="jurnal-month-accordion">
              <?php foreach ($month_groups as $idx => $mg): ?>
                <?php
                  $is_first = ($idx === 0);
                  $collapse_id = 'jurnal-month-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $mg['ym']);
                ?>
                <div class="lumina-month-card">
                  <button type="button"
                    class="lumina-month-btn"
                    data-toggle="collapse"
                    data-target="#<?= html_escape($collapse_id) ?>"
                    aria-expanded="<?= $is_first ? 'true' : 'false' ?>"
                    aria-controls="<?= html_escape($collapse_id) ?>">
                    <span class="lumina-month-title">
                      <i class="fas fa-chevron-right lumina-month-chevron" aria-hidden="true"></i>
                      <span><?= html_escape($mg['label']) ?></span>
                    </span>
                    <span class="lumina-month-meta">
                      <span class="lumina-month-pill"><?= count($mg['rows']) ?> baris</span>
                      <span class="lumina-month-pill">Debet: Rp <?= number_format((float) $mg['total_debet'], 0, ',', '.') ?></span>
                      <span class="lumina-month-pill">Kredit: Rp <?= number_format((float) $mg['total_kredit'], 0, ',', '.') ?></span>
                    </span>
                  </button>
                  <div id="<?= html_escape($collapse_id) ?>" class="collapse <?= $is_first ? 'show' : '' ?>">
                    <div class="lumina-month-body">
                      <div class="table-responsive">
                        <table class="table table-hover align-items-center table-flush">
                          <thead class="thead-light">
                            <tr>
                              <th scope="col">No. Jurnal</th>
                              <th scope="col">Tanggal</th>
                              <th scope="col">Tipe</th>
                              <th scope="col">Kode Akun</th>
                              <th scope="col">Nama Akun</th>
                              <th scope="col">Pihak</th>
                              <th scope="col" class="text-right">Debet</th>
                              <th scope="col" class="text-right">Kredit</th>
                              <th scope="col">Keterangan</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php foreach ($mg['rows'] as $row): ?>
                              <?php
                                $tipe = (string) (isset($row['jenis_jurnal']) ? $row['jenis_jurnal'] : '-');
                                $badge_cls = 'badge-secondary';
                                if ($tipe === 'OK') {
                                  $badge_cls = 'badge-success';
                                } elseif ($tipe === 'ADJ') {
                                  $badge_cls = 'badge-warning';
                                } elseif ($tipe === 'COR') {
                                  $badge_cls = 'badge-danger';
                                }
                              ?>
                              <tr>
                                <td><?= html_escape(isset($row['no_jurnal']) ? $row['no_jurnal'] : '-') ?></td>
                                <td><?= ! empty($row['tanggal']) ? date('d/m/Y', strtotime($row['tanggal'])) : '-' ?></td>
                                <td><span class="badge <?= $badge_cls ?>"><?= html_escape($tipe) ?></span></td>
                                <td><?= html_escape(isset($row['kode_akun']) ? $row['kode_akun'] : '-') ?></td>
                                <td><?= html_escape(isset($row['nama_akun']) ? $row['nama_akun'] : '-') ?></td>
                                <td><?= html_escape(isset($row['nama_pihak']) ? $row['nama_pihak'] : '-') ?></td>
                                <td class="text-right">Rp <?= number_format((float) $row['debet'], 0, ',', '.') ?></td>
                                <td class="text-right">Rp <?= number_format((float) $row['kredit'], 0, ',', '.') ?></td>
                                <td><?= html_escape(isset($row['keterangan']) ? $row['keterangan'] : '-') ?></td>
                              </tr>
                            <?php endforeach; ?>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

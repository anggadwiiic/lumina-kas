    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header bg-white pb-2">
              <div class="row align-items-center">
                <div class="col-md-7">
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
              <?php if (! empty($notice)): ?>
                <?php
                  $nv = isset($notice_variant) ? $notice_variant : 'info';
                  $alert_cls = 'alert-' . $nv;
                  $alert_icon = ($nv === 'danger' || $nv === 'warning') ? 'fas fa-exclamation-triangle' : 'fas fa-info-circle';
                ?>
                <div class="alert <?= html_escape($alert_cls) ?> mb-3 d-flex align-items-center" role="alert" style="gap: 0.6rem;">
                  <i class="<?= $alert_icon ?>" aria-hidden="true"></i>
                  <span><?= html_escape($notice) ?></span>
                </div>
              <?php endif; ?>

              <?php if (empty($rows)): ?>
                <div class="text-center py-4 text-muted">
                  <p class="mb-0"><?= html_escape($empty_text) ?></p>
                </div>
              <?php else: ?>
                <div class="table-responsive">
                  <table class="table table-hover align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <?php foreach ($columns as $col): ?>
                          <th scope="col" class="<?= isset($col['align']) && $col['align'] === 'right' ? 'text-right' : '' ?>">
                            <?= html_escape($col['label']) ?>
                          </th>
                        <?php endforeach; ?>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($rows as $row): ?>
                        <tr>
                          <?php foreach ($columns as $col): ?>
                            <?php
                            $key = $col['key'];
                            $val = isset($row[$key]) ? $row[$key] : '-';
                            $type = isset($col['type']) ? $col['type'] : 'text';
                            $align_class = (isset($col['align']) && $col['align'] === 'right') ? 'text-right' : '';
                            ?>
                            <td class="<?= $align_class ?>">
                              <?php if ($type === 'currency'): ?>
                                <?= 'Rp ' . number_format((float) $val, 0, ',', '.') ?>
                              <?php elseif ($type === 'number'): ?>
                                <?= number_format((float) $val, 0, ',', '.') ?>
                              <?php elseif ($type === 'date'): ?>
                                <?= ($val && $val !== '-') ? date('d/m/Y', strtotime($val)) : '-' ?>
                              <?php elseif ($type === 'badge'): ?>
                                <?php
                                $ok_values = array('OK', 'Aktif', 'LUNAS', 'Diposting', 'SEIMBANG', 'Selesai');
                                $warn_values = array('SEBAGIAN', 'Belum', 'ADJ', 'Jatuh Tempo Hari Ini');
                                $val_str = (string) $val;
                                $badge_cls = 'badge-secondary';
                                if (in_array($val_str, $ok_values, TRUE)) {
                                  $badge_cls = 'badge-success';
                                } elseif (in_array($val_str, $warn_values, TRUE) || strpos($val_str, 'H-') === 0) {
                                  $badge_cls = 'badge-warning';
                                } elseif (in_array($val_str, array('DIBATALKAN', 'BELUM LUNAS', 'Tidak Digunakan', 'Nonaktif', 'COR'), TRUE) || strpos($val_str, 'Lewat ') === 0) {
                                  $badge_cls = 'badge-danger';
                                }
                                ?>
                                <span class="badge <?= $badge_cls ?>"><?= html_escape((string) $val) ?></span>
                              <?php else: ?>
                                <?= html_escape((string) $val) ?>
                              <?php endif; ?>
                            </td>
                          <?php endforeach; ?>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
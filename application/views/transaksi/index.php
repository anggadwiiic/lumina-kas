    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>
      <div id="trx-list-alert" class="alert d-none mb-3" role="alert" aria-live="polite"></div>

      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
              <div>
                <h2 class="h3 mb-1" style="color: #0f172a;">Riwayat Transaksi</h2>
                <p class="text-sm mb-0" style="color: #475569;">Daftar seluruh transaksi yang tercatat di LUMINA.</p>
              </div>
              <div class="d-flex flex-wrap align-items-center no-print" style="gap: 0.5rem;">
                <?php if (rbac_can('input_transaksi', 'tambah')): ?>
                  <a href="<?= site_url('Transaksi/tambah') ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah Transaksi
                  </a>
                <?php endif; ?>
                <?php if (rbac_can('input_transaksi', 'print')): ?>
                  <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                    <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
                  </button>
                <?php endif; ?>
              </div>
            </div>
            <div class="card-body">
              <!-- style table -->
              <!-- <style>
                .lumina-trx-table td {
                  vertical-align: top;
                  white-space: normal;
                }

                .lumina-trx-sub {
                  font-size: 0.75rem;
                  color: #475569;
                  margin-top: 0.15rem;
                }

                @media (max-width: 767.98px) {
                  .lumina-trx-table thead {
                    display: none;
                  }

                  .lumina-trx-table,
                  .lumina-trx-table tbody,
                  .lumina-trx-table tr,
                  .lumina-trx-table td {
                    display: block;
                    width: 100%;
                  }

                  .lumina-trx-table tbody tr {
                    border: 1px solid #e2e8f0;
                    border-radius: 0.5rem;
                    margin-bottom: 0.75rem;
                    padding: 0.5rem 0.75rem;
                    background-color: #ffffff;
                  }

                  .lumina-trx-table tbody td {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    gap: 0.75rem;
                    padding: 0.45rem 0;
                    border-top: 1px solid #f1f5f9;
                    text-align: right !important;
                  }

                  .lumina-trx-table tbody td:first-child {
                    border-top: none;
                  }

                  .lumina-trx-table tbody td::before {
                    content: attr(data-label);
                    font-size: 0.75rem;
                    font-weight: 600;
                    color: #475569;
                    text-align: left;
                    flex-shrink: 0;
                  }

                  .lumina-trx-table .btn-batal-trx {
                    min-height: 40px;
                    padding: 0.45rem 0.9rem;
                  }
                }
              </style> -->
              <?php $this->load->view('partials/year_chips', array('year_filter' => $year_filter, 'base_url' => site_url('Transaksi'))); ?>
              <?php if (empty($month_groups)): ?>
                <div class="text-center py-4" style="color: #475569;">
                  <p class="mb-0">Belum ada transaksi yang dicatat. Klik Tambah Transaksi untuk mencatat transaksi pertama.</p>
                </div>
              <?php else: ?>
                <div class="lumina-month-accordion" id="trx-month-accordion">
                  <?php foreach ($month_groups as $idx => $mg): ?>
                    <?php
                    $is_first = ($idx === 0);
                    $collapse_id = 'trx-month-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $mg['ym']);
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
                          <span class="lumina-month-pill"><?= count($mg['rows']) ?> transaksi</span>
                          <span class="lumina-month-pill">Total aktif: Rp <?= number_format((float) $mg['total_nominal'], 0, ',', '.') ?></span>
                        </span>
                      </button>
                      <div id="<?= html_escape($collapse_id) ?>" class="collapse <?= $is_first ? 'show' : '' ?>">
                        <div class="lumina-month-body">
                          <div class="table-responsive">
                            <table class="table table-hover align-items-center lumina-trx-table">
                              <thead class="thead-light">
                                <tr>
                                  <th>Tanggal</th>
                                  <th>Transaksi &amp; Proyek</th>
                                  <th>Keterangan</th>
                                  <th>Kas/Bank</th>
                                  <th>Jurnal (D / K)</th>
                                  <th class="text-right">Nominal</th>
                                  <th>Status</th>
                                  <?php if (rbac_can('input_transaksi', 'tambah')): ?>
                                    <th class="no-print">Aksi</th>
                                  <?php endif; ?>
                                </tr>
                              </thead>
                              <tbody>
                                <?php foreach ($mg['rows'] as $r): ?>
                                  <tr>
                                    <td data-label="Tanggal">
                                      <?= date('d/m/Y', strtotime($r['tanggal'])) ?>
                                      <div class="lumina-trx-sub">
                                        <?= html_escape($r['id_transaksi']) ?><?= $r['no_bukti'] ? ' · ' . html_escape($r['no_bukti']) : '' ?>
                                      </div>
                                    </td>
                                    <td data-label="Transaksi &amp; Proyek">
                                      <div class="font-weight-bold" style="color: #0f172a;"><?= html_escape($r['nama_jenis']) ?></div>
                                      <div class="lumina-trx-sub"><?= html_escape($r['nama_proyek'] ? $r['nama_proyek'] : 'Umum / Tanpa Proyek') ?></div>
                                    </td>
                                    <td data-label="Keterangan"><?= html_escape($r['keterangan']) ?></td>
                                    <td data-label="Kas/Bank"><?= html_escape($r['kas_bank']) ?></td>
                                    <td data-label="Jurnal (D / K)">
                                      <span class="badge badge-secondary"><?= html_escape($r['kode_jurnal']) ?></span>
                                      <?php if (! empty($r['badge_utang_piutang'])): ?>
                                        <span class="badge <?= strpos($r['badge_utang_piutang'], 'Utang') !== FALSE ? 'badge-warning' : 'badge-info' ?>">
                                          <?= html_escape($r['badge_utang_piutang']) ?>
                                        </span>
                                      <?php endif; ?>
                                      <div class="lumina-trx-sub"><?= html_escape($r['ringkasan_jurnal']) ?></div>
                                    </td>
                                    <td data-label="Nominal" class="text-right font-weight-bold">Rp <?= number_format((float) $r['nominal_dicatat'], 0, ',', '.') ?></td>
                                    <td data-label="Status">
                                      <span class="badge <?= $r['status'] === 'OK' ? 'badge-success' : 'badge-danger' ?>">
                                        <?= html_escape($r['status']) ?>
                                      </span>
                                    </td>
                                    <?php if (rbac_can('input_transaksi', 'tambah')): ?>
                                      <td data-label="Aksi" class="no-print">
                                        <?php if ($r['status'] === 'OK' && $r['kode_jurnal'] !== 'COR'): ?>
                                          <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-batal-trx"
                                            data-trx-id="<?= (int) $r['id'] ?>"
                                            data-trx-kode="<?= html_escape($r['id_transaksi']) ?>"
                                            data-trx-ket="<?= html_escape($r['keterangan']) ?>">
                                            Batalkan
                                          </button>
                                        <?php else: ?>
                                          <span class="text-muted text-xs">-</span>
                                        <?php endif; ?>
                                      </td>
                                    <?php endif; ?>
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

      <script>
        window.addEventListener('DOMContentLoaded', function() {
          var alertBox = document.getElementById('trx-list-alert');
          var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
          var csrfHash = '<?= $this->security->get_csrf_hash() ?>';

          document.querySelectorAll('.btn-batal-trx').forEach(function(btn) {
            btn.addEventListener('click', function() {
              var trxId = btn.dataset.trxId;
              var trxKode = btn.dataset.trxKode;
              var trxKet = btn.dataset.trxKet || '';

              window.LuminaConfirm.open({
                variant: 'danger',
                title: 'Batalkan transaksi ' + trxKode + '?',
                message: 'Sistem akan membuat jurnal pembalik otomatis untuk "' + trxKet + '" dan statusnya berubah menjadi DIBATALKAN.',
                cancelText: 'Kembali',
                confirmText: 'Ya, Batalkan',
                onConfirm: function() {
                  btn.disabled = true;
                  btn.textContent = 'Memproses...';

                  var body = new URLSearchParams();
                  body.append(csrfName, csrfHash);
                  body.append('trx_id', trxId);

                  fetch('<?= site_url('Transaksi/batalkan') ?>', {
                      method: 'POST',
                      headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                      },
                      body: body
                    })
                    .then(function(r) {
                      return r.json();
                    })
                    .then(function(res) {
                      if (res.ok) {
                        window.location.reload();
                      } else {
                        alertBox.className = 'alert alert-danger mb-3';
                        alertBox.textContent = (res.errors || ['Gagal membatalkan transaksi.']).join(' | ');
                        btn.disabled = false;
                        btn.textContent = 'Batalkan';
                      }
                    })
                    .catch(function() {
                      alertBox.className = 'alert alert-danger mb-3';
                      alertBox.textContent = 'Terjadi kesalahan saat menghubungi server.';
                      btn.disabled = false;
                      btn.textContent = 'Batalkan';
                    });
                }
              });
            });
          });
        });
      </script>
    </div>
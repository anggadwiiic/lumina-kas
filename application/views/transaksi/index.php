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
              <div class="table-responsive">
                <table class="table table-hover align-items-center">
                  <thead class="thead-light">
                    <tr>
                      <th>ID</th>
                      <th>Tanggal</th>
                      <th>Jenis Transaksi</th>
                      <th>Bukti</th>
                      <th>Keterangan</th>
                      <th>Kas/Bank</th>
                      <th>Kode Jurnal</th>
                      <th>Ringkasan Jurnal (D / K)</th>
                      <th class="text-right">Nominal</th>
                      <th>Status</th>
                      <?php if (rbac_can('input_transaksi', 'tambah')): ?>
                        <th class="no-print">Aksi</th>
                      <?php endif; ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (empty($rows)): ?>
                      <tr>
                        <td colspan="<?= rbac_can('input_transaksi', 'tambah') ? 11 : 10 ?>" class="text-center py-4" style="color: #475569;">
                          Belum ada transaksi yang dicatat. Klik Tambah Transaksi untuk mencatat transaksi pertama.
                        </td>
                      </tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $r): ?>
                      <tr>
                        <td><?= html_escape($r['id_transaksi']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
                        <td><?= html_escape($r['nama_jenis']) ?></td>
                        <td><?= html_escape($r['no_bukti'] ? $r['no_bukti'] : '-') ?></td>
                        <td><?= html_escape($r['keterangan']) ?></td>
                        <td><?= html_escape($r['kas_bank']) ?></td>
                        <td><span class="badge badge-secondary"><?= html_escape($r['kode_jurnal']) ?></span></td>
                        <td class="text-xs"><?= html_escape($r['ringkasan_jurnal']) ?></td>
                        <td class="text-right">Rp <?= number_format((float) $r['nominal_dicatat'], 0, ',', '.') ?></td>
                        <td>
                          <span class="badge <?= $r['status'] === 'OK' ? 'badge-success' : 'badge-danger' ?>">
                            <?= html_escape($r['status']) ?>
                          </span>
                        </td>
                        <?php if (rbac_can('input_transaksi', 'tambah')): ?>
                          <td class="no-print">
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
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: body
                  })
                    .then(function(r) { return r.json(); })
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

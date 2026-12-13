    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-1" style="color: #0f172a;">Kas &amp; Bank</h2>
            <p class="text-sm mb-0" style="color: #475569;">Daftar akun kas tunai dan rekening bank operasional yang terhubung ke Kode Akun.</p>
          </div>
          <div class="d-flex flex-wrap align-items-center no-print" style="gap: 0.5rem;">
            <span class="badge badge-primary px-3 py-2">
              Periode: <?= date('d/m/Y', strtotime($periode['tgl_mulai'])) ?> &ndash; <?= date('d/m/Y', strtotime($periode['tgl_lap'])) ?>
            </span>
            <?php if (rbac_can('kas_bank', 'tambah')): ?>
              <a href="<?= site_url('Operasional/kas_bank_form') ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah Rekening
              </a>
            <?php endif; ?>
            <?php if (rbac_can('kas_bank', 'print')): ?>
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
              </button>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-body">
          <?php if (empty($rows)): ?>
            <div class="text-center py-4" style="color: #475569;">
              <p class="mb-0">Belum ada rekening kas/bank terdaftar. Klik Tambah Rekening untuk menambahkan data.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-items-center">
                <thead class="thead-light">
                  <tr>
                    <th>Jenis</th>
                    <th>Kode Akun</th>
                    <th>Nama Rekening</th>
                    <th>Keterangan</th>
                    <th>Default</th>
                    <th>Status</th>
                    <?php if (rbac_can('kas_bank', 'ubah') || rbac_can('kas_bank', 'hapus')): ?>
                      <th class="no-print">Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rows as $r): ?>
                    <tr>
                      <td><?= html_escape($r['jenis']) ?></td>
                      <td><?= html_escape($r['kode_akun']) ?></td>
                      <td class="font-weight-bold"><?= html_escape($r['nama_akun']) ?></td>
                      <td><?= html_escape($r['keterangan'] ? $r['keterangan'] : '-') ?></td>
                      <td><?= (int) $r['rekening_default'] === 1 ? 'Ya' : 'Tidak' ?></td>
                      <td>
                        <span class="badge <?= (int) $r['aktif'] === 1 ? 'badge-success' : 'badge-secondary' ?>">
                          <?= (int) $r['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                      </td>
                      <?php if (rbac_can('kas_bank', 'ubah') || rbac_can('kas_bank', 'hapus')): ?>
                        <td class="no-print">
                          <?php if (rbac_can('kas_bank', 'ubah')): ?>
                            <a href="<?= site_url('Operasional/kas_bank_form/' . (int) $r['id']) ?>"
                               class="btn btn-sm btn-outline-primary"
                               title="Ubah"
                               aria-label="Ubah <?= html_escape($r['kode_akun']) ?>">
                              <i class="fas fa-edit" aria-hidden="true"></i>
                            </a>
                          <?php endif; ?>
                          <?php if (rbac_can('kas_bank', 'hapus')): ?>
                            <form method="post" action="<?= site_url('Operasional/hapus_kas_bank/' . (int) $r['id']) ?>" class="d-inline lumina-hapus-kb-form">
                              <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                              <button type="button"
                                      class="btn btn-sm btn-outline-danger btn-hapus-kb"
                                      title="Hapus"
                                      aria-label="Hapus <?= html_escape($r['kode_akun']) ?>"
                                      data-nama="<?= html_escape($r['kode_akun'] . ' - ' . $r['nama_akun']) ?>">
                                <i class="fas fa-trash-alt" aria-hidden="true"></i>
                              </button>
                            </form>
                          <?php endif; ?>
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

      <script>
        window.addEventListener('DOMContentLoaded', function() {
          document.querySelectorAll('.btn-hapus-kb').forEach(function(btn) {
            btn.addEventListener('click', function() {
              var form = btn.closest('form');
              var nama = btn.dataset.nama || 'rekening ini';
              window.LuminaConfirm.open({
                variant: 'danger',
                title: 'Hapus rekening "' + nama + '"?',
                message: 'Rekening hanya dapat dihapus jika belum pernah digunakan pada transaksi dan bukan rekening default.',
                cancelText: 'Batal',
                confirmText: 'Ya, Hapus',
                onConfirm: function() {
                  form.submit();
                }
              });
            });
          });
        });
      </script>
    </div>

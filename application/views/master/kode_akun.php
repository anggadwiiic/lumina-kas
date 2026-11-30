    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-0" style="color: #0f172a;">Daftar Kode Akun</h2>
          </div>
          <div class="d-flex flex-wrap align-items-center no-print" style="gap: 0.5rem;">
            <?php if (rbac_can('kode_akun', 'tambah')): ?>
              <a href="<?= site_url('Master/kode_akun_form') ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah Kode Akun
              </a>
            <?php endif; ?>
            <?php if (rbac_can('kode_akun', 'print')): ?>
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
              </button>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-body">
          <?php if (empty($rows)): ?>
            <div class="text-center py-4" style="color: #475569;">
              <p class="mb-0">Belum ada data kode akun.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-items-center">
                <thead class="thead-light">
                  <tr>
                    <th>Kode</th>
                    <th>Nama Akun</th>
                    <th>Pos Saldo</th>
                    <th>Pos Laporan</th>
                    <th>Grup</th>
                    <th class="text-right">Saldo Awal (D / K)</th>
                    <th>Status</th>
                    <?php if (rbac_can('kode_akun', 'ubah') || rbac_can('kode_akun', 'hapus')): ?>
                      <th class="no-print">Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rows as $r): ?>
                    <tr>
                      <td><?= html_escape($r['kode_akun']) ?></td>
                      <td><?= html_escape($r['nama_akun']) ?></td>
                      <td><?= html_escape($r['pos_saldo']) ?></td>
                      <td><?= html_escape($r['pos_laporan']) ?></td>
                      <td><?= html_escape($r['grup']) ?></td>
                      <td class="text-right text-xs">
                        <?php if ((float) $r['saldo_debet'] > 0 || (float) $r['saldo_kredit'] > 0): ?>
                          D: Rp <?= number_format((float) $r['saldo_debet'], 0, ',', '.') ?><br>
                          K: Rp <?= number_format((float) $r['saldo_kredit'], 0, ',', '.') ?>
                        <?php else: ?>
                          <span style="color: #64748b;">Rp 0</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <span class="badge <?= (int) $r['aktif'] === 1 ? 'badge-success' : 'badge-danger' ?>">
                          <?= (int) $r['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                      </td>
                      <?php if (rbac_can('kode_akun', 'ubah') || rbac_can('kode_akun', 'hapus')): ?>
                        <td class="no-print">
                          <div class="d-inline-flex align-items-center" style="gap: 0.35rem;">
                            <?php if (rbac_can('kode_akun', 'ubah')): ?>
                              <a href="<?= site_url('Master/kode_akun_form/' . (int) $r['id']) ?>" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <?php endif; ?>
                            <?php if (rbac_can('kode_akun', 'hapus')): ?>
                              <form method="post"
                                action="<?= site_url('Master/hapus_akun/' . (int) $r['id']) ?>"
                                class="d-inline lumina-submit-lock"
                                data-confirm-variant="danger"
                                data-confirm-title="Hapus Kode Akun?"
                                data-confirm-message="Akun <?= html_escape($r['kode_akun'] . ' - ' . $r['nama_akun']) ?> akan dihapus permanen jika belum pernah dipakai pada transaksi atau jurnal."
                                data-confirm-text="Ya, Hapus"
                                data-cancel-text="Batal"
                                data-loading-text="Menghapus...">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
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

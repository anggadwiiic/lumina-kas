    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-0" style="color: #0f172a;">Daftar Pelanggan &amp; Pemasok (Kode Bantu)</h2>
          </div>
          <div class="d-flex flex-wrap align-items-center no-print" style="gap: 0.5rem;">
            <?php if (rbac_can('kode_bantu', 'tambah')): ?>
              <a href="<?= site_url('Master/kode_bantu_form') ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah Pihak
              </a>
            <?php endif; ?>
            <?php if (rbac_can('kode_bantu', 'print')): ?>
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
              </button>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-body">
          <?php if (empty($rows)): ?>
            <div class="text-center py-4" style="color: #475569;">
              <p class="mb-0">Belum ada data pelanggan atau pemasok.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-items-center">
                <thead class="thead-light">
                  <tr>
                    <th>Kode</th>
                    <th>Nama Pihak</th>
                    <th>Jenis</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Status</th>
                    <?php if (rbac_can('kode_bantu', 'ubah') || rbac_can('kode_bantu', 'hapus')): ?>
                      <th class="no-print">Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rows as $r): ?>
                    <tr>
                      <td><?= html_escape($r['kode_bantu']) ?></td>
                      <td><?= html_escape($r['nama']) ?></td>
                      <td><?= html_escape($r['status']) ?></td>
                      <td><?= html_escape($r['telepon'] ? $r['telepon'] : '-') ?></td>
                      <td><?= html_escape($r['email'] ? $r['email'] : '-') ?></td>
                      <td>
                        <span class="badge <?= (int) $r['aktif'] === 1 ? 'badge-success' : 'badge-danger' ?>">
                          <?= (int) $r['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                      </td>
                      <?php if (rbac_can('kode_bantu', 'ubah') || rbac_can('kode_bantu', 'hapus')): ?>
                        <td class="no-print">
                          <div class="d-inline-flex align-items-center" style="gap: 0.35rem;">
                            <?php if (rbac_can('kode_bantu', 'ubah')): ?>
                              <a href="<?= site_url('Master/kode_bantu_form/' . (int) $r['id']) ?>"
                                class="btn btn-sm btn-outline-primary"
                                title="Ubah"
                                aria-label="Ubah <?= html_escape($r['kode_bantu']) ?>">
                                <i class="fas fa-edit" aria-hidden="true"></i>
                              </a>
                            <?php endif; ?>
                            <?php if (rbac_can('kode_bantu', 'hapus')): ?>
                              <form method="post"
                                action="<?= site_url('Master/hapus_bantu/' . (int) $r['id']) ?>"
                                class="d-inline lumina-submit-lock"
                                data-confirm-variant="danger"
                                data-confirm-title="Hapus Data Pihak?"
                                data-confirm-message="Pihak <?= html_escape($r['kode_bantu'] . ' - ' . $r['nama']) ?> akan dihapus permanen jika belum pernah dipakai pada transaksi atau piutang/utang."
                                data-confirm-text="Ya, Hapus"
                                data-cancel-text="Batal"
                                data-loading-text="Menghapus...">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <button type="submit"
                                  class="btn btn-sm btn-outline-danger"
                                  title="Hapus"
                                  aria-label="Hapus <?= html_escape($r['kode_bantu']) ?>">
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

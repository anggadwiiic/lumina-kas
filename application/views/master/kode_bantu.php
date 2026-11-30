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
                    <?php if (rbac_can('kode_bantu', 'ubah')): ?>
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
                      <?php if (rbac_can('kode_bantu', 'ubah')): ?>
                        <td class="no-print">
                          <a href="<?= site_url('Master/kode_bantu_form/' . (int) $r['id']) ?>" class="btn btn-sm btn-outline-primary">Ubah</a>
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

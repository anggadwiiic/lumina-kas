    <div class="container-fluid mt--6">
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
                        <td colspan="<?= rbac_can('input_transaksi', 'tambah') ? 9 : 8 ?>" class="text-center py-4" style="color: #475569;">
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
                        <td class="text-right">Rp <?= number_format((float) $r['nominal_dicatat'], 0, ',', '.') ?></td>
                        <td>
                          <span class="badge <?= $r['status'] === 'OK' ? 'badge-success' : 'badge-danger' ?>">
                            <?= html_escape($r['status']) ?>
                          </span>
                        </td>
                        <?php if (rbac_can('input_transaksi', 'tambah')): ?>
                          <td class="no-print">
                            <?php if ($r['status'] === 'OK' && $r['kode_jurnal'] !== 'COR'): ?>
                              <a href="<?= site_url('Transaksi/tambah?batal=' . (int) $r['id']) ?>"
                                 class="btn btn-sm btn-outline-danger"
                                 onclick="return window.confirm('Buka halaman pembatalan untuk transaksi <?= html_escape($r['id_transaksi']) ?>?');">
                                Batalkan
                              </a>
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
    </div>

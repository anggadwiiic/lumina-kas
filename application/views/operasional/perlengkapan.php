    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-1" style="color: #0f172a;">Daftar &amp; Stok Berjalan Perlengkapan</h2>
            <p class="text-sm mb-0" style="color: #475569;">Harga rata-rata dihitung otomatis dari saldo awal ditambah seluruh pembelian hingga <?= date('d/m/Y', strtotime($periode['tgl_lap'])) ?>.</p>
          </div>
          <div class="d-flex flex-wrap align-items-center no-print" style="gap: 0.5rem;">
            <span class="badge badge-primary px-3 py-2">
              Periode: <?= date('d/m/Y', strtotime($periode['tgl_mulai'])) ?> &ndash; <?= date('d/m/Y', strtotime($periode['tgl_lap'])) ?>
            </span>
            <?php if (rbac_can('perlengkapan', 'tambah')): ?>
              <a href="<?= site_url('Operasional/perlengkapan_form') ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah Perlengkapan
              </a>
            <?php endif; ?>
            <?php if (rbac_can('perlengkapan', 'print')): ?>
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
              </button>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-body">
          <?php if (empty($rows)): ?>
            <div class="text-center py-4" style="color: #475569;">
              <p class="mb-0">Belum ada item perlengkapan. Klik Tambah Perlengkapan untuk menambahkan item baru.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-items-center">
                <thead class="thead-light">
                  <tr>
                    <th>Kode</th>
                    <th>Nama Perlengkapan</th>
                    <th>Akun Stok / Beban</th>
                    <th class="text-right">Awal</th>
                    <th class="text-right">Beli</th>
                    <th class="text-right">Pakai</th>
                    <th class="text-right">Stok Akhir</th>
                    <th class="text-right">Harga Rata-rata</th>
                    <th class="text-right">Nilai Stok</th>
                    <th>Status</th>
                    <?php if (rbac_can('perlengkapan', 'ubah') || rbac_can('perlengkapan', 'hapus')): ?>
                      <th class="no-print">Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rows as $r): ?>
                    <?php
                      $badge_cls = 'badge-success';
                      if ((int) $r['aktif'] === 0) {
                        $badge_cls = 'badge-secondary';
                      } elseif ($r['status_stok'] === 'HABIS') {
                        $badge_cls = 'badge-danger';
                      } elseif ($r['status_stok'] === 'MENIPIS' || $r['status_stok'] === 'BELUM ADA') {
                        $badge_cls = 'badge-warning';
                      }
                      $status_label = (int) $r['aktif'] === 0 ? 'NONAKTIF' : $r['status_stok'];
                    ?>
                    <tr>
                      <td><?= html_escape($r['kode']) ?></td>
                      <td>
                        <strong><?= html_escape($r['nama_perlengkapan']) ?></strong>
                        <?php if ( ! empty($r['keterangan'])): ?>
                          <br><small style="color: #64748b;"><?= html_escape($r['keterangan']) ?></small>
                        <?php endif; ?>
                      </td>
                      <td class="text-xs">
                        Stok: <?= html_escape($r['kode_akun_stok'] ? $r['kode_akun_stok'] : '-') ?><br>
                        Beban: <?= html_escape($r['kode_akun_beban'] ? $r['kode_akun_beban'] : '-') ?>
                      </td>
                      <td class="text-right"><?= number_format((float) $r['qty_awal'], 2, ',', '.') ?></td>
                      <td class="text-right"><?= number_format((float) $r['beli_qty'], 2, ',', '.') ?></td>
                      <td class="text-right"><?= number_format((float) $r['pakai_qty'], 2, ',', '.') ?></td>
                      <td class="text-right">
                        <strong><?= number_format((float) $r['stok_akhir'], 2, ',', '.') ?></strong>
                        <small style="color: #64748b;"><?= html_escape($r['satuan']) ?></small>
                      </td>
                      <td class="text-right">Rp <?= number_format((float) $r['avg_cost'], 0, ',', '.') ?></td>
                      <td class="text-right font-weight-bold">Rp <?= number_format((float) $r['nilai_stok'], 0, ',', '.') ?></td>
                      <td><span class="badge <?= $badge_cls ?>"><?= html_escape($status_label) ?></span></td>
                      <?php if (rbac_can('perlengkapan', 'ubah') || rbac_can('perlengkapan', 'hapus')): ?>
                        <td class="no-print">
                          <div class="d-inline-flex align-items-center" style="gap: 0.35rem;">
                            <?php if (rbac_can('perlengkapan', 'ubah')): ?>
                              <a href="<?= site_url('Operasional/perlengkapan_form/' . (int) $r['id']) ?>"
                                class="btn btn-sm btn-outline-primary"
                                title="Ubah"
                                aria-label="Ubah <?= html_escape($r['nama_perlengkapan']) ?>">
                                <i class="fas fa-edit" aria-hidden="true"></i>
                              </a>
                            <?php endif; ?>
                            <?php if (rbac_can('perlengkapan', 'hapus')): ?>
                              <form method="post"
                                action="<?= site_url('Operasional/hapus_perlengkapan/' . (int) $r['id']) ?>"
                                class="d-inline lumina-submit-lock"
                                data-confirm-variant="danger"
                                data-confirm-title="Hapus Item Perlengkapan?"
                                data-confirm-message="Item <?= html_escape($r['nama_perlengkapan']) ?> akan dihapus permanen jika belum pernah dipakai pada transaksi."
                                data-confirm-text="Ya, Hapus"
                                data-cancel-text="Batal"
                                data-loading-text="Menghapus...">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                <button type="submit"
                                  class="btn btn-sm btn-outline-danger"
                                  title="Hapus"
                                  aria-label="Hapus <?= html_escape($r['nama_perlengkapan']) ?>">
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

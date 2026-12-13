    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <style>
        .lumina-ka-table {
          width: 100%;
          min-width: 0 !important;
          table-layout: auto;
        }

        .lumina-ka-table th,
        .lumina-ka-table td {
          padding: 0.45rem 0.4rem;
          vertical-align: middle;
        }

        .lumina-ka-table th:first-child,
        .lumina-ka-table td:first-child {
          padding-left: 0.65rem;
        }

        .lumina-ka-table th:last-child,
        .lumina-ka-table td:last-child {
          padding-right: 0.65rem;
          white-space: nowrap;
        }

        .lumina-ka-table thead.thead-light th,
        .lumina-ka-table thead.thead-light th:first-child {
          background-color: #f8fafc !important;
          color: #475569;
          font-size: 0.72rem;
          font-weight: 700;
          letter-spacing: 0.04em;
          text-transform: uppercase;
          border-top: 1px solid #e2e8f0;
          border-bottom: 1px solid #e2e8f0;
          white-space: nowrap;
        }

        .lumina-ka-kode {
          font-weight: 600;
          color: #0f172a;
          font-variant-numeric: tabular-nums;
          white-space: nowrap;
        }

        .lumina-ka-nama {
          font-weight: 600;
          color: #1e293b;
          white-space: normal;
          word-break: break-word;
          min-width: 0;
        }

        .lumina-ka-meta {
          font-weight: 400;
          font-size: 13px;
          color: #475569;
          white-space: normal;
        }

        .lumina-ka-saldo {
          font-variant-numeric: tabular-nums;
          white-space: nowrap;
        }

        .lumina-ka-saldo-active {
          font-weight: 600;
          color: #0f172a;
        }

        .lumina-ka-saldo-zero {
          font-weight: 400;
          color: #475569;
          opacity: 0.5;
        }

        .lumina-pill-saldo {
          display: inline-block;
          padding: 0.22rem 0.6rem;
          border-radius: 999px;
          font-size: 0.72rem;
          font-weight: 600;
          letter-spacing: 0.03em;
          line-height: 1.2;
        }

        .lumina-pill-debet {
          background-color: rgba(50, 76, 221, 0.1);
          color: #324cdd;
        }

        .lumina-pill-kredit {
          background-color: rgba(71, 85, 105, 0.1);
          color: #475569;
        }
      </style>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <p class="text-sm mb-0" style="color: #475569;">Daftar Rekening Akuntansi dan Saldo Awal</p>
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
              <table class="table table-hover align-items-center lumina-ka-table">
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
                    <?php
                      $pos_saldo = strtoupper(trim((string) $r['pos_saldo']));
                      $saldo_cls = ($pos_saldo === 'DEBET') ? 'lumina-pill-debet' : 'lumina-pill-kredit';
                      $has_saldo = ((float) $r['saldo_debet'] > 0 || (float) $r['saldo_kredit'] > 0);
                    ?>
                    <tr>
                      <td class="lumina-ka-kode"><?= html_escape($r['kode_akun']) ?></td>
                      <td class="lumina-ka-nama"><?= html_escape($r['nama_akun']) ?></td>
                      <td>
                        <span class="lumina-pill-saldo <?= $saldo_cls ?>"><?= html_escape($r['pos_saldo']) ?></span>
                      </td>
                      <td class="lumina-ka-meta"><?= html_escape($r['pos_laporan']) ?></td>
                      <td class="lumina-ka-meta"><?= html_escape($r['grup']) ?></td>
                      <td class="text-right text-xs lumina-ka-saldo">
                        <?php if ($has_saldo): ?>
                          <span class="<?= (float) $r['saldo_debet'] > 0 ? 'lumina-ka-saldo-active' : 'lumina-ka-saldo-zero' ?>">
                            D: Rp <?= number_format((float) $r['saldo_debet'], 0, ',', '.') ?>
                          </span><br>
                          <span class="<?= (float) $r['saldo_kredit'] > 0 ? 'lumina-ka-saldo-active' : 'lumina-ka-saldo-zero' ?>">
                            K: Rp <?= number_format((float) $r['saldo_kredit'], 0, ',', '.') ?>
                          </span>
                        <?php else: ?>
                          <span class="lumina-ka-saldo-zero">Rp 0</span>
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
                              <a href="<?= site_url('Master/kode_akun_form/' . (int) $r['id']) ?>"
                                class="btn btn-sm btn-outline-primary"
                                title="Ubah"
                                aria-label="Ubah <?= html_escape($r['kode_akun']) ?>">
                                <i class="fas fa-edit" aria-hidden="true"></i>
                              </a>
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
                                <button type="submit"
                                  class="btn btn-sm btn-outline-danger"
                                  title="Hapus"
                                  aria-label="Hapus <?= html_escape($r['kode_akun']) ?>">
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

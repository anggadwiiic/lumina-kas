    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-1" style="color: #0f172a;">Saldo Awal Akun (Per <?= date('d/m/Y', strtotime($tgl_awal)) ?>)</h2>
            <p class="text-sm mb-0" style="color: #475569;">Ubah nominal debet/kredit saldo awal pembukuan lalu klik Simpan.</p>
          </div>
          <?php if (rbac_can('saldo_awal', 'print')): ?>
            <button type="button" class="btn btn-sm btn-outline-primary no-print" onclick="window.print()">
              <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
            </button>
          <?php endif; ?>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm table-hover align-items-center">
              <thead class="thead-light">
                <tr>
                  <th>Kode</th>
                  <th>Nama Akun</th>
                  <th>Pos Saldo</th>
                  <th class="text-right">Debet (Rp)</th>
                  <th class="text-right">Kredit (Rp)</th>
                  <?php if (rbac_can('saldo_awal', 'ubah')): ?>
                    <th class="no-print">Aksi</th>
                  <?php endif; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($rows_akun as $r): ?>
                  <tr>
                    <td><?= html_escape($r['kode_akun']) ?></td>
                    <td><?= html_escape($r['nama_akun']) ?></td>
                    <td><?= html_escape($r['pos_saldo']) ?></td>
                    <?php if (rbac_can('saldo_awal', 'ubah')): ?>
                      <td colspan="3">
                        <form method="post" action="<?= site_url('Master/simpan_saldo_awal_akun') ?>" class="form-row align-items-center justify-content-end lumina-submit-lock">
                          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                          <input type="hidden" name="akun_id" value="<?= (int) $r['akun_id'] ?>">
                          <div class="col-5">
                            <input type="text" inputmode="numeric" name="debet" class="form-control form-control-sm text-right lumina-rupiah" value="<?= (float) $r['debet'] ?>" aria-label="Debet <?= html_escape($r['kode_akun']) ?>">
                          </div>
                          <div class="col-5">
                            <input type="text" inputmode="numeric" name="kredit" class="form-control form-control-sm text-right lumina-rupiah" value="<?= (float) $r['kredit'] ?>" aria-label="Kredit <?= html_escape($r['kode_akun']) ?>">
                          </div>
                          <div class="col-2 no-print">
                            <button type="submit" class="btn btn-primary btn-sm btn-block">Simpan</button>
                          </div>
                        </form>
                      </td>
                    <?php else: ?>
                      <td class="text-right">Rp <?= number_format((float) $r['debet'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format((float) $r['kredit'], 0, ',', '.') ?></td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2">
          <h2 class="h4 mb-1" style="color: #0f172a;">Saldo Awal Pihak (Piutang / Utang)</h2>
          <p class="text-sm mb-0" style="color: #475569;">Saldo awal piutang/utang otomatis tercatat sebagai faktur saldo awal agar bisa dilunasi di Input Transaksi.</p>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm table-hover align-items-center">
              <thead class="thead-light">
                <tr>
                  <th>Kode</th>
                  <th>Nama Pihak</th>
                  <th>Jenis</th>
                  <th class="text-right">Saldo Awal (Rp)</th>
                  <th>Jatuh Tempo</th>
                  <?php if (rbac_can('saldo_awal', 'ubah')): ?>
                    <th class="no-print">Aksi</th>
                  <?php endif; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($rows_bantu as $rb): ?>
                  <tr>
                    <td><?= html_escape($rb['kode_bantu']) ?></td>
                    <td><?= html_escape($rb['nama']) ?></td>
                    <td><?= html_escape($rb['status']) ?></td>
                    <?php if (rbac_can('saldo_awal', 'ubah')): ?>
                      <td colspan="3">
                        <form method="post" action="<?= site_url('Master/simpan_saldo_awal_bantu') ?>" class="form-row align-items-center lumina-submit-lock">
                          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                          <input type="hidden" name="kode_bantu_id" value="<?= (int) $rb['kode_bantu_id'] ?>">
                          <div class="col-5">
                            <input type="text" inputmode="numeric" name="saldo_awal" class="form-control form-control-sm text-right lumina-rupiah" value="<?= (float) $rb['saldo_awal'] ?>" aria-label="Saldo awal <?= html_escape($rb['nama']) ?>">
                          </div>
                          <div class="col-5">
                            <input type="date" name="jatuh_tempo" class="form-control form-control-sm" value="<?= html_escape((string) $rb['jatuh_tempo']) ?>" aria-label="Jatuh tempo <?= html_escape($rb['nama']) ?>">
                          </div>
                          <div class="col-2 no-print">
                            <button type="submit" class="btn btn-primary btn-sm btn-block">Simpan</button>
                          </div>
                        </form>
                      </td>
                    <?php else: ?>
                      <td class="text-right">Rp <?= number_format((float) $rb['saldo_awal'], 0, ',', '.') ?></td>
                      <td><?= $rb['jatuh_tempo'] ? date('d/m/Y', strtotime($rb['jatuh_tempo'])) : '-' ?></td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

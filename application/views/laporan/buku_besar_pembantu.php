    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <?php $this->load->view('laporan/_header', array(
              'title'      => $title,
              'subtitle'   => 'Mutasi piutang dan utang per pelanggan atau pemasok.',
              'pengaturan' => $pengaturan,
              'periode'    => $periode,
              'modul_kode' => 'buku_besar_pembantu',
            )); ?>
            <div class="card-body">
              <form method="get" action="<?= site_url('BukuBesarPembantu') ?>" class="form-row align-items-end mb-4 no-print">
                <div class="col-md-6 col-sm-8 mb-2 mb-sm-0">
                  <label class="form-control-label text-xs mb-1" for="bbp-pihak-id">Pilih Pihak (Kode Bantu)</label>
                  <select name="kode_bantu_id" id="bbp-pihak-id" class="form-control form-control-sm">
                    <?php foreach ($pihak_list as $p): ?>
                      <option value="<?= (int) $p['id'] ?>" <?= ((int) $p['id'] === (int) $selected_id) ? 'selected' : '' ?>>
                        <?= html_escape($p['kode_bantu'] . ' - ' . $p['nama'] . ' (' . $p['status'] . ')') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-2 col-sm-4">
                  <button type="submit" class="btn btn-primary btn-sm btn-block">Tampilkan</button>
                </div>
              </form>

              <?php if ($laporan['pihak']): ?>
                <div class="mb-3 p-3 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                  <div class="row">
                    <div class="col-sm-4"><strong>Kode Bantu:</strong> <?= html_escape($laporan['pihak']['kode_bantu']) ?></div>
                    <div class="col-sm-4"><strong>Nama Pihak:</strong> <?= html_escape($laporan['pihak']['nama']) ?></div>
                    <div class="col-sm-4"><strong>Status:</strong> <?= html_escape($laporan['pihak']['status']) ?></div>
                  </div>
                </div>

                <div class="table-responsive">
                  <table class="table table-hover align-items-center">
                    <thead class="thead-light">
                      <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Bukti Transaksi</th>
                        <th>Keterangan</th>
                        <th class="text-right">Debet</th>
                        <th class="text-right">Kredit</th>
                        <th class="text-right">Saldo</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="font-weight-bold" style="background-color: #f8fafc;">
                        <td>-</td>
                        <td><?= date('d/m/Y', strtotime($periode['tgl_mulai'])) ?></td>
                        <td>-</td>
                        <td>Saldo awal periode</td>
                        <td class="text-right">Rp 0</td>
                        <td class="text-right">Rp 0</td>
                        <td class="text-right">Rp <?= number_format($laporan['saldo_awal'], 0, ',', '.') ?></td>
                      </tr>
                      <?php if (empty($laporan['entries'])): ?>
                        <tr>
                          <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi untuk pihak ini pada periode ini.</td>
                        </tr>
                      <?php else: ?>
                        <?php foreach ($laporan['entries'] as $idx => $e): ?>
                          <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= date('d/m/Y', strtotime($e['tanggal'])) ?></td>
                            <td><?= html_escape($e['bukti_transaksi']) ?></td>
                            <td><?= html_escape($e['keterangan']) ?></td>
                            <td class="text-right">Rp <?= number_format($e['debet'], 0, ',', '.') ?></td>
                            <td class="text-right">Rp <?= number_format($e['kredit'], 0, ',', '.') ?></td>
                            <td class="text-right font-weight-bold">Rp <?= number_format($e['saldo'], 0, ',', '.') ?></td>
                          </tr>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              <?php else: ?>
                <p class="text-muted mb-0">Belum ada data kode bantu.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

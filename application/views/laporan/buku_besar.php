    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <?php $this->load->view('laporan/_header', array(
              'title'      => $title,
              'subtitle'   => 'Mutasi kronologis dan saldo berjalan per kode akun.',
              'pengaturan' => $pengaturan,
              'periode'    => $periode,
              'modul_kode' => 'buku_besar',
            )); ?>
            <div class="card-body">
              <form method="get" action="<?= site_url('BukuBesar') ?>" class="form-row align-items-end mb-4 no-print">
                <div class="col-md-6 col-sm-8 mb-2 mb-sm-0">
                  <label class="form-control-label text-xs mb-1" for="bb-akun-id">Pilih Akun</label>
                  <select name="akun_id" id="bb-akun-id" class="form-control form-control-sm">
                    <?php foreach ($akun_list as $a): ?>
                      <option value="<?= (int) $a['id'] ?>" <?= ((int) $a['id'] === (int) $selected_id) ? 'selected' : '' ?>>
                        <?= html_escape($a['kode_akun'] . ' - ' . $a['nama_akun']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-2 col-sm-4">
                  <button type="submit" class="btn btn-primary btn-sm btn-block">Tampilkan</button>
                </div>
              </form>

              <?php if ($laporan['akun']): ?>
                <div class="mb-3 p-3 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                  <div class="row">
                    <div class="col-sm-4"><strong>Kode Akun:</strong> <?= html_escape($laporan['akun']['kode_akun']) ?></div>
                    <div class="col-sm-4"><strong>Nama Akun:</strong> <?= html_escape($laporan['akun']['nama_akun']) ?></div>
                    <div class="col-sm-4"><strong>Saldo Normal:</strong> <?= html_escape($laporan['akun']['pos_saldo']) ?></div>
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
                          <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td>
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
                <p class="text-muted mb-0">Akun tidak ditemukan.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

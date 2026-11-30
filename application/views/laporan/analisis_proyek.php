    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <?php $this->load->view('laporan/_header', array(
              'title'      => $title,
              'subtitle'   => 'Pendapatan, beban, laba/rugi, dan margin per proyek atau kegiatan.',
              'pengaturan' => $pengaturan,
              'periode'    => $periode,
              'modul_kode' => 'analisis_proyek',
            )); ?>
            <div class="card-body">
              <form method="get" action="<?= site_url('AnalisisProyek') ?>" class="form-row align-items-end mb-4 no-print">
                <div class="col-sm-4 col-md-3 mb-2 mb-sm-0">
                  <label class="form-control-label text-xs mb-1" for="ap-dari">Dari Tanggal</label>
                  <input type="date" name="dari" id="ap-dari" class="form-control form-control-sm" value="<?= html_escape($dari_tgl) ?>">
                </div>
                <div class="col-sm-4 col-md-3 mb-2 mb-sm-0">
                  <label class="form-control-label text-xs mb-1" for="ap-sampai">Sampai Tanggal</label>
                  <input type="date" name="sampai" id="ap-sampai" class="form-control form-control-sm" value="<?= html_escape($sampai_tgl) ?>">
                </div>
                <div class="col-sm-4 col-md-2">
                  <button type="submit" class="btn btn-primary btn-sm btn-block">Filter</button>
                </div>
              </form>

              <div class="table-responsive">
                <table class="table table-hover">
                  <thead class="thead-light">
                    <tr>
                      <th>Proyek / Kegiatan</th>
                      <th class="text-right">Pendapatan</th>
                      <th class="text-right">Beban</th>
                      <th class="text-right">Laba / (Rugi)</th>
                      <th class="text-right">Margin</th>
                      <th class="text-right">Transaksi</th>
                      <th class="text-right">Kontribusi Laba</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($laporan['rows'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['nama_proyek']) ?></td>
                        <td class="text-right">Rp <?= number_format($r['pendapatan'], 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($r['beban'], 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($r['laba'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= $r['margin'] !== NULL ? number_format($r['margin'] * 100, 1, ',', '.') . '%' : '-' ?></td>
                        <td class="text-right"><?= (int) $r['jumlah_trx'] ?></td>
                        <td class="text-right"><?= number_format($r['kontribusi'] * 100, 1, ',', '.') . '%' ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot>
                    <tr class="lumina-row-grandtotal">
                      <td>TOTAL TRANSAKSI TERCATAT</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_pend'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format($laporan['total_beban'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format($laporan['total_laba'], 0, ',', '.') ?></td>
                      <td colspan="3"></td>
                    </tr>
                    <tr class="lumina-row-subtotal">
                      <td>Menurut Jurnal Umum (termasuk penyusutan)</td>
                      <td class="text-right">Rp <?= number_format($laporan['ju_pend'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format($laporan['ju_beban'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format($laporan['ju_laba'], 0, ',', '.') ?></td>
                      <td colspan="3"></td>
                    </tr>
                    <tr class="text-muted">
                      <td>Tidak dialokasikan (penyusutan, dll.)</td>
                      <td class="text-right">Rp <?= number_format($laporan['unalloc_pend'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format($laporan['unalloc_beban'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format($laporan['unalloc_laba'], 0, ',', '.') ?></td>
                      <td colspan="3"></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

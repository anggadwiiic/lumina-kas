    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <?php $this->load->view('laporan/_header', array(
              'title'      => $title,
              'subtitle'   => 'Kertas kerja neraca saldo, penyesuaian, neraca saldo disesuaikan, laba rugi, dan neraca.',
              'pengaturan' => $pengaturan,
              'periode'    => $periode,
              'modul_kode' => 'neraca_lajur',
            )); ?>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                  <thead class="thead-light">
                    <tr>
                      <th rowspan="2" class="align-middle">Kode</th>
                      <th rowspan="2" class="align-middle">Nama Akun</th>
                      <th colspan="2" class="text-center">Neraca Saldo</th>
                      <th colspan="2" class="text-center">Penyesuaian</th>
                      <th colspan="2" class="text-center">NSD</th>
                      <th colspan="2" class="text-center">Laba Rugi</th>
                      <th colspan="2" class="text-center">Neraca</th>
                    </tr>
                    <tr>
                      <th class="text-right">Debet</th>
                      <th class="text-right">Kredit</th>
                      <th class="text-right">Debet</th>
                      <th class="text-right">Kredit</th>
                      <th class="text-right">Debet</th>
                      <th class="text-right">Kredit</th>
                      <th class="text-right">Debet</th>
                      <th class="text-right">Kredit</th>
                      <th class="text-right">Debet</th>
                      <th class="text-right">Kredit</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($laporan['rows'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['kode_akun']) ?></td>
                        <td><?= html_escape($r['nama_akun']) ?></td>
                        <td class="text-right"><?= number_format($r['ns_debet'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['ns_kredit'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['adj_debet'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['adj_kredit'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['nsd_debet'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['nsd_kredit'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['lr_debet'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['lr_kredit'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['neraca_debet'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($r['neraca_kredit'], 0, ',', '.') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot>
                    <?php $t = $laporan['totals']; ?>
                    <tr class="lumina-row-grandtotal">
                      <td colspan="2">TOTAL</td>
                      <td class="text-right"><?= number_format($t['ns_debet'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['ns_kredit'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['adj_debet'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['adj_kredit'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['nsd_debet'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['nsd_kredit'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['lr_debet'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['lr_kredit'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['neraca_debet'], 0, ',', '.') ?></td>
                      <td class="text-right"><?= number_format($t['neraca_kredit'], 0, ',', '.') ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

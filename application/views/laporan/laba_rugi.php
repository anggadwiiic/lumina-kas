    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <?php $this->load->view('laporan/_header', array(
              'title'      => $title,
              'subtitle'   => 'Pendapatan, harga pokok, beban operasional, dan laba/rugi bersih periode berjalan.',
              'pengaturan' => $pengaturan,
              'periode'    => $periode,
              'modul_kode' => 'laba_rugi',
            )); ?>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead class="thead-light">
                    <tr>
                      <th style="width: 120px;">Kode Akun</th>
                      <th>Nama Akun</th>
                      <th class="text-right">Jumlah</th>
                      <th class="text-right">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr id="lr-pendapatan" class="font-weight-bold lumina-anchor-row" style="background-color: #f8fafc;">
                      <td colspan="4">PENDAPATAN</td>
                    </tr>
                    <?php foreach ($laporan['pendapatan'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['kode_akun']) ?></td>
                        <td><?= html_escape($r['nama_akun']) ?></td>
                        <td class="text-right">Rp <?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                        <td></td>
                      </tr>
                    <?php endforeach; ?>
                    <tr class="lumina-row-subtotal">
                      <td colspan="3">JUMLAH PENDAPATAN</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_pendapatan'], 0, ',', '.') ?></td>
                    </tr>

                    <?php if ( ! empty($laporan['hpp'])): ?>
                      <tr class="font-weight-bold" style="background-color: #f8fafc;">
                        <td colspan="4">HARGA POKOK PENJUALAN</td>
                      </tr>
                      <?php foreach ($laporan['hpp'] as $r): ?>
                        <tr>
                          <td><?= html_escape($r['kode_akun']) ?></td>
                          <td><?= html_escape($r['nama_akun']) ?></td>
                          <td class="text-right">Rp <?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                          <td></td>
                        </tr>
                      <?php endforeach; ?>
                      <tr class="lumina-row-subtotal">
                        <td colspan="3">JUMLAH HPP</td>
                        <td class="text-right">Rp <?= number_format($laporan['total_hpp'], 0, ',', '.') ?></td>
                      </tr>
                    <?php endif; ?>

                    <tr id="lr-beban" class="font-weight-bold lumina-anchor-row" style="background-color: #f8fafc;">
                      <td colspan="4">BIAYA OPERASIONAL &amp; LAINNYA</td>
                    </tr>
                    <?php foreach ($laporan['biaya'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['kode_akun']) ?></td>
                        <td><?= html_escape($r['nama_akun']) ?></td>
                        <td class="text-right">Rp <?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                        <td></td>
                      </tr>
                    <?php endforeach; ?>
                    <tr class="lumina-row-subtotal">
                      <td colspan="3">JUMLAH BIAYA OPERASIONAL</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_biaya'], 0, ',', '.') ?></td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr id="lr-laba-bersih" class="lumina-row-grandtotal lumina-anchor-row">
                      <td colspan="3"><?= $laporan['laba_bersih'] >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH' ?></td>
                      <td class="text-right">Rp <?= number_format($laporan['laba_bersih'], 0, ',', '.') ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

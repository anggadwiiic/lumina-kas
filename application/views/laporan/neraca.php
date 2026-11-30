    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <?php $this->load->view('laporan/_header', array(
              'title'      => $title,
              'subtitle'   => 'Posisi aset, liabilitas, dan ekuitas pada tanggal laporan.',
              'pengaturan' => $pengaturan,
              'periode'    => $periode,
              'modul_kode' => 'neraca',
            )); ?>
            <div class="card-body">
              <div class="mb-3">
                <span class="badge <?= $laporan['seimbang'] ? 'badge-success' : 'badge-danger' ?> px-3 py-2">
                  <i class="fas <?= $laporan['seimbang'] ? 'fa-check-circle' : 'fa-exclamation-circle' ?>" aria-hidden="true"></i>
                  Status Neraca: <?= $laporan['seimbang'] ? 'SEIMBANG' : 'TIDAK SEIMBANG (Selisih Rp ' . number_format($laporan['selisih'], 0, ',', '.') . ')' ?>
                </span>
              </div>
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
                    <tr class="font-weight-bold" style="background-color: #f8fafc;">
                      <td colspan="4">ASET LANCAR</td>
                    </tr>
                    <?php foreach ($laporan['aset_lancar'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['kode_akun']) ?></td>
                        <td><?= html_escape($r['nama_akun']) ?></td>
                        <td class="text-right">Rp <?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                        <td></td>
                      </tr>
                    <?php endforeach; ?>
                    <tr class="lumina-row-subtotal">
                      <td colspan="3">Total Aset Lancar</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_aset_lancar'], 0, ',', '.') ?></td>
                    </tr>

                    <tr class="font-weight-bold" style="background-color: #f8fafc;">
                      <td colspan="4">ASET TETAP</td>
                    </tr>
                    <?php foreach ($laporan['aset_tetap'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['kode_akun']) ?></td>
                        <td><?= html_escape($r['nama_akun']) ?></td>
                        <td class="text-right">Rp <?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                        <td></td>
                      </tr>
                    <?php endforeach; ?>
                    <tr class="lumina-row-subtotal">
                      <td colspan="3">Total Aset Tetap</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_aset_tetap'], 0, ',', '.') ?></td>
                    </tr>

                    <tr id="neraca-aset" class="lumina-row-grandtotal lumina-anchor-row">
                      <td colspan="3">TOTAL ASET</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_aset'], 0, ',', '.') ?></td>
                    </tr>

                    <tr id="neraca-liabilitas" class="font-weight-bold lumina-anchor-row" style="background-color: #f8fafc;">
                      <td colspan="4">LIABILITAS</td>
                    </tr>
                    <?php foreach ($laporan['liabilitas'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['kode_akun']) ?></td>
                        <td><?= html_escape($r['nama_akun']) ?></td>
                        <td class="text-right">Rp <?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                        <td></td>
                      </tr>
                    <?php endforeach; ?>
                    <tr class="lumina-row-subtotal">
                      <td colspan="3">Total Liabilitas</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_liabilitas'], 0, ',', '.') ?></td>
                    </tr>

                    <tr id="neraca-ekuitas" class="font-weight-bold lumina-anchor-row" style="background-color: #f8fafc;">
                      <td colspan="4">EKUITAS</td>
                    </tr>
                    <?php foreach ($laporan['ekuitas'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['kode_akun']) ?></td>
                        <td><?= html_escape($r['nama_akun']) ?></td>
                        <td class="text-right">Rp <?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                        <td></td>
                      </tr>
                    <?php endforeach; ?>
                    <tr>
                      <td>-</td>
                      <td>Laba (Rugi) Berjalan</td>
                      <td class="text-right">Rp <?= number_format($laporan['laba_berjalan'], 0, ',', '.') ?></td>
                      <td></td>
                    </tr>
                    <tr class="lumina-row-subtotal">
                      <td colspan="3">Total Ekuitas</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_ekuitas'], 0, ',', '.') ?></td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr class="lumina-row-grandtotal">
                      <td colspan="3">TOTAL LIABILITAS DAN EKUITAS</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_pasiva'], 0, ',', '.') ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

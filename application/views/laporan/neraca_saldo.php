    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <?php $this->load->view('laporan/_header', array(
              'title'      => $title,
              'subtitle'   => 'Rekapitulasi saldo akhir debet dan kredit seluruh akun pada akhir periode.',
              'pengaturan' => $pengaturan,
              'periode'    => $periode,
              'modul_kode' => 'neraca_saldo',
            )); ?>
            <div class="card-body">
              <div class="mb-3">
                <span class="badge <?= $laporan['seimbang'] ? 'badge-success' : 'badge-danger' ?> px-3 py-2">
                  <i class="fas <?= $laporan['seimbang'] ? 'fa-check-circle' : 'fa-exclamation-circle' ?>" aria-hidden="true"></i>
                  Status: <?= $laporan['seimbang'] ? 'SEIMBANG' : 'TIDAK SEIMBANG (Selisih Rp ' . number_format($laporan['selisih'], 0, ',', '.') . ')' ?>
                </span>
              </div>
              <div class="table-responsive">
                <table class="table table-hover align-items-center">
                  <thead class="thead-light">
                    <tr>
                      <th>Kode Akun</th>
                      <th>Nama Akun</th>
                      <th class="text-right">Debet</th>
                      <th class="text-right">Kredit</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($laporan['rows'] as $r): ?>
                      <tr>
                        <td><?= html_escape($r['kode_akun']) ?></td>
                        <td><?= html_escape($r['nama_akun']) ?></td>
                        <td class="text-right">Rp <?= number_format($r['debet'], 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($r['kredit'], 0, ',', '.') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot>
                    <tr class="lumina-row-grandtotal">
                      <td colspan="2">TOTAL NERACA SALDO</td>
                      <td class="text-right">Rp <?= number_format($laporan['total_debet'], 0, ',', '.') ?></td>
                      <td class="text-right">Rp <?= number_format($laporan['total_kredit'], 0, ',', '.') ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

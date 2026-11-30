<?php
$nama_bulan = array(
	1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
	5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
	9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);

$total_aset = (float) $keuangan['total_aset'];
$aset_lancar = (float) $keuangan['total_aset_lancar'];
$aset_tetap = (float) $keuangan['total_aset_tetap'];
$total_liab = (float) $keuangan['total_liabilitas'];
$total_ekuitas = (float) $keuangan['total_ekuitas'];
$total_pend = (float) $keuangan['total_pendapatan'];
$total_beban = (float) $keuangan['total_beban'];
$laba_bersih = (float) $keuangan['laba_bersih'];

// Subjudul kartu dihitung sesuai rumus sheet Home pada LUMINA_SYSTEM_BARUU.xlsm
$sub_aset = ($total_aset != 0.0)
	? 'Lancar ' . round(($aset_lancar / $total_aset) * 100) . '% &middot; Tetap ' . round(($aset_tetap / $total_aset) * 100) . '%'
	: '-';
$sub_liab = ($total_aset != 0.0)
	? 'Rasio utang ' . number_format(($total_liab / $total_aset) * 100, 1, ',', '.') . '% dari aset'
	: '-';
$sub_ekuitas = ($total_aset != 0.0)
	? 'Rasio ekuitas ' . number_format(($total_ekuitas / $total_aset) * 100, 1, ',', '.') . '% dari aset'
	: '-';
$bulan_aktif_nama = isset($nama_bulan[(int) $periode['bulan']]) ? $nama_bulan[(int) $periode['bulan']] : (string) $periode['bulan'];
$sub_pend = 'Periode: ' . (int) $periode['tanggal'] . ' ' . $bulan_aktif_nama . ' ' . (int) $periode['tahun'];
$sub_beban = ($total_pend != 0.0)
	? 'Beban ' . number_format(($total_beban / $total_pend) * 100, 1, ',', '.') . '% dari pendapatan'
	: '-';
$sub_laba = ($total_pend != 0.0)
	? 'Margin laba bersih ' . number_format(($laba_bersih / $total_pend) * 100, 1, ',', '.') . '%'
	: '-';

$kpi_cards = array(
	array(
		'label'   => 'Total Aset',
		'nilai'   => $total_aset,
		'sub'     => $sub_aset,
		'accent'  => '#162238',
		'url'     => site_url('Neraca') . '#neraca-aset',
	),
	array(
		'label'   => 'Total Liabilitas',
		'nilai'   => $total_liab,
		'sub'     => $sub_liab,
		'accent'  => '#a68b5b',
		'url'     => site_url('Neraca') . '#neraca-liabilitas',
	),
	array(
		'label'   => 'Total Ekuitas',
		'nilai'   => $total_ekuitas,
		'sub'     => $sub_ekuitas,
		'accent'  => '#b89b62',
		'url'     => site_url('Neraca') . '#neraca-ekuitas',
	),
	array(
		'label'   => 'Total Pendapatan',
		'nilai'   => $total_pend,
		'sub'     => $sub_pend,
		'accent'  => '#245682',
		'url'     => site_url('LabaRugi') . '#lr-pendapatan',
	),
	array(
		'label'   => 'Total Beban',
		'nilai'   => $total_beban,
		'sub'     => $sub_beban,
		'accent'  => '#a9523b',
		'url'     => site_url('LabaRugi') . '#lr-beban',
	),
	array(
		'label'   => ($laba_bersih >= 0) ? 'Laba Bersih Periode Berjalan' : 'Rugi Bersih Periode Berjalan',
		'nilai'   => $laba_bersih,
		'sub'     => $sub_laba,
		'accent'  => ($laba_bersih >= 0) ? '#5c8374' : '#a9523b',
		'url'     => site_url('LabaRugi') . '#lr-laba-bersih',
	),
);
?>
    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-body">
              <div class="row align-items-center">
                <div class="col-lg-5 mb-3 mb-lg-0">
                  <div class="d-flex align-items-center flex-wrap mb-1" style="gap: 0.5rem;">
                    <h2 class="h3 mb-0" style="color: #0f172a;"><?= html_escape($pengaturan ? $pengaturan->nama_perusahaan : 'LUMINA') ?></h2>
                    <span class="badge <?= $keuangan['seimbang'] ? 'badge-success' : 'badge-danger' ?>">
                      <i class="fas <?= $keuangan['seimbang'] ? 'fa-check-circle' : 'fa-exclamation-circle' ?>" aria-hidden="true"></i>
                      Neraca: <?= $keuangan['seimbang'] ? 'SEIMBANG' : 'TIDAK SEIMBANG' ?>
                    </span>
                  </div>
                  <p class="text-sm mb-0" style="color: #475569;">
                    Periode laporan aktif:
                    <strong style="color: #0f172a;"><?= date('d/m/Y', strtotime($periode['tgl_mulai'])) ?></strong>
                    s.d.
                    <strong style="color: #0f172a;"><?= date('d/m/Y', strtotime($periode['tgl_lap'])) ?></strong>
                  </p>
                </div>
                <div class="col-lg-7">
                  <form method="post" action="<?= site_url('Dashboard/set_periode') ?>" class="form-row align-items-end justify-content-lg-end lumina-submit-lock" data-no-confirm="true">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <div class="col-12 col-sm-3 mb-2 mb-sm-0">
                      <label class="form-control-label text-xs mb-1" for="periode-tanggal">Tanggal</label>
                      <input type="number" min="1" max="31" name="tanggal" id="periode-tanggal" class="form-control form-control-sm" value="<?= (int) $periode['tanggal'] ?>">
                    </div>
                    <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                      <label class="form-control-label text-xs mb-1" for="periode-bulan">Bulan</label>
                      <select name="bulan" id="periode-bulan" class="form-control form-control-sm">
                        <?php foreach ($nama_bulan as $num => $label): ?>
                          <option value="<?= $num ?>" <?= ($num === (int) $periode['bulan']) ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-12 col-sm-3 mb-2 mb-sm-0">
                      <label class="form-control-label text-xs mb-1" for="periode-tahun">Tahun</label>
                      <input type="number" min="2000" max="2100" name="tahun" id="periode-tahun" class="form-control form-control-sm" value="<?= (int) $periode['tahun'] ?>">
                    </div>
                    <div class="col-12 col-sm-2">
                      <button type="submit" class="btn btn-primary btn-sm btn-block">Terapkan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <?php if ( ! empty($tempo_alert) && ($tempo_alert['lewat'] > 0 || $tempo_alert['mendekati'] > 0)): ?>
        <?php
          $is_overdue = $tempo_alert['lewat'] > 0;
          $alert_parts = array();
          if ($tempo_alert['lewat'] > 0) {
            $alert_parts[] = $tempo_alert['lewat'] . ' faktur lewat jatuh tempo';
          }
          if ($tempo_alert['mendekati'] > 0) {
            $alert_parts[] = $tempo_alert['mendekati'] . ' faktur mendekati tempo (<= ' . (int) $tempo_alert['batas_hari'] . ' hari)';
          }
        ?>
        <div class="alert <?= $is_overdue ? 'alert-danger' : 'alert-warning' ?> d-flex flex-wrap align-items-center justify-content-between mb-4" data-persist="true" role="status" style="gap: 0.75rem;">
          <div>
            <strong>Peringatan Jatuh Tempo:</strong> <?= html_escape(implode(', ', $alert_parts)) ?>.
          </div>
          <?php if (rbac_can('piutang_utang', 'lihat')): ?>
            <a href="<?= site_url('PiutangUtang') ?>" class="btn btn-sm font-weight-bold lumina-alert-cta">Lihat Piutang &amp; Utang</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="d-flex flex-wrap align-items-baseline justify-content-between mb-3" style="gap: 0.25rem;">
        <h2 class="h4 font-weight-bold mb-0" style="color: #0f172a;">Ringkasan Keuangan</h2>
        <span class="text-xs" style="color: #475569;">Posisi &amp; kinerja periode berjalan. Klik kartu untuk melihat rincian.</span>
      </div>

      <div class="row">
        <?php foreach ($kpi_cards as $kpi): ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <a href="<?= $kpi['url'] ?>" class="lumina-kpi-card h-100">
              <div class="card h-100" style="border-top: 3px solid <?= $kpi['accent'] ?> !important;">
                <div class="card-body d-flex flex-column justify-content-between py-3 px-4">
                  <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <span class="text-xs text-uppercase font-weight-bold" style="color: #475569; letter-spacing: 0.05em;">
                        <?= html_escape($kpi['label']) ?>
                      </span>
                      <i class="fas fa-arrow-right lumina-kpi-arrow" aria-hidden="true"></i>
                    </div>
                    <div class="lumina-kpi-value font-weight-bold mb-2" style="color: #0f172a;">
                      Rp <?= number_format($kpi['nilai'], 0, ',', '.') ?>
                    </div>
                  </div>
                  <div class="text-xs pt-2" style="color: #475569; border-top: 1px solid #f1f5f9;">
                    <?= $kpi['sub'] ?>
                  </div>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="d-flex flex-wrap align-items-baseline justify-content-between mb-3 mt-1" style="gap: 0.25rem;">
        <h2 class="h4 font-weight-bold mb-0" style="color: #0f172a;">Grafik Ringkasan</h2>
        <span class="text-xs" style="color: #475569;">Perbandingan posisi neraca dan kinerja laba rugi</span>
      </div>

      <div class="row">
        <div class="col-lg-6 mb-4">
          <div class="card h-100">
            <div class="card-header bg-white pb-2">
              <h3 class="h4 mb-0" style="color: #0f172a;">Posisi Keuangan</h3>
              <small style="color: #475569;">Aset, Liabilitas, dan Ekuitas</small>
            </div>
            <div class="card-body">
              <div style="position: relative; height: 280px;">
                <canvas id="chart-posisi-keuangan" aria-label="Grafik Posisi Keuangan"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 mb-4">
          <div class="card h-100">
            <div class="card-header bg-white pb-2">
              <h3 class="h4 mb-0" style="color: #0f172a;">Kinerja Periode Berjalan</h3>
              <small style="color: #475569;">Pendapatan, Beban, dan Laba Bersih</small>
            </div>
            <div class="card-body">
              <div style="position: relative; height: 280px;">
                <canvas id="chart-kinerja-periode" aria-label="Grafik Kinerja Periode Berjalan"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

      <script src="<?= site_url('assets/assets/vendor/chart.js/dist/Chart.min.js') ?>"></script>
      <script>
        (function() {
          if (typeof Chart === 'undefined') return;

          function fmtId(val) {
            return Math.round(val).toLocaleString('id-ID');
          }

          // Plugin sederhana untuk menampilkan angka tepat di atas setiap batang grafik seperti di Excel
          var barValuePlugin = {
            afterDatasetsDraw: function(chart) {
              var ctx = chart.ctx;
              ctx.save();
              ctx.font = '600 12px "Open Sans", sans-serif';
              ctx.fillStyle = '#0f172a';
              ctx.textAlign = 'center';
              ctx.textBaseline = 'bottom';

              chart.data.datasets.forEach(function(dataset, i) {
                var meta = chart.getDatasetMeta(i);
                meta.data.forEach(function(bar, index) {
                  var val = dataset.data[index];
                  var yPos = val >= 0 ? bar._model.y - 6 : bar._model.y + 16;
                  ctx.fillText(fmtId(val), bar._model.x, yPos);
                });
              });
              ctx.restore();
            }
          };

          function buildBarChart(canvasId, labels, values, colors) {
            var el = document.getElementById(canvasId);
            if (!el) return;

            new Chart(el.getContext('2d'), {
              type: 'bar',
              data: {
                labels: labels,
                datasets: [{
                  data: values,
                  backgroundColor: colors,
                  borderWidth: 0,
                  barPercentage: 0.52,
                  categoryPercentage: 0.72
                }]
              },
              plugins: [barValuePlugin],
              options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                  padding: { top: 24, right: 12, left: 4, bottom: 0 }
                },
                legend: { display: false },
                tooltips: {
                  callbacks: {
                    label: function(item) {
                      return item.xLabel + ': Rp ' + fmtId(item.yLabel);
                    }
                  }
                },
                scales: {
                  yAxes: [{
                    gridLines: {
                      color: '#e2e8f0',
                      drawBorder: true,
                      borderDash: [3, 3]
                    },
                    ticks: {
                      beginAtZero: true,
                      fontColor: '#334155',
                      callback: function(value) {
                        return fmtId(value);
                      }
                    }
                  }],
                  xAxes: [{
                    gridLines: { display: false },
                    ticks: {
                      fontColor: '#0f172a',
                      fontStyle: '600'
                    }
                  }]
                }
              }
            });
          }

          buildBarChart(
            'chart-posisi-keuangan',
            ['Aset', 'Liabilitas', 'Ekuitas'],
            [<?= $total_aset ?>, <?= $total_liab ?>, <?= $total_ekuitas ?>],
            ['#162238', '#a68b5b', '#b89b62']
          );

          buildBarChart(
            'chart-kinerja-periode',
            ['Pendapatan', 'Beban', '<?= $laba_bersih >= 0 ? 'Laba Bersih' : 'Rugi Bersih' ?>'],
            [<?= $total_pend ?>, <?= $total_beban ?>, <?= $laba_bersih ?>],
            ['#245682', '#a9523b', '<?= $laba_bersih >= 0 ? '#5c8374' : '#a9523b' ?>']
          );
        })();
      </script>
    </div>

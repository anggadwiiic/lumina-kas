<div class="card-header bg-white pb-3">
  <div class="row align-items-center">
    <div class="col-md-7">
      <div class="text-xs text-uppercase font-weight-bold" style="color: #475569;">
        <?= html_escape($pengaturan ? $pengaturan->nama_perusahaan : 'LUMINA') ?>
      </div>
      <h2 class="h3 mb-1" style="color: #0f172a;"><?= html_escape($title) ?></h2>
      <?php if ( ! empty($subtitle)): ?>
        <p class="text-sm mb-0" style="color: #475569;"><?= html_escape($subtitle) ?></p>
      <?php endif; ?>
    </div>
    <div class="col-md-5 d-flex flex-wrap align-items-center justify-content-md-end mt-3 mt-md-0" style="gap: 0.5rem;">
      <?php if ( ! empty($periode)): ?>
        <span class="badge badge-primary px-3 py-2">
          Periode: <?= date('d/m/Y', strtotime($periode['tgl_mulai'])) ?> &ndash; <?= date('d/m/Y', strtotime($periode['tgl_lap'])) ?>
        </span>
      <?php endif; ?>
      <?php if (rbac_can($modul_kode, 'print')): ?>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-primary no-print">
          <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
        </button>
      <?php endif; ?>
    </div>
  </div>
</div>

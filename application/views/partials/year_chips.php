<?php if (! empty($year_filter['years']) && count($year_filter['years']) > 1): ?>
  <nav class="lumina-year-chips no-print" aria-label="Filter tahun">
    <span class="lumina-year-label">Tahun:</span>
    <?php $is_all = ($year_filter['selected'] === 'all'); ?>
    <a href="<?= html_escape($base_url . '?tahun=all') ?>"
      class="lumina-year-chip <?= $is_all ? 'is-active' : '' ?>"
      <?= $is_all ? 'aria-current="page"' : '' ?>>
      Semua
    </a>
    <?php foreach ($year_filter['years'] as $yr): ?>
      <?php $is_active = ($year_filter['selected'] === (string) $yr); ?>
      <a href="<?= html_escape($base_url . '?tahun=' . urlencode((string) $yr)) ?>"
        class="lumina-year-chip <?= $is_active ? 'is-active' : '' ?>"
        <?= $is_active ? 'aria-current="page"' : '' ?>>
        <?= html_escape((string) $yr) ?>
      </a>
    <?php endforeach; ?>
  </nav>
<?php endif; ?>

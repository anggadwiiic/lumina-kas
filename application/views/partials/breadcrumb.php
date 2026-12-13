    <div class="header pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-12">
              <h1 class="h2 d-inline-block mb-0"><?= html_escape($breadcrumb) ?></h1>
              <?php if (! empty($breadcrumb_parent['label']) && ! empty($breadcrumb_parent['url'])): ?>
                <nav aria-label="Breadcrumb" class="d-none d-md-inline-block ml-md-4">
                  <ol class="breadcrumb breadcrumb-links">
                    <li class="breadcrumb-item"><a href="<?= site_url('Dashboard') ?>" aria-label="Beranda"><i class="fas fa-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url($breadcrumb_parent['url']) ?>"><?= html_escape($breadcrumb_parent['label']) ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= html_escape($breadcrumb) ?></li>
                  </ol>
                </nav>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

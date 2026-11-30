<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= html_escape(SHORT_SITE_URL) ?> | Halaman Tidak Ditemukan</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <link rel="stylesheet" href="<?= site_url('assets/assets/css/argon.css?v=1.1.0') ?>" type="text/css">
</head>

<body class="bg-secondary">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm text-center">
          <div class="card-body p-5">
            <div class="display-2 font-weight-bold text-primary mb-2">404</div>
            <h1 class="h3 mb-2">Halaman Tidak Ditemukan</h1>
            <p class="text-muted mb-4">Alamat halaman yang Anda buka tidak tersedia atau sudah dipindahkan.</p>
            <a href="<?= site_url($this->session->userdata('logged') ? 'Dashboard' : 'Auth') ?>" class="btn btn-primary">
              <?= $this->session->userdata('logged') ? 'Kembali ke Beranda' : 'Ke Halaman Masuk' ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>

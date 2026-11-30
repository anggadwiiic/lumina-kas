<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="LUMINA - Sistem Informasi Akuntansi dan Arus Kas UMKM">
  <meta name="author" content="LUMINA">
  <title><?= html_escape(SHORT_SITE_URL . ' | ' . $page_title) ?></title>
  <link rel="icon" href="<?= site_url('assets/assets/img/brand/favicon.ico') ?>" type="image/png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/nucleo/css/nucleo.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/@fortawesome/fontawesome-free/css/all.min.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?= site_url('assets/assets/vendor/animate.css/animate.min.css') ?>">
  <link rel="stylesheet" href="<?= site_url('assets/assets/css/argon.css?v=1.1.0') ?>" type="text/css">
</head>

<body class="bg-default">
  <div class="main-content">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
          <div class="card bg-secondary border-0 mb-0">
            <div class="card-body px-lg-5 py-lg-5">
              <div class="text-center mb-3">
                <img width="220" height="90" src="<?= site_url('assets/assets/img/brand/logo.png') ?>" alt="Logo <?= html_escape(SHORT_SITE_URL) ?>">
              </div>
              <div class="text-center text-muted mb-4">
                <h1 class="h4 mb-1"><?= html_escape(SHORT_SITE_URL) ?></h1>
                <small><?= html_escape(SITE_URL) ?></small>
              </div>
              <form role="form" id="form-login">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <div class="form-group mb-3">
                  <label class="sr-only" for="login-username">Username</label>
                  <div class="input-group input-group-merge input-group-alternative">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="ni ni-circle-08"></i></span>
                    </div>
                    <input class="form-control" id="login-username" placeholder="Username" type="text" name="username" required autocomplete="username">
                  </div>
                </div>
                <div class="form-group">
                  <label class="sr-only" for="login-password">Kata Sandi</label>
                  <div class="input-group input-group-merge input-group-alternative">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
                    </div>
                    <input class="form-control" id="login-password" placeholder="Kata Sandi" type="password" name="password" required autocomplete="current-password">
                  </div>
                </div>
                <div class="text-center">
                  <button type="submit" id="btn-login" class="btn btn-primary my-4 btn-block">Masuk</button>
                </div>
              </form>
            </div>
          </div>
          <div class="row mt-3">
            <div class="col-6">
              <span class="text-light"><small>&copy; <?= date('Y') ?> <?= html_escape(SHORT_SITE_URL) ?></small></span>
            </div>
            <div class="col-6 text-right">
              <span class="text-light"><small>V 1.0.0</small></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= site_url('assets/assets/vendor/jquery/dist/jquery.min.js') ?>"></script>
  <script src="<?= site_url('assets/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= site_url('assets/assets/vendor/js-cookie/js.cookie.js') ?>"></script>
  <script src="<?= site_url('assets/assets/vendor/bootstrap-notify/bootstrap-notify.min.js') ?>"></script>

  <script>
    $(document).ready(function() {
      $('#form-login').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
          url: '<?= site_url('Auth/login') ?>',
          type: 'POST',
          dataType: 'JSON',
          data: $(this).serialize(),
          beforeSend: function() {
            $('#btn-login').prop('disabled', true).text('Memproses...');
          },
          success: function(response) {
            $.notify({
              icon: 'ni ni-bell-55',
              title: response.title,
              message: response.message
            }, {
              type: response.status,
              placement: {
                from: 'top',
                align: 'right'
              },
              animate: {
                enter: 'animated fadeInDown',
                exit: 'animated fadeOutUp'
              }
            });

            if (response.redirect) {
              setTimeout(function() {
                window.location.href = response.redirect;
              }, 900);
            } else {
              $('#btn-login').prop('disabled', false).text('Masuk');
            }
          },
          error: function(xhr) {
            var detail = xhr.status === 403
              ? 'Token keamanan (CSRF) kedaluwarsa. Muat ulang halaman.'
              : 'Gagal terhubung ke server (Status ' + xhr.status + ').';

            $.notify({
              icon: 'ni ni-bell-55',
              title: 'Terjadi Kesalahan',
              message: detail
            }, {
              type: 'danger',
              placement: {
                from: 'top',
                align: 'right'
              }
            });
            $('#btn-login').prop('disabled', false).text('Masuk');
          }
        });
      });
    });
  </script>
</body>

</html>

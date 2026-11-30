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
  <style>
    .lumina-auth-card {
      background: #ffffff;
      border-radius: 0.85rem;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
    }
    .lumina-auth-brand {
      font-size: 2.35rem;
      font-weight: 800;
      letter-spacing: 0.1em;
      line-height: 1.1;
      color: #1e293b;
      margin-bottom: 0.35rem;
    }
    .lumina-auth-subtitle {
      font-size: 0.875rem;
      font-weight: 500;
      color: #64748b;
    }
    .lumina-auth-label {
      display: block;
      font-size: 0.8125rem;
      font-weight: 600;
      color: #334155;
      margin-bottom: 0.4rem;
    }
    .lumina-auth-input-group {
      display: flex;
      align-items: stretch;
      background: #f8fafc;
      border: 1.5px solid #cbd5e1;
      border-radius: 0.5rem;
      min-height: 46px;
      transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
    }
    .lumina-auth-input-group:focus-within {
      background: #ffffff;
      border-color: #5e72e4;
      box-shadow: 0 0 0 3px rgba(94, 114, 228, 0.18);
    }
    .lumina-auth-input-group .input-group-text {
      background: transparent;
      border: 0;
      color: #475569;
      padding: 0 0.85rem;
      display: flex;
      align-items: center;
    }
    .lumina-auth-input-group .form-control {
      background: transparent;
      border: 0;
      box-shadow: none !important;
      color: #0f172a;
      font-size: 0.9375rem;
      font-weight: 500;
      padding: 0.65rem 0.75rem 0.65rem 0;
      height: auto;
    }
    .lumina-auth-input-group .form-control::placeholder {
      color: #94a3b8;
      font-weight: 400;
    }
    .lumina-pwd-toggle {
      background: transparent;
      border: 0;
      color: #64748b;
      padding: 0 0.9rem;
      min-width: 44px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: color 0.15s ease;
    }
    .lumina-pwd-toggle:hover,
    .lumina-pwd-toggle:focus {
      color: #324cdd;
      outline: none;
    }
    .lumina-auth-btn {
      min-height: 46px;
      font-size: 0.95rem;
      font-weight: 700;
      border-radius: 0.5rem;
      letter-spacing: 0.02em;
    }
  </style>
</head>

<body class="bg-default">
  <div class="main-content">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
          <div class="card lumina-auth-card border-0 mb-0">
            <div class="card-body px-lg-5 py-lg-5">
              <div class="text-center mb-4">
                <h1 class="lumina-auth-brand"><?= html_escape(SHORT_SITE_URL) ?></h1>
                <div class="lumina-auth-subtitle"><?= html_escape(SITE_URL) ?></div>
              </div>
              <form role="form" id="form-login">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <div class="form-group mb-3">
                  <label class="lumina-auth-label" for="login-username">Username atau Email</label>
                  <div class="lumina-auth-input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="ni ni-circle-08"></i></span>
                    </div>
                    <input class="form-control" id="login-username" placeholder="Masukkan username atau email" type="text" name="username" required autocomplete="username">
                  </div>
                </div>
                <div class="form-group mb-4">
                  <label class="lumina-auth-label" for="login-password">Kata Sandi</label>
                  <div class="lumina-auth-input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
                    </div>
                    <input class="form-control" id="login-password" placeholder="Masukkan kata sandi" type="password" name="password" required autocomplete="current-password">
                    <button type="button" class="lumina-pwd-toggle" id="toggle-login-password" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                      <i class="fas fa-eye" aria-hidden="true"></i>
                    </button>
                  </div>
                </div>
                <div class="text-center">
                  <button type="submit" id="btn-login" class="btn btn-primary btn-block lumina-auth-btn my-2">Masuk</button>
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
      $('#toggle-login-password').on('click', function() {
        var $pwd = $('#login-password');
        var $icon = $(this).find('i');
        var isHidden = $pwd.attr('type') === 'password';
        $pwd.attr('type', isHidden ? 'text' : 'password');
        $icon.toggleClass('fa-eye', !isHidden).toggleClass('fa-eye-slash', isHidden);
        var label = isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
        $(this).attr('aria-label', label).attr('title', label);
      });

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

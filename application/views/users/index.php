    <div class="container-fluid mt--6">
      <?php if ($this->session->flashdata('lumina_ok')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
      <?php elseif ($this->session->flashdata('lumina_err')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
      <?php endif; ?>

      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <p class="text-sm mb-0" style="color: #475569;">Daftar akun pengguna dan hak akses sistem.</p>
          </div>
          <div class="d-flex flex-wrap align-items-center no-print" style="gap: 0.5rem;">
            <?php if (rbac_can('manajemen_user', 'tambah')): ?>
              <a href="<?= site_url('Users/form') ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah User
              </a>
            <?php endif; ?>
            <?php if (rbac_can('manajemen_user', 'print')): ?>
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
              </button>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-body">
          <?php if (empty($rows)): ?>
            <div class="text-center py-4" style="color: #475569;">
              <p class="mb-0">Belum ada pengguna terdaftar.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-items-center">
                <thead class="thead-light">
                  <tr>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Login Terakhir</th>
                    <?php if (rbac_can('manajemen_user', 'ubah')): ?>
                      <th class="no-print">Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rows as $r): ?>
                    <?php
                      $is_owner = strtolower((string) $r['kode_role']) === 'owner';
                      $is_self = (int) $r['id'] === (int) $this->session->userdata('user_id');
                      $can_toggle = ! $is_owner && ! $is_self;
                    ?>
                    <tr data-user-row="<?= (int) $r['id'] ?>">
                      <td><?= html_escape($r['username']) ?></td>
                      <td><?= html_escape($r['nama_lengkap']) ?></td>
                      <td><?= html_escape($r['email'] ? $r['email'] : '-') ?></td>
                      <td><?= html_escape($r['nama_role']) ?></td>
                      <td>
                        <span class="badge <?= (int) $r['aktif'] === 1 ? 'badge-success' : 'badge-danger' ?>" data-user-status-badge="<?= (int) $r['id'] ?>">
                          <?= (int) $r['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                      </td>
                      <td><?= $r['login_terakhir'] ? date('d/m/Y H:i', strtotime($r['login_terakhir'])) : '-' ?></td>
                      <?php if (rbac_can('manajemen_user', 'ubah')): ?>
                        <td class="no-print">
                          <button type="button"
                            class="lumina-action-eye-btn"
                            aria-label="Aksi untuk <?= html_escape($r['username']) ?>"
                            aria-expanded="false"
                            data-user-id="<?= (int) $r['id'] ?>"
                            data-user-name="<?= html_escape($r['username']) ?>"
                            data-user-aktif="<?= (int) $r['aktif'] ?>"
                            data-can-toggle="<?= $can_toggle ? '1' : '0' ?>"
                            data-edit-url="<?= site_url('Users/form/' . (int) $r['id']) ?>"
                            data-toggle-url="<?= site_url('Users/toggle_status/' . (int) $r['id']) ?>">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                          </button>
                        </td>
                      <?php endif; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <?php if (rbac_can('manajemen_user', 'ubah')): ?>
      <form id="form-user-toggle" method="post" action="" class="d-none">
        <input type="hidden" id="user-csrf-token" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      </form>
      <div id="lumina-user-action-popover" class="lumina-action-popover" role="menu" aria-hidden="true">
        <button type="button" class="lumina-action-popover-item" id="lumina-user-action-toggle" role="menuitem">
          <i class="fas fa-ban" aria-hidden="true"></i>
          <span>Nonaktifkan</span>
        </button>
        <a href="#" class="lumina-action-popover-item" id="lumina-user-action-edit" role="menuitem">
          <i class="fas fa-edit" aria-hidden="true"></i>
          <span>Edit</span>
        </a>
      </div>
      <script>
        (function() {
          var popover = document.getElementById('lumina-user-action-popover');
          var toggleActionBtn = document.getElementById('lumina-user-action-toggle');
          var editActionLink = document.getElementById('lumina-user-action-edit');
          var csrfInput = document.getElementById('user-csrf-token');
          var container = document.querySelector('.main-content > .container-fluid.mt--6') || document.querySelector('.container-fluid.mt--6');
          if (!popover || !toggleActionBtn || !editActionLink || !csrfInput) return;

          var activeBtn = null;
          var activePayload = null;

          function showInlineBanner(type, message) {
            if (!container) return;
            container.querySelectorAll('.lumina-dynamic-alert').forEach(function(el) {
              if (el.parentNode) el.parentNode.removeChild(el);
            });
            var alertEl = document.createElement('div');
            alertEl.className = 'alert alert-' + (type === 'danger' ? 'danger' : 'success') + ' alert-dismissible pr-5 lumina-dynamic-alert';
            alertEl.setAttribute('role', type === 'danger' ? 'alert' : 'status');
            alertEl.textContent = message;

            var closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'close';
            closeBtn.setAttribute('aria-label', 'Tutup');
            closeBtn.innerHTML = '<span aria-hidden="true">&times;</span>';
            alertEl.appendChild(closeBtn);
            container.insertBefore(alertEl, container.firstChild);

            var dismissed = false;
            var dismiss = function() {
              if (dismissed || !alertEl.parentNode) return;
              dismissed = true;
              alertEl.style.transition = 'opacity 0.35s ease, max-height 0.35s ease, margin 0.35s ease, padding 0.35s ease';
              alertEl.style.overflow = 'hidden';
              alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
              requestAnimationFrame(function() {
                alertEl.style.opacity = '0';
                alertEl.style.maxHeight = '0';
                alertEl.style.marginTop = '0';
                alertEl.style.marginBottom = '0';
                alertEl.style.paddingTop = '0';
                alertEl.style.paddingBottom = '0';
              });
              setTimeout(function() {
                if (alertEl.parentNode) alertEl.parentNode.removeChild(alertEl);
              }, 380);
            };
            closeBtn.addEventListener('click', dismiss);
            setTimeout(dismiss, 4500);
          }

          function closePopover() {
            popover.classList.remove('is-open');
            popover.setAttribute('aria-hidden', 'true');
            if (activeBtn) {
              activeBtn.setAttribute('aria-expanded', 'false');
              activeBtn = null;
            }
          }

          function openPopover(btn) {
            var isAktif = btn.dataset.userAktif === '1';
            var canToggle = btn.dataset.canToggle === '1';
            activePayload = {
              btn: btn,
              userId: btn.dataset.userId || '',
              username: btn.dataset.userName || '',
              isAktif: isAktif,
              canToggle: canToggle,
              toggleUrl: btn.dataset.toggleUrl || '',
              editUrl: btn.dataset.editUrl || '#'
            };

            editActionLink.setAttribute('href', activePayload.editUrl);
            if (canToggle) {
              toggleActionBtn.style.display = 'flex';
              toggleActionBtn.classList.toggle('is-danger', isAktif);
              toggleActionBtn.classList.toggle('is-success', !isAktif);
              toggleActionBtn.innerHTML = isAktif
                ? '<i class="fas fa-user-slash" aria-hidden="true"></i><span>Nonaktifkan</span>'
                : '<i class="fas fa-user-check" aria-hidden="true"></i><span>Aktifkan</span>';
            } else {
              toggleActionBtn.style.display = 'none';
            }

            popover.classList.add('is-open');
            popover.setAttribute('aria-hidden', 'false');

            var rect = btn.getBoundingClientRect();
            var popRect = popover.getBoundingClientRect();
            var top = rect.bottom + 6;
            if (top + popRect.height > window.innerHeight - 12) {
              top = Math.max(12, rect.top - popRect.height - 6);
            }
            var left = Math.min(window.innerWidth - popRect.width - 12, Math.max(12, rect.right - popRect.width));
            popover.style.top = top + 'px';
            popover.style.left = left + 'px';

            if (activeBtn && activeBtn !== btn) {
              activeBtn.setAttribute('aria-expanded', 'false');
            }
            activeBtn = btn;
            btn.setAttribute('aria-expanded', 'true');
          }

          document.querySelectorAll('.lumina-action-eye-btn').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
              e.stopPropagation();
              if (activeBtn === btn && popover.classList.contains('is-open')) {
                closePopover();
              } else {
                openPopover(btn);
              }
            });
          });

          toggleActionBtn.addEventListener('click', function() {
            if (!activePayload || !activePayload.canToggle) return;
            var payload = activePayload;
            closePopover();

            var actionLabel = payload.isAktif ? 'Nonaktifkan User?' : 'Aktifkan User?';
            var actionMessage = payload.isAktif
              ? 'Akun "' + payload.username + '" tidak akan dapat login ke sistem sampai diaktifkan kembali.'
              : 'Akun "' + payload.username + '" akan diizinkan kembali untuk login ke sistem.';

            if (window.LuminaConfirm && typeof window.LuminaConfirm.open === 'function') {
              window.LuminaConfirm.open({
                title: actionLabel,
                message: actionMessage,
                confirmText: payload.isAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan',
                cancelText: 'Batal',
                variant: payload.isAktif ? 'danger' : 'primary',
                keepOpenOnConfirm: true,
                onConfirm: function() {
                  window.LuminaConfirm.setLoading(true, 'Memproses...');

                  var body = encodeURIComponent(csrfInput.name) + '=' + encodeURIComponent(csrfInput.value);
                  fetch(payload.toggleUrl, {
                    method: 'POST',
                    headers: {
                      'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                      'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: body
                  })
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                      if (data && data.csrf_hash) {
                        csrfInput.value = data.csrf_hash;
                      }
                      window.LuminaConfirm.close();

                      if (!data || data.status !== 'success') {
                        showInlineBanner('danger', (data && data.message) ? data.message : 'Gagal memperbarui status user.');
                        return;
                      }

                      var nextAktif = parseInt(data.aktif, 10) === 1;
                      payload.btn.dataset.userAktif = nextAktif ? '1' : '0';
                      var badge = document.querySelector('[data-user-status-badge="' + payload.userId + '"]');
                      if (badge) {
                        badge.className = 'badge ' + (nextAktif ? 'badge-success' : 'badge-danger');
                        badge.textContent = nextAktif ? 'Aktif' : 'Nonaktif';
                      }
                      showInlineBanner('success', data.message || 'Status user berhasil diperbarui.');
                    })
                    .catch(function() {
                      window.LuminaConfirm.close();
                      showInlineBanner('danger', 'Terjadi kesalahan jaringan saat memperbarui status user.');
                    });
                }
              });
            }
          });

          document.addEventListener('click', function(e) {
            if (popover.classList.contains('is-open') && !popover.contains(e.target)) {
              closePopover();
            }
          });
          document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closePopover();
          });
          window.addEventListener('scroll', closePopover, true);
        })();
      </script>
    <?php endif; ?>

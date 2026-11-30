      <footer class="footer pt-2">
        <div class="row align-items-center justify-content-lg-between">
          <div class="col-lg-6">
            <div class="copyright text-center text-lg-left" style="color: #475569;">
              &copy; <?= date('Y') ?> <strong style="color: #0f172a;"><?= SHORT_SITE_URL ?></strong> - <?= html_escape(SITE_URL) ?>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="text-center text-lg-right" style="color: #475569;">
              <small>Sistem Informasi Akuntansi UMKM</small>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </div>

  <script src="<?= site_url('assets/assets/vendor/jquery/dist/jquery.min.js') ?>"></script>
  <script src="<?= site_url('assets/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= site_url('assets/assets/vendor/js-cookie/js.cookie.js') ?>"></script>
  <script src="<?= site_url('assets/assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js') ?>"></script>
  <script src="<?= site_url('assets/assets/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js') ?>"></script>
  <script src="<?= site_url('assets/assets/vendor/bootstrap-notify/bootstrap-notify.min.js') ?>"></script>
  <script src="<?= site_url('assets/assets/js/argon.js?v=1.1.2') ?>"></script>
  <script>
    (function() {
      var body = document.body;
      var toggleBtn = document.getElementById('lumina-sidebar-toggle');
      var closeBtn = document.getElementById('lumina-sidebar-close');
      var storageKey = 'lumina_sidebar_state';
      var backdrop = null;

      function isDesktop() {
        return window.innerWidth >= 1200;
      }

      function removeBackdrop() {
        if (backdrop && backdrop.parentNode) {
          backdrop.parentNode.removeChild(backdrop);
        }
        backdrop = null;
      }

      function closeMobileSidebar() {
        body.classList.remove('lumina-sidebar-mobile-open');
        removeBackdrop();
      }

      function openMobileSidebar() {
        body.classList.add('lumina-sidebar-mobile-open');
        if (!backdrop) {
          backdrop = document.createElement('div');
          backdrop.className = 'lumina-backdrop';
          backdrop.addEventListener('click', closeMobileSidebar);
          body.appendChild(backdrop);
        }
      }

      // Aktifkan tooltip hanya saat sidebar desktop berada pada mode ikon ringkas (collapsed)
      function syncSidebarTooltips() {
        if (typeof window.jQuery === 'undefined' || !window.jQuery.fn.tooltip) return;
        var collapsed = isDesktop() && body.classList.contains('lumina-sidebar-collapsed');
        var $links = window.jQuery('#sidenav-main [data-lumina-tip]');
        $links.tooltip('dispose');
        if (collapsed) {
          $links.each(function() {
            var el = window.jQuery(this);
            el.attr('data-original-title', el.attr('data-lumina-tip'));
          }).tooltip({
            container: 'body',
            placement: 'right',
            trigger: 'hover focus',
            boundary: 'window'
          });
        }
      }

      if (isDesktop() && localStorage.getItem(storageKey) === 'collapsed') {
        body.classList.add('lumina-sidebar-collapsed');
      }
      syncSidebarTooltips();

      if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
          if (isDesktop()) {
            var collapsed = body.classList.toggle('lumina-sidebar-collapsed');
            localStorage.setItem(storageKey, collapsed ? 'collapsed' : 'open');
            syncSidebarTooltips();
          } else if (body.classList.contains('lumina-sidebar-mobile-open')) {
            closeMobileSidebar();
          } else {
            openMobileSidebar();
          }
        });
      }

      if (closeBtn) {
        closeBtn.addEventListener('click', closeMobileSidebar);
      }

      window.addEventListener('resize', function() {
        if (isDesktop()) {
          closeMobileSidebar();
        }
        syncSidebarTooltips();
      });

      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && body.classList.contains('lumina-sidebar-mobile-open')) {
          closeMobileSidebar();
          if (toggleBtn) toggleBtn.focus();
        }
      });

      document.querySelectorAll('form.lumina-submit-lock').forEach(function(frm) {
        frm.addEventListener('submit', function() {
          var btn = frm.querySelector('button[type="submit"]');
          if (btn && !btn.disabled) {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
          }
        });
      });
    })();
  </script>
</body>
</html>

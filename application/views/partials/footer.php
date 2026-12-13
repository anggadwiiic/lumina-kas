      <footer class="footer pt-2">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6">
              <div class="copyright text-center text-lg-left" style="color: #475569;">
                &copy; <?= date('Y') ?> <strong style="color: #0f172a;"><?= SHORT_SITE_URL ?></strong> - <?= html_escape(SITE_URL) ?>
              </div>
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
          var desktopToggleBtn = document.getElementById('lumina-sidebar-desktop-toggle');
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
          if (desktopToggleBtn) {
            desktopToggleBtn.setAttribute('aria-expanded', body.classList.contains('lumina-sidebar-collapsed') ? 'false' : 'true');
          }
          syncSidebarTooltips();

          // Pertahankan posisi scroll sidebar antar perpindahan halaman agar menu yang diklik tetap terlihat
          var sidebarScroll = document.querySelector('.lumina-sidebar-scroll');
          var scrollStorageKey = 'lumina_sidebar_scroll_top';
          if (sidebarScroll) {
            var savedScrollTop = parseInt(sessionStorage.getItem(scrollStorageKey) || '', 10);
            if (!isNaN(savedScrollTop) && savedScrollTop >= 0) {
              sidebarScroll.scrollTop = savedScrollTop;
            }
            var activeNavLink = sidebarScroll.querySelector('.lumina-sidebar-link.active');
            if (activeNavLink) {
              var linkTop = activeNavLink.offsetTop;
              var linkBottom = linkTop + activeNavLink.offsetHeight;
              var viewTop = sidebarScroll.scrollTop;
              var viewBottom = viewTop + sidebarScroll.clientHeight;
              if (linkTop < viewTop || linkBottom > viewBottom) {
                activeNavLink.scrollIntoView({
                  block: 'nearest'
                });
              }
            }
            var saveSidebarScroll = function() {
              sessionStorage.setItem(scrollStorageKey, String(sidebarScroll.scrollTop));
            };
            sidebarScroll.addEventListener('scroll', saveSidebarScroll, {
              passive: true
            });
            sidebarScroll.querySelectorAll('.lumina-sidebar-link').forEach(function(link) {
              link.addEventListener('click', saveSidebarScroll);
            });
          }

          // Aktifkan kembali transisi halus setelah frame pertama selesai dirender
          window.requestAnimationFrame(function() {
            window.requestAnimationFrame(function() {
              body.classList.remove('lumina-preload');
            });
          });

          if (desktopToggleBtn) {
            desktopToggleBtn.addEventListener('click', function() {
              if (!isDesktop()) return;
              var collapsed = body.classList.toggle('lumina-sidebar-collapsed');
              localStorage.setItem(storageKey, collapsed ? 'collapsed' : 'open');
              desktopToggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
              syncSidebarTooltips();
            });
          }

          document.querySelectorAll('.lumina-sidebar-acc-btn').forEach(function(accBtn) {
            accBtn.addEventListener('click', function(e) {
              if (isDesktop() && body.classList.contains('lumina-sidebar-collapsed')) {
                e.preventDefault();
                e.stopPropagation();
                body.classList.remove('lumina-sidebar-collapsed');
                localStorage.setItem(storageKey, 'open');
                if (desktopToggleBtn) {
                  desktopToggleBtn.setAttribute('aria-expanded', 'true');
                }
                syncSidebarTooltips();
                var targetSel = accBtn.getAttribute('data-target');
                var targetEl = targetSel ? document.querySelector(targetSel) : null;
                if (targetEl && typeof window.jQuery !== 'undefined' && window.jQuery.fn.collapse) {
                  window.jQuery(targetEl).collapse('show');
                }
              }
            });
          });

          if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
              if (body.classList.contains('lumina-sidebar-mobile-open')) {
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

          /**
           * LuminaConfirm: Modal konfirmasi terpadu pengganti dialog bawaan browser.
           */
          var confirmBackdrop = document.createElement('div');
          confirmBackdrop.className = 'lumina-confirm-backdrop no-print';
          confirmBackdrop.setAttribute('role', 'dialog');
          confirmBackdrop.setAttribute('aria-modal', 'true');
          confirmBackdrop.innerHTML =
            '<div class="lumina-confirm-dialog is-primary">' +
            '<div class="lumina-confirm-ring"><div class="lumina-confirm-badge"><i class="fas fa-info" aria-hidden="true"></i></div></div>' +
            '<div class="lumina-confirm-title" id="lumina-confirm-title"></div>' +
            '<div class="lumina-confirm-message" id="lumina-confirm-msg"></div>' +
            '<div class="lumina-confirm-actions">' +
            '<button type="button" class="btn btn-outline-secondary btn-sm" id="lumina-confirm-cancel"></button>' +
            '<button type="button" class="btn btn-primary btn-sm" id="lumina-confirm-ok"></button>' +
            '</div>' +
            '</div>';
          document.body.appendChild(confirmBackdrop);

          var confirmDialog = confirmBackdrop.querySelector('.lumina-confirm-dialog');
          var confirmIcon = confirmBackdrop.querySelector('.lumina-confirm-badge i');
          var confirmTitleEl = document.getElementById('lumina-confirm-title');
          var confirmMsgEl = document.getElementById('lumina-confirm-msg');
          var confirmCancelBtn = document.getElementById('lumina-confirm-cancel');
          var confirmOkBtn = document.getElementById('lumina-confirm-ok');
          var confirmCallback = null;
          var cancelCallback = null;
          var keepOpenOnConfirm = false;
          var isConfirmBusy = false;

          function setConfirmLoading(loading, text) {
            isConfirmBusy = !!loading;
            confirmOkBtn.disabled = isConfirmBusy;
            confirmCancelBtn.disabled = isConfirmBusy;
            if (isConfirmBusy) {
              confirmOkBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i>' + (text || 'Memproses...');
            }
          }

          function closeConfirm(runCancel) {
            if (isConfirmBusy && runCancel) return;
            confirmBackdrop.classList.remove('is-open');
            setConfirmLoading(false);
            var cb = cancelCallback;
            confirmCallback = null;
            cancelCallback = null;
            keepOpenOnConfirm = false;
            if (runCancel && typeof cb === 'function') cb();
          }

          confirmCancelBtn.addEventListener('click', function() {
            closeConfirm(true);
          });
          confirmBackdrop.addEventListener('mousedown', function(ev) {
            if (ev.target === confirmBackdrop) closeConfirm(true);
          });
          confirmOkBtn.addEventListener('click', function() {
            if (isConfirmBusy) return;
            var cb = confirmCallback;
            if (keepOpenOnConfirm) {
              if (typeof cb === 'function') cb();
              return;
            }
            confirmBackdrop.classList.remove('is-open');
            confirmCallback = null;
            cancelCallback = null;
            if (typeof cb === 'function') cb();
          });
          document.addEventListener('keydown', function(ev) {
            if (ev.key === 'Escape' && confirmBackdrop.classList.contains('is-open')) {
              closeConfirm(true);
            }
          });

          function openConfirm(opts) {
            var o = opts || {};
            var variant = o.variant || 'primary';
            confirmDialog.className = 'lumina-confirm-dialog is-' + variant;
            setConfirmLoading(false);

            if (variant === 'danger') {
              confirmIcon.className = 'fas fa-exclamation';
              confirmOkBtn.className = 'btn btn-danger btn-sm';
            } else if (variant === 'warning') {
              confirmIcon.className = 'fas fa-exclamation-triangle';
              confirmOkBtn.className = 'btn btn-warning btn-sm';
            } else {
              confirmIcon.className = 'fas fa-check';
              confirmOkBtn.className = 'btn btn-primary btn-sm';
            }

            confirmTitleEl.textContent = o.title || 'Konfirmasi';
            confirmMsgEl.textContent = o.message || 'Apakah Anda yakin ingin melanjutkan?';
            confirmCancelBtn.textContent = o.cancelText || 'Batal';
            confirmOkBtn.textContent = o.confirmText || 'Ya, Lanjutkan';

            confirmCallback = o.onConfirm || null;
            cancelCallback = o.onCancel || null;
            keepOpenOnConfirm = !!o.keepOpenOnConfirm;
            confirmBackdrop.classList.add('is-open');
            setTimeout(function() {
              (variant === 'danger' ? confirmCancelBtn : confirmOkBtn).focus();
            }, 20);
          }

          window.LuminaConfirm = {
            open: openConfirm,
            show: openConfirm,
            setLoading: setConfirmLoading,
            close: function() {
              isConfirmBusy = false;
              closeConfirm(false);
            }
          };

          // Konfirmasi pop-up otomatis untuk form simpan maupun form hapus destruktif
          document.querySelectorAll('form.lumina-submit-lock, form[data-confirm-title]').forEach(function(frm) {
            if (frm.dataset.noConfirm === 'true') {
              frm.addEventListener('submit', function() {
                var btn = frm.querySelector('button[type="submit"]');
                if (btn && !btn.disabled) {
                  btn.disabled = true;
                  btn.textContent = 'Menyimpan...';
                }
              });
              return;
            }

            frm.addEventListener('submit', function(ev) {
              if (frm.dataset.confirmed === '1') {
                var btn = frm.querySelector('button[type="submit"]');
                if (btn && !btn.disabled) {
                  btn.disabled = true;
                  btn.textContent = frm.dataset.loadingText || 'Menyimpan...';
                }
                return;
              }

              ev.preventDefault();
              var isDelete = frm.dataset.confirmVariant === 'danger';
              window.LuminaConfirm.open({
                variant: frm.dataset.confirmVariant || 'primary',
                title: frm.dataset.confirmTitle || (isDelete ? 'Hapus data ini?' : 'Simpan perubahan data?'),
                message: frm.dataset.confirmMessage || (isDelete ? 'Data yang dihapus tidak dapat dikembalikan.' : 'Pastikan data dan nominal yang diisi sudah sesuai sebelum disimpan.'),
                cancelText: frm.dataset.cancelText || 'Periksa Lagi',
                confirmText: frm.dataset.confirmText || (isDelete ? 'Ya, Hapus' : 'Ya, Simpan'),
                onConfirm: function() {
                  frm.dataset.confirmed = '1';
                  if (typeof frm.requestSubmit === 'function') {
                    frm.requestSubmit();
                  } else {
                    frm.submit();
                  }
                }
              });
            });
          });

          /**
           * LuminaSelect: Menggantikan dropdown bawaan browser dengan combobox modern single-box
           * (pencarian langsung pada kotak utama tanpa kotak search ganda).
           */
          var openSelectInstance = null;

          function closeActiveSelect() {
            if (openSelectInstance) {
              openSelectInstance.close();
            }
          }

          function buildLuminaSelect(selectEl) {
            if (!selectEl || selectEl.dataset.nativeSelect === 'true') return;
            if (selectEl._luminaSelect) {
              selectEl._luminaSelect.rebuild();
              return;
            }

            var wrap = document.createElement('div');
            wrap.className = 'lumina-select-wrap';
            selectEl.parentNode.insertBefore(wrap, selectEl);
            wrap.appendChild(selectEl);
            selectEl.classList.add('lumina-select-native');
            selectEl.tabIndex = -1;

            var control = document.createElement('div');
            control.className = 'lumina-select-control';

            var input = document.createElement('input');
            input.type = 'text';
            input.autocomplete = 'off';
            input.className = 'form-control lumina-select-input' + (selectEl.classList.contains('form-control-sm') ? ' form-control-sm' : '');
            input.setAttribute('role', 'combobox');
            input.setAttribute('aria-expanded', 'false');

            var caret = document.createElement('span');
            caret.className = 'lumina-select-caret';
            caret.innerHTML = '<i class="fas fa-chevron-down" aria-hidden="true"></i>';

            control.appendChild(input);
            control.appendChild(caret);
            wrap.appendChild(control);

            var menu = document.createElement('div');
            menu.className = 'lumina-select-menu';
            document.body.appendChild(menu);

            var items = [];
            var isSearchable = false;
            var isOpen = false;
            var highlightedIdx = -1;

            function collectItems() {
              items = [];
              var hasGroups = selectEl.querySelectorAll('optgroup').length > 0;
              var children = Array.prototype.slice.call(selectEl.children);
              var realCount = 0;

              children.forEach(function(node) {
                if (node.tagName === 'OPTGROUP') {
                  var groupLabel = node.getAttribute('label') || '';
                  var opts = Array.prototype.slice.call(node.children);
                  if (opts.length > 0) {
                    items.push({
                      type: 'group',
                      label: groupLabel
                    });
                    opts.forEach(function(o) {
                      if (o.value !== '') realCount++;
                      items.push({
                        type: 'option',
                        value: o.value,
                        label: o.textContent.trim(),
                        group: groupLabel
                      });
                    });
                  }
                } else if (node.tagName === 'OPTION') {
                  if (node.value !== '') realCount++;
                  items.push({
                    type: 'option',
                    value: node.value,
                    label: node.textContent.trim(),
                    group: ''
                  });
                }
              });

              // Hanya aktifkan mode ketik jika ditandai eksplisit (data-searchable="true")
              // agar dropdown pendek, filter, dan sort tidak memunculkan keyboard di mobile.
              isSearchable = (selectEl.dataset.searchable === 'true');
              wrap.classList.toggle('is-searchable', isSearchable);
              input.readOnly = !isSearchable;
              input.inputMode = isSearchable ? 'text' : 'none';
            }

            function syncInputLabel() {
              var opt = selectEl.options[selectEl.selectedIndex];
              if (opt && opt.value !== '') {
                input.value = opt.textContent.trim();
              } else {
                input.value = '';
                input.placeholder = (opt ? opt.textContent.trim() : '') || selectEl.getAttribute('data-placeholder') || 'Pilih...';
              }
            }

            /**
             * Menempatkan menu dropdown agar tetap muat di dalam viewport
             * tanpa terpotong di tepi bawah atau atas layar.
             */
            function positionMenu() {
              var rect = wrap.getBoundingClientRect();
              menu.style.left = rect.left + 'px';
              menu.style.width = Math.max(rect.width, 180) + 'px';
              var spaceBelow = window.innerHeight - rect.bottom - 12;
              var spaceAbove = rect.top - 12;
              if (spaceBelow < 180 && spaceAbove > spaceBelow) {
                menu.style.top = 'auto';
                menu.style.bottom = (window.innerHeight - rect.top + 4) + 'px';
                menu.style.maxHeight = Math.max(120, Math.min(280, spaceAbove - 4)) + 'px';
              } else {
                menu.style.bottom = 'auto';
                menu.style.top = (rect.bottom + 4) + 'px';
                menu.style.maxHeight = Math.max(120, Math.min(280, spaceBelow - 4)) + 'px';
              }
            }

            function renderMenu(filterText) {
              var q = (filterText || '').toLowerCase().trim();
              menu.innerHTML = '';
              highlightedIdx = -1;

              var renderedOptions = [];
              var currentGroupHeader = null;
              var groupHasVisible = false;

              items.forEach(function(entry) {
                if (entry.type === 'group') {
                  currentGroupHeader = document.createElement('div');
                  currentGroupHeader.className = 'lumina-select-group';
                  currentGroupHeader.textContent = entry.label;
                  groupHasVisible = false;
                  menu.appendChild(currentGroupHeader);
                  return;
                }

                if (q === '' && entry.value === '' && selectEl.required) return;
                if (q !== '' && entry.value === '') return;
                if (q !== '' && entry.label.toLowerCase().indexOf(q) === -1 && entry.group.toLowerCase().indexOf(q) === -1) {
                  return;
                }

                if (currentGroupHeader && !groupHasVisible) {
                  groupHasVisible = true;
                }

                var optEl = document.createElement('div');
                optEl.className = 'lumina-select-option' + (selectEl.value === entry.value ? ' is-selected' : '');
                optEl.textContent = entry.label;
                optEl.dataset.value = entry.value;
                optEl.addEventListener('mousedown', function(ev) {
                  ev.preventDefault();
                  selectValue(entry.value);
                });
                menu.appendChild(optEl);
                renderedOptions.push(optEl);
              });

              // Hapus header grup yang kosong setelah difilter
              menu.querySelectorAll('.lumina-select-group').forEach(function(hdr) {
                var next = hdr.nextElementSibling;
                if (!next || next.classList.contains('lumina-select-group')) {
                  hdr.remove();
                }
              });

              if (renderedOptions.length === 0) {
                var emptyEl = document.createElement('div');
                emptyEl.className = 'lumina-select-empty';
                emptyEl.textContent = 'Tidak ditemukan';
                menu.appendChild(emptyEl);
              }

              return renderedOptions;
            }

            function selectValue(val) {
              var changed = (selectEl.value !== val);
              selectEl.value = val;
              syncInputLabel();
              close();
              if (changed) {
                selectEl.dispatchEvent(new Event('change', {
                  bubbles: true
                }));
              }
            }

            function open(preserveSearch) {
              if (openSelectInstance && openSelectInstance !== api) {
                openSelectInstance.close();
              }
              collectItems();
              isOpen = true;
              openSelectInstance = api;
              wrap.classList.add('is-open');
              input.setAttribute('aria-expanded', 'true');
              positionMenu();
              menu.classList.add('is-open');
              if (!preserveSearch && isSearchable) {
                input.value = '';
              }
              renderMenu(isSearchable ? input.value : '');
            }

            function close() {
              if (!isOpen) return;
              isOpen = false;
              if (openSelectInstance === api) openSelectInstance = null;
              wrap.classList.remove('is-open');
              input.setAttribute('aria-expanded', 'false');
              menu.classList.remove('is-open');
              syncInputLabel();
            }

            caret.addEventListener('mousedown', function(ev) {
              ev.preventDefault();
              if (isOpen) {
                close();
                input.blur();
              } else {
                input.focus();
                open(false);
              }
            });

            input.addEventListener('mousedown', function(ev) {
              if (!isSearchable) {
                ev.preventDefault();
                if (isOpen) close();
                else {
                  input.focus();
                  open(false);
                }
              }
            });

            input.addEventListener('focus', function() {
              if (!isOpen) open(false);
            });

            input.addEventListener('input', function() {
              if (!isSearchable) return;
              if (!isOpen) open(true);
              renderMenu(input.value);
            });

            input.addEventListener('keydown', function(ev) {
              var opts = Array.prototype.slice.call(menu.querySelectorAll('.lumina-select-option'));
              if (ev.key === 'Escape') {
                close();
                input.blur();
                return;
              }
              if (ev.key === 'ArrowDown') {
                ev.preventDefault();
                if (!isOpen) {
                  open(false);
                  return;
                }
                if (opts.length === 0) return;
                highlightedIdx = (highlightedIdx + 1) % opts.length;
              } else if (ev.key === 'ArrowUp') {
                ev.preventDefault();
                if (!isOpen || opts.length === 0) return;
                highlightedIdx = (highlightedIdx - 1 + opts.length) % opts.length;
              } else if (ev.key === 'Enter' && isOpen) {
                ev.preventDefault();
                var target = (highlightedIdx >= 0 && opts[highlightedIdx]) ? opts[highlightedIdx] : opts[0];
                if (target) selectValue(target.dataset.value);
                return;
              } else {
                return;
              }

              opts.forEach(function(o, idx) {
                o.classList.toggle('is-highlighted', idx === highlightedIdx);
              });
              if (opts[highlightedIdx]) {
                opts[highlightedIdx].scrollIntoView({
                  block: 'nearest'
                });
              }
            });

            input.addEventListener('blur', function() {
              setTimeout(function() {
                if (!menu.matches(':hover')) close();
              }, 120);
            });

            selectEl.addEventListener('change', syncInputLabel);

            if (selectEl.form) {
              selectEl.form.addEventListener('reset', function() {
                setTimeout(syncInputLabel, 0);
              });
            }

            var api = {
              rebuild: function() {
                collectItems();
                syncInputLabel();
                if (isOpen) renderMenu('');
              },
              close: close
            };

            collectItems();
            syncInputLabel();
            selectEl._luminaSelect = api;
          }

          document.addEventListener('mousedown', function(ev) {
            if (openSelectInstance && !ev.target.closest('.lumina-select-wrap') && !ev.target.closest('.lumina-select-menu')) {
              closeActiveSelect();
            }
          });

          window.addEventListener('scroll', function(ev) {
            if (ev.target && ev.target.classList && ev.target.classList.contains('lumina-select-menu')) return;
            closeActiveSelect();
          }, true);
          window.addEventListener('resize', closeActiveSelect);

          window.LuminaSelect = {
            initAll: function(root) {
              (root || document).querySelectorAll('select:not([data-native-select])').forEach(buildLuminaSelect);
            },
            refresh: function(selectEl) {
              buildLuminaSelect(selectEl);
            }
          };

          /**
           * LuminaRupiah: Pemisah ribuan titik otomatis saat mengetik nominal sambil menjaga nilai mentah di input hidden.
           */
          function formatRibuan(digits) {
            if (digits === '') return '';
            var clean = String(digits).replace(/[^\d]/g, '');
            if (clean === '') return '';
            clean = clean.replace(/^0+(?=\d)/, '');
            return clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
          }

          function attachRupiahInput(el) {
            if (!el || el._luminaRupiahInit) return;
            el._luminaRupiahInit = true;

            var rawInput = null;
            if (el.dataset.rawTarget) {
              rawInput = document.getElementById(el.dataset.rawTarget);
            }
            if (!rawInput && el.name) {
              rawInput = document.createElement('input');
              rawInput.type = 'hidden';
              rawInput.name = el.name;
              el.removeAttribute('name');
              el.parentNode.insertBefore(rawInput, el.nextSibling);
            }

            el.type = 'text';
            el.setAttribute('inputmode', 'numeric');
            el._luminaRawInput = rawInput;

            var initDigits = String(el.value || '').split('.')[0].replace(/[^\d]/g, '');
            if (rawInput) rawInput.value = initDigits;
            el.value = formatRibuan(initDigits);
            el.dataset.initialDigits = initDigits;

            el.addEventListener('input', function() {
              var cursor = el.selectionStart || 0;
              var before = el.value.slice(0, cursor).replace(/[^\d]/g, '').length;
              var rawDigits = el.value.replace(/[^\d]/g, '');
              var formatted = formatRibuan(rawDigits);
              el.value = formatted;
              if (rawInput) rawInput.value = rawDigits;

              var pos = 0;
              var seenDigits = 0;
              while (pos < formatted.length && seenDigits < before) {
                if (/\d/.test(formatted.charAt(pos))) seenDigits++;
                pos++;
              }
              try {
                el.setSelectionRange(pos, pos);
              } catch (err) {}
            });

            if (el.form) {
              el.form.addEventListener('reset', function() {
                setTimeout(function() {
                  var d = el.dataset.initialDigits || '';
                  if (rawInput) rawInput.value = d;
                  el.value = formatRibuan(d);
                }, 0);
              });
            }
          }

          window.LuminaRupiah = {
            initAll: function(root) {
              (root || document).querySelectorAll('.lumina-rupiah').forEach(attachRupiahInput);
            },
            setValue: function(el, num) {
              if (!el) return;
              if (!el._luminaRupiahInit) attachRupiahInput(el);
              var raw = (num === '' || num === null || typeof num === 'undefined') ? '' : String(Math.round(Number(num) || 0));
              el.value = formatRibuan(raw);
              if (el._luminaRawInput) el._luminaRawInput.value = raw;
            },
            getValue: function(el) {
              if (!el) return 0;
              var raw = el._luminaRawInput ? el._luminaRawInput.value : el.value.replace(/[^\d]/g, '');
              return parseFloat(raw || '0') || 0;
            }
          };

          /**
           * LuminaTableTools: Menambahkan pencarian cepat & filter kategori modern ke seluruh tabel.
           */
          function initTableTools() {
            var filterKeywords = ['status', 'tipe', 'kode jurnal', 'jenis', 'posting', 'pos laporan', 'grup', 'pos saldo'];

            document.querySelectorAll('.card .table-responsive').forEach(function(wrapEl) {
              if (wrapEl.dataset.noTools === 'true' || wrapEl.previousElementSibling && wrapEl.previousElementSibling.classList.contains('lumina-table-toolbar')) {
                return;
              }
              var table = wrapEl.querySelector('table');
              if (!table || !table.tBodies || !table.tBodies[0]) return;

              var tbody = table.tBodies[0];
              var allRows = Array.prototype.slice.call(tbody.rows);
              if (allRows.length < 2) return;

              var filterableRows = allRows.filter(function(tr) {
                return !tr.classList.contains('lumina-row-subtotal') &&
                  !tr.classList.contains('lumina-row-grandtotal') &&
                  !tr.classList.contains('lumina-anchor-row');
              });
              if (filterableRows.length < 2) return;

              var headerRow = table.tHead && table.tHead.rows.length ? table.tHead.rows[table.tHead.rows.length - 1] : null;
              var filterColIdx = -1;
              var filterLabel = '';
              var distinctMap = {};
              var dateColIdx = -1;
              var sortTextColIdx = -1;
              var hasSubtotal = allRows.some(function(tr) {
                return tr.classList.contains('lumina-row-subtotal') || tr.classList.contains('lumina-row-grandtotal');
              });
              var headerNames = [];

              function parseIndoDate(text) {
                var m = String(text || '').trim().match(/^(\d{2})\/(\d{2})\/(\d{4})(?:\s+(\d{2}):(\d{2}))?/);
                if (!m) return null;
                var d = parseInt(m[1], 10);
                var mo = parseInt(m[2], 10) - 1;
                var y = parseInt(m[3], 10);
                var hasTime = (typeof m[4] !== 'undefined');
                var hh = hasTime ? parseInt(m[4], 10) : 0;
                var mm = hasTime ? parseInt(m[5], 10) : 0;
                var dt = new Date(y, mo, d, hh, mm, 0, 0);
                if (isNaN(dt.getTime())) return null;
                return {
                  ts: dt.getTime(),
                  y: y,
                  mo: mo,
                  d: d,
                  hasTime: hasTime
                };
              }

              if (headerRow) {
                Array.prototype.slice.call(headerRow.cells).forEach(function(th, idx) {
                  var hText = th.textContent.trim().toLowerCase();
                  headerNames.push(hText);

                  if (sortTextColIdx === -1 && hText !== 'no' && hText !== 'aksi' && hText !== '' && hText !== 'tanggal' && hText !== 'login terakhir') {
                    sortTextColIdx = idx;
                  }

                  if (dateColIdx === -1 && (hText === 'tanggal' || hText === 'tgl' || hText === 'login terakhir')) {
                    var hasValidDate = filterableRows.some(function(tr) {
                      return tr.cells[idx] && parseIndoDate(tr.cells[idx].textContent) !== null;
                    });
                    if (hasValidDate) dateColIdx = idx;
                  }

                  if (filterColIdx === -1 && filterKeywords.indexOf(hText) !== -1) {
                    var vals = {};
                    filterableRows.forEach(function(tr) {
                      if (tr.cells[idx] && tr.cells.length === headerRow.cells.length) {
                        var txt = tr.cells[idx].textContent.trim();
                        if (txt && txt !== '-') vals[txt] = true;
                      }
                    });
                    var keys = Object.keys(vals);
                    if (keys.length >= 2 && keys.length <= 10) {
                      filterColIdx = idx;
                      filterLabel = th.textContent.trim();
                      distinctMap = vals;
                    }
                  }
                });
              }

              var isLedgerTable = (headerNames.indexOf('saldo') !== -1 && headerNames.indexOf('debet') !== -1 && headerNames.indexOf('kredit') !== -1);
              var allowSortAndPeriod = !hasSubtotal && !isLedgerTable && wrapEl.dataset.noSort !== 'true';

              var toolbar = document.createElement('div');
              toolbar.className = 'lumina-table-toolbar no-print';

              var searchBox = document.createElement('div');
              searchBox.className = 'lumina-table-search-box';
              searchBox.innerHTML = '<i class="fas fa-search" aria-hidden="true"></i>';

              var searchInput = document.createElement('input');
              searchInput.type = 'text';
              searchInput.className = 'form-control form-control-sm lumina-table-search-input';
              searchInput.placeholder = 'Cari data di tabel...';
              searchInput.setAttribute('aria-label', 'Cari data di tabel');

              var clearBtn = document.createElement('button');
              clearBtn.type = 'button';
              clearBtn.className = 'lumina-table-clear';
              clearBtn.setAttribute('aria-label', 'Bersihkan pencarian');
              clearBtn.innerHTML = '&times;';

              searchBox.appendChild(searchInput);
              searchBox.appendChild(clearBtn);
              toolbar.appendChild(searchBox);

              var rightGroup = document.createElement('div');
              rightGroup.className = 'lumina-table-filters';

              var filterSelect = null;
              if (filterColIdx !== -1) {
                var filterWrap = document.createElement('div');
                filterWrap.className = 'lumina-table-filter-wrap';
                filterSelect = document.createElement('select');
                filterSelect.className = 'form-control form-control-sm';
                filterSelect.setAttribute('aria-label', 'Filter ' + filterLabel);

                var optAll = document.createElement('option');
                optAll.value = '';
                optAll.textContent = 'Semua ' + filterLabel;
                filterSelect.appendChild(optAll);

                Object.keys(distinctMap).sort().forEach(function(val) {
                  var opt = document.createElement('option');
                  opt.value = val;
                  opt.textContent = val;
                  filterSelect.appendChild(opt);
                });

                filterWrap.appendChild(filterSelect);
                rightGroup.appendChild(filterWrap);
              }

              var periodSelect = null;
              if (allowSortAndPeriod && dateColIdx !== -1) {
                var periodWrap = document.createElement('div');
                periodWrap.className = 'lumina-table-filter-wrap';
                periodSelect = document.createElement('select');
                periodSelect.className = 'form-control form-control-sm';
                periodSelect.setAttribute('aria-label', 'Filter rentang waktu');
                [{
                    val: 'all',
                    label: 'Semua Periode'
                  },
                  {
                    val: '24h',
                    label: 'Hari ini'
                  },
                  {
                    val: '7d',
                    label: '7 Hari Terakhir'
                  },
                  {
                    val: '30d',
                    label: '30 Hari Terakhir'
                  }
                ].forEach(function(item) {
                  var opt = document.createElement('option');
                  opt.value = item.val;
                  opt.textContent = item.label;
                  periodSelect.appendChild(opt);
                });
                periodWrap.appendChild(periodSelect);
                rightGroup.appendChild(periodWrap);
              }

              var sortSelect = null;
              if (allowSortAndPeriod && (dateColIdx !== -1 || sortTextColIdx !== -1)) {
                var sortWrap = document.createElement('div');
                sortWrap.className = 'lumina-table-filter-wrap';
                sortSelect = document.createElement('select');
                sortSelect.className = 'form-control form-control-sm';
                sortSelect.setAttribute('aria-label', 'Urutkan tabel');
                var sortOpts = (dateColIdx !== -1) ?
                  [{
                      val: 'newest',
                      label: 'Terbaru'
                    },
                    {
                      val: 'oldest',
                      label: 'Terlama'
                    }
                  ] :
                  [{
                      val: 'az',
                      label: 'A - Z'
                    },
                    {
                      val: 'za',
                      label: 'Z - A'
                    }
                  ];
                sortOpts.forEach(function(item) {
                  var opt = document.createElement('option');
                  opt.value = item.val;
                  opt.textContent = item.label;
                  sortSelect.appendChild(opt);
                });
                sortWrap.appendChild(sortSelect);
                rightGroup.appendChild(sortWrap);
              }

              var limitSelect = null;
              var displayWrap = null;
              if (filterableRows.length > 5) {
                displayWrap = document.createElement('div');
                displayWrap.className = 'lumina-table-display mb-0';
                var displayText = document.createElement('span');
                displayText.textContent = 'Tampilkan';
                displayWrap.appendChild(displayText);

                limitSelect = document.createElement('select');
                limitSelect.className = 'lumina-table-display-select';
                limitSelect.setAttribute('aria-label', 'Jumlah baris per halaman');
                [10, 25, 50, 100, 'all'].forEach(function(val) {
                  var opt = document.createElement('option');
                  opt.value = String(val);
                  opt.textContent = (val === 'all') ? 'Semua' : String(val);
                  limitSelect.appendChild(opt);
                });
                limitSelect.value = '10';
                displayWrap.appendChild(limitSelect);
              }

              var countPill = document.createElement('span');
              countPill.className = 'lumina-table-count';
              countPill.textContent = filterableRows.length + ' baris';

              if (rightGroup.children.length > 0) {
                toolbar.appendChild(rightGroup);
              }
              wrapEl.parentNode.insertBefore(toolbar, wrapEl);

              var paginationBar = document.createElement('div');
              paginationBar.className = 'lumina-table-pagination no-print';
              paginationBar.style.display = 'none';
              wrapEl.parentNode.insertBefore(paginationBar, wrapEl.nextSibling);

              var currentPage = 1;

              function renderPagination(totalMatched, pageSize, totalPages) {
                if (!limitSelect) {
                  paginationBar.style.display = 'none';
                  paginationBar.innerHTML = '';
                  return;
                }
                paginationBar.style.display = 'flex';
                paginationBar.innerHTML = '';

                var footerLeft = document.createElement('div');
                footerLeft.className = 'lumina-table-footer-left';
                if (displayWrap) {
                  footerLeft.appendChild(displayWrap);
                }

                var info = document.createElement('span');
                if (totalMatched === 0) {
                  info.textContent = 'Tidak ada baris yang cocok';
                } else if (pageSize === 0) {
                  info.textContent = 'Menampilkan 1 - ' + totalMatched + ' dari ' + totalMatched + ' baris';
                } else {
                  var startRow = ((currentPage - 1) * pageSize) + 1;
                  var endRow = Math.min(currentPage * pageSize, totalMatched);
                  info.textContent = 'Menampilkan ' + startRow + ' - ' + endRow + ' dari ' + totalMatched + ' baris';
                }
                footerLeft.appendChild(info);
                paginationBar.appendChild(footerLeft);

                if (pageSize === 0 || totalMatched <= pageSize) {
                  return;
                }

                var btns = document.createElement('div');
                btns.className = 'lumina-page-btns';

                function makeBtn(label, page, disabled, active, ariaLabel) {
                  var b = document.createElement('button');
                  b.type = 'button';
                  b.className = 'lumina-page-btn' + (active ? ' is-active' : '');
                  b.textContent = label;
                  if (ariaLabel) {
                    b.setAttribute('aria-label', ariaLabel);
                    b.title = ariaLabel;
                  }
                  b.disabled = !!disabled;
                  b.addEventListener('click', function() {
                    currentPage = page;
                    applyFilter(false);
                  });
                  return b;
                }

                btns.appendChild(makeBtn('«', 1, currentPage <= 1, false, 'Halaman pertama'));
                btns.appendChild(makeBtn('‹', currentPage - 1, currentPage <= 1, false, 'Halaman sebelumnya'));
                var startPage = Math.max(1, currentPage - 2);
                var endPage = Math.min(totalPages, startPage + 4);
                startPage = Math.max(1, endPage - 4);
                for (var p = startPage; p <= endPage; p++) {
                  btns.appendChild(makeBtn(String(p), p, false, p === currentPage));
                }
                btns.appendChild(makeBtn('›', currentPage + 1, currentPage >= totalPages, false, 'Halaman berikutnya'));
                btns.appendChild(makeBtn('»', totalPages, currentPage >= totalPages, false, 'Halaman terakhir'));
                paginationBar.appendChild(btns);
              }

              filterableRows.forEach(function(tr, idx) {
                tr.dataset.luminaOrigIdx = String(idx);
              });

              function sortTableRows() {
                if (!sortSelect) return;
                var mode = sortSelect.value;
                filterableRows.sort(function(a, b) {
                  var origDiff = (parseInt(a.dataset.luminaOrigIdx, 10) || 0) - (parseInt(b.dataset.luminaOrigIdx, 10) || 0);
                  if (dateColIdx !== -1 && (mode === 'newest' || mode === 'oldest')) {
                    var da = a.cells[dateColIdx] ? parseIndoDate(a.cells[dateColIdx].textContent) : null;
                    var db = b.cells[dateColIdx] ? parseIndoDate(b.cells[dateColIdx].textContent) : null;
                    var ta = da ? da.ts : -Infinity;
                    var tb = db ? db.ts : -Infinity;
                    if (ta === tb) return origDiff;
                    return (mode === 'newest') ? (tb - ta) : (ta - tb);
                  }
                  if (sortTextColIdx !== -1 && (mode === 'az' || mode === 'za')) {
                    var sa = a.cells[sortTextColIdx] ? a.cells[sortTextColIdx].textContent.trim().toLowerCase() : '';
                    var sb = b.cells[sortTextColIdx] ? b.cells[sortTextColIdx].textContent.trim().toLowerCase() : '';
                    var cmp = sa.localeCompare(sb, 'id');
                    if (cmp === 0) return origDiff;
                    return (mode === 'az') ? cmp : -cmp;
                  }
                  return origDiff;
                });
                var anchorNode = tbody.querySelector('.lumina-row-subtotal, .lumina-row-grandtotal, .lumina-anchor-row');
                filterableRows.forEach(function(tr) {
                  if (anchorNode) {
                    tbody.insertBefore(tr, anchorNode);
                  } else {
                    tbody.appendChild(tr);
                  }
                });
              }

              function matchesPeriod(tr, periodVal) {
                if (!periodVal || periodVal === 'all' || dateColIdx === -1) return true;
                var cell = tr.cells[dateColIdx];
                if (!cell) return false;
                var parsed = parseIndoDate(cell.textContent);
                if (!parsed) return false;
                var now = new Date();
                if (parsed.hasTime) {
                  var diffMs = now.getTime() - parsed.ts;
                  if (diffMs < 0) return true;
                  var maxMs = (periodVal === '24h') ? 86400000 : ((periodVal === '7d') ? 7 * 86400000 : 30 * 86400000);
                  return diffMs <= maxMs;
                }
                var todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate()).getTime();
                var rowDay = new Date(parsed.y, parsed.mo, parsed.d).getTime();
                var diffDays = Math.floor((todayStart - rowDay) / 86400000);
                if (diffDays < 0) return true;
                var maxDays = (periodVal === '24h') ? 0 : ((periodVal === '7d') ? 6 : 29);
                return diffDays <= maxDays;
              }

              function applyFilter(resetPage) {
                if (resetPage !== false) currentPage = 1;
                var q = searchInput.value.toLowerCase().trim();
                var fVal = filterSelect ? filterSelect.value : '';
                var pVal = periodSelect ? periodSelect.value : 'all';
                clearBtn.classList.toggle('is-visible', q !== '');

                var matchedRows = [];
                filterableRows.forEach(function(tr) {
                  var rowText = tr.textContent.toLowerCase();
                  tr.querySelectorAll('input:not([type="hidden"])').forEach(function(inp) {
                    rowText += ' ' + String(inp.value || '').toLowerCase();
                  });
                  var matchSearch = (q === '' || rowText.indexOf(q) !== -1);
                  var matchCol = true;
                  if (fVal !== '' && filterColIdx !== -1) {
                    var cell = tr.cells[filterColIdx];
                    matchCol = !!(cell && cell.textContent.trim() === fVal);
                  }
                  var matchTime = matchesPeriod(tr, pVal);
                  if (matchSearch && matchCol && matchTime) {
                    matchedRows.push(tr);
                  } else {
                    tr.style.display = 'none';
                  }
                });

                var rawLimit = limitSelect ? limitSelect.value : 'all';
                var pageSize = (rawLimit === 'all') ? 0 : (parseInt(rawLimit, 10) || 10);
                var totalMatched = matchedRows.length;
                var totalPages = (pageSize > 0) ? Math.max(1, Math.ceil(totalMatched / pageSize)) : 1;
                if (currentPage > totalPages) currentPage = totalPages;

                var startIdx = (pageSize > 0) ? (currentPage - 1) * pageSize : 0;
                var endIdx = (pageSize > 0) ? startIdx + pageSize : totalMatched;

                matchedRows.forEach(function(tr, idx) {
                  tr.style.display = (idx >= startIdx && idx < endIdx) ? '' : 'none';
                });

                countPill.textContent = (q !== '' || fVal !== '' || pVal !== 'all') ?
                  totalMatched + ' / ' + filterableRows.length + ' baris' :
                  filterableRows.length + ' baris';

                renderPagination(totalMatched, pageSize, totalPages);
              }

              searchInput.addEventListener('input', function() {
                applyFilter(true);
              });
              clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                applyFilter(true);
                searchInput.focus();
              });
              if (filterSelect) {
                filterSelect.addEventListener('change', function() {
                  applyFilter(true);
                });
              }
              if (periodSelect) {
                periodSelect.addEventListener('change', function() {
                  applyFilter(true);
                });
              }
              if (sortSelect) {
                sortSelect.addEventListener('change', function() {
                  sortTableRows();
                  applyFilter(true);
                });
                sortTableRows();
              }
              if (limitSelect) {
                limitSelect.addEventListener('change', function() {
                  applyFilter(true);
                });
                applyFilter(true);
              }
            });
          }

          /**
           * Auto-dismiss flash alert banner (sukses/error/peringatan) setelah 4,5 detik,
           * dijeda saat kursor diarahkan ke banner dan mendukung tombol tutup manual.
           * Jika halaman dimuat ulang dari bfcache/riwayat Back, flash alert langsung dihapus
           * agar tidak muncul kembali secara berulang.
           */
          function isBackForwardNavigation() {
            if (window.performance && window.performance.getEntriesByType) {
              var navEntries = window.performance.getEntriesByType('navigation');
              if (navEntries && navEntries.length && navEntries[0].type === 'back_forward') {
                return true;
              }
            }
            return !!(window.performance && window.performance.navigation && window.performance.navigation.type === 2);
          }

          function initAutoDismissAlerts() {
            var selector = '.container-fluid > .alert.alert-success, .container-fluid > .alert.alert-danger, .container-fluid > .alert.alert-warning';
            var isBackNav = isBackForwardNavigation();

            document.querySelectorAll(selector).forEach(function(alertEl) {
              if (alertEl.classList.contains('d-none') || alertEl.dataset.persist === 'true') {
                return;
              }
              if (isBackNav) {
                if (alertEl.parentNode) alertEl.parentNode.removeChild(alertEl);
                return;
              }
              if (alertEl.dataset.luminaAutoDismiss === '1') {
                return;
              }
              alertEl.dataset.luminaAutoDismiss = '1';

              if (!alertEl.querySelector('.close')) {
                alertEl.classList.add('alert-dismissible', 'pr-5');
                var closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.className = 'close';
                closeBtn.setAttribute('aria-label', 'Tutup');
                closeBtn.innerHTML = '<span aria-hidden="true">&times;</span>';
                closeBtn.addEventListener('click', function() {
                  dismissAlert(alertEl);
                });
                alertEl.appendChild(closeBtn);
              }

              var timerId = null;
              var dismissed = false;

              function dismissAlert(el) {
                if (dismissed || !el.parentNode) return;
                dismissed = true;
                if (timerId) clearTimeout(timerId);
                el.style.transition = 'opacity 0.35s ease, transform 0.35s ease, max-height 0.35s ease, margin 0.35s ease, padding 0.35s ease';
                el.style.overflow = 'hidden';
                el.style.maxHeight = el.offsetHeight + 'px';
                requestAnimationFrame(function() {
                  el.style.opacity = '0';
                  el.style.transform = 'translateY(-4px)';
                  el.style.maxHeight = '0';
                  el.style.marginTop = '0';
                  el.style.marginBottom = '0';
                  el.style.paddingTop = '0';
                  el.style.paddingBottom = '0';
                });
                setTimeout(function() {
                  if (el.parentNode) el.parentNode.removeChild(el);
                }, 380);
              }

              function startTimer(delay) {
                if (timerId) clearTimeout(timerId);
                timerId = setTimeout(function() {
                  dismissAlert(alertEl);
                }, delay);
              }

              alertEl.addEventListener('mouseenter', function() {
                if (timerId) clearTimeout(timerId);
              });
              alertEl.addEventListener('mouseleave', function() {
                if (!dismissed) startTimer(2000);
              });

              startTimer(4500);
            });
          }

          window.addEventListener('pageshow', function(event) {
            if (event.persisted || isBackForwardNavigation()) {
              document.querySelectorAll('.container-fluid > .alert[data-lumina-auto-dismiss="1"]').forEach(function(el) {
                if (el.parentNode) el.parentNode.removeChild(el);
              });
            }
          });

          initAutoDismissAlerts();
          window.LuminaRupiah.initAll();
          initTableTools();
          window.LuminaSelect.initAll();
        })();
      </script>
      </body>

      </html>
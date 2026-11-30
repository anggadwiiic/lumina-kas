    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
              <div>
                <h2 class="h3 mb-1" style="color: #0f172a;">
                  <?= $batal_trx ? 'Pembatalan Transaksi: ' . html_escape($batal_trx->id_transaksi) : 'Tambah Transaksi Baru' ?>
                </h2>
                <p class="text-sm mb-0" style="color: #475569;">
                  Pilih jenis transaksi terlebih dahulu. Kolom isian akan menyesuaikan secara otomatis.
                </p>
              </div>
              <a href="<?= site_url('Transaksi') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Riwayat
              </a>
            </div>
            <div class="card-body">
              <div id="trx-alert" class="alert d-none mb-3" role="alert" aria-live="polite"></div>
              <div id="trx-petunjuk" class="alert alert-info mb-3" role="status">
                Pilih jenis transaksi untuk melihat petunjuk pengisian.
              </div>

              <form id="form-transaksi">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                <div class="form-row">
                  <div class="col-md-3 col-sm-6 mb-3">
                    <label class="form-control-label text-xs" for="trx-tanggal">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" id="trx-tanggal" class="form-control form-control-sm" value="<?= html_escape($periode['tgl_lap']) ?>" required>
                  </div>
                  <div class="col-md-5 col-sm-6 mb-3">
                    <label class="form-control-label text-xs" for="trx-jenis">Jenis Transaksi</label>
                    <select name="jenis_transaksi_id" id="trx-jenis" class="form-control form-control-sm" required>
                      <option value="">-- Pilih Jenis Transaksi --</option>
                      <?php foreach ($meta['jenis_transaksi'] as $jt): ?>
                        <option value="<?= (int) $jt['id'] ?>"><?= (int) $jt['urutan'] ?>. <?= html_escape($jt['nama_jenis']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3" id="wrap-nominal">
                    <label class="form-control-label text-xs" for="trx-nominal">Nominal (Rp)</label>
                    <input type="number" step="1" min="0" name="nominal" id="trx-nominal" class="form-control form-control-sm" placeholder="0">
                  </div>
                </div>

                <div class="form-row">
                  <div class="col-md-6 mb-3">
                    <label class="form-control-label text-xs" for="trx-keterangan">Keterangan (atau Nama Aset jika beli aset)</label>
                    <input type="text" name="keterangan" id="trx-keterangan" class="form-control form-control-sm" maxlength="255" placeholder="Contoh: Penerimaan Jasa Dokumentasi Event" required>
                  </div>
                  <div class="col-md-3 col-sm-6 mb-3">
                    <label class="form-control-label text-xs" for="trx-bukti">No. Bukti (Opsional)</label>
                    <input type="text" name="no_bukti" id="trx-bukti" class="form-control form-control-sm" maxlength="60" placeholder="Mis. INV-077">
                  </div>
                  <div class="col-md-3 col-sm-6 mb-3">
                    <label class="form-control-label text-xs" for="trx-proyek">Proyek / Kegiatan (Opsional)</label>
                    <select name="proyek_id" id="trx-proyek" class="form-control form-control-sm">
                      <option value="">-- Tanpa Proyek --</option>
                      <?php foreach ($meta['proyek_list'] as $pr): ?>
                        <option value="<?= (int) $pr['id'] ?>"><?= html_escape($pr['nama_proyek']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>

                <div class="form-row">
                  <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-kas-bank">
                    <label class="form-control-label text-xs" for="trx-kas-bank">Kas / Bank</label>
                    <select name="kas_bank" id="trx-kas-bank" class="form-control form-control-sm">
                      <option value="">-- Pilih --</option>
                      <option value="Kas">Kas</option>
                      <option value="Bank">Bank</option>
                    </select>
                  </div>

                  <div class="col-md-4 col-sm-6 mb-3 d-none" id="wrap-rek-bank">
                    <label class="form-control-label text-xs" for="trx-rek-bank">Rekening Bank</label>
                    <select name="rekening_bank_id" id="trx-rek-bank" class="form-control form-control-sm">
                      <?php foreach ($meta['rekening_kas_bank'] as $rk): ?>
                        <?php if ($rk['jenis'] === 'Bank'): ?>
                          <option value="<?= (int) $rk['id'] ?>"><?= html_escape($rk['kode_akun'] . ' - ' . $rk['nama_akun'] . ($rk['keterangan'] ? ' (' . $rk['keterangan'] . ')' : '')) ?></option>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-5 mb-3 d-none" id="wrap-rincian">
                    <label class="form-control-label text-xs" for="trx-rincian" id="lbl-rincian">Rincian</label>
                    <select name="rincian_id" id="trx-rincian" class="form-control form-control-sm"></select>
                  </div>

                  <div class="col-md-5 mb-3 d-none" id="wrap-lawan">
                    <label class="form-control-label text-xs" for="trx-lawan" id="lbl-lawan">Akun Lawan / Tujuan</label>
                    <select name="akun_lawan_id" id="trx-lawan" class="form-control form-control-sm"></select>
                  </div>

                  <div class="col-md-4 col-sm-6 mb-3 d-none" id="wrap-pihak">
                    <label class="form-control-label text-xs" for="trx-pihak">Pihak (Pelanggan / Pemasok)</label>
                    <select name="kode_bantu_id" id="trx-pihak" class="form-control form-control-sm"></select>
                  </div>

                  <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-qty">
                    <label class="form-control-label text-xs" for="trx-qty">Jumlah (Unit)</label>
                    <input type="number" step="0.01" min="0" name="jumlah_unit" id="trx-qty" class="form-control form-control-sm" placeholder="0">
                    <small id="trx-stok-hint" class="d-block mt-1" style="color: #475569;"></small>
                  </div>

                  <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-tempo">
                    <label class="form-control-label text-xs" for="trx-tempo">Jatuh Tempo</label>
                    <input type="date" name="jatuh_tempo" id="trx-tempo" class="form-control form-control-sm">
                  </div>

                  <div class="col-md-5 mb-3 d-none" id="wrap-ref">
                    <label class="form-control-label text-xs" for="trx-ref" id="lbl-ref">Referensi</label>
                    <select name="ref_id" id="trx-ref" class="form-control form-control-sm"></select>
                  </div>
                </div>

                <div id="wrap-dup-confirm" class="custom-control custom-checkbox mb-3 d-none">
                  <input type="checkbox" class="custom-control-input" id="trx-konfirmasi-ganda" name="konfirmasi_ganda" value="1">
                  <label class="custom-control-label text-sm" for="trx-konfirmasi-ganda">
                    Saya yakin ini bukan transaksi ganda dan tetap ingin menyimpan.
                  </label>
                </div>

                <div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                  <button type="submit" id="btn-simpan-trx" class="btn btn-primary btn-sm">Simpan Transaksi</button>
                  <button type="button" id="btn-reset-trx" class="btn btn-outline-secondary btn-sm">Reset Form</button>
                  <a href="<?= site_url('Transaksi') ?>" class="btn btn-link btn-sm text-dark ml-auto">Batal &amp; Kembali</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <script>
        (function() {
          var meta = <?= json_encode($meta) ?>;
          var batalTrx = <?= json_encode($batal_trx ? array('id' => (int) $batal_trx->id, 'kode' => $batal_trx->id_transaksi) : NULL) ?>;
          var jenisMap = {};
          var corJenisId = null;
          meta.jenis_transaksi.forEach(function(j) {
            jenisMap[String(j.id)] = j;
            if (j.token_debet === '@REV') {
              corJenisId = String(j.id);
            }
          });

          var perlengkapanStats = {};
          meta.perlengkapan.forEach(function(p) {
            perlengkapanStats[String(p.id)] = p;
          });

          var formEl = document.getElementById('form-transaksi');
          if (!formEl) return;

          var jenisEl = document.getElementById('trx-jenis');
          var tglEl = document.getElementById('trx-tanggal');
          var nominalEl = document.getElementById('trx-nominal');
          var kasBankEl = document.getElementById('trx-kas-bank');
          var rincianEl = document.getElementById('trx-rincian');
          var lawanEl = document.getElementById('trx-lawan');
          var pihakEl = document.getElementById('trx-pihak');
          var qtyEl = document.getElementById('trx-qty');
          var refEl = document.getElementById('trx-ref');
          var petunjukEl = document.getElementById('trx-petunjuk');
          var stokHintEl = document.getElementById('trx-stok-hint');
          var alertEl = document.getElementById('trx-alert');

          function toggle(id, show) {
            var el = document.getElementById(id);
            if (el) el.classList.toggle('d-none', !show);
          }

          function fillSelect(selectEl, options, placeholder) {
            selectEl.innerHTML = '';
            var opt0 = document.createElement('option');
            opt0.value = '';
            opt0.textContent = placeholder || '-- Pilih --';
            selectEl.appendChild(opt0);
            options.forEach(function(o) {
              var opt = document.createElement('option');
              opt.value = o.value;
              opt.textContent = o.label;
              if (o.extra) {
                Object.keys(o.extra).forEach(function(k) { opt.dataset[k] = o.extra[k]; });
              }
              selectEl.appendChild(opt);
            });
          }

          function formatRp(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
          }

          function updatePerlengkapanHint() {
            var rule = jenisMap[jenisEl.value];
            stokHintEl.textContent = '';
            if (!rule || (rule.token_debet !== '@STOK' && rule.token_debet !== '@BEBANITEM')) return;
            var item = perlengkapanStats[rincianEl.value];
            if (!item) return;

            stokHintEl.textContent = 'Stok tersedia: ' + item.stok_akhir + ' ' + item.satuan + ' | Rata-rata: ' + formatRp(item.avg_cost) + '/' + item.satuan;
            if (rule.token_debet === '@BEBANITEM') {
              var qty = parseFloat(qtyEl.value || '0');
              if (qty > 0 && item.avg_cost > 0) {
                nominalEl.value = Math.round(qty * item.avg_cost);
              }
            }
          }

          function applyRuleUI() {
            var rule = jenisMap[jenisEl.value];
            if (!rule) {
              petunjukEl.textContent = 'Pilih jenis transaksi untuk melihat petunjuk pengisian.';
              ['wrap-kas-bank', 'wrap-rek-bank', 'wrap-rincian', 'wrap-lawan', 'wrap-pihak', 'wrap-qty', 'wrap-tempo', 'wrap-ref'].forEach(function(id) {
                toggle(id, false);
              });
              toggle('wrap-nominal', true);
              nominalEl.readOnly = false;
              return;
            }

            petunjukEl.textContent = rule.petunjuk || 'Lengkapi kolom yang muncul di bawah ini.';

            var isPakai = (rule.token_debet === '@BEBANITEM');
            var isBeli = (rule.token_debet === '@STOK');
            var isRev = (rule.token_debet === '@REV');

            toggle('wrap-nominal', !isRev);
            nominalEl.readOnly = isPakai;
            if (isPakai) nominalEl.value = '';

            var pakaiKb = String(rule.pakai_kas_bank) === '1';
            toggle('wrap-kas-bank', pakaiKb);
            if (!pakaiKb) {
              kasBankEl.value = '';
              toggle('wrap-rek-bank', false);
            } else {
              toggle('wrap-rek-bank', kasBankEl.value === 'Bank');
            }

            var gr = rule.grup_rincian;
            if (gr && gr !== 'NONE') {
              toggle('wrap-rincian', true);
              var opts = [];
              if (gr === 'PEND') {
                document.getElementById('lbl-rincian').textContent = 'Akun Pendapatan';
                opts = meta.akun_pendapatan.map(function(a) { return { value: a.id, label: a.kode_akun + ' - ' + a.nama_akun }; });
              } else if (gr === 'BEBAN') {
                document.getElementById('lbl-rincian').textContent = 'Akun Beban';
                opts = meta.akun_beban.map(function(a) { return { value: a.id, label: a.kode_akun + ' - ' + a.nama_akun }; });
              } else if (gr === 'AKUN') {
                document.getElementById('lbl-rincian').textContent = 'Akun Debet';
                opts = meta.akun_semua.map(function(a) { return { value: a.id, label: a.kode_akun + ' - ' + a.nama_akun }; });
              } else if (gr === 'ITEM') {
                document.getElementById('lbl-rincian').textContent = 'Item Perlengkapan';
                opts = meta.perlengkapan.map(function(p) { return { value: p.id, label: p.kode + ' - ' + p.nama_perlengkapan }; });
              } else if (gr === 'KAT') {
                document.getElementById('lbl-rincian').textContent = 'Kategori Aset (Min. ' + formatRp(meta.batas_kapitalisasi) + ')';
                opts = meta.kategori_aset.map(function(k) { return { value: k.id, label: k.nama_kategori }; });
              } else if (gr === 'ASET') {
                document.getElementById('lbl-rincian').textContent = 'Aset Tetap yang Dilepas';
                opts = meta.aset_aktif.map(function(a) { return { value: a.id, label: a.kode_aset + ' - ' + a.nama_aset }; });
              }
              fillSelect(rincianEl, opts);
            } else {
              toggle('wrap-rincian', false);
            }

            var gl = rule.grup_akun_lawan;
            if (gl && gl !== 'NONE') {
              toggle('wrap-lawan', true);
              var lopts = [];
              if (gl === 'KB') {
                document.getElementById('lbl-lawan').textContent = 'Rekening Tujuan';
                lopts = meta.rekening_kas_bank.map(function(r) { return { value: r.akun_id, label: r.kode_akun + ' - ' + r.nama_akun }; });
              } else {
                document.getElementById('lbl-lawan').textContent = 'Akun Kredit';
                lopts = meta.akun_semua.map(function(a) { return { value: a.id, label: a.kode_akun + ' - ' + a.nama_akun }; });
              }
              fillSelect(lawanEl, lopts);
            } else {
              toggle('wrap-lawan', false);
            }

            if (rule.pihak && rule.pihak !== '-') {
              toggle('wrap-pihak', true);
              var popts = meta.pihak_list.filter(function(p) { return p.status === rule.pihak; })
                .map(function(p) { return { value: p.id, label: p.kode_bantu + ' - ' + p.nama }; });
              fillSelect(pihakEl, popts);
            } else {
              toggle('wrap-pihak', false);
            }

            toggle('wrap-tempo', rule.pihak !== '-' && rule.grup_ref === 'NONE');
            toggle('wrap-qty', isBeli || isPakai);

            var gref = rule.grup_ref;
            if (gref && gref !== 'NONE') {
              toggle('wrap-ref', true);
              var ropts = [];
              if (gref === 'FP' || gref === 'FU') {
                var targetJenis = gref === 'FP' ? 'PIUTANG' : 'UTANG';
                document.getElementById('lbl-ref').textContent = 'Ref Faktur (' + targetJenis + ')';
                ropts = meta.faktur_terbuka.filter(function(f) { return f.jenis_faktur === targetJenis; })
                  .map(function(f) {
                    return {
                      value: f.id,
                      label: f.kode_faktur + ' - ' + f.nama_pihak + ' (Sisa ' + formatRp(f.sisa) + ')',
                      extra: { sisa: f.sisa, pihakId: f.kode_bantu_id }
                    };
                  });
              } else {
                document.getElementById('lbl-ref').textContent = 'Transaksi yang Dibatalkan';
                ropts = meta.trx_bisa_batal.map(function(t) {
                  return { value: t.id, label: t.id_transaksi + ' (' + t.tanggal + ') - ' + t.keterangan };
                });
              }
              fillSelect(refEl, ropts);
            } else {
              toggle('wrap-ref', false);
            }

            updatePerlengkapanHint();
          }

          jenisEl.addEventListener('change', applyRuleUI);
          kasBankEl.addEventListener('change', function() {
            var rule = jenisMap[jenisEl.value];
            var pakaiKb = rule && String(rule.pakai_kas_bank) === '1';
            toggle('wrap-rek-bank', pakaiKb && kasBankEl.value === 'Bank');
          });
          rincianEl.addEventListener('change', updatePerlengkapanHint);
          qtyEl.addEventListener('input', updatePerlengkapanHint);

          refEl.addEventListener('change', function() {
            var opt = refEl.options[refEl.selectedIndex];
            if (!opt) return;
            if (opt.dataset.sisa && (!nominalEl.value || parseFloat(nominalEl.value) === 0)) {
              nominalEl.value = Math.round(parseFloat(opt.dataset.sisa));
            }
            if (opt.dataset.pihakId) {
              pihakEl.value = opt.dataset.pihakId;
            }
          });

          tglEl.addEventListener('change', function() {
            if (!tglEl.value) return;
            fetch('<?= site_url('Transaksi/perlengkapan_info') ?>?tanggal=' + encodeURIComponent(tglEl.value), {
              headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
              .then(function(r) { return r.json(); })
              .then(function(res) {
                if (res.ok && Array.isArray(res.items)) {
                  perlengkapanStats = {};
                  res.items.forEach(function(p) { perlengkapanStats[String(p.id)] = p; });
                  updatePerlengkapanHint();
                }
              });
          });

          var resetTrxBtn = document.getElementById('btn-reset-trx');
          if (resetTrxBtn) {
            resetTrxBtn.addEventListener('click', function() {
              formEl.reset();
              alertEl.className = 'alert d-none mb-3';
              document.getElementById('wrap-dup-confirm').classList.add('d-none');
              applyRuleUI();
            });
          }

          if (batalTrx && corJenisId) {
            jenisEl.value = corJenisId;
            applyRuleUI();
            refEl.value = String(batalTrx.id);
            document.getElementById('trx-keterangan').value = 'Pembatalan ' + batalTrx.kode;
            alertEl.className = 'alert alert-warning mb-3';
            alertEl.textContent = 'Mode pembatalan siap untuk transaksi ' + batalTrx.kode + '. Periksa kembali lalu klik Simpan Transaksi.';
          }

          formEl.addEventListener('submit', function(e) {
            e.preventDefault();
            var submitBtn = document.getElementById('btn-simpan-trx');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
            alertEl.className = 'alert d-none mb-3';

            var body = new URLSearchParams(new FormData(formEl));
            fetch('<?= site_url('Transaksi/simpan') ?>', {
              method: 'POST',
              headers: { 'X-Requested-With': 'XMLHttpRequest' },
              body: body
            })
              .then(function(r) { return r.json(); })
              .then(function(res) {
                if (res.ok) {
                  alertEl.className = 'alert alert-success mb-3';
                  alertEl.textContent = 'Transaksi ' + res.id_transaksi + ' berhasil disimpan dan diposting ke Jurnal Umum. Mengalihkan ke riwayat...';
                  setTimeout(function() { window.location.href = '<?= site_url('Transaksi') ?>'; }, 800);
                } else if (res.warnings && res.warnings.length > 0) {
                  alertEl.className = 'alert alert-warning mb-3';
                  alertEl.textContent = res.warnings.join(' ');
                  document.getElementById('wrap-dup-confirm').classList.remove('d-none');
                  submitBtn.disabled = false;
                  submitBtn.textContent = 'Simpan Transaksi';
                } else {
                  alertEl.className = 'alert alert-danger mb-3';
                  alertEl.textContent = (res.errors || ['Gagal menyimpan transaksi.']).join(' | ');
                  submitBtn.disabled = false;
                  submitBtn.textContent = 'Simpan Transaksi';
                }
              })
              .catch(function() {
                alertEl.className = 'alert alert-danger mb-3';
                alertEl.textContent = 'Terjadi kesalahan saat menghubungi server.';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Simpan Transaksi';
              });
          });
        })();
      </script>
    </div>

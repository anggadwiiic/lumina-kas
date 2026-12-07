<?php
// Kelompokkan 25 jenis transaksi ke dalam kategori agar mudah dicari dan dipahami
$grup_jenis = array(
  'Pendapatan & Piutang'       => array(),
  'Biaya & Utang'              => array(),
  'Perlengkapan & Aset Tetap'  => array(),
  'Penyesuaian & Transfer Kas' => array(),
  'Modal, Prive & Koreksi'     => array(),
);

foreach ($meta['jenis_transaksi'] as $jt) {
  $u = (int) $jt['urutan'];
  if ($u >= 1 && $u <= 3) {
    $grup_jenis['Pendapatan & Piutang'][] = $jt;
  } elseif ($u >= 4 && $u <= 7) {
    $grup_jenis['Biaya & Utang'][] = $jt;
  } elseif ($u >= 8 && $u <= 11) {
    $grup_jenis['Perlengkapan & Aset Tetap'][] = $jt;
  } elseif ($u >= 12 && $u <= 19) {
    $grup_jenis['Penyesuaian & Transfer Kas'][] = $jt;
  } else {
    $grup_jenis['Modal, Prive & Koreksi'][] = $jt;
  }
}

$default_umur_aset = (isset($meta['pengaturan']) && (int) $meta['pengaturan']->umur_manfaat_default > 0)
  ? (int) $meta['pengaturan']->umur_manfaat_default : 4;
?>
<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header bg-white pb-3 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <h2 class="h3 mb-0" style="color: #0f172a;">
            <?= $batal_trx ? 'Pembatalan Transaksi: ' . html_escape($batal_trx->id_transaksi) : 'Tambah Transaksi Baru' ?>
          </h2>
          <a href="<?= site_url('Transaksi') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Riwayat
          </a>
        </div>
        <div class="card-body">
          <div id="trx-alert" class="alert d-none mb-3" role="alert" aria-live="polite"></div>

          <!-- <form id="form-transaksi">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

            <div class="lumina-form-step">
              <div class="lumina-step-title">1. Jenis, Tanggal &amp; Nominal</div>

              <div class="form-row">
                <div class="col-lg-6 col-md-12 mb-3">
                  <label class="form-control-label text-xs" for="trx-jenis">Jenis Transaksi</label>
                  <select name="jenis_transaksi_id" id="trx-jenis" class="form-control" data-searchable="true" data-placeholder="Ketik atau pilih jenis transaksi..." required>
                    <option value="">Ketik atau pilih jenis transaksi...</option>
                    <?php foreach ($grup_jenis as $nama_grup => $items): ?>
                      <?php if (! empty($items)): ?>
                        <optgroup label="<?= html_escape($nama_grup) ?>">
                          <?php foreach ($items as $jt): ?>
                            <option value="<?= (int) $jt['id'] ?>"><?= (int) $jt['urutan'] ?>. <?= html_escape($jt['nama_jenis']) ?></option>
                          <?php endforeach; ?>
                        </optgroup>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                  <label class="form-control-label text-xs" for="trx-tanggal">Tanggal Transaksi</label>
                  <input type="date" name="tanggal" id="trx-tanggal" class="form-control" value="<?= html_escape($periode['tgl_lap']) ?>" required>
                </div>
                <div class="col-lg-3 col-md-6 mb-3" id="wrap-nominal">
                  <label class="form-control-label text-xs" for="trx-nominal">Nominal (Rp)</label>
                  <input type="text" inputmode="numeric" name="nominal" id="trx-nominal" class="form-control text-right font-weight-bold lumina-rupiah" placeholder="0">
                </div>
              </div>
            </div>

            <div class="lumina-form-step d-none" id="wrap-step-detail">
              <div class="lumina-step-title">2. Detail Akun, Pihak &amp; Rincian</div>
              <div class="form-row">
                <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-kas-bank">
                  <label class="form-control-label text-xs" for="trx-kas-bank">Kas / Bank</label>
                  <select name="kas_bank" id="trx-kas-bank" class="form-control">
                    <option value="">Pilih Kas / Bank...</option>
                    <option value="Kas">Kas</option>
                    <option value="Bank">Bank</option>
                  </select>
                </div>

                <div class="col-md-4 col-sm-6 mb-3 d-none" id="wrap-rek-bank">
                  <label class="form-control-label text-xs" for="trx-rek-bank">Rekening Bank</label>
                  <select name="rekening_bank_id" id="trx-rek-bank" class="form-control">
                    <?php foreach ($meta['rekening_kas_bank'] as $rk): ?>
                      <?php if ($rk['jenis'] === 'Bank'): ?>
                        <option value="<?= (int) $rk['id'] ?>"><?= html_escape($rk['kode_akun'] . ' - ' . $rk['nama_akun'] . ($rk['keterangan'] ? ' (' . $rk['keterangan'] . ')' : '')) ?></option>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-5 mb-3 d-none" id="wrap-rincian">
                  <label class="form-control-label text-xs" for="trx-rincian" id="lbl-rincian">Rincian</label>
                  <select name="rincian_id" id="trx-rincian" class="form-control" data-searchable="true"></select>
                </div>

                <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-aset-umur">
                  <label class="form-control-label text-xs" for="trx-umur-tahun">Umur Manfaat (Tahun)</label>
                  <small class="d-block mt-1" style="color: #475569;">Default: <?= $default_umur_aset ?> tahun</small>
                  <input type="number" step="1" min="1" max="100" name="umur_tahun" id="trx-umur-tahun" class="form-control" value="<?= $default_umur_aset ?>" placeholder="<?= $default_umur_aset ?>">
                </div>

                <div class="col-md-4 col-sm-6 mb-3 d-none" id="wrap-aset-residu">
                  <small id="trx-susut-hint" class="d-block mt-1" style="color: #475569;">Estimasi susut: Rp 0/bln</small>
                  <label class="form-control-label text-xs" for="trx-nilai-residu">Nilai Residu (Rp)</label>
                  <input type="text" inputmode="numeric" name="nilai_residu" id="trx-nilai-residu" class="form-control text-right lumina-rupiah" placeholder="0">
                </div>

                <div class="col-md-5 mb-3 d-none" id="wrap-lawan">
                  <label class="form-control-label text-xs" for="trx-lawan" id="lbl-lawan">Akun Lawan / Tujuan</label>
                  <select name="akun_lawan_id" id="trx-lawan" class="form-control" data-searchable="true"></select>
                </div>

                <div class="col-md-4 col-sm-6 mb-3 d-none" id="wrap-pihak">
                  <label class="form-control-label text-xs" for="trx-pihak">Pihak (Pelanggan / Pemasok)</label>
                  <select name="kode_bantu_id" id="trx-pihak" class="form-control" data-searchable="true"></select>
                </div>

                <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-qty">
                  <label class="form-control-label text-xs" for="trx-qty">Jumlah (Unit)</label>
                  <input type="number" step="0.01" min="0" name="jumlah_unit" id="trx-qty" class="form-control" placeholder="0">
                  <small id="trx-stok-hint" class="d-block mt-1" style="color: #475569;"></small>
                </div>

                <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-tempo">
                  <label class="form-control-label text-xs" for="trx-tempo">Jatuh Tempo</label>
                  <input type="date" name="jatuh_tempo" id="trx-tempo" class="form-control">
                </div>

                <div class="col-md-6 mb-3 d-none" id="wrap-ref">
                  <label class="form-control-label text-xs" for="trx-ref" id="lbl-ref">Referensi</label>
                  <select name="ref_id" id="trx-ref" class="form-control" data-searchable="true"></select>
                </div>
              </div>
            </div>

            <div class="lumina-form-step">
              <div class="lumina-step-title">3. Keterangan &amp; Informasi Tambahan</div>
              <div class="form-row">
                <div class="col-md-6 mb-3">
                  <label class="form-control-label text-xs" for="trx-keterangan">Keterangan (atau Nama Aset jika beli aset)</label>
                  <input type="text" name="keterangan" id="trx-keterangan" class="form-control" maxlength="255" placeholder="Contoh: Penerimaan Jasa Dokumentasi Event" required>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                  <label class="form-control-label text-xs" for="trx-bukti">No. Bukti (Opsional)</label>
                  <input type="text" name="no_bukti" id="trx-bukti" class="form-control" maxlength="60" placeholder="Mis. INV-077">
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                  <label class="form-control-label text-xs" for="trx-proyek">Proyek / Kegiatan (Opsional)</label>
                  <select name="proyek_id" id="trx-proyek" class="form-control">
                    <?php if (empty($meta['proyek_list'])): ?>
                      <option value="">Umum / Tanpa Proyek</option>
                    <?php else: ?>
                      <?php foreach ($meta['proyek_list'] as $pr): ?>
                        <option value="<?= (int) $pr['id'] ?>" <?= (int) $pr['proyek_umum_default'] === 1 ? 'selected' : '' ?>><?= html_escape($pr['nama_proyek']) ?></option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </div>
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
            </div>
          </form> -->

          <form id="form-transaksi">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

            <div class="lumina-form-step">
              <div class="lumina-step-title">1. Jenis, Tanggal &amp; Nominal</div>

              <div class="form-row">
                <div class="col-lg-6 col-md-12 mb-3">
                  <label class="form-control-label text-xs" for="trx-jenis">Jenis Transaksi</label>
                  <select name="jenis_transaksi_id" id="trx-jenis" class="form-control" data-searchable="true" data-placeholder="Ketik atau pilih jenis transaksi..." required>
                    <option value="">Ketik atau pilih jenis transaksi...</option>
                    <?php foreach ($grup_jenis as $nama_grup => $items): ?>
                      <?php if (! empty($items)): ?>
                        <optgroup label="<?= html_escape($nama_grup) ?>">
                          <?php foreach ($items as $jt): ?>
                            <option value="<?= (int) $jt['id'] ?>"><?= (int) $jt['urutan'] ?>. <?= html_escape($jt['nama_jenis']) ?></option>
                          <?php endforeach; ?>
                        </optgroup>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                  <label class="form-control-label text-xs" for="trx-tanggal">Tanggal Transaksi</label>
                  <input type="date" name="tanggal" id="trx-tanggal" class="form-control" value="<?= html_escape($periode['tgl_lap']) ?>" required>
                </div>
                <div class="col-lg-3 col-md-6 mb-3" id="wrap-nominal">
                  <label class="form-control-label text-xs" for="trx-nominal">Nominal (Rp)</label>
                  <input type="text" inputmode="numeric" name="nominal" id="trx-nominal" class="form-control text-right font-weight-bold lumina-rupiah" placeholder="0">
                </div>
              </div>
            </div>

            <div class="lumina-form-step d-none" id="wrap-step-detail">
              <div class="lumina-step-title">2. Detail Akun, Pihak &amp; Rincian</div>
              <div class="form-row">
                <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-kas-bank">
                  <label class="form-control-label text-xs" for="trx-kas-bank">Kas / Bank</label>
                  <select name="kas_bank" id="trx-kas-bank" class="form-control">
                    <option value="">Pilih Kas / Bank...</option>
                    <option value="Kas">Kas</option>
                    <option value="Bank">Bank</option>
                  </select>
                </div>

                <div class="col-md-4 col-sm-6 mb-3 d-none" id="wrap-rek-bank">
                  <label class="form-control-label text-xs" for="trx-rek-bank">Rekening Bank</label>
                  <select name="rekening_bank_id" id="trx-rek-bank" class="form-control">
                    <?php foreach ($meta['rekening_kas_bank'] as $rk): ?>
                      <?php if ($rk['jenis'] === 'Bank'): ?>
                        <option value="<?= (int) $rk['id'] ?>"><?= html_escape($rk['kode_akun'] . ' - ' . $rk['nama_akun'] . ($rk['keterangan'] ? ' (' . $rk['keterangan'] . ')' : '')) ?></option>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-5 mb-3 d-none" id="wrap-rincian">
                  <label class="form-control-label text-xs" for="trx-rincian" id="lbl-rincian">Rincian</label>
                  <select name="rincian_id" id="trx-rincian" class="form-control" data-searchable="true"></select>
                </div>

                <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-aset-umur">
                  <label class="form-control-label text-xs" for="trx-umur-tahun">Umur Manfaat (Default: <?= $default_umur_aset ?> tahun)</label>
                  <input type="number" step="1" min="1" max="100" name="umur_tahun" id="trx-umur-tahun" class="form-control" value="<?= $default_umur_aset ?>" placeholder="<?= $default_umur_aset ?>">
                </div>

                <div class="col-md-6 col-sm-6 mb-3 d-none" id="wrap-aset-residu">
                  <label class="form-control-label text-xs" for="trx-nilai-residu">Nilai Residu (Rp)</label>
                  <small id="trx-susut-hint" style="color: #475569;">Estimasi susut: Rp 0/bln</small>
                  <input type="text" inputmode="numeric" name="nilai_residu" id="trx-nilai-residu" class="form-control text-right lumina-rupiah" placeholder="0">
                </div>

                <div class="col-md-5 mb-3 d-none" id="wrap-lawan">
                  <label class="form-control-label text-xs" for="trx-lawan" id="lbl-lawan">Akun Lawan / Tujuan</label>
                  <select name="akun_lawan_id" id="trx-lawan" class="form-control" data-searchable="true"></select>
                </div>

                <div class="col-md-4 col-sm-6 mb-3 d-none" id="wrap-pihak">
                  <label class="form-control-label text-xs" for="trx-pihak">Pihak (Pelanggan / Pemasok)</label>
                  <select name="kode_bantu_id" id="trx-pihak" class="form-control" data-searchable="true"></select>
                </div>

                <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-qty">
                  <label class="form-control-label text-xs" for="trx-qty">Jumlah (Unit)</label>
                  <input type="number" step="0.01" min="0" name="jumlah_unit" id="trx-qty" class="form-control" placeholder="0">
                  <small id="trx-stok-hint" class="d-block mt-1" style="color: #475569;"></small>
                </div>

                <div class="col-md-3 col-sm-6 mb-3 d-none" id="wrap-tempo">
                  <label class="form-control-label text-xs" for="trx-tempo">Jatuh Tempo</label>
                  <input type="date" name="jatuh_tempo" id="trx-tempo" class="form-control">
                </div>

                <div class="col-md-6 mb-3 d-none" id="wrap-ref">
                  <label class="form-control-label text-xs" for="trx-ref" id="lbl-ref">Referensi</label>
                  <select name="ref_id" id="trx-ref" class="form-control" data-searchable="true"></select>
                </div>
              </div>
            </div>

            <div class="lumina-form-step">
              <div class="lumina-step-title">3. Keterangan &amp; Informasi Tambahan</div>
              <div class="form-row">
                <div class="col-md-6 mb-3">
                  <label class="form-control-label text-xs" for="trx-keterangan">Keterangan (atau Nama Aset jika beli aset)</label>
                  <input type="text" name="keterangan" id="trx-keterangan" class="form-control" maxlength="255" placeholder="Contoh: Penerimaan Jasa Dokumentasi Event" required>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                  <label class="form-control-label text-xs" for="trx-bukti">No. Bukti (Opsional)</label>
                  <input type="text" name="no_bukti" id="trx-bukti" class="form-control" maxlength="60" placeholder="Mis. INV-077">
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                  <label class="form-control-label text-xs" for="trx-proyek">Proyek / Kegiatan (Opsional)</label>
                  <select name="proyek_id" id="trx-proyek" class="form-control">
                    <?php if (empty($meta['proyek_list'])): ?>
                      <option value="">Umum / Tanpa Proyek</option>
                    <?php else: ?>
                      <?php foreach ($meta['proyek_list'] as $pr): ?>
                        <option value="<?= (int) $pr['id'] ?>" <?= (int) $pr['proyek_umum_default'] === 1 ? 'selected' : '' ?>><?= html_escape($pr['nama_proyek']) ?></option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </div>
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
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  window.addEventListener('DOMContentLoaded', function() {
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

    var perlengkapanList = Array.isArray(meta.perlengkapan) ? meta.perlengkapan : Object.values(meta.perlengkapan || {});
    var perlengkapanStats = {};
    perlengkapanList.forEach(function(p) {
      perlengkapanStats[String(p.id)] = p;
    });
    meta.perlengkapan = perlengkapanList;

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
    var stokHintEl = document.getElementById('trx-stok-hint');
    var alertEl = document.getElementById('trx-alert');
    var umurEl = document.getElementById('trx-umur-tahun');
    var residuEl = document.getElementById('trx-nilai-residu');
    var susutHintEl = document.getElementById('trx-susut-hint');
    var defaultUmurAset = (meta.pengaturan && parseInt(meta.pengaturan.umur_manfaat_default, 10) > 0) ?
      String(parseInt(meta.pengaturan.umur_manfaat_default, 10)) :
      '4';

    function toggle(id, show) {
      var el = document.getElementById(id);
      if (el) el.classList.toggle('d-none', !show);
    }

    function fillSelect(selectEl, options, placeholder) {
      selectEl.innerHTML = '';
      var opt0 = document.createElement('option');
      opt0.value = '';
      opt0.textContent = placeholder || 'Pilih...';
      selectEl.appendChild(opt0);
      options.forEach(function(o) {
        var opt = document.createElement('option');
        opt.value = o.value;
        opt.textContent = o.label;
        if (o.extra) {
          Object.keys(o.extra).forEach(function(k) {
            opt.dataset[k] = o.extra[k];
          });
        }
        selectEl.appendChild(opt);
      });
      if (window.LuminaSelect) {
        window.LuminaSelect.refresh(selectEl);
      }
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
          window.LuminaRupiah.setValue(nominalEl, Math.round(qty * item.avg_cost));
        }
      }
    }

    function getNumericValue(el) {
      if (!el) return 0;
      if (window.LuminaRupiah && typeof window.LuminaRupiah.getValue === 'function') {
        return window.LuminaRupiah.getValue(el) || 0;
      }
      var clean = String(el.value || '').replace(/[^0-9,.-]/g, '');
      if (clean.indexOf(',') !== -1) {
        clean = clean.replace(/\./g, '').replace(',', '.');
      } else if (/^-?\d{1,3}(\.\d{3})+$/.test(clean)) {
        clean = clean.replace(/\./g, '');
      }
      var parsed = parseFloat(clean);
      return isNaN(parsed) ? 0 : parsed;
    }

    function updateAsetSusutHint() {
      if (!susutHintEl) return;
      var rule = jenisMap[jenisEl.value];
      if (!rule || rule.token_debet !== '@ASETKAT') {
        susutHintEl.textContent = '';
        susutHintEl.className = 'form-text text-muted mt-1';
        return;
      }

      var harga = getNumericValue(nominalEl);
      var residu = getNumericValue(residuEl);
      var umur = parseInt((umurEl && umurEl.value) ? umurEl.value : '0', 10);

      if (isNaN(umur) || umur < 1) {
        susutHintEl.textContent = 'Umur manfaat minimal 1 tahun';
        susutHintEl.className = 'form-text text-danger font-weight-bold mt-1';
        return;
      }
      if (harga > 0 && residu >= harga) {
        susutHintEl.textContent = 'Nilai residu harus lebih kecil dari harga perolehan';
        susutHintEl.className = 'form-text text-danger font-weight-bold mt-1';
        return;
      }
      if (harga <= 0) {
        susutHintEl.textContent = 'Estimasi susut: Rp 0/bln';
        susutHintEl.className = 'form-text text-muted mt-1';
        return;
      }

      var susutTahun = (harga - residu) / umur;
      var susutBulan = Math.round(susutTahun / 12);
      susutHintEl.textContent = 'Estimasi susut: ' + formatRp(susutBulan) + '/bln (' + formatRp(susutTahun) + '/thn)';
      susutHintEl.className = 'form-text text-primary font-weight-bold mt-1';
    }

    function scheduleAsetSusutHint() {
      setTimeout(updateAsetSusutHint, 0);
    }

    ['input', 'keyup', 'change'].forEach(function(evt) {
      nominalEl.addEventListener(evt, scheduleAsetSusutHint);
      if (umurEl) umurEl.addEventListener(evt, scheduleAsetSusutHint);
      if (residuEl) residuEl.addEventListener(evt, scheduleAsetSusutHint);
    });

    function applyRuleUI() {
      var rule = jenisMap[jenisEl.value];
      if (!rule) {
        ['wrap-step-detail', 'wrap-kas-bank', 'wrap-rek-bank', 'wrap-rincian', 'wrap-aset-umur', 'wrap-aset-residu', 'wrap-lawan', 'wrap-pihak', 'wrap-qty', 'wrap-tempo', 'wrap-ref'].forEach(function(id) {
          toggle(id, false);
        });
        toggle('wrap-nominal', true);
        nominalEl.readOnly = false;
        return;
      }

      var isPakai = (rule.token_debet === '@BEBANITEM');
      var isBeli = (rule.token_debet === '@STOK');
      var isBeliAset = (rule.token_debet === '@ASETKAT');
      var isRev = (rule.token_debet === '@REV');

      toggle('wrap-nominal', !isRev);
      nominalEl.readOnly = isPakai;
      if (isPakai) window.LuminaRupiah.setValue(nominalEl, '');

      var pakaiKb = String(rule.pakai_kas_bank) === '1';
      toggle('wrap-kas-bank', pakaiKb);
      if (!pakaiKb) {
        kasBankEl.value = '';
        if (window.LuminaSelect) window.LuminaSelect.refresh(kasBankEl);
        toggle('wrap-rek-bank', false);
      } else {
        toggle('wrap-rek-bank', kasBankEl.value === 'Bank');
      }

      var hasRincian = !!(rule.grup_rincian && rule.grup_rincian !== 'NONE');
      if (hasRincian) {
        toggle('wrap-rincian', true);
        var gr = rule.grup_rincian;
        var opts = [];
        if (gr === 'PEND') {
          document.getElementById('lbl-rincian').textContent = 'Akun Pendapatan';
          opts = meta.akun_pendapatan.map(function(a) {
            return {
              value: a.id,
              label: a.kode_akun + ' - ' + a.nama_akun
            };
          });
        } else if (gr === 'BEBAN') {
          document.getElementById('lbl-rincian').textContent = 'Akun Beban';
          opts = meta.akun_beban.map(function(a) {
            return {
              value: a.id,
              label: a.kode_akun + ' - ' + a.nama_akun
            };
          });
        } else if (gr === 'AKUN') {
          document.getElementById('lbl-rincian').textContent = 'Akun Debet';
          opts = meta.akun_semua.map(function(a) {
            return {
              value: a.id,
              label: a.kode_akun + ' - ' + a.nama_akun
            };
          });
        } else if (gr === 'ITEM') {
          document.getElementById('lbl-rincian').textContent = 'Item Perlengkapan';
          opts = meta.perlengkapan.map(function(p) {
            return {
              value: p.id,
              label: p.kode + ' - ' + p.nama_perlengkapan
            };
          });
        } else if (gr === 'KAT') {
          document.getElementById('lbl-rincian').textContent = 'Kategori Aset (Min. ' + formatRp(meta.batas_kapitalisasi) + ')';
          opts = meta.kategori_aset.map(function(k) {
            return {
              value: k.id,
              label: k.nama_kategori
            };
          });
        } else if (gr === 'ASET') {
          document.getElementById('lbl-rincian').textContent = 'Aset Tetap yang Dilepas';
          opts = meta.aset_aktif.map(function(a) {
            return {
              value: a.id,
              label: a.kode_aset + ' - ' + a.nama_aset
            };
          });
        }
        fillSelect(rincianEl, opts, 'Ketik atau pilih ' + document.getElementById('lbl-rincian').textContent + '...');
      } else {
        toggle('wrap-rincian', false);
      }

      var hasLawan = !!(rule.grup_akun_lawan && rule.grup_akun_lawan !== 'NONE');
      if (hasLawan) {
        toggle('wrap-lawan', true);
        var lopts = [];
        if (rule.grup_akun_lawan === 'KB') {
          document.getElementById('lbl-lawan').textContent = 'Rekening Tujuan';
          lopts = meta.rekening_kas_bank.map(function(r) {
            return {
              value: r.akun_id,
              label: r.kode_akun + ' - ' + r.nama_akun
            };
          });
        } else {
          document.getElementById('lbl-lawan').textContent = 'Akun Kredit';
          lopts = meta.akun_semua.map(function(a) {
            return {
              value: a.id,
              label: a.kode_akun + ' - ' + a.nama_akun
            };
          });
        }
        fillSelect(lawanEl, lopts, 'Ketik atau pilih ' + document.getElementById('lbl-lawan').textContent + '...');
      } else {
        toggle('wrap-lawan', false);
      }

      var hasPihak = !!(rule.pihak && rule.pihak !== '-');
      if (hasPihak) {
        toggle('wrap-pihak', true);
        var popts = meta.pihak_list.filter(function(p) {
          return p.status === rule.pihak;
        }).map(function(p) {
          return {
            value: p.id,
            label: p.kode_bantu + ' - ' + p.nama
          };
        });
        fillSelect(pihakEl, popts, 'Ketik atau pilih pelanggan/pemasok...');
      } else {
        toggle('wrap-pihak', false);
      }

      var hasTempo = (hasPihak && rule.grup_ref === 'NONE');
      var hasQty = (isBeli || isPakai);
      toggle('wrap-tempo', hasTempo);
      toggle('wrap-qty', hasQty);

      var hasRef = !!(rule.grup_ref && rule.grup_ref !== 'NONE');
      if (hasRef) {
        toggle('wrap-ref', true);
        var ropts = [];
        if (rule.grup_ref === 'FP' || rule.grup_ref === 'FU') {
          var targetJenis = rule.grup_ref === 'FP' ? 'PIUTANG' : 'UTANG';
          document.getElementById('lbl-ref').textContent = 'Ref Faktur (' + targetJenis + ')';
          ropts = meta.faktur_terbuka.filter(function(f) {
            return f.jenis_faktur === targetJenis;
          }).map(function(f) {
            return {
              value: f.id,
              label: f.kode_faktur + ' - ' + f.nama_pihak + ' (Sisa ' + formatRp(f.sisa) + ')',
              extra: {
                sisa: f.sisa,
                pihakId: f.kode_bantu_id
              }
            };
          });
        } else {
          document.getElementById('lbl-ref').textContent = 'Transaksi yang Dibatalkan';
          ropts = meta.trx_bisa_batal.map(function(t) {
            return {
              value: t.id,
              label: t.id_transaksi + ' (' + t.tanggal + ') - ' + t.keterangan
            };
          });
        }
        fillSelect(refEl, ropts, 'Ketik atau pilih referensi...');
      } else {
        toggle('wrap-ref', false);
      }

      toggle('wrap-aset-umur', isBeliAset);
      toggle('wrap-aset-residu', isBeliAset);
      if (isBeliAset) {
        if (umurEl && !umurEl.value) {
          umurEl.value = defaultUmurAset;
        }
      } else {
        if (umurEl) umurEl.value = defaultUmurAset;
        if (residuEl) {
          if (window.LuminaRupiah) {
            window.LuminaRupiah.setValue(residuEl, '');
          } else {
            residuEl.value = '';
          }
        }
      }

      // Tampilkan blok Langkah 2 jika jenis transaksi ini membutuhkan kolom detail tambahan
      toggle('wrap-step-detail', pakaiKb || hasRincian || hasLawan || hasPihak || hasTempo || hasQty || hasRef || isBeliAset);
      updatePerlengkapanHint();
      updateAsetSusutHint();
    }

    jenisEl.addEventListener('change', applyRuleUI);
    kasBankEl.addEventListener('change', function() {
      var rule = jenisMap[jenisEl.value];
      var pakaiKb = rule && String(rule.pakai_kas_bank) === '1';
      toggle('wrap-rek-bank', pakaiKb && kasBankEl.value === 'Bank');
    });
    rincianEl.addEventListener('change', updatePerlengkapanHint);
    qtyEl.addEventListener('input', updatePerlengkapanHint);

    nominalEl.addEventListener('input', updateAsetSusutHint);
    if (umurEl) umurEl.addEventListener('input', updateAsetSusutHint);
    if (residuEl) residuEl.addEventListener('input', updateAsetSusutHint);

    refEl.addEventListener('change', function() {
      var opt = refEl.options[refEl.selectedIndex];
      if (!opt) return;
      if (opt.dataset.sisa && window.LuminaRupiah.getValue(nominalEl) === 0) {
        window.LuminaRupiah.setValue(nominalEl, Math.round(parseFloat(opt.dataset.sisa)));
      }
      if (opt.dataset.pihakId) {
        pihakEl.value = opt.dataset.pihakId;
        if (window.LuminaSelect) window.LuminaSelect.refresh(pihakEl);
      }
    });

    tglEl.addEventListener('change', function() {
      if (!tglEl.value) return;
      fetch('<?= site_url('Transaksi/perlengkapan_info') ?>?tanggal=' + encodeURIComponent(tglEl.value), {
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(function(r) {
          return r.json();
        })
        .then(function(res) {
          if (res.ok && Array.isArray(res.items)) {
            perlengkapanStats = {};
            res.items.forEach(function(p) {
              perlengkapanStats[String(p.id)] = p;
            });
            updatePerlengkapanHint();
          }
        });
    });

    var resetTrxBtn = document.getElementById('btn-reset-trx');
    if (resetTrxBtn) {
      resetTrxBtn.addEventListener('click', function() {
        formEl.reset();
        jenisEl.value = '';
        if (window.LuminaSelect) {
          window.LuminaSelect.refresh(jenisEl);
          window.LuminaSelect.refresh(kasBankEl);
        }
        window.LuminaRupiah.setValue(nominalEl, '');
        if (umurEl) umurEl.value = defaultUmurAset;
        if (residuEl) window.LuminaRupiah.setValue(residuEl, '');
        alertEl.className = 'alert d-none mb-3';
        document.getElementById('wrap-dup-confirm').classList.add('d-none');
        applyRuleUI();
      });
    }

    if (batalTrx && corJenisId) {
      jenisEl.value = corJenisId;
      if (window.LuminaSelect) window.LuminaSelect.refresh(jenisEl);
      applyRuleUI();
      refEl.value = String(batalTrx.id);
      if (window.LuminaSelect) window.LuminaSelect.refresh(refEl);
      document.getElementById('trx-keterangan').value = 'Pembatalan ' + batalTrx.kode;
      alertEl.className = 'alert alert-warning mb-3';
      alertEl.textContent = 'Mode pembatalan siap untuk transaksi ' + batalTrx.kode + '. Periksa kembali lalu klik Simpan Transaksi.';
    }

    function kirimTransaksi(paksaGanda) {
      var submitBtn = document.getElementById('btn-simpan-trx');
      submitBtn.disabled = true;
      submitBtn.textContent = 'Menyimpan...';
      alertEl.className = 'alert d-none mb-3';

      if (paksaGanda) {
        document.getElementById('trx-konfirmasi-ganda').checked = true;
      }

      var body = new URLSearchParams(new FormData(formEl));
      fetch('<?= site_url('Transaksi/simpan') ?>', {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: body
        })
        .then(function(r) {
          return r.json();
        })
        .then(function(res) {
          if (res.ok) {
            alertEl.className = 'alert alert-success mb-3';
            alertEl.textContent = 'Transaksi ' + res.id_transaksi + ' berhasil disimpan. Mengalihkan ke riwayat...';
            setTimeout(function() {
              window.location.href = '<?= site_url('Transaksi') ?>';
            }, 700);
          } else if (res.warnings && res.warnings.length > 0) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Simpan Transaksi';
            window.LuminaConfirm.open({
              variant: 'warning',
              title: 'Transaksi Serupa Sudah Tercatat',
              message: res.warnings.join(' ') + ' Tetap simpan transaksi ini?',
              cancelText: 'Periksa Lagi',
              confirmText: 'Tetap Simpan',
              onConfirm: function() {
                kirimTransaksi(true);
              }
            });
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
    }

    formEl.addEventListener('submit', function(e) {
      e.preventDefault();
      var jenisOpt = jenisEl.options[jenisEl.selectedIndex];
      var jenisLabel = (jenisOpt && jenisOpt.value) ? jenisOpt.textContent.trim() : '-';
      var nominalVal = window.LuminaRupiah.getValue(nominalEl);
      var ringkasMsg = jenisLabel + (nominalVal > 0 ? ' sebesar Rp ' + Math.round(nominalVal).toLocaleString('id-ID') : '');

      window.LuminaConfirm.open({
        variant: 'primary',
        title: 'Simpan transaksi ini?',
        message: ringkasMsg + '. Transaksi akan langsung dicatat ke Jurnal Umum.',
        cancelText: 'Periksa Lagi',
        confirmText: 'Ya, Simpan',
        onConfirm: function() {
          kirimTransaksi(false);
        }
      });
    });
  });
</script>
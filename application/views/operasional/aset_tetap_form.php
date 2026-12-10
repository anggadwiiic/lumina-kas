<div class="container-fluid mt--6">
	<?php if ($this->session->flashdata('lumina_err')): ?>
		<div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
	<?php endif; ?>

	<div class="row">
		<div class="col-12">
			<div class="card mb-4">
				<div class="card-header bg-white pb-3 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
					<h2 class="h3 mb-0" style="color: #0f172a;">Ubah Aset Tetap: <?= html_escape($item->kode_aset) ?></h2>
					<a href="<?= site_url('AsetTetap') ?>" class="btn btn-sm btn-outline-secondary">
						<i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Daftar Aset
					</a>
				</div>
				<div class="card-body">
					<form action="<?= site_url('Operasional/simpan_aset_tetap') ?>" method="POST">
						<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
						<input type="hidden" name="id" value="<?= (int) $item->id ?>">

						<h6 class="heading-small text-muted mb-3">1. Data Utama Aset Tetap</h6>
						<div class="form-row">
							<div class="col-lg-3 col-md-6">
								<div class="form-group mb-3">
									<label class="form-control-label text-xs" for="aset-kode">Kode Aset</label>
									<input type="text" id="aset-kode" class="form-control bg-light" value="<?= html_escape($item->kode_aset) ?>" readonly>
								</div>
							</div>

							<div class="col-lg-5 col-md-6">
								<div class="form-group mb-3">
									<label class="form-control-label text-xs" for="aset-nama">Nama Aset <span class="text-danger">*</span></label>
									<input type="text" name="nama_aset" id="aset-nama" class="form-control" maxlength="255" value="<?= html_escape($item->nama_aset) ?>" required>
								</div>
							</div>

							<div class="col-lg-4 col-md-12">
								<div class="form-group mb-3">
									<label class="form-control-label text-xs" for="aset-kategori">Kategori Aset <span class="text-danger">*</span></label>
									<select name="kategori_aset_id" id="aset-kategori" class="form-control" data-searchable="true" required>
										<?php foreach ($kategori_list as $kat): ?>
											<option value="<?= (int) $kat['id'] ?>" <?= (int) $kat['id'] === (int) $item->kategori_aset_id ? 'selected' : '' ?>>
												<?= html_escape($kat['nama_kategori']) ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</div>

						<hr class="my-4">

						<h6 class="heading-small text-muted mb-3">2. Perolehan &amp; Informasi Penyusutan</h6>
						<div class="form-row">
							<div class="col-lg-4 col-md-6">
								<div class="form-group mb-3">
									<label class="form-control-label text-xs" for="aset-tgl">Tanggal Perolehan <span class="text-danger">*</span></label>
									<input type="date" name="tgl_perolehan" id="aset-tgl" class="form-control" value="<?= html_escape($item->tgl_perolehan) ?>" required>
									<small class="form-text text-muted mt-1">Sumber pencatatan: <?= html_escape($item->sumber) ?></small>
								</div>
							</div>

							<div class="col-lg-4 col-md-6">
								<div class="form-group mb-3">
									<label class="form-control-label text-xs" for="aset-harga">Harga Perolehan (Rp) <span class="text-danger">*</span></label>
									<input type="text" inputmode="numeric" name="harga_perolehan" id="aset-harga"
										class="form-control text-right font-weight-bold lumina-rupiah"
										value="<?= number_format((float) $item->harga_perolehan, 0, ',', '.') ?>" required>
								</div>
							</div>

							<div class="col-lg-4 col-md-12">
								<div class="form-group mb-3">
									<label class="form-control-label text-xs" for="aset-susut-preview">Estimasi Penyusutan / Bulan</label>
									<input type="text" id="aset-susut-preview"
										class="form-control text-right font-weight-bold text-primary bg-light"
										data-umur="<?= (int) $item->umur_tahun ?>"
										data-residu="<?= (float) $item->nilai_residu ?>"
										value="Rp <?= number_format((float) $item->susut_per_bulan, 0, ',', '.') ?>/bln" readonly>
									<small id="aset-susut-note" class="form-text text-muted mt-1">
										Umur: <?= (int) $item->umur_tahun ?> thn | Residu: Rp <?= number_format((float) $item->nilai_residu, 0, ',', '.') ?>
									</small>
								</div>
							</div>
						</div>

						<hr class="my-4">

						<div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
							<button type="submit" class="btn btn-primary btn-sm">
								<i class="fas fa-save mr-1" aria-hidden="true"></i>Simpan Perubahan
							</button>
							<a href="<?= site_url('AsetTetap') ?>" class="btn btn-outline-secondary btn-sm">Batal</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script>
		window.addEventListener('DOMContentLoaded', function() {
			var hargaEl = document.getElementById('aset-harga');
			var previewEl = document.getElementById('aset-susut-preview');
			var noteEl = document.getElementById('aset-susut-note');

			if (!hargaEl || !previewEl) return;

			var umur = parseInt(previewEl.dataset.umur || '0', 10);
			var residu = parseFloat(previewEl.dataset.residu || '0') || 0;

			function parseHarga(el) {
				if (window.LuminaRupiah && typeof window.LuminaRupiah.getValue === 'function') {
					return window.LuminaRupiah.getValue(el) || 0;
				}
				var clean = String(el.value || '').replace(/[^0-9,.-]/g, '');
				if (clean.indexOf(',') !== -1) {
					clean = clean.replace(/\./g, '').replace(',', '.');
				} else if (/^-?\d{1,3}(\.\d{3})+$/.test(clean)) {
					clean = clean.replace(/\./g, '');
				}
				var val = parseFloat(clean);
				return isNaN(val) ? 0 : val;
			}

			function updatePreviewSusut() {
				var harga = parseHarga(hargaEl);
				if (harga <= residu || umur < 1) {
					previewEl.value = 'Rp 0/bln';
					if (noteEl) {
						noteEl.textContent = 'Harga perolehan harus lebih besar dari nilai residu (Rp ' + Math.round(residu).toLocaleString('id-ID') + ').';
						noteEl.className = 'form-text text-danger font-weight-bold mt-1';
					}
					return;
				}

				var susutBln = Math.round((harga - residu) / (umur * 12));
				previewEl.value = 'Rp ' + susutBln.toLocaleString('id-ID') + '/bln';
				if (noteEl) {
					noteEl.textContent = 'Umur: ' + umur + ' thn | Residu: Rp ' + Math.round(residu).toLocaleString('id-ID');
					noteEl.className = 'form-text text-muted mt-1';
				}
			}

			['input', 'keyup', 'change'].forEach(function(evt) {
				hargaEl.addEventListener(evt, function() {
					setTimeout(updatePreviewSusut, 0);
				});
			});
		});
	</script>
</div>
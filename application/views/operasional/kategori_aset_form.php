<div class="container-fluid mt--6">
	<?php if ($this->session->flashdata('lumina_err')): ?>
		<div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
	<?php endif; ?>

	<div class="card mb-4">
		<div class="card-header bg-white">
			<p class="lumina-form-subtitle">Pengelompokan aset tetap dan pemetaan akun jurnal</p>
		</div>
		<div class="card-body">
			<form method="post" action="<?= site_url('Operasional/simpan_kategori_aset') ?>" class="lumina-submit-lock" data-loading-text="Menyimpan...">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
				<input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

				<div class="form-row">
					<div class="col-12 mb-3">
						<label class="form-control-label text-xs" for="nama_kategori">Nama Kategori <span class="text-danger" aria-hidden="true">*</span></label>
						<input type="text" id="nama_kategori" name="nama_kategori" class="form-control" maxlength="120" required
							placeholder="Contoh: Peralatan Kantor / Elektronik"
							value="<?= $item ? html_escape($item->nama_kategori) : '' ?>">
					</div>
				</div>

				<div class="form-row">
					<div class="col-12 col-sm-6 col-lg-4 mb-3">
						<label class="form-control-label text-xs" for="akun_aset_id">Akun Aset Tetap <span class="text-danger" aria-hidden="true">*</span></label>
						<select id="akun_aset_id" name="akun_aset_id" class="form-control" required>
							<option value="">-- Pilih Akun Aset --</option>
							<?php foreach ($akun_aset as $ak): ?>
								<option value="<?= (int) $ak['id'] ?>" <?= ($item && (int) $item->akun_aset_id === (int) $ak['id']) ? 'selected' : '' ?>>
									<?= html_escape($ak['kode_akun'] . ' - ' . $ak['nama_akun']) ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-12 col-sm-6 col-lg-4 mb-3">
						<label class="form-control-label text-xs" for="akun_akumulasi_id">Akun Akumulasi Penyusutan <span class="text-danger" aria-hidden="true">*</span></label>
						<select id="akun_akumulasi_id" name="akun_akumulasi_id" class="form-control" required>
							<option value="">-- Pilih Akun Akumulasi --</option>
							<?php foreach ($akun_akumulasi as $ak): ?>
								<option value="<?= (int) $ak['id'] ?>" <?= ($item && (int) $item->akun_akumulasi_id === (int) $ak['id']) ? 'selected' : '' ?>>
									<?= html_escape($ak['kode_akun'] . ' - ' . $ak['nama_akun']) ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-12 col-sm-6 col-lg-4 mb-3">
						<label class="form-control-label text-xs" for="akun_beban_susut_id">Akun Beban Penyusutan <span class="text-danger" aria-hidden="true">*</span></label>
						<select id="akun_beban_susut_id" name="akun_beban_susut_id" class="form-control" required>
							<option value="">-- Pilih Akun Beban Penyusutan --</option>
							<?php foreach ($akun_beban as $ak): ?>
								<option value="<?= (int) $ak['id'] ?>" <?= ($item && (int) $item->akun_beban_susut_id === (int) $ak['id']) ? 'selected' : '' ?>>
									<?= html_escape($ak['kode_akun'] . ' - ' . $ak['nama_akun']) ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>

				<div class="mb-3">
					<div class="custom-control custom-checkbox">
						<input type="checkbox" class="custom-control-input" id="aktif" name="aktif" value="1"
							<?= (! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>>
						<label class="custom-control-label text-sm" for="aktif">Kategori Aktif (tampil pada pilihan transaksi Pembelian Aset Tetap)</label>
					</div>
				</div>

				<div class="lumina-form-actions">
					<a href="<?= site_url('KategoriAset') ?>" class="btn btn-outline-secondary">Batal</a>
					<button type="submit" class="btn btn-primary">Simpan Kategori</button>
				</div>
			</form>
		</div>
	</div>
</div>
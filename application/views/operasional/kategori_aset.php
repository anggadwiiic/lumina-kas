<div class="container-fluid mt--6">
	<?php if ($this->session->flashdata('lumina_ok')): ?>
		<div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
	<?php elseif ($this->session->flashdata('lumina_err')): ?>
		<div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
	<?php endif; ?>

	<div class="card mb-4">
		<div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
			<div>
				<h2 class="h4 mb-1" style="color: #0f172a;">Daftar Kategori Aset Tetap</h2>
				<p class="text-sm mb-0" style="color: #475569;">Pengaturan pemetaan akun aset tetap, akumulasi penyusutan, dan beban penyusutan untuk pembelian aset baru.</p>
			</div>
			<div class="d-flex flex-wrap align-items-center no-print" style="gap: 0.5rem;">
				<?php if (rbac_can('kategori_aset', 'tambah')): ?>
					<a href="<?= site_url('Operasional/kategori_aset_form') ?>" class="btn btn-sm btn-primary">
						<i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah Kategori Aset
					</a>
				<?php endif; ?>
				<?php if (rbac_can('kategori_aset', 'print')): ?>
					<button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
						<i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
					</button>
				<?php endif; ?>
			</div>
		</div>
		<div class="card-body">
			<?php if (empty($rows)): ?>
				<div class="text-center py-4" style="color: #475569;">
					<p class="mb-0">Belum ada kategori aset tetap. Klik Tambah Kategori Aset untuk menambahkan kategori baru.</p>
				</div>
			<?php else: ?>
				<div class="table-responsive">
					<table class="table table-hover align-items-center">
						<thead class="thead-light">
							<tr>
								<th style="width: 50px;">No</th>
								<th>Nama Kategori</th>
								<th>Akun Aset Tetap</th>
								<th>Akun Akumulasi Penyusutan</th>
								<th>Akun Beban Penyusutan</th>
								<th>Status</th>
								<?php if (rbac_can('kategori_aset', 'ubah') || rbac_can('kategori_aset', 'hapus')): ?>
									<th class="no-print">Aksi</th>
								<?php endif; ?>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($rows as $idx => $r): ?>
								<?php
								$is_aktif     = ((int) $r['aktif'] === 1);
								$badge_cls    = $is_aktif ? 'badge-success' : 'badge-secondary';
								$status_label = $is_aktif ? 'AKTIF' : 'NONAKTIF';
								?>
								<tr>
									<td><?= $idx + 1 ?></td>
									<td>
										<strong><?= html_escape($r['nama_kategori']) ?></strong>
									</td>
									<td class="text-xs"><?= html_escape($r['akun_aset'] ? $r['akun_aset'] : '-') ?></td>
									<td class="text-xs"><?= html_escape($r['akun_akumulasi'] ? $r['akun_akumulasi'] : '-') ?></td>
									<td class="text-xs"><?= html_escape($r['akun_beban'] ? $r['akun_beban'] : '-') ?></td>
									<td><span class="badge <?= $badge_cls ?>"><?= html_escape($status_label) ?></span></td>
									<?php if (rbac_can('kategori_aset', 'ubah') || rbac_can('kategori_aset', 'hapus')): ?>
										<td class="no-print">
											<div class="d-inline-flex align-items-center" style="gap: 0.35rem;">
												<?php if (rbac_can('kategori_aset', 'ubah')): ?>
													<a href="<?= site_url('Operasional/kategori_aset_form/' . (int) $r['id']) ?>"
														class="btn btn-sm btn-outline-primary"
														title="Ubah"
														aria-label="Ubah <?= html_escape($r['nama_kategori']) ?>">
														<i class="fas fa-edit" aria-hidden="true"></i>
													</a>
												<?php endif; ?>
												<?php if (rbac_can('kategori_aset', 'hapus')): ?>
													<form method="post"
														action="<?= site_url('Operasional/hapus_kategori_aset/' . (int) $r['id']) ?>"
														class="d-inline lumina-submit-lock"
														data-confirm-variant="danger"
														data-confirm-title="Hapus Kategori Aset?"
														data-confirm-message="Kategori <?= html_escape($r['nama_kategori']) ?> akan dihapus permanen jika belum pernah digunakan pada Daftar Aset Tetap maupun Input Transaksi."
														data-confirm-text="Ya, Hapus"
														data-cancel-text="Batal"
														data-loading-text="Menghapus...">
														<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
														<button type="submit"
															class="btn btn-sm btn-outline-danger"
															title="Hapus"
															aria-label="Hapus <?= html_escape($r['nama_kategori']) ?>">
															<i class="fas fa-trash-alt" aria-hidden="true"></i>
														</button>
													</form>
												<?php endif; ?>
											</div>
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
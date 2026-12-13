<div class="container-fluid mt--6">
	<?php if ($this->session->flashdata('lumina_ok')): ?>
		<div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('lumina_ok')) ?></div>
	<?php elseif ($this->session->flashdata('lumina_err')): ?>
		<div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('lumina_err')) ?></div>
	<?php endif; ?>

	<div class="row">
		<div class="col-12">
			<div class="card mb-4">
				<div class="card-header bg-white pb-2">
					<div class="row align-items-center">
						<div class="col-md-7">
							<h2 class="h4 mb-1" style="color: #0f172a;">Daftar Aset Tetap</h2>
							<p class="text-sm mb-0" style="color: #475569;">Inventaris aset tetap usaha beserta nilai perolehan, nilai residu, dan penyusutan per bulan.</p>
						</div>
						<div class="col-md-5 text-md-right mt-2 mt-md-0 d-flex flex-wrap align-items-center justify-content-md-end no-print" style="gap: 0.5rem;">
							<?php if (rbac_can('input_transaksi', 'tambah')): ?>
								<a href="<?= site_url('Transaksi/tambah') ?>" class="btn btn-sm btn-primary">
									<i class="fas fa-plus mr-1" aria-hidden="true"></i>Beli Aset via Transaksi
								</a>
							<?php endif; ?>
							<?php if (rbac_can('daftar_aset_tetap', 'print')): ?>
								<button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
									<i class="ni ni-single-copy-04 mr-1" aria-hidden="true"></i>Cetak
								</button>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div class="card-body pt-2">
					<?php if (empty($rows)): ?>
						<div class="text-center py-4 text-muted">
							<p class="mb-0">Belum ada aset tetap yang tercatat.</p>
						</div>
					<?php else: ?>
						<div class="table-responsive">
							<table class="table table-hover align-items-center table-flush">
								<thead class="thead-light">
									<tr>
										<th scope="col">Kode Aset</th>
										<th scope="col">Nama Aset</th>
										<th scope="col">Kategori</th>
										<th scope="col">Akun Aset</th>
										<th scope="col">Tgl Perolehan</th>
										<th scope="col" class="text-right">Harga Perolehan</th>
										<th scope="col" class="text-right">Nilai Residu</th>
										<th scope="col" class="text-right">Umur (Thn)</th>
										<th scope="col" class="text-right">Susut/Bln</th>
										<th scope="col">Status</th>
										<?php if (rbac_can('daftar_aset_tetap', 'ubah')): ?>
											<th scope="col" class="no-print">Aksi</th>
										<?php endif; ?>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($rows as $r): ?>
										<tr>
											<td class="font-weight-bold"><?= html_escape($r['kode_aset']) ?></td>
											<td>
												<div class="font-weight-bold" style="color: #0f172a;"><?= html_escape($r['nama_aset']) ?></div>
												<small class="text-muted">Sumber: <?= html_escape($r['sumber']) ?></small>
											</td>
											<td><?= html_escape($r['nama_kategori']) ?></td>
											<td><?= html_escape($r['akun_aset']) ?></td>
											<td><?= date('d/m/Y', strtotime($r['tgl_perolehan'])) ?></td>
											<td class="text-right">Rp <?= number_format((float) $r['harga_perolehan'], 0, ',', '.') ?></td>
											<td class="text-right">Rp <?= number_format((float) $r['nilai_residu'], 0, ',', '.') ?></td>
											<td class="text-right"><?= number_format((int) $r['umur_tahun'], 0, ',', '.') ?></td>
											<td class="text-right font-weight-bold">Rp <?= number_format((float) $r['susut_per_bulan'], 0, ',', '.') ?></td>
											<td>
												<span class="badge <?= $r['status_aset'] === 'Aktif' ? 'badge-success' : 'badge-danger' ?>">
													<?= html_escape($r['status_aset']) ?>
												</span>
											</td>
											<?php if (rbac_can('daftar_aset_tetap', 'ubah')): ?>
												<td class="no-print">
													<a href="<?= site_url('Operasional/aset_tetap_form/' . (int) $r['id']) ?>"
														class="btn btn-sm btn-outline-primary"
														title="Edit"
														aria-label="Edit <?= html_escape($r['kode_aset']) ?>">
														<i class="fas fa-edit" aria-hidden="true"></i>
													</a>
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
	</div>
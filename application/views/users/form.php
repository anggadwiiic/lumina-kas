    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white pb-2 d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
          <div>
            <h2 class="h4 mb-0" style="color: #0f172a;"><?= html_escape($title) ?></h2>
          </div>
          <a href="<?= site_url('Users') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Daftar
          </a>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Users/simpan') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-md-2 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="user-username">Username</label>
                <input type="text" name="username" id="user-username" class="form-control form-control-sm" required maxlength="50" value="<?= $item ? html_escape($item->username) : '' ?>">
              </div>
              <div class="col-md-3 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="user-nama">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="user-nama" class="form-control form-control-sm" required maxlength="120" value="<?= $item ? html_escape($item->nama_lengkap) : '' ?>">
              </div>
              <div class="col-md-3 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="user-email">Email</label>
                <input type="email" name="email" id="user-email" class="form-control form-control-sm" maxlength="120" value="<?= $item ? html_escape((string) $item->email) : '' ?>">
              </div>
              <div class="col-md-2 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="user-role">Peran (Role)</label>
                <select name="role_id" id="user-role" class="form-control form-control-sm" required>
                  <?php foreach ($roles as $rl): ?>
                    <option value="<?= (int) $rl['id'] ?>" <?= ($item && (int) $item->role_id === (int) $rl['id']) ? 'selected' : '' ?>>
                      <?= html_escape($rl['nama_role']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-2 col-sm-6 mb-3">
                <label class="form-control-label text-xs" for="user-pass">Kata Sandi</label>
                <input type="password" name="password" id="user-pass" class="form-control form-control-sm" placeholder="Min. 6 karakter" <?= $item ? '' : 'required' ?>>
              </div>
            </div>

            <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 1rem;">
              <label class="mb-0 text-sm">
                <input type="checkbox" name="aktif" value="1" <?= ( ! $item || (int) $item->aktif === 1) ? 'checked' : '' ?>> Akun Aktif
              </label>
              <small style="color: #475569;">Kosongkan kata sandi saat mengubah user jika tidak ingin mengganti password.</small>
              <div class="ml-auto d-flex" style="gap: 0.5rem;">
                <button type="submit" class="btn btn-primary btn-sm">Simpan User</button>
                <a href="<?= site_url('Users') ?>" class="btn btn-outline-secondary btn-sm">Batal</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

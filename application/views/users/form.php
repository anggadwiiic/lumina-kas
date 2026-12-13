    <div class="container-fluid mt--6">
      <div class="card mb-4">
        <div class="card-header bg-white">
          <p class="lumina-form-subtitle">Profil pengguna, peran akses, dan kata sandi</p>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('Users/simpan') ?>" class="lumina-submit-lock">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="id" value="<?= $item ? (int) $item->id : 0 ?>">

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="user-username">Username <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" name="username" id="user-username" class="form-control" required maxlength="50" value="<?= $item ? html_escape($item->username) : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-8 mb-3">
                <label class="form-control-label text-xs" for="user-nama">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" name="nama_lengkap" id="user-nama" class="form-control" required maxlength="120" value="<?= $item ? html_escape($item->nama_lengkap) : '' ?>">
              </div>
            </div>

            <div class="form-row">
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="user-email">Email</label>
                <input type="email" name="email" id="user-email" class="form-control" maxlength="120" value="<?= $item ? html_escape((string) $item->email) : '' ?>">
              </div>
              <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="user-role">Peran (Role) <span class="text-danger" aria-hidden="true">*</span></label>
                <select name="role_id" id="user-role" class="form-control" required>
                  <?php foreach ($roles as $rl): ?>
                    <option value="<?= (int) $rl['id'] ?>" <?= ($item && (int) $item->role_id === (int) $rl['id']) ? 'selected' : '' ?>>
                      <?= html_escape($rl['nama_role']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-lg-4 mb-3">
                <label class="form-control-label text-xs" for="user-pass">Kata Sandi<?= $item ? '' : ' <span class="text-danger" aria-hidden="true">*</span>' ?></label>
                <div class="input-group">
                  <input type="password" name="password" id="user-pass" class="form-control" placeholder="Min. 6 karakter" <?= $item ? '' : 'required' ?>>
                  <div class="input-group-append">
                    <button type="button" class="btn btn-outline-secondary" id="toggle-user-pass" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                      <i class="fas fa-eye" aria-hidden="true"></i>
                    </button>
                  </div>
                </div>
                <small class="form-text" style="color: #475569;">Kosongkan kata sandi saat mengubah user jika tidak ingin mengganti password. Status aktif/nonaktif akun diatur melalui menu aksi pada daftar pengguna.</small>
              </div>
            </div>

            <div class="lumina-form-actions">
              <a href="<?= site_url('Users') ?>" class="btn btn-outline-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <script>
      (function() {
        var toggleBtn = document.getElementById('toggle-user-pass');
        var passInput = document.getElementById('user-pass');
        if (!toggleBtn || !passInput) return;
        toggleBtn.addEventListener('click', function() {
          var isHidden = passInput.type === 'password';
          passInput.type = isHidden ? 'text' : 'password';
          var icon = toggleBtn.querySelector('i');
          if (icon) {
            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);
          }
          var label = isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
          toggleBtn.setAttribute('aria-label', label);
          toggleBtn.setAttribute('title', label);
        });
      })();
    </script>

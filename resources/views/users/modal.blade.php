<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="u_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="u_name" name="name" placeholder="Nama user" required>
                    </div>

                    <div class="mb-3">
                        <label for="u_email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="u_email" name="email" placeholder="email@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="u_pass" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="u_pass" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="createMemberModal" tabindex="-1" aria-labelledby="createMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createMemberModalLabel">Tambah Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('members.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="mem_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mem_name" name="name" placeholder="Nama member" required>
                    </div>

                    <div class="mb-3">
                        <label for="mem_email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="mem_email" name="email" placeholder="email@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="mem_phone" class="form-label">No. Telepon</label>
                        <input type="text" class="form-control" id="mem_phone" name="phone" placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="mb-3">
                        <label for="mem_address" class="form-label">Alamat</label>
                        <textarea class="form-control" id="mem_address" name="address" rows="3" placeholder="Alamat lengkap"></textarea>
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

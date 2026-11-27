<div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createProductModalLabel">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="prod_name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="prod_name" name="name" placeholder="Masukkan nama produk" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prod_price" class="form-label">Harga <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="prod_price" name="price" placeholder="0" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prod_stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="prod_stock" name="stock" placeholder="0" min="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="prod_image" class="form-label">Gambar Produk</label>
                        <input type="file" class="form-control" id="prod_image" name="image" accept="image/*">
                        <small class="text-muted">Opsional, format JPG/PNG maksimal 2MB.</small>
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

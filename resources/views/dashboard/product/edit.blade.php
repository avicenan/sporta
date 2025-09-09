<form action="#" method="POST" enctype="multipart/form-data" id="edit-form">
    @csrf
    @method('PUT')
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="editProductModalLabel">Edit produk</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="edit-name" class="form-label">Nama produk</label>
                        <input type="text" class="form-control" id="edit-name" aria-describedby="name"
                            placeholder="Adidas bola lapangan - hitam" name="name" value="#" required>
                        @error('name')
                            <div class="invalid-feedback" id="name-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit-category_id" class="form-label">Kategori</label>
                        <div class="input-group">
                            <label class="input-group-text" for="edit-category_id" id="categoryIconImg"></label>
                            <select class="form-select" id="edit-category_id" name="category_id" required>
                                @isset($categories)
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit-stock" class="form-label">Stok</label>
                        <div class="input-group">
                            <input type="number" class="form-control" placeholder="0" aria-describedby="button-addon2"
                                id="edit-stock" readonly disabled>
                            <button type="button" class="btn btn-outline-info pb-1" data-bs-title="Tambah stok"
                                id="add-stock-button" data-bs-toggle="modal" data-bs-target="#addStockModal">
                                <span class="material-symbols-rounded fs-5" data-bs-toggle="tooltip"
                                    data-bs-title="Tambah stok">exposure_plus_1</span>
                            </button>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label for="edit-price" class="form-label">Harga satuan</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp.</span>
                            <input type="number" class="form-control" id="edit-price" aria-label="price" name="price"
                                value="#" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <img id="edit-photo-preview" src="" alt="Image Preview"
                            onerror="this.src='{{ asset('storage/placeholder/placeholder-img.png') }}'"
                            class="img-fluid img-thumbnail object-fit-contain" style="max-height: 200px">
                    </div>

                    <div class="mb-3">
                        <label for="edit-photo" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="edit-photo" name="photo" accept="image/*"
                            onchange="previewEditImage(event)">
                    </div>

                    <div class="mb-3">
                        <label for="edit-description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" aria-label="With textarea" name="description" id="edit-description" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="edit-status" class="form-label">Status</label>
                        <select class="form-select" id="edit-status" name="status">
                            <option value="aktif">Aktif</option>
                            <option value="non-aktif">Non-aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</form>

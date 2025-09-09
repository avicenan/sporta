<form action="/products" method="POST" enctype="multipart/form-data" id="create-form">
    @csrf
    <div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="createProductModalLabel">Tambah produk</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama produk</label>
                        <input type="text" class="form-control" id="name" aria-describedby="name"
                            placeholder="Adidas bola lapangan - hitam" name="name" value="{{ old('name') }}"
                            required>
                        <div id="errorName" class="form-text d-none"></div>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <div class="input-group">
                            <label class="input-group-text" for="category_id" id="categoryIconImg"></label>
                            <select class="form-select" id="category" name="category_id" onchange="" required>
                                @isset($categories)
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Stok awal</label>
                        <input type="number" class="form-control" id="stock" aria-describedby="stock"
                            placeholder="25" name="stock" value="{{ old('stock') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Harga satuan</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp.</span>
                            <input type="number" class="form-control" aria-label="price" name="price"
                                value="{{ old('price') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <img id="preview" src="{{ asset('storage/placeholder/placeholder-img.png') }}"
                            alt="Image Preview" class="img-fluid img-thumbnail object-fit-contain"
                            style="max-height: 200px">
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*"
                            onchange="previewImage(event)">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" aria-label="With textarea" name="description" id="description" required></textarea>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="status" id="status" checked
                            value="aktif">
                        <label class="form-check-label" for="status">Aktifkan status produk</label>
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

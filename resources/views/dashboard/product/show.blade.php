<div class="modal fade" id="showProductModal" tabindex="-1" aria-labelledby="showProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="showProductModalLabel">Lihat produk</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3">
                    <label for="show-name" class="form-label">Nama produk</label>
                    <input type="text" class="form-control" id="show-name" value="#" disabled readonly>
                </div>

                <div class="mb-3">
                    <label for="show-category_id" class="form-label">Kategori</label>
                    <input type="text" class="form-control" id="show-category_id" value="#" disabled readonly>
                </div>

                <div class="mb-3">
                    <label for="show-stock" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="show-stock" value="#" disabled readonly>
                    <div id="stockHelp" class="form-text"><a href="#">Lihat riwayat</a></div>
                </div>

                <div class="mb-3">
                    <label for="show-price" class="form-label">Harga satuan</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp.</span>
                        <input type="number" class="form-control" id="show-price" disabled readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="show-photo" class="form-label">Foto</label>
                    <div class="">
                        <img id="show-photo" src="" alt="Image Preview"
                            onerror="this.src='{{ asset('storage/placeholder/placeholder-img.png') }}'"
                            class="img-fluid img-thumbnail object-fit-contain" style="max-height: 200px">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="show-description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="show-description" rows="3" disabled readonly></textarea>
                </div>

                <div class="mb-3">
                    <label for="show-status" class="form-label">Status produk</label>
                    <input type="text" class="form-control" id="show-status" value="#" disabled readonly>
                </div>


            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-warning pb-1" data-bs-toggle="modal" data-bs-target="#editProductModal"
                    id="edit-product-button">
                    <span class="material-symbols-rounded fs-5" data-bs-toggle="tooltip"
                        data-bs-title="Sunting produk">edit</span>
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

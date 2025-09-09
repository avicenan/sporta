<form action="#" method="POST" id="add-stock-form">
    @csrf
    @method('PUT')
    <div class="modal fade" id="addStockModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah stok</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product" class="form-label">Produk</label>
                        <input type="text" class="form-control" id="add-stock-product" readonly disabled>
                    </div>

                    <div class="mb-3">
                        <label for="information" class="form-label">Jumlah penambahan</label>
                        <div class="input-group">
                            <input type="number" class="form-control" placeholder="0" id="now-stock" readonly disabled>
                            <span class="input-group-text">+</span>
                            <input type="number" class="form-control" placeholder="5" id="add-stock" name="qty"
                                value="{{ old('qty') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="information" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="information" name="information"
                            placeholder="vendor A, suplai bulanan" required>
                        <div id="informationHelp" class="form-text">Keterangan berisi siapa yang menambahkan
                            stok
                            dan darimana stok berasal.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</form>

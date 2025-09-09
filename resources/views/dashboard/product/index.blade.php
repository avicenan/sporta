@extends('layouts.dashboard-app')
@section('content')
    <div class="d-flex justify-content-between align-items-baseline gap-2 mb-2">
        <div class="d-flex gap-2">
            <button class="btn btn-outline-dark d-flex align-items-center" data-bs-toggle="modal"
                data-bs-target="#createProductModal">
                <div class="pt-1"><span class="material-symbols-rounded">add_circle</span></div>
                <div class="ms-2">Tambah produk</div>
            </button>
            <button class="btn btn-outline-dark d-flex align-items-center" id="print-button" onclick="printTable()">
                <div class="pt-1"><span class="material-symbols-rounded">print</span></div>
                <div class="ms-2">Cetak</div>
            </button>
        </div>
        <div class="d-flex">
            {{ $products->links() }}
        </div>
    </div>

    {{-- Success Alert Product --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endisset

    {{-- Error Alert Product --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endisset

    {{-- Products List --}}
    <div class="card p-3 mb-2">
        <table class="table table-striped table-bordered table-hover p-4" id="printTable">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if ($products->isEmpty())
                    <tr>
                        <td colspan="8">Tidak ada produk ditemukan</td>
                    </tr>
                @else
                    @foreach ($products as $product)
                        <tr class="@if ($product->status == 'non-aktif') table-secondary @endif">
                            <th scope="row">{{ $product->id }}</th>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>Rp. {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $product->photo) }}"
                                    onerror="this.src='{{ asset('storage/placeholder/placeholder-img.png') }}'"
                                    alt="" class="img-fluid img-thumbnail object-fit-contain"
                                    style="max-height: 75px">
                            </td>
                            <td>{{ $product->status }}</td>
                            <td>
                                <button class="btn btn-outline-warning pb-1" data-bs-toggle="modal"
                                    data-bs-target="#editProductModal" onclick="editProduct({{ $product }})">
                                    <span class="material-symbols-rounded fs-5" data-bs-toggle="tooltip"
                                        data-bs-title="Sunting produk">edit</span>
                                </button>
                                <button class="btn btn-outline-primary pb-1" data-bs-toggle="modal"
                                    data-bs-target="#showProductModal" onclick="showProduct({{ $product }})">
                                    <span class="material-symbols-rounded fs-5" data-bs-toggle="tooltip"
                                        data-bs-title="Lihat detail">visibility</span>
                                </button>
                                <button class="btn btn-outline-info pb-1" data-bs-title="Tambah stok"
                                    id="addStockButton" data-bs-toggle="modal" data-bs-target="#addStockModal"
                                    onclick="addStock({{ $product }})">
                                    <span class="material-symbols-rounded fs-5" data-bs-toggle="tooltip"
                                        data-bs-title="Tambah produk">exposure_plus_1</span>
                                </button>
                                {{-- <button class="btn btn-outline-danger pb-1">
                                    <span class="material-symbols-rounded fs-5" data-bs-toggle="tooltip"
                                        data-bs-title="Hapus produk">delete</span>
                                </button> --}}

                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    {{-- Pagination Nav --}}
    <div class="mb-2"><i>Menampilkan hasil dari {{ $products->firstItem() }} sampai {{ $products->lastItem() }}
            dari
            {{ $products->total() }}</i>
    </div>
    <div class="d-flex">
        {{ $products->links() }}
    </div>

    {{-- MODAL --}}

    {{-- Create Product Modal --}}
    @include('dashboard.product.create')

    {{-- Show Product Modal --}}
    @include('dashboard.product.show')

    {{-- Edit Product Modal --}}
    @include('dashboard.product.edit')

    {{-- Add Stock Modal --}}
    @include('dashboard.product.add-stock')

    <script>
        // print data
        function printTable() {
            const table = $('#printTable');
            const newTable = $('<table>').addClass('table table-striped table-bordered table-hover');
            const nowDate = new Date().toLocaleDateString('id-ID');
            newTable.html(table.html());

            newTable.find('tr').each(function() {
                $(this).find('th:last-child, td:last-child').remove();
            });

            const newWin = window.open('', '', 'height=1123,width=794');
            newWin.document.write('<html><head><title>Print</title>');
            newWin.document.write(
                '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">'
            );
            newWin.document.write('</head><body>');
            newWin.document.write('<div class="container p-5"><h1 class="text-center">Data Produk ' + nowDate +
                '</h1><br>');
            newWin.document.write(newTable[0].outerHTML);
            newWin.document.write('</div></body></html>');
            newWin.document.close();
            newWin.print();
        }
    </script>
@endsection

@extends('layouts.app')

@section('title', 'Warehouse Dashboard')

@section('content')

{{-- HEADER DASHBOARD --}}
<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <div>
        <h1 class="fw-bold mb-1">Warehouse Dashboard</h1>
    </div>
</div>

{{-- CONTENT --}}
<div class="container-fluid">

    <div class="row mt-3">

        @forelse ($products as $product)

            <div class="col-lg-4 col-md-6 mb-3">
                <div class="card shadow-sm rounded-3 h-100">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                        <p class="card-text text-muted mb-2">
                            Deskripsi singkat barang atau informasi lainnya.
                        </p>
                    </div>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <strong>Stok:</strong> {{ $product->stock }}
                        </li>
                    </ul>

                </div>
            </div>

        @empty

            <div class="col-12 text-center py-5">
                <div class="alert alert-info">
                    <strong>Tidak ada produk.</strong> Silakan tambahkan produk terlebih dahulu.
                </div>
            </div>

        @endforelse

    </div>

</div>


@endsection

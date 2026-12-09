@extends('admin.layouts.app')

@section('title', 'Detail Food')

@section('content')
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Food</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin-foods.index') }}">Daftar Food</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Food</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->
    <h6 class="mb-0 text-uppercase">Detail Food</h6>
    <hr/>
    <div class="card">
        <div class="card-body">
            <div class="container mt-5 mb-5">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded">
                            <div class="card-body">
                                <img src="{{ asset('/storage/foodgambar/'.$food->gambar) }}" class="rounded" style="width: 100%">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm rounded">
                            <div class="card-body">
                                <h3>{{ strtoupper($food->nama) }}</h3>
                                <hr />
                                <p><strong>Kategori:</strong> {{ strtoupper($food->kategori) }}</p>
                                <p><strong>Harga:</strong> Rp {{ number_format($food->harga, 2, ',', '.') }}</p>
                                <p><strong>Stok:</strong> {{ $food->stok }}</p>
                                <hr />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

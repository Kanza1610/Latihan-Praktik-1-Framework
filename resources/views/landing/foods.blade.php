@extends('landing.layouts.app')

@section('content')
    <main>
        <!-- breadcrumb-area -->
        <section class="breadcrumb-area breadcrumb-bg" data-background="{{ asset('landing/img/bg/breadcrumb_bg.jpg') }}">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">Our <span>Food</span></h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('Home') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Food</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->

        <!-- food-area -->
        <section class="movie-area movie-bg" data-background="{{ asset('landing/img/bg/movie_bg.jpg') }}">
            <div class="container">
                <div class="row align-items-end mb-60">
                    <div class="col-lg-6">
                        <div class="section-title text-center text-lg-left">
                            <span class="sub-title">CINEMA SNACKS &amp; BEVERAGES</span>
                            <h2 class="title">Menu Food</h2>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="movie-page-meta">
                            <div class="tr-movie-menu-active text-center">
                                <button class="active" data-filter="*">All</button>
                                <button class="" data-filter=".cat-popcorn">Popcorn</button>
                                <button class="" data-filter=".cat-bakery">Bakery</button>
                                <button class="" data-filter=".cat-drink">Drink</button>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($foods->isEmpty())
                    <div class="row">
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h4 class="text-white mb-2">Menu Food Belum Tersedia</h4>
                                <p class="text-muted mb-4">Silakan tambahkan data menu food melalui halaman Admin.</p>
                                <a href="{{ route('admin-foods.index') }}" class="btn">Kelola di Admin</a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="row tr-movie-active">
                        @foreach ($foods as $item)
                            <div class="col-xl-3 col-lg-4 col-sm-6 grid-item grid-sizer cat-{{ $item->kategori }}">
                                <div class="movie-item movie-item-three mb-50">
                                    <div class="movie-poster">
                                        <img src="{{ asset('storage/foodgambar/' . $item->gambar) }}" alt="{{ $item->nama }}">
                                        <ul class="overlay-btn">
                                            <li>
                                                <a href="{{ asset('storage/foodgambar/' . $item->gambar) }}" class="popup-image btn">Lihat Foto</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="movie-content">
                                        <div class="top">
                                            <h5 class="title">{{ strtoupper($item->nama) }}</h5>
                                            <span class="date">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="bottom">
                                            <ul>
                                                <li><span class="quality">{{ strtoupper($item->kategori) }}</span></li>
                                                <li>
                                                    <span class="duration">
                                                        <i class="fas fa-box"></i> Stok: {{ $item->stok }}
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        <!-- food-area-end -->
    </main>
@endsection

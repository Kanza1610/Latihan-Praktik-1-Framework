@extends('admin.layouts.app')

@section('title', 'Ubah Film')

@section('content')
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Film</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin-movies.index') }}">Daftar Film</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah Film</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->
    <h6 class="mb-0 text-uppercase">Ubah Film</h6>
    <hr/>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin-movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label class="font-weight-bold">POSTER</label>
                    <input type="file" name="poster" class="form-control @error('poster') is-invalid @enderror">

                    @error('poster')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">JUDUL</label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                    value="{{ old('judul', $movie->judul) }}" placeholder="Masukkan Judul Film">

                    @error('judul')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">SUTRADARA</label>
                    <input type="text" name="sutradara" class="form-control @error('sutradara') is-invalid @enderror"
                    value="{{ old('sutradara', $movie->sutradara) }}" placeholder="Masukkan Sutradara Film">

                    @error('sutradara')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">DURASI</label>
                    <input type="time" name="durasi" class="form-control @error('durasi') is-invalid @enderror"
                    value="{{ old('durasi', substr($movie->durasi, 0, 5)) }}">

                    @error('durasi')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">SINOPSIS</label>
                    <textarea name="sinopsis" class="form-control @error('sinopsis') is-invalid @enderror" rows="4">{{ old('sinopsis', $movie->sinopsis) }}</textarea>

                    @error('sinopsis')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-md btn-primary me-3">SIMPAN</button>
                <button type="reset" class="btn btn-md btn-warning">RESET</button>
            </form>
        </div>
    </div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Data Table')

@section('content')
<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Film</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
                                <li class="breadcrumb-item"><a href="javascript:;">Data Film</a>
								<li class="breadcrumb-item active" aria-current="page">Tambah Film</li>
							</ol>
						</nav>
					</div>
</div>
					
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">Tambah Film</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
                        <form action="{{ route('admin-movies.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Poster</label>
                                <input type="file" name="poster" class="form-control @error('poster') is-invalid @enderror" required>
                                @error('poster')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">judul</label>
                                <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" required>
                                @error('judul')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Sutradara</label>
                                <input type="text" name="sutradara" class="form-control @error('sutradara') is-invalid @enderror" required>
                                @error('sutradara')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Durasi</label>
                                <input type="text" name="durasi" class="form-control @error('durasi') is-invalid @enderror" required>
                                @error('durasi')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Sinopsis</label>
                                <textarea name="sinopsis" class="form-control @error('sinopsis') is-invalid @enderror" required></textarea>
                                @error('sinopsis')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <button class="btn btn-primary btn-primary" type="submit">Simpan</button>
                            <button class="btn btn-primary btn-warning" type="reset">Reset</button>

						
				</div>
				
@endsection

@push('styles')
<link href="{{ asset('admin/assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
                
               
				


@push('styles')
<link href="{{ asset('admin/assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('admin/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin/assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/table-datatable.js') }}"></script>
@endpush

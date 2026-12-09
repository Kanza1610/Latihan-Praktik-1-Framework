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
								<li class="breadcrumb-item active" aria-current="page">Data Film</li>
							</ol>
						</nav>
					</div>
</div>
					
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">Data Film</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<a href="{{ route('admin-movies.create') }}" class="btn btn-md btn-success">Tambah Film</a>
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>No</th>
										<th>Poster</th>
										<th>judul</th>
										<th>Sutradara</th>
										<th>Durasi</th>
										<th>aksi</th>
									</tr>
								</thead>
								<tbody>
									@forelse ($movies as $item)
									<tr>
										<td>Tiger Nixon</td>
										<td>System Architect</td>
										<td>Edinburgh</td>
										<td>61</td>
										<td>2011/04/25</td>
										<td>$320,800</td>
									</tr>
									@empty
									<div class="alert alert-danger">
										Data Film belum Tersedia.
									</div>
									@endforelse
								</tfoot>
								<tr>
										<th>No</th>
										<th>Poster</th>
										<th>judul</th>
										<th>Sutradara</th>
										<th>Durasi</th>
										<th>aksi</th>
									</tr>
							</table>
						</div>
					</div>
				</div>
				
@endsection

@push('styles')
<link href="{{ asset('admin/assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('admin/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin/assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/table-datatable.js') }}"></script>
@endpush

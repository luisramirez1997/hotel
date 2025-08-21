@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item active" aria-current="page">Tipo Urgencia</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row">
	<div class="col-12 col-sm-12">
		<div class="content-body">
			<div class="row">
				<div class="col-md-10">
					<section class="search-bar-wrapper">
						<div class="search-bar">
							{!! Form::open(['url'=>['tipourgencia/find'], 'method'=>'get']) !!}
							<fieldset class="search-input form-group position-relative">
								{!! Form::text('search', request()->input('search'), ['class'=>'form-control rounded-right form-control-lg shadow pl-2', 'placeholder'=>'Buscar','autofocus','autocomplete'=>'off']) !!}
								<button class="btn btn-primary search-btn rounded" type="submit">
									<span class="d-none d-sm-block">Buscar</span>
									<i class="bx bx-search d-block d-sm-none"></i>
								</button>
							</fieldset>
							{!! Form::close() !!}
						</div>
					</section>
				</div>
				<div class="col-md-2">
					@if(auth()->user()->rol->create)
						<a href="/tipourgencia/create" class="btn btn-outline-primary btn-lg btn-block">Crear Tipo</a>
					@endif
				</div>
			</div>
		</div>
	</div>
</div>
<section id="table-success">
	<div class="card">
		<!-- datatable start -->
		<div class="table-responsive">
			<table id="table-extended-success" class="table mb-0">
				<thead>
					<tr>
						<th>Nombre</th>
						<th>Fase 1</th>
						<th>Fase 2</th>
						<th>Fase 3</th>

						<th>Estado</th>
						<th>Acciones</th>
					</tr>
				</thead>
				<tbody>
					@foreach($tipourgencias as $tipo)
					<tr style="height: 0px">
						<td style="width: 530px;" class="text-bold-600">{{ $tipo->name }} <br> {{ $tipo->description }}
						</td>
						<td><span style="width: 50px; height: 20px; background: {{$tipo->vga1}}; padding: 2%;">
						&nbsp; &nbsp; &nbsp; &nbsp;</span> Hasta dia {{ $tipo->dias1 }} </td>
						<td><span style="width: 50px; height: 20px; background: {{$tipo->vga2}}; padding: 2%;">
						&nbsp; &nbsp; &nbsp; &nbsp;</span> Hasta dia {{ $tipo->dias1 + $tipo->dias2 }}</td>
						<td><span style="width: 50px; height: 20px; background: {{$tipo->vga3}}; padding: 2%;">
						&nbsp; &nbsp; &nbsp; &nbsp;</span> Hasta dia {{ $tipo->dias1 + $tipo->dias2 + $tipo->dias3 }}</td>


						<td class="text-bold-600">{!! $tipo->status() !!}</td>
						<td>{!! $tipo->actions() !!}</td>
					</tr>
					@endforeach
				</tbody>
			</table>
		</div>
		<!-- datatable ends -->
	</div>
	{{ $tipourgencias->appends(request()->input())->links() }}
</section>
@endsection
@section('css_vendor')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/swiper.min.css') }}">
@endsection

@section('css_page')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/search.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/swiper.css') }}">
@endsection

@section('js_page')
<script src="{{ mix('/js/page/swiper.min.js') }}"></script>
@endsection

@section('js_custom')
<script src="{{ mix('/js/custom/page-search.js') }}"></script>
<script src="/acciones/tipourgencia.js"></script>
@endsection
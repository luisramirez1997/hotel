@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/tramites">Tramites</a></li>
		<li class="breadcrumb-item active" aria-current="page">Creando Tramite</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Crear Tramite</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['tramites/create'], 'method'=>'post']) !!}
						<div class="form-body">
							<div class="row">
								<div class="col-md-6 form-group ">
									<label for="name">Nombre</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('name',null,['class'=>'form-control','id'=>'name','placeholder'=>'Nombre completo']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('name')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>

								
								<div class="col-md-6 form-group">
									<label for="id_servicio">Servicio</label>
									<div class="position-relative has-icon-left">
										{!! Form::select('id_servicio',$servicios,null,['class'=>'form-control','id'=>'id_servicio','id'=>'basicSelect']) !!}
										<div class="form-control-position">
											<i class="bx bx-user-circle"></i>
										</div>
									</div>
									@error('id_servicio')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>

																
					

								<div class="col-md-12 form-group ">
									<label for="description">Descripcion</label>
									<div class="position-relative has-icon-left">
										{!! Form::textarea('description',null,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'descripcion']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('description')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>
								

								<div class="col-md-12 form-group">
									<label for="documentos">Documentos</label>
									<div class="position-relative has-icon-left">
										{!! Form::select('documentos[]',$documentos,null,['class'=>'select2 form-control','id'=>'documentos','multiple']) !!}
									</div>
									@error('documentos')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>


								<div class="col-12 d-flex justify-content-end ">
									<button type="submit" class="btn btn-primary">Guardar</button>
								</div>
							</div>
						</div>
					{!! Form::close() !!}	
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
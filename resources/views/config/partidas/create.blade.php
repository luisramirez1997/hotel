@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/partidas">partidas</a></li>
		<li class="breadcrumb-item active" aria-current="page">Creando Partida</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Crear Partida</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['partidas/create'], 'method'=>'post']) !!}
						<div class="form-body">
							<div class="row">
								<div class="col-md-12 form-group ">
									<label for="nombre_segun_partida">Nombre</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('nombre_segun_partida',null,['class'=>'form-control','id'=>'nombre_segun_partida','placeholder'=>'Nombre completo']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('nombre_segun_partida')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>


								<div class="col-md-3 form-group">
									<label for="id_cita">Cita</label>
									<div class="position-relative has-icon-left">
										{!! Form::select('id_cita',$citas,null,['class'=>'form-control','id'=>'id_cita','id'=>'basicSelect']) !!}
										<div class="form-control-position">
											<i class="bx bx-user-circle"></i>
										</div>
									</div>
									@error('id_cita')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>
								

								<div class="col-md-3 form-group ">
									<label for="libro">Libro</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('libro',null,['class'=>'form-control','id'=>'libro', 'cols'=>'3','rows'=>'3','placeholder'=>'libro']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('libro')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>
								
								<div class="col-md-3 form-group ">
									<label for="folio">Folio</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('folio',null,['class'=>'form-control','id'=>'folio', 'cols'=>'3','rows'=>'3','placeholder'=>'folio']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('folio')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>
								
								<div class="col-md-3 form-group ">
									<label for="anio">Año</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('anio',null,['class'=>'form-control','id'=>'anio', 'cols'=>'3','rows'=>'3','placeholder'=>'año']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('anio')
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
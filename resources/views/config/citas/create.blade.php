@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/citas">Citas</a></li>
		<li class="breadcrumb-item active" aria-current="page">Creando Citas</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Crear Citas</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['citas/create'], 'method'=>'post']) !!}
						<div class="form-body">
							<div class="row">
								<div class="col-md-6 form-group ">
									<label for="nombre_interesado">Nombre del interesado</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('nombre_interesado',null,['class'=>'form-control','id'=>'nombre_interesado','placeholder'=>'Nombre completo']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('nombre_interesado')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>

								
								<div class="col-md-6 form-group ">
									<label for="nombre_notario">Nombre Notario</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('nombre_notario',null,['class'=>'form-control','id'=>'nombre_notario','placeholder'=>'Nombre completo']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('nombre_notario')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>



								<div class="col-md-6 form-group ">
									<label for="correo">Correo del solicitante</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('correo',null,['class'=>'form-control','id'=>'correo','placeholder'=>'Nombre completo']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('correo')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>

								
								<div class="col-md-6 form-group ">
									<label for="telefono">Telefono del solicitante</label>
									<div class="position-relative has-icon-left">
										{!! Form::text('telefono',null,['class'=>'form-control','id'=>'telefono','placeholder'=>'Nombre completo']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('telefono')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>

								
				
								<div class="col-md-6 form-group">
									<label for="id_tipocita">Tipo Cita</label>
									<div class="position-relative has-icon-left">
										{!! Form::select('id_tipocita',$tipocitas,null,['class'=>'form-control','id'=>'id_tipocita']) !!}
										<div class="form-control-position">
											<i class="bx bx-user-circle"></i>
										</div>
									</div>
									@error('id_tipocita')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>
				

								
								<div class="col-md-6 form-group">
									<label for="id_estados">Estados</label>
									<div class="position-relative has-icon-left">
										{!! Form::select('id_estado',$estados,null,['class'=>'form-control','id'=>'id_estado']) !!}
										<div class="form-control-position">
											<i class="bx bx-user-circle"></i>
										</div>
									</div>
									@error('id_estado')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>


								<div class="col-md-12 form-group ">
									<label for="description">Descripcion</label>
									<div class="position-relative has-icon-left">
										{!! Form::textarea('description',null,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'Breve nota']) !!}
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


@section('js_page')
<script src="{{ mix('/js/vendor/js/forms/repeater/jquery.repeater.min.js') }}"></script>
<script src="{{ mix('/js/scripts/forms/form-repeater.js') }}"></script>
@endsection
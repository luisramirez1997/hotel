@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/citas">citas</a></li>
		<li class="breadcrumb-item active" aria-current="page">Editando: {{ $cita->numero_referencia }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title"># Referencia: {{ $cita->numero_referencia }}</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['citas/update','id'=>$cita->id], 'method'=>'put']) !!}
						<div class="form-body">
							<div class="row">
							

							<div class="col-md-6 form-group ">
										<label for="nombre_notario">Nombre Notario</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('nombre_notario',$cita->nombre_notario,['class'=>'form-control','id'=>'nombre_notario','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('nombre_notario')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>



								<div class="col-md-6 form-group ">
										<label for="nombre_interesado">Nombre Intersado</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('nombre_interesado',$cita->nombre_interesado,['class'=>'form-control','id'=>'nombre_interesado','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('nombre_interesado')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>



								<div class="col-md-6 form-group ">
										<label for="correo">Correo</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('correo',$cita->correo_user,['class'=>'form-control','id'=>'correo','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('correo')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>



								<div class="col-md-6 form-group ">
										<label for="telefono">Telefono</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('telefono',$cita->telefono,['class'=>'form-control','id'=>'telefono','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('telefono')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>



									<div class="col-md-12 form-group ">
										<label for="description">Descripcion</label>
										<div class="position-relative has-icon-left">
											{!! Form::textarea('description',$cita->description,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'descripcion']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('description')
										<p class="text-danger">{{ $message }}</p>
										@enderror
									</div>  

									
								<div class="col-md-12 form-group">
									<label for="tramites">Tramites</label>
									<div class="position-relative has-icon-left">
										{!! Form::select('tramites[]',$tramites,$lista,['class'=>'select2 form-control','id'=>'tramites','multiple']) !!}
									</div>
									@error('tramites')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>


							
								
									<div class="col-12 d-flex justify-content-end ">
										<button type="submit" class="btn btn-primary">Actualizar</button>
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
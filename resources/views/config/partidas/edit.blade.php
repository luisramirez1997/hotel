@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/partidas">Partida</a></li>
		<li class="breadcrumb-item active" aria-current="page">Partida: {{ $partida->id }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Editando</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['partidas/update','id'=>$partida->id], 'method'=>'put']) !!}
						<div class="form-body">
							<div class="row">
								<div class="col-md-12 form-group ">
										<label for="nombre_segun_partida">Nombre segun partida</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('nombre_segun_partida',$partida->nombre_segun_partida,['class'=>'form-control','id'=>'nombre_segun_partida','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('nombre_segun_partida')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>

								{!! Form::hidden('id_cita', $partida->id_cita ) !!}

								<div class="col-md-4 form-group ">
									<label for="npartida">Partida No</label>
									
									<div class="position-relative has-icon-left">
										{!! Form::text('npartida',$partida->npartida,['class'=>'form-control','id'=>'npartida','placeholder'=>'Numero']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('npartida')
									<p class="text-danger">{{ $message }}</p>
									@enderror
							</div>

								<div class="col-md-4 form-group ">
										<label for="libro">Libro</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('libro',$partida->libro,['class'=>'form-control','id'=>'libro','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('libro')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>
								<div class="col-md-4 form-group ">
										<label for="folio">Folio</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('folio',$partida->folio,['class'=>'form-control','id'=>'folio','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('folio')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>
								<div class="col-md-4 form-group ">
										<label for="anio">Año</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('anio',$partida->anio,['class'=>'form-control','id'=>'anio','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('anio')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>



								<div class="col-md-6 form-group">
									<label for="partida_principal">Tipo Partida</label>
									<div class="position-relative has-icon-left">
										{!! Form::select('partida_principal',$tipos,$partida->principal,['class'=>'form-control','id'=>'partida_principal','id'=>'basicSelect']) !!}
										<div class="form-control-position">
											<i class="bx bx-user-circle"></i>
										</div>
									</div>
									@error('partida_principal')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>


									<div class="col-md-12 form-group ">
										<label for="description">Breve Nota</label>
										<div class="position-relative has-icon-left">
											{!! Form::textarea('description',$partida->description,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'descripcion']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('description')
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
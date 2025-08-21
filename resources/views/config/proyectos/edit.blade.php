@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/proyectos">proyecto</a></li>
		<li class="breadcrumb-item active" aria-current="page">proyecto: {{ $proyecto->id }}</li>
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
					{!! Form::open(['url'=>['proyectos/update','id'=>$proyecto->id], 'method'=>'put']) !!}
						<div class="form-body">
							<div class="row">
							<div class="col-md-6 form-group ">
										<label for="name">Nombre</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('name',$proyecto->name,['class'=>'form-control','id'=>'name','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('name')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>

								<!-- validamos que solo admins puedan cambiar la urgencia  -->
								@if(auth()->user()->id_rol == 1 ||auth()->user()->id_rol == 2) 
								<div class="col-md-6 form-group ">
										<label for="urgencia">Urgencia</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::select('id_urgencia',$urgencias,$proyecto->id_tipourgencia,['class'=>'form-control','id'=>'rol','id'=>'basicSelect']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('urgencia')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>
								<!-- de caso contrario envio oculto la urgencia del proyecto para actualizar -->
								@else
								{!! Form::hidden('id_urgencia', $proyecto->id_tipourgencia ) !!}

								@endif
						

									<div class="col-md-12 form-group ">
										<label for="description">Descripcion</label>
										<div class="position-relative has-icon-left">
											{!! Form::textarea('description',$proyecto->description,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'descripcion']) !!}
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
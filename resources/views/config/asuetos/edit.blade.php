@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/holidays">Asuetos</a></li>
		<li class="breadcrumb-item active" aria-current="page">Editando: {{ $holiday->name }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Añadir</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['holidays/update','id'=>$holiday->id], 'method'=>'put']) !!}
						<div class="form-body">
							<div class="row">
							<div class="col-md-3 form-group ">
										<label for="name">Nombre</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('name',$holiday->name,['class'=>'form-control','id'=>'name','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('name')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>



								<div class="col-md-3 form-group ">
										<label for="name">Dia</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('dia',asueto($holiday->fecha),['class'=>'form-control','id'=>'name','placeholder'=>'Nombre', 'disabled']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
					
								</div>


								
								<div class="col-md-6 form-group ">
									<label for="fecha">Fecha</label>
									<div class="position-relative has-icon-left">
										{!! Form::date('fecha',asueto($holiday->fecha),['class'=>'form-control datepicker','id'=>'fecha','placeholder'=>'Inicio','autocomplete'=>'off']) !!}


										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('fecha')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>




									<div class="col-md-12 form-group ">
										<label for="description">Descripcion</label>
										<div class="position-relative has-icon-left">
											{!! Form::textarea('description',$holiday->description,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'descripcion']) !!}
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
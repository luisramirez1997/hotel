@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/tipourgencia">Tipo Urgencia</a></li>
		<li class="breadcrumb-item active" aria-current="page">Creando Tipo</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Crear Tipo</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['tipourgencia/create'], 'method'=>'post']) !!}
						<div class="form-body">
							<div class="row">
								<div class="col-md-12 form-group ">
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


								
								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Fase 1</label>
										<input type="color" name="color1" id="color2"   value="#5cce5c"  class="form-control input-sm" placeholder="Fase 1">
										<p style="color: red;">{{ $errors->first('color2') }}</p>
									</div>
								</div>
								
								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Dias</label>
										<input type="number" name="dia1" id="dia1"   class="form-control input-sm" placeholder="Dias">
										<p style="dia1: red;">{{ $errors->first('dia22') }}</p>
									</div>
								</div>

								
								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Fase 2</label>
										<input type="color" name="color2" id="color2" value="#eeff00" class="form-control input-sm" placeholder="Fase 1">
										<p style="color: red;">{{ $errors->first('color2') }}</p>
									</div>
								</div>
								
								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Dias</label>
										<input type="number" name="dia2" id="dia2"   class="form-control input-sm" placeholder="Dias">
										<p style="dia2: red;">{{ $errors->first('dia22') }}</p>
									</div>
								</div>

								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Fase 3</label>
										<input type="color" name="color3" id="color3" value="#ff0019" class="form-control input-sm" placeholder="Fase 1">
										<p style="color3: red;">{{ $errors->first('color33') }}</p>
									</div>
								</div>

								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Dias</label>
										<input type="number" name="dia3" id="dia3"  class="form-control input-sm" placeholder="Dias">
										<p style="dia3: red;">{{ $errors->first('dia32') }}</p>
									</div>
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
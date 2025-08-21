@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/estados">Estados</a></li>
		<li class="breadcrumb-item active" aria-current="page">Editando: {{ $estado->name }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Crear</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['estados/update','id'=>$estado->id], 'method'=>'put']) !!}
						<div class="form-body">
							<div class="row">
								<div class="col-md-6 form-group ">
										<label for="name">Nombre</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('name',$estado->name,['class'=>'form-control','id'=>'name','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('name')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>



								<div class="col-md-6">
								<label for="tipo">Entidad</label>
                                                <div class="form-group">
                                                    <select data-placeholder="Select a state..."  name="tipo" class="select2-icons form-control" id="tipo">

													@if ($estado->tipo == 0)
															<option  value="1" data-icon="bx bxl-youtube" >CITA</option>
                                                            <option selected  value="0" data-icon="bx bxs-video-plus">PROYECTO</option>
													@else
													<option  selected value="1" data-icon="bx bxl-youtube" >CITA</option>
                                                    <option   value="0" data-icon="bx bxs-video-plus">PROYECTO</option>
													@endif
                                                    </select>
                                                </div>

								</div>

									<div class="col-md-12 form-group ">
										<label for="description">Descripcion</label>
										<div class="position-relative has-icon-left">
											{!! Form::textarea('description',$estado->description,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'descripcion']) !!}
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
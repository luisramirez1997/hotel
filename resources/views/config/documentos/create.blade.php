@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/documentos">Documentos</a></li>
		<li class="breadcrumb-item active" aria-current="page">Añadiendo Documentos</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="content-header row">
	<div class="col-md-12 col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Añadir Documento</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					{!! Form::open(['url'=>['documentos/create'], 'method'=>'post','files'=>'true']) !!}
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


								

											
								<div class="col-md-6 form-group ">
									<div class="row">
                                                <div class="col-md-12 form-group ">
                                                    <label for="archivo">Archivo</label>
                                                    <input type="file" name="archivo" class="form-control">
                                                </div>
                                 </div>
									@error('archivo')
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
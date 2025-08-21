@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/estado">Estados</a></li>
		<li class="breadcrumb-item active" aria-current="page">Editando Estado: {{ $estado->name }}</li>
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
					{!! Form::open(['url'=>['estado/update','id'=>$estado->id], 'method'=>'put']) !!}
						<div class="form-body">
							<div class="row">
								<div class="col-md-6 form-group ">
									<label for="name">Nombre</label>
									{!! Form::hidden('id',$estado->id) !!}
									<div class="position-relative has-icon-left">
										{!! Form::text('name',$estado->name,['class'=>'form-control','id'=>'name','placeholder'=>'Nombre estado']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('name')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>
								<div class="col-md-6 form-group">
									<label for="descripcion">Descripcion </label>
									<div class="position-relative has-icon-left">
										{!! Form::text('descripcion',$estado->description,['class'=>'form-control','id'=>'descripcion','placeholder'=>'Descripcion']) !!}
										<div class="form-control-position">
											<i class="bx bx-edit-alt"></i>
										</div>
									</div>
									@error('descripcion')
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
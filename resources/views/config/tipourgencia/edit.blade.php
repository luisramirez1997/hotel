@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item"><a href="/tipourgencia">Tipo Urgencia</a></li>
		<li class="breadcrumb-item active" aria-current="page">Editando: {{ $tipourgencia->name }}</li>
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
					{!! Form::open(['url'=>['tipourgencia/update','id'=>$tipourgencia->id], 'method'=>'put']) !!}
						<div class="form-body">
							<div class="row">
								<div class="col-md-12 form-group ">
										<label for="name">Nombre</label>
										
										<div class="position-relative has-icon-left">
											{!! Form::text('name',$tipourgencia->name,['class'=>'form-control','id'=>'name','placeholder'=>'Nombre']) !!}
											<div class="form-control-position">
												<i class="bx bx-list-ul" id="view-icon"></i>
											</div>
										</div>
										@error('name')
										<p class="text-danger">{{ $message }}</p>
										@enderror
								</div>

								
								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Fase 1</label>
										<input type="color" name="color1" id="color1" value="{{$tipourgencia->vga1}}" class="form-control input-sm" placeholder="Fase 1">
										<p style="color1: red;">{{ $errors->first('color11') }}</p>
									</div>
								</div>

								<div class="col-md-2 form-group ">
									<label for="dias1">Dias</label>
									<div class="position-relative has-icon-left">

										{!! Form::number('dia1',$tipourgencia->dias1,['class'=>'touchspin-min-max','id'=>'dia1','min'=>'1','max'=>'100','placeholder'=>'Dias', 'data-bts-step'=>'1']) !!}
										<div class="form-control-position">
											<i class="bx bx-list-ul" id="view-icon"></i>
										</div>
									</div>
									@error('dias1')
                                       <p class="text-danger">{{ $message }}</p>
                                    @enderror
								</div>

		
								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Fase 2</label>
										<input type="color" name="color2" id="color2" value="{{$tipourgencia->vga2}}" class="form-control input-sm" placeholder="Fase 1">
										<p style="color: red;">{{ $errors->first('color2') }}</p>
									</div>
								</div>
								
								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Dias</label>
										<input type="number" name="dia2" id="dia2" value="{{$tipourgencia->dias2}}"  class="form-control input-sm" placeholder="Dias">
										<p style="dia2: red;">{{ $errors->first('dia22') }}</p>
									</div>
								</div>

								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Fase 3</label>
										<input type="color" name="color3" id="color3" value="{{$tipourgencia->vga3}}" class="form-control input-sm" placeholder="Fase 1">
										<p style="color3: red;">{{ $errors->first('color33') }}</p>
									</div>
								</div>

								<div class="col-md-2 form-group">
									<div class="form-group">
										<label>Dias</label>
										<input type="number" name="dia3" id="dia3" value="{{$tipourgencia->dias3}}"  class="form-control input-sm" placeholder="Dias">
										<p style="dia3: red;">{{ $errors->first('dia32') }}</p>
									</div>
								</div>

								
									<div class="col-md-12 form-group ">
										<label for="description">Descripcion</label>
										<div class="position-relative has-icon-left">
											{!! Form::textarea('description',$tipourgencia->description,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'descripcion']) !!}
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


@section('css_custom')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/custom/jquery.bootstrap-touchspin.css') }}">


@endsection

@section('js_custom')
<script src="{{ mix('/js/custom/jquery.bootstrap-touchspin.js') }}"></script>

<script>

$(document).ready(function(){

$(".touchspin").TouchSpin({
buttondown_class: "btn btn-primary",
buttonup_class: "btn btn-primary",
});

var touchspinValue = $(".touchspin-min-max"),
counterMin = 1,
counterMax = 100;
if (touchspinValue.length > 0) {
touchspinValue.TouchSpin({
min: counterMin,
max: counterMax,
}).on('touchspin.on.startdownspin', function () {
var $this = $(this);
$('.bootstrap-touchspin-up').removeClass("disabled-max-min");
if ($this.val() == counterMin) {
$(this).siblings().find('.bootstrap-touchspin-down').addClass("disabled-max-min");
}
}).on('touchspin.on.startupspin', function () {
var $this = $(this);
$('.bootstrap-touchspin-down').removeClass("disabled-max-min");
if ($this.val() == counterMax) {
$(this).siblings().find('.bootstrap-touchspin-up').addClass("disabled-max-min");
}
});
}
});

</script>

@endsection
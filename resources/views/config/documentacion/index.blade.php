@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
        <li class="breadcrumb-item active" aria-current="page">Citatorios</li>
    </ol>
</nav>
@endsection


@section('content')
<div class="row">
    <div class="col-12 col-sm-12">
        <div class="content-body">
            <div class="row">
                <div class="col-md-12">

                        <div class="alert alert-danger" role="alert">
                            NOTA IMPORTANTE: ESTE APARTADO ES SOLAMENTE PARA LA CREACIÓN DE CITATORIOS DE TIPO SUBSANAR Y RETIRO.
                            PARA CREAR UN CITATORIO DE TIPO INICIAR TRAMITE DEBES HABER CREADO UNA CITA PREVIAMENTE
                            <a href="/citas" class="alert-link">CLICK EN ESTE ENLACE</a>
                        </div>
                </div>


                           @foreach($tipocitas as $tipo)

                                <!-- valido qu esi es de iniciar tengo que reenviarlo a crear una cita primero -->
                               @if($tipo->id == 4)
                                <a href="/citas/create">

                                @else
                                <a href="/citatorios/creacion/{{ $tipo->id}}">
                                @endif

                                <div class="col-md-3"  data-toggle="tooltip" title="Crear {{ $tipo->name }}">
                                    <div class="card text-center">
                                        <div class="card-content">
                                            <div class="card-body">
                                                <div class="badge-circle badge-circle-lg badge-circle-light-info mx-auto my-1">
                                                    <i class="bx bx-file font-medium-5"></i>
                                                </div>
                                                <h5 class="mb-0"> <i class="bx bxs-copy"> </i> {{ $tipo->name }} </h5>

                                                <br> 
                                                
                                                <p class="text-muted mb-0 line-ellipsis"></strong> {{ $tipo->description }}</p>

                                                </a>

                                                <hr>
                                                

                                            </div>
                                            

                                        </div>
                                    </div>
                                 </div>
                                 </a>

                                @endforeach

                   
            </div>
        </div>
    </div>
</div>

<!-- BEGIN: Content-->


<!-- END: Content-->
@endsection
@section('css_vendor')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/swiper.min.css') }}">
@endsection

@section('css_page')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/search.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/swiper.css') }}">
@endsection

<style>
    .center {
        display: block;
        margin-left: auto;
        margin-right: auto;
        width: 50%;
        height: 210;
    }
</style>
@section('js_page')
<script src="{{ mix('/js/page/swiper.min.js') }}"></script>
@endsection

@section('js_custom')
<script src="{{ mix('/js/custom/page-search.js') }}"></script>

<script>
    var token = '{{csrf_token()}}';
</script>


@endsection
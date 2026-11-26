@extends('layouts.adminLayout.admin_design')
@section('content')
<!-- bootstrap-wysiwyg -->
<link href="{{ asset('vendors/google-code-prettify/bin/prettify.min.css') }}" rel="stylesheet">
<!-- Select2 -->
<link href="{{ asset('vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet">
<!-- Switchery -->
<link href="{{ asset('vendors/switchery/dist/switchery.min.css') }}" rel="stylesheet">
<!-- starrr -->
<link href="{{ asset('vendors/starrr/dist/starrr.css') }}" rel="stylesheet">

<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Agregar Prestación: <small>{{ $razonSocial }}</small></h3>
            </div>
            <!--div class="title_right">
                <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for...">
                        <span class="input-group-btn">
                        <button class="btn btn-default" type="button">Go!</button>
                        </span>
                    </div>
                </div>
            </div-->
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Filtro</h2>
                        <ul class="nav navbar-left panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            <!--li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                                <ul class="dropdown-menu" role="menu">
                                    <li><a href="#">Settings 1</a>
                                    </li>
                                    <li><a href="#">Settings 2</a>
                                    </li>
                                </ul>
                            </li>
                            <li><a class="close-link"><i class="fa fa-close"></i></a>
                            </li-->
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        <form class="form-horizontal form-label-left input_mask">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Prestador</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select form="demo-form2"  class="form-control" name="idPrestador" id="idPrestador">
                                            <option>Elegir</option>
                                            @foreach ($empresas as $key => $empresa)
                                                <option value="{{ $empresa->idEmpresa }}">{{ $empresa->razonSocial }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                        <!--button class="btn btn-primary" type="reset">Borrar Opciones</button-->
                                        <div class="btn btn-success" onclick="getPrestaciones()">Obtener Prestaciones</div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Formulario de Registro Grupo: <small>{{ $nombreGrupoPaciente }}</small></h2>
                        <!--ul class="nav navbar-left panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                                <ul class="dropdown-menu" role="menu">
                                    <li><a href="#">Settings 1</a>
                                    </li>
                                    <li><a href="#">Settings 2</a>
                                    </li>
                                </ul>
                            </li>
                            <li><a class="close-link"><i class="fa fa-close"></i></a>
                            </li>
                        </ul-->
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="row">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="quickSearch" style="text-align: right;">Búsqueda rápida </span>
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="quickSearch" name="quickSearch" class="form-control col-md-7 col-xs-12">
                                </div>
                            </div>
                        </div>
                        <br>
                        <br>
                        <div class="lds-ripple"><div></div><div></div></div>
                        <div class="row">
                            @if(isset($usuario))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('admin/actualizar-usuario') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idUsuario" value="{{ $usuario[0]->idUsuario }}"-->
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/agregar-prestacion') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
                                <div class="form-group">
                                    <input type="hidden" name="idEmpresa" value="{{ $idEmpresa }}">
                                    <input type="hidden" name="idOrdenServicio" value="{{ $idOrdenServicio }}">
                                    <input type="hidden" name="idGrupoPaciente" value="{{ $idGrupoPaciente }}">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Elegir Prestaciones</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="row content-prestaciones">
                                        @foreach ($prestaciones as $key => $prestacion)
                                            <div class="col-md-4 col-sm-4 col-xs-6 box-prestaciones">
                                                <input type="checkbox" name="prestaciones[]" id="ck_{{ $prestacion->idUnidadServicio }}_{{ $prestacion->codigoPrestacion }}" value="{{ $prestacion->idPrestacion }}">
                                                <label for="ck_{{ $prestacion->idUnidadServicio }}_{{ $prestacion->codigoPrestacion }}" style="margin-left: 5px;line-height: 12px;">
                                                    {{ $prestacion->codigoPrestacion }} - {{ $prestacion->nombreServicio }}<br>
                                                    {{ $prestacion->descripcion }}
                                                </label>
                                            </div>
                                        @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <a href="{{ url('/admin/grupos-pacientes-usuarios/'.$idEmpresa) }}"><button class="btn btn-primary" type="button">Cancelar</button></a>
                                        <button type="submit" class="btn btn-success">Guardar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /page content -->
<link href="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
<!-- jQuery Smart Wizard -->
<script src="{{ asset('vendors/jQuery-Smart-Wizard/js/jquery.smartWizard.js') }}"></script>
<!-- bootstrap-daterangepicker -->
<script src="{{ asset('vendors/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<style>
    .box-prestaciones input {
        position: relative;
        display: inline-block;
        vertical-align: middle;
        width: 10%;
    }
    .box-prestaciones label {
        position: relative;
        display: inline-block;
        vertical-align: middle;
        width: 85%;
        line-height: 16px !important;
        font-weight: 300;
    }

    .box-prestaciones{
        /*min-height: 80px;*/
        margin-bottom: 5px;
    }

    .lds-ripple {
      display: inline-block;
      position: relative;
      width: 64px;
      height: 64px;
      display: none;
        margin: 0 auto;
    }
    .lds-ripple div {
      position: absolute;
      border: 4px solid #f27935;
      opacity: 1;
      border-radius: 50%;
      animation: lds-ripple 1s cubic-bezier(0, 0.2, 0.8, 1) infinite;
    }
    .lds-ripple div:nth-child(2) {
      animation-delay: -0.5s;
    }
    @keyframes lds-ripple {
      0% {
        top: 28px;
        left: 28px;
        width: 0;
        height: 0;
        opacity: 1;
      }
      100% {
        top: -1px;
        left: -1px;
        width: 58px;
        height: 58px;
        opacity: 0;
      }
    }
</style>
<script>
    $(document).ready(function(){
       $('#quickSearch').keyup(function(){
            $('.box-prestaciones').hide();
            var txt = $('#quickSearch').val();
            if(txt == ''){
                $('.box-prestaciones').show();
            }else{
                $('.box-prestaciones').each(function(){
                    if($(this).text().toUpperCase().indexOf(txt.toUpperCase()) != -1){
                        $(this).show();
                    }
                });
            }
        }); 
    });

    function getPrestaciones(){
        $('.lds-ripple').show();
        var idPrestador = $('#idPrestador').val();
        $('.content-prestaciones').empty();
        $.get("{{ url('/admin/obtener-prestaciones-por-prestador') }}", { idPrestador:idPrestador } ,function( data ) {
            $('.lds-ripple').hide();
            if ($.trim(data)){   
                $('.content-prestaciones').empty();
                $.each(data,function(key,value){
                    $('.content-prestaciones').append('<div class="col-md-12 col-sm-12 col-xs-12 box-prestaciones"><input type="checkbox" name="prestaciones[]" id="ck_'+value.idUnidadServicio+'_'+value.codigoPrestacion+'" value="'+value.idPrestacion+'"><label for="ck_'+ value.idUnidadServicio +'_'+ value.codigoPrestacion +'" style="margin-left: 5px;">'+value.codigoCpt+' - '+value.nombreServicio+' - '+value.descripcion+'</label></div>');
                });
            }else{
                $('.content-prestaciones').empty();
                $('.content-prestaciones').append('<p>No existen prestaciones para mostrar, intente con otro Prestador</p>')
            }
        });
    }
</script>

@endsection
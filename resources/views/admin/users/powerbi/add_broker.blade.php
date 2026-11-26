@extends('layouts.adminLayout.admin_design')
@section('content')
<link href="{{ asset('vendors/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet">
<!-- bootstrap-wysiwyg -->
<link href="{{ asset('vendors/google-code-prettify/bin/prettify.min.css') }}" rel="stylesheet">
<!-- Select2 -->
<link href="{{ asset('vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet">
<!-- Switchery -->
<link href="{{ asset('vendors/switchery/dist/switchery.min.css') }}" rel="stylesheet">
<!-- starrr -->
<link href="{{ asset('vendors/starrr/dist/starrr.css') }}" rel="stylesheet">
<!-- bootstrap-daterangepicker -->
<link href="{{ asset('vendors/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet">
<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Asignar Broker</h3>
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
                        <h2>Formulario de Registro</h2>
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
                            @if(isset($brokerAsignado))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('admin/actualizar-broker-powerbi') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idBrokerEmpresa" value="{{ $brokerAsignado[0]->idBrokerEmpresa }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/agregar-broker-powerbi') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
                                <input type="hidden" name="tipoUsuario" value="individual">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="idUsuario">Usuario Broker <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="idUsuario" id="idUsuario" class="form-control" required="required">
                                            <option value="" disabled="" selected="" hidden="">Seleccionar Usuario</option>
                                            @foreach ($usuarios as $key => $usuario)
                                                <option value="{{ $usuario->idUsuario }}">{{ $usuario->primerApellido }} {{ $usuario->segundoApellido }} {{ $usuario->primerNombre }} {{ $usuario->segundoNombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tipoAsignacion">Tipo de Asignación <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="tipoAsignacion" id="tipoAsignacion" class="form-control" required="required">
                                            <option value="" disabled="" selected="" hidden="">Seleccionar Tipo</option>
                                            <option value="1">Por Grupo Empresa</option>
                                            <option value="2">Por Empresa</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group hidden boxTipoAsignacion boxTipoAsignacion-1">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="grupoEmpresa">Grupo Empresa <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="grupoEmpresa[]" multiple="multiple" id="grupoEmpresa" class="form-control select2">
                                            @foreach ($grupoEmpresa as $key => $ge)
                                                <option title="{{ $ge->descripcion }} - {{ $ge->observacion }}" value="{{ $ge->idGrupoEmpresa }}">{{ $ge->nombreGrupo }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group hidden boxTipoAsignacion boxTipoAsignacion-2">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="idEmpresa">Empresa <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="idEmpresa[]" multiple="multiple" id="idEmpresa" class="form-control select2">
                                            @foreach ($empresas as $key => $ge)
                                                @if($ge->esAseguradora == "N")
                                                @endif
                                                <option value="{{ $ge->idEmpresa }}">{{ $ge->razonSocial }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <!--div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="idSucursal">Sucursal <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="idSucursal[]" multiple="multiple" id="idSucursal" class="form-control select2" required="required">
                                        </select>
                                    </div>
                                </div-->
                                <!--div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="estado" id="estado" class="form-control" required="required">
                                            <option value="" disabled="" selected="" hidden="">Seleccionar Estado</option>
                                            <option value="A">Activo</option>
                                            <option value="I">Inactivo</option>
                                        </select>
                                    </div>
                                </div-->
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <a href="{{ url('/admin/brokers/') }}">
                                            <button class="btn btn-primary" type="button">Cancelar</button>
                                        </a>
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

<!-- jQuery Smart Wizard -->
<script src="{{ asset('vendors/jQuery-Smart-Wizard/js/jquery.smartWizard.js') }}"></script>
<!--jQuery Select2 -->
<script src="{{ asset('vendors/select2/dist/js/select2.min.js') }}"></script>

@if(isset($brokerAsignado))
<script>
    $('#estado').val('{{ $brokerAsignado[0]->estado }}');
</script>
@endif

@if(isset($idUsuario))
<script>
    $('#idUsuario').val('{{ $idUsuario }}');
</script>
@endif

@if(!empty($listadoEmpresasAsignadas))
<script>
    var listadoEmpresasAsignadas = "{{ $listadoEmpresasAsignadas }}";
    console.log(listadoEmpresasAsignadas);
    var tipo = 2;
    $('#tipoAsignacion').val("2");
    $('.boxTipoAsignacion').addClass("hidden");
    $('.boxTipoAsignacion-'+tipo).removeClass("hidden");
    $('.boxTipoAsignacion select').attr('required', false);
    $('.boxTipoAsignacion-'+tipo+' select').attr('required', true);
    $.each(listadoEmpresasAsignadas.split(","), function(i,e){
        $("#idEmpresa option[value='" + e + "']").prop("selected", true);
    });
</script>
@endif

<script>
    $(document).ready(function(){
        /*$('#grupoEmpresa').change(function(){
            getEmpresas($(this).val());
        });

        $('#idEmpresa').change(function(){
            getSucursales($(this).val());
        });*/

        $('#tipoAsignacion').change(function(){
            var tipo = $(this).val();
            $('.boxTipoAsignacion').addClass("hidden");
            $('.boxTipoAsignacion-'+tipo).removeClass("hidden");
            $('.boxTipoAsignacion select').attr('required', false);
            $('.boxTipoAsignacion-'+tipo+' select').attr('required', true);

        });

        $('#grupoEmpresa').select2();
        $('#idEmpresa').select2();

    });
    function getEmpresas(idGrupo){
        console.log(idGrupo);
        $('#idEmpresa').empty();
        $('#idSucursal').empty();
        $.get("{{ url('/admin/obtener-empresas') }}/"+idGrupo, function(data){
            $('#idEmpresa').append('<option value="" disabled="" selected="" hidden="">Seleccionar Empresa</option>');
            console.log(data);
            $.each(data, function(key,value){
                $('#idEmpresa').append('<option value="'+value.idEmpresa+'">'+value.razonSocial+'</option>');
            })
        })
    }
    function getSucursales(idEmpresa){
        console.log(idEmpresa);
        $('#idSucursal').empty();
        $.get("{{ url('/admin/obtener-sucursales') }}/"+idEmpresa, function(data){
            console.log(data);
            $.each(data, function(key,value){
                $('#idSucursal').append('<option value="'+value.idLocalidadEmpresa+'">'+value.ciudad+' - '+value.descripcion+'</option>');
            })
            $('#idSucursal').select2();
        })
    }
</script>
<style>
    .select2-container {
        width: 100% !important;
    }
</style>
@endsection
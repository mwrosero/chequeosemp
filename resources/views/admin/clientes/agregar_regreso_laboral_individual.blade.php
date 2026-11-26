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
                <h3>Carga de Empleado</h3>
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
                            @if(isset($empleado))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/clientes/actualizar-empleado-regreso-laboral') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="secuencia_afiliado" value="{{ $empleado[0]->secuenciaAfiliado }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/clientes/agregar-empleado-regreso-laboral') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tipo_identificacion">Tipo de Identificación</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="tipo_identificacion" id="tipo_identificacion" required="required">
                                            <option>Elegir</option>
                                            <option value="2">Cédula</option>
                                            <option value="1">RUC</option>
                                            <option value="3">Pasaporte</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="numero_identificacion">Número de Identificación <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="numero_identificacion" name="numero_identificacion" value="{{ (isset($empleado)) ? $empleado[0]->numeroIdentificacion : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                 <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="primer_nombre">Primer Nombre <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="primer_nombre" name="primer_nombre" value="{{ (isset($empleado)) ? $empleado[0]->primerNombre : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="segundo_nombre">Segundo Nombre <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="segundo_nombre" name="segundo_nombre" value="{{ (isset($empleado)) ? $empleado[0]->segundoNombre : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="primer_apellido">Primer Apellido <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="primer_apellido" name="primer_apellido" value="{{ (isset($empleado)) ? $empleado[0]->primerApellido : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="segundo_apellido">Segundo Apellido <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="segundo_apellido" name="segundo_apellido" value="{{ (isset($empleado)) ? $empleado[0]->segundoApellido : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="sexo">Sexo</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="sexo" id="sexo" required="required">
                                            <option value="M">Masculino</option>
                                            <option value="F">Femenino</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fechaNacimiento">Fecha de nacimiento <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12 xdisplay_inputx form-group has-feedback">
                                        <input type="text" value="" id="fechaNacimiento" name="fechaNacimiento" data-date-format="dd/mm/yyyy" class="form-control col-md-7 col-xs-12">
                                        <!--span class="add-on"><i class="fa fa-time"></i></span--> 
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="estado_civil">Estado Civil</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="estado_civil" id="estado_civil" required="required">
                                            <option value="S">Soltero</option>
                                            <option value="C">Casado</option>
                                            <option value="D">Divorciado</option>
                                            <option value="V">Viudo</option>
                                            <option value="U">Unión Libre</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="estado_encuesta">Estado Encuesta</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="estado_encuesta" id="estado_encuesta" required="required">
                                            <option value="I">Ingresada</option>
                                            <option value="E">Enviada</option>
                                            <option value="R">Respondida</option>
                                            <option value="P">Procesada</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="telefono">Teléfono <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="telefono" name="telefono" value="{{ (isset($empleado)) ? $empleado[0]->telefono : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="telefono_movil">Celular <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="telefono_movil" name="telefono_movil" value="{{ (isset($empleado)) ? $empleado[0]->telefonoMovil : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="correo_colaborador">Email <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="correo_colaborador" name="correo_colaborador" value="{{ (isset($empleado)) ? $empleado[0]->mail : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cargo_ciuo">Cargo CIUO <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="cargo_ciuo" name="cargo_ciuo" value="{{ (isset($empleado)) ? $empleado[0]->nombreCargoAfiliado : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="localidad_asignacion">Localidad Asignación <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="localidad_asignacion" name="localidad_asignacion" value="{{ (isset($empleado)) ? $empleado[0]->localidadAsignacion : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="area_trabajo">Área de Trabajo <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="area_trabajo" name="area_trabajo" value="{{ (isset($empleado)) ? $empleado[0]->areaTrabajo : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ciudad">Ciudad <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="ciudad" name="ciudad" value="{{ (isset($empleado)) ? $empleado[0]->nombreCiudadAfiliado : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nombre_responsable_sso">Nombre responsable SSO <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="nombre_responsable_sso" name="nombre_responsable_sso" value="{{ (isset($empleado)) ? $empleado[0]->nombreResponsableSso : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="correo_sso">Email responsable SSO <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="correo_sso" name="correo_sso" value="{{ (isset($empleado)) ? $empleado[0]->mailRespSso : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nombre_responsable_trabajo_social">Nombre responsable Trabajo Social <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="nombre_responsable_trabajo_social" name="nombre_responsable_trabajo_social" value="{{ (isset($empleado)) ? $empleado[0]->responsableTrabajoSocial : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="correo_trabajo_social">Correo Trabajo Social <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="correo_trabajo_social" name="correo_trabajo_social" value="{{ (isset($empleado)) ? $empleado[0]->mailTrabajoSso : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nombre_jefe_inmediato">Nombre Jefe Inmediato <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="nombre_jefe_inmediato" name="nombre_jefe_inmediato" value="{{ (isset($empleado)) ? $empleado[0]->jefeInmediato : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cargo_jefe_inmediato">Cargo Jefe inmediato <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="cargo_jefe_inmediato" name="cargo_jefe_inmediato" value="{{ (isset($empleado)) ? $empleado[0]->cargoJefeInmediato : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="correo_jefe_inmediato">Correo Jefe inmediato <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="correo_jefe_inmediato" name="correo_jefe_inmediato" value="{{ (isset($empleado)) ? $empleado[0]->correoJefeInmediato : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Enviar encuesta por Whatsapp</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="whatsapp" id="whatsapp" class="form-control" required>
                                            <option value="N">No</option>
                                            <option value="S">Si</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="estado">Estado</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="estado" id="estado">
                                            <option value="S">Activo</option>
                                            <option value="N">Inactivo</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <a href="{{ url('/clientes/regreso-laboral') }}"><button class="btn btn-primary" type="button">Cancelar</button></a>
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
@if(isset($empleado))
<script>
    $(document).ready(function(){
        //$('#fechaNacimiento').datepicker({ setDate: new Date('{{ $empleado[0]->fechaNacimiento }}') });
        //26/01/2017
        //$('#fechaNacimiento').datepicker("setValue", '26/01/2017' );
        $('#fechaNacimiento').datepicker("setValue",'{{ $empleado[0]->fechaNacimiento }}');

        /*var fec_nac = new Date('{{ $empleado[0]->fechaNacimiento }}');
        console.log(fec_nac);
        $('#fechaNacimiento').datepicker({
            dateFormat: "dd/mm/yyyy",
            defaultDate: fec_nac
        });

        $("#fechaNacimiento").datepicker("setValue", fec_nac);*/

        console.log('{{ $empleado[0]->fechaNacimiento }}');
        $('#estado').val('{{ $empleado[0]->esActivo }}');
        $('#tipo_identificacion').val('{{ $empleado[0]->codigoTipoIdentificacion }}');
        $('#sexo').val('{{ $empleado[0]->sexo }}');
        $('#estado_civil').val('{{ $empleado[0]->estadoCivil }}');
        $('#estado_encuesta').val('{{ $empleado[0]->estadoEncuesta }}');
        $('#whatsapp').val('{{ $empleado[0]->esWhatsapp }}');
    });
</script>
@else
<script>
    $(document).ready(function(){
        console.log("nuevo usuario");
        $('#fechaNacimiento').datepicker();
    });
</script>
@endif
@endsection
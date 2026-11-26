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
                <h3>Registrar Usuario</h3>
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
                            @if(isset($usuario))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('admin/actualizar-usuario') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idUsuario" value="{{ $usuario[0]->idUsuario }}">
                                    <input type="hidden" name="idUsuarioEmpresa" value="{{ $usuario[0]->idUsuarioEmpresa }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/agregar-usuario') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="idTipoIdentificacion">Tipo de Identificación</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="idTipoIdentificacion" id="idTipoIdentificacion" required="required">
                                            <option>Elegir</option>
                                            <option value="1">Cédula</option>
                                            <option value="2">RUC</option>
                                            <option value="3">Pasaporte</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="numeroIdentificacion">Número de Identificación <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="numeroIdentificacion" name="numeroIdentificacion" value="{{ (isset($usuario)) ? $usuario[0]->numeroIdentificacion : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Email <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="email" name="email" value="{{ (isset($usuario)) ? $usuario[0]->email : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="clave">Clave <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="password" id="clave" name="clave" value="{{ (isset($usuario)) ? $usuario[0]->clave : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="primerNombre">Primer Nombre <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="primerNombre" name="primerNombre" value="{{ (isset($usuario)) ? $usuario[0]->primerNombre : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="segundoNombre">Segundo Nombre <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="segundoNombre" name="segundoNombre" value="{{ (isset($usuario)) ? $usuario[0]->segundoNombre : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="primerApellido">Primer Apellido <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="primerApellido" name="primerApellido" value="{{ (isset($usuario)) ? $usuario[0]->primerApellido : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="segundoApellido">Segundo Apellido <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="segundoApellido" name="segundoApellido" value="{{ (isset($usuario)) ? $usuario[0]->segundoApellido : '' }}" required="required" class="form-control col-md-7 col-xs-12">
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="idEmpresa">Empresa <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="idEmpresa" id="idEmpresa" class="form-control" required="required">
                                            <option>Elegir</option>
                                            @foreach ($empresas as $key => $empresa)
                                                <option value="{{ $empresa->idEmpresa }}">{{ $empresa->razonSocial }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="region">Región <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="region" name="region" value="{{ (isset($usuario)) ? $usuario[0]->region : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="sucursal">Sucursal <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="sucursal" name="sucursal" value="{{ (isset($usuario)) ? $usuario[0]->sucursal : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="genero">Género</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="genero" id="genero" required="required">
                                            <option>Elegir</option></option>
                                            <option value="M">Masculino</option>
                                            <option value="F">Femenino</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Estado Civil</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="estadoCivil" id="estadoCivil" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Soltero</option>
                                            <option value="C">Casado</option>
                                            <option value="D">Divorciado</option>
                                            <option value="V">Viudo</option>
                                            <option value="U">Unión Libre</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esBroker">Usuario Broker</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="esBroker" id="esBroker">
                                            <option value="N">NO</option>
                                            <option value="S">SI</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="estado">Estado Usuario</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="estado" id="estado">
                                            <option>Elegir</option>
                                            <option value="A">Activo</option>
                                            <option value="I">Inactivo</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <a href="{{ url('/admin/usuario') }}"><button class="btn btn-primary" type="button">Cancelar</button></a>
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
@if(isset($usuario))
<script>
    $(document).ready(function(){
        $('#idEmpresa').val("{{ $usuario[0]->idEmpresa }}");
        
        //$('#fechaNacimiento').datepicker({ setDate: new Date('{{ $usuario[0]->fechaNacimiento }}') });
        //26/01/2017
        //$('#fechaNacimiento').datepicker("setValue", '26/01/2017' );
        $('#fechaNacimiento').datepicker("setValue",'{{ $usuario[0]->fechaNacimiento }}');

        /*var fec_nac = new Date('{{ $usuario[0]->fechaNacimiento }}');
        console.log(fec_nac);
        $('#fechaNacimiento').datepicker({
            dateFormat: "dd/mm/yyyy",
            defaultDate: fec_nac
        });

        $("#fechaNacimiento").datepicker("setValue", fec_nac);*/

        console.log('{{ $usuario[0]->fechaNacimiento }}');
        console.log('{{ $usuario[0]->idRol }}');
        //$('#idRol').val('{{ $usuario[0]->idRol }}');
        //$('#fechaNacimiento').val('{{ $usuario[0]->fechaNacimiento }}');
        $('#estado').val('{{ $usuario[0]->estado }}');
        $('#idTipoIdentificacion').val('{{ $usuario[0]->idTipoIdentificacion }}');
        $('#genero').val('{{ $usuario[0]->genero }}');
        $('#estadoCivil').val('{{ $usuario[0]->estadoCivil }}');
        $('#esBroker').val('{{ $usuario[0]->esBroker }}');
    });
</script>
@else
<script>
    $(document).ready(function(){
        console.log("nuevo usuario");
        $('#idEmpresa').select2({
            placeholder: 'Elegir'
        });
        $('#fechaNacimiento').datepicker();
    });
</script>
@endif
@endsection
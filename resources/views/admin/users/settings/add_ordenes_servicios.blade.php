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
                <h3>Crear Orden de Servicio</h3>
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
                            @if(isset($rol))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('admin/actualizar-rol') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idRol" value="{{ $rol[0]->idRol }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/crear-orden-servicio') }}" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                            @endif
                                @csrf
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tipo de Chequeo</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="tipoChequeo" id="tipoChequeo" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="PRE-OCUPACIONAL">PRE-OCUPACIONAL</option>
                                            <option value="OCUPACIONAL">OCUPACIONAL</option>
                                            <option value="POST-OCUPACIONAL">POST-OCUPACIONAL</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Empresa</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" id="idEmpresa" name="idEmpresa" required="required">
                                            <option>Elegir</option>
                                            @foreach ($empresas as $key => $empresa)
                                                <option value="{{ $empresa->idEmpresa }}">{{ $empresa->razonSocial }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fechaAtencion">Fecha de Atención</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12 xdisplay_inputx form-group has-feedback">
                                        <input type="text" value="" id="fechaAtencion" name="fechaAtencion" data-date-format="dd/mm/yyyy" class="form-control col-md-7 col-xs-12" readonly>
                                        <!--span class="add-on"><i class="fa fa-time"></i></span--> 
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fechaPropuesta">Fecha Propuesta</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12 xdisplay_inputx form-group has-feedback">
                                        <input type="text" value="" id="fechaPropuesta" name="fechaPropuesta" data-date-format="dd/mm/yyyy" class="form-control col-md-7 col-xs-12" readonly>
                                        <!--span class="add-on"><i class="fa fa-time"></i></span--> 
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="condicionesEspeciales">Condiciones Especiales</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="condicionesEspeciales" name="condicionesEspeciales" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado del Servicio</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="idEstadoServicio" id="idEstadoServicio" class="form-control" required="required">
                                            <option value="1">Cotización</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado de la Orden</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="estado" id="estado" class="form-control" required="required">
                                            <option value="A">Activa</option>
                                            <option value="I">Inactiva</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="condicionesEspeciales">Código de Convenio</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="codigoConvenio" name="codigoConvenio" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="condicionesEspeciales">PDF Convenio</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="file" name="convenio" id="convenio" accept=".pdf" required="required">
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <a href="{{ url('/admin/rol') }}"><button class="btn btn-primary" type="button">Cancelar</button></a>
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
<script>
    $(document).ready(function(){
        $('#fechaAtencion').datepicker();
        $('#fechaPropuesta').datepicker();
    });
</script>

<!-- jQuery Smart Wizard -->
<script src="{{ asset('vendors/jQuery-Smart-Wizard/js/jquery.smartWizard.js') }}"></script>
@endsection
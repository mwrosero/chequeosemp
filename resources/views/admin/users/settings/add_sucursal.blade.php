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
                <h3>Registrar Sucursal</h3>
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
                            @if(isset($sucursal))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('admin/actualizar-sucursal') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idLocalidadEmpresa" value="{{ $sucursal[0]->idLocalidadEmpresa }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/agregar-sucursal') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="idCiudad">Ciudad <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="idCiudad" id="idCiudad" class="form-control" required="required">
                                            <option>Elegir</option>
                                            @foreach ($ciudades as $key => $ciudad)
                                                <option value="{{ $ciudad->idCiudad }}">{{ $ciudad->ciudad }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="descripcion">Descripción <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="descripcion" name="descripcion" value="{{ (isset($sucursal)) ? $sucursal[0]->descripcion : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="direccion">Dirección <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="direccion" name="direccion" value="{{ (isset($sucursal)) ? $sucursal[0]->direccion : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="referencia">Referencia <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="referencia" name="referencia" value="{{ (isset($sucursal)) ? $sucursal[0]->referencia : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esMatriz">Es Matriz</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esMatriz" id="esMatriz" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="latitud">Latitud <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="latitud" name="latitud" value="{{ (isset($sucursal)) ? $sucursal[0]->latitud : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="longitug">Longitud <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="longitug" name="longitug" value="{{ (isset($sucursal)) ? $sucursal[0]->longitug : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="estado" id="estado" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="A">Activo</option>
                                            <option value="I">Inactivo</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <a href="{{ url('/admin/empresa') }}"><button class="btn btn-primary" type="button">Cancelar</button></a>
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
@if(isset($sucursal))
<script>
    $('#idEmpresa').val('{{ $sucursal[0]->idEmpresa }}');
    $('#idCiudad').val('{{ $sucursal[0]->idCiudad }}');
    $('#esMatriz').val('{{ $sucursal[0]->esMatriz }}');
    $('#estado').val('{{ $sucursal[0]->estado }}');
</script>
@endif
<!-- jQuery Smart Wizard -->
<script src="{{ asset('vendors/jQuery-Smart-Wizard/js/jquery.smartWizard.js') }}"></script>
@endsection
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
<?php /*dump($prestacion);*/ ?>
<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Registrar Prestación</h3>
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
                            @if(isset($prestacion))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('admin/actualizar-prestacion') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idPrestacion" value="{{ $prestacion[0]->idPrestacion }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/crear-prestacion') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="codigoPrestacion">Código de Prestación <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="codigoPrestacion" name="codigoPrestacion" value="{{ (isset($prestacion)) ? $prestacion[0]->codigoPrestacion : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="descripcion">Descripción <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="descripcion" name="descripcion" value="{{ (isset($prestacion)) ? $prestacion[0]->descripcion : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esProcedimiento">Procedimiento <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esProcedimiento" id="esProcedimiento" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esProductoComercial">Producto Comercial <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esProductoComercial" id="esProductoComercial" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esFarmaco">Farmaco <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esFarmaco" id="esFarmaco" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esArticulo">Artículo <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esArticulo" id="esArticulo" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esPerfil">Perfil <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esPerfil" id="esPerfil" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="codigoCpt">Código CPT</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="codigoCpt" name="codigoCpt" value="{{ (isset($prestacion)) ? $prestacion[0]->codigoCpt : '' }}" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="aplicaIVA">Aplica IVA <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="aplicaIVA" id="aplicaIVA" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="aplicaTarifario">Aplica Tarifario <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="aplicaTarifario" id="aplicaTarifario" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esLaboratorio">Laboratorio <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esLaboratorio" id="esLaboratorio" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <a href="{{ url('/admin/prestaciones-creadas') }}"><button class="btn btn-primary" type="button">Cancelar</button></a>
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
@if(isset($prestacion))
<script>
    $('#esProcedimiento').val('<?php if(isset($prestacion[0]->esProcedimiento)){ echo $prestacion[0]->esProcedimiento; }else{ echo "N"; } ?>');
    $('#esProductoComercial').val('<?php if(isset($prestacion[0]->esProductoComercial)){ echo $prestacion[0]->esProductoComercial; }else{ echo "N"; } ?>');
    $('#esFarmaco').val('<?php if(isset($prestacion[0]->esFarmaco)){ echo $prestacion[0]->esFarmaco; }else{ echo "N"; } ?>');
    
    $('#esArticulo').val('<?php if(isset($prestacion[0]->esArticulo)){ echo $prestacion[0]->esArticulo; }else{ echo "N"; } ?>');
    $('#esPerfil').val('<?php if(isset($prestacion[0]->esPerfil)){ echo $prestacion[0]->esPerfil; }else{ echo "N"; } ?>');
    $('#aplicaIVA').val('<?php if(isset($prestacion[0]->aplicaIVA)){ echo $prestacion[0]->aplicaIVA; }else{ echo "N"; } ?>');
    $('#aplicaTarifario').val('<?php if(isset($prestacion[0]->aplicaTarifario)){ echo $prestacion[0]->aplicaTarifario; }else{ echo "N"; } ?>');
    $('#esLaboratorio').val('<?php if(isset($prestacion[0]->esLaboratorio)){ echo $prestacion[0]->esLaboratorio; }else{ echo "N"; } ?>');

</script>
@endif
<!-- jQuery Smart Wizard -->
<script src="{{ asset('vendors/jQuery-Smart-Wizard/js/jquery.smartWizard.js') }}"></script>
@endsection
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
<?php /*dump($unidad);*/ ?>
<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Registrar Unidad de Servicio</h3>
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
                            @if(isset($unidad))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('admin/actualizar-unidad-servicio') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idUnidadServicio" value="{{ $unidad[0]->idUnidadServicio }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/crear-unidad-servicio') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="codigoServicio">Código de Servicio <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="codigoServicio" name="codigoServicio" value="{{ (isset($unidad)) ? $unidad[0]->codigoServicio : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="codigoServicioPadre">Código de Servicio Padre <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="codigoServicioPadre" id="codigoServicioPadre" class="form-control select2" required="required">
                                            <option>Elegir</option>
                                            <?php foreach ($unidadServiciosPadres as $key => $value) : ?>
                                                <option value="<?php echo $value['codigoServicio']; ?>"><?php echo $value['codigoServicio'] . '-' .$value['nombreServicio']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nombreServicio">Nombre de Servicio <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="nombreServicio" name="nombreServicio" value="{{ (isset($unidad)) ? $unidad[0]->nombreServicio : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esTipoSubtipoHisisis">Tipo Subtipo Hisisis <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esTipoSubtipoHisisis" id="esTipoSubtipoHisisis" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="codigoHisisis">Código Hisis <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="codigoHisisis" name="codigoHisisis" value="{{ (isset($unidad)) ? $unidad[0]->codigoHisisis : '' }}" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="estado">Estado <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="estado" id="estado" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S" selected>Si</option>
                                            <option value="N">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ordenInforme">Orden Informe <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="ordenInforme" name="ordenInforme" value="{{ (isset($unidad)) ? $unidad[0]->ordenInforme : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esFinal">Es Final <span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esFinal" id="esFinal" class="form-control" required="required">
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
<!-- jQuery Smart Wizard -->
<script src="{{ asset('vendors/jQuery-Smart-Wizard/js/jquery.smartWizard.js') }}"></script>
<!-- jQuery Smart Wizard -->
<script src="{{ asset('vendors/select2/dist/js/select2.min.js') }}"></script>
@if(isset($unidad))
<script>

    $('#esTipoSubtipoHisisis').val('<?php if(isset($unidad[0]->esTipoSubtipoHisisis)){ echo $unidad[0]->esTipoSubtipoHisisis; }else{ echo "N"; } ?>');
    $('#estado').val('<?php if(isset($unidad[0]->estado)){ echo $unidad[0]->estado; }else{ echo "N"; } ?>');
    $('#esFinal').val('<?php if(isset($unidad[0]->esFinal)){ echo $unidad[0]->esFinal; }else{ echo "N"; } ?>');
    $('#codigoServicioPadre').val('<?php if(isset($unidad[0]->codigoServicioPadre)){ echo $unidad[0]->codigoServicioPadre; } ?>');
</script>
@endif
<script>
    $('#codigoServicioPadre').select2();
</script>
@endsection
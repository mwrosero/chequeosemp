@extends('layouts.adminLayout.admin_design_not_login')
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
                <h3>Registrar Información de Pago</h3>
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
                            @if(isset($informacionPago['idinformacionpago']))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/cliente/actualizar-informacion-pago') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idinformacionpago" value="{{ $informacionPago['idinformacionpago'] }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/cliente/agregar-informacion-pago') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
                                <input type="hidden" name="idCotizacion" value="{{ $idCotizacion }}">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="prefactura">Cliente requiere Prefactura <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="prefactura" id="prefactura">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nombreRespPrefactura">Nombre Responsable Prefactura <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="nombreRespPrefactura" name="nombreRespPrefactura" value="{{ (isset($informacionPago)) ? $informacionPago['nombreRespPrefactura'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="emailRespPrefactura">Email Responsable Prefactura <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="emailRespPrefactura" name="emailRespPrefactura" value="{{ (isset($informacionPago)) ? $informacionPago['emailRespPrefactura'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ordenCompra">Generar Orden Compra <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="ordenCompra" id="ordenCompra">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fechaCorteFacturas">Fecha de Corte Facturas de Recepción de Facturas <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="fechaCorteFacturas" name="fechaCorteFacturas" value="{{ (isset($informacionPago)) ? $informacionPago['fechaCorteFacturas'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                 <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nombreRespFactura">Persona que recepta Factura <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="nombreRespFactura" name="nombreRespFactura" value="{{ (isset($informacionPago)) ? $informacionPago['nombreRespFactura'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="correoRespFactura">Email Responsable Factura <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="correoRespFactura" name="correoRespFactura" value="{{ (isset($informacionPago)) ? $informacionPago['correoRespFactura'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="telefRespFactura">Teléfono Responsable Factura <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="telefRespFactura" name="telefRespFactura" value="{{ (isset($informacionPago)) ? $informacionPago['telefRespFactura'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="dirEntregaFactura">Dirección de entrega Factura <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="dirEntregaFactura" name="dirEntregaFactura" value="{{ (isset($informacionPago)) ? $informacionPago['dirEntregaFactura'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nombrePago">Nombre de Pago <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="nombrePago" name="nombrePago" value="{{ (isset($informacionPago)) ? $informacionPago['nombrePago'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ciudadPago">Ciudad de Pago <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="ciudadPago" name="ciudadPago" value="{{ (isset($informacionPago)) ? $informacionPago['ciudadPago'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="correoRespPago">Correo responsable de pago <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="correoRespPago" name="correoRespPago" value="{{ (isset($informacionPago)) ? $informacionPago['correoRespPago'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="teleRespPago">Teléfono responsable de pago <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="teleRespPago" name="teleRespPago" value="{{ (isset($informacionPago)) ? $informacionPago['teleRespPago'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="celuRespPago">Celular responsable de pago <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="celuRespPago" name="celuRespPago" value="{{ (isset($informacionPago)) ? $informacionPago['celuRespPago'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fechasDiasHoraPagos">Fechas o Días y Horarios que realizan pagos <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="fechasDiasHoraPagos" name="fechasDiasHoraPagos" value="{{ (isset($informacionPago)) ? $informacionPago['fechasDiasHoraPagos'] : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tipo de Pago</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="tipoPago" id="tipoPago">
                                            <option>Elegir</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Transferencia">Transferencia</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tipo de Retención</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="form-control" name="tipoRetencion" id="tipoRetencion">
                                            <option>Elegir</option>
                                            <option value="Electrónica">Electrónica</option>
                                            <option value="Manual">Manual</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <!--a href="{{ url('/clientes/cotizaciones') }}"><button class="btn btn-primary" type="button">Cancelar</button></a-->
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
@if(isset($informacionPago['idinformacionpago']))
<script>
    $(document).ready(function(){
        <?php if(isset($informacionPago['prefactura'])): ?>
            $('#prefactura').val("{{ $informacionPago['prefactura'] }}");
        <?php endif; ?>
        <?php if(isset($informacionPago['ordenCompra'])): ?>
            $('#ordenCompra').val("{{ $informacionPago['ordenCompra'] }}");
        <?php endif; ?>
        <?php if(isset($informacionPago['emisionFactura'])): ?>
            $('#emisionFactura').val("{{ $informacionPago['emisionFactura'] }}");
        <?php endif; ?>
        <?php if(isset($informacionPago['tipoPago'])): ?>
            $('#tipoPago').val("{{ $informacionPago['tipoPago'] }}");
        <?php endif; ?>
        <?php if(isset($informacionPago['tipoRetencion'])): ?>
            $('#tipoRetencion').val("{{ $informacionPago['tipoRetencion'] }}");
        <?php endif; ?>

        $('#prefactura').change(function(){
            if($(this).val()=="N"){
                $('#nombreRespPrefactura').val("No Aplica");
                $('#emailRespPrefactura').val("No Aplica");
            }else{
                $('#nombreRespPrefactura').val("");
                $('#emailRespPrefactura').val("");
            }
        });

        $('#demo-form2').submit(function() {
            var r = confirm("Estas seguro de guardar la información ingresada?");
            return r;
        });
    });
</script>
@endif
@endsection
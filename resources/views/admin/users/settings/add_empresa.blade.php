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
                <h3>
                    @if(isset($empresa))
                    Modificar
                    @else
                    Registrar 
                    @endif
                Empresa</h3>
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
                            @if(isset($empresa))
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('admin/actualizar-empresa') }}" data-parsley-validate class="form-horizontal form-label-left">
                                    <input type="hidden" name="idEmpresa" value="{{ $empresa[0]->idEmpresa }}">
                            @else
                                <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/agregar-empresa') }}" data-parsley-validate class="form-horizontal form-label-left">
                            @endif
                                @csrf
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tipoEmpresa">Tipo de Empresa <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="tipoEmpresa" id="tipoEmpresa" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="NATURAL">NATURAL</option>
                                            <option value="JURIDICA">JURÍDICA</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="rucEmpresaCliente">RUC <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="rucEmpresaCliente" name="rucEmpresaCliente" value="{{ (isset($empresa)) ? $empresa[0]->rucEmpresaCliente : '' }}" required="required" minlength="13" maxlength="13" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="razonSocial">Razón Social <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="razonSocial" name="razonSocial" value="{{ (isset($empresa)) ? $empresa[0]->razonSocial : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ciiu">CIIU <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="ciiu" name="ciiu" value="{{ (isset($empresa)) ? $empresa[0]->ciiu : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="representanteLegal">Representante Legal <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="representanteLegal" name="representanteLegal" value="{{ (isset($empresa)) ? $empresa[0]->representanteLegal : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="telefonoEmpresa">Teléfono Empresa <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="telefonoEmpresa" name="telefonoEmpresa" value="{{ (isset($empresa)) ? $empresa[0]->telefonoEmpresa : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="correoEmpresa">Correo Empresa <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="correoEmpresa" name="correoEmpresa" value="{{ (isset($empresa)) ? $empresa[0]->correoEmpresa : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="personaContacto">Persona Contacto <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="personaContacto" name="personaContacto" value="{{ (isset($empresa)) ? $empresa[0]->personaContacto : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="correoContacto">Correo Contacto <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="correoContacto" name="correoContacto" value="{{ (isset($empresa)) ? $empresa[0]->correoContacto : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="telefonoContacto">Teléfono Contacto <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="telefonoContacto" name="telefonoContacto" value="{{ (isset($empresa)) ? $empresa[0]->telefonoContacto : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="idTipoEmpresa">Giro de Negocio <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="idTipoEmpresa" id="idTipoEmpresa" class="form-control" required="required">
                                            <option>Elegir</option>
                                            @foreach ($tipoEmpresa as $key => $tipo)
                                                <option value="{{ $tipo->idTipoEmpresa }}">{{ $tipo->giroNegocio }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="idGrupoEmpresa">Grupo Empresa <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="idGrupoEmpresa" id="idGrupoEmpresa" class="form-control" required="required">
                                            <option>Elegir</option>
                                            @foreach ($grupoEmpresa as $key => $grupo)
                                                <option value="{{ $grupo->idGrupoEmpresa }}">{{ $grupo->nombreGrupo }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="paradigma">Paradigma</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="paradigma" id="paradigma" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="P">Prestador</option>
                                            <option value="C">Cliente</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="codigoInstitucionPhantom">Código Institución Phantom</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="codigoInstitucionPhantom" name="codigoInstitucionPhantom" value="{{ (isset($empresa)) ? $empresa[0]->codigoInstitucionPhantom : '' }}" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cargoEmpleadoResponsable">Cargo Empleado Responsable <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="cargoEmpleadoResponsable" name="cargoEmpleadoResponsable" value="{{ (isset($empresa)) ? $empresa[0]->cargoEmpleadoResponsable : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="empleadoResponsable">Empleado Responsable <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="empleadoResponsable" name="empleadoResponsable" value="{{ (isset($empresa)) ? $empresa[0]->empleadoResponsable : '' }}" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="powerBi">Reportería Power BI</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="powerBi" id="powerBi" class="form-control" required="required">
                                            <option>Elegir</option>
                                            <option value="S">Si</option>
                                            <option value="N">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="esAseguradora">Es Aseguradora</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="esAseguradora" id="esAseguradora" class="form-control" required="required">
                                            <option value="N">No</option>
                                            <option value="S">Si</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="estado">Estado</label>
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
@if(isset($empresa))
<script>
    $('#idGrupoEmpresa').val('{{ $empresa[0]->idGrupoempresa }}');
    $('#idTipoEmpresa').val('{{ $empresa[0]->idTipoempresa }}');
    $('#tipoEmpresa').val('{{ $empresa[0]->tipoEmpresa }}');
    //console.log('{{ $empresa[0]->tipoEmpresa }}');
    $('#paradigma').val('{{ $empresa[0]->paradigma }}');
    $('#powerBi').val('{{ $empresa[0]->powerBi }}');
    $('#esAseguradora').val('{{ $empresa[0]->esAseguradora }}');
    $('#estado').val('{{ $empresa[0]->estado }}');
</script>
@endif
<!-- jQuery Smart Wizard -->
<script src="{{ asset('vendors/jQuery-Smart-Wizard/js/jquery.smartWizard.js') }}"></script>
@endsection
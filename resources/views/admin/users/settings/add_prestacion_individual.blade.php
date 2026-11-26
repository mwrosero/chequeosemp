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
                        <h2>Pacientes: <small>{{ $nombreGrupoPaciente }}</small></h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <table id="datatable-responsive" class="table box-pacientes-form table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>N° Identificación</th>
                                    <th>Edad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detalleOrdenServicio as $key => $detalle)
                                    <tr>
                                        <td width="60%">
                                            <input form="demo-form2" type="checkbox" name="pacientes[]" id="ck_paciente_{{$detalle->idUsuario}}" data-nombrePaciente="{{ $detalle->paciente }}" data-idOrdenServicio="{{ $detalle->idOrdenServicio }}" data-idUsuarioEmpresa="{{ $detalle->idUsuarioEmpresa }}" data-idEmpresaCliente="{{ $detalle->idEmpresaCliente }}" data-idUsuario="{{ $detalle->idUsuario }}" data-idGrupoPaciente="{{ $detalle->idGrupoPaciente }}" value="{{$detalle->idUsuario}}">
                                            <label for="ck_paciente_{{$detalle->idUsuario}}">{{ $detalle->paciente }}</label>
                                        </td>
                                        <td width="25%">{{ $detalle->identificacion }}</td>
                                        <td width="15%">{{ $detalle->edad }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <input form="demo-form2" name="pacientes_array" id="pacientes_array" type="hidden">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Filtro</h2>
                        <ul class="nav navbar-left panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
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
                            <form id="demo-form2" name="demo-form2" class="form-horizontal" method="post" action="{{ url('/admin/agregar-prestacion-individual') }}" data-parsley-validate class="form-horizontal form-label-left">
                                
                                @csrf
                                <div class="form-group">
                                    <input type="hidden" name="idEmpresa" value="{{ $idEmpresa }}">
                                    <input type="hidden" name="idOrdenServicio" value="{{ $idOrdenServicio }}">
                                    <input type="hidden" name="idOrdenServicioPadre" value="{{ $idOrdenServicioPadre }}">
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

<!-- Datatables -->
<script src="{{ asset('vendors/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-buttons/js/buttons.flash.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-keytable/js/dataTables.keyTable.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-scroller/js/dataTables.scroller.min.js') }}"></script>
<script src="{{ asset('vendors/jszip/dist/jszip.min.js') }}"></script>
<script src="{{ asset('vendors/pdfmake/build/pdfmake.min.js') }}"></script>
<script src="{{ asset('vendors/pdfmake/build/vfs_fonts.js') }}"></script>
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

       //box-pacientes-form
    });

    var pacientesList = [];
    $(document).on('change', '.box-pacientes-form [type=checkbox]', function() {
        var id_pac = $(this).val();
        console.log(id_pac);
        if(!$(this).is(':checked')){
            console.log('Quitar del input');
            pacientesList = $.grep(pacientesList, function(value) {
                console.log(value + ' - ' + id_pac);
                return value != id_pac;
            });
        }else{
            console.log('Agregar al input');
            pacientesList.push(id_pac);
        }
        console.log(pacientesList);
        $('#pacientes_array').val(pacientesList.toString());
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
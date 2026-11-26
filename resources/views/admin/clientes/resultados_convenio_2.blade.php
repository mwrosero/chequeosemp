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
<!-- Dropzone.js -->
<link href="{{ asset('vendors/dropzone/dist/min/dropzone.min.css') }}" rel="stylesheet">

<style>
    .span-download{
        color: #f27935;
        font-weight: 700;
        cursor: pointer;
        font-size: 12px;
    }
    .span-download:hover{
        color: #337ab7;
    }
</style>
<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Resultados <small>de Chequeos</small> <span class="span-download" onclick="getListadoPacientes();">(Descargar Listado de Pacientes)</span></h3>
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
        <!--div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Opciones Globales</h2>
                        <ul class="nav navbar-left panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <button type="button" class="btn btn-success btn-sm col-md-12 col-sm-12 col-xs-12">Descargar listado de Empleados</button>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <button type="button" class="btn btn-info btn-sm col-md-12 col-sm-12 col-xs-12">Subir resultados CSV</button>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <button type="button" class="btn btn-primary btn-sm col-md-12 col-sm-12 col-xs-12">Subir resultados PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div-->
        <div class="lds-ripple"><div></div><div></div></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Filtro</h2>
                        <ul class="nav navbar-left panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            <!--li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                                <ul class="dropdown-menu" role="menu">
                                    <li><a href="#">Settings 1</a>
                                    </li>
                                    <li><a href="#">Settings 2</a>
                                    </li>
                                </ul>
                            </li>
                            <li><a class="close-link"><i class="fa fa-close"></i></a>
                            </li-->
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        <form class="form-horizontal form-label-left input_mask">
                            <div class="col-md-4 col-sm-4 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado de Atención</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control" name="idEstadoAtencion">
                                            <option value="">Elegir</option>
                                            <option value="Por atender">Por atender</option>
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="Completado">Completado</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                </div>
                            </div>
                            <!--div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Número de Identificación</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" class="form-control" placeholder="">
                                    </div>
                                </div>
                            </div-->
                            <div class="col-md-4 col-sm-4 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                        <button class="btn btn-primary" type="reset">Borrar Opciones</button>
                                        <button type="submit" class="btn btn-success">Obtener resultados</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-xs-12 form-group has-feedback">
                                <ul class="chart">
                                    <?php /*dd($reporte);*/ ?>
                                    @foreach($reporte as $key => $rep)
                                        <li>
                                            <span style="height:{{ $reporte[$key]['porcentaje'] }}%" title="{{ $reporte[$key]['estado'] }} ({{$reporte[$key]['cantidad']}})"></span>
                                        </li>
                                    @endforeach
                                </ul>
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
                        <h2>Listado<small>Clientes</small></h2>
                        <ul class="nav navbar-left panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            <!--li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                                <ul class="dropdown-menu" role="menu">
                                    <li><a href="#">Settings 1</a>
                                    </li>
                                    <li><a href="#">Settings 2</a>
                                    </li>
                                </ul>
                            </li>
                            <li><a class="close-link"><i class="fa fa-close"></i></a>
                            </li-->
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <!--p class="text-muted font-13 m-b-30">
                            Responsive is an extension for DataTables that resolves that problem by optimising the table's layout for different screen sizes through the dynamic insertion and removal of columns from the table.
                        </p-->
                        <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Paciente</th>
                                    <th>N° Identificación</th>
                                    <th>Edad</th>
                                    <!--th>Prestaciones a realizar</th-->
                                    <th>Estado atención</th>
                                    <!--th>Observaciones</th-->
                                    <!--th>Acciones</th-->
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $idOrdenServicio = ''; 
                                    $idOrdenServicioPadre = ''; 
                                ?>
                                @foreach ($detalleOrdenServicio as $key => $detalle)
                                    <?php 
                                        $idOrdenServicio = $detalle->idOrdenServicio;
                                        $idOrdenServicioPadre = $detalle->idOrdenServicioPadre; 
                                    ?>
                                    <tr>
                                        <td class="details-control" data-nombrePaciente="{{ $detalle->paciente }}" data-idOrdenServicio="{{ $detalle->idOrdenServicio }}" data-idUsuarioEmpresa="{{ $detalle->idUsuarioEmpresa }}" data-idEmpresaCliente="{{ $detalle->idEmpresaCliente }}" data-idUsuario="{{ $detalle->idUsuario }}" data-idGrupoPaciente="{{ $detalle->idGrupoPaciente }}">
                                            <i class="fa fa-plus-square" aria-hidden="true"></i>
                                        </td>
                                        <td>{{ $detalle->paciente }}</td>
                                        <td>{{ $detalle->identificacion }}</td>
                                        <td>{{ $detalle->edad }}</td>
                                        <!--td>{!! iterate($detalle->descripcion) !!}</td-->
                                        <td>{{ $detalle->estadoAtencion }}</td>
                                        <!--td></td-->
                                        
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <?php 
                            //echo $idOrdenServicio;
                            //echo $idOrdenServicioPadre;
                        ?>
                    </div>
                    <div class="x_content">
                        <!-- modals -->
                        <!-- Large modal -->
                        <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                        <h4 class="modal-title" id="myModalLabel">Resultado de Chequeo</h4>
                                    </div>
                                    <div class="modal-body">
                                        <h4>Paciente: <span class="nombre_paciente_modal"></span></h4>
                                        <div class="clearfix"></div>
                                        <div class="row">
                                            <div class="x_content">
                                                <br />
                                                <form name="form-resultado" id="form-resultado" class="form-horizontal form-label-left input_mask" enctype="multipart/form-data">
                                                    <!--div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Fecha de Atención</label>
                                                            <div class="controls col-md-9 col-sm-9 col-xs-12">
                                                                <input type="text" class="form-control has-feedback-left" id="single_cal2" placeholder="dd/mm/aaaa" aria-describedby="inputSuccess2Status2">
                                                                <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                                                <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                                            </div>
                                                        </div>
                                                    </div-->
                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado de Prestación</label>
                                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                                <select name="estadoAtencion" id="estadoAtencion" class="form-control" required="required">
                                                                    <option value="">Elegir</option>
                                                                    <option value="Por atender">Por atender</option>
                                                                    <option value="Pendiente">Pendiente</option>
                                                                    <option value="Atendido">Atendido</option>
                                                                    <option value="Completado">Completado</option>
                                                                    <option value="No atendido">No atendido</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Observación</label>
                                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                                <textarea id="observacion" required="required" class="form-control" name="observacion" data-parsley-trigger="keyup" data-parsley-minlength="20" data-parsley-maxlength="1000" data-parsley-minlength-message="Al menos 20 caracteres" data-parsley-validation-threshold="10"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Subir Resultado</label>
                                                            <input type="file" name="resultado" id="resultado" class="col-md-8 col-sm-8 col-xs-12" accept="application/pdf" required="required">
                                                        </div>
                                                    </div>
                                                    @csrf
                                                    <input type="hidden" name="idOrdenServicio" id="idOrdenServicio">
                                                    <input type="hidden" name="idGrupoPaciente" id="idGrupoPaciente">
                                                    <input type="hidden" name="idEmpresaCliente" id="idEmpresaCliente">
                                                    <input type="hidden" name="idUsuario" id="idUsuario">
                                                    <input type="hidden" name="idDetalleOrdenServicio" id="idDetalleOrdenServicio">
                                                    <input type="hidden" name="idPrestacionServicio" id="idPrestacionServicio">
                                                    <input type="hidden" name="idPaqueteChequeo" id="idPaqueteChequeo">
                                                    <input type="hidden" name="estado" id="estado">
                                                    <input type="hidden" name="idUsuarioEmpresa" id="idUsuarioEmpresa">
                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
                                                        <div class="form-group">
                                                            <button type="submit" class="btn btn-primary col-md-4 col-sm-4 col-xs-12 col-sm-offset-3">Guardar</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Small modal -->
                        <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                        <h4 class="modal-title" id="myModalLabel2">Modal title</h4>
                                    </div>
                                    <div class="modal-body">
                                        <h4>Text in a modal</h4>
                                        <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor.</p>
                                        <p>Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus auctor fringilla.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary">Save changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- PDF Modal -->
                        <div class="modal fade bs-example-modal-pdf" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                        <h4 class="modal-title" id="myModalLabel2">Resultado</h4>
                                    </div>
                                    <div class="modal-body pdf-content" style="height: 500px;">
                                        <!--iframe width="100%" height="100%" frameborder="0" scrolling="no" allowtransparency="true" src="{{ asset('files/resultados-apoyos-hc-2629934.pdf') }}"></iframe-->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /modals -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /page content -->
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

<!-- bootstrap-progressbar -->
<script src="{{ asset('vendors/bootstrap-progressbar/bootstrap-progressbar.min.js') }}"></script>
<!-- bootstrap-daterangepicker -->
<script src="{{ asset('vendors/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('vendors/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<!-- bootstrap-wysiwyg -->
<script src="{{ asset('vendors/bootstrap-wysiwyg/js/bootstrap-wysiwyg.min.js') }}"></script>
<script src="{{ asset('vendors/jquery.hotkeys/jquery.hotkeys.js') }}"></script>
<script src="{{ asset('vendors/google-code-prettify/src/prettify.js') }}"></script>
<!-- jQuery Tags Input -->
<script src="{{ asset('vendors/jquery.tagsinput/src/jquery.tagsinput.js') }}"></script>
<!-- Switchery -->
<script src="{{ asset('vendors/switchery/dist/switchery.min.js') }}"></script>
<!-- Select2 -->
<script src="{{ asset('vendors/select2/dist/js/select2.full.min.js') }}"></script>
<!-- Parsley -->
<script src="{{ asset('vendors/parsleyjs/dist/parsley.min.js') }}"></script>
<!-- Autosize -->
<script src="{{ asset('vendors/autosize/dist/autosize.min.js') }}"></script>
<!-- jQuery autocomplete -->
<script src="{{ asset('vendors/devbridge-autocomplete/dist/jquery.autocomplete.min.js') }}"></script>
<!-- starrr -->
<script src="{{ asset('vendors/starrr/dist/starrr.js') }}"></script>
<!-- Dropzone.js -->
<script src="{{ asset('vendors/dropzone/dist/min/dropzone.min.js') }}"></script>


<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>


<style>
.chart {
    display: table;
    table-layout: fixed;
    width: 100%;
    height: 75px;
    margin: 0 auto;
    background-image: linear-gradient(bottom, rgba(0, 0, 0, 0.1) 2%, transparent 2%);
    background-size: 100% 50px;
    background-position: left top;
    padding-bottom: 30px;
}
.chart li {
  position: relative;
  display: table-cell;
  vertical-align: bottom;
  height: 75px;
}
.chart span {
  margin: 0 1em;
  display: block;
  background: rgba(209, 236, 250, .75);
  animation: draw 1s ease-in-out;
  font-size: 10px;
}
.chart span:before {
  position: absolute;
  left: 0;
  right: 0;
  top: 100%;
  padding: 5px 1em 0;
  display: block;
  text-align: center;
  content: attr(title);
  word-wrap: break-word;
}
@keyframes draw {
  0% {
    height: 0;
  }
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
<?php 
    function iterate($list){
        $list_arr = explode(',', $list);
        $ul = '<ul>';
        foreach ($list_arr as $value) {
            $ul .= '<li>'.$value.'</li>';
        }
        $ul .= '</ul>';
        return $ul;
    }
?>
<script>
    var data_tmp;
    function getListadoPacientes(){
        showLoader();
        var idOrdenServicio = <?php echo $idOrdenServicio; ?>;
        var idOrdenServicioPadre = <?php echo $idOrdenServicioPadre; ?>;
        /*$.get("{{ url('admin/listado-pacientes-orden') }}",{ idOrdenServicio:idOrdenServicio, idOrdenServicioPadre:idOrdenServicioPadre }, function(data){
            data_tmp = data;
            var a = document.createElement('a');
            var url = window.URL.createObjectURL(data);
            a.href = url;
            a.download = 'listado_pacientes_'+idOrdenServicio+'.xlsx';
            a.click();
            window.URL.revokeObjectURL(url);
        });*/
        $.ajax({
            url: "{{ url('admin/listado-pacientes-orden') }}",
            method: 'GET',
            data: 'idOrdenServicio='+idOrdenServicio+'&idOrdenServicioPadre='+idOrdenServicioPadre,
            xhrFields: {
                responseType: 'blob'
            },
            success: function (data) {
                data_tmp = data;
                var a = document.createElement('a');
                var url = window.URL.createObjectURL(data);
                a.href = url;
                a.download = 'listado_pacientes_'+idOrdenServicio+'.xlsx';
                a.click();
                window.URL.revokeObjectURL(url);
                hideLoader();
            }
        });
    }

    //getListadoPacientes();

    function showLoader(){
        $('.lds-ripple').show();
    }

    function hideLoader(){
        $('.lds-ripple').hide();
    }

    $(document).on("click", ".btn_upload_popup", function () {

        var idOrdenServicio = $(this).attr('data-idOrdenServicio');
        var idGrupo = $(this).attr('data-idGrupoPaciente');
        var idUsuario = $(this).attr('data-idUsuario');
        var idEmpresaCliente = $(this).attr('data-idEmpresaCliente');

        var idDetalleOrdenServicio = $(this).attr('data-idDetalleOrdenServicio');
        var idPrestacionServicio = $(this).attr('data-idPrestacionServicio');
        var idPaqueteChequeo = $(this).attr('data-idPaqueteChequeo');
        var estado = $(this).attr('data-estado');
        var idUsuarioEmpresa = $(this).attr('data-idUsuarioEmpresa');
        
        var nombrepaciente = $(this).attr('data-nombrepaciente');

        $("#idOrdenServicio").val( idOrdenServicio );
        $("#idGrupoPaciente").val( idGrupo );
        $("#idUsuario").val( idUsuario );
        $("#idEmpresaCliente").val( idEmpresaCliente );

        $("#idDetalleOrdenServicio").val( idDetalleOrdenServicio );
        $("#idPrestacionServicio").val( idPrestacionServicio );
        $("#idPaqueteChequeo").val( idPaqueteChequeo );
        $("#estado").val( estado );
        $("#idUsuarioEmpresa").val( idUsuarioEmpresa );

        $(".nombre_paciente_modal").html( nombrepaciente );

    });

    $(document).on("click", ".btn_resultado_inside", function () {
        var elem = $(this);
        //console.log(elem);

        var codigoConvenio = $(this).attr('codigoConvenio-rel');
        var numeroIdentificacion = $(this).attr('numeroIdentificacion-rel');
        var fileName = $(this).attr('fileName-rel');


        $('.box-pdf-list').empty();
        var pdf = '{{ asset("resultados") }}/'+codigoConvenio+'/'+numeroIdentificacion+'/'+fileName;
        $('.box-pdf-list').append('<iframe width="100%" height="100%" frameborder="0" scrolling="no" allowtransparency="true" src="'+pdf+'"></iframe>');
    });

    $(document).on("click", ".btn_pdf_show", function () {
        var idEmpresaProveedor = $(this).attr('data-idEmpresaProveedor');
        var codigoInstitucionPhantom = $(this).attr('data-codigoInstitucionPhantom');
        console.log(idEmpresaProveedor);
        console.log(codigoInstitucionPhantom);
        if(idEmpresaProveedor == 1 || codigoInstitucionPhantom != 0){
            var codigoConvenio = $(this).attr('data-codigoConvenio');
            var numeroIdentificacion = $(this).attr('data-numeroIdentificacion');
            var tipoIdentificacion = $(this).attr('data-tipoIdentificacion');
            var idPrestacionServicio = $(this).attr('data-idPrestacionServicio');
            var codigoServicio = $(this).attr('data-codigoServicio');

            //Cargar desde Veris
            //console.log('Veris WS');
            $('.pdf-content').empty();
            $('.pdf-content').append('<h1>Preparando archivo para Mostrar</h1><div class="lds-ring"><div></div><div></div><div></div><div></div></div>');
            $.get("{{ url('admin/resultados-veris2') }}",{ codigoConvenio:codigoConvenio, numeroIdentificacion:numeroIdentificacion, tipoIdentificacion:tipoIdentificacion }, function(data){
                //console.log(data);
                $emptyData = false;
                if(data != "0"){
                    //console.log(data);
                    var path_download = "{{ asset('resultados') }}/resultado_"+numeroIdentificacion+".zip";
                    $('.pdf-content').empty();
                    var elem = '<div class="box-lists-pdf">';
                    var contador = 0;
                    $.each(data, function(key,value){
                        contador++;
                        elem = elem + '<div class="btn_resultado_inside btn_pdf_'+contador+'" numeroIdentificacion-rel="'+numeroIdentificacion+'" codigoConvenio-rel="'+codigoConvenio+'" fileName-rel="'+value+'">'+value+'</div>';
                        console.log(value);
                    });
                    elem = elem + '<a class="btn_download_all" download href="'+path_download+'">Descargar todo</a>';
                    elem = elem + "</div>";
                    $('.pdf-content').append(elem);

                    $('.pdf-content').append('<div class="box-pdf-list"></div>');

                    $('.btn_pdf_'+contador).trigger("click");

                    //console.log(path_download);
                    /*var a = document.createElement('A');
                    a.href = path_download;
                    a.download = path_download.substr(path_download.lastIndexOf('/') + 1);
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    $('.bs-example-modal-pdf').modal('toggle');*/
                }else{
                    $emptyData = true;
                    $('.pdf-content').empty();
                    $('.pdf-content').append('<h1>Archivo no encontrado en el Sistema</h1>');
                }
                $.get("{{ url('admin/resultados-veris-rispac') }}",{ codigoConvenio:codigoConvenio, codigoPrestacion:idPrestacionServicio, codigoServicio:codigoServicio, numeroIdentificacion:numeroIdentificacion, codigoTipoIdentificacion:tipoIdentificacion }, function(data){
                    console.log(data);
                    if ($.trim(data)){   
                        if($emptyData){
                            $('.pdf-content').empty();
                        }
                        var elem = '<div class="box-lists-pdf">';
                        $.each(data, function(key,value){
                            elem = elem + '<a target="_blank" href="'+value.urlVisorWeb+'" title="'+value.nombrePrestacion+'">'+value.nombrePrestacion+'</a>';
                        });
                        elem = elem + "</div>";
                        $('.pdf-content').append(elem);
                    }
                });
            });
        }else{
            $('.pdf-content').empty();
            var pdf = $(this).attr('data-pdf');
            $('.pdf-content').append('<iframe width="100%" height="100%" frameborder="0" scrolling="no" allowtransparency="true" src="'+pdf+'"></iframe>');
        }
    });

    /*$(document).on("click", ".btn-detail-prestaciones", function () {
        var idOrdenServicio = $(this).attr('data-idOrdenServicio');
        var idUsuarioEmpresa = $(this).attr('data-idUsuarioEmpresa');
        var idEmpresaCliente = $(this).attr('data-idEmpresaCliente');
        console.log(idOrdenServicio+' - '+idUsuarioEmpresa+' - '+idEmpresaCliente);
        $.get("{{ url('prestadores/orden-detalle-individual') }}", { idOrden:idOrdenServicio,idUsuarioEmpresa:idUsuarioEmpresa,idEmpresaCliente:idEmpresaCliente } , function(data){
            console.log(data);
        });
    });*/

    $(document).ready(function(){
        $("form#form-resultado").submit(function(e) {
            e.preventDefault();    
            var formData = new FormData(this);
            $.ajax({
                url: "{{ url('prestadores/subir-resultado') }}",
                type: 'POST',
                data: formData,
                success: function (data) {
                    //console.log(data);
                    $('.bs-example-modal-lg').modal('toggle');
                    $('#form-resultado').trigger("reset");
                },
                cache: false,
                contentType: false,
                processData: false
            });
        });

    });

    var table = $('#datatable-responsive').DataTable({
        dom: 'lfBrtip',
        buttons: [
            //'copy', 
            //'csv', 
            //'excel', 
            //'pdf', 
            //'print'
        ]

    });
    $('#datatable-responsive').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var tdi = tr.find("i.fa");
        var row = table.row(tr);

        if (row.child.isShown()) {
            row.child.hide();
            tr.removeClass('shown');
            tdi.first().removeClass('fa-minus');
            tdi.first().addClass('fa-plus-square');
        }else {
            showLoader();
            /*Llamado get*/
            var idOrdenServicio = $(this).attr('data-idOrdenServicio');
            var idUsuarioEmpresa = $(this).attr('data-idUsuarioEmpresa');
            var idEmpresaCliente = $(this).attr('data-idEmpresaCliente');
            var idUsuario = $(this).attr('data-idUsuario');
            var nombrepaciente = $(this).attr('data-nombrepaciente');
            var classComp = idOrdenServicio+'_'+idUsuarioEmpresa+'_'+idEmpresaCliente+'_'+idUsuario; 
            $.get("{{ url('prestadores/orden-detalle-individual') }}", { idOrden:idOrdenServicio,idUsuarioEmpresa:idUsuario,idEmpresaCliente:idEmpresaCliente } , function(data){
                ////console.log(data);
                row.child('<div class="subInfo">'+format(data, classComp)+'</div>').show();
                tr.addClass('shown');
                tdi.first().removeClass('fa-plus-square');
                tdi.first().addClass('fa-minus');
                $('.subInfo').parent().css("border-bottom","2px solid #2a3f54");
                var table_2 = $('.table_prestaciones'+classComp).DataTable({
                    "data": data,
                    //paging: false,
                    bFilter: false, 
                    bInfo: false,
                    "dom": '<"top"lf>rt<"bottom"ip><"clear">',
                    bFilter: true,
                    "columnDefs":[{
                        "searchable":true,
                        "targets":[]
                    }],
                    /*"language": {
                        "url": "{{ asset('js/backend_js/Spanish.json') }}"
                    },*/
                    "responsive": true,
                    "bJQueryUI": true,
                    "columns": [
                    {
                        "className": 'details-control-laboratorio',
                        "data": "esLaboratorio",
                        //"defaultContent": '',
                        "render": function ( data, type, full, meta ){
                            if(full['esLaboratorio']){
                                if(full['esLaboratorio'] == "S"){
                                    return '<i class="fa fa-plus-square" aria-hidden="true"></i>';
                                }else{
                                    return '';
                                }
                            }
                        },
                        width:"15px"
                    },{
                        "data": "descripcion"
                    },{    
                        "data": "observacion" 
                    },{
                        //"className":"tr_"+idDetalleOrdenServicio+"_"+idUsuarioEmpresa,
                        "data": "estadoAtencion" 
                    },{
                        "data":"examen",
                        "render": function ( data, type, full, meta ){
                            //console.log(full);
                            if(full['examen']){
                                return '<button type="button" data-idEmpresaProveedor="'+full['idEmpresaProveedor']+'" data-codigoInstitucionPhantom="'+full['codigoInstitucionPhantom']+'"  data-pdf="'+full['examen']+'" class="btn btn-info btn_pdf_show" data-toggle="modal" data-target=".bs-example-modal-pdf"><i class="fa fa-search"></i> Ver Resultado</button>';
                            }else{
                                if(full['idEmpresaProveedor']=="1" || full['codigoInstitucionPhantom']!=0){//|| full['idEmpresaProveedor']=="361"
                                    return '<button type="button" data-codigoConvenio="'+full['codigoConvenio']+'" data-numeroIdentificacion="'+full['identificacion']+'" data-tipoIdentificacion="'+full['tipoIdentificacion']+'" data-idEmpresaProveedor="'+full['idEmpresaProveedor']+'" data-codigoInstitucionPhantom="'+full['codigoInstitucionPhantom']+'"  data-pdf="'+full['examen']+'" data-idPrestacionServicio="'+full['idPrestacionServicio']+'" data-codigoServicio="'+full['idOrdenServicio']+'" class="btn btn-info btn_pdf_show" data-toggle="modal" data-target=".bs-example-modal-pdf"><i class="fa fa-search"></i> Descargar Resultado</button>';
                                }else{
                                    return '---';
                                }
                                //console.log(full);
                                //'<div class="btn-group"><button type="button" data-nombrepaciente="'+nombrepaciente+'" data-idOrdenServicio="'+full['idOrdenServicio']+'" data-idGrupoPaciente="'+full['idGrupoPaciente']+'" data-idUsuario="'+full['idUsuario']+'" data-idEmpresaCliente="'+full['idEmpresaCliente']+'" data-idDetalleOrdenServicio="'+full['idDetalleOrdenServicio']+'" data-idPrestacionServicio="'+full['idPrestacionServicio']+'" data-idPaqueteChequeo="'+full['idPaqueteChequeo']+'" data-estado="'+full['estado']+'" data-idUsuarioEmpresa="'+full['idUsuarioEmpresa']+'" class="btn btn-secondary btn_upload_popup" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Subir Resultado</button></div>';
                            }

                        }
                    }],
                    createdRow: function( row, data, dataIndex ) {
                        //$(row).attr('data-rel', data.numeroOrden+'|'+data.codigoEmpresa);
                        $(row).attr('data-rel', data.idOrdenServicio+'|'+data.idUsuario+'|'+data.idEmpresaCliente);
                    },
                    "order": [[1, 'asc']]
                });
                
                hideLoader();

                $('.table_prestaciones'+classComp).on('click', 'td.details-control-laboratorio', function () {
                    var params = $(this).parent().attr('data-rel').split('|');
                    console.log(params);
                    
                    var tr = $(this).closest('tr');
                    var tdi = tr.find("i.fa");
                    var row = table_2.row(tr);

                    if (row.child.isShown()) {
                        row.child.hide();
                        tr.removeClass('shown');
                        tdi.first().removeClass('fa-minus');
                        tdi.first().addClass('fa-plus-square');
                    }else {
                        showLoader();
                        $.get("{{ url('prestadores/orden-detalle-individual-laboratorio') }}", { idOrden:params[0],idUsuarioEmpresa:params[1],idEmpresaCliente:params[2] } , function(data){
                            console.log('table_3: '+idUsuario);
                            row.child('<div class="subInfo mwrp">'+formatLab(data, idUsuario)+'</div>').show();
                            tr.addClass('shown');
                            tdi.first().removeClass('fa-plus-square');
                            tdi.first().addClass('fa-minus');
                            $('.subInfo').parent().css("border-bottom","2px solid #2a3f54");
                            var table_3 = $('.table_prestaciones_lab_'+idUsuario).DataTable({
                                "data": data,
                                bInfo: false,
                                "dom": '<"top"lf>rt<"bottom"ip><"clear">',
                                bFilter: true,
                                "columnDefs":[{
                                    "searchable":true,
                                    "targets":[]
                                }],
                                /*"language": {
                                    "url": "{{ asset('js/backend_js/Spanish.json') }}"
                                },*/
                                "responsive": true,
                                "bJQueryUI": true,
                                "columns": [
                                {
                                    "data": "descripcion"
                                },{    
                                    "data": "observacion" 
                                },{
                                    //"className":"tr_"+idDetalleOrdenServicio+"_"+idUsuarioEmpresa,
                                    "data": "estadoAtencion" 
                                }/*,{
                                    "data":"examen",
                                    "render": function ( data, type, full, meta ){
                                        //console.log(full['descripcion']);
                                        if(full['examen']){
                                            return '<button type="button" data-pdf="'+full['examen']+'" class="btn btn-info btn_pdf_show" data-toggle="modal" data-target=".bs-example-modal-pdf"><i class="fa fa-search"></i> Ver Resultado</button>';
                                        }else{
                                            //console.log(full);
                                            return '<div class="btn-group"><button type="button" data-nombrepaciente="'+nombrepaciente+'" data-idOrdenServicio="'+full['idOrdenServicio']+'" data-idGrupoPaciente="'+full['idGrupoPaciente']+'" data-idUsuario="'+full['idUsuario']+'" data-idEmpresaCliente="'+full['idEmpresaCliente']+'" data-idDetalleOrdenServicio="'+full['idDetalleOrdenServicio']+'" data-idPrestacionServicio="'+full['idPrestacionServicio']+'" data-idPaqueteChequeo="'+full['idPaqueteChequeo']+'" data-estado="'+full['estado']+'" data-idUsuarioEmpresa="'+full['idUsuarioEmpresa']+'" class="btn btn-secondary btn_upload_popup" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Subir Resultado</button></div>';
                                        }

                                    }
                                }*/],
                                createdRow: function( row, data, dataIndex ) {
                                    $(row).attr('data-rel', data.idOrdenServicio+'|'+data.idUsuario+'|'+data.idEmpresaCliente);
                                },
                                "order": [[1, 'asc']]
                            });
                            hideLoader();
                        });
                    }

                });

            });
        }
    });

    function format(d, id){
        //console.log(d);
        var table_tmp = '<table id="table_prestaciones'+id+'" class="table_prestaciones'+id+' table table-striped table-bordered dt-responsive nowrap" cellpadding="5" cellspacing="0" border="0" width="100%">';
        table_tmp+= '<thead><tr>' +
                        '<th></th>' +
                        '<th>Prestación</th>' +
                        '<th>Observación</th>' +
                        '<th>Estado de Atención</th>' +
                        '<th data-priority="1">Acción</th>' +
                    '</tr></thead>';
        table_tmp+= '</table>'; 
        //console.log(table_tmp)   ;
        return table_tmp;
    }

    function formatLab(d, id){
        //console.log(d);
        var table_tmp = '<table id="table_prestaciones_lab_'+id+'" class="table_prestaciones_lab_'+id+' table table-striped table-bordered dt-responsive nowrap" cellpadding="5" cellspacing="0" border="0" width="100%">';
        table_tmp+= '<thead><tr>' +
                        '<th>Prestación</th>' +
                        '<th>Observación</th>' +
                        '<th>Estado de Atención</th>' +
                        //'<th>Acción</th>' +
                    '</tr></thead>';
        table_tmp+= '</table>'; 
        //console.log(table_tmp)   ;
        return table_tmp;
    }

    function uploadResultado(){
        var formData = new FormData();
        var idOrdenServicio = $("#idOrdenServicio").val();
        var idGrupo = $("#idGrupoPaciente").val();
        var idUsuario = $("#idUsuario").val();
    }
</script>
<style>
    .subInfo {
        background: rgba(51, 122, 183, 0.15);
        padding: 20px 20px 0px;
    }
    .details-control {
        cursor: pointer;
    }
    .details-control:hover i{
        color: #337ab7;
    }
    .box-lists-pdf{
        height: 14%;
        overflow-y: auto;
    }
    .box-pdf-list {
        background: #e6e6e6;
        width: 100%;
        height: 85%;
        margin-top: 10px;
    }
    .btn_resultado_inside {
        display: inline-block;
        vertical-align: middle;
        padding: 5px 5px;
        margin: 2px 5px;
        background: #45bce0;
        color: #fff;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }
    .btn_resultado_inside:hover{
        opacity: 0.8;
    }
    .btn_download_all{
        display: inline-block;
        vertical-align: middle;
        padding: 5px 5px;
        margin: 2px 5px;
        background: #26B99A;
        color: #fff;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }
    .btn_download_all:hover{
        opacity: 0.8;
        color: #fff;
    }
    .lds-ring {
        display: inline-block;
        position: relative;
        width: 64px;
        height: 64px;
    }
    .lds-ring div {
        box-sizing: border-box;
        display: block;
        position: absolute;
        width: 51px;
        height: 51px;
        margin: 6px;
        border: 6px solid #cef;
        border-radius: 50%;
        animation: lds-ring 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
        border-color: #cef transparent transparent transparent;
    }
    .lds-ring div:nth-child(1) {
        animation-delay: -0.45s;
    }
    .lds-ring div:nth-child(2) {
        animation-delay: -0.3s;
    }
    .lds-ring div:nth-child(3) {
        animation-delay: -0.15s;
    }
    @keyframes lds-ring {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

</style>
@endsection
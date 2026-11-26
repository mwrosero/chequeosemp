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

<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Resultados <small>de Chequeos</small></h3>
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
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado de Atención</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control" name="idEstadoAtencion">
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
                            <!--div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Número de Identificación</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" class="form-control" placeholder="">
                                    </div>
                                </div>
                            </div-->
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                        <button class="btn btn-primary" type="reset">Borrar Opciones</button>
                                        <button type="submit" class="btn btn-success">Obtener resultados</button>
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
                                @foreach ($detalleOrdenServicio as $key => $detalle)
                                    <tr>
                                        <td class="details-control" data-nombrePaciente="{{ $detalle->paciente }}" data-idOrdenServicio="{{ $detalle->idOrdenServicio }}" data-idUsuarioEmpresa="{{ $detalle->idUsuarioEmpresa }}" data-idEmpresaCliente="{{ $detalle->idEmpresaCliente }}" data-idUsuario="{{ $detalle->idUsuario }}" data-idGrupoPaciente="{{ $detalle->idGrupoPaciente }}">
                                            <i class="fa fa-plus-square" aria-hidden="true"></i>
                                        </td>
                                        <td>{{ $detalle->paciente }}</td>
                                        <td>{{ $detalle->identificacion }}</td>
                                        <td>{{ $detalle->edad }}</td>
                                        <!--td>{!! iterate($detalle->descripcion) !!}</td-->
                                        <td></td>
                                        <!--td></td-->
                                        
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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

    $(document).on("click", ".btn_pdf_show", function () {
        var idEmpresaProveedor = $(this).attr('data-idEmpresaProveedor');
        if(idEmpresaProveedor==1){
            var codigoConvenio = $(this).attr('data-codigoConvenio');
            var numeroIdentificacion = $(this).attr('data-numeroIdentificacion');
            var tipoIdentificacion = $(this).attr('data-tipoIdentificacion');
            //Cargar desde Veris
            //console.log('Veris WS');
            $('.pdf-content').empty();
            $('.pdf-content').append('<h1>Preparando archivo para descargar</h1>');
            console.log(codigoConvenio);
            $.get("{{ url('admin/resultados-veris') }}",{ codigoConvenio:codigoConvenio, numeroIdentificacion:numeroIdentificacion, tipoIdentificacion:tipoIdentificacion }, function(data){
                //console.log(data);
                var path_download = "{{ asset('resultados') }}/resultado_"+numeroIdentificacion+".zip";
                //console.log(path_download);
                var a = document.createElement('A');
                a.href = path_download;
                a.download = path_download.substr(path_download.lastIndexOf('/') + 1);
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                $('.bs-example-modal-pdf').modal('toggle');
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
                    /*{
                        "className": 'details-control-paciente',
                        "orderable": false,
                        "data": null,
                        "defaultContent": '',
                        "render": function () {
                            return '<i class="fa icon-plus" aria-hidden="true"></i>';
                        },
                        width:"15px"
                    },*/{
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
                                return '<button type="button" data-idEmpresaProveedor="'+full['idEmpresaProveedor']+'"  data-pdf="'+full['examen']+'" class="btn btn-info btn_pdf_show" data-toggle="modal" data-target=".bs-example-modal-pdf"><i class="fa fa-search"></i> Ver Resultado</button>';
                            }else{
                                if(full['idEmpresaProveedor']=="1"){
                                    return '<button type="button" data-codigoConvenio="'+full['codigoConvenio']+'" data-numeroIdentificacion="'+full['identificacion']+'" data-tipoIdentificacion="'+full['tipoIdentificacion']+'" data-idEmpresaProveedor="'+full['idEmpresaProveedor']+'"  data-pdf="'+full['examen']+'" class="btn btn-info btn_pdf_show" data-toggle="modal" data-target=".bs-example-modal-pdf"><i class="fa fa-search"></i> Descargar Resultado</button>';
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
                    },
                    "order": [[1, 'asc']]
                });
            });
        }
    });

    function format(d, id){
        //console.log(d);
        var table_tmp = '<table id="table_prestaciones'+id+'" class="table_prestaciones'+id+' table table-striped table-bordered dt-responsive nowrap" cellpadding="5" cellspacing="0" border="0" width="100%">';
        table_tmp+= '<thead><tr>' +
                        '<th>Prestación</th>' +
                        '<th>Observación</th>' +
                        '<th>Estado de Atención</th>' +
                        '<th data-priority="1">Acción</th>' +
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
</style>
@endsection
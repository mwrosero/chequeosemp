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

<style>
    .details-control i{
        cursor: pointer;
    }
</style>

<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Listado <small>Órdenes de Servicios</small></h3>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="lds-ripple"><div></div><div></div></div>
        <div class="row">
            @if(Session::has('flash_message_error'))
                <div class="alert alert-error alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>{{ session('flash_message_error') }}</strong>
                </div>
            @endif
            @if(Session::has('flash_message_success'))
                <div class="alert alert-success alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>{{ session('flash_message_success') }}</strong>
                </div>
            @endif
            @if(Session::has('flash_message_warning'))
                <div class="alert alert-warning alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>{{ session('flash_message_warning') }}</strong>
                </div>
            @endif
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Filtro</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            <!--li><a href="{{ url('/admin/crear-orden-servicio') }}"><div class="btn btn-primary">Crear Orden</div></a></li>
                            <li><a href="{{ url('/admin/carga-pacientes') }}"><div class="btn btn-success">Carga de Pacientes</div></a></li-->
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        <form class="form-horizontal form-label-left input_mask">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Empresa</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control">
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado del Chequeo</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control">
                                            <option>Elegir</option>
                                            @foreach ($estadosServicios as $key => $estado)
                                                <option value="{{ $estado->idEstadoServicio }}">{{ $estado->estado }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Rango de Fechas</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" name="reservation" id="reservation" class="form-control" value="01/01/2016 - 01/25/2016" />
                                    </div>
                                </div>
                            </div>
                            <!--div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tipo de Chequeo</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control">
                                            <option>Elegir</option>
                                            <option>Pre-Ocupacional</option>
                                            <option>Ocupacional</option>
                                            <option>Post-Ocupacional</option>
                                        </select>
                                    </div>
                                </div>
                            </div-->
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                        <button class="btn btn-primary" type="reset">Borrar Opciones</button>
                                        <button type="submit" class="btn btn-success">Realizar Búsqueda</button>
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
                        <h2>Órdenes</h2>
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
                                    <th width="5%"></th>
                                    <th width="15%">Empresa</th>
                                    <!--th>Proveedor</th-->
                                    <th width="5%">Cantidad Empleados</th>
                                    <!--th width="10%">Vendedor</th-->
                                    <th width="5%">Fecha Propuesta</th>
                                    <th width="15%">Condiciones Especiales</th>
                                    <th width="10%">Tipo de Chequeo</th>
                                    <th width="10%">Contacto</th>
                                    <th width="15%">Convenio</th>
                                    <!--th>Estado</th-->
                                    <th width="10%" data-priority="1">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    function formatoContacto($str){
                                        $str_new = explode("-",$str);
                                        $str_ret = '';
                                        foreach ($str_new as $value) {
                                            $str_ret = $str_ret . $value .  '<br>';
                                        }
                                        return $str_ret;
                                    }
                                ?>
                                @foreach($ordenesServicios as $k => $v)
                                <tr>
                                    @if($v->subOrdenes == 'S')
                                    <td class="details-control" data-idOrdenServicioPadre="{{ $v->idOrdenServicio }}">
                                        <i class="fa fa-plus-square" aria-hidden="true"></i>
                                    </td>
                                    @else
                                    <td></td>
                                    @endif
                                    <td>{{ $v->empresa }} ({{ $v->idOrdenServicio }}) ({{ $v->idCotizacion }})</td>
                                    <!--td>{{ $v->empresaProveedor }}</td-->
                                    <td>{{ $v->cantidadEmpleados }}</td>
                                    <!--td>{{-- $v->usuarioCreacion --}}</td-->
                                    <td>{{ $v->fechaPropuesta }}</td>
                                    <td>{{ $v->condicionesEspeciales }}</td>
                                    <td>{{ $v->tipoChequeo }}</td>
                                    <td>{!! formatoContacto($v->contacto) !!}</td>
                                    <td>
                                        <button type="button" data-idOrdenServicio="{{ $v->idOrdenServicio }}" data-idCliente="{{ $v->idEmpresa }}" class="btn btn-info btn_pdf_show" data-toggle="modal" data-target=".bs-example-modal-pdf"><i class="fa fa-search"></i> Ver</button>
                                    </td>
                                    <!--td>
                                        <form id="form_orden_servicio_{{ $v->idOrdenServicio }}">
                                            <select class="form-control select_estado_servicio" id="orden_servicio_{{ $v->idOrdenServicio }}" data-rel="{{ $v->idOrdenServicio }}" data-idOrdenServicio = "{{ $v->idOrdenServicio }}" data-idEstadoServicio = "{{ $v->idEstadoServicio }}" data-estado = "{{ $v->estado }}" data-idEmpresa = "{{ $v->idEmpresa }}" data-tipoChequeo = "{{ $v->tipoChequeo }}" data-fechaAtencion = "{{ $v->fechaAtencion }}" data-condicionesEspeciales = "{{ $v->condicionesEspeciales }}" data-fechaPropuesta = "{{ $v->fechaPropuesta }}">
                                                <option>Elegir</option>
                                                @foreach ($estadosServicios as $key => $estado)
                                                    <option value="{{ $estado->idEstadoServicio }}">{{ $estado->estado }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                        <script>
                                            $('#orden_servicio_{{ $v->idOrdenServicio }}').val({{ $v->idEstadoServicio }});
                                        </script>
                                    </td-->
                                    <td>
                                        @if($v->idOrdenesServicioPadre!=-99)
                                        <form action="{{ url('/admin/grupos-pacientes-usuarios/') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="idOrdenServicio" value="{{ $v->idOrdenServicio }}">
                                            <input type="hidden" name="idCotizacion" value="{{ $v->idCotizacion }}">

                                            <input type="hidden" name="idOrdenesServicioPadre" value="{{ $v->idOrdenesServicioPadre }}">
                                            <input type="hidden" name="idEmpresaProveedor" value="{{ $v->idEmpresaProveedor }}">
                                            
                                            <input type="hidden" name="idEmpresa" value="{{ $v->idEmpresa }}">
                                            <input type="submit" class="btn btn-primary" value="Acceder">
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- PDF Modal -->
                        <div class="modal fade bs-example-modal-pdf" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                        <h4 class="modal-title" id="myModalLabel2">Convenio</h4>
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
</div>
<!-- /page content -->
<link href="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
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

<!-- bootstrap-daterangepicker -->
<script src="{{ asset('vendors/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>

<script>
    var options_estado = '';
</script>
@foreach ($estadosServicios as $key => $estado)
    <script>
        options_estado = options_estado + '<option value="{{ $estado->idEstadoServicio }}">{{ $estado->estado }}</option>';
    </script>
@endforeach

<script>
    var url_grupos_paciente = "{{ url('/admin/grupos-pacientes-usuarios/') }}";
    var csrf_js_var = "{{ csrf_token() }}"; 
    function showLoader(){
        $('.lds-ripple').show();
    }

    function hideLoader(){
        $('.lds-ripple').hide();
    }
    $('body').on('change', '.select_estado_servicio', function() {
        var r = confirm("Esta seguro de cambiar el Estado del Servicio");
        if (r == true) {
            showLoader();
            var idOrdenServicio = $(this).attr('data-idOrdenServicio');
            var idEstadoServicio = $(this).val();
            var estado = $(this).attr('data-estado');
            var idEmpresa = $(this).attr('data-idEmpresa');
            var tipoChequeo = $(this).attr('data-tipoChequeo');
            var fechaAtencion = $(this).attr('data-fechaAtencion');
            var fechaFin = $(this).attr('data-fechaFin');            
            var condicionesEspeciales = $(this).attr('data-condicionesEspeciales');
            var fechaPropuesta = $(this).attr('data-fechaPropuesta');
            var emailContacto = $(this).attr('data-emailContacto');
            var empresa = $(this).attr('data-empresa');
            var subOrdenes = $(this).attr('data-subOrdenes');
            var empresaProveedor = $(this).attr('data-empresaProveedor');
            var idEmpresaProveedor = $(this).attr('data-idEmpresaProveedor');
            $.get("{{ url('admin/actualizar-orden-servicio') }}", { idOrdenServicio: idOrdenServicio,idEstadoServicio: idEstadoServicio,estado: estado,idEmpresa: idEmpresa,tipoChequeo: tipoChequeo,fechaAtencion: fechaAtencion,condicionesEspeciales: condicionesEspeciales,fechaPropuesta: fechaPropuesta,fechaFin:fechaFin,emailContacto:emailContacto,empresa:empresa,empresaProveedor:empresaProveedor,idEmpresaProveedor:idEmpresaProveedor,subOrdenes: subOrdenes}, function(data){
                alert(data);
                $(this).attr('data-idEstadoServicio', idEstadoServicio);
                $(this).attr('data-estado', $(this).find('option:selected').text());
                hideLoader();
            });
        }else{
            var idEstadoServicio = $(this).attr('data-idEstadoServicio');
            $(this).val(idEstadoServicio);
        }
    });

    $('body').on('click touch', '.btn_pdf_show', function() {
        showLoader();
        var idOrdenServicio = $(this).attr('data-idOrdenServicio');
        var idCliente = $(this).attr('data-idCliente');

        $.get("{{ url('admin/obtener-convenio') }}", { idOrdenServicio: idOrdenServicio, idCliente: idCliente }, function(data){
            console.log(data);
            if(data != '/'){
                $('.pdf-content').empty();
                $('.pdf-content').append('<iframe width="100%" height="100%" frameborder="0" scrolling="no" allowtransparency="true" src="'+data+'"></iframe>');
            }else{
                $('.pdf-content').append('<p>No se ha encontrado el Convenio correspondiente</p>');
            }
            hideLoader();
        });

    });

    var table = $('#datatable-responsive').DataTable();
    $('#datatable-responsive').on('click', 'td.details-control', function () {
        console.log("Ver mas");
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
            var idOrdenServicioPadre = $(this).attr('data-idOrdenServicioPadre');

            $.get("{{ url('admin/ordenes-servicios-hijos') }}", { idOrdenServicioPadre:idOrdenServicioPadre } , function(data){
                console.log(data);
                row.child('<div class="subInfo">'+format(data, idOrdenServicioPadre)+'</div>').show();
                tr.addClass('shown');
                tdi.first().removeClass('fa-plus-square');
                tdi.first().addClass('fa-minus');
                $('.subInfo').parent().css("border-bottom","2px solid #2a3f54");
                var table_2 = $('.table_ordenes_hijas'+idOrdenServicioPadre).DataTable({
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
                        "data": "empresaProveedor"
                    },{    
                        "data": "cantidadEmpleados" 
                    },{
                        "data": "fechaAtencion",
                        "render": function ( data, type, full, meta ){
                            return '<input id="fechaAtencion_'+full['idOrdenServicio']+'_'+full['idEmpresaProveedor']+'" type="text" value="'+full['fechaAtencion']+'" id="fechaAtencion" name="fechaAtencion" data-date-format="dd/mm/yyyy" class="form-control col-md-7 col-xs-12 input_fechaAtencion" readonly  data-rel="'+full['idOrdenServicio']+'" data-idOrdenServicio = "'+full['idOrdenServicio']+'" data-idEstadoServicio = "'+full['idEstadoServicio']+'" data-estado = "'+full['estado']+'" data-idEmpresa = "'+full['idEmpresa']+'" data-tipoChequeo = "'+full['tipoChequeo']+'" data-fechaAtencion = "'+full['fechaAtencion']+'" data-condicionesEspeciales = "'+full['condicionesEspeciales']+'" data-fechaPropuesta = "'+full['fechaPropuesta']+'" data-emailContacto = "'+full['emailContacto']+'" data-empresa = "'+full['empresa']+'" data-subOrdenes = "'+full['subOrdenes']+'" data-empresaProveedor = "'+full['empresaProveedor']+'" data-idEmpresaProveedor = "'+full['idEmpresaProveedor']+'" data-fechaFin = "'+full['fechaFin']+'" >'
                        }
                    },{    
                        "data": "fechaPropuesta",
                        "render": function ( data, type, full, meta ){
                            return '<input id="fechaPropuesta_'+full['idOrdenServicio']+'_'+full['idEmpresaProveedor']+'" type="text" value="'+full['fechaPropuesta']+'" id="fechaPropuesta" name="fechaPropuesta" data-date-format="dd/mm/yyyy" class="form-control col-md-7 col-xs-12 input_fechaPropuesta" readonly  data-rel="'+full['idOrdenServicio']+'" data-idOrdenServicio = "'+full['idOrdenServicio']+'" data-idEstadoServicio = "'+full['idEstadoServicio']+'" data-estado = "'+full['estado']+'" data-idEmpresa = "'+full['idEmpresa']+'" data-tipoChequeo = "'+full['tipoChequeo']+'" data-fechaAtencion = "'+full['fechaAtencion']+'" data-condicionesEspeciales = "'+full['condicionesEspeciales']+'" data-fechaPropuesta = "'+full['fechaPropuesta']+'" data-emailContacto = "'+full['emailContacto']+'" data-empresa = "'+full['empresa']+'" data-subOrdenes = "'+full['subOrdenes']+'" data-empresaProveedor = "'+full['empresaProveedor']+'" data-idEmpresaProveedor = "'+full['idEmpresaProveedor']+'" data-fechaFin = "'+full['fechaFin']+'" >'
                        }
                    },{    
                        "data": "fechaFin",
                        "render": function ( data, type, full, meta ){
                            return '<input id="fechaFin_'+full['idOrdenServicio']+'_'+full['idEmpresaProveedor']+'" type="text" value="'+full['fechaPropuesta']+'" id="fechaPropuesta" name="fechaPropuesta" data-date-format="dd/mm/yyyy" class="form-control col-md-7 col-xs-12 input_fechaPropuesta" readonly  data-rel="'+full['idOrdenServicio']+'" data-idOrdenServicio = "'+full['idOrdenServicio']+'" data-idEstadoServicio = "'+full['idEstadoServicio']+'" data-estado = "'+full['estado']+'" data-idEmpresa = "'+full['idEmpresa']+'" data-tipoChequeo = "'+full['tipoChequeo']+'" data-fechaAtencion = "'+full['fechaAtencion']+'" data-condicionesEspeciales = "'+full['condicionesEspeciales']+'" data-fechaPropuesta = "'+full['fechaPropuesta']+'" data-emailContacto = "'+full['emailContacto']+'" data-empresa = "'+full['empresa']+'" data-subOrdenes = "'+full['subOrdenes']+'" data-empresaProveedor = "'+full['empresaProveedor']+'" data-idEmpresaProveedor = "'+full['idEmpresaProveedor']+'" data-fechaFin = "'+full['fechaFin']+'" >'
                        }
                    },{
                        "data":"estado",
                        "render": function ( data, type, full, meta ){
                            console.log(full);
                            return '<form id="form_orden_servicio_'+full['idOrdenServicio']+'"><select class="form-control select_estado_servicio" id="orden_servicio_'+full['idOrdenServicio']+'" data-rel="'+full['idOrdenServicio']+'" data-idOrdenServicio = "'+full['idOrdenServicio']+'" data-idEstadoServicio = "'+full['idEstadoServicio']+'" data-estado = "'+full['estado']+'" data-idEmpresa = "'+full['idEmpresa']+'" data-tipoChequeo = "'+full['tipoChequeo']+'" data-fechaAtencion = "'+full['fechaAtencion']+'" data-condicionesEspeciales = "'+full['condicionesEspeciales']+'" data-fechaPropuesta = "'+full['fechaPropuesta']+'" data-emailContacto = "'+full['emailContacto']+'" data-empresa = "'+full['empresa']+'" data-subOrdenes = "'+full['subOrdenes']+'" data-empresaProveedor = "'+full['empresaProveedor']+'" data-idEmpresaProveedor = "'+full['idEmpresaProveedor']+'" data-fechaFin = "'+full['fechaFin']+'"><option>Elegir</option>'+options_estado+'</select></form>';
                        }
                    }/*,{
                        "data":"idOrdenServicio",
                        "render": function ( data, type, full, meta ){
                            //console.log(full['descripcion']);
                            return '<form action="'+url_grupos_paciente+'" method="POST"><input name="_token" value="'+csrf_js_var+'" type="hidden"><input type="hidden" name="idOrdenServicio" value="'+full['idOrdenServicio']+'"><input type="hidden" name="idOrdenesServicioPadre" value="'+full['idOrdenesServicioPadre']+'"><input type="hidden" name="idEmpresaProveedor" value="'+full['idEmpresaProveedor']+'"><input type="hidden" name="idEmpresa" value="'+full['idEmpresa']+'"><input type="hidden" name="idCotizacion" value="'+full['idCotizacion']+'"><input type="submit" class="btn btn-primary" value="Acceder"></form>';
                        }
                    }*/],
                    createdRow: function( row, data, dataIndex ) {
                        //$(row).attr('data-rel', data.numeroOrden+'|'+data.codigoEmpresa);
                        $(row).addClass('tr_'+data.idOrdenServicio);
                        setTimeout(function(){
                            $('#orden_servicio_'+data.idOrdenServicio).val( data.idEstadoServicio );

                            //$('.tr_'+data.idOrdenServicio+' .input_fechaAtencion').datepicker().on('changeDate', function (ev) {
                            $('#fechaAtencion_'+data.idOrdenServicio+'_'+data.idEmpresaProveedor).datepicker().on('changeDate', function (ev) {
                                showLoader();
                                console.log($(this).val());
                                var r = confirm("Esta seguro de cambiar la Fecha de Atención");
                                if (r == true) {
                                    var idOrdenServicio = $(this).attr('data-idOrdenServicio');
                                    var idEstadoServicio = $(this).attr('data-idEstadoServicio');
                                    var estado = $(this).attr('data-estado');
                                    var idEmpresa = $(this).attr('data-idEmpresa');
                                    var tipoChequeo = $(this).attr('data-tipoChequeo');
                                    var fechaAtencion = $(this).val();
                                    var condicionesEspeciales = $(this).attr('data-condicionesEspeciales');
                                    var fechaPropuesta = $(this).attr('data-fechaPropuesta');
                                    var fechaFin = $(this).attr('data-fechaFin');
                                    var emailContacto = $(this).attr('data-emailContacto');
                                    var empresa = $(this).attr('data-empresa');
                                    var subOrdenes = $(this).attr('data-subOrdenes');
                                    var empresaProveedor = $(this).attr('data-empresaProveedor');
                                    var idEmpresaProveedor = $(this).attr('data-idEmpresaProveedor');
                                    $.get("{{ url('admin/actualizar-orden-servicio') }}", { idOrdenServicio: idOrdenServicio,idEstadoServicio: idEstadoServicio,estado: estado,idEmpresa: idEmpresa,tipoChequeo: tipoChequeo,fechaAtencion: fechaAtencion,condicionesEspeciales: condicionesEspeciales,fechaPropuesta: fechaPropuesta,fechaFin:fechaFin, emailContacto:emailContacto,empresa:empresa,empresaProveedor:empresaProveedor,idEmpresaProveedor:idEmpresaProveedor, subOrdenes:subOrdenes}, function(data){
                                        alert(data);
                                        $(this).attr('data-fechaAtencion', fechaAtencion);
                                        
                                        $('#fechaPropuesta_'+idOrdenServicio+'-'+idEmpresaProveedor).attr('data-fechaAtencion', fechaAtencion);
                                        $('#fechaFin_'+idOrdenServicio+'-'+idEmpresaProveedor).attr('data-fechaAtencion', fechaAtencion);
                                        
                                        hideLoader();
                                    });
                                }else{
                                    hideLoader();
                                    var fechaAtencion = $(this).attr('data-fechaAtencion');
                                    //$(this).attr("value","17/11/1989");
                                    //$('#fechaAtencion_'+data.idOrdenServicio+'_'+data.idEmpresaProveedor).datepicker('update',new Date());
                                }
                            });

                            $('#fechaPropuesta_'+data.idOrdenServicio+'_'+data.idEmpresaProveedor).datepicker().on('changeDate', function (ev) {
                                showLoader();
                                console.log($(this).val());
                                var r = confirm("Esta seguro de cambiar la Fecha Propuesta");
                                if (r == true) {
                                    var idOrdenServicio = $(this).attr('data-idOrdenServicio');
                                    var idEstadoServicio = $(this).attr('data-idEstadoServicio');
                                    var estado = $(this).attr('data-estado');
                                    var idEmpresa = $(this).attr('data-idEmpresa');
                                    var tipoChequeo = $(this).attr('data-tipoChequeo');
                                    var fechaPropuesta = $(this).val();
                                    var condicionesEspeciales = $(this).attr('data-condicionesEspeciales');
                                    var fechaAtencion = $(this).attr('data-fechaAtencion');
                                    var fechaFin = $(this).attr('data-fechaFin');
                                    var emailContacto = $(this).attr('data-emailContacto');
                                    var empresa = $(this).attr('data-empresa');
                                    var subOrdenes = $(this).attr('data-subOrdenes');
                                    var empresaProveedor = $(this).attr('data-empresaProveedor');
                                    var idEmpresaProveedor = $(this).attr('data-idEmpresaProveedor');
                                    $.get("{{ url('admin/actualizar-orden-servicio') }}", { idOrdenServicio: idOrdenServicio,idEstadoServicio: idEstadoServicio,estado: estado,idEmpresa: idEmpresa,tipoChequeo: tipoChequeo,fechaAtencion: fechaAtencion,condicionesEspeciales: condicionesEspeciales,fechaPropuesta: fechaPropuesta,fechaFin:fechaFin,emailContacto:emailContacto,empresa:empresa,empresaProveedor:empresaProveedor,idEmpresaProveedor:idEmpresaProveedor, subOrdenes:subOrdenes}, function(data){
                                        alert(data);
                                        $(this).attr('data-fechaPropuesta', fechaPropuesta);

                                        $('#fechaAtencion_'+idOrdenServicio+'-'+idEmpresaProveedor).attr('data-fechaPropuesta', fechaPropuesta);
                                        $('#fechaFin_'+idOrdenServicio+'-'+idEmpresaProveedor).attr('data-fechaPropuesta', fechaPropuesta);

                                        hideLoader();
                                    });
                                }else{
                                    hideLoader();
                                    var fechaPropuesta = $(this).attr('data-fechaPropuesta');
                                    //$(this).attr("value","17/11/1989");
                                    //$('#fechaPropuesta_'+data.idOrdenServicio+'_'+data.idEmpresaProveedor).datepicker('update',new Date());
                                }
                            });

                            $('#fechaFin_'+data.idOrdenServicio+'_'+data.idEmpresaProveedor).datepicker().on('changeDate', function (ev) {
                                showLoader();
                                console.log($(this).val());
                                var r = confirm("Esta seguro de cambiar la Fecha Fin");
                                if (r == true) {
                                    var idOrdenServicio = $(this).attr('data-idOrdenServicio');
                                    var idEstadoServicio = $(this).attr('data-idEstadoServicio');
                                    var estado = $(this).attr('data-estado');
                                    var idEmpresa = $(this).attr('data-idEmpresa');
                                    var tipoChequeo = $(this).attr('data-tipoChequeo');
                                    var fechaPropuesta = $(this).val();
                                    var condicionesEspeciales = $(this).attr('data-condicionesEspeciales');
                                    var fechaAtencion = $(this).attr('data-fechaAtencion');
                                    var fechaFin = $(this).attr('data-fechaFin');
                                    var emailContacto = $(this).attr('data-emailContacto');
                                    var empresa = $(this).attr('data-empresa');
                                    var subOrdenes = $(this).attr('data-subOrdenes');
                                    var empresaProveedor = $(this).attr('data-empresaProveedor');
                                    var idEmpresaProveedor = $(this).attr('data-idEmpresaProveedor');
                                    $.get("{{ url('admin/actualizar-orden-servicio') }}", { idOrdenServicio: idOrdenServicio,idEstadoServicio: idEstadoServicio,estado: estado,idEmpresa: idEmpresa,tipoChequeo: tipoChequeo,fechaAtencion: fechaAtencion,condicionesEspeciales: condicionesEspeciales,fechaPropuesta: fechaPropuesta,fechaFin:fechaFin,emailContacto:emailContacto,empresa:empresa,empresaProveedor:empresaProveedor,idEmpresaProveedor:idEmpresaProveedor, subOrdenes:subOrdenes}, function(data){
                                        alert(data);
                                        $(this).attr('data-fechaFin', fechaFin);

                                        $('#fechaAtencion_'+idOrdenServicio+'-'+idEmpresaProveedor).attr('data-fechaFin', fechaFin);
                                        $('#fechaPropuesta_'+idOrdenServicio+'-'+idEmpresaProveedor).attr('data-fechaFin', fechaFin);

                                        hideLoader();
                                    });
                                }else{
                                    hideLoader();
                                    var fechaFin = $(this).attr('data-fechaFin');
                                    //$(this).attr("value","17/11/1989");
                                    //$('#fechaPropuesta_'+data.idOrdenServicio+'_'+data.idEmpresaProveedor).datepicker('update',new Date());
                                }
                            });

                            $('.tr_'+data.idOrdenServicio+' .input_fechaPropuesta').datepicker();
                        },500);


                    },
                    "order": [[1, 'asc']]
                });
                hideLoader();
            });
        }
    });

    function format(d, id){
        //console.log(d);
        var table_tmp = '<table id="table_ordenes_hijas'+id+'" class="table_ordenes_hijas'+id+' table table-striped table-bordered dt-responsive nowrap" cellpadding="5" cellspacing="0" border="0" width="100%">';
        table_tmp+= '<thead><tr>' +
                        //'<th>Empresa</th>'+
                        '<th width="30%">Proveedor</th>'+
                        '<th width="10%">Cantidad Empleados</th>'+
                        '<th width="15%" data-priority="1">Fecha Atención</th>'+
                        '<th width="15%" data-priority="1">Fecha Propuesta</th>'+
                        '<th width="15%" data-priority="1">Fecha Fin</th>'+
                        //'<th>Fecha Propuesta</th>'+
                        //'<th>Condiciones Especiales</th>'+
                        //'<th>Tipo de Chequeo</th>'+
                        //'<th>Contacto</th>'+
                        //'<th>Convenio</th>'+
                        '<th width="15%" data-priority="1">Estado</th>'+
                        //'<th width="10%" data-priority="1">Acción</th>'+
                    '</tr></thead>';
        table_tmp+= '</table>'; 
        //console.log(table_tmp)   ;
        return table_tmp;
    }
    /*
    '<th>Empresa</th>'+
    '<th>Proveedor</th>'+
    '<th>Cantidad Empleados</th>'+
    '<th>Fecha Propuesta</th>'+
    '<th>Condiciones Especiales</th>'+
    '<th>Tipo de Chequeo</th>'+
    '<th>Contacto</th>'+
    '<th>Convenio</th>'+
    '<th>Estado</th>'+
    '<th>Acción</th>'+
    */
</script>
<style>
    .subInfo {
        background: rgba(51, 122, 183, 0.15);
        padding: 20px 20px 0px;
    }
    td i {
        cursor: pointer;
    }

    .lds-ripple {
      display: inline-block;
      position: fixed;
      width: 64px;
      height: 64px;
      display: none;
      left: 0;
      right: 0;
      top: 0;
      bottom: 0;
      z-index: 9999;
      margin: auto;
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
    @keyframes  lds-ripple {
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


@endsection
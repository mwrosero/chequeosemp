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

<?php
    //dump($cotizaciones);
?>

<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Cotizaciones <small>Financiero</small></h3>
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
                        <!--ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            <li><a href="{{ url('/admin/crear-orden-servicio') }}"><div class="btn btn-primary">Crear Orden</div></a></li>
                            <li><a href="{{ url('/admin/carga-pacientes') }}"><div class="btn btn-success">Carga de Pacientes</div></a></li>
                        </ul-->
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        <form class="form-horizontal form-label-left input_mask">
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
                                    <th data-priority="1" width="5%"></th>
                                    <th width="5%">ID</th>
                                    <th width="10%">Empresa</th>
                                    <th width="10%">Tipo de Chequeo</th>
                                    <th width="5%">Cantidad Pcts</th>
                                    <th width="10%">Ubicación</th>
                                    <th width="10%">Vendedor</th>
                                    <th width="8%" class="field_date">Fecha de Creación</th>
                                    <th width="8%" class="field_date">Fecha de Inicio</th>
                                    <th width="8%">Cantidad de días</th>
                                    <th width="8%">Total Cotización</th>
                                    <th width="8%">Total Costo Prestaciones</th>
                                    <th width="8%">Total de Costos Generales</th>
                                    <th width="8%">Total de Costos</th>
                                    <th width="8%">Total</th>
                                    <th data-priority="1" width="8%">% Ganancia</th>
                                    <th data-priority="1" width="5%">Estado</th>
                                    <th data-priority="1" width="5%">Accion</th>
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
                                @foreach($cotizaciones as $k => $v)
                                <tr class="tr_{{ $v->idCotizador }}">
                                    <td class="details-control" data-idCotizador="{{ $v->idCotizador }}">
                                        <i class="fa fa-plus-square" aria-hidden="true"></i>
                                    </td>
                                    <td>{{ $v->idCotizador }}</td>
                                    <td class="empresaCotizacion">{{ $v->empresa }}</td>
                                    <td>{{ $v->tipoChequeo }}</td>
                                    <td>{{ $v->cantidadTotalPacientes }}</td>
                                    <td>{{ $v->ubicacion }}</td>
                                    <td>{{ $v->usuarioCreacion }}</td>
                                    <td>{{ $v->fechaCreacion }}</td>
                                    <td>{{ $v->fechaInicio }}</td>
                                    <td>{{ $v->cantidadDias }}</td>
                                    <td>${{ $v->subTotal }}</td>
                                    <td>${{ $v->costoPrestaciones }}</td>
                                    <td>${{ $v->costo }}</td>
                                    <td>${{ $v->totalCostos }}</td>
                                    <td>${{ $v->total }}</td>
                                    <td class="<?php if($v->porcentajeGanancia>25){echo "good_rev";}else{echo "bad_rev";} ?>">{{ $v->porcentajeGanancia }}</td>
                                    <td class="estado_{{ $v->idCotizador }}" estadoCotizacion-rel='{{ $v->estado }}'>
                                        <?php 
                                            foreach($estadosCotizaciones as $key => $value){
                                                if($key == $v->estado){
                                                    echo $value;
                                                }
                                            }
                                        ?>
                                    </td>
                                    <td class="actions-box">
                                        <button type="button" totalCostos-rel='{{ $v->totalCostos }}' cotizacion-rel='{{ $v->idCotizador }}' class="btn btn-secondary btn-cambiar-estado" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-edit"></i> Cambiar Estado</button>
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
                        <!-- Small modal -->
                        <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                        <h4 class="modal-title" id="myModalLabel2">Cambio de Estado</h4>
                                    </div>
                                    <div class="modal-body">
                                        <h4 class="titleModal"></h4>
                                        <div class="form-group" style="min-height: 70px;">
                                            <label class="control-label col-md-12 col-sm-12 col-xs-12" for="estadosCotizacion">Seleccionar Estado</span>
                                            </label>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <input type="hidden" id="idCotizacionModal">
                                                <input type="hidden" id="totalCostos">
                                                <select id="estadosCotizacion" class="form-control col-md-12 col-xs-12">
                                                    <?php 
                                                        foreach($estadosCotizaciones as $key => $value){
                                                            echo "<option value='".$key."'>".$value."</option>";
                                                        }
                                                    ?>                                            
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group" style="min-height: 70px;">
                                            <label class="control-label col-md-12 col-sm-12 col-xs-12" for="motivo">Descripción/Motivo</span>
                                            </label>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <textarea id="motivo" class="form-control col-md-12 col-xs-12" style="resize: none;"></textarea>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                        <button type="button" class="btn btn-primary" onclick="guardarCambiosEstado();" data-dismiss="modal">Guardar Cambios</button>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.15/lodash.min.js"></script>

<script>
    var listado_cotizaciones = <?php echo json_encode($cotizaciones); ?>;
    var url_grupos_paciente = "{{ url('/admin/grupos-pacientes-usuarios/') }}";
    var csrf_js_var = "{{ csrf_token() }}"; 
    function showLoader(){
        $('.lds-ripple').show();
    }

    function hideLoader(){
        $('.lds-ripple').hide();
    }
    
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
            var idCotizador = $(this).attr('data-idCotizador');
            //console.log(idCotizador);
            var item = _.filter(listado_cotizaciones, { 'idCotizador': parseInt(idCotizador) });
            var data = item[0]['detalleCotizacion'];
            //console.log(data);

            //$.get("{{ url('admin/ordenes-servicios-hijos') }}", { idOrdenServicioPadre:idOrdenServicioPadre } , function(data){
                //console.log(data);
                row.child('<div class="subInfo">'+format(data, idCotizador)+'</div>').show();
                tr.addClass('shown');
                tdi.first().removeClass('fa-plus-square');
                tdi.first().addClass('fa-minus');
                $('.subInfo').parent().css("border-bottom","2px solid #2a3f54");
                var table_2 = $('.tabla_cotizacion_'+idCotizador).DataTable({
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
                        "data": "nombreGrupo"
                    },{    
                        "data": "cantidadPacientes" 
                    }/*,{    
                        "data": "idGrupo" 
                    }*/,{
                        "data":"prestaciones",
                        "render": function ( data, type, full, meta ){
                            console.log(full);
                            var elem = '<table width="100%">';
                            $.each(full['prestaciones'], function(k, val){
                                var clase = "good_rev";
                                if(val['costoUnitarioPrestacion'] == 0){
                                    clase = "bad_rev";
                                }
                                elem = elem + '<tr><td width="80%">'+val['descripcion']+'</td><td width="20%" class="'+clase+'" style="text-align: right;     padding: 2px 0px;">$'+val['costoUnitarioPrestacion']+'</td></tr>';
                            });
                            elem = elem + '</table>';
                            return elem;
                        }
                    }],
                    createdRow: function( row, data, dataIndex ) {
                        //$(row).attr('data-rel', data.numeroOrden+'|'+data.codigoEmpresa);
                        $(row).addClass('tr_'+data.idOrdenServicio);
                    },
                    "order": [[1, 'asc']]
                });
                hideLoader();
            //});
        }
    });

    function format(d, id){
        //console.log(d);
        var table_tmp = '<table id="tabla_cotizacion_'+id+'" class="tabla_cotizacion_'+id+' table table-striped table-bordered dt-responsive nowrap" cellpadding="5" cellspacing="0" border="0" width="100%">';
        table_tmp+= '<thead><tr>' +
                        //'<th>Empresa</th>'+
                        '<th width="35%">Nombre Grupo</th>'+
                        '<th width="10%">Cantidad Pacientes</th>'+
                        '<th width="55%">Prestaciones</th>'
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
    $( document ).ready(function() {
        $('body').on('click', 'button.btn-cambiar-estado', function() {
            console.log(0);
            var id = $(this).attr('cotizacion-rel');
            var totalCostos = $(this).attr('totalCostos-rel');
            console.log(id);
            var empresa = $('.tr_'+id).find('.empresaCotizacion').html();
            var estado = $('.estado_'+id).attr('estadoCotizacion-rel');
            $('.titleModal').html(empresa);
            $('#estadosCotizacion').val(estado);            
            $('#idCotizacionModal').val(id);
            $('#totalCostos').val(totalCostos);
            $('#motivo').val('');
        });
        setTimeout(function(){
             $('.field_date').css("width","110px");
        },500);
    });

    function guardarCambiosEstado(){
        var nuevoEstado = $('#estadosCotizacion').val();
        var labelNuevoEstado = $("#estadosCotizacion option:selected" ).text();
        var id = $('#idCotizacionModal').val();
        var totalCostos = $('#totalCostos').val();            
        
        $('.estado_'+id).html(labelNuevoEstado);
        $('.estado_'+id).attr('estadoCotizacion-rel',nuevoEstado);
        var motivo = $('#motivo').val();
        $('#motivo').val('');

        if(totalCostos == "0"){
            var r = confirm("La cotización seleccionada no tiene costos ¿Desea cambiar el estado?");
            if (r == true) {
                $.get("{{ url('admin/actualizar-estado-cotizacion') }}", { idCotizacion: id,estado: nuevoEstado, descripcionMotivo: motivo }, function(data){
                    alert(data.mensaje);
                    //aqui
                    if(nuevoEstado == "A"){
                        var url = '{{ url("/admin/generar-orden-cotizacion/") }}/'+id;
                        console.log(url);
                        //$('.tr_'+id+' .actions-box').append('<a href="'+url+'"><div class="btn btn-info">Generar Orden</div></a>');
                    }
                });
            }
        }else{
            $.get("{{ url('admin/actualizar-estado-cotizacion') }}", { idCotizacion: id,estado: nuevoEstado, descripcionMotivo: motivo }, function(data){
                    alert(data.mensaje);
                //aqui
                if(nuevoEstado == "A"){
                    var url = '{{ url("/admin/generar-orden-cotizacion/") }}/'+id;
                    console.log(url);
                    //$('.tr_'+id+' .actions-box').append('<a href="'+url+'"><div class="btn btn-info">Generar Orden</div></a>');
                }
            });
        }

    }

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
    .good_rev {
        color: #07ba07;
        font-weight: 700;
    }
    .bad_rev {
        color: red;
        font-weight: 700;
    }
</style>


@endsection
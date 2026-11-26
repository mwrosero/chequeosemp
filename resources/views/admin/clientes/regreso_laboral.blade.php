@extends('layouts.adminLayout.admin_design')
@section('content')

<?php
    function timeRound($str){
        if($str < 10){
            return "0".$str;
        }else{
            return $str;
        }
    }
?>

<script>
    var list_pacientes = [];
    var secuencia_pacientes = [];
</script>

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
        @if(isset($infoEncuesta))
        <div class="row">
            <div class="col-md-12">
                <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                @foreach($infoEncuesta as $key=>$value)
                    <tr>
                        <td>
                            <b>
                            @if($value->codigoEncuesta == 1)
                            Encuesta Latinomedical
                            @else
                            Encuesta Municipal
                            @endif
                            </b>
                        </td>
                        <td><b>Fecha Programación: </b><br>{{ $value->fechaProgramacion }}</td>
                        <td><b>Frecuencia: </b><br>{{ $value->nombreFrecuencia }}</td>
                        <td><b>Intervalo: </b><br>{{ $value->intervalo }}</td>
                        <td><b>Fecha última ejecución: </b><br>{{ $value->fechaUltimaEjecucion }}</td>
                        <td><b>Fecha próxima ejecución: </b><br>{{ $value->fechaProximaEjecucion }}</td>
                        <td style="text-align: center;">
                            <div data-rel="{{ $value->secuenciaProgramacion }}" class="btn btn-inactivar btn-danger" data-toggle="modal" data-target="#modalInactivar" style="margin-top: 5px;">Inactivar Programación</div>
                        </td>
                        <td style="text-align: center;">
                            @if($value->codigoEncuesta == 2)
                            <a href="{{ url('/clientes/exportar?tipo=2&fecha='.$value->fechaProgramacion) }}" target="_blank">
                                <div class="btn btn-warning" title="Descargar URL's Municipal"><i class="fa fa-cloud"></i> Descargar</div>
                            </a>
                            @else
                            ---
                            @endif
                        </td>
                    </tr>
                @endforeach
                </table>
            </div>
        </div>
        @endif
        <div class="page-title">
            <div class="title_left">
                <h3>Listado de Empleados</h3>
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
            @if(Session::has('flash_message_error'))
                <div class="alert alert-error alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>{!! session('flash_message_error') !!}</strong>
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
            @if(isset($error))
                No existen datos para el codigoPhantom {{ Session::get('idPhantom') }}
            @else
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Convenio {{ ucwords($listConvenios->tituloReporte) }} ({{ $codigoConvenio }})</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            @if(!empty($listEmpleados))
                            <li>
                                <a href="{{ url('/clientes/exportar?tipo=1') }}" target="_blank">
                                    <div class="btn btn-warning" title="Descargar URL's Latinomedical"><i class="fa fa-cloud"></i> Descargar</div>
                                </a>
                            </li>
                            @endif
                            <li><div class="btn btn-dark" data-toggle="modal" data-target="#modalFechaMunicipio" style="margin-top: 5px;">Programar Encuesta Municipal</div></li>
                            <li><div class="btn btn-primary" data-toggle="modal" data-target="#modalFecha" style="margin-top: 5px;">Programar Encuesta Latinomedical</div></li>
                            <li><a href="{{ url('/clientes/agregar-empleado-regreso-laboral') }}"><div class="btn btn-info">Agregar Empleado</div></a></li>
                            <li><a href="{{ url('/clientes/agregar-empleados-regreso-laboral') }}"><div class="btn btn-success">Agregar Empleados Excel</div></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <!--p class="text-muted font-13 m-b-30">
                            Responsive is an extension for DataTables that resolves that problem by optimising the table's layout for different screen sizes through the dynamic insertion and removal of columns from the table.
                        </p-->
                        <?php
                            function labelNemonic($str){
                                switch ($str) {
                                    case 'I':
                                        return "Ingresado";
                                        break;
                                    case 'E':
                                        return "Enviado";
                                        break;
                                    case 'R':
                                        return "Respondido";
                                        break;
                                    case 'P':
                                        return "Procesado";
                                        break;
                                    default:
                                        return $str;
                                }
                            }
                        ?>
                        <button class="btn btn-primary" id="selectAllFields">Seleccionar Todos</button>
                        <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nª Identificación</th>
                                    <th>Nombres</th>
                                    <th>Fecha Nacimiento</th> 
                                    <th>Teléfono</th> 
                                    <th>Email</th> 
                                    <th>Cargo</th>
                                    <th>Jefe Inmediado</th>
                                    <th>Cargo Jefe Inmediado</th>
                                    <th data-priority="1">Estado</th>
                                    <th>Respondió</th>
                                    <th data-priority="1">Whatsapp</th>
                                    <th data-priority="1">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php /*var_dump($listEmpleados);*/ ?>
                                @foreach ($listEmpleados as $key => $empleado)
                                <script>
                                    list_pacientes[{{ $empleado->secuenciaAfiliado }}] = "{{ $empleado->esWhatsapp == 'N' ? 'false' : 'true' }}";
                                    secuencia_pacientes.push("{{ $empleado->secuenciaAfiliado }}");
                                    //list_pacientes.push("{{ $empleado->secuenciaAfiliado }}|{{ $empleado->esWhatsapp == 'N' ? 'false' : 'true' }}");
                                </script>
                                <tr class="tr_{{ $empleado->secuenciaAfiliado }}">
                                    <td>{{ $key+1 }}</td>
                                    <td>{{ $empleado->numeroIdentificacion }}</td>
                                    <td>{{ $empleado->primerNombre }} {{ $empleado->segundoNombre }} {{ $empleado->primerApellido }} {{ $empleado->segundoApellido }}</td>
                                    <td>{{ $empleado->fechaNacimiento }}</td>
                                    <td>{{ $empleado->telefono }}</td>
                                    <td>
                                        @if (!is_null($empleado->mail))
                                            {{ $empleado->mail }}
                                        @else
                                            Sin Email
                                        @endif
                                    </td>
                                    <td>{{ $empleado->nombreCargoAfiliado }}</td>
                                    <td>{{ $empleado->jefeInmediato }}</td>
                                    <td>{{ $empleado->cargoJefeInmediato }}</td>
                                    <td><?php echo labelNemonic($empleado->estadoEncuesta); ?></td>
                                    <td>{{ $empleado->respondio }}</td>
                                    <td data-priority="1">{{-- $empleado->esWhatsapp == "N" ? 'NO' : 'SI' --}}
                                        <input type="checkbox" class="chk_whatsapp" name="whatsapp[]" value="{{ $empleado->secuenciaAfiliado }}" class="esWhatsapp" {{ $empleado->esWhatsapp == "N" ? '' : 'checked' }}>
                                    </td>
                                    <td data-priority="1">
                                        <a href="{{ url('/clientes/modificar-empleado-regreso-laboral/'.$empleado->secuenciaAfiliado) }}"><div class="btn btn-primary">Modificar</div></a>
                                        <div class="btn btn-danger btn-eliminar" secuenciaAfiliado-rel="{{ $empleado->secuenciaAfiliado }}" numeroIdentificacion-rel="{{ $empleado->numeroIdentificacion }}" nombreAfiliado-rel="{{ $empleado->primerNombre }} {{ $empleado->segundoNombre }} {{ $empleado->primerApellido }} {{ $empleado->segundoApellido }}">Eliminar</div>
                                        <button type="button" data-codigoConvenio="{{ $codigoConvenio }}" data-numeroIdentificacion="{{ $empleado->numeroIdentificacion }}" data-tipoIdentificacion="{{ $empleado->codigoTipoIdentificacion }}" class="btn btn-info btn_pdf_show" data-toggle="modal" data-target=".bs-example-modal-pdf"><i class="fa fa-search"></i> Descargar Resultado</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <form method="post" action="{{ url('/clientes/mantenimiento-whatsapp') }}">
                            @csrf
                            <input type="hidden" name="pacientes" id="pacientes">
                            <button type="submit" class="btn btn-success" id="sendPacientesWhatsapp">Actualizar envío Whatsapp</button>
                        </form>
                        <!--a href="{{ url('/clientes/segmento-regreso-laboral') }}" >
                            <div class="btn btn-info">
                                <i class="fa fa-send"></i> Envío segmentado
                            </div>
                        </a-->
                    </div>
                </div>
            </div>
            @endif
        </div>
        @if(!isset($error))
        <div class="x_content">
            <!-- modals -->
            <!-- Large modal -->
            <div class="modal fade bs-example-modal-lg" id="modalFecha" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                            <h4 class="modal-title" id="myModalLabel2">Programar envío de Encuestas</h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group">
                                    <label class="control-label col-md-12" for="fechaEnvio">Elegir la fecha <span class="required">*</span>
                                    </label>
                                    <div class="col-md-12">
                                        <input type="text" id="fechaEnvio" name="fechaEnvio" required form="formFechaEnvioEncuestas" data-date-format="dd/mm/yyyy" data-auto-close="true" class="form-control col-md-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-12" for="horaEnvio">Elegir la hora <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6">
                                        <select name="horaEnvio" id="horaEnvio" required form="formFechaEnvioEncuestas" class="form-control col-md-12">
                                        <?php for($i=0; $i<24; $i++): ?>
                                            <option value="<?php echo timeRound($i); ?>"><?php echo timeRound($i); ?></option>
                                        <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <select name="minutoEnvio" id="minutoEnvio" required form="formFechaEnvioEncuestas" class="form-control col-md-12">
                                        <?php for($i=0; $i<60; $i++): ?>
                                            <option value="<?php echo timeRound($i); ?>"><?php echo timeRound($i); ?></option>
                                        <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <form id="formFechaEnvioEncuestas" action="{{ url('/clientes/enviar-encuesta') }}" method="get">
                                <button type="submit" class="btn btn-primary">Enviar</button>
                            </form>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade bs-example-modal-lg" id="modalFechaMunicipio" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                            <h4 class="modal-title" id="myModalLabel2">Programar envío de Encuestas Municipal</h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group">
                                    <label class="control-label col-md-12" for="fechaEnvioMunicipio">Elegir la fecha <span class="required">*</span>
                                    </label>
                                    <div class="col-md-12">
                                        <input type="text" id="fechaEnvioMunicipio" name="fechaEnvioMunicipio" required form="formFechaEnvioEncuestasMunicipio" data-date-format="dd/mm/yyyy" data-auto-close="true" class="form-control col-md-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-12" for="horaEnvioMunicipio">Elegir la hora <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6">
                                        <select name="horaEnvioMunicipio" id="horaEnvioMunicipio" required form="formFechaEnvioEncuestasMunicipio" class="form-control col-md-12">
                                        <?php for($i=0; $i<24; $i++): ?>
                                            <option value="<?php echo timeRound($i); ?>"><?php echo timeRound($i); ?></option>
                                        <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <select name="minutoEnvioMunicipio" id="minutoEnvioMunicipio" required form="formFechaEnvioEncuestasMunicipio" class="form-control col-md-12">
                                        <?php for($i=0; $i<60; $i++): ?>
                                            <option value="<?php echo timeRound($i); ?>"><?php echo timeRound($i); ?></option>
                                        <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-12" for="frecuenciaMunicipio">Frecuencia <span class="required">*</span>
                                    </label>
                                    <div class="col-md-12">
                                        <select id="frecuenciaMunicipio" name="frecuenciaMunicipio" class="form-control col-md-12" form="formFechaEnvioEncuestasMunicipio" required>
                                            <option value="" disabled selected>Seleccionar</option>
                                            @foreach($frecuencias as $key => $value)
                                                <option value="{{ $value->codigoFrecuencia }}">{{ $value->nombreFrecuencia }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-12" for="intervaloMunicipio">Elegir el Intervalo <span class="required">*</span>
                                    </label>
                                    <div class="col-md-12">
                                        <input type="number" min="1" onkeypress="return event.charCode >= 48" step="1" id="intervaloMunicipio" name="intervaloMunicipio" required form="formFechaEnvioEncuestasMunicipio" class="form-control col-md-12" value="1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <form id="formFechaEnvioEncuestasMunicipio" action="{{ url('/clientes/programar-encuesta-municipal') }}" method="get">
                                <button type="submit" class="btn btn-primary">Programar Envío</button>
                            </form>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Small modal -->
            <div class="modal fade bs-example-modal-sm modal-delete" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                            <h4 class="modal-title" id="myModalLabel2">Atención</h4>
                        </div>
                        <div class="modal-body">
                            <h4>Está seguro de eliminar al paciente:</h4>
                            <b>Paciente</b>
                            <p class="nombreModal"></p>
                            <b>Nº Identificación</b>
                            <p class="identificacionModal"></p>
                            <input type="hidden" id="secuenciaAfiliado">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" onclick="eliminarPaciente()">Si</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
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

            <div class="modal fade bs-example-modal-sm" id="modalInactivar" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                            <h4 class="modal-title" id="myModalLabel2">Atención</h4>
                        </div>
                        <div class="modal-body">
                            <h4>Está seguro que desea inactivar el envío de Encuestas?</h4>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" onclick="inactivarEnvio()">Si</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- /modals -->
        </div>
        @endif
    </div>
</div>
<!-- /page content -->
<script src="{{ asset('vendors/fastclick/lib/fastclick.js') }}"></script>
<!-- NProgress -->
<script src="{{ asset('vendors/nprogress/nprogress.js') }}"></script>
<!-- iCheck -->
<script src="{{ asset('vendors/iCheck/icheck.min.js') }}"></script>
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

<link href="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
<script src="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>

<style>

</style>

<script type="text/javascript">
    function eliminarPaciente(){
        var secuenciaAfiliado = $('#secuenciaAfiliado').val();
        $.get("{{ url('clientes/eliminar-empleado-regreso-laboral') }}/"+secuenciaAfiliado, function(data){
            if(data && data == "OK"){
                $('.modal-delete').modal('toggle');
                $('.tr_'+secuenciaAfiliado).slideUp();
            }else{
                alert(data);
            }
        });        
    }
    var secuenciaProgramacion;
    $(document).on("click", ".btn-inactivar", function(){
        secuenciaProgramacion = $(this).attr("data-rel");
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
        var codigoConvenio = $(this).attr('data-codigoConvenio');
        var numeroIdentificacion = $(this).attr('data-numeroIdentificacion');
        var tipoIdentificacion = $(this).attr('data-tipoIdentificacion');
        var idPrestacionServicio = $(this).attr('data-idPrestacionServicio');
        //Cargar desde Veris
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
            }else{
                $emptyData = true;
                $('.pdf-content').empty();
                $('.pdf-content').append('<h1>Archivo no encontrado en el Sistema</h1>');
            }
        });
    });
    var selectAll = false;
    $(document).ready(function(){


        setTimeout(function(){
            updateListPacientes();
            $("#datatable-responsive").on('draw.dt', function () {
                markInputs();
            });
        },2500);
        $('body').on('click', 'div.btn-eliminar', function(){
            $('#secuenciaAfiliado').val(($(this).attr("secuenciaAfiliado-rel")));
            $('.identificacionModal').html($(this).attr("numeroIdentificacion-rel"));
            $('.nombreModal').html($(this).attr("nombreAfiliado-rel"));
            $('.modal-delete').modal('toggle');
        });

        var date = new Date();
        var today = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        $('#fechaEnvio').datepicker({
            startDate: today,
            todayHighlight: true,
            autoclose: true
        }).on('changeDate', function(ev){                 
            $('#fechaEnvio').datepicker('hide');
            $("#fechaEnvio").blur(); 
        });

        $('#fechaEnvioMunicipio').datepicker({
            startDate: today,
            todayHighlight: true,
            autoclose: true
        }).on('changeDate', function(ev){                 
            $('#fechaEnvioMunicipio').datepicker('hide');
            $("#fechaEnvioMunicipio").blur(); 
        });
    
        $('#fechaEnvio').datepicker("setValue",today);
        $('#fechaEnvioMunicipio').datepicker("setValue",today);

        $('#selectAllFields').click(function(){
            if(!selectAll){
                selectAll = true;
                $('#selectAllFields').html("Remover selección");
                selectAllFields();
            }else{
                selectAll = false;
                $('#selectAllFields').html("Seleccionar todos");
                unSelectAll();
            }
        });

        $('body').on('change','input[type=checkbox]',function(){
            console.log($(this).val());
            console.log($(this).is(':checked'));
            var index = $(this).val();
            if($(this).is(':checked')) {
                console.log(0);
                list_pacientes[index] = true;
            }else{
                console.log(1);
                list_pacientes[index] = false;
            }
            updateListPacientes();
        })

    });

    function markInputs(){
        //var pacientes = $('#pacientes').val();//.split(",");
        $('input[type=checkbox]').each(function(){
            //console.log($(this).val());
            var index = $(this).val();
            if(list_pacientes[index] == "true"){
                $(this).prop( "checked", 'checked' );
            }else{
                $(this).prop( "checked", false );
            }
        })
        /*
        console.log(pacientes);
        var list = JSON.parse(pacientes);
        $.each(list, function(key, value){
            var id = value.split("|"); 
            console.log(id[0]+": "+id[1]);
            if(id[1] == "true"){
                $('.tr_'+id[0]+' .chk_whatsapp').prop( "checked", 'checked' );
            }else{
                $('.tr_'+id[0]+' .chk_whatsapp').prop( "checked", false );                
            }            
        });
        */
    }

    function selectAllFields(){
        $('.chk_whatsapp').prop('checked','checked');
        $.each(secuencia_pacientes, function(key, value){
            list_pacientes[value] = "true";
        });
        updateListPacientes();
    }
    function unSelectAll(){
        $('.chk_whatsapp').prop('checked',false);
        $.each(secuencia_pacientes, function(key, value){
            list_pacientes[value] = "false";
        });
        updateListPacientes();
    }

    function inactivarEnvio(){
        window.location = "{{ url('/clientes/inactivar-encuesta') }}/"+secuenciaProgramacion;
    }

    function updateListPacientes(){
        /*var arrPacientes = new Array();
        $('input[type=checkbox]').each(function(){
            arrPacientes.push($(this).val() + "|" + $(this).is(":checked"));
        });*/
        var arrPacientes = new Array();
        $.each(secuencia_pacientes, function(key, value){
            //list_pacientes[value] = "true";
            arrPacientes.push(value + "|" + list_pacientes[value]);
        });
        $('#pacientes').val(JSON.stringify(arrPacientes));
    }
</script>

<style type="text/css">
    td.day.old {
        pointer-events: none;
        text-decoration: line-through;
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
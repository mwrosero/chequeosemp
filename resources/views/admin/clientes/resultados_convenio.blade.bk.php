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
                <h3>Resultados <small></small></h3>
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tipo de Prestación</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control">
                                            <option>Elegir</option>
                                            <option>Laboratorio</option>
                                            <option>Espirometría</option>
                                            <option>Audiometría</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Estado del Chequeo</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control">
                                            <option>Elegir</option>
                                            <option>Completado</option>
                                            <option>En Progreso</option>
                                            <option>Suspendido</option>
                                            <option>Por Iniciar</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-xs-12 form-group has-feedback">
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
                        <h2>Listado<small>Pacientes</small></h2>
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
                        <!--table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                            
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>N° Identificación</th>
                                    <th>Edad</th>
                                    <th>Estado atención</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Melyssa M. Goff</td>
                                    <td>1631012057399</td>
                                    <td>50</td>
                                    <td>Completado</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Maya B. Morales</td>
                                    <td>1685082504299</td>
                                    <td>38</td>
                                    <td>En progreso</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Claudia E. Larsen</td>
                                    <td>1674092332699</td>
                                    <td>20</td>
                                    <td>Pendiente</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Hope A. Keith</td>
                                    <td>1695082794999</td>
                                    <td>48</td>
                                    <td>Pendiente</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Noelani A. Castaneda</td>
                                    <td>1670032218299</td>
                                    <td>23</td>
                                    <td>Suspendido</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Reese Cox</td>
                                    <td>1660082357999</td>
                                    <td>51</td>
                                    <td>Pendiente</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Meredith K. Hines</td>
                                    <td>1677101805799</td>
                                    <td>21</td>
                                    <td>Completado</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Armando K. Jackson</td>
                                    <td>1669052460299</td>
                                    <td>29</td>
                                    <td>Completado</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Brendan Kim</td>
                                    <td>1675051013399</td>
                                    <td>19</td>
                                    <td>Por Iniciar</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Eric K. Foreman</td>
                                    <td>1621120958199</td>
                                    <td>40</td>
                                    <td>Pendiente</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Guy F. Johns</td>
                                    <td>1656012781799</td>
                                    <td>61</td>
                                    <td>Por Iniciar</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jemima H. Medina</td>
                                    <td>1658020108099</td>
                                    <td>46</td>
                                    <td>Pendiente</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Fiona G. Roberson</td>
                                    <td>1677083075499</td>
                                    <td>43</td>
                                    <td>Pendiente</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Roth W. Malone</td>
                                    <td>1646051799099</td>
                                    <td>30</td>
                                    <td>Por Iniciar</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-edit"></i> Resultados</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table-->
                        <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>N° Identificación</th>
                                    <th>Edad</th>
                                    <th>Prestaciones a realizar</th>
                                    <th>Estado atención</th>
                                    <th>Observaciones</th>
                                    <th data-priority="1">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detalleOrdenServicio as $key => $detalle)
                                    <tr>
                                        <td>{{ $detalle->paciente }}</td>
                                        <td>{{ $detalle->identificacion }}</td>
                                        <td>{{ $detalle->edad }}</td>
                                        <td>{!! iterate($detalle->descripcion) !!}</td>
                                        <td></td>
                                        <td></td>
                                        @if(isset($detalle->examen))
                                            <td>
                                                <button type="button" data-pdf="{{ $detalle->examen }}" class="btn btn-info btn_pdf_show" data-toggle="modal" data-target=".bs-example-modal-pdf"><i class="fa fa-search"></i> Ver Resultado</button>
                                            </td>

                                        @else
                                            <td>
                                                
                                            </td>
                                        @endif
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
                                        <h4 class="modal-title" id="myModalLabel">Prestaciones</h4>
                                    </div>
                                    <div class="modal-body">
                                        <h4>Paciente: Michael Rosero Peralta.</h4>
                                        <div class="clearfix"></div>
                                        <div class="row">
                                            <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Prestación</th>
                                                        <th>Observación</th>
                                                        <th>Responsable</th>
                                                        <th>Resultado</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>COLUMNA LUMBAR AP Y LAT</td>
                                                        <td><!--a data-toggle="modal" class="btn" href="{{ asset('files/resultados-apoyos-hc-2629934.pdf') }}" data-target="#myModal" onclick="showPdf();">click me</a-->----</td>
                                                        <td>Dr. Gonzalo Fierro</td>
                                                        <td><button type="button" class="btn btn-info" data-toggle="modal" data-target=".bs-example-modal-pdf" onclick="showPdf();"><i class="fa fa-search"></i> Ver</button></td>
                                                    </tr>
                                                    <tr>
                                                        <td>ESPIROMETRIA</td>
                                                        <td>Desviación tremprana en cuarto anillo columna vertebral</td>
                                                        <td>Tec. Paola Becerra</td>
                                                        <td><button type="button" class="btn btn-info" data-toggle="modal" data-target=".bs-example-modal-pdf" onclick="showPdf();"><i class="fa fa-search"></i> Ver</button></td>
                                                    </tr>
                                                    <tr>
                                                        <td>LABORATORIO CLÍNICO</td>
                                                        <td>Anemia aguda</td>
                                                        <td>Lab. Juan Perez Osorio</td>
                                                        <td><button type="button" class="btn btn-info" data-toggle="modal" data-target=".bs-example-modal-pdf" onclick="showPdf();"><i class="fa fa-search"></i> Ver</button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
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
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                        <button type="button" class="btn btn-primary">Save changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /modals -->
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

<script>
    function showPdf(){
        //e.preventDefault();
        //var url = $(this).attr('href');
        //url = "{{ asset('files/resultados-apoyos-hc-2629934.pdf') }}";
        //$(".modal-body").html('<iframe width="100%" height="100%" frameborder="0" scrolling="no" allowtransparency="true" src="'+url+'"></iframe>');
    }
    $(document).on("click", ".btn_pdf_show", function () {
        $('.pdf-content').empty();
        var pdf = $(this).attr('data-pdf');
        $('.pdf-content').append('<iframe width="100%" height="100%" frameborder="0" scrolling="no" allowtransparency="true" src="'+pdf+'"></iframe>');
    });
</script>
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
@endsection
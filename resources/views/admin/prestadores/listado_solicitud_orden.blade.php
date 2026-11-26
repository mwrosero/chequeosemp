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
                <h3>Solicitudes <small>Órdenes de Chequeo</small></h3>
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
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Empresa</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control">
                                            <option>Elegir</option>
                                            <option>Bco. Guayaquil</option>
                                            <option>Toni</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Ciudad</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control">
                                            <option>Elegir</option>
                                            <option>Guayaquil</option>
                                            <option>Quito</option>
                                            <option>Cuenca</option>
                                            <option>Durán</option>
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Fecha hasta</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12 xdisplay_inputx form-group has-feedback">
                                        <input type="text" class="form-control has-feedback-left" id="single_cal2" placeholder="First Name" aria-describedby="inputSuccess2Status2">
                                        <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                        <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Razón Social</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" class="form-control" placeholder="">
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
                        <h2>Solicitudes</h2>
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
                                    <th>Empresa</th>
                                    <th>Cantidad Empleados</th>
                                    <th>Fecha Propuesta</th>
                                    <th>Nombre Contacto</th>
                                    <th>Teléfono Contacto</th>
                                    <th>Ciudad</th>
                                    <th>Dirección</th>
                                    <th>Fecha Solicitud Orden</th>
                                    <th>Detalle</th> 
                                    <th data-priority="1">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Cursus Corp.</td>
                                    <td>58</td>
                                    <td>04/15/19</td>
                                    <td>Alice Lynch</td>
                                    <td>280-1699</td>
                                    <td>Greater Sudbury</td>
                                    <td>P.O. Box 832, 4683 Nisl Rd.</td>
                                    <td>11/30/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Sem LLP</td>
                                    <td>391</td>
                                    <td>11/10/19</td>
                                    <td>Lars Moore</td>
                                    <td>1-476-947-5446</td>
                                    <td>Moorsel</td>
                                    <td>5124 Etiam St.</td>
                                    <td>08/26/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Vel Incorporated</td>
                                    <td>400</td>
                                    <td>05/21/19</td>
                                    <td>Elliott Howell</td>
                                    <td>1-193-543-8895</td>
                                    <td>Sint-Andries</td>
                                    <td>Ap #435-5282 Cras Road</td>
                                    <td>01/13/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Purus LLP</td>
                                    <td>262</td>
                                    <td>01/29/18</td>
                                    <td>Malachi Curtis</td>
                                    <td>854-8335</td>
                                    <td>Baardegem</td>
                                    <td>5961 Mattis Rd.</td>
                                    <td>05/29/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Dui Company</td>
                                    <td>238</td>
                                    <td>11/18/18</td>
                                    <td>Addison Baxter</td>
                                    <td>1-359-274-5528</td>
                                    <td>Rycroft</td>
                                    <td>6774 Curabitur St.</td>
                                    <td>02/17/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Amet Diam Corporation</td>
                                    <td>345</td>
                                    <td>09/03/18</td>
                                    <td>Brock Roberts</td>
                                    <td>1-937-233-7202</td>
                                    <td>Luino</td>
                                    <td>P.O. Box 772, 2593 Ante Avenue</td>
                                    <td>06/14/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Arcu Vestibulum PC</td>
                                    <td>263</td>
                                    <td>02/24/19</td>
                                    <td>Colleen Skinner</td>
                                    <td>135-2107</td>
                                    <td>San Maurizio Canavese</td>
                                    <td>Ap #249-7412 Leo. Av.</td>
                                    <td>01/27/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Feugiat Nec Diam Industries</td>
                                    <td>384</td>
                                    <td>07/02/19</td>
                                    <td>Beverly Riley</td>
                                    <td>1-745-212-0055</td>
                                    <td>Matagami</td>
                                    <td>P.O. Box 773, 7987 Vivamus Av.</td>
                                    <td>12/03/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Imperdiet Corp.</td>
                                    <td>362</td>
                                    <td>08/25/19</td>
                                    <td>Walker Bailey</td>
                                    <td>264-5256</td>
                                    <td>Bad Neuenahr-Ahrweiler</td>
                                    <td>Ap #589-8391 Tristique St.</td>
                                    <td>07/20/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Eu Neque Pellentesque Corp.</td>
                                    <td>102</td>
                                    <td>03/31/18</td>
                                    <td>Marny Willis</td>
                                    <td>583-5452</td>
                                    <td>MalŽves-Sainte-Marie-Wastines</td>
                                    <td>P.O. Box 752, 183 Sed St.</td>
                                    <td>08/03/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Purus Ac PC</td>
                                    <td>172</td>
                                    <td>03/06/18</td>
                                    <td>Emily Fuller</td>
                                    <td>1-238-950-4849</td>
                                    <td>Crawley</td>
                                    <td>259-2485 Sed St.</td>
                                    <td>12/15/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nec Malesuada LLP</td>
                                    <td>76</td>
                                    <td>04/15/18</td>
                                    <td>Winter Wooten</td>
                                    <td>1-428-525-6612</td>
                                    <td>Gaasbeek</td>
                                    <td>706-8834 Gravida St.</td>
                                    <td>10/23/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Sem Limited</td>
                                    <td>115</td>
                                    <td>12/19/17</td>
                                    <td>Elton Patrick</td>
                                    <td>1-123-253-7172</td>
                                    <td>As</td>
                                    <td>4467 Donec Av.</td>
                                    <td>05/16/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nulla LLP</td>
                                    <td>208</td>
                                    <td>03/06/18</td>
                                    <td>Gregory Dunn</td>
                                    <td>1-620-489-0570</td>
                                    <td>Imperatriz</td>
                                    <td>425-3301 Diam Avenue</td>
                                    <td>01/24/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Elementum At Inc.</td>
                                    <td>290</td>
                                    <td>08/19/19</td>
                                    <td>Kiona Brock</td>
                                    <td>1-771-395-0270</td>
                                    <td>Saint-Mard</td>
                                    <td>485-4118 Consectetuer St.</td>
                                    <td>03/27/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Molestie Institute</td>
                                    <td>378</td>
                                    <td>06/13/18</td>
                                    <td>Finn Weiss</td>
                                    <td>745-0739</td>
                                    <td>Värnamo</td>
                                    <td>5261 Aliquam Rd.</td>
                                    <td>06/02/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Auctor Quis Tristique LLP</td>
                                    <td>238</td>
                                    <td>04/18/19</td>
                                    <td>Justine Russell</td>
                                    <td>945-8949</td>
                                    <td>Lakeland County</td>
                                    <td>Ap #794-3498 Egestas Avenue</td>
                                    <td>12/09/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Venenatis Ltd</td>
                                    <td>431</td>
                                    <td>10/25/18</td>
                                    <td>Clarke Cline</td>
                                    <td>1-149-748-2080</td>
                                    <td>Modinagar</td>
                                    <td>484-8409 Amet Ave</td>
                                    <td>10/30/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Ultricies Company</td>
                                    <td>450</td>
                                    <td>06/12/19</td>
                                    <td>Dara Beasley</td>
                                    <td>1-842-715-7095</td>
                                    <td>Meux</td>
                                    <td>1149 Id Rd.</td>
                                    <td>08/17/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Etiam Laoreet Libero Consulting</td>
                                    <td>30</td>
                                    <td>04/28/19</td>
                                    <td>Callum Shelton</td>
                                    <td>829-4350</td>
                                    <td>Heppignies</td>
                                    <td>652-5049 Dignissim Rd.</td>
                                    <td>02/26/19</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Dui Foundation</td>
                                    <td>122</td>
                                    <td>06/13/18</td>
                                    <td>Lee Barton</td>
                                    <td>382-6798</td>
                                    <td>Merrickville-Wolford</td>
                                    <td>112-1560 Urna St.</td>
                                    <td>11/01/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Orci Lobortis Industries</td>
                                    <td>155</td>
                                    <td>03/16/18</td>
                                    <td>Clementine Potts</td>
                                    <td>1-615-660-1594</td>
                                    <td>Bornival</td>
                                    <td>Ap #332-7792 Eu Rd.</td>
                                    <td>03/11/18</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-list-alt"></i> Ver</button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ url('/prestadores/solicitud_orden/2521') }}" class="btn btn-sm btn-primary" type="button"><i class="fa fa-reply"></i> Responder</a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
                            <h4 class="modal-title" id="myModalLabel">Modal title</h4>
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
            <!-- /modals -->
        </div>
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

@endsection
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
                <h3>Clientes <small>Registro de Clientes</small></h3>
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tipo de Cliente</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control">
                                            <option>Elegir</option>
                                            <option>Natural</option>
                                            <option>Jurídico</option>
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Razón Social</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" class="form-control" placeholder="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">N° Identificación</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" class="form-control" placeholder="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Nombres</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" class="form-control" placeholder="">
                                    </div>
                                </div>
                            </div>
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
                                    <th>Tipo de Persona</th>
                                    <th>N° Identificación</th>
                                    <th>Nombres</th>
                                    <th>Razón Social</th>
                                    <th>E-mail</th>
                                    <th>Teléfono</th>
                                    <th>Provincia</th>
                                    <th>Ciudad</th>
                                    <th>Dirección</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Natural</td>
                                    <td>0925654845001</td>
                                    <td>Juan González Rivera</td>
                                    <td>Bco. Guayaquil</td>
                                    <td>bco.gye@datatables.net</td>
                                    <td>098823561</td>
                                    <td>Guayas</td>
                                    <td>Guayaquil</td>
                                    <td>Avenida 9 de Octubre</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>49869870-0</td>
                                    <td>Alexander C. Steele</td>
                                    <td>At Lacus Institute</td>
                                    <td>nec@vulputateposuere.co.uk</td>
                                    <td>1-335-861-4178</td>
                                    <td>New South Wales</td>
                                    <td>Queanbeyan</td>
                                    <td>Ap #107-3205 Eros. Rd.</td>
                                </tr>
                                <tr>
                                    <td>Jurídica</td>
                                    <td>44360018-3</td>
                                    <td>Brooke J. Edwards</td>
                                    <td>Sem Consequat Nec LLC</td>
                                    <td>et@Aeneaneget.org</td>
                                    <td>1-354-840-8328</td>
                                    <td>AB</td>
                                    <td>Tumba</td>
                                    <td>Ap #510-2623 Sapien St.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>26949987-7</td>
                                    <td>Priscilla Brock</td>
                                    <td>Aliquam Rutrum Lorem Associates</td>
                                    <td>tincidunt@mollis.com</td>
                                    <td>1-965-243-9723</td>
                                    <td>Lombardia</td>
                                    <td>Borno</td>
                                    <td>804-4452 Arcu. St.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>48673901-0</td>
                                    <td>Abbot X. Whitley</td>
                                    <td>Justo Sit Amet Company</td>
                                    <td>sociis.natoque.penatibus@Vivamusmolestie.com</td>
                                    <td>1-401-903-2851</td>
                                    <td>North Island</td>
                                    <td>Matamata</td>
                                    <td>3655 In Avenue</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>12516836-1</td>
                                    <td>Price Heath</td>
                                    <td>Nec PC</td>
                                    <td>nunc.sed.pede@dolorvitaedolor.com</td>
                                    <td>1-431-684-8933</td>
                                    <td>North Island</td>
                                    <td>Hamilton</td>
                                    <td>801-4605 At Rd.</td>
                                </tr>
                                <tr>
                                    <td>Jurídica</td>
                                    <td>43678349-3</td>
                                    <td>Justine Y. Bender</td>
                                    <td>Vitae Aliquet Nec LLC</td>
                                    <td>Cras.dolor.dolor@mifelisadipiscing.edu</td>
                                    <td>1-749-859-2310</td>
                                    <td>Ov</td>
                                    <td>Enschede</td>
                                    <td>Ap #776-6543 Arcu. Avenue</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>26162368-4</td>
                                    <td>Celeste G. Baird</td>
                                    <td>Neque Et Nunc Incorporated</td>
                                    <td>mollis.dui@temporloremeget.co.uk</td>
                                    <td>1-246-782-6269</td>
                                    <td>Arkansas</td>
                                    <td>Fayetteville</td>
                                    <td>655-1875 Cursus St.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>15035966-K</td>
                                    <td>Kim D. Maynard</td>
                                    <td>Vitae Odio Associates</td>
                                    <td>Phasellus@metusAenean.edu</td>
                                    <td>1-889-973-9875</td>
                                    <td>AB</td>
                                    <td>Täby</td>
                                    <td>Ap #249-1179 Magna Ave</td>
                                </tr>
                                <tr>
                                    <td>Jurídica</td>
                                    <td>45909684-1</td>
                                    <td>Ulla G. Crawford</td>
                                    <td>Semper Incorporated</td>
                                    <td>orci.Ut@sapiengravida.edu</td>
                                    <td>1-842-810-8122</td>
                                    <td>San José</td>
                                    <td>San Juan de Dios</td>
                                    <td>P.O. Box 400, 1595 Neque. Avenue</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>20756248-3</td>
                                    <td>Tyler H. Perkins</td>
                                    <td>Dui Corporation</td>
                                    <td>enim.non@Proineget.ca</td>
                                    <td>1-835-883-9617</td>
                                    <td>Zl</td>
                                    <td>Flushing</td>
                                    <td>Ap #783-9039 Auctor Av.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>38951412-8</td>
                                    <td>Ori Chan</td>
                                    <td>Egestas LLP</td>
                                    <td>turpis.egestas.Fusce@elit.net</td>
                                    <td>1-510-874-9948</td>
                                    <td>Luik</td>
                                    <td>NeuprŽ</td>
                                    <td>Ap #369-6712 Varius Avenue</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>31175668-0</td>
                                    <td>Chandler C. Maxwell</td>
                                    <td>Urna LLC</td>
                                    <td>risus.at.fringilla@loremDonecelementum.co.uk</td>
                                    <td>1-633-729-7035</td>
                                    <td>VII</td>
                                    <td>Coelemu</td>
                                    <td>Ap #296-1295 Pulvinar Avenue</td>
                                </tr>
                                <tr>
                                    <td>Jurídica</td>
                                    <td>36472218-4</td>
                                    <td>Quinlan H. Lindsey</td>
                                    <td>Ac PC</td>
                                    <td>congue.a@quam.net</td>
                                    <td>1-739-545-6969</td>
                                    <td>MD</td>
                                    <td>Rockville</td>
                                    <td>Ap #170-4411 Phasellus Ave</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>50504579-3</td>
                                    <td>Aladdin Booth</td>
                                    <td>Sed Hendrerit A PC</td>
                                    <td>tincidunt.tempus.risus@Nulla.net</td>
                                    <td>1-804-919-2427</td>
                                    <td>Kogi</td>
                                    <td>Okene</td>
                                    <td>7181 Nibh. Rd.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>22299906-5</td>
                                    <td>Unity Y. York</td>
                                    <td>Ut Associates</td>
                                    <td>metus.eu.erat@Fuscemi.co.uk</td>
                                    <td>1-567-771-4009</td>
                                    <td>BE</td>
                                    <td>Berlin</td>
                                    <td>Ap #265-8210 Malesuada St.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>42881620-K</td>
                                    <td>Eliana W. Moon</td>
                                    <td>Iaculis Company</td>
                                    <td>amet@sedsem.edu</td>
                                    <td>1-170-867-1948</td>
                                    <td>Andhra Pradesh</td>
                                    <td>Proddatur</td>
                                    <td>427-1723 Ultrices St.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>30700510-7</td>
                                    <td>Eugenia C. Mack</td>
                                    <td>Velit Justo Nec Inc.</td>
                                    <td>penatibus.et.magnis@vitaesemperegestas.co.uk</td>
                                    <td>1-352-933-1178</td>
                                    <td>LX</td>
                                    <td>Vance</td>
                                    <td>4048 Aenean Rd.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>31745401-5</td>
                                    <td>Mufutau J. Carson</td>
                                    <td>Ut Nulla Cras LLP</td>
                                    <td>risus.Duis@tristique.org</td>
                                    <td>1-956-644-5234</td>
                                    <td>BB</td>
                                    <td>Panketal</td>
                                    <td>984-8863 Vehicula St.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>41860527-8</td>
                                    <td>Wanda J. Salas</td>
                                    <td>Purus Mauris A Incorporated</td>
                                    <td>interdum.libero.dui@risus.net</td>
                                    <td>1-313-416-5758</td>
                                    <td>Podkarpackie</td>
                                    <td>Stalowa Wola</td>
                                    <td>1841 Elit Ave</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>19496830-2</td>
                                    <td>Wesley Bowers</td>
                                    <td>Sociis Natoque Incorporated</td>
                                    <td>neque.Nullam.nisl@sitametnulla.ca</td>
                                    <td>1-767-439-6911</td>
                                    <td>Van</td>
                                    <td>Çaldıran</td>
                                    <td>Ap #170-5579 Luctus Ave</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>42753813-3</td>
                                    <td>Brent N. Spence</td>
                                    <td>Aliquet Institute</td>
                                    <td>est@Nulla.co.uk</td>
                                    <td>1-931-336-8105</td>
                                    <td>Andalucía</td>
                                    <td>Cádiz</td>
                                    <td>1421 Lorem St.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>24821675-1</td>
                                    <td>Ralph H. Shaw</td>
                                    <td>Cras Vulputate Corporation</td>
                                    <td>Suspendisse.sed.dolor@euarcuMorbi.com</td>
                                    <td>1-673-153-3487</td>
                                    <td>Campania</td>
                                    <td>Napoli</td>
                                    <td>7198 Lobortis. St.</td>
                                </tr>
                                <tr>
                                    <td>Natural</td>
                                    <td>21283968-K</td>
                                    <td>Tasha Y. Coffey</td>
                                    <td>Ut Odio Associates</td>
                                    <td>dapibus.gravida.Aliquam@Craseget.com</td>
                                    <td>1-491-536-4237</td>
                                    <td>KN</td>
                                    <td>Kano</td>
                                    <td>Ap #950-8698 Nisi Street</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /page content -->
<!-- jQuery -->
<script src="{{ asset('vendors/jquery/dist/jquery.min.js') }}"></script>
<!-- Bootstrap -->
<script src="{{ asset('vendors/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<!-- FastClick -->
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
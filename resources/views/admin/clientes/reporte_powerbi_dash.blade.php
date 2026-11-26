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
                <h3>Reporte PowerBI - {{ $nombreReporte }}</h3>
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
                        <h2>Dashboard</h2>
                        <div class="col-md-6 col-sm-6 col-xs-12 form-group has-feedback">
                            <div class="form-group">
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" name="nameDashboard" id="nameDashboard">
                                        @foreach ($opTabs as $key => $value)
                                            <?php $_tab = explode("-", $value); ?>
                                            <option value="{{ $_tab[1] }}">{{ $_tab[0] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!--ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            <li><a href="{{ url('/admin/agregar-credencial-powerbi') }}"><div class="btn btn-primary">Agregar Credencial</div></a></li>
                        </ul-->
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                    <!--
                        <div class="noOverflow"><h8>Select mode to embed your report in:</h8></div>
                        <div id="modeSelector">
                            <label class="radioContainer">
                                <div onclick="OpenViewMode();"><input type="radio" name="embedMode" value="view" checked="checked"> View mode </input>
                                <span class="checkmark"></span></div>
                            </label>
                            <div class="modeTooltip view">
                                <img class="infoImg" src="images\info.svg"/>
                                <span class="tooltipText">User can view and interact with the report</span>
                            </div>
                            <label class="radioContainer">
                                <div onclick="OpenEditMode();"><input type="radio" name="embedMode" value="edit"> Edit mode </input>
                                <span class="checkmark"></span></div>
                            </label>
                            <div class="modeTooltip edit">
                                <img class="infoImg" src="images\info.svg"/>
                                <span class="tooltipText edit">User can edit and save the report</span>
                            </div>
                        </div>

                        <h8>Select token type:</h8>

                        <div id="typeSelector">
                            <label class="radioContainer">
                                <div onclick="OnTokenTypeRadioClicked(1);"><input type="radio" name="tokenType" value="1" checked="checked"> Embed token </input>
                                <span class="checkmark"></span></div>
                            </label>
                            <label class="radioContainer">
                                <div onclick="OnTokenTypeRadioClicked(0);"><input type="radio" name="tokenType" value="0"> AAD token </input>
                                <span class="checkmark"></span></div>
                            </label>
                        </div>

                        <div class="noOverflow"><h8>Fill in the fields below to get the code to embed your report</h8></div>
                        <div class="spacer"></div>
                        <div id="embedModeInput">
                            <div class="inputLine">
                                <div class="inputLineTitle">Embed Token</div>
                                <input type="text" id="txtAccessToken" onchange="UpdateSession(this, SessionKeys.AccessToken);" />
                            </div>
                            <div class="inputLine">
                                <div class="inputLineTitle">Embed URL</div>
                                <input type="text" id="txtReportEmbed" onchange="UpdateSession(this, SessionKeys.EmbedUrl);" value="https://embedded.powerbi.com/ReportEmbed"/>
                            </div>
                            <div class="inputLine">
                                <div class="inputLineTitle">Report ID</div>
                                <input type="text" id="txtEmbedReportId" onchange="UpdateSession(this, SessionKeys.EmbedId);"/>
                            </div>
                        </div>
                    </div>-->
                    <div id="dashboardContainer" style="height: 800px;"></div>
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


<script src="{{ asset('demo/node_modules/es6-promise/dist/es6-promise.js') }}"></script>
<script src="{{ asset('demo/node_modules/powerbi-client/dist/powerbi.js') }}"></script>
<script src="{{ asset('demo/node_modules/powerbi-report-authoring/dist/powerbi-report-authoring.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/codesamples.js') }}"></script>

<script src="{{ asset('js/powerbi/scripts/aisdk.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/index.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/utils.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/assert.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/logger.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/guid.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/session_utils.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/telemetry.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/function_mapping.js') }}"></script>

<script src="{{ asset('js/powerbi/scripts/report.js') }}"></script>

<script src="{{ asset('js/powerbi/scripts/step_samples.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/step_embed.js') }}"></script>
<script src="{{ asset('js/powerbi/scripts/step_interact.js') }}"></script>

<script src="{{ asset('js/powerbi/live_showcases/custom_layout/showcase_custom_layout.js') }}"></script>
<script src="{{ asset('js/powerbi/live_showcases/bookmarks/showcase_bookmarks.js') }}"></script>
<script src="{{ asset('js/powerbi/live_showcases/themes/showcase_themes.js') }}"></script>
<script src="{{ asset('js/powerbi/live_showcases/insight_to_action/showcase_insight_to_action.js') }}"></script>
<script src="{{ asset('js/powerbi/live_showcases/quick_visual_creator/showcase_quick_visual_creator.js') }}"></script>

<script type="text/javascript">
    var report;
    var str_tab = "{{ $tabs }}";
    var tabs = str_tab.split(',');
    var basicFilter;

    console.log("{{ $rucEmpresa }}");
    var rucEmpresas = "{{ $rucEmpresa }}";

    window.onload = function () {
        var models = window['powerbi-client'].models;

        //const basicFilter: pbi.models.IBasicFilter = {
        basicFilter = {};
        basicFilter2 = {};
        basicFilter3 = {};
        basicFilter4 = {};

        @if(!$esSuperAdmin)
        basicFilter = {
            $schema: "http://powerbi.com/product/schema#basic",
            target: {
              table: "PersonalXEntidad",
              column: "RUC_ENTIDAD"
            },
            operator: "In",
            values: rucEmpresas.split(","),//1792040531001
            filterType: 1 // pbi.models.FilterType.BasicFilter
        }

        basicFilter2 = {
            $schema: "http://powerbi.com/product/schema#basic",
            target: {
              table: "Convenio",
              column: "NIVEL1"
            },
            operator: "In",
            values: ["ASEGURADORAS"],
            filterType: 1
        };

        basicFilter3 = {
            $schema: "http://powerbi.com/product/schema#basic",
            target: {
              table: "Convenio",
              column: "NIVEL2"
            },
            operator: "In",
            values: ["{{ $nombreEmpresa }}","OTRAS ASEGURADORAS"],//1792040531001
            filterType: 1 // pbi.models.FilterType.BasicFilter
        };

        basicFilter4 = {
            $schema: "http://powerbi.com/product/schema#basic",
            target: {
              table: "Convenio",
              column: "NIVEL3"
            },
            logicalOperator: "Or",
            conditions: [
                {
                  operator: "Contains",
                  value: "{{ $nombreEmpresa }}"
                }
            ],
            filterType: models.FilterType.AdvancedFilter
            /*operator: "In",
            values: ["{{ $nombreEmpresa }}"],
            filterType: 1*/
        };
        @endif

        console.log(tabs[0]);
        var embedConfiguration = {
            type: 'report',
            id:"{{ $reportId }}",
            accessToken: "{{ $embedToken }}",
            embedUrl: "{{ $embedUrl }}",
            pageName: tabs[0],
            permissions: models.Permissions.All,
            tokenType: models.TokenType.Embed,
            viewMode:models.ViewMode.View,
            settings:{
                filterPaneEnabled: false,
                navContentPaneEnabled: false
            },
            @if(!$esSuperAdmin)
            filters: [basicFilter]
            @endif
        };

        //RUC_ENTIDAD
        //PersonalXEntidad
        /*
        1792040531001
        0990000670001
        */

        //Page changed to "ReportSection7961a9f024c707182e34" - "Ausentismo"

        var $reportContainer = $('#dashboardContainer');
        report = powerbi.embed($reportContainer.get(0), embedConfiguration);

        /*report.setPage(tabs[0])
        .then(function (result) {
            console.log(result);
        })
        .catch(function (errors) {
            console.log(errors);
        });*/


        report.on("pageChanged", function (event) {
            console.log("Event - pageChanged:");
            var page = event.detail.newPage;
            console.log("Page changed to \"" + page.name + "\" - \"" + page.displayName + "\"");
        });

        @if(!$esSuperAdmin && $esAseguradora)
        report.on('loaded', event => {
            report.getFilters()
            .then(filters => {
                filters.push(basicFilter2);
                filters.push(basicFilter3);
                filters.push(basicFilter4);
                return report.setFilters(filters);
            })
        });
        @else
        console.log("NO ADMIN - NO ASEGURADORA");
        @endif

    }

    $(document).ready(function(){
        $("#nameDashboard").change(function(){
            report.setPage($(this).val()).then(function (result) {
                console.log(result);
            }).catch(function (errors) {
                console.log(errors);
            });
        });
    });    
</script>

@endsection
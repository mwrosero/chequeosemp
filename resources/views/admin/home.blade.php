@extends('layouts.adminLayout.admin_design')
@section('content')

<!-- page content -->
<div class="right_col" role="main">
 <!-- top tiles -->
     <div class="row tile_count">
        <?php if(Session::get('user')->idEmpresa == "1"): ?>
        <div class="col-md-3 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top"><i class="fa fa-users"></i> Total Clientes</span>
            <div class="count" id="totalClientes"></div>
        </div>
        <div class="col-md-3 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top"><i class="fa fa-hospital-o"></i> Total Prestadores</span>
            <div class="count" id="totalPrestadores"></div>
        </div>
        <?php endif; ?>
        <div class="col-md-3 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top"><i class="fa fa-user"></i> Usuarios por Empresa</span>
            <div class="count" id="totalUsuarios"></div>
        </div>
        <div class="col-md-3 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top"><i class="fa fa-plus-square"></i> Pacientes por Empresa</span>
            <div class="count" id="totalPacientes"></div>
        </div>
    </div>
<!-- /top tiles -->
<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="x_panel tile fixed_height_320 overflow_hidden">
            <div class="x_title">
                <h2>Órdenes de Servicio por Estado</h2>
                <!--ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Settings 1</a>
                            </li>
                            <li><a href="#">Settings 2</a>
                            </li>
                        </ul>
                    </li>
                    <li><a class="close-link"><i class="fa fa-close"></i></a>
                    </li>
                </ul-->
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="" style="width:100%">
                    <tr>
                        <th style="width:37%;">
                            <p>Órdenes</p>
                        </th>
                        <th>
                            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                                <p class="">Estado</p>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                                <p class="">Cantidad</p>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <td>
                            <canvas id="canvasEstados" class="canvasDoughnut2" height="140" width="140" style="margin: 15px 10px 10px 0"></canvas>
                        </td>
                    <td>
                        <table class="tile_info">
                        </table>
                    </td>
                </tr>
            </table>
        </div>
      </div>
    </div>
    <div class="col-md-8 col-sm-8 col-xs-12">
        <div class="x_panel tile overflow_hidden">
            <div class="x_title">
                <h2>Listado de Órdenes de Servicio en Proceso</h2>
                <!--ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Settings 1</a>
                            </li>
                            <li><a href="#">Settings 2</a>
                            </li>
                        </ul>
                    </li>
                    <li><a class="close-link"><i class="fa fa-close"></i></a>
                    </li>
                </ul-->
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
              <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <table id="datatable-responsive-home" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                      <tr>
                          <th>Orden</th> 
                          <th>Prestador</th> 
                          <th>Empresa</th>
                          <th data-priority="1">Acción</th> 
                      </tr>
                    </thead>
                    <tbody class="info_ordenes_tbody">
                      <!--tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td>
                              <div class="btn btn-primary">Ver</div>
                          </td>
                      </tr-->
                    </tbody>
                  </table>
                </div>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <table class="grafico_estado_atencion" style="width:100%;visibility: hidden;">
                    <tr>
                        <th style="width:37%;">
                            <p>Órdenes</p>
                        </th>
                        <th>
                            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                                <p class="">Estado</p>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                                <p class="">Cantidad</p>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <td>
                            <canvas id="canvasEstadosInd" class="canvasDoughnut2" height="140" width="140" style="margin: 15px 10px 10px 0"></canvas>
                        </td>
                    <td>
                        <table class="tile_info tile_info_2">
                        </table>
                    </td>
                </tr>
            </table>
                </div>
                <hr>
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="dashboard_graph">
                            <div class="row x_title">
                                <div class="col-md-6 col-sm-12 col-xs-12">
                                    <h3>Reporte <small>Comparación - Evolutiva</small></h3>
                                </div>
                                <div class="col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                      <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ini">Inicio <span class="required">*</span>
                                      </label>
                                      <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="date" id="ini" class="fecha_rango">
                                      </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12 col-xs-12">
                                    <!--div id="reportrange" class="pull-right" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc">
                                        <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                        <span>December 30, 2014 - January 28, 2015</span> <b class="caret"></b>
                                    </div-->
                                    <div class="form-group">
                                      <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fin">Fin <span class="required">*</span>
                                      </label>
                                      <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="date" id="fin" class="fecha_rango">
                                      </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <div id="chart_plot_01_evo" class="demo-placeholder"></div>
                            </div>
                            <div class="col-md-3 col-sm-3 col-xs-12 bg-white">
                                <div class="x_title">
                                    <h2>Indicadores</h2>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <div>
                                        <p>Planificación</p>
                                        <div class="">
                                            <div class="progress progress_sm" style="width: 100%;">
                                                <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <p>Atendidas</p>
                                        <div class="">
                                            <div class="progress progress_sm" style="width: 100%;">
                                                <div class="progress-bar bg-blue" role="progressbar" data-transitiongoal="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
        </div>
    </div>
</div>
<!--div class="col-md-4 col-sm-4 col-xs-12">
    
     <div class="x_panel tile fixed_height_320">
        <div class="x_title">
           <h2>App Versions</h2>
           <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
              </li>
              <li class="dropdown">
                 <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                 <ul class="dropdown-menu" role="menu">
                    <li><a href="#">Settings 1</a>
                    </li>
                    <li><a href="#">Settings 2</a>
                    </li>
                </ul>
            </li>
            <li><a class="close-link"><i class="fa fa-close"></i></a>
            </li>
        </ul>
        <div class="clearfix"></div>
    </div>
    <div class="x_content">
       <h4>App Usage across versions</h4>
       <div class="widget_summary">
          <div class="w_left w_25">
             <span>0.1.5.2</span>
         </div>
         <div class="w_center w_55">
             <div class="progress">
                <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 66%;">
                   <span class="sr-only">60% Complete</span>
               </div>
           </div>
       </div>
       <div class="w_right w_20">
         <span>123k</span>
     </div>
     <div class="clearfix"></div>
 </div>
 <div class="widget_summary">
  <div class="w_left w_25">
     <span>0.1.5.3</span>
 </div>
 <div class="w_center w_55">
     <div class="progress">
        <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 45%;">
           <span class="sr-only">60% Complete</span>
       </div>
   </div>
</div>
<div class="w_right w_20">
 <span>53k</span>
</div>
<div class="clearfix"></div>
</div>
<div class="widget_summary">
  <div class="w_left w_25">
     <span>0.1.5.4</span>
 </div>
 <div class="w_center w_55">
     <div class="progress">
        <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 25%;">
           <span class="sr-only">60% Complete</span>
       </div>
   </div>
</div>
<div class="w_right w_20">
 <span>23k</span>
</div>
<div class="clearfix"></div>
</div>
<div class="widget_summary">
  <div class="w_left w_25">
     <span>0.1.5.5</span>
 </div>
 <div class="w_center w_55">
     <div class="progress">
        <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 5%;">
           <span class="sr-only">60% Complete</span>
       </div>
   </div>
</div>
<div class="w_right w_20">
 <span>3k</span>
</div>
<div class="clearfix"></div>
</div>
<div class="widget_summary">
  <div class="w_left w_25">
     <span>0.1.5.6</span>
 </div>
 <div class="w_center w_55">
     <div class="progress">
        <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 2%;">
           <span class="sr-only">60% Complete</span>
       </div>
   </div>
</div>
<div class="w_right w_20">
 <span>1k</span>
</div>
<div class="clearfix"></div>
</div>
</div>
</div>

</div-->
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

<style>
    .fa-square:before {
        content: "\f0c8";
        color: transparent;
    }
</style>
<script>
    var today = new Date();
    var defaultDate = today.toISOString().substr(0, 10);
    $('#ini').val(defaultDate);
    $('#fin').val(defaultDate);

    $.get("{{ url('admin/total-clientes-prestadores') }}", { tipoEmpresa:"C" } , function(data){
        console.log('total-clientes-prestadores C');
        console.log(data);
        $('#totalClientes').html(data);
    });

    $.get("{{ url('admin/total-clientes-prestadores') }}", { tipoEmpresa:"P" } , function(data){
        console.log('total-clientes-prestadores P');
        $('#totalPrestadores').html(data);
    });

    $.get("{{ url('admin/usuarios-por-empresa') }}", function(data){
        console.log('usuarios-por-empresa');
        console.log(data);
        $('#totalUsuarios').html(data);
    });

    $.get("{{ url('admin/pacientes-por-empresa') }}", function(data){
        console.log('pacientes-por-empresa');
        console.log(data);
        $('#totalPacientes').html(data);
    });

    $.get("{{ url('admin/obtener-ordenes-servicios-reporte') }}", function(data){
        $.each(data, function(key, value){
          if(value.idEstadoServicio){// == 3
            var idOrden = value.idOrdenServicio;//3134;
            $('.info_ordenes_tbody').append('<tr><td>'+value.idOrdenServicio+'</td><td>'+value.empresaProveedor+'</td><td>'+value.empresa+'</td><td><div class="btn btn-primary" onclick="cargarInfoPorOrdenServicio('+idOrden+')">Ver</div></td></tr>');
          }
        });
        var mytable = $('#datatable-responsive-home').DataTable({
            "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "sDom": 'lfrtip'
        });

    });

    var listado = [];
    var backgroundColor = ["#BDC3C7", "#9B59B6", "#E74C3C", "#26B99A", "#3498DB"];
    var hoverBackgroundColor = ["#CFD4D8", "#B370CF", "#E95E4F", "#36CAAB", "#49A9EA"];
    $.get("{{ url('admin/ordenes-servicio-estado') }}", function(data){
        console.log('ordenes-servicio-estado');
        console.log(data);
        listado = data;
        var labels = [];
        var data = [];
        
        $.each(listado, function(key,value){
            labels.push(value.nombreEstado);
            data.push(value.cantidad);
            $('.tile_info').append('<tr><td><p><i class="fa fa-square" style="background: '+backgroundColor[key]+'"></i>'+value.nombreEstado+' </p></td><td>'+value.cantidad+'</td></tr>')
        });
        var a = {
            type: "doughnut",
            tooltipFillColor: "rgba(51, 51, 51, 0.55)",
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColor,
                    hoverBackgroundColor: hoverBackgroundColor
                }]
            },
            options: {
                legend: !1,
                responsive: !1
            }
        };
        $("#canvasEstados").each(function() {
            var b = $(this);
            new Chart(b, a)
        })
    });

    function cargarInfoPorOrdenServicio(id){
      $("#canvasEstadosInd").empty();
      var listado_2 = [];
      //var backgroundColor = ["#BDC3C7", "#9B59B6", "#E74C3C", "#26B99A", "#3498DB"];
      //var hoverBackgroundColor = ["#CFD4D8", "#B370CF", "#E95E4F", "#36CAAB", "#49A9EA"];
      $.get("{{ url('admin/ordenes-servicio-estado-atencion') }}", { idOrden:id } , function(data){
          console.log('ordenes-servicio-estado-atencion');
          console.log(data);
          listado_2 = data;
          var labels = [];
          var data = [];
          $('.tile_info_2').empty();
          var contador = 0;
          $.each(listado_2, function(key,value){
            contador++;
            console.log(value.nombreEstado);
            console.log(value.cantidad);
              labels.push(value.nombreEstado);
              data.push(value.cantidad);
              $('.tile_info_2').append('<tr><td><p><i class="fa fa-square" style="background: '+backgroundColor[key]+'"></i>'+value.nombreEstado+' </p></td><td>'+value.cantidad+'</td></tr>')
          });
          var a = {
              type: "doughnut",
              tooltipFillColor: "rgba(51, 51, 51, 0.55)",
              data: {
                  labels: labels,
                  datasets: [{
                      data: data,
                      backgroundColor: backgroundColor,
                      hoverBackgroundColor: hoverBackgroundColor
                  }]
              },
              options: {
                  legend: !1,
                  responsive: !1
              }
          };
          $("#canvasEstadosInd").each(function() {
              var b = $(this);
              new Chart(b, a)
          });
          if(contador>0){
            $('.grafico_estado_atencion').css("visibility", "visible");
          }else{
            $('.grafico_estado_atencion').css("visibility", "hidden");
          }
      });
      cargarInfoEvolucion(id);
    }

var list_fechas;
    function cargarInfoEvolucion(id){
      var ini = $('#ini').val();
      var fin = $('#fin').val();
      $.get("{{ url('admin/ordenes-servicio-evolucion') }}", { idOrden:id, ini:ini, fin:fin } , function(data){
        console.log(data);
        list_fechas = data;
        var label_fechas = JSON.parse(JSON.stringify(list_fechas.labels));
        var planificacion = JSON.parse(JSON.stringify(list_fechas.datasets[0])).data;
        var atenciones = JSON.parse(JSON.stringify(list_fechas.datasets[1])).data;

        /*if (!planificacion){
          alert("No hay datos para mostrar en el Evolutivo");
          return;
        }*/


        var arr_data1 = [];
        $.each(planificacion, function(key, value){
          fecha_valor = label_fechas[key].split('/');
          arr_data1.push( [gd(fecha_valor[0], fecha_valor[1], fecha_valor[2]), value]);
        });

        var arr_data2 = [];
        $.each(atenciones, function(key, value){
          fecha_valor = label_fechas[key].split('/');
          arr_data2.push( [gd(fecha_valor[0], fecha_valor[1], fecha_valor[2]), value]);
        });
        console.log(arr_data1);
        console.log(arr_data2);
        var chart_plot_01_settings = {
          series: {
            lines: {
              show: false,
              fill: true
            },
            splines: {
              show: true,
              tension: 0.4,
              lineWidth: 1,
              fill: 0.4
            },
            points: {
              radius: 0,
              show: true
            },
            shadowSize: 2
          },
          grid: {
            verticalLines: true,
            hoverable: true,
            clickable: true,
            tickColor: "#d5d5d5",
            borderWidth: 1,
            color: '#fff'
          },
          colors: ["rgba(255, 158, 22, 0.38)", "rgba(52, 152, 219, 0.38)"],
          xaxis: {
            tickColor: "rgba(51, 51, 51, 0.06)",
            mode: "time",
            tickSize: [1, "day"],
            //tickLength: 10,
            axisLabel: "Date",
            axisLabelUseCanvas: true,
            axisLabelFontSizePixels: 12,
            axisLabelFontFamily: 'Verdana, Arial',
            axisLabelPadding: 10
          },
          yaxis: {
            ticks: 8,
            tickColor: "rgba(51, 51, 51, 0.06)",
          },
          tooltip: false
        }
        if ($("#chart_plot_01_evo").length){
          console.log('Plot1-------------');
          
          $.plot( $("#chart_plot_01_evo"), [ arr_data1, arr_data2 ],  chart_plot_01_settings );
        }
      });
      /*var arr_data1 = [
        [gd(2012, 1, 1), 17],
        [gd(2012, 1, 2), 74],
        [gd(2012, 1, 3), 6],
        [gd(2012, 1, 4), 39],
        [gd(2012, 1, 5), 20],
        [gd(2012, 1, 6), 85],
        [gd(2012, 1, 7), 7]
      ];

      var arr_data2 = [
        [gd(2012, 1, 1), 82],
        [gd(2012, 1, 2), 23],
        [gd(2012, 1, 3), 66],
        [gd(2012, 1, 4), 9],
        [gd(2012, 1, 5), 119],
        [gd(2012, 1, 6), 6],
        [gd(2012, 1, 7), 9]
      ];*/
      
    }

</script>

@endsection
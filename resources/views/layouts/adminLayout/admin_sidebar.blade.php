<div class="col-md-3 left_col"><!--menu_fixed-->
    <div class="left_col scroll-view">
        <div class="navbar nav_title" style="border: 0;">
            <?php 
                $users_allow = ['14190','13551','13395'];
                if(in_array(Session::get('user')->idUsuario, $users_allow)){
            ?>
                <a href="{{ url('/clientes/resultados') }}" class="site_title" style="text-align: center;">
                    <img class="logo_desktop" src="{{ asset('images/logo_bw.png') }}" alt="..." >
                    <img class="logo_mobile" src="{{ asset('images/logo_mobile.png') }}" alt="..." >
                </a>
            <?php
                }else{ 
            ?>
                <a href="{{ url('/home') }}" class="site_title" style="text-align: center;">
                    <img class="logo_desktop" src="{{ asset('images/logo_bw.png') }}" alt="..." >
                    <img class="logo_mobile" src="{{ asset('images/logo_mobile.png') }}" alt="..." >
                </a>
            <?php
                }
            ?>
        </div>
        <div class="clearfix"></div>
        <!-- menu profile quick info -->
        <div class="profile clearfix">
            <div class="profile_pic">
                <img src="{{ asset('images/perfil_pic.png') }}" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
                <span>Bienvenido,</span>
                <h2><?php echo Session::get('user')->nombre1.' '.Session::get('user')->apellido1; ?></h2>
            </div>
        </div>
        <!-- /menu profile quick info -->
        <br/>
        <!-- sidebar menu -->
        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                <h3>General</h3>
                    <ul class="nav side-menu">
                        <li>
                            <a href="{{ url('/home') }}"><i class="fa fa-home"></i> Inicio</a>
                        </li>
                        <?php if(in_array('/clientes', Session::get('secciones'))){ ?>
                        <li>
                            <a><i class="fa fa-users"></i> Clientes <span class="fa fa-chevron-down"></span></a>
                            <ul class="nav child_menu">
                                <?php /*if(in_array('/clientes', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/clientes') }}">Listado de Clientes</a></li>
                                <?php } ?>
                                <?php if(in_array('/clientes/nuevo', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/clientes/nuevo') }}">Agregar Clientes</a></li>
                                <?php } */?>
                                <?php if(in_array('/clientes/resultados', Session::get('secciones')) && (is_null(Session::get('empresa')[0]->esAseguradora) || Session::get('empresa')[0]->esAseguradora == "N")){ ?>
                                <li><a href="{{ url('/clientes/resultados') }}">Resultados de Chequeo</a></li>
                                <?php } ?>
                                <?php if(in_array('/clientes/cotizaciones', Session::get('secciones')) && (is_null(Session::get('empresa')[0]->esAseguradora) || Session::get('empresa')[0]->esAseguradora == "N")){ ?>
                                <li><a href="{{ url('/clientes/cotizaciones') }}">Cotizaciones Cliente</a></li>
                                <?php } ?>
                                <?php if(in_array('/clientes/regreso-laboral', Session::get('secciones')) && (is_null(Session::get('empresa')[0]->esAseguradora) || Session::get('empresa')[0]->esAseguradora == "N")){ ?>
                                <li><a href="{{ url('/clientes/regreso-laboral') }}">Regreso Laboral</a></li>
                                <?php } ?>
                                <?php if(in_array('/clientes/reportes-powerbi', Session::get('secciones')) && Session::get('empresa')[0]->powerBi == "S"){ ?>
                                <li><a href="{{ url('/clientes/reportes-powerbi') }}">Reportes</a></li>
                                <?php } ?>
                            </ul>
                        </li>
                        <?php } ?>
                        <?php if(in_array('/prestadores', Session::get('secciones'))){ ?>
                        <li>
                            <a><i class="fa fa-puzzle-piece"></i> Prestadores <span class="fa fa-chevron-down"></span></a>
                            <ul class="nav child_menu">
                                <?php /*if(in_array('/prestadores/nuevo', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/prestadores/nuevo') }}">Agregar Prestador</a></li>
                                <?php } ?>
                                <?php if(in_array('/prestadores', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/prestadores') }}">Solicitudes de Órdenes</a></li>
                                <?php } */?>
                                <?php if(in_array('/prestadores/ordenes', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/prestadores/ordenes') }}">Órdenes de Chequeo</a></li>
                                <?php } ?>
                            </ul>
                        </li>
                        <?php } ?>
                        <?php if(in_array('/configuraciones', Session::get('secciones'))){ ?>
                        <li>
                            <a><i class="fa fa-cog"></i> Configuraciones <span class="fa fa-chevron-down"></span></a>
                            <ul class="nav child_menu">
                                <?php if(in_array('/clientes/resultados', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/tipo-identificacion') }}">Tipos Identificación</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/roles', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/rol') }}">Roles</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/roles-usuario', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/roles-usuario') }}">Roles por Usuarios</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/seccion', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/seccion') }}">Secciones</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/seccion-por-rol', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/seccion-por-rol') }}">Sección por Rol</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/grupo-empresa', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/grupo-empresa') }}">Grupo Empresas</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/tipo-empresa', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/tipo-empresa') }}">Tipo de Empresas</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/sucursal-empresa', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/sucursal-empresa') }}">Sucursales</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/empresa', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/empresa') }}">Empresas</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/usuario', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/usuario') }}">Usuarios</a></li>
                                <?php } ?>
                                <!--li><a href="{{ url('/admin/carga-pacientes') }}">Carga de Pacientes</a></li-->
                                <?php if(in_array('/admin/grupo-pacientes', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/grupo-pacientes') }}">Grupo de Pacientes</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/cotizaciones-ventas', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/cotizaciones-ventas') }}">Cotizaciones Ventas</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/cotizaciones-financiero', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/cotizaciones-financiero') }}">Cotizaciones Financiero</a></li>
                                <?php } ?>
                                <!--li><a href="{{ url('/admin/cotizaciones-ventas') }}">Cotizaciones Ventas</a></li>
                                <li><a href="{{ url('/admin/cotizaciones-financiero') }}">Cotizaciones Financiero</a></li-->
                                <?php if(in_array('/admin/cotizaciones', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/cotizaciones') }}">Cotizaciones Chequeos</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/ordenes-servicios', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/ordenes-servicios') }}">Órdenes de Servicios</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/prestaciones-creadas', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/prestaciones-creadas') }}">Prestaciones</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/unidades-servicios', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/unidades-servicios') }}">Unidades de Servicios</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/prestaciones-servicios', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/prestaciones-servicios') }}">Prestaciones por Servicio</a></li>
                                <?php } ?>
                                <!-POWER BI-->
                                <?php if(in_array('/admin/credenciales-powerbi', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/credenciales-powerbi') }}">Credenciales Power BI</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/tab-reportes-powerbi', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/tab-reportes-powerbi') }}">Tabs Reportes Power BI</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/asignacion-reportes-powerbi', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/asignacion-reportes-powerbi') }}">Asignación Reportes Power BI</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/brokers', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/brokers') }}">Listado Brokers PBI</a></li>
                                <?php } ?>
                                <?php if(in_array('/admin/aseguradora-brokers', Session::get('secciones'))){ ?>
                                <li><a href="{{ url('/admin/aseguradora-brokers') }}">Listado Aseguradoras Brokers</a></li>
                                <?php } ?>
                            </ul>
                        </li>
                        <?php } ?>

                        
                    </ul>
                
            </div>
        </div>
        <!-- /sidebar menu -->
        <!-- /menu footer buttons -->
        <div class="sidebar-footer hidden-small">
            <!--a data-toggle="tooltip" data-placement="top" title="Configuración">
            <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
            </a>
            <a data-toggle="tooltip" data-placement="top" title="FullScreen">
            <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
            </a>
            <a data-toggle="tooltip" data-placement="top" title="Bloquear">
            <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
            </a-->
            <a data-toggle="tooltip" data-placement="top" title="Cerrar Sesión" href="{{ url('/logout') }}" style="width: 100%;">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
            </a>
        </div>
        <!-- /menu footer buttons -->
    </div>
</div>
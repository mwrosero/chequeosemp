<!--sidebar-menu-->
<div id="sidebar">
    <!--a href="#" class="visible-phone"><i class="icon icon-home"></i> Escritorio</a-->
    <ul id="menu-admin">
        <li class="menu_dashboard">
            <a href="{{ url('/') }}">
                <i class="icon icon-home"></i> 
                <span>Escritorio</span>
            </a>
        </li>
        <li class="menu_facturas submenu"> <a href="#"><i class="icon icon-money"></i> <span>Facturas</span></a>
            <ul>
                <li><a href="{{ url('/facturas') }}"><i class="icon icon-th-list"></i> Listado Facturas</a></li>
            </ul>
        </li>
        @if( $_SESSION['user']->codigoRol == "SUP_ADM_VERIS" || $_SESSION['user']->codigoRol == "ADM_ASEGURADORA" )
        <li class="menu_users submenu"> <a href="#"><i class="icon icon-group"></i> <span>Usuarios</span></a>
            <ul>
                <li><a href="{{ url('/usuarios') }}"><i class="icon icon-th-list"></i> Listado de Usuarios</a></li>
                <li><a href="{{ url('/usuarios/agregar') }}"><i class="icon icon-plus"></i> Agregar Usuario</a></li>
            </ul>
        </li>
        <li class="menu_roles submenu"> <a href="#"><i class="icon icon-group"></i> <span>Roles</span></a>
            <ul>
                <li><a href="{{ url('/roles') }}"><i class="icon icon-th-list"></i> Listado de Roles</a></li>
                <li><a href="{{ url('/roles/agregar') }}"><i class="icon icon-plus"></i> Agregar Roles</a></li>
            </ul>
        </li>
        @endif
    </ul>
</div>
<!--sidebar-menu-->
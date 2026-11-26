<?php

namespace App\Http\Controllers;

use App\Models\Veris;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function index()
    {
        $empresa = $this->getEmpresaArrayById(Session::get('user')->idEmpresa);
        session(['empresa' => $empresa]);

        if (Session::get('empresa')[0]->esAseguradora == 'S') {
            return redirect('/clientes/reportes-powerbi');
        }

        return view('admin.home');
    }

    public function login()
    {
        if (Session::has('user')) {
            $users_allow = ['14190', '13551', '13395'];
            if (in_array(Session::get('user')->idUsuario, $users_allow)) {
                return redirect('/');
            }

            return redirect('/home');
        }

        return view('admin.login');
    }

    public function accessSystem(Request $request)
    {
        $token = Veris::getToken();
        $url = '/seguridades/login?token=' . $token . '&usuario=' . $request->input('username') . '&contrasena=' . $request->input('password');
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if ($response->respuestaProceso->codigo != 0) {
            return redirect('/')->with('flash_message_error', $response->respuestaProceso->mensaje);
        }

        session(['user' => $response]);
        session(['secciones' => $this->seccionesAutorizadas()]);

        $empresa = $this->getEmpresaArrayById(Session::get('user')->idEmpresa);
        $tipoEmpresa = $this->getEmpresaArrayById(Session::get('user')->idEmpresa);

        session(['tipoEmpresa' => $tipoEmpresa[0]->paradigma]);
        session(['empresa' => $empresa]);

        $users_allow = ['14190', '13551', '13395'];

        switch (Session::get('user')->idEmpresa) {
            case 621:
                $idPhantom = 68;
                break;
            case 493:
                $idPhantom = 8231;
                break;
            default:
                $idPhantom = $tipoEmpresa[0]->codigoEmpresaPhantom;
                break;
        }

        session(['idPhantom' => $idPhantom]);

        if (in_array(Session::get('user')->idUsuario, $users_allow)) {
            return redirect('/clientes/resultados');
        }

        return redirect('/home');
    }

    public function homologarEmpresas()
    {
        $listEmpresas = [
            ['idPhantom' => '56', 'idIsm' => '642', 'empresa' => 'PROMOTORES MÉDICOS LATINOAMERICANOS LATINOMEDICAL S.A.'],
            ['idPhantom' => '68', 'idIsm' => '621', 'empresa' => 'PROMOTORES MÉDICOS LATINOAMERICANOS LATINOMEDICAL S.A.'],
            ['idPhantom' => '186', 'idIsm' => '341', 'empresa' => 'Banco Guayaquil S. A. - Guayaquil'],
            ['idPhantom' => '186', 'idIsm' => '321', 'empresa' => 'Banco Guayaquil S. A. - Quito'],
            ['idPhantom' => '11116', 'idIsm' => '382', 'empresa' => 'ECOFROZ S.A'],
            ['idPhantom' => '11135', 'idIsm' => '455', 'empresa' => 'PRODUCTOS PARAISO DEL ECUADOR S.A.'],
            ['idPhantom' => '8284', 'idIsm' => '453', 'empresa' => 'DFECUADOR S.A'],
            ['idPhantom' => '10867', 'idIsm' => '428', 'empresa' => 'TATASOLUTION CENTER S.A'],
            ['idPhantom' => '7679', 'idIsm' => '456', 'empresa' => 'LABORATORIOS ROCNARF'],
            ['idPhantom' => '7656', 'idIsm' => '457', 'empresa' => 'VUMILATINA MEDICINA PREPAGADA S.A.'],
            ['idPhantom' => '491', 'idIsm' => '458', 'empresa' => 'UNIVERSIDAD POLITECNICA SALESIANA'],
            ['idPhantom' => '11344', 'idIsm' => '489', 'empresa' => 'GEOLOGIA HORMIGONES Y CONSULTORIA ALEJANDRO CIA LTDA'],
            ['idPhantom' => '11343', 'idIsm' => '490', 'empresa' => 'DIGECONSA S.A'],
            ['idPhantom' => '37', 'idIsm' => '369', 'empresa' => 'CONSORCIO ECUATORIANO DE TELECOMUNICACIONES S.A. CONECEL - GUAYAQUIL'],
            ['idPhantom' => '9780', 'idIsm' => '401', 'empresa' => 'FILTROCORP S.A.'],
            ['idPhantom' => '10563', 'idIsm' => '459', 'empresa' => 'CONSORCIO METROQUIL'],
            ['idPhantom' => '314', 'idIsm' => '462', 'empresa' => 'LINDE ECUADOR S.A.'],
            ['idPhantom' => '47', 'idIsm' => '464', 'empresa' => 'COLGATE PALMOLIVE DEL ECUADOR S.A.I.C'],
            ['idPhantom' => '10564', 'idIsm' => '481', 'empresa' => 'REVTON SA'],
            ['idPhantom' => '11342', 'idIsm' => '486', 'empresa' => 'MEGABROKERSECUADOR AGENCIA ASESORA PRODUCTORA DE SEGUROS CIA.LTDA.'],
            ['idPhantom' => '11341', 'idIsm' => '487', 'empresa' => 'BENALCAZAR PAREDES MARIA FERNANDA'],
            ['idPhantom' => '9809', 'idIsm' => '488', 'empresa' => 'CONSULTORIOS INTEGRALES DE LA CLINICA EL BATAN'],
            ['idPhantom' => '747', 'idIsm' => '533', 'empresa' => 'KIMBERLY CLARK ECUADOR S.A.'],
            ['idPhantom' => '8', 'idIsm' => '450', 'empresa' => 'BANCO PARA LA ASISTENCIA COMUNITARIA FINCA S.A'],
            ['idPhantom' => '10822', 'idIsm' => '463', 'empresa' => 'ETERNIT ECUATORIANA S.A.'],
            ['idPhantom' => '11848', 'idIsm' => '534', 'empresa' => 'COOPERATIVA DE AHORRO Y CREDITO FONDO PARA EL DESARROLLO Y LA VIDA'],
            ['idPhantom' => '11827', 'idIsm' => '535', 'empresa' => 'RUIZ OÑOS PHARMA CIA LTRA'],
            ['idPhantom' => '6406', 'idIsm' => '537', 'empresa' => 'CTH S.A'],
            ['idPhantom' => '11816', 'idIsm' => '540', 'empresa' => 'ECUAPACK CIA. LTDA.'],
            ['idPhantom' => '11209', 'idIsm' => '448', 'empresa' => 'POLIDISTRIBUCIONES TECNICAS S.A. POLIDIST'],
            ['idPhantom' => '10573', 'idIsm' => '449', 'empresa' => 'TRANSOCEANICA CIA. LTDA.'],
            ['idPhantom' => '11210', 'idIsm' => '451', 'empresa' => 'MAREAUTO SA'],
            ['idPhantom' => '11212', 'idIsm' => '454', 'empresa' => 'ADMECUADOR CIA. LTDA.'],
            ['idPhantom' => '11339', 'idIsm' => '482', 'empresa' => 'GALAGOLDEN S.A.'],
            ['idPhantom' => '11340', 'idIsm' => '483', 'empresa' => 'CONDOMINIO UNICENTRO TURÍSTICO JABUCAM'],
            ['idPhantom' => '9568', 'idIsm' => '484', 'empresa' => 'INDUTORRES S.A.'],
            ['idPhantom' => '11294', 'idIsm' => '485', 'empresa' => 'IDENOVA S.A.'],
            ['idPhantom' => '11345', 'idIsm' => '491', 'empresa' => 'MEGSAREAL S.A.'],
            ['idPhantom' => '8231', 'idIsm' => '493', 'empresa' => 'CORPORACIÓN FAVORITA C.A.'],
            ['idPhantom' => '8286', 'idIsm' => '523', 'empresa' => 'CORPORACION PARA LA EDUCACION Y CULTURA ECUATORIANA'],
            ['idPhantom' => '11023', 'idIsm' => '524', 'empresa' => 'MAMUT ANDINO C.A.'],
            ['idPhantom' => '11197', 'idIsm' => '526', 'empresa' => 'FARMAVET'],
            ['idPhantom' => '263', 'idIsm' => '527', 'empresa' => 'FIDEICOMISO LANDUNI'],
            ['idPhantom' => '11199', 'idIsm' => '531', 'empresa' => 'SURCORPSA S.A.'],
            ['idPhantom' => '11002', 'idIsm' => '532', 'empresa' => 'REVISIONES TECNICAS APPLUS DEL ECUADOR APPLUSITEUVE S.A.'],
            ['idPhantom' => '6434', 'idIsm' => '542', 'empresa' => 'OBSIDIAN CIA LTDA'],
            ['idPhantom' => '13', 'idIsm' => '565', 'empresa' => 'SALUDSA SISTEMA DE MEDICINA PRE-PAGADA DEL ECUADOR S.A.'],
        ];

        $idEmpresa = Session::get('user')->idEmpresa;
        foreach ($listEmpresas as $value) {
            if ($value['idIsm'] == $idEmpresa) {
                return $value['idPhantom'];
            }
        }

        return '1';
    }

    public function logout()
    {
        Session::forget('user');
        return redirect('/');
    }

    public function forgot()
    {
        return view('admin.forgot');
    }

    public function recuperarClave(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();

        $url = '/seguridades/recuperarContrasena';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => ['token' => $token, 'usuario' => ['email' => $data['email']]],
            'method'   => 'POST',
        ]);

        if ($response->codigo != 0) {
            return redirect('/recuperar')->with('flash_message_error', $response->causa);
        }

        return redirect('/recuperar')->with('flash_message_success', $response->mensaje);
    }

    public function changePassword()
    {
        return view('admin.cambiar_clave');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/actualizaContrasena';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'      => $token,
                'idUsuario'  => Session::get('user')->idUsuario,
                'clave'      => $data['clave'],
                'claveNueva' => $data['claveNueva'],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/cambiar-clave')->with('flash_message_success', 'La clave ha sido actualizada');
    }

    /************* TIPO IDENTIFICACION **************/

    public function tiposIdentificacion()
    {
        return view('admin.users.settings.add_tipo_identificacion');
    }

    public function listTiposIdentificacion()
    {
        $token = Veris::getToken();
        $url = '/seguridades/login?token=' . $token . '&usuario=marco.quimisre@gmail.com&contrasena=123';
        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_tipo_identificacion');
    }

    public function getTipodentificacion($id)
    {
        return view('admin.users.settings.add_tipo_identificacion');
    }

    public function storeTiposIdentificacion(Request $request)
    {
    }

    public function updateTipoIdentificacion(Request $request)
    {
    }

    /************* ROLES **************/

    public function rol()
    {
        return view('admin.users.settings.add_rol');
    }

    public function listRoles()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerRoles?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $roles = $response->respuestaProceso->codigo == 0 ? (array) $response->roles : '';

        return view('admin.users.settings.list_roles')->with('roles', $roles);
    }

    public function getRol($id)
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerRoles?token=' . $token . '&idRol=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $rol = $response->respuestaProceso->codigo == 0 ? $response->roles : '';

        return view('admin.users.settings.add_rol')->with('rol', $rol);
    }

    public function storeRol(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/creaRol';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token' => $token,
                'rol'   => [
                    'nombre'      => $data['nombre'],
                    'descripcion' => $data['descripcion'],
                    'estado'      => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/rol');
    }

    public function updateRol(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/actualizaRol';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token' => $token,
                'rol'   => [
                    'idRol'              => $data['idRol'],
                    'nombre'             => $data['nombre'],
                    'descripcion'        => $data['descripcion'],
                    'estado'             => $data['estado'],
                    'fechaCreacion'      => '',
                    'fechaActualizacion' => '',
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/rol');
    }

    public function getRolesArray()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerRoles?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? (array) $response->roles : '';
    }

    /************* ROLES POR USUARIO **************/

    public function rolesUsuario()
    {
        return view('admin.users.settings.add_rol_usuario')
            ->with('roles', $this->getRolesArray())
            ->with('usuarios', $this->getUsuariosArray());
    }

    public function listRolesUsuario()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerRolesXusuarios?token=' . $token;
        $json = file_get_contents(Veris::BASE_URL . $url);
        $response = json_decode($json);

        return view('admin.users.settings.list_roles_usuario')
            ->with('rolesUsuario', (array) $response);
    }

    public function getRolesUsuario($id)
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerRolesXusuarios?token=' . $token . '&idUsuario=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if ($response[0]->respuestaProceso->codigo == 0) {
            $usuarios = $response[0]->usuario;
            $listaRoles = $response[0]->listaRoles;
        } else {
            $usuarios = '';
            $listaRoles = '';
        }

        return view('admin.users.settings.list_roles_usuario_individual')
            ->with('usuarios', $usuarios)
            ->with('listaRoles', $listaRoles);
    }

    public function getRolesUsuarioIndividual(Request $request)
    {
        $data = $request->all();

        return view('admin.users.settings.add_rol_usuario')
            ->with('idRolUsuario', $data['idRolUsuario'])
            ->with('idUsuario', $data['idUsuario'])
            ->with('idRol', $data['idRol'])
            ->with('estado', $data['estado'])
            ->with('roles', $this->getRolesArray())
            ->with('usuarios', $this->getUsuariosArray());
    }

    public function storeRolesUsuario(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/creaRolUsuario';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'      => $token,
                'rolUsuario' => [
                    'idRol'     => $data['idRol'],
                    'idUsuario' => $data['idUsuario'],
                    'estado'    => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/roles-usuario');
    }

    public function updateRolesUsuario(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/actualizaRolUsuario';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'      => $token,
                'rolUsuario' => [
                    'idRolUsuario' => $data['idRolUsuario'],
                    'idRol'        => $data['idRol'],
                    'idUsuario'    => $data['idUsuario'],
                    'estado'       => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/roles-usuario/' . $data['idUsuario']);
    }

    public function getRolesUsuarioArray()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerRolesXusuarios?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? (array) $response->roles : '';
    }

    /************* SECCION **************/

    public function seccion()
    {
        return view('admin.users.settings.add_seccion')
            ->with('padres', $this->getSeccionesArray());
    }

    public function listSecciones()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerSecciones?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $secciones = $response->respuestaProceso->codigo == 0 ? (array) $response->seccion : '';

        return view('admin.users.settings.list_secciones')->with('secciones', $secciones);
    }

    public function getSeccion($id)
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerSecciones?token=' . $token . '&idSeccion=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $seccion = $response->respuestaProceso->codigo == 0 ? $response->seccion : '';

        return view('admin.users.settings.add_seccion')
            ->with('seccion', $seccion)
            ->with('padres', $this->getSeccionesArray());
    }

    public function storeSeccion(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/creaSeccion';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'   => $token,
                'seccion' => [
                    'nombre'     => $data['nombre'],
                    'slugNombre' => $data['slugNombre'],
                    'idSeccion'  => $data['idSeccion'],
                    'esPublica'  => $data['esPublica'],
                    'estado'     => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/seccion')->with('flash_message_success', 'Sección creado');
    }

    public function updateSeccion(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/actualizaSeccion';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'   => $token,
                'seccion' => [
                    'idSeccionHijo'      => $data['idSeccionHijo'],
                    'nombre'             => $data['nombre'],
                    'slugNombre'         => $data['slugNombre'],
                    'idSeccion'          => $data['idSeccion'],
                    'esPublica'          => $data['esPublica'],
                    'estado'             => $data['estado'],
                    'fechaCreacion'      => '',
                    'fechaActualizacion' => '',
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/seccion')->with('flash_message_success', 'Sección modificada');
    }

    public function getSeccionesArray()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerSecciones?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? (array) $response->seccion : '';
    }

    /************* ROLES POR SECCION **************/

    public function seccionRol()
    {
        return view('admin.users.settings.add_seccion_rol')
            ->with('roles', $this->getRolesArray())
            ->with('secciones', $this->getSeccionesArray());
    }

    public function listSeccionRol()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerSeccionesXrol?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_seccion_rol')
            ->with('roles_secciones', (array) $response);
    }

    public function getSeccionRol($id)
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerSeccionesXrol?token=' . $token . '&idRol=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if ($response[0]->respuestaProceso->codigo == 0) {
            $rol = $response[0]->rol;
            $secciones = $response[0]->secciones;
        } else {
            $rol = '';
            $secciones = '';
        }

        return view('admin.users.settings.list_secciones_rol_individual')
            ->with('rol', $rol)
            ->with('secciones', $secciones);
    }

    public function getSeccionRolIndividual(Request $request)
    {
        $data = $request->all();

        return view('admin.users.settings.add_seccion_rol')
            ->with('roles', $this->getRolesArray())
            ->with('secciones', $this->getSeccionesArray())
            ->with('idSeccionRol', $data['idSeccionRol'])
            ->with('idSeccion', $data['idSeccion'])
            ->with('idRol', $data['idRol'])
            ->with('estado', $data['estado']);
    }

    public function storeSeccionRol(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/creaSeccionRol';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'      => $token,
                'seccionRol' => [
                    'idSeccion' => $data['idSeccion'],
                    'idRol'     => $data['idRol'],
                    'estado'    => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/seccion-por-rol');
    }

    public function updateSeccionRol(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/actualizaSeccionRol';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'      => $token,
                'seccionRol' => [
                    'idSeccionRol' => $data['idSeccionRol'],
                    'idSeccion'    => $data['idSeccion'],
                    'idRol'        => $data['idRol'],
                    'estado'       => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/seccion-por-rol');
    }

    /************* USUARIO **************/

    public function seccionesAutorizadas()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerSeccionesXusuario?token=' . $token . '&idUsuario=' . Session::get('user')->idUsuario;

        $json = file_get_contents(Veris::BASE_URL . $url);
        $response = json_decode($json);
        $secciones = [];

        if (!empty($response->seccion)) {
            foreach ($response->seccion as $value) {
                $secciones[] = $value->slugNombre;
            }
        }

        return $secciones;
    }

    public function usuario()
    {
        return view('admin.users.settings.add_usuario')
            ->with('empresas', $this->getEmpresaArrayAll())
            ->with('usuarios', '');
    }

    public function listUsuarios()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerUsuarios?token=' . $token;
        $json = file_get_contents(Veris::BASE_URL . $url);
        $response = json_decode($json);

        $usuarios = $response->respuestaProceso->codigo == 0 ? $response->usuarios : '';

        return view('admin.users.settings.list_usuarios')->with('usuarios', $usuarios);
    }

    public function getUsuario($id)
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerUsuarios?token=' . $token . '&idUsuario=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $usuario = $response->respuestaProceso->codigo == 0 ? $response->usuarios : '';

        return view('admin.users.settings.add_usuario')
            ->with('empresas', $this->getEmpresaArrayAll())
            ->with('usuario', $usuario);
    }

    public function storeUsuario(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/creaUsuario';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'   => $token,
                'usuario' => [
                    'idTipoIdentificacion' => $data['idTipoIdentificacion'],
                    'numeroIdentificacion' => $data['numeroIdentificacion'],
                    'email'                => $data['email'],
                    'clave'                => $data['clave'],
                    'valido'               => 'S',
                    'primerNombre'         => $data['primerNombre'],
                    'segundoNombre'        => $data['segundoNombre'],
                    'primerApellido'       => $data['primerApellido'],
                    'segundoApellido'      => $data['segundoApellido'],
                    'fechaNacimiento'      => $data['fechaNacimiento'],
                    'estado'               => $data['estado'],
                    'esBroker'             => $data['esBroker'],
                    'region'               => $data['region'],
                    'sucursal'             => $data['sucursal'],
                    'genero'               => $data['genero'],
                    'estadoCivil'          => $data['estadoCivil'],
                ],
            ],
            'method'   => 'POST',
        ]);

        $idUsuario = $response->codigo;

        if ($idUsuario != '0') {
            $url = '/seguridades/crearUsuarioEmpresa';
            Veris::call([
                'endpoint' => Veris::BASE_URL . $url,
                'token'    => Veris::getToken(),
                'data'     => [
                    'token'          => $token,
                    'usuarioEmpresa' => [
                        'idUsuario' => $idUsuario,
                        'idEmpresa' => $data['idEmpresa'],
                        'estado'    => $data['estado'],
                    ],
                ],
                'method'   => 'POST',
            ]);
        }

        return redirect('/admin/usuario')->with('flash_message_success', 'Usuario creado');
    }

    public function updateUsuario(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/seguridades/actualizaUsuario';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'   => $token,
                'usuario' => [
                    'idUsuario'            => $data['idUsuario'],
                    'idRol'                => 0,
                    'idTipoIdentificacion' => $data['idTipoIdentificacion'],
                    'numeroIdentificacion' => $data['numeroIdentificacion'],
                    'email'                => $data['email'],
                    'clave'                => $data['clave'],
                    'valido'               => 'S',
                    'primerNombre'         => $data['primerNombre'],
                    'segundoNombre'        => $data['segundoNombre'],
                    'primerApellido'       => $data['primerApellido'],
                    'segundoApellido'      => $data['segundoApellido'],
                    'fechaNacimiento'      => $data['fechaNacimiento'],
                    'estado'               => $data['estado'],
                    'esBroker'             => $data['esBroker'],
                    'region'               => $data['region'],
                    'sucursal'             => $data['sucursal'],
                    'genero'               => $data['genero'],
                    'estadoCivil'          => $data['estadoCivil'],
                ],
            ],
            'method'   => 'POST',
        ]);

        $url = '/seguridades/actualizaUsuarioEmpresa';
        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'          => $token,
                'usuarioEmpresa' => [
                    'idUsuarioEmpresa' => $data['idUsuarioEmpresa'],
                    'idUsuario'        => $data['idUsuario'],
                    'idEmpresa'        => $data['idEmpresa'],
                    'estado'           => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/usuario')->with('flash_message_success', 'Usuario modificado');
    }

    public function getUsuariosArray()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerUsuarios?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? $response->usuarios : '';
    }

    /************* GRUPO EMPRESAS **************/

    public function grupoEmpresa()
    {
        return view('admin.users.settings.add_grupo_empresa');
    }

    public function listGrupoEmpresa()
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerGrupoEmpresas?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $grupoEmpresa = $response->respuestaProceso->codigo == 0 ? (array) $response->grupoEmpresa : '';

        return view('admin.users.settings.list_grupo_empresas')->with('grupoEmpresa', $grupoEmpresa);
    }

    public function getGrupoEmpresa($id)
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerGrupoEmpresas?token=' . $token . '&idGrupoEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $grupoEmpresa = $response->respuestaProceso->codigo == 0 ? $response->grupoEmpresa : '';

        return view('admin.users.settings.add_grupo_empresa')->with('grupoEmpresa', $grupoEmpresa);
    }

    public function storeGrupoEmpresa(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/crearGrupoEmpresa';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'        => $token,
                'grupoEmpresa' => [
                    'nombreGrupo' => $data['nombreGrupo'],
                    'descripcion' => $data['descripcion'],
                    'observacion' => $data['observacion'],
                    'estado'      => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/grupo-empresa')->with('flash_message_success', 'Grupo Empresa creado');
    }

    public function updateGrupoEmpresa(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/actualizaGrupoEmpresas';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'        => $token,
                'grupoEmpresa' => [
                    'idGrupoEmpresa' => $data['idGrupoEmpresa'],
                    'nombreGrupo'    => $data['nombreGrupo'],
                    'descripcion'    => $data['descripcion'],
                    'observacion'    => $data['observacion'],
                    'estado'         => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/grupo-empresa')->with('flash_message_success', 'Grupo Empresa modificado');
    }

    public function getGrupoEmpresaArray()
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerGrupoEmpresas?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? (array) $response->grupoEmpresa : '';
    }

    /************* TIPO EMPRESAS **************/

    public function TipoEmpresa()
    {
        return view('admin.users.settings.add_tipo_empresa');
    }

    public function listTipoEmpresa()
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerTipoEmpresas?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_tipo_empresa')
            ->with('tipoEmpresa', (array) $response->tipoEmpresa);
    }

    public function getTipoEmpresa($id)
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerTipoEmpresas?token=' . $token . '&idTipoEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.add_tipo_empresa')
            ->with('tipoEmpresa', $response->tipoEmpresa);
    }

    public function storeTipoEmpresa(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/creaTipoEmpresa';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'       => $token,
                'tipoEmpresa' => [
                    'giroNegocio' => $data['giroNegocio'],
                    'descripcion' => $data['descripcion'],
                    'estado'      => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/tipo-empresa')->with('flash_message_success', 'Tipo de Empresa creado');
    }

    public function updateTipoEmpresa(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/actualizaTipoEmpresa';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'       => $token,
                'tipoEmpresa' => [
                    'idTipoEmpresa' => $data['idTipoEmpresa'],
                    'giroNegocio'   => $data['giroNegocio'],
                    'descripcion'   => $data['descripcion'],
                    'estado'        => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/tipo-empresa')->with('flash_message_success', 'Tipo de Empresa modificado');
    }

    public function getTipoEmpresaArray()
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerTipoEmpresas?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return (array) $response->tipoEmpresa;
    }

    /************* EMPRESAS **************/

    public function empresa()
    {
        return view('admin.users.settings.add_empresa')
            ->with('tipoEmpresa', $this->getTipoEmpresaArray())
            ->with('grupoEmpresa', $this->getGrupoEmpresaArray());
    }

    public function listEmpresa()
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerEmpresas?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_empresas')
            ->with('empresas', (array) $response->empresa);
    }

    public function getEmpresa($id)
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerEmpresas?token=' . $token . '&idEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.add_empresa')
            ->with('empresa', $response->empresa)
            ->with('tipoEmpresa', $this->getTipoEmpresaArray())
            ->with('grupoEmpresa', $this->getGrupoEmpresaArray());
    }

    public function getEmpresaArrayById($id)
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerEmpresas?token=' . $token . '&idEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->empresa;
    }

    public function storeEmpresa(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/creaEmpresa';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'   => $token,
                'empresa' => [
                    'tipoEmpresa'              => $data['tipoEmpresa'],
                    'ciiu'                     => $data['ciiu'],
                    'rucEmpresaCliente'        => $data['rucEmpresaCliente'],
                    'razonSocial'              => $data['razonSocial'],
                    'representanteLegal'       => $data['representanteLegal'],
                    'telefonoEmpresa'          => $data['telefonoEmpresa'],
                    'correoEmpresa'            => $data['correoEmpresa'],
                    'personaContacto'          => $data['personaContacto'],
                    'correoContacto'           => $data['correoContacto'],
                    'telefonoContacto'         => $data['telefonoContacto'],
                    'idTipoempresa'            => $data['idTipoEmpresa'],
                    'idGrupoempresa'           => $data['idGrupoEmpresa'],
                    'paradigma'                => $data['paradigma'],
                    'codigoInstitucionPhantom' => $data['codigoInstitucionPhantom'],
                    'cargoEmpleadoResponsable' => $data['cargoEmpleadoResponsable'],
                    'empleadoResponsable'      => $data['empleadoResponsable'],
                    'idUsuarioCreacion'        => Session::get('user')->idUsuario,
                    'powerBi'                  => $data['powerBi'],
                    'esAseguradora'            => $data['esAseguradora'],
                    'estado'                   => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/empresa')->with('flash_message_success', 'Empresa creada');
    }

    public function updateEmpresa(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/actualizaEmpresa';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'   => $token,
                'empresa' => [
                    'idEmpresa'                => $data['idEmpresa'],
                    'tipoEmpresa'              => $data['tipoEmpresa'],
                    'ciiu'                     => $data['ciiu'],
                    'rucEmpresaCliente'        => $data['rucEmpresaCliente'],
                    'razonSocial'              => $data['razonSocial'],
                    'representanteLegal'       => $data['representanteLegal'],
                    'telefonoEmpresa'          => $data['telefonoEmpresa'],
                    'correoEmpresa'            => $data['correoEmpresa'],
                    'personaContacto'          => $data['personaContacto'],
                    'correoContacto'           => $data['correoContacto'],
                    'telefonoContacto'         => $data['telefonoContacto'],
                    'idTipoempresa'            => $data['idTipoEmpresa'],
                    'idGrupoempresa'           => $data['idGrupoEmpresa'],
                    'paradigma'                => $data['paradigma'],
                    'codigoInstitucionPhantom' => $data['codigoInstitucionPhantom'],
                    'cargoEmpleadoResponsable' => $data['cargoEmpleadoResponsable'],
                    'empleadoResponsable'      => $data['empleadoResponsable'],
                    'idUsuarioCreacion'        => Session::get('user')->idUsuario,
                    'powerBi'                  => $data['powerBi'],
                    'esAseguradora'            => $data['esAseguradora'],
                    'estado'                   => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/empresa')->with('flash_message_success', 'Empresa modificada');
    }

    public function getEmpresaArrayAll()
    {
        $token = Veris::getToken();
        if (Session::get('user')->idEmpresa == '1') {
            $url = '/empresa/obtenerEmpresas?token=' . $token;
        } else {
            $url = '/empresa/obtenerEmpresas?token=' . $token . '&idEmpresa=' . Session::get('user')->idEmpresa;
        }

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->empresa;
    }

    public function getEmpresaArray($paradigma)
    {
        $token = Veris::getToken();
        if (Session::get('user')->idEmpresa == '1') {
            $url = '/empresa/obtenerEmpresas?token=' . $token . '&paradigma=' . $paradigma;
        } else {
            $url = '/empresa/obtenerEmpresas?token=' . $token . '&paradigma=' . $paradigma . '&idEmpresa=' . Session::get('user')->idEmpresa;
        }

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->empresa;
    }

    public function getGruposPacientesArray()
    {
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerGruposPacientes?token=' . $token . '&idGrupoPaciente=0&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->gruposPacientes;
    }

    public function loadPacientes()
    {
        return view('admin.users.settings.load_paciente')
            ->with('empresas', $this->getEmpresaArray('C'))
            ->with('gruposPacientes', $this->getGruposPacientesArray())
            ->with('estadosServicios', $this->getEstadosServicioArray());
    }

    public function storeLoadPacientes(Request $request)
    {
        $data = $request->all();
        $file = $request->file('csvfile');
        $file_name = $file->getClientOriginalName();
        $file_path = public_path('backend');
        $file->move($file_path, $file_name);

        // TODO: Migrar lectura de Excel/CSV a Maatwebsite\Excel ^3.1 o PhpSpreadsheet para Laravel 10 / PHP 8
        $rows = [];
        $listado = [];
        foreach ($rows as $value) {
            if (!empty($value['fecha_nacimiento'])) {
                $fecha_formateada = is_object($value['fecha_nacimiento'])
                    ? $value['fecha_nacimiento']->format('d/m/Y')
                    : $value['fecha_nacimiento'];
                $listado[] = [
                    'numeroIdentificacion' => $value['identificacion'],
                    'email'                => $value['email'],
                    'clave'                => $value['clave'],
                    'valido'               => 'N',
                    'primerNombre'         => $value['nombre_1'],
                    'segundoNombre'        => $value['nombre_2'],
                    'primerApellido'       => $value['apellido1'],
                    'segundoApellido'      => $value['apellido2'],
                    'fechaNacimiento'      => $fecha_formateada,
                    'estado'               => 'A',
                    'region'               => $value['regiion'],
                    'sucursal'             => $value['sucursal'],
                    'genero'               => $value['genero'],
                    'estadoCivil'          => $value['estado_civil'],
                ];
            }
        }

        $token = Veris::getToken();
        $url = '/cargaa/cargarPacientes';
        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'            => $token,
                'idGrupoPaciente'  => $data['grupoPacientes'],
                'idEmpresaCliente' => $data['empresa'],
                'idLocalidad'      => '103',
                'idRol'            => '1',
                'listUsuario'      => $listado,
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/ordenes-servicios/')->with('flash_message_success', 'El archivo de Pacientes está cargando.');
    }

    public function getGruposPacientesUsuarios(Request $request)
    {
        $data = $request->all();
        $idOrdenServicio = $data['idOrdenServicio'];
        $idCotizacion = $data['idCotizacion'];

        $token = Veris::getToken();
        $url = '/cotizaciones/obtenerCotizacionPorId?token=' . $token . '&idCotizacion=' . $idCotizacion;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_grupo_pacientes')
            ->with('idOrdenServicio', $idOrdenServicio)
            ->with('idCotizacion', $idCotizacion)
            ->with('prestaciones', (array) $response->listaCotizacion);
    }

    public function cargarUsuariosGrupoPacientes(Request $request)
    {
        $data = $request->all();
        $idOrdenServicio = $data['idOrdenServicio'];
        $idCotizacion = $data['idCotizacion'];

        $token = Veris::getToken();
        $url = '/cotizaciones/obtenerCotizacionPorId?token=' . $token . '&idCotizacion=' . $idCotizacion;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.load_usuarios_grupo_pacientes')
            ->with('idOrdenServicio', $idOrdenServicio)
            ->with('idCotizacion', $idCotizacion)
            ->with('cotizaciones', (array) $response->listaCotizacion);
    }

    public function generateRandomString($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function StrIsNull($str)
    {
        return $str === null ? '' : $str;
    }

    public function cargarUsuariosGrupoPacientesExcel(Request $request)
    {
        $data = $request->all();
        $idOrdenServicio = $data['idOrdenServicio'];
        $idCotizacion = $data['idCotizacion'];
        $codigoGrupoPaciente = $data['grupoPacientes'];
        $usuarioSistema = Session::get('user')->idUsuario;

        $file = $request->file('csvfile');
        $random = $this->generateRandomString();
        $file_name = $random . '-' . $file->getClientOriginalName();
        $file_path = public_path('backend');
        $file->move($file_path, $file_name);

        // TODO: Migrar lectura de Excel/CSV a Maatwebsite\Excel ^3.1 o PhpSpreadsheet para Laravel 10 / PHP 8
        $rows = [];
        $listado = [];
        foreach ($rows as $value) {
            if (!empty($value['fechanacimiento'])) {
                $listado[] = [
                    'idCotizacion'         => $idCotizacion,
                    'idGruposPacientes'    => $codigoGrupoPaciente,
                    'codigoTipoIdentifiacion' => (int) $value['codigotipoidentificacion'],
                    'numeroIdentificacion' => $value['numeroidentificacion'],
                    'email'                => $value['email'],
                    'clave'                => $value['clave'],
                    'primerNombre'         => $value['primernombre'],
                    'segundoNombre'        => $value['segundonombre'],
                    'primerApellido'       => $value['primerapellido'],
                    'segundoApellido'      => $value['segundoapellido'],
                    'fechaNacimiento'      => $value['fechanacimiento'],
                    'region'               => $value['region'],
                    'nombreSucursal'       => $value['nombresucursal'],
                    'genero'               => $value['genero'],
                    'estadoCivil'          => $value['estadocivil'],
                    'idUsuarios'           => $usuarioSistema,
                    'status'               => $this->StrIsNull($value['status'] ?? null),
                    'auxiliar_1'           => $this->StrIsNull($value['cargo'] ?? null),
                    'auxiliar_2'           => $this->StrIsNull($value['auxiliar_2'] ?? null),
                ];
            }
        }

        $token = Veris::getToken();
        $url = '/planificacion/cargaUsuariosXGrupo';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'               => $token,
                'idCotizacion'        => $idCotizacion,
                'usuarioSistema'      => $usuarioSistema,
                'idOrden'             => $idOrdenServicio,
                'codigoGrupoPaciente' => $codigoGrupoPaciente,
                'lsListaUsuarios'     => $listado,
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/asignar-prestador/' . $idOrdenServicio . '-' . $idCotizacion)
            ->with('flash_message_success', 'El archivo de Pacientes está cargando.');
    }

    public function getInformacionXCotizacion($idCotizacion)
    {
        $token = Veris::getToken();
        $url = '/planificacion/getInformacionXCotizacion?token=' . $token . '&codigoCotizacion=' . $idCotizacion;
        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);
    }

    public function generarOrdenHijaPorCotizacion(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/planificacion/generacionOrdenXCotizacion';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'      => $token,
                'prestacion' => [
                    'codigoPrestacion'   => $data['codigoPrestacion'],
                    'descripcion'        => $data['descripcion'],
                    'esProcedimiento'    => $data['esProcedimiento'],
                    'esProductoComercial'=> $data['esProductoComercial'],
                    'esFarmaco'          => $data['esFarmaco'],
                    'esArticulo'         => $data['esArticulo'],
                    'esPerfil'           => $data['esPerfil'],
                    'codigoCpt'          => $data['codigoCpt'],
                    'aplicaIVA'          => $data['aplicaIVA'],
                    'aplicaTarifario'    => $data['aplicaTarifario'],
                    'esLaboratorio'      => $data['esLaboratorio'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/prestaciones-creadas')->with('flash_message_success', 'Prestación creada exitosamente');
    }

    public function generarOrdenDesdeCotizacion($id)
    {
        $usuarioSistema = Session::get('user')->idUsuario;
        $token = Veris::getToken();
        $url = '/planificacion/generarOrdenXCotizacion?token=' . $token . '&idCotizacion=' . $id . '&usuarioSistema=' . $usuarioSistema;

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'          => $token,
                'idCotizacion'   => $id,
                'usuarioSistema' => $usuarioSistema,
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/ordenes-servicios')->with('flash_message_success', 'Orden de Servicio Generada exitosamente');
    }

    public function getGruposPacientesUsuariosBK(Request $request)
    {
        $data = $request->all();
        $idEmpresa = $data['idEmpresa'];
        $idOrdenServicio = $data['idOrdenServicio'];
        $idCotizacion = $data['idCotizacion'];

        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerGruposPacientesUsuarios?token=' . $token . '&idEmpresa=' . $idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $esPadre = $data['idOrdenesServicioPadre'] == '0';

        return view('admin.users.settings.list_grupo_pacientes')
            ->with('empresa', $response->empresa)
            ->with('idOrdenServicio', $idOrdenServicio)
            ->with('idOrdenServicioPadre', $data['idOrdenesServicioPadre'])
            ->with('esPadre', $esPadre)
            ->with('idCotizacion', $idCotizacion)
            ->with('listGruposPacientes', $response->listGruposPacientes);
    }

    public function listGrupoPacientesPrestaciones($id)
    {
        $ids = explode('-', $id);
        $idCotizacion = $ids[0];
        $idOrden = $ids[1];
        $token = Veris::getToken();
        $url = '/planificacion/getInformacionXCotizacion?token=' . $token . '&codigoCotizacion=' . $idCotizacion;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if ($response->codigo != 0) {
            dd($response->mensaje);
        }

        return view('admin.users.settings.list_grupo_pacientes_prestaciones')
            ->with('idCotizacion', $idCotizacion)
            ->with('idOrden', $idOrden)
            ->with('datosUsuarios', $response->lsDatoUsuario)
            ->with('grupoPacientes', $response->lsGrupoPaciente)
            ->with('prestaciones', $response->lsPrestaciones)
            ->with('prestadores', $this->getEmpresaArray('P'));
    }

    public function updateOrdenServicioGrupo(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerDetallesOrdenesServicios?token=' . $token . '&idOrden=' . $data['idOrdenServicio'];
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $idEmpresaCliente = $response->detalleOrdenServicio[0]->idEmpresaCliente;
        $idEmpresaProveedor = $response->detalleOrdenServicio[0]->idEmpresaProveedor;

        $url = '/ordenesServicios/adminOrdenServicio';
        $response_os = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'              => $token,
                'adminOrdenServicio' => [
                    'idOrdenServicio'    => $data['idOrdenServicioPadre'],
                    'idGrupoPaciente'    => $data['idGrupoPaciente'],
                    'idEmpresaProveedor' => $idEmpresaProveedor,
                    'idEmpresaCliente'   => $idEmpresaCliente,
                ],
            ],
            'method'   => 'POST',
        ]);

        return json_encode($response_os);
    }

    /****************** PRESTACIONES ******************/

    public function listPrestacionesIndividuales(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerPrestaciones?token=' . $token . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerDetallesOrdenesServicios?token=' . $token . '&idOrden=' . $data['idOrdenServicio'] . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $json = file_get_contents(Veris::BASE_URL . $url);
        $response_detalle = json_decode($json);

        return view('admin.users.settings.add_prestacion_individual')
            ->with('idOrdenServicioPadre', $data['idOrdenServicioPadre'])
            ->with('idOrdenServicio', $data['idOrdenServicio'])
            ->with('razonSocial', $data['razonSocial'])
            ->with('idEmpresa', $data['idEmpresa'])
            ->with('nombreGrupoPaciente', $data['nombreGrupoPaciente'])
            ->with('idGrupoPaciente', $data['idGrupoPaciente'])
            ->with('empresas', $this->getEmpresaArray('P'))
            ->with('prestaciones', (array) $response->listaPrestaciones)
            ->with('detalleOrdenServicio', $response_detalle->detalleOrdenServicio);
    }

    public function storePrestacionesIndividuales(Request $request)
    {
        $data = $request->all();
        $pacientes = explode(',', $data['pacientes_array']);
        $prestaciones = implode(',', $data['prestaciones']) . ',';
        $token = Veris::getToken();
        $url = '/ordenesServicios/adminOrdenServicio';

        foreach ($pacientes as $value) {
            Veris::call([
                'endpoint' => Veris::BASE_URL . $url,
                'token'    => Veris::getToken(),
                'data'     => [
                    'token'              => $token,
                    'adminOrdenServicio' => [
                        'idOrdenServicio'    => $data['idOrdenServicio'],
                        'idGrupoPaciente'    => $data['idGrupoPaciente'],
                        'idUsuario'          => $value,
                        'idEmpresaCliente'   => $data['idEmpresa'],
                        'idPrestacionServicio'=> $prestaciones,
                        'idEmpresaProveedor' => $data['idPrestador'],
                    ],
                ],
                'method'   => 'POST',
            ]);
        }

        return redirect('/admin/ordenes-servicios')->with('flash_message_success', 'Prestaciones individuales asignadas exitosamente');
    }

    public function listPrestaciones(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerPrestaciones?token=' . $token . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.add_prestacion')
            ->with('razonSocial', $data['razonSocial'])
            ->with('idEmpresa', $data['idEmpresa'])
            ->with('idOrdenServicio', $data['idOrdenServicio'])
            ->with('nombreGrupoPaciente', $data['nombreGrupoPaciente'])
            ->with('idGrupoPaciente', $data['idGrupoPaciente'])
            ->with('empresas', $this->getEmpresaArray('P'))
            ->with('prestaciones', (array) $response->listaPrestaciones);
    }

    public function storePrestaciones(Request $request)
    {
        $data = $request->all();
        $prestaciones = implode(',', $data['prestaciones']) . ',';
        $token = Veris::getToken();
        $url = '/ordenesServicios/adminOrdenServicio';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'              => $token,
                'adminOrdenServicio' => [
                    'idOrdenServicio'     => $data['idOrdenServicio'],
                    'idGrupoPaciente'     => $data['idGrupoPaciente'],
                    'idEmpresaCliente'    => $data['idEmpresa'],
                    'idPrestacionServicio'=> $prestaciones,
                    'idEmpresaProveedor'  => $data['idPrestador'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/ordenes-servicios')->with('flash_message_success', 'Prestaciones asignadas exitosamente');
    }

    public function addOrdenServicio()
    {
        return view('admin.users.settings.add_ordenes_servicios')
            ->with('empresas', $this->getEmpresaArray('C'));
    }

    public function storeOrdenServicio(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/crearOrdenesServicio';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'         => $token,
                'ordenServicio' => [
                    'idEstadoServicio'    => $data['idEstadoServicio'],
                    'estado'              => $data['estado'],
                    'idEmpresa'           => $data['idEmpresa'],
                    'tipoChequeo'         => $data['tipoChequeo'],
                    'fechaAtencion'       => $data['fechaAtencion'],
                    'condicionesEspeciales'=> $data['condicionesEspeciales'],
                    'fechaPropuesta'      => $data['fechaPropuesta'],
                ],
            ],
            'method'   => 'POST',
        ]);

        $idOrdenServicioResponse = $response->codigo;
        $file = $request->file('convenio');
        $url = '/ordenesServicios/obtenerRutaArchivo?token=' . $token . '&idOrdenServicio=' . $idOrdenServicioResponse . '&idUsuario=' . $data['idEmpresa'] . '&tipoArchivo=CONVENIOS';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $file_name = $file->getClientOriginalName();
        $file_path = ltrim($response->parametro, '/');
        $file->move($file_path, $file_name);

        $url = '/ordenesServicios/crearConvenio';
        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'    => $token,
                'convenio' => [
                    'idCliente'          => $data['idEmpresa'],
                    'idOrdenServicio'    => $idOrdenServicioResponse,
                    'ruta'               => '/' . $file_path,
                    'nombreArchivo'      => $file_name,
                    'estado'             => $data['estado'],
                    'codigoConvenio'     => $data['codigoConvenio'],
                    'fechaCreacion'      => '',
                    'fechaActualizacion' => '',
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/ordenes-servicios')->with('flash_message_success', 'Orden creada exitosamente');
    }

    public function getOrdenesServicios()
    {
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerOrdenesPadre?token=' . $token . '&paradigmaEmpr=C';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_ordenes_servicios')
            ->with('ordenesServicios', (array) $response->ordenServicio)
            ->with('empresas', $this->getEmpresaArray('C'))
            ->with('estadosServicios', $this->getEstadosServicioArray());
    }

    public function getOrdenesServiciosPadresArray($paradigma)
    {
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerOrdenesPadre?token=' . $token . '&paradigmaEmpr=' . $paradigma;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return (array) $response->ordenServicio;
    }

    public function getOrdenesServiciosPadresClientesArray($paradigma)
    {
        $token = Veris::getToken();
        $idEmpresa = Session::get('user')->idEmpresa;
        if ($idEmpresa == 1) {
            $url = '/ordenesServicios/obtenerOrdenesPadre?token=' . $token . '&paradigmaEmpr=' . $paradigma;
        } else {
            $url = '/ordenesServicios/obtenerOrdenesPadre?token=' . $token . '&paradigmaEmpr=' . $paradigma . '&idEmpresa=' . $idEmpresa;
        }

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return (array) $response->ordenServicio;
    }

    public function getOrdenesServiciosHijos(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerOrdenesServicios?token=' . $token . '&paradigmaEmpr=C&idOrdenServicio=' . $data['idOrdenServicioPadre'];
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return (array) $response->ordenServicio;
    }

    public function getOrdenesServiciosArray($paradigma)
    {
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerOrdenesServicios?token=' . $token . '&paradigmaEmpr=' . $paradigma . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return (array) $response->ordenServicio;
    }

    public function getEstadosServicioArray()
    {
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerEstadosServicio?token=' . $token . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->estadosServicio;
    }

    public function updateOrdenServicio(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/actualizarOrdenesServicio';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'         => $token,
                'ordenServicio' => [
                    'idOrdenServicio'     => $data['idOrdenServicio'],
                    'idEstadoServicio'    => $data['idEstadoServicio'],
                    'estado'              => $data['estado'],
                    'idEmpresa'           => $data['idEmpresa'],
                    'tipoChequeo'         => $data['tipoChequeo'],
                    'fechaAtencion'       => $data['fechaAtencion'],
                    'fechaFin'            => $data['fechaFin'],
                    'condicionesEspeciales'=> $data['condicionesEspeciales'],
                    'fechaPropuesta'      => $data['fechaPropuesta'],
                    'emailContacto'       => $data['emailContacto'],
                    'empresa'             => $data['empresa'],
                    'subOrdenes'          => $data['subOrdenes'],
                    'empresaProveedor'    => $data['empresaProveedor'],
                    'idEmpresaProveedor'  => $data['idEmpresaProveedor'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return $response->mensaje;
    }

    public function getPrestacionesPorPrestador(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerPrestaciones?token=' . $token . '&idProveedor=' . $data['idPrestador'] . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->listaPrestaciones;
    }

    /* Grupo Usuarios */

    public function addGrupoPacientes()
    {
        return view('admin.users.settings.add_grupos_pacientes');
    }

    public function listGrupoPacientes()
    {
        return view('admin.users.settings.list_grupos_pacientes')
            ->with('gruposPacientes', $this->getGruposPacientesArray());
    }

    public function getGrupoPacientes($id)
    {
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerGruposPacientes?token=' . $token . '&idGrupoPaciente=' . $id . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.add_grupos_pacientes')
            ->with('gruposPacientes', $response->gruposPacientes);
    }

    public function storeGrupoPacientes(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/crearGruposPacientes';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'         => $token,
                'grupoPaciente' => [
                    'nombre'          => $data['nombre'],
                    'descripcion'     => $data['descripcion'],
                    'estado'          => $data['estado'],
                    'origen'          => 'WEB',
                    'usuarioCreacion' => Session::get('user')->idUsuario,
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/grupo-pacientes')->with('flash_message_success', 'Grupo de Pacientes creado');
    }

    public function updateGrupoPacientes(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/actualizarGruposPacientes';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'         => $token,
                'grupoPaciente' => [
                    'idGrupoPaciente' => $data['idGrupoPaciente'],
                    'nombre'          => $data['nombre'],
                    'descripcion'     => $data['descripcion'],
                    'estado'          => $data['estado'],
                    'origen'          => 'WEB',
                    'usuarioCreacion' => Session::get('user')->idUsuario,
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/grupo-pacientes')->with('flash_message_success', 'Grupo de Pacientes modificado');
    }

    public function getConvenio(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/ordenesServicios/obtenerConvenios?token=' . $token . '&idCliente=' . $data['idCliente'] . '&idOrdenServicio=' . $data['idOrdenServicio'] . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $res = (array) $response;
        return strtolower($res['convenio']->ruta) . $res['convenio']->nombreArchivo;
    }

    /* Ordenes de Veris */

    public function loginWS()
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => 'https://virtual.veris.com.ec/Verisrest/v1/informeResultados/login',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_HTTPHEADER     => [
                'authorization: Basic d3NhcHBwYXBlcmxlc3M6Q0FTNTc4OWI4Nk1kcjVQYXAzcmwzJCQ=',
                'cache-control: no-cache',
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return null;
        }

        $list = (array) json_decode($response);
        return $list['accesToken'] ?? null;
    }

    public function obtenerResultadosVeris(Request $request)
    {
        $data = $request->all();
        $accesToken = $this->loginWS();

        $url = 'https://virtual.veris.com.ec/Verisrest/v1/informeResultados';
        $method = '/obtenerResultados?arg0=' . $data['codigoConvenio'] . '&arg1=' . $data['numeroIdentificacion'] . '&arg2=' . $data['tipoIdentificacion'];
        $fileUrl = $url . $method;

        $saveTo = public_path('resultados/resultado_' . $data['numeroIdentificacion'] . '.zip');
        File::ensureDirectoryExists(dirname($saveTo));

        $fp = fopen($saveTo, 'w+');
        if ($fp === false) {
            throw new Exception('Could not open: ' . $saveTo);
        }

        $ch = curl_init($fileUrl);
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accesToken]);
        curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            fclose($fp);
            throw new Exception($error);
        }

        curl_close($ch);
        fclose($fp);

        $filename = 'resultado_' . $data['numeroIdentificacion'] . '.zip';

        return Response::make(file_get_contents($saveTo), 200, [
            'Content-Type'        => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function obtenerResultadosVeris2(Request $request)
    {
        $data = $request->all();
        $accesToken = $this->loginWS();

        $url = 'https://virtual.veris.com.ec/Verisrest/v1/informeResultados';
        $method = '/obtenerResultados?arg0=' . $data['codigoConvenio'] . '&arg1=' . $data['numeroIdentificacion'] . '&arg2=' . $data['tipoIdentificacion'];
        $fileUrl = $url . $method;

        $saveTo = public_path('resultados/resultado_' . $data['numeroIdentificacion'] . '.zip');
        File::ensureDirectoryExists(dirname($saveTo));

        $fp = fopen($saveTo, 'w+');
        if ($fp === false) {
            throw new Exception('Could not open: ' . $saveTo);
        }

        $ch = curl_init($fileUrl);
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accesToken]);
        curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            fclose($fp);
            throw new Exception($error);
        }

        curl_close($ch);
        fclose($fp);

        if (!file_exists($saveTo) || filesize($saveTo) == 0) {
            return 0;
        }

        // TODO: Migrar descompresión ZIP a ZipArchive nativo de PHP 8 (Chumper\Zipper no es compatible con Laravel 10)
        return [];
    }

    public function obtenerResultadosVerisRispac(Request $request)
    {
        $data = $request->all();
        $url = 'https://virtual.veris.com.ec/Verisrest/v1/informeResultados';
        $method = '/obtenerResulatdosRispac?codigoConvenio=' . $data['codigoConvenio'] . '&numeroIdentificacion=' . $data['numeroIdentificacion'] . '&codigoTipoIdentificacion=' . $data['tipoIdentificacion'] . '&codigoEmpresa=1&codigoPrestacion=' . $data['codigoPrestacion'] . '&codigoServicio=' . $data['codigoServicio'];

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_PORT           => 8080,
            CURLOPT_URL            => $url . $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                'Accept: */*',
                'Authorization: Bearer eyJhbGciOiJIUzI1NiJ9.eyJqdGkiOiJ2ZXJpcyIsImlhdCI6MTU2Mzg2Mjg1OSwic3ViIjoiUzNudGlyTTFWM1IiLCJpc3MiOiJ3c2FwcHBhcGVybGVzcyIsImV4cCI6MTU2Mzk0OTI1OX0.b32cYrQBKBtPUivUleccdUeHgqG8n6wZawrU-QKnIo8',
                'Cache-Control: no-cache',
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return response()->json(['error' => $err], 500);
        }

        $list = (array) json_decode($response);
        return $list['lista'] ?? [];
    }

    /************* SUCURSALES **************/

    public function obtenerCiudadesArray()
    {
        $token = Veris::getToken();
        $url = '/seguridades/obtenerCiudades?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return (array) $response->ciudad;
    }

    public function sucursal()
    {
        return view('admin.users.settings.add_sucursal')
            ->with('ciudades', $this->obtenerCiudadesArray())
            ->with('empresas', $this->getEmpresaArrayAll());
    }

    public function listSucursal($id)
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerLocalidadesEmpresa?token=' . $token . '&idEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_sucursales')
            ->with('listLocalidadesEmpresa', (array) $response->listLocalidadesEmpresa);
    }

    public function listEmpresaSucursal()
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerEmpresas?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_empresas_sucursales')
            ->with('empresas', (array) $response->empresa);
    }

    public function getSucursal(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/obtenerLocalidadesEmpresa?token=' . $token . '&idEmpresa=' . $data['idEmpresa'] . '&idLocalidadEmpresa=' . $data['idLocalidadEmpresa'];
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.add_sucursal')
            ->with('sucursal', (array) $response->listLocalidadesEmpresa)
            ->with('empresas', $this->getEmpresaArrayAll())
            ->with('ciudades', $this->obtenerCiudadesArray())
            ->with('tipoEmpresa', $this->getTipoEmpresaArray())
            ->with('grupoEmpresa', $this->getGrupoEmpresaArray());
    }

    public function storeSucursal(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/crearLocalidadEmpresa';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'            => $token,
                'localidadEmpresa' => [
                    'idEmpresa'   => $data['idEmpresa'],
                    'idCiudad'    => $data['idCiudad'],
                    'descripcion' => $data['descripcion'],
                    'direccion'   => $data['direccion'],
                    'referencia'  => $data['referencia'],
                    'esMatriz'    => $data['esMatriz'],
                    'latitud'     => $data['latitud'],
                    'longitug'    => $data['longitug'],
                    'estado'      => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/sucursal/' . $data['idEmpresa'])->with('flash_message_success', 'Sucursal creada');
    }

    public function updateSucursal(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/empresa/actualizaLocalidadEmpresa';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'            => $token,
                'localidadEmpresa' => [
                    'idLocalidadEmpresa' => $data['idLocalidadEmpresa'],
                    'idEmpresa'          => $data['idEmpresa'],
                    'idCiudad'           => $data['idCiudad'],
                    'descripcion'        => $data['descripcion'],
                    'direccion'          => $data['direccion'],
                    'referencia'         => $data['referencia'],
                    'esMatriz'           => $data['esMatriz'],
                    'latitud'            => $data['latitud'],
                    'longitug'           => $data['longitug'],
                    'estado'             => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/sucursal/' . $data['idEmpresa'])->with('flash_message_success', 'Sucursal modificada');
    }

    public function getSucursalArray($paradigma)
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerEmpresas?token=' . $token . '&paradigma=' . $paradigma;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->empresa;
    }

    /* Test */

    public function loadPacientesTest()
    {
        // TODO: Migrar lectura de Excel a Maatwebsite\Excel ^3.1 o PhpSpreadsheet
        return [];
    }

    /* Cotizaciones */

    public function listCotizaciones()
    {
        $token = Veris::getToken();
        $url = '/cotizaciones/obtenerCotizacion?fechaInicio=01/01/2014&fechaFin=01/01/2021&token=' . $token . '&rol=CHEQUEOS';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $cotizaciones = $response->respuestaProceso->codigo == 0 ? (array) $response->listaCotizacion : '';
        $estadosCotizaciones = $this->getEstadosCotizacionArray('CHEQUEOS');

        return view('admin.users.settings.list_cotizaciones')
            ->with('estadosCotizaciones', $estadosCotizaciones)
            ->with('cotizaciones', $cotizaciones);
    }

    public function informacionPago($id)
    {
        $token = Veris::getToken();
        $url = '/cotizaciones/obtenerInformacionPago?token=' . $token . '&idCotizacion=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.informacion_pago')
            ->with('idCotizacion', $id)
            ->with('informacionPago', (array) $response->informacionPago);
    }

    public function storeInformacionLogged(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/cotizaciones/creaInformacionPago';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'          => $token,
                'informacionPago'=> [
                    'idinformacionpago'       => '',
                    'idcotizacion'          => $data['idCotizacion'],
                    'prefactura'            => $data['prefactura'],
                    'nombreRespPrefactura'  => $data['nombreRespPrefactura'],
                    'emailRespPrefactura'   => $data['emailRespPrefactura'],
                    'ordenCompra'           => $data['ordenCompra'],
                    'fechaEmisionFactura'   => '',
                    'emisionFactura'        => '',
                    'fechaCorteFacturas'    => $data['fechaCorteFacturas'],
                    'nombreRespFactura'     => $data['nombreRespFactura'],
                    'correoRespFactura'     => $data['correoRespFactura'],
                    'telefRespFactura'      => $data['telefRespFactura'],
                    'dirEntregaFactura'     => $data['dirEntregaFactura'],
                    'nombrePago'            => $data['nombrePago'],
                    'ciudadPago'            => $data['ciudadPago'],
                    'correoRespPago'        => $data['correoRespPago'],
                    'teleRespPago'          => $data['teleRespPago'],
                    'celuRespPago'          => $data['celuRespPago'],
                    'fechasDiasHoraPagos'   => $data['fechasDiasHoraPagos'],
                    'tipoPago'              => $data['tipoPago'],
                    'tipoRetencion'         => $data['tipoRetencion'],
                    'observaciones'         => '',
                    'fechaActFichaEmp'      => '',
                    'modificadoPor'         => '',
                    'nombreAsesor'          => '',
                    'codigoAsesor'          => '',
                    'estado'                => '',
                    'fechaCreacion'         => '',
                    'fechaActualizacion'    => '',
                ],
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo == 0) {
            return redirect('/admin/cotizaciones')->with('flash_message_success', 'Información de pago ingresada correctamente.');
        }

        return redirect('/admin/cotizaciones')->with('flash_message_error', 'Información de pago no ingresada, comuníquese con soporte.');
    }

    public function updateInformacionLogged(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/cotizaciones/actualizaInformacionPago';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'          => $token,
                'informacionPago'=> [
                    'idinformacionpago'       => $data['idinformacionpago'],
                    'idcotizacion'          => $data['idCotizacion'],
                    'prefactura'            => $data['prefactura'],
                    'nombreRespPrefactura'  => $data['nombreRespPrefactura'],
                    'emailRespPrefactura'   => $data['emailRespPrefactura'],
                    'ordenCompra'           => $data['ordenCompra'],
                    'fechaEmisionFactura'   => '',
                    'emisionFactura'        => '',
                    'fechaCorteFacturas'    => $data['fechaCorteFacturas'],
                    'nombreRespFactura'     => $data['nombreRespFactura'],
                    'correoRespFactura'     => $data['correoRespFactura'],
                    'telefRespFactura'      => $data['telefRespFactura'],
                    'dirEntregaFactura'     => $data['dirEntregaFactura'],
                    'nombrePago'            => $data['nombrePago'],
                    'ciudadPago'            => $data['ciudadPago'],
                    'correoRespPago'        => $data['correoRespPago'],
                    'teleRespPago'          => $data['teleRespPago'],
                    'celuRespPago'          => $data['celuRespPago'],
                    'fechasDiasHoraPagos'   => $data['fechasDiasHoraPagos'],
                    'tipoPago'              => $data['tipoPago'],
                    'tipoRetencion'         => $data['tipoRetencion'],
                    'observaciones'         => '',
                    'fechaActFichaEmp'      => '',
                    'modificadoPor'         => '',
                    'nombreAsesor'          => '',
                    'codigoAsesor'          => '',
                    'estado'                => '',
                    'fechaCreacion'         => '',
                    'fechaActualizacion'    => '',
                ],
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo == 0) {
            return redirect('/admin/cotizaciones')->with('flash_message_success', 'Información de pago ingresada correctamente.');
        }

        return redirect('/admin/cotizaciones')->with('flash_message_error', 'Información de pago no ingresada, comuníquese con soporte.');
    }

    public function listCotizacionesVentas()
    {
        $token = Veris::getToken();
        $url = '/cotizaciones/obtenerCotizacion?fechaInicio=01/01/2014&fechaFin=01/01/2021&token=' . $token . '&rol=VENTAS';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $cotizaciones = $response->respuestaProceso->codigo == 0 ? (array) $response->listaCotizacion : '';
        $estadosCotizaciones = $this->getEstadosCotizacionArray('VENTAS');

        return view('admin.users.settings.list_cotizaciones_ventas')
            ->with('estadosCotizaciones', $estadosCotizaciones)
            ->with('cotizaciones', $cotizaciones);
    }

    public function listCotizacionesFinanciero()
    {
        $token = Veris::getToken();
        $url = '/cotizaciones/obtenerCotizacion?fechaInicio=01/01/2014&fechaFin=01/01/2021&token=' . $token . '&rol=FINANCIERO';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $cotizaciones = $response->respuestaProceso->codigo == 0 ? (array) $response->listaCotizacion : '';
        $estadosCotizaciones = $this->getEstadosCotizacionArray('FINANCIERO');

        return view('admin.users.settings.list_cotizaciones_financiero')
            ->with('estadosCotizaciones', $estadosCotizaciones)
            ->with('cotizaciones', $cotizaciones);
    }

    public function updateEstadoCotizacion(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/cotizaciones/actulizarEstadoCotizacion';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'            => $token,
                'idCotizacion'     => $data['idCotizacion'],
                'estado'           => $data['estado'],
                'descripcionMotivo'=> $data['descripcionMotivo'],
            ],
            'method'   => 'POST',
        ]);

        return (array) $response;
    }

    public function formEstadoCotizacionCliente(Request $request)
    {
        $data = $request->all();
        $estadosCotizaciones = $this->getEstadosCotizacionArray('c');
        $valorEstado = '';

        if (isset($data['e']) && $data['e'] == 'N') {
            $valorEstado = 'J';
        }
        if (isset($data['e']) && $data['e'] == 'A') {
            $valorEstado = 'A';
        }

        return view('admin.users.settings.form_estado_cotizacion')
            ->with('estadosCotizaciones', $estadosCotizaciones)
            ->with('idCotizacion', $data['c'])
            ->with('estado', $data['e'])
            ->with('valorEstado', $valorEstado)
            ->with('token', $data['token']);
    }

    public function updateEstadoCotizacionCliente(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/cotizaciones/actulizarEstadoCotizacion';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'            => $token,
                'idCotizacion'     => $data['idCotizacion'],
                'estado'           => $data['estado'],
                'descripcionMotivo'=> $data['descripcionMotivo'],
            ],
            'method'   => 'POST',
        ]);

        $url = '/cotizaciones/obtenerInformacionPago?token=' . $token . '&idCotizacion=' . $data['idCotizacion'];
        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return redirect('/cliente/crear-informacion/' . $data['idCotizacion']);
    }

    public function getEstadosCotizacionArray($rol)
    {
        $token = Veris::getToken();
        $url = '/cotizaciones/obtenerEstadosCotizacion?token=' . $token . '&arg=' . $rol;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return (array) $response;
    }

    public function costosCotizacion($id)
    {
        $url = '/cotizaciones/obtenerCostoServicioPorIdCotizacion?token=123&idCotizacion=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_cotizacion_costo')
            ->with('idCotizacion', $id)
            ->with('costoServicio', (array) $response->costoServicio);
    }

    public function crearCostoCotizacion($id)
    {
        return view('admin.users.settings.add_cotizacion_costo')->with('idCotizacion', $id);
    }

    public function storeCostoCotizacion(Request $request)
    {
        $idUsuarioCreacion = Session::get('user')->idUsuario;
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/cotizaciones/crearCostoServicio';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'          => $token,
                'idCotizacion'   => $data['idCotizacion'],
                'costosServicio' => [
                    'concepto'          => $data['concepto'],
                    'estado'            => $data['estado'],
                    'valor'             => $data['valor'],
                    'moneda'            => $data['moneda'],
                    'idUsuarioCreacion' => $idUsuarioCreacion,
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/cotizaciones/' . $data['idCotizacion'])->with('flash_message_success', 'Costo creado en Cotización');
    }

    public function modificarCostoCotizacion($id)
    {
        $url = '/cotizaciones/obtenerCostoServicioPorId?token=123&idCostoServicio=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $costoServicio = (array) $response->costoServicio;

        return view('admin.users.settings.add_cotizacion_costo')
            ->with('idCotizacion', $costoServicio[0]->idCotizacion)
            ->with('estado', $costoServicio[0]->estado)
            ->with('idCostoServicio', $id)
            ->with('costo', $costoServicio);
    }

    public function updateCostoCotizacion(Request $request)
    {
        $idUsuarioCreacion = Session::get('user')->idUsuario;
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/cotizaciones/actualizarCostoServicio';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'          => $token,
                'costosServicio' => [
                    'idCostoServicio'      => $data['idCostoServicio'],
                    'concepto'             => $data['concepto'],
                    'estado'               => $data['estado'],
                    'valor'                => $data['valor'],
                    'moneda'               => $data['moneda'],
                    'idUsuarioModificacion'=> $idUsuarioCreacion,
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/cotizaciones/' . $data['idCotizacion'])->with('flash_message_success', 'Costo Modificado en Cotización');
    }

    public function ordeneServiciosPorEstado()
    {
        $token = Veris::getToken();
        $idEmpresa = Session::get('user')->idEmpresa;
        $tipoEmpresa = Session::get('tipoEmpresa');

        if ($idEmpresa == 1) {
            $url = '/reportes/faceEstadoAtencion?token=' . $token;
        } else {
            $url = $tipoEmpresa == 'C'
                ? '/reportes/faceEstadoAtencion?token=' . $token . '&idEmpresaCliente=' . $idEmpresa
                : '/reportes/faceEstadoAtencion?token=' . $token . '&idEmpresaProveedor=' . $idEmpresa;
        }

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? (array) $response->lsFaceOrdenesServicio : '';
    }

    public function usuariosPorEmpresa()
    {
        $token = Veris::getToken();
        $idEmpresa = Session::get('user')->idEmpresa;
        $url = '/reportes/totalUserEmpresa?idEstado=A&token=' . $token . '&idEmpresa=' . $idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? $response->parametro : '0';
    }

    public function pacientesPorEmpresa()
    {
        $token = Veris::getToken();
        $idEmpresa = Session::get('user')->idEmpresa;
        $url = '/reportes/totalUserEmpresa?idEstado=P&token=' . $token . '&idEmpresa=' . $idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? $response->parametro : '0';
    }

    public function totalClientesPrestadores(Request $request)
    {
        $data = $request->all();
        $tipoEmpresa = $data['tipoEmpresa'];
        $token = Veris::getToken();
        $url = '/reportes/totalClienteOPrestadores?idEstado=A&token=' . $token . '&paradigma=' . $tipoEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? $response->parametro : '0';
    }

    public function estadoOrdenServicios()
    {
        $ordenesServicios = $this->getOrdenesServiciosArray('C');
        $token = Veris::getToken();
        $list = [];

        foreach ($ordenesServicios as $value) {
            $idOrdenServicioPadre = $value->idOrdenesServicioPadre;
            $empresa = $value->empresa;
            $tipoChequeo = $value->tipoChequeo;
            $empresaProveedor = $value->empresaProveedor;
            $url = '/reportes/estadoAtencionPorOrden?token=' . $token . '&idOrdenServicioPadre=' . $idOrdenServicioPadre;
            $response = Veris::call([
                'endpoint' => Veris::BASE_URL . $url,
                'token'    => Veris::getToken(),
                'method'   => 'GET',
            ]);

            if ($response->respuestaProceso->codigo == 0) {
                $reporte = (array) $response->lsFaceOrdenesServicio;
                if (!empty($reporte)) {
                    $list[] = [
                        'idOrdenServicioPadre' => $idOrdenServicioPadre,
                        'empresa'              => $empresa,
                        'tipoChequeo'          => $tipoChequeo,
                        'empresaProveedor'     => $empresaProveedor,
                        'listadoEstados'       => $reporte,
                    ];
                }
            }
        }

        return $list;
    }

    public function obtenerOrdenesServiciosReporte()
    {
        $idEmpresa = Session::get('user')->idEmpresa;
        $tipoEmpresa = Session::get('tipoEmpresa');

        if ($idEmpresa == 1) {
            $listado = $this->getOrdenesServiciosPadresArray('P');
        } else {
            $listado = $tipoEmpresa == 'C'
                ? $this->getOrdenesServiciosPadresArray('C')
                : $this->getOrdenesServiciosPadresArray('P');
        }

        return (array) $listado;
    }

    public function ordeneServiciosPorEstadoAtencion(Request $request)
    {
        $data = $request->all();
        $idOrden = $data['idOrden'];
        $token = Veris::getToken();
        $url = '/reportes/estadoAtencionPorOrden?token=' . $token . '&idOrdenServicioPadre=' . $idOrden;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? (array) $response->lsFaceOrdenesServicio : '';
    }

    public function ordeneServiciosEvolucion(Request $request)
    {
        $data = $request->all();
        $idOrden = $data['idOrden'];
        $ori_ini = explode('-', $data['ini']);
        $ini = $ori_ini[2] . '/' . $ori_ini[1] . '/' . $ori_ini[0];
        $ori_fin = explode('-', $data['fin']);
        $fin = $ori_fin[2] . '/' . $ori_fin[1] . '/' . $ori_fin[0];
        $token = Veris::getToken();

        $url = '/reportes/evolucionAtencioXOrden?token=' . $token . '&idOrdenServicioPadre=' . $idOrden . '&fechaInicio=' . $ini . '&fechaFin=' . $fin;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->respuestaProceso->codigo == 0 ? (array) $response->objEvolucionAtenReportComparative : '';
    }

    /* Prestaciones */

    public function storePacientesPrestaciones(Request $request)
    {
        $data = $request->all();
        $listPacientes = explode('|.', substr($data['pacientes_array'], 0, -1));
        $listado = [];

        foreach ($listPacientes as $value) {
            $item = explode(',', $value);
            $listado[] = [
                'idUsuarioEmpresa'   => $item[0],
                'idEmpresa'          => $item[1],
                'idUsuario'          => $item[2],
                'nombreUsuario'      => $item[3],
                'idGrupoPacientes'   => $item[4],
                'nombreGrupo'        => $item[5],
                'idPrestacionServicio'=> $item[6],
                'idPrestacion'       => $item[7],
                'nombrePrestacion'   => $item[8],
                'idServicio'         => $item[9],
                'nombreServicio'     => $item[10],
                'region'             => $item[11],
                'idPrestador'        => $data['idPrestador'],
                'nombrePrestador'    => $data['nombrePrestador'],
                'mensaje'            => '',
            ];
        }

        $token = Veris::getToken();
        $usuarioSistema = Session::get('user')->idUsuario;
        $url = '/planificacion/generacionOrdenXCotizacion';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'            => $token,
                'codigoCotizacion' => $data['idCotizacion'],
                'idOrden'          => $data['idOrden'],
                'usuarioSistema'   => $usuarioSistema,
                'lsLista'          => $listado,
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/ordenes-servicios/')->with('flash_message_success', 'Prestador asignado a Grupo de Pacientes');
    }

    public function listPrestacionesCreadas()
    {
        $url = '/prestaciones/obtenerPrestacion?token=123';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_prestaciones')
            ->with('listadoPrestaciones', (array) $response->listaPrestaciones);
    }

    public function newPrestacion()
    {
        return view('admin.users.settings.create_prestacion');
    }

    public function getPrestacionCreada($id)
    {
        $url = '/prestaciones/obtenerPrestacion?token=123&idPrestacion=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.create_prestacion')
            ->with('prestacion', (array) $response->listaPrestaciones);
    }

    public function storePrestacionCreada(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/prestaciones/crearPrestacion';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'      => $token,
                'prestacion' => [
                    'codigoPrestacion'   => $data['codigoPrestacion'],
                    'descripcion'        => $data['descripcion'],
                    'esProcedimiento'    => $data['esProcedimiento'],
                    'esProductoComercial'=> $data['esProductoComercial'],
                    'esFarmaco'          => $data['esFarmaco'],
                    'esArticulo'         => $data['esArticulo'],
                    'esPerfil'           => $data['esPerfil'],
                    'codigoCpt'          => $data['codigoCpt'],
                    'aplicaIVA'          => $data['aplicaIVA'],
                    'aplicaTarifario'    => $data['aplicaTarifario'],
                    'esLaboratorio'      => $data['esLaboratorio'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/prestaciones-creadas')->with('flash_message_success', 'Prestación creada exitosamente');
    }

    public function updatePrestacionCreada(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/prestaciones/actualizarPrestacion';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'      => $token,
                'prestacion' => [
                    'idPrestacion'       => $data['idPrestacion'],
                    'codigoPrestacion'   => $data['codigoPrestacion'],
                    'descripcion'        => $data['descripcion'],
                    'esProcedimiento'    => $data['esProcedimiento'],
                    'esProductoComercial'=> $data['esProductoComercial'],
                    'esFarmaco'          => $data['esFarmaco'],
                    'esArticulo'         => $data['esArticulo'],
                    'esPerfil'           => $data['esPerfil'],
                    'codigoCpt'          => $data['codigoCpt'],
                    'aplicaIVA'          => $data['aplicaIVA'],
                    'aplicaTarifario'    => $data['aplicaTarifario'],
                    'esLaboratorio'      => $data['esLaboratorio'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/prestaciones-creadas')->with('flash_message_success', 'Prestación actualizada exitosamente');
    }

    /* Unidades de Servicios */

    public function listUnidadesServicios()
    {
        $url = '/prestaciones/obtenerUnidadServicio?token=123';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.list_unidades_servicio')
            ->with('unidadServicio', (array) $response->unidadServicio);
    }

    public function getUnidadServicio($id)
    {
        $url = '/prestaciones/obtenerUnidadServicio?token=123&idUnidadServicio=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.settings.create_unidad_servicio')
            ->with('unidad', (array) $response->unidadServicio)
            ->with('unidadServiciosPadres', $this->getUnidadesServiciosPadreArray());
    }

    public function newUnidadServicio()
    {
        return view('admin.users.settings.create_unidad_servicio')
            ->with('unidadServiciosPadres', $this->getUnidadesServiciosPadreArray());
    }

    public function getUnidadesServiciosPadreArray()
    {
        $url = '/prestaciones/obtenerUnidadServicio?token=123';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $unidadServicio = (array) $response->unidadServicio;
        $unidadServiciosPadres = [];
        foreach ($unidadServicio as $value) {
            $unidadServiciosPadres[] = [
                'codigoServicio' => $value->codigoServicio,
                'nombreServicio' => $value->nombreServicio,
            ];
        }

        return $unidadServiciosPadres;
    }

    public function storeUnidadServicio(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/prestaciones/crearUnidadServicio';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'          => $token,
                'unidadServicio' => [
                    'codigoServicio'     => $data['codigoServicio'],
                    'codigoServicioPadre'=> $data['codigoServicioPadre'],
                    'nombreServicio'     => $data['nombreServicio'],
                    'esTipoSubtipoHisisis'=> $data['esTipoSubtipoHisisis'],
                    'codigoHisisis'      => $data['codigoHisisis'],
                    'estado'             => $data['estado'],
                    'ordenInforme'       => $data['ordenInforme'],
                    'esFinal'            => $data['esFinal'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/unidades-servicios')->with('flash_message_success', 'Unidad de Servicio creada exitosamente');
    }

    public function updateUnidadServicio(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/prestaciones/actualizarUnidadServicio';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'          => $token,
                'unidadServicio' => [
                    'idUnidadServicio'   => $data['idUnidadServicio'],
                    'codigoServicio'     => $data['codigoServicio'],
                    'codigoServicioPadre'=> $data['codigoServicioPadre'],
                    'nombreServicio'     => $data['nombreServicio'],
                    'esTipoSubtipoHisisis'=> $data['esTipoSubtipoHisisis'],
                    'codigoHisisis'      => $data['codigoHisisis'],
                    'estado'             => $data['estado'],
                    'ordenInforme'       => $data['ordenInforme'],
                    'esFinal'            => $data['esFinal'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/unidades-servicios')->with('flash_message_success', 'Unidad de Servicio actualizada exitosamente');
    }

    /* Prestaciones Servicios */

    public function listPrestacionesServicios()
    {
        return view('admin.users.settings.list_prestaciones_servicio_proveedor')
            ->with('proveedores', $this->getEmpresaArray('P'));
    }

    public function listPrestacionesServiciosPorPrestador($id)
    {
        $url = '/prestaciones/obtenerPrestacionServicio?token=123&idProveedor=1';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $prestacionesServicio = (array) $response->prestacionesServicio;

        $url = '/prestaciones/obtenerTramaPrestacionServicio?token=123&idProveedor=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $marked = ltrim($response->parametro, ',');
        $empresa = (array) $this->getEmpresaArrayById($id);

        return view('admin.users.settings.list_prestaciones_servicio')
            ->with('idEmpresa', $empresa[0]->idEmpresa)
            ->with('razonSocial', $empresa[0]->razonSocial)
            ->with('marcados', $marked)
            ->with('prestacionesServicio', $prestacionesServicio);
    }

    public function asignarPrestacionesServiciosPorPrestador(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/prestaciones/insertarPrestacionServicio';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'              => $token,
                'prestacionServicio' => [
                    'proveedorId'         => $data['idProveedor'],
                    'idTramaPrestaciones' => $data['idTramaPrestaciones'],
                ],
            ],
            'method'   => 'POST',
        ]);

        return redirect('/admin/prestaciones-servicios')->with('flash_message_success', 'Prestaciones asignadas a Prestador exitosamente');
    }

    /* Power BI */

    public function showCredencialesPowerBI()
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerReportes?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.powerbi.list_credenciales')
            ->with('listCredenciales', $response->listaReportesDash);
    }

    public function agregarCredencialPowerBI()
    {
        return view('admin.users.powerbi.add_credenciales');
    }

    public function getCredencialPowerBI($id)
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerReportes?token=' . $token . '&idReporte=' . urlencode($id);
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.powerbi.add_credenciales')
            ->with('credencial', $response->listaReportesDash);
    }

    public function storeCredencialPowerBI(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/DashboardBi/crearReportes';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'        => $token,
                'reportesDash' => [
                    'idReporte'      => $data['reportId'],
                    'nombre'         => $data['nombreReporte'],
                    'accion'         => 'V',
                    'estado'         => $data['estado'],
                    'idUsuario'      => Session::get('user')->idUsuario,
                    'embedToken'     => '',
                    'embedUrl'       => $data['embedUrl'],
                    'groupId'        => $data['groupId'],
                    'fechaCaducidad' => '',
                ],
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo != 0) {
            $mensaje = $response->respuestaProceso->mensaje;
            $type = 'flash_message_error';
        } else {
            $mensaje = 'Credencial Creada exitosamente';
            $type = 'flash_message_success';
        }

        return redirect('/admin/credenciales-powerbi')->with($type, $mensaje);
    }

    public function updateCredencialPowerBI(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/DashboardBi/actualizaReportes';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'        => $token,
                'reportesDash' => [
                    'idReporte'      => $data['reportId'],
                    'nombre'         => $data['nombreReporte'],
                    'accion'         => 'E',
                    'estado'         => $data['estado'],
                    'idUsuario'      => Session::get('user')->idUsuario,
                    'embedToken'     => '',
                    'embedUrl'       => $data['embedUrl'],
                    'groupId'        => $data['groupId'],
                    'fechaCaducidad' => '',
                ],
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo != 0) {
            $mensaje = $response->respuestaProceso->mensaje;
            $type = 'flash_message_error';
        } else {
            $mensaje = 'Credencial Modificada exitosamente';
            $type = 'flash_message_success';
        }

        return redirect('/admin/credenciales-powerbi')->with($type, $mensaje);
    }

    public function showTabReportesPowerBI()
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerReportesXRol?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $listReportes = $response->listaRoles;
        $arrRep = [];

        foreach ($listReportes as $value) {
            if ($value->listaReporteRoles != []) {
                foreach ($value->listaReporteRoles as $v) {
                    $v->rol = $value->nombre;
                    $v->descripcion = $value->descripcion;
                    $arrRep[] = $v;
                }
            }
        }

        $listTabs = [];
        foreach ($arrRep as $value) {
            $url = '/DashboardBi/obtenerTabs?token=' . $token . '&idRolReporte=' . $value->idRolReporte . '&idTab=0';
            $response = Veris::call([
                'endpoint' => Veris::BASE_URL . $url,
                'token'    => Veris::getToken(),
                'method'   => 'GET',
            ]);

            if ($response != []) {
                foreach ($response->tab as $v) {
                    $v->rol = $value->rol;
                    $v->descripcion = $value->descripcion;
                    $listTabs[] = $v;
                }
            }
        }

        return view('admin.users.powerbi.list_tab_reportes')->with('listReportes', $listTabs);
    }

    public function agregarTabReportePowerBI()
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerReportesXRol?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $listReportes = $response->listaRoles;
        $arrRep = [];

        foreach ($listReportes as $value) {
            if ($value->listaReporteRoles != []) {
                foreach ($value->listaReporteRoles as $v) {
                    $v->rol = $value->nombre;
                    $v->descripcion = $value->descripcion;
                    $arrRep[] = $v;
                }
            }
        }

        return view('admin.users.powerbi.add_tab_reporte')->with('listAsignaciones', $arrRep);
    }

    public function getTabReportePowerBI($ids)
    {
        $data = explode('-', $ids);
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerTabs?token=' . $token . '&idRolReporte=' . $data[1] . '&idTab=' . $data[0];
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $tab = $response->tab;

        $url = '/DashboardBi/obtenerReportesXRol?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $listReportes = $response->listaRoles;
        $arrRep = [];

        foreach ($listReportes as $value) {
            if ($value->listaReporteRoles != []) {
                foreach ($value->listaReporteRoles as $v) {
                    $v->rol = $value->nombre;
                    $v->descripcion = $value->descripcion;
                    $arrRep[] = $v;
                }
            }
        }

        return view('admin.users.powerbi.add_tab_reporte')
            ->with('listAsignaciones', $arrRep)
            ->with('tab', $tab);
    }

    public function storeTabReportePowerBI(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/DashboardBi/crearTab';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token' => $token,
                'tab'   => [
                    'idRolReporte'    => $data['idRolReporte'],
                    'nombre'          => $data['nombreTab'],
                    'usuarioCreacion' => Session::get('user')->idUsuario,
                ],
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo != 0) {
            $mensaje = $response->mensaje;
            $type = 'flash_message_error';
        } else {
            $mensaje = 'Tab Creado exitosamente';
            $type = 'flash_message_success';
        }

        return redirect('/admin/tab-reportes-powerbi')->with($type, $mensaje);
    }

    public function updateTabReportePowerBI(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();
        $url = '/DashboardBi/actualizaTab';

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token' => $token,
                'tab'   => [
                    'idTab'           => $data['idTab'],
                    'idRolReporte'    => $data['idRolReporte'],
                    'nombre'          => $data['nombreTab'],
                    'usuarioCreacion' => Session::get('user')->idUsuario,
                    'estado'          => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo != 0) {
            $mensaje = $response->mensaje;
            $type = 'flash_message_error';
        } else {
            $mensaje = 'Tab Creado exitosamente';
            $type = 'flash_message_success';
        }

        return redirect('/admin/tab-reportes-powerbi')->with($type, $mensaje);
    }

    public function showReportesAsignadosPowerBI()
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerReportesXRol?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $listReportes = $response->listaRoles;
        $arrRep = [];
        $listIds = [];

        foreach ($listReportes as $value) {
            foreach ($value->listaReporteRoles as $v) {
                if (!in_array($value->idRol, $listIds)) {
                    $listIds[] = $value->idRol;
                    $v->rol = $value->nombre;
                    $v->descripcion = $value->descripcion;
                    $arrRep[] = $value;
                }
            }
        }

        return view('admin.users.powerbi.list_asignaciones')
            ->with('listAsignaciones', $arrRep);
    }

    public function asignarReportePowerBI()
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerReportes?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.powerbi.add_asignacion')
            ->with('listCredenciales', $response->listaReportesDash)
            ->with('roles', $this->getRolesArray());
    }

    public function getAsignarReportePowerBI($id)
    {
        $data = explode('.', $id);
        $token = Veris::getToken();

        $url = '/DashboardBi/obtenerReportes?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);
        $listCredenciales = $response->listaReportesDash;

        $url = '/DashboardBi/obtenerReportesXRol?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);
        $listRolesAsociados = $response->listaRoles;

        foreach ($listRolesAsociados as $value) {
            if ($value->listaReporteRoles != []) {
                foreach ($value->listaReporteRoles as $v) {
                    if ($v->idRolReporte == $data[0] && $v->idRol == $data[1] && $v->idReporte == $data[2]) {
                        return view('admin.users.powerbi.add_asignacion')
                            ->with('listCredenciales', $listCredenciales)
                            ->with('asignacion', $v)
                            ->with('roles', $this->getRolesArray());
                    }
                }
            }
        }

        return redirect('/admin/asignacion-reportes-powerbi')
            ->with('flash_message_error', 'Rol asociado a Reporte no encontrado');
    }

    public function storeReporteAsignadoPowerBI(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();

        $url = '/DashboardBi/obtenerReportes?token=' . $token . '&idReporte=' . urlencode($data['idReporte']);
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);
        $nombre = $response->listaReportesDash[0]->nombre;

        $url = '/DashboardBi/creaReportesXRol';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'        => $token,
                'reporteRoles' => [
                    'idRol'     => (int) $data['idRol'],
                    'idReporte' => $data['idReporte'],
                    'nombre'    => $nombre,
                    'idUsuario' => Session::get('user')->idUsuario,
                ],
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo != 0) {
            $mensaje = $response->mensaje . ' - ' . $response->causa;
            $type = 'flash_message_error';
        } else {
            $mensaje = 'Reporte asignado a Rol Creado exitosamente';
            $type = 'flash_message_success';
        }

        return redirect('/admin/asignacion-reportes-powerbi')->with($type, $mensaje);
    }

    public function updateReporteAsignadoPowerBI(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();

        $url = '/DashboardBi/obtenerReportes?token=' . $token . '&idReporte=' . urlencode($data['idReporte']);
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);
        $nombre = $response->listaReportesDash[0]->nombre;

        $url = '/DashboardBi/actualizaReportesXRol';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'        => $token,
                'reporteRoles' => [
                    'idRolReporte' => (int) $data['idRolReporte'],
                    'idRol'        => (int) $data['idRol'],
                    'idReporte'    => $data['idReporte'],
                    'nombre'       => $nombre,
                    'idUsuario'    => Session::get('user')->idUsuario,
                    'estado'       => $data['estado'],
                ],
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo != 0) {
            $mensaje = $response->mensaje . ' - ' . $response->causa;
            $type = 'flash_message_error';
        } else {
            $mensaje = 'Reporte asignado a Rol Modificado exitosamente';
            $type = 'flash_message_success';
        }

        return redirect('/admin/asignacion-reportes-powerbi')->with($type, $mensaje);
    }

    public function showBrokersPowerById()
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerBrokers?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.powerbi.list_brokers')
            ->with('listBrokers', $response->usuarios);
    }

    public function getBrokerPowerById($id)
    {
        $ids = explode('-', $id);
        $idBroker = $ids[0];
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerEmpresasXBroker?token=' . $token . '&idBroker=' . $idBroker . '&idEmpresa=0';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if ($response->respuestaProceso->codigo != 0) {
            return redirect('/admin/brokers')->with('flash_message_error', 'Broker no encontrado');
        }

        return view('admin.users.powerbi.broker')
            ->with('idBroker', $idBroker)
            ->with('listaGrupoEmpresa', $response->listaGrupoEmpresa);
    }

    public function addBrokerPowerBI($id)
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerBrokers?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if (!is_null($response) && $response->respuestaProceso->codigo == 0) {
            $usuarios = $response->usuarios;
        } else {
            return redirect('/admin/brokers')->with('flash_message_error', 'Broker no encontrado');
        }

        $url = '/DashboardBi/obtenerEmpresasXBroker?token=' . $token . '&idBroker=' . $id . '&idEmpresa=0';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $listadoEmpresasAsignadas = [];
        foreach ($response->listaGrupoEmpresa as $value) {
            foreach ($value->listaEmpresa as $v) {
                $listadoEmpresasAsignadas[] = $v->idEmpresa;
            }
        }

        $url = '/empresa/obtenerGrupoEmpresas?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.powerbi.add_broker')
            ->with('listadoEmpresasAsignadas', implode(',', $listadoEmpresasAsignadas))
            ->with('grupoEmpresa', $response->grupoEmpresa)
            ->with('empresas', $this->getEmpresaArrayAll())
            ->with('idUsuario', $id)
            ->with('usuarios', $usuarios);
    }

    public function storeBrokerAsignadoPowerBI(Request $request)
    {
        $data = $request->all();
        $token = Veris::getToken();

        $tipo = $data['tipoAsignacion'];
        if ($tipo == 1) {
            $idGrupoEmpresa = implode(',', $data['grupoEmpresa']);
            $idEmpresas = null;
        } else {
            $idGrupoEmpresa = null;
            $idEmpresas = implode(',', $data['idEmpresa']);
        }

        $tipoUsuario = $data['tipoUsuario'];
        if ($tipoUsuario == 'individual') {
            $idEmpresaBroker = null;
            $idBroker = $data['idUsuario'];
        } else {
            $idEmpresaBroker = $data['idEmpresaBroker'];
            $idBroker = null;
        }

        $url = '/DashboardBi/asignaEmpresasBroker';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'           => $token,
                'idGrupoEmpresa'  => $idGrupoEmpresa,
                'idEmpresas'      => $idEmpresas,
                'idEmpresaBroker' => $idEmpresaBroker,
                'idBroker'        => $idBroker,
                'usuario'         => Session::get('user')->idUsuario,
            ],
            'method'   => 'POST',
        ]);

        if ($response->codigo != 0) {
            $redirect = $tipoUsuario == 'individual' ? '/admin/brokers' : '/admin/aseguradora-brokers';
            return redirect($redirect)->with('flash_message_error', $response->causa);
        }

        $redirect = $tipoUsuario == 'individual' ? '/admin/brokers' : '/admin/aseguradora-brokers';
        return redirect($redirect)->with('flash_message_success', 'Empresa asignada a Broker exitosamente');
    }

    public function updateBrokerAsignadoPowerBI(Request $request)
    {
    }

    public function obtenerEmpresasByCodigoGrupo($id)
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerGrupoEmpresas?token=' . $token . '&idGrupoEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $empresasList = [];
        if ($response->grupoEmpresa != []) {
            $idGrupoEmpresa = $response->grupoEmpresa[0]->idGrupoEmpresa;
            $empresas = $this->getEmpresaArrayAll();

            foreach ($empresas as $value) {
                if ($value->idGrupoempresa == $idGrupoEmpresa) {
                    $empresasList[] = $value;
                }
            }
        }

        return $empresasList;
    }

    public function obtenerSucursalesByCodigoEmpresa($id)
    {
        $token = Veris::getToken();
        $url = '/empresa/obtenerLocalidadesEmpresa?token=' . $token . '&idEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->listLocalidadesEmpresa;
    }

    public function showBrokersByAseguradora()
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerAseguradoras?token=' . $token . '&idEmpresa=0';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if ($response->respuestaProceso->codigo != 0) {
            return redirect('/')->with('flash_message_error', 'Aseguradora no encontrada');
        }

        return view('admin.users.powerbi.list_aseguradoras')
            ->with('listAseguradoras', $response->empresa);
    }

    public function getBrokerAseguradoraPowerById($id)
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerEmpresasXBroker?token=' . $token . '&idBroker=0&idEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if ($response->respuestaProceso->codigo != 0) {
            return redirect('/admin/aseguradora-brokers')->with('flash_message_error', 'Aseguradora Broker no encontrado');
        }

        return view('admin.users.powerbi.aseguradora')
            ->with('idEmpresa', $id)
            ->with('listaGrupoEmpresa', $response->listaGrupoEmpresa);
    }

    public function addAseguradoraPowerBI($id)
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerAseguradoras?token=' . $token . '&idEmpresa=0';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        if (!is_null($response) && $response->respuestaProceso->codigo == 0) {
            $aseguradoras = $response->empresa;
            $existeAseguradora = false;
            foreach ($aseguradoras as $value) {
                if ($id == $value->idEmpresa) {
                    $existeAseguradora = true;
                }
            }
            if (!$existeAseguradora) {
                return redirect('/admin/aseguradora-brokers')->with('flash_message_error', 'Aseguradora no encontrada');
            }
        } else {
            return redirect('/admin/aseguradora-brokers')->with('flash_message_error', 'Aseguradora no encontrada');
        }

        $url = '/DashboardBi/obtenerEmpresasXBroker?token=' . $token . '&idBroker=0&idEmpresa=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $listadoEmpresasAsignadas = [];
        foreach ($response->listaGrupoEmpresa as $value) {
            foreach ($value->listaEmpresa as $v) {
                $listadoEmpresasAsignadas[] = $v->idEmpresa;
            }
        }

        $url = '/empresa/obtenerGrupoEmpresas?token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.users.powerbi.add_aseguradora')
            ->with('listadoEmpresasAsignadas', implode(',', $listadoEmpresasAsignadas))
            ->with('aseguradoras', $aseguradoras)
            ->with('grupoEmpresa', $response->grupoEmpresa)
            ->with('empresas', $this->getEmpresaArrayAll())
            ->with('idEmpresaBroker', $id);
    }
}
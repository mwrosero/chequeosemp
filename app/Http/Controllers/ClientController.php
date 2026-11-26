<?php

namespace App\Http\Controllers;

use App\Models\Veris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ClientController extends Controller
{
    public function index()
    {
    }

    public function listClients()
    {
        return view('admin.clientes.listado_clientes');
    }

    public function newClient()
    {
        return view('admin.clientes.nuevo_cliente');
    }

    public function resultados(Request $request)
    {
        $adminController = app(AdminController::class);
        $empresas = $adminController->getEmpresaArray('C');
        $ordenesServicios = $adminController->getOrdenesServiciosArray('C');
        $estadosServicios = $adminController->getEstadosServicioArray();

        return view('admin.clientes.resultados')
            ->with('ordenesServicios', $ordenesServicios)
            ->with('empresas', $empresas)
            ->with('estadosServicios', $estadosServicios);
    }

    public function getResultados($id, Request $request)
    {
        $token = '123';
        $url = '/ordenesServicios/obtenerDetallesOrdenesServicios?token=' . $token . '&idOrden=' . $id . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $json = file_get_contents(Veris::BASE_URL . $url);
        $response = json_decode($json);
        $estadosServicios = app(AdminController::class)->getEstadosServicioArray();

        return view('admin.clientes.resultados_convenio')
            ->with('detalleOrdenServicio', $response->detalleOrdenServicio)
            ->with('estadosServicios', $estadosServicios);
    }

    public function getResultados2($id, Request $request)
    {
        $token = '123';
        $url = '/ordenesServicios/obtenerDetallesOrdenesServicios?token=' . $token . '&idOrden=' . $id . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $json = file_get_contents(Veris::BASE_URL . $url);
        $response = json_decode($json);

        $estadosServicios = app(AdminController::class)->getEstadosServicioArray();
        $reporte = app(ServiceProviderController::class)->reporteAtencionesPorOrden($id);

        return view('admin.clientes.resultados_convenio_2')
            ->with('reporte', $reporte)
            ->with('detalleOrdenServicio', $response->detalleOrdenServicio)
            ->with('estadosServicios', $estadosServicios);
    }

    public function obtenerListadoPacientesOrden__(Request $request)
    {
        $data = $request->all();
        $idOrdenServicio = $data['idOrdenServicio'];
        $tipoOrden = $data['idOrdenServicioPadre'] != 0 ? 'HIJO' : 'PADRE';

        $token = '123';
        $url = '/ordenesServicios/obtenerReportePaciente?token=' . $token . '&idOrdenServicio=' . $idOrdenServicio . '&tipo_orden=' . $tipoOrden . '&rangoIni=1&rangoFin=10';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $rows = $response->reporteOrdenServicio;

        // TODO: Migrar exportación Excel a Maatwebsite\Excel ^3.1 o PhpSpreadsheet
        return response()->json($rows);
    }

    public function obtenerListadoPacientesOrden(Request $request)
    {
        $data = $request->all();
        $idOrdenServicio = $data['idOrdenServicio'];
        $tipoOrden = $data['idOrdenServicioPadre'] != 0 ? 'HIJO' : 'PADRE';

        $token = '123';
        $url = '/ordenesServicios/obetOrdenesPacientesCab?token=' . $token . '&idOrdenServicio=' . $idOrdenServicio . '&tipo_orden=' . $tipoOrden;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $total = (array) $response->reporteOrdenPacienteCab;
        $cantidad_total = $total['cantidadTotalRegistros'];
        $porPagina = $total['numeroRegistroXPaginas'];

        $listadoPacientes = [];
        $inicial = 0;
        $salto = $porPagina;
        if ($cantidad_total < $salto) {
            $salto = $cantidad_total;
        }
        $limite = $cantidad_total;

        for ($i = $inicial; $i < $limite; $i = $i + $salto) {
            $minimo = ($i + 1);
            $maximo = ($i + $salto);
            $list = $this->iterateArray($idOrdenServicio, $tipoOrden, $minimo, $maximo);
            foreach ($list as $value) {
                $listadoPacientes[] = [
                    'empresaCliente'   => $value->empresaCliente,
                    'empresaProveedor' => $value->empresaProveedor,
                    'tipoChequeo'      => $value->tipoChequeo,
                    'idEmpresaCliente' => $value->idEmpresaCliente,
                    'nombres'          => $value->primerNombre,
                    'descripcion'      => $value->descripcion,
                    'estadoAtencion'   => $value->estadoAtencion,
                ];
            }
        }

        // TODO: Migrar exportación Excel (.xlsx) a Maatwebsite\Excel ^3.1 o PhpSpreadsheet
        return response()->json($listadoPacientes);
    }

    public function iterateArray($idOrdenServicio, $tipoOrden, $minimo, $maximo)
    {
        $token = '123';
        $url = '/ordenesServicios/obtenerReportePaciente?token=' . $token . '&idOrdenServicio=' . $idOrdenServicio . '&tipo_orden=' . $tipoOrden . '&rangoIni=' . $minimo . '&rangoFin=' . $maximo;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return (array) $response->reporteOrdenServicio;
    }

    public function listCotizacionesClientes()
    {
        $token = '123';
        $url = '/cotizaciones/obtenerCotizacion?fechaInicio=01/01/2014&fechaFin=01/01/2021&token=' . $token . '&rol=CHEQUEOS';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $cotizaciones = $response->respuestaProceso->codigo == 0 ? (array) $response->listaCotizacion : '';
        $estadosCotizaciones = app(AdminController::class)->getEstadosCotizacionArray('c');

        return view('admin.clientes.list_cotizaciones_cliente')
            ->with('estadosCotizaciones', $estadosCotizaciones)
            ->with('cotizaciones', $cotizaciones);
    }

    public function ingresarInformacion($id)
    {
        $token = '123';
        $url = '/cotizaciones/obtenerInformacionPago?token=' . $token . '&idCotizacion=' . $id;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.clientes.crear_informacion')
            ->with('idCotizacion', $id)
            ->with('informacionPago', (array) $response->informacionPago);
    }

    public function storeInformacion(Request $request)
    {
        $data = $request->all();
        $token = '123';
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
            return '<h1>Información ingresada correctamente.</h1>';
        }

        return '<h1>Información no ingresada, comuníquese con un asesor.</h1>';
    }

    public function updateInformacion(Request $request)
    {
        $data = $request->all();
        $token = '123';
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
            return '<h1>Información modificada correctamente.</h1>';
        }

        return '<h1>Información no ingresada, comuníquese con un asesor.</h1>';
    }

    public function addEmpleadoRegresoLaboral()
    {
        return view('admin.clientes.agregar_regreso_laboral_individual');
    }

    public function showEmpleadoRegresoLaboral($id)
    {
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        $codigoConvenio = $listConvenios->lsConvenios[0]->codigoConvenio;
        $listEmpleados = json_decode($this->obtenerEmpleadoPhantom($codigoConvenio, $id));

        if (isset($listEmpleados->codigo) && $listEmpleados->codigo == '50') {
            $listEmpleados = [];
        } else {
            $listEmpleados = $listEmpleados->lsAfiliados;
        }

        return view('admin.clientes.agregar_regreso_laboral_individual')
            ->with('empleado', $listEmpleados);
    }

    public function addEmpleadosRegresoLaboral()
    {
        return view('admin.clientes.agregar_regreso_laboral');
    }

    public function storeEmpleadoRegresoLaboral(Request $request)
    {
        $value = $request->all();
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        $usuarioSistema = Session::get('user')->idUsuario;
        $listado = [];
        $fIC = explode('-', $listConvenios->lsConvenios[0]->fechaInicioConvenio);
        $fFC = explode('-', $listConvenios->lsConvenios[0]->fechaFinConvenio);

        $listado[] = [
            'numeroIdentificacion'      => $value['numero_identificacion'],
            'codigoTipoIdentificacion'  => $value['tipo_identificacion'],
            'codigoConvenio'            => $listConvenios->lsConvenios[0]->codigoConvenio,
            'codigoEmpresa'             => $listConvenios->lsConvenios[0]->codigoEmpresa,
            'codigoCliente'             => $listConvenios->lsConvenios[0]->codigoCliente,
            'codigoEntidadAfiliado'     => $listConvenios->lsConvenios[0]->codigoEntidadAfiliado,
            'fechaInicioConvenio'       => $fIC[2] . '/' . $fIC[1] . '/' . $fIC[0],
            'fechaFinConvenio'          => $fFC[2] . '/' . $fFC[1] . '/' . $fFC[0],
            'primerNombre'              => $value['primer_nombre'],
            'segundoNombre'             => $value['segundo_nombre'],
            'primerApellido'            => $value['primer_apellido'],
            'segundoApellido'           => $value['segundo_apellido'],
            'sexo'                      => preg_replace('/\s+/', '', $value['sexo']),
            'fechaNacimiento'           => $value['fechaNacimiento'],
            'estadoCivil'               => preg_replace('/\s+/', '', $value['estado_civil']),
            'telefono'                  => $value['telefono'],
            'mail'                      => $value['correo_colaborador'],
            'telefonoMovil'             => $value['telefono_movil'],
            'nombreCargoAfiliado'       => $value['cargo_ciuo'],
            'localidadAsignacion'       => $value['localidad_asignacion'],
            'areaTrabajo'               => $value['area_trabajo'],
            'nombreCiudadAfiliado'      => $value['ciudad'],
            'nombreResponsableSso'      => $value['nombre_responsable_sso'],
            'mailRespSso'               => $value['correo_sso'],
            'responsableTrabajoSocial'  => $value['nombre_responsable_trabajo_social'],
            'mailTrabajoSso'            => $value['correo_trabajo_social'],
            'jefeInmediato'             => $value['nombre_jefe_inmediato'],
            'cargoJefeInmediato'        => $value['cargo_jefe_inmediato'],
            'correoJefeInmediato'       => $value['correo_jefe_inmediato'],
            'esWhatsapp'                => $value['whatsapp'],
            'estadoEncuesta'            => 'I',
        ];

        $listadoJson = json_encode($listado);
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/insertUpdateAfiliadosCliente?arg0=' . $usuarioSistema;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $listadoJson,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);
        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Empleado Agregado a la base correctamente.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = '';
            if (isset($result['error'])) {
                $msg .= $result['error'];
            }
            if (isset($result['exception'])) {
                $msg .= $result['exception'];
            }
            if (isset($result['errorMailRespSso'])) {
                $msg .= '<br>-Error mail responsable SSO: ' . $result['errorMailRespSso'];
            }
            if (isset($result['errorCedula'])) {
                $msg .= '<br>-Error Cédula: ' . $result['errorCedula'];
            }
            if (isset($result['errorMailTrabajoSso'])) {
                $msg .= '<br>-Error mail trabajo social: ' . $result['errorMailTrabajoSso'];
            }
            if (isset($result['errorMailPaciente'])) {
                $msg .= '<br>-Error mail paciente: ' . $result['errorMailPaciente'];
            }
            if (isset($result['errorMailJefeInmediato'])) {
                $msg .= '<br>-Error mail jefe inmediato: ' . $result['errorMailJefeInmediato'];
            }
            if (isset($result['errorFechaNacimiento'])) {
                $msg .= '<br>-Error fecha de nacimiento' . $result['errorFechaNacimiento'];
            }
            if (isset($result['errorRuc'])) {
                $msg .= '<br>-Error Ruc: ' . $result['errorRuc'];
            }
        }

        return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
    }

    public function updateEmpleadoRegresoLaboral(Request $request)
    {
        $value = $request->all();
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        $usuarioSistema = Session::get('user')->idUsuario;
        $listado = [];
        $fIC = explode('-', $listConvenios->lsConvenios[0]->fechaInicioConvenio);
        $fFC = explode('-', $listConvenios->lsConvenios[0]->fechaFinConvenio);

        $listado[] = [
            'secuenciaAfiliado'         => $value['secuencia_afiliado'],
            'numeroIdentificacion'      => $value['numero_identificacion'],
            'codigoTipoIdentificacion'  => $value['tipo_identificacion'],
            'codigoConvenio'            => $listConvenios->lsConvenios[0]->codigoConvenio,
            'codigoEmpresa'             => $listConvenios->lsConvenios[0]->codigoEmpresa,
            'codigoCliente'             => $listConvenios->lsConvenios[0]->codigoCliente,
            'codigoEntidadAfiliado'     => $listConvenios->lsConvenios[0]->codigoEntidadAfiliado,
            'fechaInicioConvenio'       => $fIC[2] . '/' . $fIC[1] . '/' . $fIC[0],
            'fechaFinConvenio'          => $fFC[2] . '/' . $fFC[1] . '/' . $fFC[0],
            'primerNombre'              => $value['primer_nombre'],
            'segundoNombre'             => $value['segundo_nombre'],
            'primerApellido'            => $value['primer_apellido'],
            'segundoApellido'           => $value['segundo_apellido'],
            'sexo'                      => preg_replace('/\s+/', '', $value['sexo']),
            'fechaNacimiento'           => $value['fechaNacimiento'],
            'estadoCivil'               => preg_replace('/\s+/', '', $value['estado_civil']),
            'telefono'                  => $value['telefono'],
            'mail'                      => $value['correo_colaborador'],
            'telefonoMovil'             => $value['telefono_movil'],
            'nombreCargoAfiliado'       => $value['cargo_ciuo'],
            'localidadAsignacion'       => $value['localidad_asignacion'],
            'areaTrabajo'               => $value['area_trabajo'],
            'nombreCiudadAfiliado'      => $value['ciudad'],
            'nombreResponsableSso'      => $value['nombre_responsable_sso'],
            'mailRespSso'               => $value['correo_sso'],
            'responsableTrabajoSocial'  => $value['nombre_responsable_trabajo_social'],
            'mailTrabajoSso'            => $value['correo_trabajo_social'],
            'jefeInmediato'             => $value['nombre_jefe_inmediato'],
            'cargoJefeInmediato'        => $value['cargo_jefe_inmediato'],
            'correoJefeInmediato'       => $value['correo_jefe_inmediato'],
            'estadoEncuesta'            => $value['estado_encuesta'],
            'esWhatsapp'                => $value['whatsapp'],
        ];

        $listadoJson = json_encode($listado);
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/insertUpdateAfiliadosCliente?arg0=' . $usuarioSistema;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $listadoJson,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
                'Content-Type: application/json',
            ],
        ]);
        curl_exec($curl);
        curl_close($curl);

        $listadoCanal = [
            [
                'secuenciaAfiliado' => (int) $value['secuencia_afiliado'],
                'esWhatsapp'        => $value['whatsapp'],
            ],
        ];
        $listadoCanalJson = json_encode($listadoCanal);
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/actualizaCanalEnvio?arg0=' . $usuarioSistema;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $listadoCanalJson,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);
        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Empleado Modificado a la base correctamente.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = '';
            if (isset($result['error'])) {
                $msg .= $result['error'];
            }
            if (isset($result['exception'])) {
                $msg .= $result['exception'];
            }
            if (isset($result['errorMailRespSso'])) {
                $msg .= '<br>-Error mail responsable SSO: ' . $result['errorMailRespSso'];
            }
            if (isset($result['errorCedula'])) {
                $msg .= '<br>-Error Cédula: ' . $result['errorCedula'];
            }
            if (isset($result['errorMailTrabajoSso'])) {
                $msg .= '<br>-Error mail trabajo social: ' . $result['errorMailTrabajoSso'];
            }
            if (isset($result['errorMailPaciente'])) {
                $msg .= '<br>-Error mail paciente: ' . $result['errorMailPaciente'];
            }
            if (isset($result['errorMailJefeInmediato'])) {
                $msg .= '<br>-Error mail jefe inmediato: ' . $result['errorMailJefeInmediato'];
            }
            if (isset($result['errorFechaNacimiento'])) {
                $msg .= '<br>-Error fecha de nacimiento' . $result['errorFechaNacimiento'];
            }
            if (isset($result['errorRuc'])) {
                $msg .= '<br>-Error Ruc: ' . $result['errorRuc'];
            }
        }

        return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
    }

    public function deleteEmpleadoRegresoLaboral($id)
    {
        $listado = [
            [
                'secuenciaAfiliado' => $id,
                'esActivo'        => 'N',
            ],
        ];
        $usuarioSistema = Session::get('user')->idUsuario;
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/insertUpdateAfiliadosCliente?arg0=' . $usuarioSistema;
        $listadoJson = json_encode($listado);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $listadoJson,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);
        if (isset($result['success']) && $result['success'] == 'OK') {
            return 'OK';
        }

        return $result['error'] ?? 'Error al eliminar';
    }

    public function storeEmpleadosRegresoLaboral(Request $request)
    {
        $data = $request->all();
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        $usuarioSistema = Session::get('user')->idUsuario;

        $file = $request->file('csvfile');
        $random = app(AdminController::class)->generateRandomString();
        $file_name = $random . '-' . $file->getClientOriginalName();
        $file_path = public_path('backend');
        $file->move($file_path, $file_name);

        // TODO: Migrar lectura de Excel/CSV a Maatwebsite\Excel ^3.1 o PhpSpreadsheet
        $rows = [];
        $listado = [];
        foreach ($rows as $value) {
            if (!empty($value['fecha_nacimiento'])) {
                $fecha_formateada = is_object($value['fecha_nacimiento'])
                    ? $value['fecha_nacimiento']->format('d/m/Y')
                    : $value['fecha_nacimiento'];
                $fIC = explode('-', $listConvenios->lsConvenios[0]->fechaInicioConvenio);
                $fFC = explode('-', $listConvenios->lsConvenios[0]->fechaFinConvenio);

                $listado[] = [
                    'numeroIdentificacion'      => $value['numero_identificacion'],
                    'codigoTipoIdentificacion'  => $value['tipo_identificacion'],
                    'codigoConvenio'            => $listConvenios->lsConvenios[0]->codigoConvenio,
                    'codigoEmpresa'             => $listConvenios->lsConvenios[0]->codigoEmpresa,
                    'codigoCliente'             => $listConvenios->lsConvenios[0]->codigoCliente,
                    'codigoEntidadAfiliado'     => $listConvenios->lsConvenios[0]->codigoEntidadAfiliado,
                    'fechaInicioConvenio'       => $fIC[2] . '/' . $fIC[1] . '/' . $fIC[0],
                    'fechaFinConvenio'          => $fFC[2] . '/' . $fFC[1] . '/' . $fFC[0],
                    'primerNombre'              => $value['primer_nombre'],
                    'segundoNombre'             => $value['segundo_nombre'],
                    'primerApellido'            => $value['primer_apellido'],
                    'segundoApellido'           => $value['segundo_apellido'],
                    'sexo'                      => preg_replace('/\s+/', '', $value['sexo']),
                    'fechaNacimiento'           => $fecha_formateada,
                    'estadoCivil'               => preg_replace('/\s+/', '', $value['estado_civil']),
                    'telefono'                  => $value['celular'],
                    'mail'                      => $value['correo_colaborador'],
                    'telefonoMovil'             => $value['celular'],
                    'nombreCargoAfiliado'       => $value['cargo_ciuo'],
                    'localidadAsignacion'       => $value['localidad_asignacion'],
                    'areaTrabajo'               => $value['area_trabajo'],
                    'nombreCiudadAfiliado'      => $value['ciudad'],
                    'nombreResponsableSso'      => $value['nombre_responsable_sso'],
                    'mailRespSso'               => $value['correo_sso'],
                    'responsableTrabajoSocial'  => $value['nombre_responsable_trabajo_social'],
                    'mailTrabajoSso'            => $value['correo_trabajo_social'],
                    'jefeInmediato'             => $value['nombre_jefe_inmediato'],
                    'cargoJefeInmediato'        => $value['cargo_jefe_inmediato'],
                    'correoJefeInmediato'       => $value['correo_jefe_inmediato'],
                    'esWhatsapp'                => $data['whatsapp'],
                    'estadoEncuesta'            => 'I',
                ];
            }
        }

        $listadoJson = json_encode($listado);
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/insertUpdateAfiliadosCliente?arg0=' . $usuarioSistema;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $listadoJson,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);
        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Empleados cargados a la base correctamente.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = '';
            if (isset($result['error'])) {
                $msg .= $result['error'];
            }
            if (isset($result['exception'])) {
                $msg .= $result['exception'];
            }
            if (isset($result['errorMailRespSso'])) {
                $msg .= '<br>-Error mail responsable SSO: ' . $result['errorMailRespSso'];
            }
            if (isset($result['errorCedula'])) {
                $msg .= '<br>-Error Cédula: ' . $result['errorCedula'];
            }
            if (isset($result['errorMailTrabajoSso'])) {
                $msg .= '<br>-Error mail trabajo social: ' . $result['errorMailTrabajoSso'];
            }
            if (isset($result['errorMailPaciente'])) {
                $msg .= '<br>-Error mail paciente: ' . $result['errorMailPaciente'];
            }
            if (isset($result['errorMailJefeInmediato'])) {
                $msg .= '<br>-Error mail jefe inmediato: ' . $result['errorMailJefeInmediato'];
            }
            if (isset($result['errorFechaNacimiento'])) {
                $msg .= '<br>-Error fecha de nacimiento' . $result['errorFechaNacimiento'];
            }
            if (isset($result['errorRuc'])) {
                $msg .= '<br>-Error Ruc: ' . $result['errorRuc'];
            }
        }

        return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
    }

    public function mantenimientoLatinomedical(Request $request)
    {
        $data = $request->all();
        $pacientes = json_decode($data['pacientes']);
        $usuarioSistema = Session::get('user')->idUsuario;

        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        $codigoConvenio = $listConvenios->lsConvenios[0]->codigoConvenio;
        $fechaNotify = $data['fechaEnvioSegmento'] . ' ' . $data['horaEnvioSegmento'] . ':' . $data['minutoEnvioSegmento'] . ':00';

        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/insertaProgramacionEnvios?arg0=' . urlencode($fechaNotify) . '&arg1=' . $codigoConvenio . '&arg2=' . $usuarioSistema . '&arg3=1&arg4=5000&arg5=1';
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        $result = json_decode($response, true);

        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Programación de envío de Encuesta creado.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = 'Ha ocurrido un error: ' . ($result['error'] ?? '');
            return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
        }

        $listado = [];
        foreach ($pacientes as $value) {
            $listado[] = [
                'secuenciaAfiliado' => $value,
                'estadoEncuesta'    => 'E',
            ];
        }

        $listadoJson = json_encode($listado);
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/insertUpdateAfiliadosCliente?arg0=' . $usuarioSistema;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $listadoJson,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        $result = json_decode($response, true);

        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Empleado Modificado a la base correctamente.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = '';
            if (isset($result['error'])) {
                $msg .= $result['error'];
            }
            if (isset($result['errorMailRespSso'])) {
                $msg .= '<br>-Error mail responsable SSO: ' . $result['errorMailRespSso'];
            }
            if (isset($result['errorCedula'])) {
                $msg .= '<br>-Error Cédula: ' . $result['errorCedula'];
            }
            if (isset($result['errorMailTrabajoSso'])) {
                $msg .= '<br>-Error mail trabajo social: ' . $result['errorMailTrabajoSso'];
            }
            if (isset($result['errorMailPaciente'])) {
                $msg .= '<br>-Error mail paciente: ' . $result['errorMailPaciente'];
            }
            if (isset($result['errorMailJefeInmediato'])) {
                $msg .= '<br>-Error mail jefe inmediato: ' . $result['errorMailJefeInmediato'];
            }
            if (isset($result['errorFechaNacimiento'])) {
                $msg .= '<br>-Error fecha de nacimiento' . $result['errorFechaNacimiento'];
            }
            if (isset($result['errorRuc'])) {
                $msg .= '<br>-Error Ruc: ' . $result['errorRuc'];
            }
        }

        return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
    }

    public function mantenimientoWhatsapp(Request $request)
    {
        $data = $request->all();
        $usuarioSistema = Session::get('user')->idUsuario;
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/actualizaCanalEnvio?arg0=' . $usuarioSistema;

        $pacientes = json_decode($data['pacientes']);
        $listado = [];
        foreach ($pacientes as $value) {
            $paciente = explode('|', $value);
            $whatsapp = $paciente[1] == 'true' ? 'S' : 'N';
            $listado[] = [
                'secuenciaAfiliado' => (int) $paciente[0],
                'esWhatsapp'        => $whatsapp,
            ];
        }

        $listadoJson = json_encode($listado);
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $listadoJson,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);
        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Mantenimiento de envío de Encuesta por Whatsapp realizado exitosamente.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = 'Ha ocurrido un error: ' . ($result['error'] ?? '');
        }

        return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
    }

    public function listadoRegresoLaboral()
    {
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        if (isset($listConvenios->codigo) && $listConvenios->codigo == 50) {
            return view('admin.clientes.regreso_laboral')
                ->with('error', true)
                ->with('flash_message_error', 'Error: ' . $listConvenios->causa)
                ->with('codigoPhantom', Session::get('idPhantom'));
        }

        $codigoConvenio = $listConvenios->lsConvenios[0]->codigoConvenio;
        $listEmpleados = json_decode($this->obtenerEmpleadosPhantom($codigoConvenio));
        $frecuencias = json_decode($this->obtenerFrecuencias());
        $infoEncuesta = json_decode($this->obtenerInfoEncuestas($codigoConvenio));

        $infoEncuestaArr = (isset($infoEncuesta->lsProgramacion) && !empty($infoEncuesta->lsProgramacion))
            ? $infoEncuesta->lsProgramacion
            : [];

        $listEmpleados = (isset($listEmpleados->codigo) && $listEmpleados->codigo == '50')
            ? []
            : $listEmpleados->lsAfiliados;

        return view('admin.clientes.regreso_laboral')
            ->with('infoEncuesta', $infoEncuestaArr)
            ->with('listConvenios', $listConvenios->lsConvenios[0])
            ->with('codigoConvenio', $codigoConvenio)
            ->with('frecuencias', $frecuencias->lsFrecuencias)
            ->with('listEmpleados', $listEmpleados);
    }

    public function segmentoListadoRegresoLaboral()
    {
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        if (isset($listConvenios->codigo) && $listConvenios->codigo == 50) {
            return view('admin.clientes.regreso_laboral')
                ->with('error', true)
                ->with('flash_message_error', 'Error: ' . $listConvenios->causa)
                ->with('codigoPhantom', Session::get('idPhantom'));
        }

        $codigoConvenio = $listConvenios->lsConvenios[0]->codigoConvenio;
        $listEmpleados = json_decode($this->obtenerEmpleadosPhantom($codigoConvenio));
        $frecuencias = json_decode($this->obtenerFrecuencias());
        $infoEncuesta = json_decode($this->obtenerInfoEncuestas($codigoConvenio));

        $infoEncuestaArr = (isset($infoEncuesta->lsProgramacion) && !empty($infoEncuesta->lsProgramacion))
            ? $infoEncuesta->lsProgramacion
            : [];

        $listEmpleados = (isset($listEmpleados->codigo) && $listEmpleados->codigo == '50')
            ? []
            : $listEmpleados->lsAfiliados;

        return view('admin.clientes.segmento_regreso_laboral')
            ->with('infoEncuesta', $infoEncuestaArr)
            ->with('listConvenios', $listConvenios->lsConvenios[0])
            ->with('codigoConvenio', $codigoConvenio)
            ->with('frecuencias', $frecuencias->lsFrecuencias)
            ->with('listEmpleados', $listEmpleados);
    }

    public function exportarUrlEncuesta(Request $request)
    {
        $data = $request->all();
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        $codigoConvenio = $listConvenios->lsConvenios[0]->codigoConvenio;

        if ($data['tipo'] == 1) {
            $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/obtenerArchivoLink?arg0=' . $codigoConvenio . '&arg2=' . $data['tipo'];
        } else {
            $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/obtenerArchivoLink?arg0=' . $codigoConvenio . '&arg1=' . $data['fecha'] . '&arg2=' . $data['tipo'];
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        $result = json_decode($response, true);

        if (!isset($result['codigo'])) {
            // TODO: Migrar exportación de $result['lsLink'] a Maatwebsite\Excel ^3.1 o PhpSpreadsheet
            return response()->json($result['lsLink'] ?? []);
        }

        return '<h1>' . $result['causa'] . ': Aún no se genera el proceso de envío de esta Encuesta.</h1>';
    }

    public function inactivarEncuestaMunicipal($id)
    {
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/inactivaProgramacion?arg0=' . $id . '&arg1=N';
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);
        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Programación de envío inactivada.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = 'Ha ocurrido un error: ' . ($result['error'] ?? '');
        }

        return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
    }

    public function obtenerInfoEncuestas($codigoConvenio)
    {
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/obtenerProgActiva?arg0=' . $codigoConvenio;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    public function enviarEncuesta(Request $request)
    {
        $data = $request->all();
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        $codigoConvenio = $listConvenios->lsConvenios[0]->codigoConvenio;
        $usuarioSistema = Session::get('user')->idUsuario;

        $fechaNotify = $data['fechaEnvio'] . ' ' . $data['horaEnvio'] . ':' . $data['minutoEnvio'] . ':00';
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/insertaProgramacionEnvios?arg0=' . urlencode($fechaNotify) . '&arg1=' . $codigoConvenio . '&arg2=' . $usuarioSistema . '&arg3=1&arg4=5000&arg5=1';

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);
        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Programación de envío de Encuesta creado.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = 'Ha ocurrido un error: ' . ($result['error'] ?? '');
        }

        return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
    }

    public function enviarEncuestaMunicipal(Request $request)
    {
        $data = $request->all();
        $listConvenios = json_decode($this->obtenerConveniosPhantom());
        $codigoConvenio = $listConvenios->lsConvenios[0]->codigoConvenio;
        $usuarioSistema = Session::get('user')->idUsuario;

        $fechaNotify = $data['fechaEnvioMunicipio'] . ' ' . $data['horaEnvioMunicipio'] . ':' . $data['minutoEnvioMunicipio'] . ':00';
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/insertaProgramacionEnvios?arg0=' . urlencode($fechaNotify) . '&arg1=' . $codigoConvenio . '&arg2=' . $usuarioSistema . '&arg3=' . $data['frecuenciaMunicipio'] . '&arg4=' . $data['intervaloMunicipio'] . '&arg5=2';

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);
        if (isset($result['success']) && $result['success'] == 'OK') {
            $typeMsg = 'flash_message_success';
            $msg = 'Programación de envío de Encuesta Municipal creado.';
        } else {
            $typeMsg = 'flash_message_error';
            $msg = 'Ha ocurrido un error: ' . ($result['error'] ?? '');
        }

        return redirect('/clientes/regreso-laboral/')->with($typeMsg, $msg);
    }

    public function obtenerEmpleadosPhantom($codigoConvenio)
    {
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/obtenerAfiliadosxCliente?arg0=' . $codigoConvenio;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    public function obtenerFrecuencias()
    {
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/obtenerFrecuencias';
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    public function obtenerEmpleadoPhantom($codigoConvenio, $secuenciaAfiliado)
    {
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/obtenerAfiliadosxCliente?arg0=' . $codigoConvenio . '&arg1=' . $secuenciaAfiliado;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    public function obtenerConveniosPhantom()
    {
        $url = Veris::LOGIN_REGRESO . '/ReingresoLaboral/obtenerConvenios?arg0=' . Session::get('idPhantom');
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->loginWSPhantom(),
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        if (isset($response->codigo) && $response->codigo == 50) {
            return redirect('/')->with('flash_message_error', $response->causa);
        }

        return $response;
    }

    public function loginWSPhantom()
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => 'https://virtual.veris.com.ec/Verisrest/v1/paperless/portal/web/login',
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

    public function listReportesPowerBi()
    {
        $listRoles = [];
        foreach (Session::get('user')->roles as $value) {
            $listRoles[] = $value->idRol;
        }

        if (Session::get('empresa')[0]->powerBi != 'S') {
            return redirect('/home')->with('flash_message_error', 'No tiene permisos suficientes');
        }

        $listReportes = $this->getReportesByClient();
        $arrRep = [];
        foreach ($listReportes as $value) {
            if (in_array($value->idRol, $listRoles)) {
                if ($value->listaReporteRoles != []) {
                    foreach ($value->listaReporteRoles as $v) {
                        $arrRep[] = $v;
                    }
                }
            }
        }

        return view('admin.clientes.listado_reportes')->with('listReportes', $arrRep);
    }

    public function showReportesPowerById($id)
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerReportes?token=' . $token . '&idReporte=' . urlencode($id);
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $credencial = $response->listaReportesDash;
        $embedUrl = 'https://app.powerbi.com/reportEmbed?reportId=' . $credencial[0]->idReporte . '&groupId=' . $credencial[0]->groupId;
        $embedToken = $this->getCredentials($id, $credencial[0]->groupId);

        $esSuperAdmin = false;
        $listRoles = [];
        foreach (Session::get('user')->roles as $value) {
            if (in_array($value->idRol, [121, 61, 161])) {
                $esSuperAdmin = true;
            }
            $listRoles[] = $value->idRol;
        }

        $listReportes = $this->getReportesByClient();
        $arrRep = [];
        foreach ($listReportes as $value) {
            if (in_array($value->idRol, $listRoles)) {
                if ($value->listaReporteRoles != []) {
                    foreach ($value->listaReporteRoles as $v) {
                        if ($v->idReporte == $id) {
                            $arrRep[] = $v;
                        }
                    }
                }
            }
        }

        $listTabs = [];
        $opTabs = [];
        foreach ($arrRep as $value) {
            $url = '/DashboardBi/obtenerTabs?token=' . $token . '&idRolReporte=' . $value->idRolReporte;
            $response = Veris::call([
                'endpoint' => Veris::BASE_URL . $url,
                'token'    => Veris::getToken(),
                'method'   => 'GET',
            ]);

            if ($response != []) {
                foreach ($response->tab as $v) {
                    $listTabs[] = explode('-', $v->nombre)[1];
                    $opTabs[] = $v->nombre;
                }
            }
        }

        if (Session::get('empresa')[0]->powerBi != 'S') {
            return redirect('/home')->with('flash_message_error', 'No tiene permisos suficientes');
        }

        if ($listTabs == []) {
            return redirect('/clientes/reportes-powerbi')->with('flash_message_error', 'No tiene tabs configuradas para este Reporte');
        }

        $empresa = app(AdminController::class)->getEmpresaArrayById(Session::get('user')->idEmpresa);
        $url = '/DashboardBi/obtenerEmpresasXBroker?token=' . $token . '&idBroker=' . Session::get('user')->idUsuario . '&idEmpresa=0';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $listadoEmpresasAsignadas = [];
        if (Session::get('empresa')[0]->esAseguradora == 'N') {
            $listadoEmpresasAsignadas[] = $empresa[0]->rucEmpresaCliente;
        }
        foreach ($response->listaGrupoEmpresa as $value) {
            foreach ($value->listaEmpresa as $v) {
                if ($v->rucEmpresaCliente != 0) {
                    $listadoEmpresasAsignadas[] = $v->rucEmpresaCliente;
                }
            }
        }

        $rucs = implode(',', $listadoEmpresasAsignadas);
        $esAseguradora = !(isset($empresa[0]->esAseguradora) && $empresa[0]->esAseguradora == 'N');

        return view('admin.clientes.reporte_powerbi_dash')
            ->with('reportId', $credencial[0]->idReporte)
            ->with('nombreReporte', $credencial[0]->nombre)
            ->with('esAseguradora', $esAseguradora)
            ->with('rucEmpresa', $rucs)
            ->with('nombreEmpresa', $empresa[0]->razonSocial)
            ->with('tabs', implode(',', $listTabs))
            ->with('opTabs', $opTabs)
            ->with('embedUrl', $embedUrl)
            ->with('esSuperAdmin', $esSuperAdmin)
            ->with('embedToken', $embedToken);
    }

    public function getReportesByClient()
    {
        $token = Veris::getToken();
        $url = '/DashboardBi/obtenerReportesXRol?token=' . $token . '&idUsuario=' . Session::get('user')->idUsuario . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->listaRoles;
    }

    public function getCredentials($id, $groupId)
    {
        $curlPostToken = curl_init();
        curl_setopt_array($curlPostToken, [
            CURLOPT_URL            => 'https://login.windows.net/common/oauth2/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_POSTFIELDS     => [
                'grant_type' => 'password',
                'scope'      => 'openid',
                'resource'   => 'https://analysis.windows.net/powerbi/api',
                'client_id'  => 'ad823b09-b8da-45ac-aa0c-7ea631e3e044',
                'username'   => 'adminbtb@verisbtb.onmicrosoft.com',
                'password'   => 'B2BAdm1n1$tr4t0r',
            ],
        ]);

        $tokenResponse = curl_exec($curlPostToken);
        curl_close($curlPostToken);

        $tokenResult = json_decode($tokenResponse, true);
        $token = $tokenResult['access_token'] ?? '';
        $embeddedToken = 'Bearer ' . $token;

        $url_pbi = 'https://api.powerbi.com/v1.0/myorg/groups/' . $groupId . '/reports/' . $id . '/GenerateToken';

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url_pbi,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_POSTFIELDS     => '{"accessLevel":"view"}',
            CURLOPT_HTTPHEADER     => [
                'Authorization: ' . $embeddedToken,
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $response = json_decode($response, true);

        if (isset($response['error'])) {
            return redirect('/clientes/reportes-powerbi')->with('flash_message_error', $response['error']['message']);
        }

        return $response['token'] ?? null;
    }

    public function testAuth()
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => 'https://api.powerbi.com/v1.0/myorg/groups/1076a939-b68c-4650-ac81-81d36a0cca04/reports/5090f4c8-2e5c-4032-b584-59924b8fc6fe/GenerateToken',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_POSTFIELDS     => '{"accessLevel":"view"}',
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsIng1dCI6Im5PbzNaRHJPRFhFSzFqS1doWHNsSFJfS1hFZyIsImtpZCI6Im5PbzNaRHJPRFhFSzFqS1doWHNsSFJfS1hFZyJ9.eyJhdWQiOiJodHRwczovL2FuYWx5c2lzLndpbmRvd3MubmV0L3Bvd2VyYmkvYXBpIiwiaXNzIjoiaHR0cHM6Ly9zdHMud2luZG93cy5uZXQvMzk5MTQxOTgtMGFlNS00NTEzLThjZDYtNGU2MTRmNjBhOTI3LyIsImlhdCI6MTYxNjM3OTY3NSwibmJmIjoxNjE2Mzc5Njc1LCJleHAiOjE2MTYzODM1NzUsImFjY3QiOjAsImFjciI6IjEiLCJhaW8iOiJFMlpnWUpob2JadFYwOVQ2d2ZQeWN2K3Q4UldadHN2K2F3V2xQMXV3dVU1NXJlS2VxZE1CIiwiYW1yIjpbInB3ZCJdLCJhcHBpZCI6IjdmNTlhNzczLTJlYWYtNDI5Yy1hMDU5LTUwZmM1YmIyOGI0NCIsImFwcGlkYWNyIjoiMiIsImdpdmVuX25hbWUiOiJBZG1pbmlzdHJhZG9yIiwiaXBhZGRyIjoiMTgxLjE5OS4xMi4yMzEiLCJuYW1lIjoiQWRtaW5pc3RyYWRvciIsIm9pZCI6ImUyY2FmYzA2LWFlODYtNDU0ZS1iOThhLTViZjcxOGY0MTZkZiIsInB1aWQiOiIxMDAzMjAwMTFCMTRGQTBFIiwicmgiOiIwLkFYMEFtRUdST2VVS0UwV00xazVoVDJDcEozT25XWC12THB4Q29GbFFfRnV5aTBSOUFPTS4iLCJzY3AiOiJ1c2VyX2ltcGVyc29uYXRpb24iLCJzdWIiOiJodFBRcF9SSWFjMXViQ3RiaFNZV0lHbWR1ekZ0QTVqMUh6NUpFOXdYQXhrIiwidGlkIjoiMzk5MTQxOTgtMGFlNS00NTEzLThjZDYtNGU2MTRmNjBhOTI3IiwidW5pcXVlX25hbWUiOiJhZG1pbmJ0YkB2ZXJpc2J0Yi5vbm1pY3Jvc29mdC5jb20iLCJ1cG4iOiJhZG1pbmJ0YkB2ZXJpc2J0Yi5vbm1pY3Jvc29mdC5jb20iLCJ1dGkiOiJtSFBkQ09sYzFFR2VfMHNkcXMyVEFBIiwidmVyIjoiMS4wIiwid2lkcyI6WyJiNzlmYmY0ZC0zZWY5LTQ2ODktODE0My03NmIxOTRlODU1MDkiXX0.gIvrbwwmZJ_3xtdk2Cx25Aoq6LDIfxmm5TzmIAnvd9OjW3GKnRtb9EUhP8o5CryDrgoJ-Mba2SSpoUXP6RjDnGllpkPxBDnKnhlHQNQvL2H12jnFSFtgf5CLSbPLLZyOn3su1hB-PGPD8BKL_hu2X5xVv14d1czPd1FkOKNtpJbatlikwgCs9VBA_Yh4IgINQdU84rWr41QDSeobLu6YzBs_ADaaIP-c2h7O_qCAhNS8psvrRUR7LWkUVpJyTKvUSAcu5EYLV4P6LNR_Ib7gdWhDLRirEubCxtjNvfNHOLDXFoFffi5XZLexL1HCeiO8ejVQA_dqaalWU7o06XaJ1w',
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $response = json_decode($response, true);
        return $response['token'] ?? null;
    }
}
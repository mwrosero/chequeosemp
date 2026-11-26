<?php

namespace App\Http\Controllers;

use App\Models\Veris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ServiceProviderController extends Controller
{
    public function index()
    {
    }

    public function newPrestador()
    {
        return view('admin.prestadores.nuevo_prestador');
    }

    public function listOrders()
    {
        return view('admin.prestadores.listado_solicitud_orden');
    }

    public function checkOrders()
    {
        $adminController = app(AdminController::class);
        $empresas = $adminController->getEmpresaArray('C');
        $ordenesServicios = $adminController->getOrdenesServiciosArray('P');

        return view('admin.prestadores.ordenes_chequeo')
            ->with('ordenesServicios', $ordenesServicios)
            ->with('empresas', $empresas);
    }

    public function getOrderDetail($id)
    {
        $token = '123';
        $url = '/ordenesServicios/obtenerDetallesOrdenesServicios?token=' . $token . '&idOrden=' . $id . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return view('admin.prestadores.orden')
            ->with('reporte', $this->reporteAtencionesPorOrden($id))
            ->with('detalleOrdenServicio', $response->detalleOrdenServicio);
    }

    public function getOrderDetailIndividual(Request $request)
    {
        $data = $request->all();
        $token = '123';
        $url = '/ordenesServicios/obtenerPrestacionesDetallesOrdenesServicios?token=' . $token . '&idOrden=' . $data['idOrden'] . '&idUsuarioEmpresa=' . $data['idUsuarioEmpresa'] . '&idEmpresaCliente=' . $data['idEmpresaCliente'] . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->detalleOrdenServicio;
    }

    public function reporteAtencionesPorOrden($idOrdenServicio)
    {
        $token = '123';
        $url = '/reportes/estadoAtencion?token=' . $token . '&idOrdenServicio=' . $idOrdenServicio;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $total = 0;
        foreach ((array) $response->listReporteEstado as $value) {
            $total += $value->cantidad;
        }

        $listado = [];
        foreach ((array) $response->listReporteEstado as $value) {
            $porc = $total > 0 ? ($value->cantidad / $total) * 100 : 0;
            $listado[] = [
                'estado'     => $value->estado,
                'cantidad'   => $value->cantidad,
                'porcentaje' => $porc,
            ];
        }

        return $listado;
    }

    public function getOrderDetailIndividualLaboratorio(Request $request)
    {
        $data = $request->all();
        $token = '123';
        $url = '/ordenesServicios/obtenerPrestacionesLabDetallesOrdenesServicios?token=' . $token . '&idOrden=' . $data['idOrden'] . '&idUsuarioEmpresa=' . $data['idUsuarioEmpresa'] . '&idEmpresaCliente=' . $data['idEmpresaCliente'] . '&idEmpresa=' . Session::get('user')->idEmpresa;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        return $response->detalleOrdenServicio;
    }

    public function uploadResult(Request $request)
    {
        $data = $request->all();
        $token = '123';
        $url = '/ordenesServicios/actualizaDetallesOrdenesServicios';

        Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'               => $token,
                'detalleOrdenServicio'=> [
                    'idDetalleOrdenServicio'=> $data['idDetalleOrdenServicio'],
                    'idOrdenServicio'       => $data['idOrdenServicio'],
                    'idPrestacionServicio'  => $data['idPrestacionServicio'],
                    'idPaqueteChequeo'      => $data['idPaqueteChequeo'],
                    'estado'                => $data['estado'],
                    'idUsuarioEmpresa'      => $data['idUsuarioEmpresa'],
                    'estadoAtencion'        => $data['estadoAtencion'],
                    'observacion'           => $data['observacion'],
                    'idEmpresaCliente'      => $data['idEmpresaCliente'],
                ],
            ],
            'method'   => 'POST',
        ]);

        $file = $request->file('resultado');
        $url = '/ordenesServicios/obtenerRutaArchivo?token=' . $token . '&idOrdenServicio=' . $data['idOrdenServicio'] . '&idGrupo=' . $data['idGrupoPaciente'] . '&idUsuario=' . $data['idUsuario'] . '&tipoArchivo=EXAMEN';
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $file_name = $file->getClientOriginalName();
        $file_path = ltrim($response->parametro, '/');
        $file->move($file_path, $file_name);

        $url = '/ordenesServicios/cargaArchivoPDF';
        return Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'data'     => [
                'token'                 => $token,
                'idDetalleOrdenServicio'=> $data['idDetalleOrdenServicio'],
                'tipoArchivo'           => 'EXAMEN',
                'ruta'                  => '/' . $file_path,
                'nombreArchivo'         => $file_name,
            ],
            'method'   => 'POST',
        ]);
    }

    public function answerOrder($id)
    {
        return view('admin.prestadores.responder_solicitud');
    }

    public function getOrder($id)
    {
        return view('admin.prestadores.orden');
    }

    public function getPlanificacion($id)
    {
        $token = '123'; 
        $url = '/planificacion/getPlanificacionPorOrdenServicio?idOrden=' . $id . '&token=' . $token;
        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'GET',
        ]);

        $planificacion = $response->respuestaProceso->codigo == 0 ? (array) $response->detalleOrdenServicio : '';

        return view('admin.prestadores.orden_planificacion')
            ->with('planificacion', $planificacion);
    }

    public function planificarOrden(Request $request)
    {
        $data = $request->all();
        $id = $data['idOrdenServicio'];
        $token = '123';
        $url = '/planificacion/generarPlanificacion?idOrden=' . $id . '&token=' . $token;

        $response = Veris::call([
            'endpoint' => Veris::BASE_URL . $url,
            'token'    => Veris::getToken(),
            'method'   => 'POST',
        ]);

        return response()->json($response);
    }
}
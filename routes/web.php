<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ServiceProviderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/* Admin */
Route::get('/', [AdminController::class, 'login']);
Route::post('/access', [AdminController::class, 'accessSystem']);
Route::get('/registro', [AdminController::class, 'register']);
Route::get('/recuperar', [AdminController::class, 'forgot']);
Route::post('/recuperar', [AdminController::class, 'recuperarClave']);
Route::get('/logout', [AdminController::class, 'logout']);

Route::get('/cambiar-clave', [AdminController::class, 'changePassword']);
Route::post('/cambiar-clave', [AdminController::class, 'updatePassword']);

Route::get('/home', [AdminController::class, 'index']);

/* Tipos de Identificacion */
Route::get('/admin/tipo-identificacion', [AdminController::class, 'listTiposIdentificacion']);
Route::get('/admin/agregar-tipo-identificacion', [AdminController::class, 'tiposIdentificacion']);
Route::get('/admin/tipo-identificacion/{id}', [AdminController::class, 'getTipodentificacion']);
Route::post('/admin/agregar-tipo-identificacion', [AdminController::class, 'storeTiposIdentificacion']);
Route::post('/admin/actualizar-tipo-identificacion', [AdminController::class, 'updateTipoIdentificacion']);

/* Roles */
Route::get('/admin/rol', [AdminController::class, 'listRoles']);
Route::get('/admin/agregar-rol', [AdminController::class, 'rol']);
Route::get('/admin/rol/{id}', [AdminController::class, 'getRol']);
Route::post('/admin/agregar-rol', [AdminController::class, 'storeRol']);
Route::post('/admin/actualizar-rol', [AdminController::class, 'updateRol']);

/* Secciones */
Route::get('/admin/seccion', [AdminController::class, 'listSecciones']);
Route::get('/admin/agregar-seccion', [AdminController::class, 'seccion']);
Route::get('/admin/seccion/{id}', [AdminController::class, 'getSeccion']);
Route::post('/admin/agregar-seccion', [AdminController::class, 'storeSeccion']);
Route::post('/admin/actualizar-seccion', [AdminController::class, 'updateSeccion']);

/* SECCION POR ROL */
Route::get('/admin/seccion-por-rol', [AdminController::class, 'listSeccionRol']);
Route::get('/admin/agregar-seccion-por-rol', [AdminController::class, 'seccionRol']);
Route::post('/admin/modificar-seccion-por-rol', [AdminController::class, 'getSeccionRolIndividual']);
Route::get('/admin/seccion-por-rol/{id}', [AdminController::class, 'getSeccionRol']);
Route::post('/admin/agregar-seccion-por-rol', [AdminController::class, 'storeSeccionRol']);
Route::post('/admin/actualizar-seccion-por-rol', [AdminController::class, 'updateSeccionRol']);

/* ROLES POR USUARIOS */
Route::get('/admin/roles-usuario', [AdminController::class, 'listRolesUsuario']);
Route::get('/admin/agregar-roles-usuario', [AdminController::class, 'rolesUsuario']);
Route::get('/admin/roles-usuario/{id}', [AdminController::class, 'getRolesUsuario']);
Route::post('/admin/modificar-rol-usuario', [AdminController::class, 'getRolesUsuarioIndividual']);
Route::post('/admin/agregar-roles-usuario', [AdminController::class, 'storeRolesUsuario']);
Route::post('/admin/actualizar-roles-usuario', [AdminController::class, 'updateRolesUsuario']);

/* Usuarios */
Route::get('/admin/usuario', [AdminController::class, 'listUsuarios']);
Route::get('/admin/agregar-usuario', [AdminController::class, 'usuario']);
Route::get('/admin/usuario/{id}', [AdminController::class, 'getUsuario']);
Route::post('/admin/agregar-usuario', [AdminController::class, 'storeUsuario']);
Route::post('/admin/actualizar-usuario', [AdminController::class, 'updateUsuario']);

/* Empresas */
Route::get('/admin/grupo-empresa', [AdminController::class, 'listGrupoEmpresa']);
Route::get('/admin/agregar-grupo-empresa', [AdminController::class, 'GrupoEmpresa']);
Route::get('/admin/grupo-empresa/{id}', [AdminController::class, 'getGrupoEmpresa']);
Route::post('/admin/agregar-grupo-empresa', [AdminController::class, 'storeGrupoEmpresa']);
Route::post('/admin/actualizar-grupo-empresa', [AdminController::class, 'updateGrupoEmpresa']);

/* Tipo Empresas */
Route::get('/admin/tipo-empresa', [AdminController::class, 'listTipoEmpresa']);
Route::get('/admin/agregar-tipo-empresa', [AdminController::class, 'tipoEmpresa']);
Route::get('/admin/tipo-empresa/{id}', [AdminController::class, 'getTipoEmpresa']);
Route::post('/admin/agregar-tipo-empresa', [AdminController::class, 'storeTipoEmpresa']);
Route::post('/admin/actualizar-tipo-empresa', [AdminController::class, 'updateTipoEmpresa']);

/* Empresas */
Route::get('/admin/empresa', [AdminController::class, 'listEmpresa']);
Route::get('/admin/agregar-empresa', [AdminController::class, 'empresa']);
Route::get('/admin/empresa/{id}', [AdminController::class, 'getempresa']);
Route::post('/admin/agregar-empresa', [AdminController::class, 'storeEmpresa']);
Route::post('/admin/actualizar-empresa', [AdminController::class, 'updateEmpresa']);

/* Sucursal */
Route::get('/admin/sucursal-empresa', [AdminController::class, 'listEmpresaSucursal']);
Route::get('/admin/sucursal/{id}', [AdminController::class, 'listSucursal']);
Route::get('/admin/agregar-sucursal', [AdminController::class, 'sucursal']);
Route::post('/admin/sucursal-individual', [AdminController::class, 'getSucursal']);
Route::post('/admin/agregar-sucursal', [AdminController::class, 'storeSucursal']);
Route::post('/admin/actualizar-sucursal', [AdminController::class, 'updateSucursal']);

/* Carga Pacientes */
Route::get('/admin/carga-pacientes', [AdminController::class, 'loadPacientes']);
Route::post('/admin/agregar-carga-pacientes', [AdminController::class, 'storeLoadPacientes']);
Route::post('/admin/grupos-pacientes-usuarios', [AdminController::class, 'getGruposPacientesUsuarios']);
Route::get('/admin/ordenes-servicios', [AdminController::class, 'getOrdenesServicios']);
Route::get('/admin/ordenes-servicios-hijos', [AdminController::class, 'getOrdenesServiciosHijos']);

/* Grupo de Pacientes */
Route::get('/admin/grupo-pacientes', [AdminController::class, 'listGrupoPacientes']);
Route::get('/admin/agregar-grupo-pacientes', [AdminController::class, 'addGrupoPacientes']);
Route::get('/admin/grupo-pacientes/{id}', [AdminController::class, 'getGrupoPacientes']);
Route::post('/admin/agregar-grupo-pacientes', [AdminController::class, 'storeGrupoPacientes']);
Route::post('/admin/actualizar-grupo-pacientes', [AdminController::class, 'updateGrupoPacientes']);
Route::post('/admin/cargar-usuarios-grupos-pacientes', [AdminController::class, 'cargarUsuariosGrupoPacientes']);
Route::get('/admin/asignar-prestador/{id}', [AdminController::class, 'listGrupoPacientesPrestaciones']);
Route::post('/admin/asignar-prestador-grupo-usuarios', [AdminController::class, 'storePacientesPrestaciones']);

/* Convenios */
Route::get('/admin/obtener-convenio', [AdminController::class, 'getConvenio']);

/* Prestaciones */
Route::post('/admin/prestaciones', [AdminController::class, 'listPrestaciones']);
Route::get('/admin/obtener-prestaciones-por-prestador', [AdminController::class, 'getPrestacionesPorPrestador']);
Route::post('/admin/agregar-prestacion', [AdminController::class, 'storePrestaciones']);
Route::get('/admin/actualizar-orden-servicio', [AdminController::class, 'updateOrdenServicio']);
Route::get('/admin/actualizar-orden-servicio-grupo', [AdminController::class, 'updateOrdenServicioGrupo']);
Route::get('/admin/crear-orden-servicio', [AdminController::class, 'addOrdenServicio']);
Route::post('/admin/crear-orden-servicio', [AdminController::class, 'storeOrdenServicio']);
Route::get('/admin/resultados-veris', [AdminController::class, 'obtenerResultadosVeris']);
Route::post('/admin/prestaciones-individuales', [AdminController::class, 'listPrestacionesIndividuales']);
Route::post('/admin/agregar-prestacion-individual', [AdminController::class, 'storePrestacionesIndividuales']);

/* Cotizaciones */
Route::get('/admin/cotizaciones', [AdminController::class, 'listCotizaciones']);
Route::get('/admin/cotizaciones-ventas', [AdminController::class, 'listCotizacionesVentas']);
Route::get('/admin/cotizaciones-financiero', [AdminController::class, 'listCotizacionesFinanciero']);
Route::get('/clientes/cotizaciones', [ClientController::class, 'listCotizacionesClientes']);
Route::get('/cliente/crear-informacion/{id}', [ClientController::class, 'ingresarInformacion']);
Route::post('/cliente/agregar-informacion-pago', [ClientController::class, 'storeInformacion']);
Route::post('/cliente/actualizar-informacion-pago', [ClientController::class, 'updateInformacion']);

Route::get('/admin/informacion-pago/{id}', [AdminController::class, 'informacionPago']);
Route::post('/admin/agregar-informacion-pago', [AdminController::class, 'storeInformacionLogged']);
Route::post('/admin/actualizar-informacion-pago', [AdminController::class, 'updateInformacionLogged']);

Route::get('/admin/cotizaciones/{id}', [AdminController::class, 'costosCotizacion']);
Route::get('/admin/agregar-costo-cotizacion/{id}', [AdminController::class, 'crearCostoCotizacion']);
Route::post('/admin/agregar-costo-cotizacion', [AdminController::class, 'storeCostoCotizacion']);
Route::get('/admin/modificar-costo-cotizacion/{id}', [AdminController::class, 'modificarCostoCotizacion']);
Route::post('/admin/actualizar-costo-cotizacion', [AdminController::class, 'updateCostoCotizacion']);
Route::get('/admin/actualizar-estado-cotizacion', [AdminController::class, 'updateEstadoCotizacion']);

Route::get('/cliente/formulario-cotizacion', [AdminController::class, 'formEstadoCotizacionCliente']);
Route::post('/cliente/formulario-cotizacion', [AdminController::class, 'updateEstadoCotizacionCliente']);

Route::get('/admin/generar-orden-cotizacion/{id}', [AdminController::class, 'generarOrdenDesdeCotizacion']);

/* Reporteria */
Route::get('/admin/ordenes-servicio-estado', [AdminController::class, 'ordeneServiciosPorEstado']);
Route::get('/admin/usuarios-por-empresa', [AdminController::class, 'usuariosPorEmpresa']);
Route::get('/admin/pacientes-por-empresa', [AdminController::class, 'pacientesPorEmpresa']);
Route::get('/admin/total-clientes-prestadores', [AdminController::class, 'totalClientesPrestadores']);
Route::get('/admin/estado-ordenes-servicios', [AdminController::class, 'estadoOrdenServicios']);
Route::get('/admin/obtener-ordenes-servicios-reporte', [AdminController::class, 'obtenerOrdenesServiciosReporte']);
Route::get('/admin/ordenes-servicio-estado-atencion', [AdminController::class, 'ordeneServiciosPorEstadoAtencion']);
Route::get('/admin/ordenes-servicio-evolucion', [AdminController::class, 'ordeneServiciosEvolucion']);

Route::post('/admin/agregar-carga-pacientes-grupos-cotizacion-orden', [AdminController::class, 'cargarUsuariosGrupoPacientesExcel']);
Route::get('/admin/obtener-informacion-cotizacion/{id}', [AdminController::class, 'getInformacionXCotizacion']);

/* Cliente */
Route::get('/clientes', [ClientController::class, 'listClients']);
Route::get('/clientes/nuevo', [ClientController::class, 'newClient']);
Route::get('/clientes/resultados', [ClientController::class, 'resultados']);
Route::get('/clientes/resultados/{id}', [ClientController::class, 'getResultados2']);
Route::get('/clientes/resultados2/{id}', [ClientController::class, 'getResultados2']);
Route::get('/admin/resultados-veris2', [AdminController::class, 'obtenerResultadosVeris2']);
Route::get('/admin/resultados-veris-rispac', [AdminController::class, 'obtenerResultadosVerisRispac']);
Route::get('/admin/listado-pacientes-orden', [ClientController::class, 'obtenerListadoPacientesOrden']);

/* REGRESO LABORAL */
Route::get('/clientes/regreso-laboral', [ClientController::class, 'listadoRegresoLaboral']);
Route::get('/clientes/segmento-regreso-laboral', [ClientController::class, 'segmentoListadoRegresoLaboral']);
Route::get('/clientes/agregar-empleados-regreso-laboral', [ClientController::class, 'addEmpleadosRegresoLaboral']);
Route::get('/clientes/modificar-empleado-regreso-laboral/{id}', [ClientController::class, 'showEmpleadoRegresoLaboral']);
Route::get('/clientes/eliminar-empleado-regreso-laboral/{id}', [ClientController::class, 'deleteEmpleadoRegresoLaboral']);

Route::post('/clientes/mantenimiento-whatsapp', [ClientController::class, 'mantenimientoWhatsapp']);
Route::get('/clientes/mantenimiento-encuesta-latinomedical', [ClientController::class, 'mantenimientoLatinomedical']);

Route::get('/clientes/agregar-empleado-regreso-laboral', [ClientController::class, 'addEmpleadoRegresoLaboral']);
Route::post('/clientes/subir-empleados', [ClientController::class, 'storeEmpleadosRegresoLaboral']);
Route::get('/clientes/enviar-encuesta', [ClientController::class, 'enviarEncuesta']);
Route::get('/clientes/programar-encuesta-municipal', [ClientController::class, 'enviarEncuestaMunicipal']);

Route::post('/clientes/agregar-empleado-regreso-laboral', [ClientController::class, 'storeEmpleadoRegresoLaboral']);
Route::post('/clientes/actualizar-empleado-regreso-laboral', [ClientController::class, 'updateEmpleadoRegresoLaboral']);

Route::get('/clientes/inactivar-encuesta/{id}', [ClientController::class, 'inactivarEncuestaMunicipal']);
Route::get('/clientes/exportar', [ClientController::class, 'exportarUrlEncuesta']);

/* Prestador */
Route::get('/prestadores/nuevo', [ServiceProviderController::class, 'newPrestador']);
Route::get('/prestadores', [ServiceProviderController::class, 'listOrders']);
Route::get('/prestadores/ordenes', [ServiceProviderController::class, 'checkOrders']);
Route::get('/prestadores/solicitud_orden/{id}', [ServiceProviderController::class, 'answerOrder']);
Route::get('/prestadores/orden/{id}', [ServiceProviderController::class, 'getOrder']);
Route::get('/prestadores/orden-detalle/{id}', [ServiceProviderController::class, 'getOrderDetail']);
Route::get('/prestadores/orden-detalle-individual', [ServiceProviderController::class, 'getOrderDetailIndividual']);
Route::get('/prestadores/orden-detalle-individual-laboratorio', [ServiceProviderController::class, 'getOrderDetailIndividualLaboratorio']);
Route::get('/prestadores/planificar-orden', [ServiceProviderController::class, 'planificarOrden']);
Route::get('/prestadores/planificacion/{id}', [ServiceProviderController::class, 'getPlanificacion']);
Route::post('/prestadores/subir-resultado', [ServiceProviderController::class, 'uploadResult']);

/* Prestaciones */
Route::get('/admin/crear-prestacion', [AdminController::class, 'newPrestacion']);
Route::get('/admin/prestaciones-creadas', [AdminController::class, 'listPrestacionesCreadas']);
Route::get('/admin/prestacion/{id}', [AdminController::class, 'getPrestacionCreada']);
Route::post('/admin/crear-prestacion', [AdminController::class, 'storePrestacionCreada']);
Route::post('/admin/actualizar-prestacion', [AdminController::class, 'updatePrestacionCreada']);

/* Unidades de Servicios */
Route::get('/admin/crear-unidad-servicio', [AdminController::class, 'newUnidadServicio']);
Route::get('/admin/unidades-servicios', [AdminController::class, 'listUnidadesServicios']);
Route::get('/admin/unidad-servicio/{id}', [AdminController::class, 'getUnidadServicio']);
Route::post('/admin/crear-unidad-servicio', [AdminController::class, 'storeUnidadServicio']);
Route::post('/admin/actualizar-unidad-servicio', [AdminController::class, 'updateUnidadServicio']);

/* Prestación Servicio */
Route::get('/admin/crear-prestacion-servicio', [AdminController::class, 'newPrestacionServicio']);
Route::get('/admin/prestaciones-servicios', [AdminController::class, 'listPrestacionesServicios']);
Route::get('/admin/prestacion-servicio/{id}', [AdminController::class, 'listPrestacionesServiciosPorPrestador']);
Route::post('/admin/asignar-prestacion-servicio', [AdminController::class, 'asignarPrestacionesServiciosPorPrestador']);

/* Test */
Route::get('/admin/carga-pacientes-test', [AdminController::class, 'loadPacientesTest']);

/* Power BI */
Route::get('/admin/credenciales-powerbi', [AdminController::class, 'showCredencialesPowerBI']);
Route::get('/admin/agregar-credencial-powerbi', [AdminController::class, 'agregarCredencialPowerBI']);
Route::get('/admin/modificar-credencial-powerbi/{id}', [AdminController::class, 'getCredencialPowerBI']);
Route::post('/admin/agregar-credencial-powerbi', [AdminController::class, 'storeCredencialPowerBI']);
Route::post('/admin/actualizar-credencial-powerbi', [AdminController::class, 'updateCredencialPowerBI']);

Route::get('/admin/tab-reportes-powerbi', [AdminController::class, 'showTabReportesPowerBI']);
Route::get('/admin/agregar-tab-reporte-powerbi', [AdminController::class, 'agregarTabReportePowerBI']);
Route::get('/admin/modificar-tab-reporte-powerbi/{id}', [AdminController::class, 'getTabReportePowerBI']);
Route::post('/admin/agregar-tab-reporte-powerbi', [AdminController::class, 'storeTabReportePowerBI']);
Route::post('/admin/actualizar-tab-reporte-powerbi', [AdminController::class, 'updateTabReportePowerBI']);

Route::get('/admin/asignacion-reportes-powerbi', [AdminController::class, 'showReportesAsignadosPowerBI']);
Route::get('/admin/asignar-reporte-powerbi', [AdminController::class, 'asignarReportePowerBI']);
Route::get('/admin/modificar-reporte-powerbi/{id}', [AdminController::class, 'getAsignarReportePowerBI']);
Route::post('/admin/asignar-reporte-powerbi', [AdminController::class, 'storeReporteAsignadoPowerBI']);
Route::post('/admin/actualizar-asignar-reporte-powerbi', [AdminController::class, 'updateReporteAsignadoPowerBI']);

Route::get('/clientes/reportes-powerbi', [ClientController::class, 'listReportesPowerBi']);
Route::get('/clientes/reporte-powerbi/{id}', [ClientController::class, 'showReportesPowerById']);

Route::get('/admin/brokers', [AdminController::class, 'showBrokersPowerById']);
Route::get('/admin/broker/{id}', [AdminController::class, 'getBrokerPowerById']);
Route::get('/admin/agregar-broker-powerbi/{id}', [AdminController::class, 'addBrokerPowerBI']);
Route::post('/admin/agregar-broker-powerbi', [AdminController::class, 'storeBrokerAsignadoPowerBI']);
Route::post('/admin/actualizar-broker-powerbi', [AdminController::class, 'updateBrokerAsignadoPowerBI']);

Route::get('/admin/aseguradora-brokers', [AdminController::class, 'showBrokersByAseguradora']);
Route::get('/admin/aseguradora/{id}', [AdminController::class, 'getBrokerAseguradoraPowerById']);
Route::get('/admin/agregar-aseguradora-powerbi/{id}', [AdminController::class, 'addAseguradoraPowerBI']);
Route::post('/admin/agregar-aseguradora-powerbi', [AdminController::class, 'storeAseguradoraAsignadaPowerBI']);
Route::post('/admin/actualizar-aseguradora-powerbi', [AdminController::class, 'updateAseguradoraAsignadaPowerBI']);

Route::get('/admin/obtener-empresas/{id}', [AdminController::class, 'obtenerEmpresasByCodigoGrupo']);
Route::get('/admin/obtener-sucursales/{id}', [AdminController::class, 'obtenerSucursalesByCodigoEmpresa']);

Route::get('/authPBI', [ClientController::class, 'testAuth']);
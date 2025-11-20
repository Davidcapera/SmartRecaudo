<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminUsuariosController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\CuentaCobroController;
use App\Http\Controllers\OrdenPagoController;
use App\Http\Controllers\CuentaPorPagarController;



Route::get('/', function () {
    return redirect()->route('login');
});

// Autenticacion
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Rutas Autenticadas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    
    // Dashboard principal (redirige según rol)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notificaciones', [DashboardController::class, 'notificaciones'])->name('notificaciones');

    /*
    |--------------------------------------------------------------------------
    | Rutas de CONTRATISTA
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:contratista'])->prefix('contratista')->name('contratista.')->group(function () {
        
        // Contratos
        Route::get('/contratos', [ContratoController::class, 'misContratos'])->name('contratos.index');
        Route::post('/contratos', [ContratoController::class, 'store'])->name('contratos.store');
        Route::put('/contratos/{contrato}', [ContratoController::class, 'update'])->name('contratos.update');
        
        // Actividades
        Route::get('/actividades', [ActividadController::class, 'misActividades'])->name('actividades.index');
        Route::post('/actividades/{actividad}/evidencia', [ActividadController::class, 'cargarEvidencia'])->name('actividades.evidencia');
        
        // Cuentas de Cobro
        Route::get('/cuentas-cobro', [CuentaCobroController::class, 'misCuentas'])->name('cuentas.index');
        Route::get('/cuentas-cobro/crear/{actividad}', [CuentaCobroController::class, 'create'])->name('cuentas.create');
        Route::post('/cuentas-cobro', [CuentaCobroController::class, 'store'])->name('cuentas.store');
        
        // Cuentas por Pagar
        Route::get('/cuentas-por-pagar', [CuentaPorPagarController::class, 'misCuentas'])->name('cuentas-por-pagar.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Rutas de SUPERVISOR
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:supervisor'])->prefix('supervisor')->name('supervisor.')->group(function () {
        
        // Contratos
        Route::get('/contratos/pendientes', [ContratoController::class, 'pendientes'])->name('contratos.pendientes');
        Route::get('/contratos/aprobados', [ContratoController::class, 'aprobados'])->name('contratos.aprobados');
        Route::post('/contratos/{contrato}/aprobar', [ContratoController::class, 'aprobar'])->name('contratos.aprobar');
        Route::post('/contratos/{contrato}/rechazar', [ContratoController::class, 'rechazar'])->name('contratos.rechazar');
        
        // Actividades
        Route::post('/contratos/{contrato}/actividades', [ActividadController::class, 'store'])->name('actividades.store');
        Route::get('/actividades/pendientes', [ActividadController::class, 'pendientesValidacion'])->name('actividades.pendientes');
        Route::post('/actividades/{actividad}/aprobar', [ActividadController::class, 'aprobar'])->name('actividades.aprobar');
        Route::post('/actividades/{actividad}/rechazar', [ActividadController::class, 'rechazar'])->name('actividades.rechazar');
        Route::put('/actividades/{actividad}', [ActividadController::class, 'update'])->name('actividades.update');
        
        // Cuentas de Cobro
        Route::get('/cuentas-cobro/pendientes', [CuentaCobroController::class, 'pendientes'])->name('cuentas.pendientes');
        Route::post('/cuentas-cobro/{cuenta}/aprobar', [CuentaCobroController::class, 'aprobar'])->name('cuentas.aprobar');
        Route::post('/cuentas-cobro/{cuenta}/rechazar', [CuentaCobroController::class, 'rechazar'])->name('cuentas.rechazar');
    });

    /*
    |--------------------------------------------------------------------------
    | Rutas de TESORERÍA
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:tesoreria'])->prefix('tesoreria')->name('tesoreria.')->group(function () {
        
        // Órdenes de Pago
        Route::get('/ordenes-pago', [OrdenPagoController::class, 'index'])->name('ordenes.index');
        Route::post('/ordenes-pago', [OrdenPagoController::class, 'store'])->name('ordenes.store');
        Route::post('/ordenes-pago/{orden}/validar-fondos', [OrdenPagoController::class, 'validarFondos'])->name('ordenes.validar');
        Route::get('/ordenes-pago/{orden}/pagar', [OrdenPagoController::class, 'formPago'])->name('ordenes.form-pago');
        Route::post('/ordenes-pago/{orden}/pagar', [OrdenPagoController::class, 'pagar'])->name('ordenes.pagar');
        
        // Cuentas por Pagar
        Route::get('/cuentas-por-pagar', [CuentaPorPagarController::class, 'index'])->name('cuentas-por-pagar.index');
        Route::post('/cuentas-por-pagar/{cuenta}/pago', [CuentaPorPagarController::class, 'registrarPago'])->name('cuentas-por-pagar.pago');
        Route::put('/cuentas-por-pagar/{cuenta}/fecha', [CuentaPorPagarController::class, 'actualizarFecha'])->name('cuentas-por-pagar.fecha');
        Route::post('/cuentas-por-pagar/{cuenta}/cancelar', [CuentaPorPagarController::class, 'cancelar'])->name('cuentas-por-pagar.cancelar');
    });

    /*
    |--------------------------------------------------------------------------
    | Rutas de ALCALDE
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:alcalde'])->prefix('alcalde')->name('alcalde.')->group(function () {
        Route::get('/ordenes-pago/pendientes', [OrdenPagoController::class, 'pendientes'])->name('ordenes.pendientes');
        Route::get('/ordenes-pago/{orden}/preview', [OrdenPagoController::class, 'preview'])->name('ordenes.preview');
        Route::post('/ordenes-pago/{orden}/aprobar', [OrdenPagoController::class, 'aprobar'])->name('ordenes.aprobar');
        Route::post('/ordenes-pago/{orden}/rechazar', [OrdenPagoController::class, 'rechazar'])->name('ordenes.rechazar');
    });

    /*
    |--------------------------------------------------------------------------
    | Rutas de ADMIN (Gestión de Usuarios)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [AdminUsuariosController::class, 'dashboard'])->name('dashboard');
        
        // Gestión de Usuarios
        Route::get('/usuarios', [AdminUsuariosController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/crear', [AdminUsuariosController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [AdminUsuariosController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}', [AdminUsuariosController::class, 'show'])->name('usuarios.show');
        Route::get('/usuarios/{usuario}/editar', [AdminUsuariosController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{usuario}', [AdminUsuariosController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{usuario}', [AdminUsuariosController::class, 'destroy'])->name('usuarios.destroy');
        Route::post('/usuarios/{usuario}/toggle-activo', [AdminUsuariosController::class, 'toggleActivo'])->name('usuarios.toggle-activo');
        Route::post('/usuarios/{usuario}/reset-password', [AdminUsuariosController::class, 'resetPassword'])->name('usuarios.reset-password');
    });

    /*
    |--------------------------------------------------------------------------
    | Rutas Compartidas (Todos los roles autenticados)
    |--------------------------------------------------------------------------
    */
    
    // Contratos
    Route::get('/contratos/{contrato}', [ContratoController::class, 'show'])->name('contratos.show');
    Route::get('/contratos/{contrato}/descargar', [ContratoController::class, 'descargar'])->name('contratos.descargar');
    
    // Actividades
    Route::get('/actividades/{actividad}', [ActividadController::class, 'show'])->name('actividades.show');
    Route::get('/actividades/{actividad}/evidencia', [ActividadController::class, 'descargarEvidencia'])->name('actividades.evidencia.descargar');
    
    // Cuentas de Cobro
    Route::get('/cuentas-cobro/{cuenta}', [CuentaCobroController::class, 'show'])->name('cuentas.show');
    Route::get('/cuentas-cobro/{cuenta}/evidencia', [CuentaCobroController::class, 'descargarEvidencia'])->name('cuentas.evidencia.descargar');
    Route::get('/cuentas-cobro/{cuenta}/informe', [CuentaCobroController::class, 'descargarInformeCumplimiento'])->name('cuentas.informe.descargar');
    
    // Órdenes de Pago
    Route::get('/ordenes-pago/{orden}', [OrdenPagoController::class, 'show'])->name('ordenes.show');
    
    // Cuentas por Pagar
    Route::get('/cuentas-por-pagar/{cuenta}', [CuentaPorPagarController::class, 'show'])->name('cuentas-por-pagar.show');
});
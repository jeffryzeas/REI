<?php

use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\BoletaController;
use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DespachoController;
use App\Http\Controllers\EtiquetaController;
use App\Http\Controllers\OrdenTrabajoController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PerfilNegocioController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\TransporteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\CheckModule;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totBoletas'      => \App\Models\Boleta::count(),
        'totOrdenes'      => \App\Models\OrdenTrabajo::count(),
        'totPendientes'   => \App\Models\OrdenTrabajo::where('estado', 'pendiente')->count(),
        'totDespachos'    => \App\Models\Despacho::count(),
        'totCertificados' => \App\Models\Certificado::count(),
        'totEtiquetas'    => \App\Models\Etiqueta::count(),
        'despMes'         => \App\Models\Despacho::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
        'despRuta'        => \App\Models\Despacho::where('estado', 'parcial')->count(),
        'despTerminados'  => \App\Models\Despacho::where('estado', 'completo')->count(),
        'ultimosDespachos'=> \App\Models\Despacho::with('ordenTrabajo')->orderByDesc('id')->limit(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Cambiar la propia contraseña
    Route::get('/cambiar-clave', fn () => view('perfil.password'))->name('password.form');

    // Perfil personal (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modulos operativos (protegidos por permiso)
    Route::get('boletas-reporte', [BoletaController::class, 'reporte'])->name('boletas.reporte')->middleware(CheckModule::class . ':boletas');
    Route::resource('boletas', BoletaController::class)->middleware(CheckModule::class . ':boletas');
    // Documentos que SOLO nacen del Despacho (no se crean manualmente).
    Route::resource('ordenes', OrdenTrabajoController::class)->parameters(['ordenes' => 'orden'])->except(['create', 'store'])->middleware(CheckModule::class . ':ordenes');
    Route::get('despachos-exportar', [DespachoController::class, 'exportar'])->name('despachos.exportar')->middleware(CheckModule::class . ':despachos');
    Route::resource('despachos', DespachoController::class)->middleware(CheckModule::class . ':despachos');
    Route::get('despachos/{despacho}/llenar', [DespachoController::class, 'llenar'])->name('despachos.llenar')->middleware(CheckModule::class . ':despachos');
    // El Certificado se llena solo (desde el Despacho): aquí solo se ve/imprime.
    Route::resource('certificados', CertificadoController::class)->only(['index', 'show', 'destroy'])->middleware(CheckModule::class . ':certificados');
    Route::resource('etiquetas', EtiquetaController::class)->except(['create', 'store'])->middleware(CheckModule::class . ':etiquetas');

    // Catalogos
    Route::resource('clientes', ClienteController::class)->middleware(CheckModule::class . ':clientes');
    Route::resource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor'])->middleware(CheckModule::class . ':proveedores');
    Route::resource('personal', PersonalController::class)->parameters(['personal' => 'persona'])->middleware(CheckModule::class . ':personal');
    Route::resource('transportes', TransporteController::class)->middleware(CheckModule::class . ':transporte');

    // Auditoria (solo lectura)
    Route::get('auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index')->middleware(CheckModule::class . ':auditoria');

    // Administracion (solo admin)
    Route::resource('usuarios', UsuarioController::class)->parameters(['usuarios' => 'usuario'])->middleware(CheckModule::class . ':usuarios');
    Route::get('logs', [LogController::class, 'index'])->name('logs.index')->middleware(CheckModule::class . ':logs');
    Route::post('logs/limpiar', [LogController::class, 'limpiar'])->name('logs.limpiar')->middleware(CheckModule::class . ':logs');

    Route::get('perfil-negocio', [PerfilNegocioController::class, 'edit'])->name('perfil.edit')->middleware(CheckModule::class . ':perfil');
    Route::put('perfil-negocio', [PerfilNegocioController::class, 'update'])->name('perfil.update')->middleware(CheckModule::class . ':perfil');

    // PDFs (mPDF)
    Route::get('pdf/orden/{orden}', [PdfController::class, 'orden'])->name('pdf.orden');
    Route::get('pdf/despacho/{despacho}', [PdfController::class, 'despacho'])->name('pdf.despacho');
    Route::get('pdf/certificado/{certificado}', [PdfController::class, 'certificado'])->name('pdf.certificado');
    Route::get('pdf/etiqueta/{etiqueta}', [PdfController::class, 'etiqueta'])->name('pdf.etiqueta');
});

require __DIR__.'/auth.php';

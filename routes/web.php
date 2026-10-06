<?php

use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\BoletaController;
use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\CargaController;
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
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\DesechoController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\InformeEstanonController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\PichingaController;
use App\Http\Controllers\PinturaController;
use App\Http\Controllers\ResumenController;
use App\Http\Controllers\SolventeController;
use App\Http\Controllers\TransporteController;
use App\Http\Controllers\FirmaConfiguracionController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\CheckModule;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard', function () {
    // Alertas de inventario (lo que está por agotarse)
    $alertas = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('insumos')) {
            foreach (\App\Models\Insumo::all() as $i) {
                if ($i->porAgotarse()) {
                    $alertas->push(['tipo' => 'Insumo', 'codigo' => $i->codigo, 'nombre' => $i->nombre, 'valor' => rtrim(rtrim(number_format($i->stock(), 2), '0'), '.') . ' ' . $i->unidad, 'url' => route('insumos.show', $i)]);
                }
            }
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('pinturas')) {
            foreach (\App\Models\Pintura::where('estado', 'activo')->get() as $pt) {
                if ($pt->porAgotarse()) {
                    $alertas->push(['tipo' => 'Pintura', 'codigo' => $pt->codigo, 'nombre' => $pt->nombre, 'valor' => rtrim(rtrim(number_format($pt->disponible(), 2), '0'), '.') . ' cub', 'url' => route('pinturas.show', $pt)]);
                }
            }
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('solventes')) {
            foreach (\App\Models\Solvente::where('estado', 'activo')->get() as $sv) {
                if ($sv->disponible() <= 5) {
                    $alertas->push(['tipo' => 'Solvente', 'codigo' => $sv->codigo, 'nombre' => $sv->nombre, 'valor' => rtrim(rtrim(number_format($sv->disponible(), 2), '0'), '.') . ' gal', 'url' => route('solventes.show', $sv)]);
                }
            }
        }
    } catch (\Throwable $e) {
    }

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
        'alertas'         => $alertas,
        'invSolventes'    => \Illuminate\Support\Facades\Schema::hasTable('solventes') ? \App\Models\Solvente::where('estado', 'activo')->count() : 0,
        'invPinturas'     => \Illuminate\Support\Facades\Schema::hasTable('pinturas') ? \App\Models\Pintura::where('estado', 'activo')->count() : 0,
        'invInsumos'      => \Illuminate\Support\Facades\Schema::hasTable('insumos') ? \App\Models\Insumo::count() : 0,
        'invDesechos'     => \Illuminate\Support\Facades\Schema::hasTable('desechos') ? \App\Models\Desecho::whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)->count() : 0,
        'invPichingas'    => \Illuminate\Support\Facades\Schema::hasTable('pichinga_movimientos') ? (int) \App\Models\PichingaMovimiento::where('movimiento', 'lavada')->whereDate('fecha', now()->toDateString())->sum('cantidad') : 0,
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
    Route::get('boletas-reporte/pdf', [BoletaController::class, 'reportePdf'])->name('boletas.reportePdf')->middleware(CheckModule::class . ':boletas');
    Route::get('boletas/{boleta}/pdf', [BoletaController::class, 'pdf'])->name('boletas.pdf')->middleware(CheckModule::class . ':boletas');
    Route::post('boletas/{boleta}/pdf-imagen', [BoletaController::class, 'pdfImagen'])->name('boletas.pdfImagen')->middleware(CheckModule::class . ':boletas');
    Route::resource('boletas', BoletaController::class)->middleware(CheckModule::class . ':boletas');

    // Informe mensual de estañones · solo recolecciones de proveedores
    Route::get('informes-estanones', [InformeEstanonController::class, 'index'])->name('informes-estanones.index')->middleware(CheckModule::class . ':informes_estanones');
    Route::post('informes-estanones', [InformeEstanonController::class, 'store'])->name('informes-estanones.store')->middleware(CheckModule::class . ':informes_estanones');
    Route::get('informes-estanones/{informe}', [InformeEstanonController::class, 'show'])->name('informes-estanones.show')->middleware(CheckModule::class . ':informes_estanones');
    Route::post('informes-estanones/{informe}/sincronizar', [InformeEstanonController::class, 'sincronizar'])->name('informes-estanones.sincronizar')->middleware(CheckModule::class . ':informes_estanones');
    Route::put('informes-estanones/{informe}/firmas', [InformeEstanonController::class, 'updateFirmas'])->name('informes-estanones.firmas')->middleware(CheckModule::class . ':informes_estanones');
    Route::put('informes-estanones/{informe}/comentarios', [InformeEstanonController::class, 'updateComentariosIndividuales'])->name('informes-estanones.comentarios')->middleware(CheckModule::class . ':informes_estanones');
    Route::post('informes-estanones/{informe}/comentario-masivo', [InformeEstanonController::class, 'aplicarComentario'])->name('informes-estanones.comentario-masivo')->middleware(CheckModule::class . ':informes_estanones');
    Route::get('informes-estanones/{informe}/pdf', [InformeEstanonController::class, 'pdf'])->name('informes-estanones.pdf')->middleware(CheckModule::class . ':informes_estanones');
    // Documentos que SOLO nacen del Despacho (no se crean manualmente).
    Route::post('ordenes/{orden}/finalizar', [OrdenTrabajoController::class, 'finalizar'])->name('ordenes.finalizar')->middleware(CheckModule::class . ':ordenes');
    Route::resource('ordenes', OrdenTrabajoController::class)->parameters(['ordenes' => 'orden'])->except(['create', 'store'])->middleware(CheckModule::class . ':ordenes');
    Route::get('despachos-exportar', [DespachoController::class, 'exportar'])->name('despachos.exportar')->middleware(CheckModule::class . ':despachos');
    Route::resource('despachos', DespachoController::class)->middleware(CheckModule::class . ':despachos');
    Route::get('despachos/{despacho}/llenar', [DespachoController::class, 'llenar'])->name('despachos.llenar')->middleware(CheckModule::class . ':despachos');
    // El Certificado se llena solo (desde el Despacho): aquí solo se ve/imprime.
    Route::resource('certificados', CertificadoController::class)->only(['index', 'show', 'edit', 'update', 'destroy'])->middleware(CheckModule::class . ':certificados');
    Route::resource('etiquetas', EtiquetaController::class)->except(['create', 'store'])->middleware(CheckModule::class . ':etiquetas');

    // Cargas por viaje / trailer · productos y bloques exclusivos de cada viaje
    Route::get('cargas', [CargaController::class, 'index'])->name('cargas.index')->middleware(CheckModule::class . ':cargas');
    Route::post('cargas', [CargaController::class, 'store'])->name('cargas.store')->middleware(CheckModule::class . ':cargas');
    Route::get('cargas/{carga}', [CargaController::class, 'show'])->name('cargas.show')->middleware(CheckModule::class . ':cargas');
    Route::put('cargas/{carga}', [CargaController::class, 'update'])->name('cargas.update')->middleware(CheckModule::class . ':cargas');
    Route::delete('cargas/{carga}', [CargaController::class, 'destroy'])->name('cargas.destroy')->middleware(CheckModule::class . ':cargas');
    Route::post('cargas/{carga}/productos', [CargaController::class, 'agregarProducto'])->name('cargas.productos.store')->middleware(CheckModule::class . ':cargas');
    Route::put('cargas/{carga}/productos/{producto}', [CargaController::class, 'actualizarProducto'])->name('cargas.productos.update')->middleware(CheckModule::class . ':cargas');
    Route::delete('cargas/{carga}/productos/{producto}', [CargaController::class, 'borrarProducto'])->name('cargas.productos.destroy')->middleware(CheckModule::class . ':cargas');
    Route::post('cargas/{carga}/bloques', [CargaController::class, 'agregarBloque'])->name('cargas.bloques.store')->middleware(CheckModule::class . ':cargas');
    Route::put('cargas/{carga}/bloques/{bloque}', [CargaController::class, 'actualizarBloque'])->name('cargas.bloques.update')->middleware(CheckModule::class . ':cargas');
    Route::delete('cargas/{carga}/bloques/{bloque}', [CargaController::class, 'borrarBloque'])->name('cargas.bloques.destroy')->middleware(CheckModule::class . ':cargas');
    Route::post('cargas/{carga}/bloques/{bloque}/items', [CargaController::class, 'agregarItem'])->name('cargas.items.store')->middleware(CheckModule::class . ':cargas');
    Route::put('cargas/{carga}/bloques/{bloque}/items/{item}', [CargaController::class, 'actualizarItem'])->name('cargas.items.update')->middleware(CheckModule::class . ':cargas');
    Route::delete('cargas/{carga}/bloques/{bloque}/items/{item}', [CargaController::class, 'borrarItem'])->name('cargas.items.destroy')->middleware(CheckModule::class . ':cargas');
    Route::post('cargas/{carga}/finalizar', [CargaController::class, 'finalizar'])->name('cargas.finalizar')->middleware(CheckModule::class . ':cargas');
    Route::post('cargas/{carga}/restaurar', [CargaController::class, 'restaurar'])->name('cargas.restaurar')->middleware(CheckModule::class . ':cargas');
    Route::get('cargas/{carga}/pdf', [CargaController::class, 'pdf'])->name('cargas.pdf')->middleware(CheckModule::class . ':cargas');

    // Catalogos
    Route::resource('clientes', ClienteController::class)->middleware(CheckModule::class . ':clientes');
    Route::resource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor'])->middleware(CheckModule::class . ':proveedores');
    Route::resource('personal', PersonalController::class)->parameters(['personal' => 'persona'])->middleware(CheckModule::class . ':personal');
    Route::get('configuracion-firmas', [FirmaConfiguracionController::class, 'index'])->name('firmas.index')->middleware(CheckModule::class . ':personal');
    Route::put('configuracion-firmas', [FirmaConfiguracionController::class, 'update'])->name('firmas.update')->middleware(CheckModule::class . ':personal');
    Route::resource('transportes', TransporteController::class)->middleware(CheckModule::class . ':transporte');

    // Inventario · Solventes
    Route::resource('solventes', SolventeController::class)->middleware(CheckModule::class . ':solventes');
    Route::post('solventes/{solvente}/consumo', [SolventeController::class, 'consumo'])->name('solventes.consumo')->middleware(CheckModule::class . ':solventes');
    Route::put('solventes/{solvente}/consumo/{consumo}', [SolventeController::class, 'actualizarConsumo'])->name('solventes.consumo.actualizar')->middleware(CheckModule::class . ':solventes');
    Route::delete('solventes/{solvente}/consumo/{consumo}', [SolventeController::class, 'borrarConsumo'])->name('solventes.consumo.borrar')->middleware(CheckModule::class . ':solventes');
    Route::post('solventes/{solvente}/finalizar', [SolventeController::class, 'finalizar'])->name('solventes.finalizar')->middleware(CheckModule::class . ':solventes');
    Route::get('solventes/{solvente}/pdf', [SolventeController::class, 'pdf'])->name('solventes.pdf')->middleware(CheckModule::class . ':solventes');

    // Inventario · Pintura
    Route::resource('pinturas', PinturaController::class)->middleware(CheckModule::class . ':pinturas');
    Route::post('pinturas/{pintura}/entrada', [PinturaController::class, 'agregarEntrada'])->name('pinturas.entrada')->middleware(CheckModule::class . ':pinturas');
    Route::post('pinturas/{pintura}/gasto', [PinturaController::class, 'gasto'])->name('pinturas.gasto')->middleware(CheckModule::class . ':pinturas');
    Route::get('pinturas/{pintura}/pdf', [PinturaController::class, 'pdf'])->name('pinturas.pdf')->middleware(CheckModule::class . ':pinturas');
    Route::delete('pinturas/{pintura}/gasto/{gasto}', [PinturaController::class, 'borrarGasto'])->name('pinturas.gasto.borrar')->middleware(CheckModule::class . ':pinturas');
    Route::put('pinturas/{pintura}/gasto/{gasto}', [PinturaController::class, 'actualizarGasto'])->name('pinturas.gasto.actualizar')->middleware(CheckModule::class . ':pinturas');
    Route::put('pinturas/{pintura}/entrada/{entrada}', [PinturaController::class, 'actualizarEntrada'])->name('pinturas.entrada.actualizar')->middleware(CheckModule::class . ':pinturas');
    Route::delete('pinturas/{pintura}/entrada/{entrada}', [PinturaController::class, 'borrarEntrada'])->name('pinturas.entrada.borrar')->middleware(CheckModule::class . ':pinturas');

    // Inventario · Insumos (trapos, fibra, alambrina, esponja, otros)
    Route::resource('insumos', InsumoController::class)->middleware(CheckModule::class . ':insumos');
    Route::post('insumos/{insumo}/movimiento', [InsumoController::class, 'movimiento'])->name('insumos.movimiento')->middleware(CheckModule::class . ':insumos');
    Route::delete('insumos/{insumo}/movimiento/{movimiento}', [InsumoController::class, 'borrarMovimiento'])->name('insumos.movimiento.borrar')->middleware(CheckModule::class . ':insumos');
    Route::get('insumos/{insumo}/pdf', [InsumoController::class, 'pdf'])->name('insumos.pdf')->middleware(CheckModule::class . ':insumos');

    // Desechos de envases
    Route::get('desechos/informe/pdf', [DesechoController::class, 'pdf'])->name('desechos.pdf')->middleware(CheckModule::class . ':desechos');
    Route::resource('desechos', DesechoController::class)->except(['show'])->middleware(CheckModule::class . ':desechos');

    // Lavado de pichingas
    Route::get('pichingas', [PichingaController::class, 'index'])->name('pichingas.index')->middleware(CheckModule::class . ':pichingas');
    Route::get('pichingas-historial', [PichingaController::class, 'historial'])->name('pichingas.historial')->middleware(CheckModule::class . ':pichingas');
    Route::get('pichingas-historial/pdf', [PichingaController::class, 'pdf'])->name('pichingas.pdf')->middleware(CheckModule::class . ':pichingas');
    Route::post('pichingas', [PichingaController::class, 'store'])->name('pichingas.store')->middleware(CheckModule::class . ':pichingas');
    Route::get('pichingas-tipo/{tipo}', [PichingaController::class, 'show'])->name('pichingas.tipo.show')->middleware(CheckModule::class . ':pichingas');
    Route::post('pichingas-tipo/{tipo}/movimiento', [PichingaController::class, 'movimientoTipo'])->name('pichingas.tipo.movimiento')->middleware(CheckModule::class . ':pichingas');
    Route::post('pichingas-tipo', [PichingaController::class, 'agregarTipo'])->name('pichingas.tipo')->middleware(CheckModule::class . ':pichingas');
    Route::put('pichingas-tipo/{tipo}', [PichingaController::class, 'actualizarTipo'])->name('pichingas.tipo.actualizar')->middleware(CheckModule::class . ':pichingas');
    Route::patch('pichingas-tipo/{tipo}/estado', [PichingaController::class, 'estadoTipo'])->name('pichingas.tipo.estado')->middleware(CheckModule::class . ':pichingas');
    Route::delete('pichingas-tipo/{tipo}', [PichingaController::class, 'borrarTipo'])->name('pichingas.tipo.borrar')->middleware(CheckModule::class . ':pichingas');
    Route::put('pichingas/{pichinga}', [PichingaController::class, 'update'])->name('pichingas.update')->middleware(CheckModule::class . ':pichingas');
    Route::delete('pichingas/{pichinga}', [PichingaController::class, 'destroy'])->name('pichingas.destroy')->middleware(CheckModule::class . ':pichingas');

    // Mensajes / SMS (central)
    Route::get('mensajes', [MensajeController::class, 'index'])->name('mensajes.index')->middleware(CheckModule::class . ':mensajes');

    // Reportes (solo vista en pantalla)
    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index')->middleware(CheckModule::class . ':reportes');
    Route::get('reportes/pdf', [ReporteController::class, 'pdf'])->name('reportes.pdf')->middleware(CheckModule::class . ':reportes');

    // Resumen del día (SMS maestro)
    Route::get('resumen-dia', [ResumenController::class, 'index'])->name('resumen.dia')->middleware(CheckModule::class . ':resumen');

    // Calculadora
    Route::get('calculadora', fn () => view('herramientas.calculadora'))->name('calculadora')->middleware(CheckModule::class . ':calculadora');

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
    Route::post('pdf/orden/{orden}/imagen', [PdfController::class, 'ordenImagen'])->name('pdf.ordenImagen');
    Route::get('pdf/despacho/{despacho}', [PdfController::class, 'despacho'])->name('pdf.despacho');
    Route::post('pdf/despacho/{despacho}/imagen', [PdfController::class, 'despachoImagen'])->name('pdf.despachoImagen');
    Route::get('pdf/certificado/{certificado}', [PdfController::class, 'certificado'])->name('pdf.certificado');
    Route::post('pdf/certificado/{certificado}/imagen', [PdfController::class, 'certificadoImagen'])->name('pdf.certificadoImagen');
    Route::get('pdf/etiqueta/{etiqueta}', [PdfController::class, 'etiqueta'])->name('pdf.etiqueta');
});

require __DIR__.'/auth.php';

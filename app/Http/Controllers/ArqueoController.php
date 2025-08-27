<?php

namespace App\Http\Controllers;

use App\Models\Arqueo;
use App\Models\Compra;
use App\Models\Empresa;
use App\Models\MovimientoCaja;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ArqueoController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        // Si el usuario está autenticado, obtener la empresa y compartirla en la vista
        $this->middleware(function ($request, $next) {
            if (Auth::check()) {
                // Obtener la empresa según el id de la empresa del usuario autenticado
                $empresa = Empresa::find(Auth::user()->empresa_id);
                // Compartir la variable 'empresa' con todas las vistas
                view()->share('empresa', $empresa);
            }
            return $next($request);
        });
    }

    public function index()
    {
        $arqueoAbierto = Arqueo::whereNull('fecha_cierre')
            ->where('empresa_id',Auth::user()->empresa_id)
            ->first();
        $arqueos = Arqueo::with('movimientos')
            ->where('empresa_id',Auth::user()->empresa_id)
            ->get();

        foreach ($arqueos as $arqueo){
            $arqueo->total_ingresos = $arqueo->movimientos->where('tipo','INGRESO')->sum('monto');
            $arqueo->total_egresos = $arqueo->movimientos->where('tipo','EGRESO')->sum('monto');
        }

        return view('admin.arqueos.index',compact('arqueos','arqueoAbierto'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.arqueos.create');
    }

    public function reportes()
    {
        return view('admin.arqueos.reportes');
    }

     public function generar_reporte(Request $request)
    {
        // Validar las fechas de inicio y fin requeridas para el reporte
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'porcentaje' => 'required|numeric|min:0|max:100',
        ]);

        $fecha_inicio = $request->fecha_inicio;
        $fecha_fin = $request->fecha_fin;
        $porcentaje = $request->porcentaje;

        // Obtener la información de la empresa del usuario autenticado
        $empresa = Empresa::where('id', Auth::user()->empresa_id)->first();

        // Consulta para los arqueos dentro del rango de fechas, filtrando por empresa
        // y cargando la relación 'movimientos' para los detalles del PDF
        $arqueos = Arqueo::with('movimientos')
            ->where('empresa_id', Auth::user()->empresa_id)
            // Asegurarse de incluir todo el día de fecha_fin
            ->whereBetween('fecha_apertura', [$fecha_inicio, $fecha_fin . ' 23:59:59'])
            ->orderBy('fecha_apertura', 'asc') // Ordenar ascendente para el reporte
            ->get();

        // Inicializar totales para el resumen general del reporte PDF
        $totalIngresosReporte = 0;
        $totalEgresosReporte = 0;
        $totalMontoInicialReporte = 0;
        $totalMontoFinalReporte = 0;

        // Iterar sobre los arqueos para calcular sus totales de movimientos
        // y los totales generales para el reporte
        foreach ($arqueos as $arqueo) {
            // Calcular ingresos y egresos específicos para cada arqueo a partir de sus movimientos
            $arqueo->total_ingresos = $arqueo->movimientos->where('tipo', 'INGRESO')->sum('monto');
            $arqueo->total_egresos = $arqueo->movimientos->where('tipo', 'EGRESO')->sum('monto');

            // Sumar a los totales generales del reporte
            $totalIngresosReporte += $arqueo->total_ingresos;
            $totalEgresosReporte += $arqueo->total_egresos;
            $totalMontoInicialReporte += $arqueo->monto_inicial ?? 0;
            $totalMontoFinalReporte += $arqueo->monto_final ?? 0;
        }

        // Calcular el saldo total del período para el reporte
        // (Suma de montos iniciales + suma de ingresos - suma de egresos)
        $saldoPeriodo = ($totalMontoInicialReporte + $totalIngresosReporte) - $totalEgresosReporte;

        // Definir el porcentaje de descuento (el mismo que en la vista principal)
        $porcentajeDescuento = $porcentaje;

        // Calcular monto descontado y monto neto después del descuento
        $montoDescontado = ($saldoPeriodo * $porcentajeDescuento) / 100;
        $montoNeto = $saldoPeriodo - $montoDescontado;

        // Preparar los datos para pasar a la vista del PDF
        $data = [
            'arqueos' => $arqueos,
            'empresa' => $empresa,
            'fecha_inicio' => Carbon::parse($fecha_inicio)->format('d/m/Y'),
            'fecha_fin' => Carbon::parse($fecha_fin)->format('d/m/Y'),
            'totalIngresosReporte' => $totalIngresosReporte,
            'totalEgresosReporte' => $totalEgresosReporte,
            'totalMontoInicialReporte' => $totalMontoInicialReporte,
            'totalMontoFinalReporte' => $totalMontoFinalReporte,
            'saldoPeriodo' => $saldoPeriodo,
            'porcentajeDescuento' => $porcentajeDescuento,
            'montoDescontado' => $montoDescontado,
            'montoNeto' => $montoNeto,
        ];

        $pdf = PDF::loadView('admin.arqueos.generar_reporte',$data)
            ->setPaper('letter','landscape');
        return $pdf->stream();


        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([
            'fecha_apertura'=>'required',
        ]);

        $arqueo = new Arqueo();

        $arqueo->fecha_apertura = $request->fecha_apertura;
        $arqueo->monto_inicial = $request->monto_inicial;
        $arqueo->descripcion = $request->descripcion;

        $arqueo->empresa_id = Auth::user()->empresa_id;

        $arqueo->save();

        return redirect()->route('admin.arqueos.index')
            ->with('mensaje','Se registro el arqueo de la manera correcta')
            ->with('icono','success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $arqueo = Arqueo::find($id)->first();
        $movimientos = MovimientoCaja::where('arqueo_id',$id)->get();
        return view('admin.arqueos.show',compact('arqueo','movimientos'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Arqueo $arqueo, $id)
    {
        $arqueo = Arqueo::find($id)->first();
        return view('admin.arqueos.edit',compact('arqueo'));
    }

    public function ingresoegreso($id){
        $arqueo = Arqueo::find($id);
        return view('admin.arqueos.ingreso-egreso',compact('arqueo'));
    }

    public function reporteArqueo($id)
    {
        $arqueo = Arqueo::with('movimientos')
            ->where('empresa_id', Auth::user()->empresa_id)
            ->findOrFail($id);
        
        // Obtener los totales de ingresos y egresos de los movimientos de caja
        $total_ingresos = $arqueo->movimientos->where('tipo', 'INGRESO')->sum('monto');
        $total_egresos = $arqueo->movimientos->where('tipo', 'EGRESO')->sum('monto');
        
        // Obtener los productos vendidos en el rango de fechas del arqueo
        $ventas = Venta::with(['detallesVenta.producto'])
            ->where('empresa_id', Auth::user()->empresa_id)
            ->whereBetween('fecha', [$arqueo->fecha_apertura, $arqueo->fecha_cierre ? $arqueo->fecha_cierre : now()])
            ->get();
        
        // Preparar el listado de productos agrupados por nombre
        $productosVendidos = [];
        foreach ($ventas as $venta) {
            foreach ($venta->detallesVenta as $detalle) {
                // Obtenemos el precio de venta del producto a través de la relación
                $precioVenta = $detalle->producto->precio_venta;
                
                // Calculamos el subtotal para este item
                $subtotalCalculado = $detalle->cantidad * $precioVenta;
                
                // Obtenemos el nombre del producto y su unidad de medida
                $nombreProducto = $detalle->producto->nombre;
                $unidadMedida = $detalle->producto->unidadMedida->nombre;

                if (isset($productosVendidos[$nombreProducto])) {
                    // Si el producto ya existe en el array, sumamos la cantidad y el subtotal
                    $productosVendidos[$nombreProducto]['cantidad'] += $detalle->cantidad;
                    $productosVendidos[$nombreProducto]['subtotal'] += $subtotalCalculado;
                } else {
                    // Si es la primera vez que encontramos este producto, lo inicializamos
                    $productosVendidos[$nombreProducto] = [
                        'cantidad' => $detalle->cantidad,
                        'subtotal' => $subtotalCalculado,
                        'unidad_medida' => $unidadMedida,
                    ];
                }
            }
        }


        // --- Agregamos la lógica para los productos comprados ---

        // Obtener los productos comprados en el rango de fechas del arqueo
        $compras = Compra::with(['detalles.producto'])
            ->where('empresa_id', Auth::user()->empresa_id)
            ->whereBetween('fecha', [$arqueo->fecha_apertura, $arqueo->fecha_cierre ? $arqueo->fecha_cierre : now()])
            ->get();

        // Preparar el listado de productos comprados agrupados por nombre
        $productosComprados = [];
        foreach ($compras as $compra) {
            foreach ($compra->detalles as $detalle) {
                $precioCompra = $detalle->producto->precio_compra;
                $subtotalCalculado = $detalle->cantidad * $precioCompra;
                
                // Obtenemos el nombre del producto y su unidad de medida
                $nombreProducto = $detalle->producto->nombre;
                $unidadMedida = $detalle->producto->unidadMedida->nombre;

                if (isset($productosComprados[$nombreProducto])) {
                    $productosComprados[$nombreProducto]['cantidad'] += $detalle->cantidad;
                    $productosComprados[$nombreProducto]['subtotal'] += $subtotalCalculado;
                } else {
                    $productosComprados[$nombreProducto] = [
                        'cantidad' => $detalle->cantidad,
                        'subtotal' => $subtotalCalculado,
                        'unidad_medida' => $unidadMedida,
                    ];
                }
            }
        }
        
        // Obtener la empresa para el reporte
        $empresa = Empresa::find(Auth::user()->empresa_id);
        
        $datos = [
            'arqueo' => $arqueo,
            'total_ingresos' => $total_ingresos,
            'total_egresos' => $total_egresos,
            'productosVendidos' => $productosVendidos,
            'productosComprados' => $productosComprados, 
            'empresa' => $empresa,
        ];
        
        $pdf = Pdf::loadView('admin.arqueos.reporte-de-arqueo', $datos);
        $pdf->setPaper('letter','portrait'); 

        return $pdf->stream('reporte_arqueo_' . $arqueo->id . '.pdf');

       
    }

    public function store_ingresos_egresos(Request $request){
       // $datos = request()->all();
        //return response()->json($datos);
        $request->validate([
            'monto'=>'required',
        ]);

        $movimiento = new MovimientoCaja();
        $movimiento->tipo = $request->tipo;
        $movimiento->monto = $request->monto;
        $movimiento->descripcion = $request->descripcion;
        $movimiento->arqueo_id = $request->id;
        $movimiento->save();

        return redirect()->route('admin.arqueos.index')
            ->with('mensaje','Se registro el movimiento de la manera correcta')
            ->with('icono','success');

    }

    public function cierre($id){
        $arqueo = Arqueo::find($id);
        return view('admin.arqueos.cierre',compact('arqueo'));
    }

    public function store_cierre(Request $request){
        //$datos = request()->all();
        //return response()->json($datos);
        $arqueo = Arqueo::find($request->id);
        $arqueo->fecha_cierre = $request->fecha_cierre;
        $arqueo->monto_final = $request->monto_final;
        $arqueo->save();

        return redirect()->route('admin.arqueos.index')
            ->with('mensaje','Se registro el cierre de la manera correcta')
            ->with('icono','success');
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([
            'fecha_apertura'=>'required',
        ]);

        $arqueo = Arqueo::find($id);

        $arqueo->fecha_apertura = $request->fecha_apertura;
        $arqueo->monto_inicial = $request->monto_inicial;
        $arqueo->descripcion = $request->descripcion;

        $arqueo->empresa_id = Auth::user()->empresa_id;

        $arqueo->save();

        return redirect()->route('admin.arqueos.index')
            ->with('mensaje','Se modifico el arqueo de la manera correcta')
            ->with('icono','success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Arqueo::destroy($id);
        return redirect()->route('admin.arqueos.index')
            ->with('mensaje','Se elimino el arqueo de la manera correcta')
            ->with('icono','success');
    }

    public function reporte(){

        $empresa = Empresa::where('id',Auth::user()->empresa_id)->first();

        $arqueos = Arqueo::with('movimientos')
            ->where('empresa_id',Auth::user()->empresa_id)
            ->get();

        foreach ($arqueos as $arqueo){
            $arqueo->total_ingresos = $arqueo->movimientos->where('tipo','INGRESO')->sum('monto');
            $arqueo->total_egresos = $arqueo->movimientos->where('tipo','EGRESO')->sum('monto');
        }

        $pdf = PDF::loadView('admin.arqueos.reporte',compact('arqueos','empresa'))
            ->setPaper('letter','landscape');
        return $pdf->stream();
    }
}

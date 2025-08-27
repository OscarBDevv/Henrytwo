<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Empresa;
use App\Models\Producto;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductoController extends Controller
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
        $productos = Producto::with('categoria')
            ->where('empresa_id',Auth::user()->empresa_id)
            ->get();
        return view('admin.productos.index',compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtener el último registro ordenado por código de forma descendente
        $lastSale = Producto::orderBy('codigo', 'desc')->first();

        // Si existe un último código, le sumamos 1. Si no, empezamos en 1.
        $nextCode = $lastSale ? $lastSale->codigo + 1 : 1;

        // Formatear el código para que tenga ceros a la izquierda (ej. 0001)
        $formattedCode = str_pad($nextCode, 4, '0', STR_PAD_LEFT);

        $unidadesMedidas = UnidadMedida::all();
        $categorias = Categoria::where('empresa_id',Auth::user()->empresa_id)->get();
        return view ('admin.productos.create',compact('categorias','unidadesMedidas','formattedCode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = request()->all();
        //return response()->json($datos);

        $request->validate([
            'codigo'=>'required|unique:productos,codigo',
            'nombre'=>'required',
            'unidad_medida_id'=>'required',
            'stock'=>'required',
            'stock_minimo'=>'required',
            'stock_maximo'=>'required',
            'precio_compra'=>'required',
            'precio_venta'=>'required',
            'fecha_ingreso'=>'required',
            'categoria_id'=>'required',
        ]);

        $producto = new Producto();

        $producto->codigo = $request->codigo;
        $producto->nombre = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->stock = $request->stock;
        $producto->stock_minimo = $request->stock_minimo;
        $producto->stock_maximo = $request->stock_maximo;
        $producto->precio_compra = $request->precio_compra;
        $producto->precio_venta = $request->precio_venta;
        $producto->fecha_ingreso = $request->fecha_ingreso;
        $producto->categoria_id = $request->categoria_id;
        $producto->unidad_medida_id = $request->unidad_medida_id;
        $producto->empresa_id = Auth::user()->empresa_id;

        if($request->hasFile('imagen')){
            $producto->imagen = $request->file('imagen')->store('productos','public');
        }

        $producto->save();

        return redirect()->route('admin.productos.index')
            ->with('mensaje','Se registro el producto de la manera correcta')
            ->with('icono','success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $producto = Producto::find($id);
        return view('admin.productos.show',compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $producto = Producto::find($id);
        $categorias = Categoria::all();
        $unidadesMedidas = UnidadMedida::all();
        return view('admin.productos.edit',compact('producto','categorias','unidadesMedidas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([
            'codigo'=>'required|unique:productos,codigo,'.$id,
            'nombre'=>'required',
            'unidad_medida_id'=>'required',
            'stock'=>'required',
            'stock_minimo'=>'required',
            'stock_maximo'=>'required',
            'precio_compra'=>'required',
            'precio_venta'=>'required',
            'fecha_ingreso'=>'required',
            'categoria_id'=>'required',
        ]);

        $producto = Producto::find($id);

        $producto->codigo = $request->codigo;
        $producto->nombre = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->stock = $request->stock;
        $producto->stock_minimo = $request->stock_minimo;
        $producto->stock_maximo = $request->stock_maximo;
        $producto->precio_compra = $request->precio_compra;
        $producto->precio_venta = $request->precio_venta;
        $producto->fecha_ingreso = $request->fecha_ingreso;
        $producto->categoria_id = $request->categoria_id;
        $producto->unidad_medida_id = $request->unidad_medida_id;
        $producto->empresa_id = Auth::user()->empresa_id;

        if($request->hasFile('imagen')){
            Storage::delete('public/'.$producto->imagen);
            $producto->imagen = $request->file('imagen')->store('productos','public');
        }

        $producto->save();

        return redirect()->route('admin.productos.index')
            ->with('mensaje','Se actualizo el producto de la manera correcta')
            ->with('icono','success');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $producto = Producto::find($id);
        Producto::destroy($id);
        Storage::delete('public/'.$producto->imagen);

        return redirect()->route('admin.productos.index')
            ->with('mensaje','Se elimino el producto de la manera correcta')
            ->with('icono','success');
    }

    public function reporte(){

        $empresa = Empresa::where('id',Auth::user()->empresa_id)->first();

        $productos = Producto::where('empresa_id',Auth::user()->empresa_id)->get();
        $pdf = PDF::loadView('admin.productos.reporte',compact('productos','empresa'))
                    ->setPaper('letter','landscape');
        return $pdf->stream();
    }
}

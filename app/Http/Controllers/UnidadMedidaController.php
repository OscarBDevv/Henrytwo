<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnidadMedidaController extends Controller
{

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

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $unidadMedidas = UnidadMedida::all();
        return view('admin.unidades_medidas.index', compact('unidadMedidas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.unidades_medidas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'abreviatura' => 'required|string|max:10',
            'numero' => 'required|numeric|min:0',
            'descripcion' => 'required|string|max:500',
        ]);

        $medida = new UnidadMedida();
        $medida->nombre = $request->nombre;
        $medida->abreviatura = $request->abreviatura;
        $medida->numero = $request->numero;
        $medida->descripcion = $request->descripcion;
        $medida->empresa_id = Auth::user()->empresa_id; // Asignar la empresa del usuario autenticado
        $medida->save();

         return redirect()->route('admin.unidades_medidas.index')
            ->with('mensaje','Unidad de medida creada exitosamente')
            ->with('icono','success');

    
    }

    /**
     * Display the specified resource.
     */
    public function show(UnidadMedida $unidadMedida)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $unidadMedida = UnidadMedida::findOrFail($id);
        return view('admin.unidades_medidas.edit', compact('unidadMedida'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $request->validate([
            'nombre' => 'required|string|max:255',
            'abreviatura' => 'required',
            'numero' => 'required',
            'descripcion' => 'required',
        ]);

        $unidadMedida = UnidadMedida::findOrFail($id);
        $unidadMedida->nombre = $request->nombre;
        $unidadMedida->abreviatura = $request->abreviatura;
        $unidadMedida->numero = $request->numero;
        $unidadMedida->descripcion = $request->descripcion;
        $unidadMedida->save();

        return redirect()->route('admin.unidades_medidas.index')
            ->with('mensaje', 'Unidad de medida actualizada exitosamente')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $unidadMedida = UnidadMedida::findOrFail($id);
        $unidadMedida->delete();

        return redirect()->route('admin.unidades_medidas.index')
            ->with('mensaje', 'Unidad de medida eliminada exitosamente')
            ->with('icono', 'success');
    }
}

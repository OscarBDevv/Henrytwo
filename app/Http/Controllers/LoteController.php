<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Lote;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoteController extends Controller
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
        // Obtener todos los lotes para la tabla principal, cargando la relación 'producto'
        $lotes = Lote::with('producto')->get();

        // Calcular la fecha de hoy y la fecha dentro de un mes
        $today = Carbon::today();
        $oneMonthFromNow = Carbon::today()->addMonth();

        // Obtener lotes que vencen en el próximo mes
        $expiringLotes = Lote::with('producto')
                            ->whereBetween('fecha_vencimiento', [$today, $oneMonthFromNow])
                            ->orderBy('fecha_vencimiento', 'asc')
                            ->get();

        // Pasar ambos conjuntos de datos a la vista
        return view('admin.lotes.index', compact('lotes', 'expiringLotes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Lote $lote)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lote $lote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lote $lote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lote $lote)
    {
        //
    }
}

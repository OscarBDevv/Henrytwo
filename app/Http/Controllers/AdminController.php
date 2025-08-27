<?php

namespace App\Http\Controllers;

use App\Models\Arqueo;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Compra;
use App\Models\Empresa;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index(){

        $empresa_id = Auth::check() ? Auth::user()->empresa_id : redirect()->route('login')->send();

        $total_roles = Role::where('empresa_id',$empresa_id)->count();
        $total_usuarios = User::where('empresa_id',$empresa_id)->count();
        $total_categorias = Categoria::where('empresa_id',$empresa_id)->count();
        $total_productos = Producto::where('empresa_id',$empresa_id)->count();
        $total_proveedores = Proveedor::where('empresa_id',$empresa_id)->count();
        $total_compras = Compra::where('empresa_id',$empresa_id)->count();
        $total_clientes = Cliente::where('empresa_id',$empresa_id)->count();
        $total_arqueos = Arqueo::where('empresa_id',$empresa_id)->count();
        $ventas = Venta::where('empresa_id',$empresa_id)->get();

        $empresa = Empresa::where('id',$empresa_id)->first();

        // Calcular el número de productos con stock bajo
        $productos = Producto::where('empresa_id', $empresa_id)->get();
        $productos_stock_bajo = 0;
        $total_valor_inventario = 0;

        foreach ($productos as $producto) {
            // Obtener el stock mínimo
            $minimo = $producto->stock_minimo ?? 0;

            // Si el stock del producto es menor o igual al mínimo, lo contamos
            if ($producto->stock <= $minimo) {
                $productos_stock_bajo++;
            }
            // Calcular el valor de cada producto y sumarlo al total
            $total_valor_inventario += $producto->stock * $producto->precio_compra;
        }
        
        return view('admin.index',compact(
            'empresa',
                 'total_roles',
                    'total_usuarios',
                    'total_categorias',
                    'total_productos',
                    'total_proveedores',
                    'total_compras',
                    'total_clientes',
                    'total_arqueos',
                    'ventas','productos_stock_bajo','total_valor_inventario'));
    }
}

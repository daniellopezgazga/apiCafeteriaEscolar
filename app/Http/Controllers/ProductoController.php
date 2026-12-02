<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductoRequest;
use App\Http\Resources\ProductoCollection;
use App\Http\Resources\ProductoResource;
use App\Http\Responses\ApiResponse;
use App\Models\Pedido;
use App\Models\Producto;
use Exception;
use Illuminate\Support\Facades\Log;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $productos = new ProductoCollection(Producto::orderBy('nombre', 'asc')->paginate(15));
            return ApiResponse::success('Listado de productos', 200, $productos);
        } catch (Exception $e) {
            Log::error('Error al listar productos', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de productos', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductoRequest $request)
    {
        try {
            $producto = Producto::create($request->validated())->refresh();
            return ApiResponse::success('Producto creado correctamente', 201, new ProductoResource($producto));
        } catch (Exception $e) {
            Log::error('Error al crear producto', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el producto', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        try {
            return ApiResponse::success('Información del producto', 200, new ProductoResource($producto));
        } catch (Exception $e) {
            Log::error('Error al consultar producto', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el producto', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductoRequest $request, Producto $producto)
    {
        try {
            $enPedidoPendiente = $producto->pedidos()
                ->where('estado', Pedido::PENDIENTE)
                ->exists();
            if ($enPedidoPendiente) {
                return ApiResponse::error('No se puede modificar un producto que está en un pedido pendiente', 409);
            }
            $producto->update($request->validated());
            return ApiResponse::success('Producto actualizado correctamente', 200, new ProductoResource($producto->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar producto', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el producto', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        try {
            if ($producto->pedidos()->exists()) {
                return ApiResponse::error('No se puede eliminar un producto con pedidos registrados', 409);
            }
            $producto->delete();
            return ApiResponse::success('Producto eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar producto', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el producto', 500);
        }
    }
}

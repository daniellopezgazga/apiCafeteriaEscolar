<?php

namespace App\Http\Controllers;

use App\Http\Requests\EntregaRequest;
use App\Http\Requests\PedidoRequest;
use App\Http\Resources\PedidoCollection;
use App\Http\Resources\PedidoResource;
use App\Http\Responses\ApiResponse;
use App\Models\Pedido;
use App\Models\Producto;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PedidoController extends Controller
{
    const RELACIONES = ['cliente', 'detalles.producto'];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $pedidos = new PedidoCollection(
                Pedido::with(self::RELACIONES)->orderBy('fecha', 'desc')->paginate(15)
            );
            return ApiResponse::success('Listado de pedidos', 200, $pedidos);
        } catch (Exception $e) {
            Log::error('Error al listar pedidos', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de pedidos', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PedidoRequest $request)
    {
        try {
            $datos = $request->validated();
            $pedido = DB::transaction(function () use ($datos) {
                $ids = collect($datos['productos'])->pluck('producto_id');
                $productos = Producto::whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');
                if ($productos->contains(fn ($producto) => ! $producto->disponible)) {
                    return null;
                }
                $pedido = Pedido::create([
                    'cliente_id' => $datos['cliente_id'],
                    'fecha' => $datos['fecha']
                ]);
                foreach ($datos['productos'] as $item) {
                    $pedido->detalles()->create([
                        'producto_id' => $item['producto_id'],
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $productos[$item['producto_id']]->precio,
                        'observaciones' => $item['observaciones'] ?? null
                    ]);
                }
                return $pedido;
            });
            if ($pedido === null) {
                return ApiResponse::error('Uno o más productos ya no están disponibles', 422);
            }
            return ApiResponse::success('Pedido registrado correctamente', 201, new PedidoResource($pedido->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al registrar pedido', ['exception' => $e]);
            return ApiResponse::error('No se pudo registrar el pedido', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        try {
            return ApiResponse::success('Información del pedido', 200, new PedidoResource($pedido->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al consultar pedido', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el pedido', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PedidoRequest $request, Pedido $pedido)
    {
        try {
            if ($pedido->estado === Pedido::ENTREGADO) {
                return ApiResponse::error('No se puede modificar un pedido que ya fue entregado', 409);
            }
            $pedido->update($request->validated());
            return ApiResponse::success('Pedido actualizado correctamente', 200, new PedidoResource($pedido->refresh()->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al actualizar pedido', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el pedido', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pedido $pedido)
    {
        try {
            $pedido->delete();
            return ApiResponse::success('Pedido eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar pedido', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el pedido', 500);
        }
    }

    /**
     * Register the delivery of an order.
     */
    public function entrega(EntregaRequest $request, Pedido $pedido)
    {
        try {
            if ($pedido->estado === Pedido::ENTREGADO) {
                return ApiResponse::error('El pedido ya fue entregado', 409);
            }
            DB::transaction(function () use ($pedido, $request) {
                $pedido->update(['estado' => Pedido::ENTREGADO]);
                if ($request->filled('observaciones')) {
                    $pedido->detalles()->update(['observaciones' => $request->input('observaciones')]);
                }
            });
            return ApiResponse::success('Entrega registrada correctamente', 200, new PedidoResource($pedido->refresh()->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al registrar entrega', ['exception' => $e]);
            return ApiResponse::error('No se pudo registrar la entrega', 500);
        }
    }
}


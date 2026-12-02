<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Http\Resources\ClienteCollection;
use App\Http\Resources\ClienteResource;
use App\Http\Responses\ApiResponse;
use App\Models\Cliente;
use Exception;
use Illuminate\Support\Facades\Log;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $clientes = new ClienteCollection(Cliente::orderBy('nombre', 'asc')->paginate(15));
            return ApiResponse::success('Listado de clientes', 200, $clientes);
        } catch (Exception $e) {
            Log::error('Error al listar clientes', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de clientes', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClienteRequest $request)
    {
        try {
            $cliente = Cliente::create($request->validated())->refresh();
            return ApiResponse::success('Cliente creado correctamente', 201, new ClienteResource($cliente->load('pedidos')));
        } catch (Exception $e) {
            Log::error('Error al crear cliente', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el cliente', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        try {
            return ApiResponse::success('Información del cliente', 200, new ClienteResource($cliente->load('pedidos')));
        } catch (Exception $e) {
            Log::error('Error al consultar cliente', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el cliente', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClienteRequest $request, Cliente $cliente)
    {
        try {
            $cliente->update($request->validated());
            return ApiResponse::success('Cliente actualizado correctamente', 200, new ClienteResource($cliente->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar cliente', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el cliente', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        try {
            if ($cliente->pedidos()->exists()) {
                return ApiResponse::error('No se puede eliminar un cliente con pedidos registrados', 409);
            }
            $cliente->delete();
            return ApiResponse::success('Cliente eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar cliente', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el cliente', 500);
        }
    }
}

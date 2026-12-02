<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return ([
            'id' => $this->id,
            'cliente_id' => $this->cliente_id,
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'fecha' => $this->fecha,
            'estado' => $this->estado,
            'detalles' => new DetallePedidoCollection($this->whenLoaded('detalles')),
            'total' => $this->whenLoaded('detalles', fn () => round($this->detalles->sum('subtotal'), 2)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    }
}

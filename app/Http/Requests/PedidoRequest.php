<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PedidoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $crear = $this->isMethod('POST');
        $reglas = [
            'cliente_id' => ($crear ? 'required' : 'sometimes|required').'|integer|exists:clientes,id',
                        'fecha' => ($crear ? 'required' : 'sometimes|required').'|date_format:Y-m-d|after_or_equal:today'
        ];
        if ($crear) {
            $reglas['productos'] = 'required|array|min:1';
            $reglas['productos.*.producto_id'] = [
                'required',
                'integer',
                'distinct',
                Rule::exists('productos', 'id')->where('disponible', true)
            ];
            $reglas['productos.*.cantidad'] = 'required|integer|min:1|max:99';
            $reglas['productos.*.observaciones'] = 'nullable|string|max:255';
        }
        return $reglas;
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
                return [
            'productos.*.producto_id.exists' => 'El producto seleccionado no existe o no está disponible.',
            'fecha.after_or_equal' => 'La fecha del pedido no puede ser anterior a hoy.'
        ];
    }
}

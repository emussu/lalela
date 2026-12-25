<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WarehouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // later replace with policies
    }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|max:50|unique:warehouses,code,' . $this->warehouse,
            'address'    => 'required|string|max:255',
            'city'       => 'required|string|max:100',
            'province'   => 'required|string|max:100',
            'latitude'   => 'nullable|numeric',
            'longitude'  => 'nullable|numeric',
            'capacity'   => 'nullable|integer|min:0',
            'manager_id' => 'nullable|exists:users,id',
            'active'     => 'nullable|boolean',
        ];
    }
}
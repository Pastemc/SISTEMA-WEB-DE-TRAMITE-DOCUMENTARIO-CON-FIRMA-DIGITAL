<?php
// app/Http/Requests/AreaRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AreaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $areaId = $this->route('area');
        
        return [
            'nombre' => 'required|string|max:255|unique:areas,nombre,' . $areaId,
            'piso' => 'required|integer|min:1|max:10',
            'descripcion' => 'nullable|string|max:1000',
            'jefe_id' => 'nullable|exists:personas,id',
            'estado' => 'required|in:activo,inactivo'
        ];
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre del área es obligatorio',
            'nombre.unique' => 'Ya existe un área con este nombre',
            'piso.required' => 'El piso es obligatorio',
            'piso.integer' => 'El piso debe ser un número entero',
            'piso.min' => 'El piso debe ser mínimo 1',
            'piso.max' => 'El piso no puede ser mayor a 10',
            'jefe_id.exists' => 'La persona seleccionada no existe',
            'estado.required' => 'El estado es obligatorio',
            'estado.in' => 'El estado debe ser activo o inactivo'
        ];
    }
}
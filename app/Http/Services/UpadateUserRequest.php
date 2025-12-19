<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $userId = $this->route('user')->id;

        return [
            'nombre'    => ['required','string','max:150'],
            'apellido'  => ['nullable','string','max:150'],
            'ci'        => ['required','string','max:50', Rule::unique('usuarios','ci')->ignore($userId)],
            'correo'    => ['nullable','email','max:190', Rule::unique('usuarios','correo')->ignore($userId)],
            'empresa'   => ['nullable','string','max:190'],
            'rol'       => ['required','in:admin,user'],
            'password'  => ['nullable','string','min:6','confirmed'],
            // Deuda
            'deuda_monto'       => ['nullable','numeric','min:0'],
            'deuda_vencimiento' => ['nullable','date'],
            'deuda_estado'      => ['nullable','in:none,pendiente,vencida,pagada'],
        ];
    }
}
<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('rol')) {
            $this->merge([
                'rol' => is_string($this->input('rol')) ? strtolower(trim($this->input('rol'))) : $this->input('rol'),
            ]);
        }

        if ($this->has('correo') && is_string($this->input('correo'))) {
            $this->merge(['correo' => strtolower(trim($this->input('correo')))]);
        }
    }

    public function rules(): array
    {
        $user = $this->route('user') ?? $this->route('usuario') ?? null;
        $userId = $user?->id ?? null;
        $isCreate = $this->isMethod('post');

        $roles = ['miembro', 'admin', 'supervisor'];

        return [
            'nombre'   => ['required', 'string', 'max:150'],
            'apellido' => ['nullable', 'string', 'max:150'],
            'ci'       => [
                'required',
                'string',
                'max:50',
                Rule::unique('usuarios', 'ci')->ignore($userId),
            ],
            'correo'   => [
                'nullable',
                'email',
                'max:190',
                Rule::unique('usuarios', 'correo')->ignore($userId),
            ],
            'rol'      => ['required', Rule::in($roles)],
            'password' => $isCreate
                ? ['required', 'string', 'min:8', 'confirmed']
                : ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'ci.required'        => 'El campo CI es obligatorio.',
            'ci.unique'          => 'Este CI ya existe.',
            'correo.email'       => 'El correo no tiene un formato válido.',
            'correo.unique'      => 'Este correo ya está registrado.',
            'password.required'  => 'La contraseña es obligatoria.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'rol.in'             => 'El rol seleccionado no es válido.',
        ];
    }
}
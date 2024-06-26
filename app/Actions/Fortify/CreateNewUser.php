<?php

namespace App\Actions\Fortify;

use App\Models\Propietarioarrendatario;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        $user =  User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'type' => $input['space'],
        ]);

        if ($input['space'] == 'externo') {
            //Crear al arrendatario/Arrendador
            Propietarioarrendatario::create([
                'tipoidentificacion_id' => null,
                'nroidentificacion' => null,
                'razonsocial' => $input['name'],
                'direccion' => null,
                'telefono' => null,
                'tipo' => $input['type'],
                'grupo_id' => null,
                'user_id' => $user->id,
            ]);
        }

        return $user;
    }
}

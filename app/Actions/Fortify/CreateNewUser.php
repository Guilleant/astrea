<?php

namespace App\Actions\Fortify;

use App\Models\Propietarioarrendatario;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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
        try {
            DB::beginTransaction();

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
                'space' => ['required', Rule::in(['Interno', 'Externo'])],
                'type' => [
                    Rule::requiredIf($input['space'] === 'Externo'),
                    Rule::in(['Ninguno', 'Arrendatario', 'Propietario', 'Pautar'])
                ],
            ])->validate();


            $user =  User::updateOrCreate(
                [
                    'email' => $input['email'],
                ],
                [
                    'name' => $input['name'],
                    'email' => $input['email'],
                    'password' => Hash::make($input['password']),
                    'type' => $input['space'],
                ]
            );

            if (!isset($input['editId']) && $input['space'] == 'Externo') {
                //Crear al arrendatario/Arrendador
                Propietarioarrendatario::create([
                    'tipoidentificacion_id' => null,
                    'nroidentificacion' => null,
                    'razonsocial' => $input['name'],
                    'direccion' => null,
                    'telefono' => null,
                    'email' => $input['email'],
                    'tipo' => $input['type'],
                    'grupo_id' => null,
                    'user_id' => $user->id,
                ]);
            }

            $user->assignRole($input['type'] === 'Interno' ? 'Ninguno' : $input['type']);
            DB::commit();
            return $user;
        } catch (ValidationException $e) {
            DB::rollback();
            throw $e; // Re-throw the validation exception
        } catch (Exception $e) {
            DB::rollback();
            throw $e; // Re-throw other exceptions if needed
        }
    }
}

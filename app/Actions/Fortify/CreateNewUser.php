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

            // Determinar si estamos creando o actualizando
            $isUpdating = !empty($input['editId']);

            // Obtener el ID si se está actualizando
            $userId = $isUpdating ? $input['editId'] : null;

            // Definir reglas de validación
            $rules = [
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique(User::class)->ignore($userId), // Ignorar el ID actual en la validación
                ],
                'password' => $isUpdating ? [] : $this->passwordRules(), // No validar password en actualizaciones
                'space' => ['required', Rule::in(['Interno', 'Externo'])],
            ];

            // Validar la entrada
            Validator::make($input, $rules)->validate();

            // Crear o actualizar usuario
            if (!$isUpdating) {
                // CREAR NUEVO USUARIO
                $user = User::create([
                    'name' => $input['name'],
                    'email' => $input['email'],
                    'password' => Hash::make($input['password']),
                    'space' => $input['space'],
                    'type' => $input['type'],
                ]);

                $user->assignRole('Ninguno'); // Asignar rol por defecto
            } else {
                // ACTUALIZAR USUARIO EXISTENTE
                $user = User::findOrFail($userId);
                $user->update([
                    'name' => $input['name'],
                    'email' => $input['email'],
                    'space' => $input['space'],
                    'type' => $input['type'],
                ]);
            }

            DB::commit();
            return $user;
        } catch (ValidationException $e) {
            DB::rollback();
            throw $e; // Relanzar la excepción de validación
        } catch (Exception $e) {
            DB::rollback();
            throw $e; // Relanzar otras excepciones
        }
    }

    // public function create(array $input): User
    // {
    //     try {
    //         DB::beginTransaction();

    //         Validator::make($input, [
    //             'name' => ['required', 'string', 'max:255'],
    //             'email' => [
    //                 'required',
    //                 'string',
    //                 'email',
    //                 'max:255',
    //                 Rule::unique(User::class),
    //             ],
    //             'password' => $this->passwordRules(),
    //             'space' => ['required', Rule::in(['Interno', 'Externo'])],
    //             // 'type' => [
    //             //     Rule::in(['Ninguno', 'Super', 'Administrador', 'Agente', 'Usuario'])
    //             // ],
    //         ])->validate();

    //         if (!$input['editId']) {
    //             $user =  User::create(
    //                 [
    //                     'name' => $input['name'],
    //                     'email' => $input['email'],
    //                     'password' => Hash::make($input['password']),
    //                     'space' => $input['space'],
    //                     // 'type' => $input['type'],
    //                 ]
    //             );

    //             $user->assignRole('Ninguno');
    //         } else {
    //             $user =  User::whereId($input['editId'])
    //                 ->update(
    //                     [
    //                         'name' => $input['name'],
    //                         'email' => $input['email'],
    //                         'space' => $input['space'],
    //                         // 'type' => $input['type'],
    //                     ]
    //                 );
    //         }

    //         DB::commit();
    //         return $user;
    //     } catch (ValidationException $e) {
    //         DB::rollback();
    //         dd($e);
    //         throw $e; // Re-throw the validation exception
    //     } catch (Exception $e) {
    //         DB::rollback();
    //         dd($e);
    //         throw $e; // Re-throw other exceptions if needed
    //     }
    // }
}

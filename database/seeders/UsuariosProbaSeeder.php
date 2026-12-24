<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Persona;

class UsuariosProbaSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Asegurar que existan los roles básicos ────────────────
        $rolesBasicos = [
            ['nombre' => 'Administrador', 'slug' => 'admin', 'descripcion' => 'Acceso total al sistema'],
            ['nombre' => 'Médico', 'slug' => 'medico', 'descripcion' => 'Acceso a consultas y pacientes'],
            ['nombre' => 'Recepción', 'slug' => 'recepcion', 'descripcion' => 'Acceso a citas y caja'],
            ['nombre' => 'Paciente', 'slug' => 'paciente', 'descripcion' => 'Acceso a su historial médico'],
        ];

        foreach ($rolesBasicos as $rb) {
            Role::firstOrCreate(['slug' => $rb['slug']], $rb);
        }

        // ─── Estructura de usuarios de prueba ───────────────────────
        $usuarios = [
            [
                'rol_slug'  => 'admin',
                'nombre'    => 'Administrador Sistema',
                'email'     => 'admin@clinica.test',
                'password'  => 'Admin@12345',
                'persona'   => [
                    'tipo'             => 'EMPLEADO',
                    'documento_tipo'   => 'DNI',
                    'documento_numero' => '00000001',
                    'nombres'          => 'Carlos',
                    'apellidos'        => 'Ramirez Admin',
                ],
            ],
            [
                'rol_slug'  => 'medico',
                'nombre'    => 'Dr. Juan Médico',
                'email'     => 'medico@clinica.test',
                'password'  => 'Medico@12345',
                'persona'   => [
                    'tipo'             => 'MEDICO',
                    'documento_tipo'   => 'DNI',
                    'documento_numero' => '00000002',
                    'nombres'          => 'Juan',
                    'apellidos'        => 'Pérez Gómez',
                ],
            ],
            [
                'rol_slug'  => 'recepcion',
                'nombre'    => 'María Recepción',
                'email'     => 'recepcion@clinica.test',
                'password'  => 'Recep@12345',
                'persona'   => [
                    'tipo'             => 'EMPLEADO',
                    'documento_tipo'   => 'DNI',
                    'documento_numero' => '00000003',
                    'nombres'          => 'María',
                    'apellidos'        => 'Torres López',
                ],
            ],
            [
                'rol_slug'  => 'paciente',
                'nombre'    => 'Ana Paciente',
                'email'     => 'paciente@clinica.test',
                'password'  => 'Paciente@12345',
                'persona'   => [
                    'tipo'             => 'PACIENTE',
                    'documento_tipo'   => 'DNI',
                    'documento_numero' => '45678901',
                    'nombres'          => 'Ana María',
                    'apellidos'        => 'González Vega',
                ],
            ],
        ];

        foreach ($usuarios as $data) {
            $user = User::where('email', $data['email'])->first();

            if (!$user) {
                // Crear la Persona física asociada
                $persona = Persona::firstOrCreate(
                    ['documento_numero' => $data['persona']['documento_numero']],
                    array_merge($data['persona'], ['activo' => true])
                );

                // Crear el Usuario de acceso
                $user = User::create([
                    'name'       => $data['nombre'],
                    'email'      => $data['email'],
                    'password'   => Hash::make($data['password']),
                    'persona_id' => $persona->id,
                ]);
            }

            // Asignar el rol (siempre, para asegurar que lo tenga)
            $rol = Role::where('slug', $data['rol_slug'])->first();

            if ($rol) {
                $user->roles()->syncWithoutDetaching([$rol->id]);
                $this->command->info("✔ Configurado: {$data['email']} → rol: {$data['rol_slug']}");
            } else {
                $this->command->error("✘ Rol '{$data['rol_slug']}' no disponible.");
            }
        }

        $this->command->newLine();
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->line('  CREDENCIALES DE PRUEBA');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->line('  ROL ADMIN       → admin@clinica.test      | Admin@12345');
        $this->command->line('  ROL MÉDICO      → medico@clinica.test     | Medico@12345');
        $this->command->line('  ROL RECEPCIÓN   → recepcion@clinica.test  | Recep@12345');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}

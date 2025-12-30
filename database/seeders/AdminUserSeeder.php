<?php
// database/seeders/AdminUserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $usuarios = [
            [
                'name' => 'Administrador Principal',
                'email' => 'admin@sistema.com',
                'password' => '12345678',
                'role' => 'admin',
                'status' => 'active'
            ],
            [
                'name' => 'Juan Carlos Pérez García',
                'email' => 'juan.perez@empresa.com',
                'password' => '12345678',
                'role' => 'moderator',
                'status' => 'active'
            ],
            [
                'name' => 'María Elena González López',
                'email' => 'maria.gonzalez@empresa.com',
                'password' => '12345678',
                'role' => 'moderator',
                'status' => 'active'
            ],
            [
                'name' => 'Carlos Alberto Ramírez Torres',
                'email' => 'carlos.ramirez@empresa.com',
                'password' => '12345678',
                'role' => 'user',
                'status' => 'active'
            ]
        ];

        foreach ($usuarios as $usuarioData) {
            // Verificar si el email ya existe
            $existeEmail = AdminUser::where('email', $usuarioData['email'])->first();
            if ($existeEmail) {
                $this->command->warn("⚠️  Email {$usuarioData['email']} ya está en uso por: {$existeEmail->name}");
                continue;
            }

            // Crear el usuario (AdminUser ya hashea la password automáticamente)
            AdminUser::create($usuarioData);
            $this->command->info("✅ Usuario creado: {$usuarioData['name']} - {$usuarioData['email']} ({$usuarioData['role']})");
        }

        $this->command->info("🎯 AdminUserSeeder completado exitosamente");
        $this->command->info("🔑 Credenciales de acceso:");
        $this->command->info("   Admin: admin@sistema.com / 12345678");
        $this->command->info("   Moderador: juan.perez@empresa.com / 12345678");
    }
}
// ===========================================
// ALTERNATIVA: Si no tienes relación con personas
// ===========================================


/*
// Si tu AdminUser NO tiene relación con personas, usa este código más simple:

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Hash;

class AdminUserSeederSimple extends Seeder
{
    public function run()
    {
        $usuarios = [
            [
                'name' => 'Administrador Principal',
                'email' => 'admin@sistema.com',
                'password' => '12345678',
                'role' => 'admin',
                'status' => 'active'
            ],
            [
                'name' => 'Juan Carlos Pérez García',
                'email' => 'juan.perez@empresa.com',
                'password' => '12345678',
                'role' => 'moderator',
                'status' => 'active'
            ],
            [
                'name' => 'María Elena González López',
                'email' => 'maria.gonzalez@empresa.com',
                'password' => '12345678',
                'role' => 'moderator',
                'status' => 'active'
            ],
            [
                'name' => 'Carlos Alberto Ramírez Torres',
                'email' => 'carlos.ramirez@empresa.com',
                'password' => '12345678',
                'role' => 'user',
                'status' => 'active'
            ],
            [
                'name' => 'Ana Sofía Martínez Silva',
                'email' => 'ana.martinez@empresa.com',
                'password' => '12345678',
                'role' => 'user',
                'status' => 'active'
            ]
        ];

        foreach ($usuarios as $usuarioData) {
            // Verificar si el email ya existe
            $existeEmail = AdminUser::where('email', $usuarioData['email'])->first();
            if ($existeEmail) {
                $this->command->warn("⚠️  Email {$usuarioData['email']} ya está en uso por: {$existeEmail->name}");
                continue;
            }

            // Crear el usuario
            AdminUser::create([
                'name' => $usuarioData['name'],
                'email' => $usuarioData['email'],
                'password' => Hash::make($usuarioData['password']),
                'role' => $usuarioData['role'],
                'status' => $usuarioData['status']
            ]);

            $this->command->info("✅ Usuario creado: {$usuarioData['name']} - {$usuarioData['email']} ({$usuarioData['role']})");
        }

        $this->command->info("🎯 AdminUserSeeder completado exitosamente");
        $this->command->info("📋 Credenciales de acceso:");
        $this->command->info("   Admin: admin@sistema.com / 12345678");
        $this->command->info("   Moderador: juan.perez@empresa.com / 12345678");
        $this->command->info("   Moderador: maria.gonzalez@empresa.com / 12345678");
        $this->command->info("   Usuario: carlos.ramirez@empresa.com / 12345678");
        $this->command->info("   Usuario: ana.martinez@empresa.com / 12345678");
    }
}
*/
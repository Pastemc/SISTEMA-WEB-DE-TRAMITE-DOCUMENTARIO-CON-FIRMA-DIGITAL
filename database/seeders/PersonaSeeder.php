<?php

// database/seeders/PersonaSeeder.php
namespace Database\Seeders;

use App\Models\Persona;
use Illuminate\Database\Seeder;

class PersonaSeeder extends Seeder
{
    public function run()
    {
        $personas = [
            [
                'nombres' => 'Juan Carlos',
                'apellidos' => 'Pérez García',
                'documento' => '12345678',
                'telefono' => '987654321',
                'email' => 'juan.perez@empresa.com',
                'estado' => 'activo'
            ],
            [
                'nombres' => 'María Elena',
                'apellidos' => 'González López',
                'documento' => '87654321',
                'telefono' => '912345678',
                'email' => 'maria.gonzalez@empresa.com',
                'estado' => 'activo'
            ],
            [
                'nombres' => 'Carlos Alberto',
                'apellidos' => 'Ramírez Torres',
                'documento' => '11223344',
                'telefono' => '998877665',
                'email' => 'carlos.ramirez@empresa.com',
                'estado' => 'activo'
            ],
            [
                'nombres' => 'Ana Sofía',
                'apellidos' => 'Martínez Silva',
                'documento' => '44332211',
                'telefono' => '955443322',
                'email' => 'ana.martinez@empresa.com',
                'estado' => 'activo'
            ],
            [
                'nombres' => 'Luis Miguel',
                'apellidos' => 'Vásquez Córdoba',
                'documento' => '99887766',
                'telefono' => '944556677',
                'email' => 'luis.vasquez@empresa.com',
                'estado' => 'activo'
            ],
            [
                'nombres' => 'Rosa María',
                'apellidos' => 'Huamán Ríos',
                'documento' => '33445566',
                'telefono' => '933221144',
                'email' => 'rosa.huaman@empresa.com',
                'estado' => 'activo'
            ],
            [
                'nombres' => 'Pedro Antonio',
                'apellidos' => 'Sánchez Morales',
                'documento' => '55667788',
                'telefono' => '922334455',
                'email' => 'pedro.sanchez@empresa.com',
                'estado' => 'activo'
            ],
            [
                'nombres' => 'Carmen Luz',
                'apellidos' => 'Torres Aguirre',
                'documento' => '77889900',
                'telefono' => '911223344',
                'email' => 'carmen.torres@empresa.com',
                'estado' => 'activo'
            ]
        ];

        foreach ($personas as $personaData) {
            // Verificar si ya existe por documento
            $existeDocumento = Persona::where('documento', $personaData['documento'])->first();
            
            if ($existeDocumento) {
                $this->command->warn("⚠️  Persona con documento {$personaData['documento']} ya existe: {$existeDocumento->nombres} {$existeDocumento->apellidos}");
                continue;
            }
            
            // Verificar si ya existe por email (si tiene email)
            if (!empty($personaData['email'])) {
                $existeEmail = Persona::where('email', $personaData['email'])->first();
                if ($existeEmail) {
                    $this->command->warn("⚠️  Persona con email {$personaData['email']} ya existe: {$existeEmail->nombres} {$existeEmail->apellidos}");
                    continue;
                }
            }
            
            // Crear la persona
            Persona::create($personaData);
            $this->command->info("✅ Creada persona: {$personaData['nombres']} {$personaData['apellidos']} - {$personaData['documento']}");
        }
        
        $this->command->info("🎯 PersonaSeeder completado exitosamente");
    }
}


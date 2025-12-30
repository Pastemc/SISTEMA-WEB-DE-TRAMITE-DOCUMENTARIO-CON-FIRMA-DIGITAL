<?php
// database/seeders/AreaSeeder.php - VERSION SIMPLIFICADA

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Persona;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run()
    {
        $areas = [
            // PRIMER PISO
            ['nombre' => 'Agencia Agraria Maynas', 'piso' => 1, 'descripcion' => 'Oficina encargada de los servicios agrarios en la provincia de Maynas', 'estado' => 'activo'],
            ['nombre' => 'Administración', 'piso' => 1, 'descripcion' => 'Área administrativa general de la institución', 'estado' => 'activo'],
            ['nombre' => 'Tesorería', 'piso' => 1, 'descripcion' => 'Área encargada del manejo de fondos y pagos institucionales', 'estado' => 'activo'],
            ['nombre' => 'Recursos Humanos', 'piso' => 1, 'descripcion' => 'Gestión del personal, contrataciones y desarrollo humano', 'estado' => 'activo'],
            ['nombre' => 'Contabilidad', 'piso' => 1, 'descripcion' => 'Área encargada de la gestión financiera y contable', 'estado' => 'activo'],
            ['nombre' => 'Almacén', 'piso' => 1, 'descripcion' => 'Control y gestión de inventarios y suministros', 'estado' => 'activo'],
            ['nombre' => 'Logística', 'piso' => 1, 'descripcion' => 'Gestión de compras, contrataciones y suministros', 'estado' => 'activo'],
            ['nombre' => 'Abastecimiento', 'piso' => 1, 'descripcion' => 'Área encargada del abastecimiento de bienes y servicios', 'estado' => 'activo'],
            ['nombre' => 'Mesa de Partes', 'piso' => 1, 'descripcion' => 'Recepción y distribución de documentos institucionales', 'estado' => 'activo'],

            // SEGUNDO PISO
            ['nombre' => 'Gerencia', 'piso' => 2, 'descripcion' => 'Gerencia Regional de Desarrollo Agrario y Riego', 'estado' => 'activo'],
            ['nombre' => 'Asesoría Jurídica', 'piso' => 2, 'descripcion' => 'Asesoramiento legal y revisión de documentos jurídicos', 'estado' => 'activo'],
            ['nombre' => 'Dirección de Estadística e Información Agraria', 'piso' => 2, 'descripcion' => 'Recopilación y análisis de información estadística agraria', 'estado' => 'activo'],
            ['nombre' => 'Patrimonio', 'piso' => 2, 'descripcion' => 'Gestión y control del patrimonio institucional', 'estado' => 'activo'],
            ['nombre' => 'Secretaría', 'piso' => 2, 'descripcion' => 'Apoyo secretarial y gestión documentaria de gerencia', 'estado' => 'activo'],
            ['nombre' => 'Proyecto Arroz y Maíz', 'piso' => 2, 'descripcion' => 'Proyecto especial para el desarrollo de cultivos de arroz y maíz', 'estado' => 'activo'],
            ['nombre' => 'Imagen Institucional', 'piso' => 2, 'descripcion' => 'Gestión de comunicaciones e imagen pública', 'estado' => 'activo'],
            ['nombre' => 'Auditorio de Gerencia', 'piso' => 2, 'descripcion' => 'Espacio para eventos y reuniones institucionales', 'estado' => 'activo'],

            // TERCER PISO
            ['nombre' => 'PROCREA', 'piso' => 3, 'descripcion' => 'Programa Regional de Competitividad y Reconversión Económica Agraria', 'estado' => 'activo'],
            ['nombre' => 'Dirección de Promoción Agraria', 'piso' => 3, 'descripcion' => 'Promoción y desarrollo de actividades agrarias', 'estado' => 'activo'],
            ['nombre' => 'ARD', 'piso' => 3, 'descripcion' => 'Área de Riego y Desarrollo', 'estado' => 'activo'],
            ['nombre' => 'Oficina de Planeamiento y Presupuesto', 'piso' => 3, 'descripcion' => 'Planificación estratégica y gestión presupuestal', 'estado' => 'activo'],
            ['nombre' => 'Auditorio Principal', 'piso' => 3, 'descripcion' => 'Auditorio principal para eventos institucionales', 'estado' => 'activo'],
            ['nombre' => 'Departamento de Informática', 'piso' => 3, 'descripcion' => 'Soporte técnico y desarrollo de sistemas informáticos', 'estado' => 'activo'],

            // CUARTO PISO
            ['nombre' => 'Oficina de Archivo de DISAFILPA', 'piso' => 4, 'descripcion' => 'Archivo de la Dirección de Sanidad Animal y Vegetal', 'estado' => 'activo'],
            ['nombre' => 'Comunidades Nativas', 'piso' => 4, 'descripcion' => 'Atención y gestión para comunidades nativas', 'estado' => 'activo'],
            ['nombre' => 'Proyecto de Titulación', 'piso' => 4, 'descripcion' => 'Gestión de titulación de tierras agrarias', 'estado' => 'activo'],
            ['nombre' => 'Proyecto PTRT3', 'piso' => 4, 'descripcion' => 'Proyecto Especial de Titulación de Tierras y Catastro Rural', 'estado' => 'activo'],
            ['nombre' => 'Archivo de PROCREA', 'piso' => 4, 'descripcion' => 'Archivo documental del Programa PROCREA', 'estado' => 'activo'],

            // QUINTO PISO
            ['nombre' => 'DISAFILPA', 'piso' => 5, 'descripcion' => 'Dirección de Sanidad Animal y Vegetal e Inocuidad Agroalimentaria', 'estado' => 'activo']
        ];

        foreach ($areas as $areaData) {
            // Verificar si ya existe por nombre
            $existeArea = Area::where('nombre', $areaData['nombre'])->first();
            
            if ($existeArea) {
                $this->command->warn("⚠️  Área '{$areaData['nombre']}' ya existe en {$this->getPisoText($existeArea->piso)}");
                continue;
            }
            
            // Crear el área
            Area::create($areaData);
            $this->command->info("✅ Creada área: {$areaData['nombre']} - {$this->getPisoText($areaData['piso'])}");
        }
        
        $this->command->info("🎯 AreaSeeder completado exitosamente");
        
        // Solo asignar jefes y relaciones si existen personas
        if (Persona::count() > 0) {
            $this->command->info("📋 Asignando jefes y relaciones persona-área...");
            $this->asignarJefes();
            $this->asignarPersonasAreas();
        } else {
            $this->command->warn("⚠️  No hay personas registradas. Ejecuta PersonaSeeder primero.");
        }
    }

    private function asignarJefes()
    {
        $asignaciones = [
            'Gerencia' => '12345678',
            'Recursos Humanos' => '87654321', 
            'Contabilidad' => '11223344',
            'Departamento de Informática' => '44332211',
        ];

        foreach ($asignaciones as $nombreArea => $documento) {
            $area = Area::where('nombre', $nombreArea)->first();
            $persona = Persona::where('documento', $documento)->first();
            
            if ($area && $persona && !$area->jefe_id) {
                $area->update(['jefe_id' => $persona->id]);
                $this->command->info("👑 {$persona->nombres} {$persona->apellidos} asignado como jefe de {$nombreArea}");
            }
        }
    }

    private function asignarPersonasAreas()
    {
        $asignaciones = [
            '12345678' => ['Gerencia', 'Administración'],
            '87654321' => ['Recursos Humanos'],
            '11223344' => ['Contabilidad', 'Tesorería'],
            '44332211' => ['Departamento de Informática', 'Imagen Institucional'],
        ];

        foreach ($asignaciones as $documento => $nombreAreas) {
            $persona = Persona::where('documento', $documento)->first();
            if (!$persona) continue;

            foreach ($nombreAreas as $nombreArea) {
                $area = Area::where('nombre', $nombreArea)->first();
                if (!$area) continue;

                // Verificar si ya está asignado
                if (!$persona->areas()->where('area_id', $area->id)->exists()) {
                    $persona->areas()->attach($area->id);
                    $this->command->info("🔗 {$persona->nombres} {$persona->apellidos} asignado a {$nombreArea}");
                }
            }
        }
    }

    private function getPisoText($piso)
    {
        $pisos = [
            1 => 'Primer Piso',
            2 => 'Segundo Piso', 
            3 => 'Tercer Piso',
            4 => 'Cuarto Piso',
            5 => 'Quinto Piso'
        ];
        return $pisos[$piso] ?? "Piso {$piso}";
    }
}
<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🚀 Iniciando seeders del sistema GERDAGRI...');
        
        $this->call([
            PersonaSeeder::class,
            AreaSeeder::class,
            AdminUserSeeder::class  // Cambié UserSeeder por AdminUserSeeder
        ]);
        
        $this->command->info('🎉 ¡Todos los seeders completados exitosamente!');
        $this->command->info('📊 Resumen:');
        $this->command->info('   - Personas: ' . \App\Models\Persona::count());
        $this->command->info('   - Áreas: ' . \App\Models\Area::count());
        $this->command->info('   - Admin Users: ' . \App\Models\AdminUser::count());
        $this->command->info('');
        $this->command->info('🔑 Credenciales de acceso:');
        $this->command->info('   Admin: admin@sistema.com / 12345678');
        $this->command->info('   Moderador: maria.gonzalez@empresa.com / 12345678');
        $this->command->info('   Usuario: carlos.ramirez@empresa.com / 12345678');
    }
}
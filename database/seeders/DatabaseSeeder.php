<?php

namespace Database\Seeders;

use App\Models\Encuesta;
use App\Models\Respuesta;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('email', 'admin@teleworking.bi')->doesntExist()) {
            User::factory()->create([
                'name' => 'Administrador',
                'email' => 'admin@teleworking.bi',
                'password' => Hash::make('admin123'),
                'role' => 'administrador',
            ]);
        }

        if (User::where('email', 'investigador@teleworking.bi')->doesntExist()) {
            User::factory()->create([
                'name' => 'Investigador',
                'email' => 'investigador@teleworking.bi',
                'password' => Hash::make('investigador123'),
                'role' => 'investigador',
            ]);
        }

        $this->command->info('Usuarios verificados/creados exitosamente.');

        $total = 1000;
        $bar = $this->command->getOutput()->createProgressBar($total);
        $bar->start();

        for ($i = 0; $i < $total; $i++) {
            $encuesta = Encuesta::factory()->create();
            Respuesta::factory()->create([
                'encuesta_id' => $encuesta->id,
            ]);
            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("{$total} encuestas con respuestas creadas exitosamente.");
    }
}

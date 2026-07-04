<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Label;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ejecutar seeder de roles y permisos
        $this->call(RolePermissionSeeder::class);

        // ========================================
        // SOLO 4 USUARIOS (UNO POR CADA ROL)
        // ========================================
        
        // 1. ADMINISTRADOR
        $admin = User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('valencia'),
        ]);
        $admin->assignRole('admin');

        // 2. LÍDER
        $lider = User::factory()->create([
            'name' => 'Líder de Proyecto',
            'email' => 'lider@gmail.com',
            'password' => bcrypt('valencia'),
        ]);
        $lider->assignRole('lider');

        // 3. COLABORADOR
        $colaborador = User::factory()->create([
            'name' => 'Colaborador',
            'email' => 'colaborador@gmail.com',
            'password' => bcrypt('valencia'),
        ]);
        $colaborador->assignRole('colaborador');

        // 4. INVITADO
        $invitado = User::factory()->create([
            'name' => 'Invitado',
            'email' => 'invitado@gmail.com',
            'password' => bcrypt('valencia'),
        ]);
        $invitado->assignRole('invitado');

        // ========================================
        // CREAR ETIQUETAS
        // ========================================
        $labels = Label::factory(5)->create();

        // ========================================
        // CREAR PROYECTOS CON TAREAS Y COMENTARIOS
        // ========================================
        // Obtener todos los usuarios (los 4 que creamos)
        $allUsers = User::all();

        Project::factory(5)
            ->has(Task::factory(3)->has(Comment::factory(2)))
            ->create()
            ->each(function ($project) use ($allUsers, $labels) {
                // Asignar miembros al proyecto (N:M)
                // Tomar 3 usuarios aleatorios de los 4 disponibles
                $randomUsers = $allUsers->random(3);
                foreach ($randomUsers as $user) {
                    $project->members()->attach($user, [
                        'project_role' => $this->faker->randomElement(['lider', 'colaborador', 'invitado'])
                    ]);
                }

                // Asegurarse de que el owner sea miembro
                $project->members()->syncWithoutDetaching([
                    $project->owner_id => ['project_role' => 'lider']
                ]);

                // Asignar tareas a usuarios y etiquetas
                foreach ($project->tasks as $task) {
                    $task->assignee_id = $project->members->random()->id;
                    $task->save();

                    // Asignar etiquetas aleatorias
                    $task->labels()->attach($labels->random(rand(1, 3)));
                }
            });
    }

    protected $faker;

    public function __construct()
    {
        $this->faker = \Faker\Factory::create();
    }
}
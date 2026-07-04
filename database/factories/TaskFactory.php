<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(2),
            'status' => $this->faker->randomElement(['pendiente', 'en_progreso', 'completada']),
            'priority' => $this->faker->randomElement(['baja', 'media', 'alta']),
            'due_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'assignee_id' => User::factory(),
        ];
    }
}
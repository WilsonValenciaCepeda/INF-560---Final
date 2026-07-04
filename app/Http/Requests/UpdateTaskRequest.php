<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pendiente,en_progreso,completada',
            'priority' => 'required|in:baja,media,alta',
            'due_date' => 'nullable|date|after_or_equal:today',
            'assignee_id' => 'nullable|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título de la tarea es obligatorio.',
            'title.max' => 'El título no puede tener más de 255 caracteres.',
            'status.in' => 'El estado seleccionado no es válido.',
            'priority.in' => 'La prioridad seleccionada no es válida.',
            'due_date.after_or_equal' => 'La fecha de vencimiento debe ser hoy o una fecha futura.',
            'assignee_id.exists' => 'El usuario seleccionado no existe.',
        ];
    }
}
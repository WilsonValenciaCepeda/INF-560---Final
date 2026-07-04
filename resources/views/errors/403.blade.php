@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="text-9xl font-bold text-red-600">403</div>
        <h1 class="text-4xl font-bold text-gray-800 mt-4">Acceso Denegado</h1>
        <p class="text-gray-600 mt-2">No tienes permiso para acceder a esta página o realizar esta acción.</p>
        <div class="mt-6 space-y-3">
            <a href="{{ url()->previous() }}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition">
                ← Volver atrás
            </a>
            <br>
            <a href="{{ route('dashboard') }}" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded transition">
                Ir al Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
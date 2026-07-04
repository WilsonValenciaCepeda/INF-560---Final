<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GestorPro') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* ==========================================
               ESTILOS PERSONALIZADOS - CLARO ELEGANTE
               ========================================== */
            * {
                scrollbar-width: thin;
                scrollbar-color: #e83a7a #f0dce4;
            }
            
            ::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            ::-webkit-scrollbar-track {
                background: #f0dce4;
                border-radius: 10px;
            }
            ::-webkit-scrollbar-thumb {
                background: #e83a7a;
                border-radius: 10px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #f06292;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: #f0e6ea;
                color: #1a1215;
            }

            /* ==========================================
               TARJETAS
               ========================================== */
            .card {
                @apply bg-white rounded-2xl border border-[#f0dce4] shadow-sm transition-all duration-300;
            }
            .card:hover {
                @apply border-[#e83a7a] shadow-md shadow-rose-100/50;
            }

            /* ==========================================
               BOTONES
               ========================================== */
            .btn-primary {
                @apply bg-gradient-to-r from-[#e83a7a] to-[#e63946] hover:from-[#f06292] hover:to-[#ef5350] text-white font-medium px-5 py-2.5 rounded-xl transition-all duration-300 shadow-sm shadow-rose-200 hover:shadow-rose-300;
            }
            .btn-success {
                @apply bg-gradient-to-r from-[#e83a7a] to-[#e63946] hover:from-[#f06292] hover:to-[#ef5350] text-white font-medium px-5 py-2.5 rounded-xl transition-all duration-300 shadow-sm shadow-rose-200 hover:shadow-rose-300;
            }
            .btn-danger {
                @apply bg-gradient-to-r from-[#e63946] to-[#c62828] hover:from-[#ef5350] hover:to-[#d32f2f] text-white font-medium px-5 py-2.5 rounded-xl transition-all duration-300 shadow-sm shadow-red-200 hover:shadow-red-300;
            }
            .btn-outline {
                @apply border-2 border-[#f0dce4] hover:border-[#e83a7a] text-[#7a5a6a] hover:text-[#e83a7a] font-medium px-5 py-2.5 rounded-xl transition-all duration-300 hover:bg-[#faf5f7];
            }

            /* ==========================================
               BADGES
               ========================================== */
            .badge {
                @apply px-3 py-1 rounded-full text-xs font-medium;
            }
            .badge-active {
                @apply bg-[#fce4ec] text-[#e83a7a] border border-[#f8bbd0];
            }
            .badge-completed {
                @apply bg-[#ffebee] text-[#e63946] border border-[#ffcdd2];
            }
            .badge-archived {
                @apply bg-[#f5f5f5] text-[#9e8a94] border border-[#e0e0e0];
            }
            .badge-pending {
                @apply bg-[#fce4ec] text-[#e83a7a] border border-[#f8bbd0];
            }
            .badge-progress {
                @apply bg-[#ffebee] text-[#e63946] border border-[#ffcdd2];
            }
            .badge-done {
                @apply bg-[#fce4ec] text-[#e83a7a] border border-[#f8bbd0];
            }
            .badge-low {
                @apply bg-[#f5f5f5] text-[#9e8a94] border border-[#e0e0e0];
            }
            .badge-medium {
                @apply bg-[#fce4ec] text-[#e83a7a] border border-[#f8bbd0];
            }
            .badge-high {
                @apply bg-[#ffebee] text-[#e63946] border border-[#ffcdd2];
            }

            /* ==========================================
               INPUTS
               ========================================== */
            .input-dark {
                @apply w-full rounded-xl border-[#f0dce4] bg-[#faf5f7] text-[#1a1215] placeholder-[#b895a3] focus:border-[#e83a7a] focus:ring-[#e83a7a] focus:ring-1 transition-all duration-300;
            }
            .input-dark:focus {
                @apply bg-white border-[#e83a7a] shadow-sm shadow-rose-100;
            }
            .input-dark option {
                @apply bg-white text-[#1a1215];
            }
            select.input-dark {
                @apply bg-[#faf5f7] text-[#1a1215];
            }

            /* ==========================================
               NAVBAR
               ========================================== */
            .navbar-dark {
                @apply bg-white border-b border-[#f0dce4] sticky top-0 z-50;
            }

            /* ==========================================
               ANIMACIONES
               ========================================== */
            .fade-in {
                animation: fadeIn 0.5s ease-in-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(15px); }
                to { opacity: 1; transform: translateY(0); }
            }

            /* ==========================================
               TEXTO GRADIENTE
               ========================================== */
            .text-gradient {
                background: linear-gradient(135deg, #e83a7a, #e63946);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            /* ==========================================
               STATS CARDS
               ========================================== */
            .stat-card {
                @apply bg-white rounded-2xl border border-[#f0dce4] p-6 shadow-sm transition-all duration-300 hover:border-[#e83a7a] hover:shadow-md hover:shadow-rose-100/50;
            }

            /* ==========================================
               AVATAR
               ========================================== */
            .avatar-dark {
                @apply w-9 h-9 rounded-full bg-gradient-to-br from-[#e83a7a] to-[#e63946] text-white flex items-center justify-center text-sm font-bold shadow-sm shadow-rose-200;
            }

            /* ==========================================
               TABLA ADMIN
               ========================================== */
            .table-dark {
                @apply w-full text-sm text-left text-[#1a1215];
            }
            .table-dark thead {
                @apply text-xs uppercase text-[#7a5a6a] bg-[#faf5f7];
            }
            .table-dark tbody tr {
                @apply border-b border-[#f0dce4] hover:bg-[#faf5f7] transition;
            }

            /* ==========================================
               SECCIÓN DE TAREAS
               ========================================== */
            .task-item {
                @apply border border-[#f0dce4] rounded-xl p-4 hover:border-[#e83a7a] hover:shadow-md hover:shadow-rose-100/30 transition-all;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#f0e6ea] text-[#1a1215]">
        <div class="min-h-screen">
            <!-- ========================================== -->
            <!-- NAVBAR -->
            <!-- ========================================== -->
            <nav class="navbar-dark">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                                <div class="w-9 h-9 bg-gradient-to-br from-[#e83a7a] to-[#e63946] rounded-xl flex items-center justify-center shadow-sm shadow-rose-200">
                                    <span class="text-white font-bold text-lg">G</span>
                                </div>
                                <span class="text-[#1a1215] font-semibold text-xl tracking-tight">Gestor<span class="text-[#e83a7a]">Pro</span></span>
                            </a>
                            <div class="hidden md:flex ml-10 space-x-1">
                                <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm text-[#7a5a6a] hover:text-[#1a1215] hover:bg-[#faf5f7] rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'text-[#1a1215] bg-[#faf5f7]' : '' }}">
                                    Dashboard
                                </a>
                                <a href="{{ route('projects.index') }}" class="px-4 py-2 text-sm text-[#7a5a6a] hover:text-[#1a1215] hover:bg-[#faf5f7] rounded-xl transition-all {{ request()->routeIs('projects.*') ? 'text-[#1a1215] bg-[#faf5f7]' : '' }}">
                                    Proyectos
                                </a>
                                @auth
                                    @if(auth()->user()->hasRole('admin'))
                                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-sm text-[#7a5a6a] hover:text-[#1a1215] hover:bg-[#faf5f7] rounded-xl transition-all {{ request()->routeIs('admin.*') ? 'text-[#1a1215] bg-[#faf5f7]' : '' }}">
                                            👑 Admin
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            @auth
                                <div class="flex items-center gap-3">
                                    <div class="hidden sm:flex items-center gap-3">
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-[#1a1215]">{{ Auth::user()->name }}</p>
                                            <p class="text-xs text-[#e83a7a]">
                                                @if(auth()->user()->hasRole('admin')) Administrador
                                                @elseif(auth()->user()->hasRole('lider')) Líder
                                                @elseif(auth()->user()->hasRole('colaborador')) Colaborador
                                                @elseif(auth()->user()->hasRole('invitado')) Invitado
                                                @endif
                                            </p>
                                        </div>
                                        <div class="avatar-dark">
                                            {{ substr(Auth::user()->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div x-data="{ open: false }" class="relative">
                                        <button @click="open = ! open" class="p-2 hover:bg-[#faf5f7] rounded-xl text-[#b895a3] hover:text-[#1a1215] transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                        </button>
                                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-[#f0dce4] py-1" style="display: none;">
                                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-[#1a1215] hover:bg-[#faf5f7] hover:text-[#e83a7a] transition">Perfil</a>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-[#e63946] hover:bg-[#faf5f7] transition">Cerrar Sesión</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-[#7a5a6a] hover:text-[#1a1215] transition">Iniciar Sesión</a>
                                <a href="{{ route('register') }}" class="text-sm bg-[#e83a7a] hover:bg-[#f06292] text-white px-5 py-2 rounded-xl transition shadow-sm shadow-rose-200">Registrarse</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <!-- ========================================== -->
            <!-- MENSAJES FLASH -->
            <!-- ========================================== -->
            @if(session('success') || session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    @if(session('success'))
                        <div class="flex items-center gap-3 bg-white border border-[#f8bbd0] text-[#e83a7a] px-5 py-3.5 rounded-xl alert shadow-sm fade-in">
                            <svg class="w-5 h-5 text-[#e83a7a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="flex-1">{{ session('success') }}</span>
                            <button onclick="this.parentElement.remove()" class="text-[#b895a3] hover:text-[#1a1215] transition">✕</button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="flex items-center gap-3 bg-white border border-[#ffcdd2] text-[#e63946] px-5 py-3.5 rounded-xl alert shadow-sm fade-in">
                            <svg class="w-5 h-5 text-[#e63946]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="flex-1">{{ session('error') }}</span>
                            <button onclick="this.parentElement.remove()" class="text-[#b895a3] hover:text-[#1a1215] transition">✕</button>
                        </div>
                    @endif
                </div>
            @endif

            <!-- ========================================== -->
            <!-- CONTENIDO PRINCIPAL -->
            <!-- ========================================== -->
            <main>
                @yield('content')
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    setTimeout(function() {
                        alert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateY(-10px)';
                        setTimeout(function() { alert.remove(); }, 400);
                    }, 5000);
                });
            });
        </script>
        @stack('scripts')
    </body>
</html>
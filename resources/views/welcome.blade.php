<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head', ['title' => 'SISAT'])
</head>

<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
    <header class="border-b border-zinc-200 dark:border-zinc-800">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-4"
            aria-label="Navegación principal">
            <div>
                <p class="text-lg font-semibold tracking-tight">Segsa S.A.S.</p>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">Salud y seguridad en el trabajo</p>
            </div>

            <div class="flex items-center gap-5">
                <div class="hidden items-center gap-5 text-sm text-zinc-600 sm:flex dark:text-zinc-300">
                    <a class="hover:text-zinc-950 dark:hover:text-white" href="#plataforma">La plataforma</a>
                    <a class="hover:text-zinc-950 dark:hover:text-white" href="#alcance">Alcance</a>
                </div>
                @auth
                    <flux:button href="{{ route('dashboard') }}" size="sm">Dashboard</flux:button>
                @else
                    @if (Route::has('login'))
                        <flux:button href="{{ route('login') }}" size="sm">Iniciar sesión</flux:button>
                    @endif
                @endauth
            </div>
        </nav>
    </header>
        
    <main>
        <section
            class="mx-auto grid max-w-7xl gap-10 px-6 py-14 sm:py-16 lg:grid-cols-[minmax(0,1.2fr)_minmax(19rem,0.8fr)] lg:items-center lg:py-24">
            <div class="space-y-6">
                <p class="text-sm font-medium text-sky-700 dark:text-sky-400">
                    Sistema Integrado de Seguridad y Salud en el Trabajo
                </p>
                <div class="space-y-4">
                    <h1 class="max-w-3xl text-4xl font-semibold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                        La gestión de salud ocupacional, en un solo lugar.
                    </h1>
                    <p class="max-w-2xl text-lg leading-8 text-zinc-600 dark:text-zinc-300">
                        SISAT Manager ayuda a organizar las actividades de la normativa, las evidencias y el seguimiento
                        de cada empresa, considerando su nivel de riesgo y número de trabajadores.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @auth
                        <flux:button href="{{ route('dashboard') }}" variant="primary">Dashboard</flux:button>
                    @else
                        @if (Route::has('login'))
                            <flux:button href="{{ route('login') }}" variant="primary">Ingresar al sistema</flux:button>
                        @endif
                    @endauth
                    <a class="inline-flex min-h-10 items-center rounded-lg px-4 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:text-zinc-200 dark:hover:bg-zinc-800"
                        href="#plataforma">
                        Conocer la plataforma
                    </a>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-6 dark:border-zinc-800 dark:bg-zinc-900">
                <div class="space-y-1 border-b border-zinc-200 pb-5 dark:border-zinc-800">
                    <h2 class="text-base font-semibold">Del registro al seguimiento</h2>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">
                        Información y actividades organizadas para cada empresa.
                    </p>
                </div>
                <ol class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    <li class="flex gap-4 py-4">
                        <span class="font-mono text-sm text-zinc-500 dark:text-zinc-400">01</span>
                        <div class="space-y-1">
                            <h3 class="text-sm font-medium">Organiza la empresa</h3>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">Centraliza datos, áreas y trabajadores.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-4 py-4">
                        <span class="font-mono text-sm text-zinc-500 dark:text-zinc-400">02</span>
                        <div class="space-y-1">
                            <h3 class="text-sm font-medium">Gestiona las actividades</h3>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">Ordena responsables, evidencias y
                                avances.</p>
                        </div>
                    </li>
                    <li class="flex gap-4 pt-4">
                        <span class="font-mono text-sm text-zinc-500 dark:text-zinc-400">03</span>
                        <div class="space-y-1">
                            <h3 class="text-sm font-medium">Da seguimiento</h3>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">Consulta indicadores y resultados del
                                sistema.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section id="plataforma" class="border-t border-zinc-200 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900/50">
            <div class="mx-auto max-w-7xl space-y-8 px-6 py-14 sm:py-16">
                <div class="max-w-2xl space-y-2">
                    <h2 class="text-2xl font-semibold tracking-tight sm:text-3xl">Una plataforma para ordenar la gestión
                    </h2>
                    <p class="text-zinc-600 dark:text-zinc-300">
                        Reúne las tareas principales del sistema de salud y seguridad ocupacional en un flujo claro.
                    </p>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <article
                        class="space-y-3 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="font-mono text-sm text-sky-700 dark:text-sky-400">01</p>
                        <h3 class="font-semibold">Estructura empresarial</h3>
                        <p class="text-sm leading-6 text-zinc-600 dark:text-zinc-400">
                            Organiza los datos de la empresa, sus áreas, cargos y trabajadores.
                        </p>
                    </article>
                    <article
                        class="space-y-3 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="font-mono text-sm text-sky-700 dark:text-sky-400">02</p>
                        <h3 class="font-semibold">Actividades y evidencias</h3>
                        <p class="text-sm leading-6 text-zinc-600 dark:text-zinc-400">
                            Ordena las actividades SISAT y la documentación asociada a cada proceso.
                        </p>
                    </article>
                    <article
                        class="space-y-3 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="font-mono text-sm text-sky-700 dark:text-sky-400">03</p>
                        <h3 class="font-semibold">Avances e indicadores</h3>
                        <p class="text-sm leading-6 text-zinc-600 dark:text-zinc-400">
                            Centraliza resultados, diagnósticos y avances para su seguimiento y evaluación.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="alcance"
            class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-14 sm:flex-row sm:items-center sm:justify-between sm:py-16">
            <div class="max-w-2xl space-y-2">
                <h2 class="text-2xl font-semibold tracking-tight">Una visión integral del SISAT</h2>
                <p class="leading-7 text-zinc-600 dark:text-zinc-300">
                    Las actividades se organizan en diez módulos, desde la planificación y la prevención hasta el
                    mantenimiento de registros y la evaluación.
                </p>
            </div>
            @if (Route::has('login'))
                <flux:button href="{{ route('login') }}" variant="primary" class="shrink-0">
                    Iniciar sesión
                </flux:button>
            @endif
        </section>
    </main>

    <footer class="border-t border-zinc-200 dark:border-zinc-800">
        <div
            class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-5 text-sm text-zinc-500 sm:flex-row sm:items-center sm:justify-between dark:text-zinc-400">
            <p>SISAT Manager</p>
            <p>Sistema Integrado de Seguridad y Salud en el Trabajo</p>
        </div>
    </footer>
</body>

</html>
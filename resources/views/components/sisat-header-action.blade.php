{{--
    Muestra su contenido en la franja de acciones del encabezado de la actividad
    (<x-sisat-header>), antes del botón Exportar. El contenido sigue perteneciendo
    al componente que lo declara, así que wire:click y los modales funcionan igual.
--}}
@teleport('#sisat-header-actions')
    <div {{ $attributes->class('flex flex-wrap items-center gap-2') }}>
        {{ $slot }}
    </div>
@endteleport

{{--
    Cuando cualquier otro componente de la página termina de guardar (commit),
    se vuelve a calcular el avance para que el indicador esté siempre al día.
    Varios guardados seguidos se agrupan en un solo recálculo.
--}}
<div x-data="{
    init() {
        this.stop = Livewire.hook('commit', ({ component, succeed }) => {
            if (component.id === this.$wire.$id) return;
            succeed(() => {
                clearTimeout(this.timer);
                this.timer = setTimeout(() => this.$wire.$refresh(), 300);
            });
        });
    },
    destroy() {
        this.stop?.();
        clearTimeout(this.timer);
    },
}">
    <x-compliance-indicator :progress="$this->progress" label="Avance de la actividad" />
</div>

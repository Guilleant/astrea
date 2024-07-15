<div>
    <div class="m-4">
        @if ($title)
            <x-mary-header :title="$title" :subtitle="$subtitle" size="text-2xl" :separator="$separator" class="mb-5" />
        @endif

        <x-form wire:submit="save">
            {{-- Full error bag --}}
            {{-- All attributes are optional, remove it and give a try --}}
            {{-- <x-errors title="Oops!" description="Errores Presentes." icon="o-face-frown" /> --}}

            <x-input label="Nombre" wire:model="form.nombre" />
            <x-textarea label="Descripción" wire:model="form.descripcion" placeholder="" hint="" rows="4"
                inline />

            <x-slot:actions>
                <x-button label="Cancelar" @click="Livewire.dispatch('closeModal')" />
                <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled"="save" />
            </x-slot:actions>
        </x-form>
    </div>
</div>

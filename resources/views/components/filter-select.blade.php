{{--
    A select filter bound with wire:model.live, in a <x-ui::filter-field>.

    <x-ui::filter-select model="status" :label="__('Status')">
        <flux:select.option value="">{{ __('All statuses') }}</flux:select.option>
        …
    </x-ui::filter-select>

    `model` is the Livewire property; `label` is the select's accessible name (there is no
    visible label in a toolbar).
--}}
@props(['model', 'label', 'width' => 'sm:w-56'])

<x-ui::filter-field :width="$width" :model="$model" :label="$label">
    <flux:select
        wire:model.live="{{ $model }}"
        :aria-label="$label"
    >
        {{ $slot }}
    </flux:select>
</x-ui::filter-field>

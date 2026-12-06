{{--
    One filter control at the width every list uses: full width on phones, 14rem from `sm`.
    Wrap anything that is not a plain select, such as <x-ui::adv-select>.

    <x-ui::filter-field model="rumpunId" :label="__('Rumpun')"><x-ui::adv-select wire:model.live="rumpunId" :options="$options" /></x-ui::filter-field>

    `model` and `label` (both optional) let the filter bar show the control's selected value as a chip.
--}}
@props(['width' => 'sm:w-56', 'model' => null, 'label' => null])

<div
    {{ $attributes->class(['w-full', $width]) }}
    @if ($model) data-filter="{{ $model }}" data-filter-label="{{ $label ?? $model }}" @endif
>
    {{ $slot }}
</div>

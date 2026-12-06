<flux:breadcrumbs aria-label="{{ __('ui-kit::ui.breadcrumb') }}" class="ms-auto">
    @foreach ($crumbs as $crumb)
        @if (! $loop->last && isset($crumb['url']))
            <flux:breadcrumbs.item :href="$crumb['url']" wire:navigate>{{ $crumb['label'] }}</flux:breadcrumbs.item>
        @elseif (! $loop->last)
            <flux:breadcrumbs.item>{{ $crumb['label'] }}</flux:breadcrumbs.item>
        @else
            <flux:breadcrumbs.item aria-current="page">{{ $crumb['label'] }}</flux:breadcrumbs.item>
        @endif
    @endforeach
</flux:breadcrumbs>

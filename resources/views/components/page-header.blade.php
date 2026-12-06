{{--
    The heading of an admin page: the title, then one line with the description on the left and
    the breadcrumb trail on the right. The last crumb is the current page and has no link.

    <x-ui::page-header
        :title="__('Users')"
        :description="__('Accounts, roles and access.')"
        :breadcrumbs="[['label' => __('Dashboard'), 'url' => route('dashboard')], ['label' => __('Users')]]"
    />

    Props: title, description (optional), breadcrumbs (list of ['label' => …, 'url' => … (optional)]).
--}}
@props(['title', 'description' => null, 'breadcrumbs' => []])

@php
    $trail = $breadcrumbs === [] ? null : $breadcrumbs;
@endphp

<div {{ $attributes->class('mb-[18px] flex flex-col gap-1') }}>
    {{-- With a description the trail shares its line; without one it moves up beside the title. --}}
    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
        <flux:heading size="xl" level="1">{{ $title }}</flux:heading>

        @if ($trail && ! $description)
            @include('ui-kit::partials.breadcrumb-trail', ['crumbs' => $trail])
        @endif
    </div>

    @if ($description)
        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
            <flux:text>{{ $description }}</flux:text>

            @if ($trail)
                @include('ui-kit::partials.breadcrumb-trail', ['crumbs' => $trail])
            @endif
        </div>
    @endif
</div>

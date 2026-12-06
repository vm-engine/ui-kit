<?php

declare(strict_types=1);

it('binds a labelled search to the search property and shows the count but no reset until filtered', function (): void {
    $html = render('<x-ui::filter-bar placeholder="Search name..." :total="5" />');

    expect($html)->toContain('wire:model.live.debounce.300ms="searchQuery"')
        ->toContain('aria-label="Search name..."')
        ->not->toContain('wire:click="resetFilters"')
        ->toContain(__('ui-kit::ui.filter_results', ['count' => 5]));
});

it('shows reset and the match count while filtered', function (): void {
    $html = render('<x-ui::filter-bar placeholder="Search" :active="true" :total="1234" />');

    expect($html)->toContain('wire:click="resetFilters"')
        ->toContain(__('ui-kit::ui.filter_reset'))
        ->toContain(__('ui-kit::ui.filter_results', ['count' => '1,234']));
});

it('renders removable chips that run their clear action', function (): void {
    $chips = [['label' => 'From: 01/10/2026', 'clear' => "\$set('fromDate', '')"]];
    $html = decoded('<x-ui::filter-bar placeholder="Search" :chips="$chips" />', ['chips' => $chips]);

    expect($html)->toContain('From: 01/10/2026')
        ->toContain("wire:click=\"\$set('fromDate', '')\"")
        ->toContain(__('ui-kit::ui.filter_remove', ['filter' => 'From: 01/10/2026']));
});

it('puts the slots in the bar: filters inline, actions apart', function (): void {
    $html = render('<x-ui::filter-bar placeholder="Search"><span>FILTER</span><x-slot:actions><span>ACTION</span></x-slot:actions></x-ui::filter-bar>');

    expect($html)->toContain('FILTER')->toContain('ACTION');
});

it('lets the host name the search property and the reset action', function (): void {
    $html = render('<x-ui::filter-bar placeholder="Search" search="term" reset="clearAll" :active="true" />');

    expect($html)->toContain('wire:model.live.debounce.300ms="term"')
        ->toContain('wire:click="clearAll"');
});

it('wraps a select filter at the shared width with an accessible name', function (): void {
    $html = render('<x-ui::filter-select model="status" label="Status"><flux:select.option value="">All</flux:select.option></x-ui::filter-select>');

    expect($html)->toContain('wire:model.live="status"')
        ->toContain('aria-label="Status"')
        ->toContain('w-full sm:w-56');
});

it('wraps any control in the shared filter width', function (): void {
    expect(render('<x-ui::filter-field>X</x-ui::filter-field>'))->toContain('w-full sm:w-56')
        ->and(render('<x-ui::filter-field width="sm:w-72">X</x-ui::filter-field>'))->toContain('sm:w-72');
});

it('collapses the filter panel by default behind a left-hand Filter toggle', function (): void {
    $html = render('<x-ui::filter-bar placeholder="Search"><x-slot:actions><span>ACTION</span></x-slot:actions></x-ui::filter-bar>');

    expect($html)->toContain('open: false')
        ->toContain('display: none')
        ->toContain('x-on:click="open = ! open"')
        ->toContain(__('ui-kit::ui.filter'))
        ->and(strpos($html, 'x-on:click="open = ! open"'))->toBeLessThan(strpos($html, 'ACTION'))
        ->and($html)->toContain('ms-auto');
});

it('opens the panel when a filter is already applied', function (): void {
    $html = render('<x-ui::filter-bar placeholder="Search" :active="true" />');

    expect($html)->toContain('open: true')->not->toContain('display: none');
});

it('leaves the search box out when the list has no text search', function (): void {
    $html = render('<x-ui::filter-bar :search="false"><span>FILTER</span></x-ui::filter-bar>');

    expect($html)->toContain('FILTER')->not->toContain('type="search"');
});

it('renders a page header with the title, description and a breadcrumb trail', function (): void {
    $html = render('<x-ui::page-header title="Users" description="All accounts" :breadcrumbs="[[\'label\' => \'Home\', \'url\' => \'/home\'], [\'label\' => \'Access\'], [\'label\' => \'Users\']]" />');

    expect($html)->toContain('Users')
        ->toContain('All accounts')
        ->toContain('href="/home"')
        ->toContain('aria-current="page"')
        ->toContain(__('ui-kit::ui.breadcrumb'));
});

it('renders a page header without breadcrumbs when none are given', function (): void {
    expect(render('<x-ui::page-header title="Users" />'))->not->toContain('aria-current');
});

it('puts the breadcrumbs beside the title when there is no description', function (): void {
    $html = render('<x-ui::page-header title="Users" :breadcrumbs="[[\'label\' => \'Home\'], [\'label\' => \'Users\']]" />');

    expect(substr_count($html, 'justify-between'))->toBe(1)
        ->and(strpos($html, 'aria-current'))->toBeGreaterThan(strpos($html, 'Users'));
});

it('marks a filter control so the bar can chip its selected value', function (): void {
    $html = render('<x-ui::filter-select model="status" label="Status"><flux:select.option value="">All</flux:select.option></x-ui::filter-select>');

    expect($html)->toContain('data-filter="status"')->toContain('data-filter-label="Status"');
});

it('puts page actions beside the title and the breadcrumbs on the line below', function (): void {
    $html = render('<x-ui::page-header title="Edit" :breadcrumbs="[[\'label\' => \'Home\'], [\'label\' => \'Edit\']]"><x-slot:actions><button>SAVE</button></x-slot:actions></x-ui::page-header>');

    expect($html)->toContain('SAVE')->and(strpos($html, 'SAVE'))->toBeLessThan(strpos($html, 'aria-current'));
});

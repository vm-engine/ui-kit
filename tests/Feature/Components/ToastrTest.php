<?php

declare(strict_types=1);

it('renders the toast root once with the Alpine component', function (): void {
    $html = render('<x-ui::toastr />');

    expect($html)->toContain('x-data="uiToastr"')
        ->toContain('x-on:ui-notify.window="onNotify($event)"');
});

it('hands session flashes to the client as JSON', function (): void {
    session()->flash('success', 'Saved.');
    session()->flash('danger', 'Broke.');

    $html = decoded('<x-ui::toastr />');

    expect($html)->toContain('data-flash=')
        ->toContain('"variant":"success"')
        ->toContain('"message":"Saved."')
        ->toContain('"variant":"danger"')
        ->toContain('"message":"Broke."');
});

it('escapes flash messages instead of printing markup', function (): void {
    session()->flash('info', '<script>alert(1)</script>');

    expect(render('<x-ui::toastr />'))->not->toContain('<script>alert(1)</script>');
});

it('has no flash payload when nothing was flashed', function (): void {
    expect(decoded('<x-ui::toastr />'))->toContain('data-flash="[]"');
});

it('serves toastr.js through the asset route', function (): void {
    $this->get(route('ui-kit.assets', ['file' => 'js/toastr.js']))->assertOk();
});

{{--
    Toast stack: place ONCE in the layout, outside any Livewire component.
    Shows session flashes (success|info|warning|danger) and `ui-notify` window events:
    $this->dispatch('ui-notify', variant: 'success', title: 'Saved', message: '…');
    Variants: success, info, warning, danger, message (needs `sender` {name, avatar}).
    Coexists with <flux:toast /> (Flux::toast()).
--}}
@assets
    <script
        src="{{ \VmEngine\UiKit\Http\Controllers\AssetController::url('js/toastr.js') }}"
        nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}"
    ></script>
@endassets

@php
    $flashes = collect(['success', 'info', 'warning', 'danger'])
        ->filter(fn(string $variant): bool => filled(session($variant)))
        ->map(
            fn(string $variant): array => [
                'variant' => $variant,
                'title' => __('ui-kit::ui.toast_' . $variant),
                'message' => (string) session($variant),
            ],
        )
        ->values()
        ->all();
@endphp

<div
    wire:ignore
    data-flash="{{ json_encode($flashes) }}"
    x-data="uiToastr"
    x-on:ui-notify.window="onNotify($event)"
>
    <div
        class="pointer-events-none fixed inset-x-4 top-4 z-[999] flex flex-col gap-2 md:inset-x-auto md:end-4 md:bottom-4 md:top-auto md:w-96"
        x-on:mouseenter="$dispatch('ui-toastr-pause')"
        x-on:mouseleave="$dispatch('ui-toastr-resume')"
    >
        <template
            x-for="notification in notifications"
            x-bind:key="notification.id"
        >
            <div
                role="alert"
                class="pointer-events-auto flex items-start gap-3 rounded-lg border bg-white p-4 shadow-lg dark:bg-zinc-800"
                x-data="uiToastrItem(notification, duration, remove)"
                x-bind:class="boxClass"
                x-cloak
                x-show="isVisible"
                x-on:ui-toastr-pause.window="pause"
                x-on:ui-toastr-resume.window="resume"
                x-transition:enter="transition duration-300 ease-out"
                x-transition:enter-start="translate-y-8 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition duration-200 ease-in"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
            >
                <img
                    class="size-10 shrink-0 rounded-full"
                    alt=""
                    x-cloak
                    x-show="hasAvatar"
                    x-bind:src="avatar"
                />
                <svg
                    class="mt-0.5 size-5 shrink-0"
                    aria-hidden="true"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    x-cloak
                    x-show="hasIcon"
                    x-bind:class="iconClass"
                >
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        x-bind:d="iconPath"
                    />
                </svg>
                <div class="min-w-0 flex-1 space-y-1">
                    <p
                        class="text-sm font-semibold"
                        x-bind:class="titleClass"
                        x-cloak
                        x-show="heading"
                        x-text="heading"
                    ></p>
                    <p
                        class="text-sm text-zinc-600 dark:text-zinc-300"
                        x-cloak
                        x-show="notification.message"
                        x-text="notification.message"
                    ></p>
                </div>
                <button
                    type="button"
                    class="-m-1 rounded p-1 text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200"
                    aria-label="{{ __('ui-kit::ui.dismiss') }}"
                    x-on:click="dismiss"
                >
                    <flux:icon.x-mark class="size-4" />
                </button>
            </div>
        </template>
    </div>
</div>

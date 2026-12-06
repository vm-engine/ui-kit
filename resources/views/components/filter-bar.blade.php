{{--
    The toolbar every list shares. A "Filter" button on the left toggles a collapsed panel with the
    search, the list's own filters (default slot) and a reset button; the list's actions
    (`actions` slot) sit on the right. Removable chips and the match count stay visible while a
    filter is active. The panel starts collapsed, and open when a filter is already applied.

    <x-ui::filter-bar :placeholder="__('Search name...')" :active="$this->hasActiveFilters()" :total="$rows->total()">
        <x-ui::filter-select model="status" :label="__('Status')">…options…</x-ui::filter-select>
        <x-slot:actions><flux:button>…</flux:button></x-slot:actions>
    </x-ui::filter-bar>

    Props: placeholder (also the search input's aria-label), active, total (null hides the count),
    chips ([['label' => 'From: 01/10/2026', 'clear' => "$set('fromDate', '')"]]),
    search (the search property, default searchQuery; false for a list with no text search), reset (the reset action, default resetFilters).
--}}
@props([
    'placeholder' => '',
    'active' => false,
    'total' => null,
    'chips' => [],
    'search' => 'searchQuery',
    'reset' => 'resetFilters',
])

<div
    {{ $attributes->class('mb-[18px] space-y-3') }}
    x-data="{
        open: {{ $active ? 'true' : 'false' }},
        chips: [],
        searchProp: {{ Js::from($search) }},
        searchLabel: {{ Js::from(__('ui-kit::ui.filter_search')) }},
        isEmpty(value) {
            return value === '' || value === null || value === undefined || value === false
                || (Array.isArray(value) && value.length === 0);
        },
        emptyOf(value) {
            return typeof value === 'string' ? '' : (typeof value === 'boolean' ? false : (Array.isArray(value) ? [] : null));
        },
        valueText(el, value) {
            const select = el.querySelector('select');
            if (select && select.selectedOptions[0]) return select.selectedOptions[0].text.trim();
            const picked = el.querySelector('input.flatpickr-input[type=text], input[type=text]');
            if (picked && picked.value) return picked.value;
            const combo = el.querySelector('[role=combobox]');
            if (combo && combo.innerText.trim()) return combo.innerText.trim();
            return typeof value === 'boolean' ? '' : String(value);
        },
        refresh() {
            const chips = [];
            if (this.searchProp) {
                const term = this.$wire.get(this.searchProp);
                if (! this.isEmpty(term)) {
                    chips.push({ label: this.searchLabel + ': ' + term, clear: () => this.$wire.set(this.searchProp, '') });
                }
            }
            this.$root.querySelectorAll('[data-filter]').forEach((el) => {
                const model = el.dataset.filter;
                const value = this.$wire.get(model);
                if (this.isEmpty(value)) return;
                const label = el.dataset.filterLabel;
                const text = this.valueText(el, value);
                chips.push({
                    label: text === '' ? label : (text.toLowerCase().startsWith(label.toLowerCase()) ? text : label + ': ' + text),
                    clear: () => this.$wire.set(model, this.emptyOf(value)),
                });
            });
            this.chips = chips;
        },
    }"
    x-effect="refresh(); setTimeout(() => refresh(), 150)"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:button
            icon="funnel"
            x-on:click="open = ! open"
            x-bind:aria-expanded="open"
        >
            {{ __('ui-kit::ui.filter') }}
            @if ($active)
                <span class="ms-1 size-2 rounded-full bg-amber-500" aria-hidden="true"></span>
            @endif
        </flux:button>

        @isset($actions)
            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>

    <div x-show="open" x-collapse.duration.250ms @unless ($active) style="display: none" @endunless>
        <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-3 dark:border-white/10 dark:bg-white/5">
        <div class="flex flex-wrap items-center gap-3">
            @if ($search !== false)
            <div class="w-full sm:w-72">
                <flux:input
                    wire:model.live.debounce.300ms="{{ $search }}"
                    type="search"
                    icon="magnifying-glass"
                    :placeholder="$placeholder"
                    :aria-label="$placeholder"
                />
            </div>
            @endif

            {{ $slot }}

            @if ($active)
                <flux:button
                    wire:click="{{ $reset }}"
                    icon="x-mark"
                >{{ __('ui-kit::ui.filter_reset') }}</flux:button>
            @endif
        </div>

        <div
            class="mt-3 flex flex-wrap items-center gap-2 border-t border-zinc-200 pt-3 dark:border-white/10"
            x-show="chips.length > 0 || {{ $chips !== [] || $total !== null ? 'true' : 'false' }}"
        >
            @foreach ($chips as $chip)
                <button
                    type="button"
                    wire:key="filter-chip-{{ $loop->index }}"
                    wire:click="{{ $chip['clear'] }}"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-zinc-200 bg-white px-3 py-1 text-sm text-zinc-800 hover:bg-zinc-100 dark:border-white/10 dark:bg-white/10 dark:text-white dark:hover:bg-white/15"
                    aria-label="{{ __('ui-kit::ui.filter_remove', ['filter' => $chip['label']]) }}"
                >
                    {{ $chip['label'] }}
                    <flux:icon.x-mark class="size-3.5" />
                </button>
            @endforeach

            <template x-for="chip in chips" :key="chip.label">
                <button
                    type="button"
                    x-on:click="chip.clear()"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-zinc-200 bg-white px-3 py-1 text-sm text-zinc-800 hover:bg-zinc-100 dark:border-white/10 dark:bg-white/10 dark:text-white dark:hover:bg-white/15"
                    x-bind:aria-label="@js(__('ui-kit::ui.filter_remove', ['filter' => ':filter'])).replace(':filter', chip.label)"
                >
                    <span x-text="chip.label"></span>
                    <flux:icon.x-mark class="size-3.5" />
                </button>
            </template>

            @if ($total !== null)
                <flux:text size="sm">{{ __('ui-kit::ui.filter_results', ['count' => number_format($total)]) }}</flux:text>
            @endif
        </div>
        </div>
    </div>
</div>

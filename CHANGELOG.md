# Changelog

## 0.3.2 (2026-12-07)

### Fixed

- **`<x-ui::rte>`:** the Jodit status bar no longer shows character and word counts, the element path or "Powered by"; only the resize handle remains.

## 0.3.1 (2026-12-07)

### Changed

- **`<x-ui::form-action-bar>`:** the cancel button is outlined instead of borderless, and the "required" hint is hidden below the `sm` breakpoint so it no longer wraps on phones (the buttons stay right-aligned).
- **`<x-ui::password-generator>`:** the field reads "Buat kata sandi acak" / "Generate a random password", so it no longer looks like another password input.

## 0.3.0 (2026-12-06)

### Added

- **`<x-ui::page-header>`:** an admin page heading: the title, then the description on the left and the breadcrumb trail on the right of one line.
- **`<x-ui::filter-bar>`, `<x-ui::filter-select>`, `<x-ui::filter-field>`:** the list toolbar as one standard. A "Filter" button on the left toggles a collapsed panel (animated, and open when a filter is active) holding a labelled search bound to `searchQuery` (`:search="false"` for a list without one), the list's own filters, a reset button, removable chips and the match count. The list's actions sit on the right. Selects and other controls share one width. English and Indonesian translations for the filter, reset, count and chip labels. The bar chips the search term and every filter that has a value (read from the controls, so no per-page code), and always shows the match count; `filter-field` takes optional `model` and `label` for that.

## 0.2.0 (2026-12-03)

### Added

- **`<x-ui::toastr>`:** a toast stack for session flashes (`success`, `info`, `warning`, `danger`) and `ui-notify` window events, with a `message` variant for sender avatars. CSP-safe Alpine (`uiToastr`, `uiToastrItem`), auto-dismiss after 8 seconds that pauses on hover. Served as `js/toastr.js`. It sits next to `<flux:toast />` and does not replace it.
- Translations for the toast titles and the dismiss label (English and Indonesian).
- Demo page: a `toastr` section with a button per variant, a server-side `ui-notify` dispatched from a Livewire action, and a flash-then-redirect button; listed in the command palette's demo results.

### Notes

- webms 0.2.0 requires this version: its admin shell renders `<x-ui::toastr />` and `<x-ui::confirm-dialog />`. No other ui-kit component changed.

## 0.1.1 (2026-12-03)

### Fixed

- **Notifications bell:** a poll reply that landed after `wire:navigate` had replaced the page was still applied to the old, removed bell, logging "Alpine Expression Error: Illegal invocation (open)". The bell now drops replies once it has left the page.

## 0.1.0 (2026-11-17)

First release: Synapse v3.11.0 components ported to a standalone package that sits next to free Flux.

### Added

- **Form and data:** `adv-select` (search, remote search, load-method, multiple, allow-create, tree depth, keyboard + ARIA), `datepicker` (date and month mode, flatpickr), `currency`, `color-picker`, `password-generator`, `drag-n-drop`, `file-drop`, `rte` (Jodit, extensions, plain-textarea fallback).
- **Layout and display:** `tabs` (new, WAI-ARIA), `steps`, `split-pane`, `lightbox`, `stat-tile`, `empty-state`, `kanban` (+ `kanban.column`, `kanban.card`), `calendar`, `per-page-selector`, `form-action-bar`.
- **Actions:** `confirm-button` + `confirm-dialog` (delete tokens), `copy-button` (works over plain HTTP).
- **Livewire:** `notifications.bell`, `notifications.list` + `<x-ui::notifications.panel />`, `command-palette` with the `SearchProvider` contract.
- Asset route serving the package JS and vendored flatpickr 4.6.13 (+ monthSelect) and Jodit 4.18.4; per-component `@assets`.
- Translations: English and Indonesian.
- Opt-in demo page at `/ui-kit-demo` (`UI_KIT_DEMO`), rendered in the host layout.

### Changed from Synapse

- All bindings use `wire:model`; method props throw on invalid names; icons are Heroicons; colours use Flux names (Synapse names kept as aliases).
- `confirm-button` no longer needs a `component` prop (it uses `$wire.$id`); the dialog event is `ui-confirm`.
- `password-generator` uses `crypto.getRandomValues()` with unbiased sampling instead of `Math.random()`.
- `drag-n-drop` checks type, size and image dimensions before uploading (Synapse skipped them when bound), and implements `max-width`/`max-height`.
- `file-drop` escapes its label.
- The notification list loads lazily, so pages no longer mark notifications read just by rendering.
- `adv-select` follows server-side changes of its property and counts `min-search-length` inclusively.
- The search palette is replaced by a provider-based command palette (no `searchables` table).

### Security

- Links built from stored or provider data (notifications, command-palette results, `stat-tile` `href`, `form-action-bar` `cancel-url`) only accept same-origin paths or http(s) URLs, and reject control characters and whitespace that browsers strip (`"/\t/evil.test"`).
- Client-writable Livewire state that gates features is `#[Locked]`; the notification gate is re-checked per request/job (safe under Octane and queue workers).

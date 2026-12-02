## Upgrade Guide

### Within 3.x

Releases within the 3.x line need no migration steps: update with Composer.

```bash title="Terminal" no-line-numbers
composer update pharaonic/livewire-assistant
```

### From 2.x to 3.x (Livewire 3)

Each line follows one Livewire major, so you move to 3.x when your application upgrades to Livewire 3. Upgrade the application to Livewire 3 first, following Livewire's own upgrade guide. Then require the 3.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/livewire-assistant:^3.0 livewire/livewire:^3.8.3
```

3.x needs PHP 8.1 or later and Livewire 3.8.3 or later. It supports Laravel 10.15+, 11, 12, and 13.

What stays the same:

- `@livewireAssistantScripts` and its `nonce` option, and the script route and its name.
- `window.Pharaonic.assistant`, `window.PharaonicAssistantQueue`, the ES module exports, and the `pharaonic:assistant:error` event and its codes.
- The `data-pharaonic`, `data-property`, `data-component-id`, and `data-options` attributes.
- The integration definition, its context, and the component bridge. Integrations written for 2.x keep working.

What changes with Livewire 3:

- Turbolinks and Turbo are not supported; Livewire 3 navigates with `wire:navigate`. The Assistant cleans instances up before Livewire leaves a page and mounts them again on the next one, including back and forward.
- The script tag carries `data-navigate-once="true"` instead of the Turbolinks and Turbo attributes.
- A failed request rejects `set()` and `call()` with `request-failed`.

### From 3.x to 4.x (Livewire 4)

Each line follows one Livewire major, so you move to 4.x when your application upgrades to Livewire 4. Upgrade the application to Livewire 4 first, following Livewire's own upgrade guide. Then require the 4.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/livewire-assistant:^4.0 livewire/livewire:^4.3.4
```

4.x needs PHP 8.1 or later and Livewire 4.3.4 or later. It supports Laravel 10.16+, 11, 12, and 13.

What stays the same:

- `@livewireAssistantScripts` and its `nonce` option, and the script route and its name.
- `window.Pharaonic.assistant`, `window.PharaonicAssistantQueue`, the ES module exports, and the `pharaonic:assistant:error` event and its codes.
- The `data-pharaonic`, `data-property`, `data-component-id`, and `data-options` attributes.
- The integration definition, its context, and the component bridge. Integrations written for 3.x keep working.

What changes with Livewire 4:

- Laravel 10 starts at 10.16, because Livewire 4 needs a Blade compiler method that earlier Laravel 10 releases lack.
- A validation error in a `set()` or `call()` still resolves its promise, as on 3.x, although Livewire 4 itself rejects it.

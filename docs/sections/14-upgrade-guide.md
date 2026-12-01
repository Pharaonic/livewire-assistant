## Upgrade Guide

### Within 1.x

Releases within the 1.x line need no migration steps: update with Composer.

```bash title="Terminal" no-line-numbers
composer update pharaonic/livewire-assistant
```

### From 1.x to 2.x (Livewire 2)

Each line follows one Livewire major, so you move to 2.x when your application upgrades to Livewire 2. Upgrade the application to Livewire 2 first, following Livewire's own upgrade guide. Then require the 2.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/livewire-assistant:^2.0 livewire/livewire:^2.12.7
```

2.x needs PHP 8.0 or later and Livewire 2.12.7 or later. It supports Laravel 7.30+, 8.75+, 9, and 10.

What stays the same:

- `@livewireAssistantScripts` and its `nonce` option, and the script route and its name.
- `window.Pharaonic.assistant`, `window.PharaonicAssistantQueue`, the ES module exports, and the `pharaonic:assistant:error` event and its codes.
- The `data-pharaonic`, `data-property`, `data-component-id`, and `data-options` attributes.
- The integration definition, its context, and the component bridge. Integrations written for 1.x keep working.

What Livewire 2 adds:

- `set(path, value, { live: false })` defers the write instead of rejecting with `unsupported-operation`.
- `call()` resolves with the method's return value instead of `undefined`.
- Turbo works alongside Turbolinks, through `livewire-turbolinks`.

Livewire 2.12.7 has no known advisories, so you can remove `livewire/livewire` from your application's `policy.advisories.ignore` list after the upgrade.

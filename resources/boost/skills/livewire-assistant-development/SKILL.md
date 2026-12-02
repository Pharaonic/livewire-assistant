---
name: livewire-assistant-development
description: Writing JavaScript widget integrations for Livewire 4 with pharaonic/livewire-assistant 4.x, covering the data-pharaonic markup, register(), the mount/update/cleanup lifecycle, the component bridge (get, set, call, watch), load order, wire:navigate, error codes and testing. Use when binding a JavaScript widget such as Select2, a date picker or a phone input to a Livewire 4 component property.
---

# Livewire Assistant Development

## When to use this skill

Use this skill when a Livewire 4 view needs a JavaScript widget that reads or writes component state: Select2, date pickers, phone inputs, editors. The Assistant finds the element, resolves its component, mounts your integration once, keeps it in sync, and cleans it up.

## Setup

- `composer require pharaonic/livewire-assistant:^4.0` (PHP 8.1+, Livewire 4.3.4+, Laravel 10.16+ to 13). The service provider is auto-discovered; there is no configuration file and no Node build.
- Add `@livewireAssistantScripts` to the layout once, before or after `@livewireScripts`. It renders one script tag per page even when called several times. For a CSP nonce: `@livewireAssistantScripts(['nonce' => $cspNonce])`; `nonce` is the only option.
- The script is served by `GET /pharaonic/livewire-assistant/assistant.js` (route `pharaonic.livewire-assistant.script`), cached by a content hash. The web server must pass this URL to Laravel, like `/livewire/livewire.js`.
- ES module build for bundlers: `import { register } from '../../vendor/pharaonic/livewire-assistant/dist/livewire-assistant.esm.js'`. It shares one runtime with the script tag.

## Markup

| Attribute | Meaning |
| --- | --- |
| `data-pharaonic` | Integration name, required. Letters, digits, `.`, `:`, `_`, `-`. |
| `data-property` | Property name or dot path (`country_id`, `address.city`, `items.0.name`). |
| `data-options` | JSON object passed to the integration; never evaluated. |
| `data-component-id` | Explicit component id (`{{ $this->getId() }}` in a Livewire 4 view); no fallback when it matches nothing. |

Without `data-component-id`, the element belongs to the closest element with `wire:id`, never to a parent component around a nested child.

## Registering

```js
const unregister = Pharaonic.assistant.register('date-picker', {
    mount(context) {
        // create the widget; return its cleanup
        return () => {}
    },
    update(context) {
        // optional: the element changed but the binding did not
    },
})
```

- Register before or after the runtime loads with the queue: `(window.PharaonicAssistantQueue ??= []).push((assistant) => assistant.register(name, definition))`.
- The same definition under the same name is harmless; a different one throws `registration-conflict`. `unregister()` destroys its instances and is idempotent.
- Other API: `start()` (automatic), `scan(root)` mounts eligible elements inside `root`, `destroy(root)` cleans them up.

## The context

`{ element, property, options, component, onCleanup(callback) }`, frozen. `property` is `null` without `data-property`; `options` is `{}` without `data-options`.

## Lifecycle

- `mount` runs once per element, synchronously. Return a cleanup function or `undefined`; throwing reports `mount-failed`, returning a promise reports `mount-async`.
- `update` runs once per Livewire change of the element when the binding is unchanged. It never runs inside `wire:ignore`.
- A changed binding (name, property, component id, options or resolved component) destroys the instance and mounts a new one.
- Cleanups, `onCleanup` callbacks and watchers run once, last in first out, when the element leaves, the component is removed or replaced, the binding changes, `destroy()` is called, the integration is unregistered, or `wire:navigate` leaves the page.

## Component bridge

| Member | Behavior on Livewire 4 |
| --- | --- |
| `id` | Component id |
| `get(path)` | Synchronous copy of the client value, or `undefined` |
| `set(path, value, { live = true })` | `Promise<undefined>`; resolves after the request that carried it. `{ live: false }` defers it like `wire:model.defer`, and `get()` returns the deferred value at once |
| `call(method, ...args)` | `Promise` of the method's return value |
| `watch(path, callback(value, previous))` | Fires on changed values (compared as JSON), never immediately; returns an idempotent unsubscribe |

Values are sent unchanged (`0`, `''`, `null`, `false`, arrays). A failed request rejects with `request-failed`; a validation error still resolves the promise, as on 3.x, although Livewire 4 itself rejects it. Bridges of destroyed instances throw or reject with `stale-context`.

## Navigation

Livewire 4 navigates with `wire:navigate`. The Assistant cleans instances up before Livewire leaves a page and mounts them again on the next one, including back and forward. The runtime's script tag carries `data-navigate-once="true"`. `wire:navigate` runs every body `<script>` again unless it has `data-navigate-once`, so give integration scripts that attribute or load them in `<head>`: a script that runs again registers a new definition under a taken name and throws `registration-conflict`.

## Errors

Automatic failures are dispatched on `window` as `pharaonic:assistant:error` with `{ code, message, integration, componentId, element }` and logged with `console.error`. Calls you make throw or reject with an `Error` whose `code` holds the same value. Codes: `invalid-registration`, `registration-conflict`, `invalid-property`, `invalid-options`, `component-not-found`, `livewire-missing`, `livewire-unsupported`, `mount-failed`, `mount-async`, `update-failed`, `cleanup-failed`, `watcher-failed`, `queue-callback-failed`, `stale-context`, `request-failed`.

`@livewireAssistantScripts` throws `InvalidArgumentException` for an unknown option or a non-string nonce. Its messages are translated in the `assistant` namespace (English and Arabic) and publish with `php artisan vendor:publish --tag=assistant-translations`.

## Pitfalls

- Echo loops: when the widget writes with `set()` and listens with `watch()`, compare values before applying them, and trigger only the widget's own change event (`change.select2`), not one your listener handles.
- Typing fields: `watch()` reports values the user already typed past; leave the focused input alone.
- Widgets that replace their markup need `wire:ignore`, and then only `watch()` sees server changes.
- The bridge is not authorization: properties and actions keep their server-side validation.
- Never download or inject the Assistant from an integration script.

## Testing

Test the PHP side with Pest or PHPUnit: render a view containing `@livewireAssistantScripts` and assert one script tag pointing at `route('pharaonic.livewire-assistant.script')`. Test integrations in a real browser (Playwright, Dusk) against a Livewire 4 component: assert the widget mounts once, that `set()` reaches the component property, that a server change reaches the widget through `watch()`, and that no `pharaonic:assistant:error` is dispatched.

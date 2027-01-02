## Installation

Install the package with Composer and load its runtime once per page.

### Requirements

- PHP 8.1 to 8.6, as supported by your Laravel version
- Laravel 10.16+, 11, 12, or 13
- Livewire 4.3.4 or later (see [Compatibility](#compatibility))
- A modern browser (ES2019); Internet Explorer is not supported

### Composer Installation

```bash title="Terminal" no-line-numbers
composer require pharaonic/livewire-assistant
```

Laravel discovers `Pharaonic\Livewire\Assistant\AssistantServiceProvider` automatically. There is no configuration file, and nothing needs publishing.

:::warning Composer and unmaintained Laravel versions
Livewire 4.3.4 and later, Laravel 12, and Laravel 13 have no known advisories. Every Laravel 10 and 11 release has security advisories that no release in its major fixes. Adding this package to an existing application works, because Composer leaves locked packages alone. When you later install or update Laravel 10 or 11, recent Composer versions refuse to resolve it.

If you accept the risk, allow the affected packages in your application's `composer.json`. These lists resolve a fresh application with Livewire 4.

On Laravel 10:

```bash title="Terminal" no-line-numbers
composer config --json policy.advisories.ignore '{"laravel/framework": "No fixed release within this Laravel major.", "laravel/serializable-closure": "No fixed release within this Laravel major.", "nesbot/carbon": "No fixed release within this Laravel major."}'
```

On Laravel 11:

```bash title="Terminal" no-line-numbers
composer config --json policy.advisories.ignore '{"laravel/framework": "No fixed release within this Laravel major."}'
```
:::

### Load the Runtime

Add `@livewireAssistantScripts` to your layout. It can go before or after Livewire's scripts, whether Livewire injects them automatically or you place `@livewireScripts` yourself.

```blade title="resources/views/layouts/app.blade.php"
<body>
    {{ $slot }}

    @livewireScripts
    @livewireAssistantScripts
</body>
```

The directive renders one `<script>` tag per page, even when layouts, partials, and components call it several times. It uses Laravel's own `@once` mechanism.

```html no-copy
<script src="https://example.com/pharaonic/livewire-assistant/assistant.js?id=3f9a1c2b7d4e5f60" data-navigate-once="true"></script>
```

### Content Security Policy

Pass a nonce when your CSP uses one. It is escaped before rendering.

```blade title="resources/views/layouts/app.blade.php"
@livewireAssistantScripts(['nonce' => $cspNonce])
```

Only the first call on a page renders, so pass the nonce there (normally in the layout). `nonce` is the only option. An unknown option or a non-string nonce throws an `InvalidArgumentException` while the view renders. The runtime never uses `eval`, inline scripts, or remote code, so `script-src 'self'` (or the nonce) is enough.

### How the Script Is Served

The package registers one route, outside the `web` middleware group, so it uses no session or cookies:

| Route | Name |
| --- | --- |
| `GET /pharaonic/livewire-assistant/assistant.js` | `pharaonic.livewire-assistant.script` |

It serves `dist/livewire-assistant.js` from the installed package. The `id` query value is a hash of the file content:

- a request whose `id` matches the installed build is cached for a year (`immutable`);
- any other request is served with `no-cache`.

```http no-copy
GET /pharaonic/livewire-assistant/assistant.js?id=3f9a1c2b7d4e5f60 HTTP/1.1

HTTP/1.1 200 OK
Content-Type: application/javascript; charset=utf-8
Cache-Control: immutable, max-age=31536000, public
X-Content-Type-Options: nosniff
```

A missing or outdated `id` gets the same `200` response with `Cache-Control: no-cache, public`. The route sets no cookies and needs no headers, authentication, or body.

Your web server must pass this URL to Laravel, the same way it passes Livewire's own `/livewire/livewire.js`. A rule that serves every `.js` URL from `public/` and returns 404 otherwise breaks both.

After `composer update`, the hash changes, so browsers fetch the new runtime on the next page load. There is no asset to publish, and nothing can go stale. The route works with `php artisan route:cache`.

To load the script without the directive, use the route name:

```blade title="resources/views/layouts/app.blade.php"
<script src="{{ route('pharaonic.livewire-assistant.script') }}" data-navigate-once="true"></script>
```

Without an `id`, the browser revalidates on every load. Prefer the directive.

### Translations

The error messages of `@livewireAssistantScripts` are translated through Laravel, in English and Arabic, under the `assistant` namespace (`assistant::exceptions.*`). They follow the application locale. To change them, publish the files and edit the copies in `vendor/assistant` inside your application's language directory (`lang_path()`):

```bash title="Terminal" no-line-numbers
php artisan vendor:publish --tag=assistant-translations
```

The `pharaonic`, `livewire-assistant`, and `pharaonic-translations` tags publish the same files.

### ES Module

If you bundle your JavaScript, you can import the ES module build from the Composer package instead. It has the same named exports as `window.Pharaonic.assistant`.

```js title="resources/js/app.js"
import { register } from '../../vendor/pharaonic/livewire-assistant/dist/livewire-assistant.esm.js'

register('example', {
    mount(context) {
        // ...
    },
})
```

The ES module and the browser build share one runtime per page. Whichever loads first installs it, and the other reuses it, so you can use the module in your bundle and keep the directive in your layout without registering anything twice.

:::success Installation Complete
The runtime starts by itself. Next, mark elements and register an integration.
:::

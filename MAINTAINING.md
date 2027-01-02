# Maintaining This Package

This file records package-specific maintainer facts that are safe to keep in the public repository.

## Purpose

A shared Blade and JavaScript foundation for Pharaonic Livewire integrations. It discovers `data-pharaonic` elements, resolves their Livewire components, exposes a component bridge, and manages widget mounting, updates, and cleanup. Widget integrations (Select2, phone numbers, …) live in their own packages or applications; the core contains none.

## Supported lines

One line per Livewire major. `develop` follows the newest line.

| Line | Livewire | Laravel | PHP |
| --- | --- | --- | --- |
| 1.x | `>=1.3.0 <1.3.7 \|\| >=1.3.8 <2.0` | `^7.30 \|\| ^8.75` | `>=7.4 <8.0` |
| 2.x | `^2.12.7` | `^7.30 \|\| ^8.75 \|\| ^9.0 \|\| ^10.0` | `>=8.0 <8.4` |
| 3.x | `^3.8.3` | `^10.15 \|\| ^11.0 \|\| ^12.0 \|\| ^13.0` | `>=8.1 <8.7` |
| 4.x | `^4.3.4` | `^10.16 \|\| ^11.0 \|\| ^12.0 \|\| ^13.0` | `>=8.1 <8.7` |

Versions are `N.minor.patch`, where `N` is the Livewire major.

## Core library

None. The PHP side is Laravel glue only; the runtime is JavaScript.

## Public API invariants

- Blade directive `@livewireAssistantScripts` and its `nonce` option.
- Translation namespace `assistant` with the `exceptions` keys, published to `lang_path('vendor/assistant')` under the `pharaonic`, `livewire-assistant`, `pharaonic-translations`, and `assistant-translations` tags.
- Route `GET /pharaonic/livewire-assistant/assistant.js`, named `pharaonic.livewire-assistant.script`.
- `window.Pharaonic.assistant` (`register`, `start`, `scan`, `destroy`) and the same named ESM exports.
- The integration definition, context, and component bridge contracts in `docs/sections/`.
- The `data-pharaonic`, `data-property`, `data-component-id`, and `data-options` attributes.
- `window.PharaonicAssistantQueue`, the `pharaonic:assistant:error` event, and every error code.

## Package-specific constraints

- Each line serves one Livewire major. Everything that touches Livewire lives in `resources/js/livewire.js`, and `resources/js/runtime.js` reaches it only through the connection that file returns, so runtime fixes port between lines unchanged. The Livewire internals a line reads are listed at the top of its `livewire.js`.
- `dist/` is committed so Composer users need no Node build. Run `npm run build` after any change under `resources/js/` and commit the result; CI fails when `dist/` is out of date.
- 1.x: every genuine Livewire 1 release requires PHP 7, so the line runs on PHP 7.4. Pint cannot install there: it lives in `tools/pint` on that branch and runs on PHP 8.1. `livewire/livewire` 1.3.7 contains Livewire 2 code and is excluded. The advisory ignore list adds Livewire 1 (CVE-2024-47823 has no Livewire 1 fix) and `zbateson/mail-mime-parser`.
- 2.x: Livewire 2 supports Laravel 7 to 10, so one line covers four Laravel majors, each on the PHP minors it supports (8.0 to 8.3). `^2.12.7` keeps every Livewire release with CVE-2024-47823 out. CI lists each Laravel major with its PHP minors in one fail-fast test matrix; validation, Pint, PHPStan, and the audit run once, on PHP 8.0 with Laravel 9 and the highest dependencies, as stages before and after it, and a final `Quality gate` job requires every stage. Locally, `php8.0 composer check` runs the same steps. Browser tests run on the lowest PHP of each Laravel major, with the `livewire-turbolinks` adapter Livewire 2 needs for Turbolinks and Turbo.
- 3.x: Livewire 3 supports Laravel 10 to 13 on PHP 8.1 to 8.6. The Laravel 10 floor is 10.15, the first release with `Stringable::isUrl()`, which Livewire 3.8.3 calls when it renders its scripts; on 10.0 every page with Livewire fails. `^3.8.3` keeps every Livewire release with a known advisory out (CVE-2026-81887 affects 3.8.2 and earlier). One `composer.json` spans Pest 1 (Laravel 10) to Pest 5 (Laravel 13 on PHP 8.6) by joining the Pest and PHPUnit constraints of the line table rows; Composer picks what each PHP and Laravel pair can install. Validation, Pint, PHPStan, and the audit run once in CI, on PHP 8.1 with Laravel 10 and the highest dependencies, around one fail-fast test matrix, and a final `Quality gate` job requires every stage; locally, `php8.1 composer check` runs the same steps. Navigation is `wire:navigate`: the runtime cleans up on `livewire:navigating`, and its script tag carries `data-navigate-once`.
- 4.x: Livewire 4 supports Laravel 10 to 13 on PHP 8.1 to 8.6, with the 3.x tooling. The Laravel 10 floor is 10.16, the first release with `BladeCompiler::prepareStringsForCompilationUsing()`, which Livewire 4 calls when it boots; on 10.15 and earlier every Livewire request fails. `^4.3.4` keeps every Livewire release with a known advisory out (CVE-2026-81887 affects 4.3.3 and earlier). Requests are followed through `Livewire.interceptMessage`, not the legacy `commit` hook, which misses network failures and skipped renders. Livewire 4 rejects `$set()` and `$call()` on validation errors; the connection resolves them to keep the bridge contract of earlier lines.
- Laravel Boost: `resources/boost` holds a guideline and the `livewire-assistant-development` skill, written from each line's own API and never export-ignored. On 2.x only Boost 1.8 can install (Laravel 10.49+, PHP 8.1+), and it reads the guideline but not skills; 3.x and 4.x also reach Boost 2 (Laravel 11.45.3+), which reads both. Keep the files in step with the public API and docs.
- The advisory ignore list covers the Laravel framework tree of the line, which no longer receives security fixes, following the Laravel DNA. It also lists Pint, a development tool with no fixed release on PHP 8.1.

## Verification

```bash
php8.1 composer check
npm ci
npm run check            # lint, unit tests, dist check, browser tests
```

Browser tests start `php -S` on the fixture app in `tests/Browser`. They use `php8.1` unless `FIXTURE_PHP` names another PHP 8.1 to 8.6 binary, and stop with an error on any other PHP version. Set `BROWSERS=chromium,firefox,webkit` to choose browsers. Run PHPStan and Pest for every PHP minor of each Laravel major, and the browser tests on its lowest PHP, with lowest and highest dependencies, for example:

```bash
php8.3 composer update --with laravel/framework:^13.0 --with orchestra/testbench:^11.0 --prefer-lowest
```

## Branch notes

The repository started with the 1.x line (Livewire 1); 2.x follows Livewire 2, 3.x Livewire 3, and 4.x Livewire 4, each with its own `resources/js/livewire.js`.

## Documentation

https://pharaonic.dev/packages/livewire/assistant

Keep this file factual and package-specific. General Pharaonic engineering policy belongs in the private engineering repository, not here.

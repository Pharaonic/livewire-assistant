## AI Ready

Livewire Assistant is AI ready. It ships [Laravel Boost](https://laravel.com/docs/boost) resources, so the coding agent in your application (Claude Code, Cursor, Codex, Copilot, Gemini CLI, Junie…) knows how to write integrations for it.

### Install

With Laravel Boost in your application, run:

```bash title="Terminal" no-line-numbers
php artisan boost:install
```

Boost finds the package in `vendor/` and lists `pharaonic/livewire-assistant` among the third-party packages it offers. Select it, and Boost adds its resources for the agents you choose. After updating the package, refresh them with:

```bash title="Terminal" no-line-numbers
php artisan boost:update
```

Laravel Boost 1.8 installs on Laravel 10.49 and later with PHP 8.1 or later. On this line's other versions (Laravel 7 to 9, earlier Laravel 10 releases, or PHP 8.0), Boost cannot be installed, so the resources are simply not used.

### What the Agent Learns

| Resource | Loaded | Covers |
| --- | --- | --- |
| Guideline (`resources/boost/guidelines/core.blade.php`) | In every session | The markup, loading the runtime, registering integrations through the queue, ownership, cleanup, `wire:ignore`, and the error event |
| Skill `livewire-assistant-development` | Not read by Boost 1.8 | Every attribute, `register()`, the lifecycle, the Livewire 2 bridge, Turbolinks and Turbo, error codes, pitfalls and testing |

Boost 1.8 reads package guidelines but not package skills, so on this line your agent gets the guideline. The skill ships for completeness and is read by Boost releases that support package skills.

:::tip Keep Them Current
Add `@php artisan boost:update --ansi` to your Composer `post-update-cmd` scripts so the agent always matches the installed release.
:::

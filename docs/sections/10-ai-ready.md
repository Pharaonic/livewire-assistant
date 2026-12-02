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

Laravel Boost installs on Laravel 10.49 and later: Boost 1.8 on Laravel 10.49+ (PHP 8.1+) reads the package guideline, and Boost 2 on Laravel 11.45.3+, 12 and 13 (PHP 8.2+) reads the guideline and the skill. Earlier Laravel 10 and 11 releases cannot install Boost.

### What the Agent Learns

| Resource | Loaded | Covers |
| --- | --- | --- |
| Guideline (`resources/boost/guidelines/core.blade.php`) | In every session (Boost 1.8 and 2) | The markup, loading the runtime, registering integrations through the queue, ownership, cleanup, `wire:ignore`, and the error event |
| Skill `livewire-assistant-development` | When the agent works on widget integrations (Boost 2) | Every attribute, `register()`, the lifecycle, the Livewire 4 bridge, `wire:navigate`, error codes, pitfalls and testing |

:::tip Keep Them Current
Add `@php artisan boost:update --ansi` to your Composer `post-update-cmd` scripts so the agent always matches the installed release.
:::

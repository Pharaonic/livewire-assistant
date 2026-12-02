<?php

declare(strict_types=1);

namespace Pharaonic\Livewire\Assistant;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

final class AssistantServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/assistant.php');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'assistant');

        Blade::directive('livewireAssistantScripts', [Script::class, 'directive']);

        if ($this->app->runningInConsole()) {
            // Laravel 9 added lang_path(), which follows the application's own lang directory.
            $target = function_exists('lang_path')
                ? lang_path('vendor/assistant')
                : $this->app->resourcePath('lang/vendor/assistant');

            $this->publishes([
                __DIR__.'/../resources/lang' => $target,
            ], ['pharaonic', 'livewire-assistant', 'pharaonic-translations', 'assistant-translations']);
        }
    }
}

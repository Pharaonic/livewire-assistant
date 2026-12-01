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
            $this->publishes([
                __DIR__.'/../resources/lang' => $this->app->resourcePath('lang/vendor/assistant'),
            ], ['pharaonic', 'livewire-assistant', 'pharaonic-translations', 'assistant-translations']);
        }
    }
}

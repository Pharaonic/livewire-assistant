<?php

declare(strict_types=1);

use Illuminate\Support\ServiceProvider;
use Pharaonic\Livewire\Assistant\AssistantServiceProvider;
use Pharaonic\Livewire\Assistant\Script;

/**
 * The published translation path, resolved exactly as the service provider resolves it.
 */
function vendorLangPath(string $path = ''): string
{
    $relative = rtrim('vendor/assistant/'.$path, '/');

    return function_exists('lang_path') ? lang_path($relative) : app()->resourcePath('lang/'.$relative);
}

it('reports invalid options in English by default', function () {
    expect(fn () => Script::tag(['nonse' => 'x', 'defer' => true]))
        ->toThrow(InvalidArgumentException::class, 'Unknown @livewireAssistantScripts option: nonse, defer. The only option is "nonce".')
        ->and(fn () => Script::tag(['nonce' => 123]))
        ->toThrow(InvalidArgumentException::class, 'The "nonce" option of @livewireAssistantScripts must be a string.');
});

it('reports invalid options in Arabic', function () {
    app()->setLocale('ar');

    expect(fn () => Script::tag(['nonse' => 'x']))
        ->toThrow(InvalidArgumentException::class, 'خيار غير معروف في @livewireAssistantScripts: nonse. الخيار الوحيد المتاح هو "nonce".')
        ->and(fn () => Script::tag(['nonce' => 123]))
        ->toThrow(InvalidArgumentException::class, 'يجب أن تكون قيمة الخيار "nonce" في @livewireAssistantScripts نصًا.');
});

it('follows locale switches within one application', function () {
    foreach ([['en', 'must be a string'], ['ar', 'نصًا'], ['en', 'must be a string']] as [$locale, $fragment]) {
        app()->setLocale($locale);

        expect(fn () => Script::tag(['nonce' => 123]))->toThrow(InvalidArgumentException::class, $fragment);
    }
});

it('provides every message in English and Arabic', function () {
    $english = require __DIR__.'/../../resources/lang/en/exceptions.php';
    $arabic = require __DIR__.'/../../resources/lang/ar/exceptions.php';

    expect(array_keys($arabic))->toBe(array_keys($english))
        ->and(array_keys($english))->toBe(['runtime_missing', 'unknown_option', 'nonce_type']);
});

it('lets the application override a message', function () {
    $created = [];

    foreach ([dirname(vendorLangPath(), 2), dirname(vendorLangPath()), vendorLangPath(), vendorLangPath('en')] as $directory) {
        if (! is_dir($directory)) {
            mkdir($directory);
            $created[] = $directory;
        }
    }

    $file = vendorLangPath('en/exceptions.php');
    file_put_contents($file, "<?php\n\nreturn ['nonce_type' => 'Custom nonce message.'];\n");

    try {
        expect(fn () => Script::tag(['nonce' => 123]))->toThrow(InvalidArgumentException::class, 'Custom nonce message.');
    } finally {
        unlink($file);
        array_map('rmdir', array_reverse($created));
    }
});

it('publishes the translations under the four tags', function (string $tag) {
    $paths = ServiceProvider::pathsToPublish(AssistantServiceProvider::class, $tag);

    expect(array_values($paths))->toBe([vendorLangPath()])
        ->and(realpath((string) array_key_first($paths)))->toBe(realpath(__DIR__.'/../../resources/lang'));
})->with(['pharaonic', 'livewire-assistant', 'pharaonic-translations', 'assistant-translations']);

## Livewire Assistant (pharaonic/livewire-assistant)

Binds JavaScript widgets such as Select2 to Livewire 4 components: an element marked with `data-pharaonic` is mounted by a registered integration, which talks to its component through a bridge (`get`, `set`, `call`, `watch`) and is cleaned up automatically. Use the `livewire-assistant-development` skill for the full API.

### Conventions

- Load the runtime once in the layout with `@livewireAssistantScripts`, before or after `@livewireScripts`. No Node build or publishing is needed.
- Mark elements with `data-pharaonic="<integration>"`, plus `data-property` for the bound property, optional `data-options` (a JSON object) and `data-component-id`.
- An element belongs to its nearest Livewire component, never to a parent around a nested component.
- Register integrations from your own script, through `window.PharaonicAssistantQueue` when the runtime may load later. Never inject or download the runtime.
- `mount(context)` creates the widget and returns its cleanup; the Assistant runs it when the element leaves, the component is replaced, the binding changes or `wire:navigate` leaves the page.
- Wrap widgets that rebuild their own markup (Select2) in `wire:ignore`, and use `component.watch()` for server-side changes.
- With `wire:navigate`, give integration scripts `data-navigate-once` or load them in `<head>`; a script that runs again throws `registration-conflict`.
- Errors from automatic work are dispatched as `pharaonic:assistant:error` on `window` with a stable `code`.

### Main features

@verbatim
<code-snippet name="Mark an element and load the runtime" lang="blade">
<div wire:ignore>
    <select data-pharaonic="select2" data-property="country_id">
        <option value="">Choose a country</option>
        <option value="1">Egypt</option>
    </select>
</div>

{{-- In the layout --}}
@livewireScripts
@livewireAssistantScripts
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Register an integration" lang="js">
const select2 = {
    mount({ element, property, options, component }) {
        const $element = jQuery(element).select2(options)

        $element.val(component.get(property) ?? '').trigger('change.select2')
        $element.on('change.pharaonicAssistant', () => component.set(property, $element.val()))
        component.watch(property, (value) => $element.val(value ?? '').trigger('change.select2'))

        return () => $element.off('.pharaonicAssistant').select2('destroy')
    },
}

if (window.Pharaonic?.assistant) {
    window.Pharaonic.assistant.register('select2', select2)
} else {
    (window.PharaonicAssistantQueue ??= []).push((assistant) => assistant.register('select2', select2))
}
</code-snippet>
@endverbatim

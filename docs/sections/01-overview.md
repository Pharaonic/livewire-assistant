:::badges
- Livewire Package {color=blue}
- {release.label} {color=green}
- {package.license} License {color=purple}
- AI Ready {color=violet}
:::

# Livewire Assistant

Livewire Assistant is the shared foundation that binds JavaScript widgets such as Select2 to Livewire components. You mark an element with `data-pharaonic`, register a small integration once, and the Assistant finds the element, resolves the Livewire component that owns it, gives the integration a component bridge, and mounts, updates, and cleans the widget up as Livewire changes the page.

:::success AI Ready
Livewire Assistant ships Laravel Boost resources: a guideline loaded in every session and a `livewire-assistant-development` skill loaded when your agent writes widget integrations. Run `php artisan boost:install` and Claude Code, Cursor, Codex, Copilot or Gemini CLI write integrations the way the Assistant expects. See [AI Ready](#ai-ready).
:::

:::features
### Declarative markup {icon="code-brackets"}
A data-pharaonic attribute names the integration; data-property, data-component-id and data-options configure it.

### Correct ownership {icon="users"}
Elements bind to their nearest Livewire component, or to an explicit component id, never to a parent by accident.

### Component bridge {icon="switch"}
Read state, write properties, call actions, and watch property changes through one small API.

### Lifecycle handled {icon="automation"}
Instances mount once, update on relevant DOM changes, remount when their binding changes, and clean up on removal and navigation.

### Observable failures {icon="alert-circle"}
Every automatic failure becomes a pharaonic:assistant:error event with a stable code; nothing fails silently.

### No Node build required {icon="package"}
The runtime ships prebuilt inside the Composer package and loads through one Blade directive.

### AI Ready {icon="bot"}
Laravel Boost resources teach your coding agent the markup, the lifecycle and the component bridge.
:::

:::info Livewire 4 line
This documentation covers the 4.x line, which supports Livewire 4. Each Livewire major gets its own line.
:::

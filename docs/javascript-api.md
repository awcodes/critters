---
title: JavaScript API
description: Control Critters from your own JavaScript through the window.Critters object.
---

# JavaScript API

Critters exposes a small API on `window.Critters` once it has loaded. Use it to build your own controls, for example a button in a custom page that opens the critter picker.

## Waiting for Critters

`window.Critters` only exists after Critters initializes. Push a callback onto the `window.CrittersRegistrations` queue to run code as soon as it's ready, whether your script loads before or after Critters:

```js
(window.CrittersRegistrations ||= []).push((Critters) => {
    // Critters is ready.
})
```

Critters also dispatches a `critters:init` event on `document`, with the API as the event's `detail`:

```js
document.addEventListener('critters:init', (event) => {
    const Critters = event.detail
})
```

## Methods

| Method | Description |
| --- | --- |
| `Critters.pet()` | Pets the current creature, the same as the *Pet the cat* user-menu item. |
| `Critters.choose()` | Opens the critter picker. Does nothing unless the panel offers at least two choices. |
| `Critters.setCreature(name)` | Switches to another creature and remembers the choice in this browser, per panel. The name must be one of the panel's [choices](configuration.md#choosing-a-critter) and a registered creature; otherwise nothing happens. Switching also shows critters again if they were hidden. |
| `Critters.toggleHidden()` | Hides or shows critters, the same as the *Hide or show critters* user-menu item. The setting is remembered per panel in this browser. |
| `Critters.registerCreature(name, definition)` | Registers a creature. See [Custom creatures](custom-creatures.md). |
| `Critters.registerBehavior(name, Class)` | Registers a behavior. See [Register a behavior](custom-creatures.md#register-a-behavior). |

Changes made through the API are announced to screen readers, just like the user-menu items.

## Example: a "Change critter" button

```js
document.querySelector('#change-critter')?.addEventListener('click', () => {
    window.Critters?.choose()
})
```

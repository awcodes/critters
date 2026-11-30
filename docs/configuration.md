---
title: Configuration
description: Configure the creature, environment, behavior and interaction options of the Critters plugin.
---

# Configuration

Critters is configured per panel, on the plugin instance you register in the panel provider. There is no configuration file.

## Plugin options

```php
use Awcodes\Critters\CrittersPlugin;

CrittersPlugin::make()
    ->creature('cat')        // or a closure, e.g. fn () => auth()->user()->critter
    ->environment('panel')   // or 'ambient'
    ->behavior('wander')     // optional; defaults to the creature's own behavior
    ->choices(['cat', 'dog', 'sparky'])   // what people may switch to; false turns picking off
    ->enabled(fn (): bool => auth()->user()?->likes_cats ?? true)
    ->interactive()          // pet and drag; false makes creatures fully click-through
    ->touchDevices(false);   // touch-only devices are opted out by default
```

- `creature()` sets the creature: a built-in name (`cat`, `dog`, `lizard`, `fish`, `sparky`, `sparky-clean`, `atlas`, `barney`) or the name of one you've [registered from JavaScript](custom-creatures.md). The default is `cat`. Pass a closure to decide per request, for example from a column on the user.
- `environment()` is `panel` (the default) or `ambient`. Any other value throws an `InvalidArgumentException`. See [Ambient mode](usage.md#ambient-mode).
- `behavior()` overrides the creature's behavior. Without it, built-in creatures use their own: `wander`, or `swim` for the fish.
- `choices()` sets which creatures people may switch to. See [Choosing a critter](#choosing-a-critter) below.
- `enabled()` turns Critters on or off for the panel. It accepts a boolean or a closure.
- `interactive()` allows petting and dragging, and is on by default. With `interactive(false)`, creatures are fully click-through.
- `touchDevices()` opts touch-only devices in. They're opted out by default until mobile behavior is verified.
- `region()` sets the element an ambient creature lives in. See [Ambient mode](usage.md#ambient-mode).

## Choosing a critter

People can switch critters from the user menu: **Change critter** opens a small, keyboard-accessible picker.

![The "Choose your critter" picker showing the cat, dog, lizard, Sparky, Clean Sparky, Atlas and Barney](assets/picker-light.png#gh-light-mode-only)
![The "Choose your critter" picker showing the cat, dog, lizard, Sparky, Clean Sparky, Atlas and Barney](assets/picker-dark.png#gh-dark-mode-only)

Their choice is remembered **in their browser, per panel**, so no database or migration is needed. The trade-off is that the choice doesn't follow them to another browser or device.

By default, panels offer every built-in land creature, and ambient panels offer none. To change that:

- pass `->choices([...])` to limit the list, which may include your own registered creatures;
- pass `->choices(false)` to turn picking off.

The creature you set with `creature()` stays the default until someone picks a different one.

If a choice should follow the user between devices, store it wherever your application keeps user preferences and return it from a `creature()` closure instead.

## Translations

All text people see or hear comes from the `critters::critters` translation file: menu items, the picker, screen-reader announcements and the names of the built-in creatures. Publish it to translate or adjust it:

```bash
php artisan vendor:publish --tag=critters-translations
```

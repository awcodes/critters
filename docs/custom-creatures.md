---
title: Custom creatures
description: Register your own Critters creatures and behaviors from JavaScript, and prepare sprites for them.
---

# Custom creatures

## Register a creature

Register your own creatures from your application's JavaScript. Critters picks up registrations from a `window.CrittersRegistrations` queue, so your script can load before or after Critters:

```js
(window.CrittersRegistrations ||= []).push((Critters) => {
    Critters.registerCreature('tabby', {
        width: 64,
        height: 64,
        speed: 40,
        behavior: 'wander',
        skin: {
            src: '/images/critters/tabby.png',   // a horizontal strip of equal frames, transparent background
            frameWidth: 96,
            frameHeight: 96,
            frameCount: 10,
            facing: 'right',
            animations: {
                idle: { frames: [4, 5, 6], fps: 4 },    // required
                walk: { frames: [0, 1, 2, 3], fps: 8 },
                sleep: { frames: [7, 8, 9], fps: 2 },
            },
        },
    })
})
```

Callbacks queued before Critters initializes run when it does; after that, `push` runs them immediately. Critters also dispatches a `critters:init` event on `document`, with the API as the event's `detail`.

`registerCreature()` validates the skin and throws a descriptive error if it's invalid, for example when there's no `idle` animation.

## Creature definition

| Key | Required | Description |
| --- | --- | --- |
| `width`, `height` | Yes | The creature's display size in pixels. The sprite frame is scaled to fit this box. |
| `speed` | No | Movement speed in pixels per second. Defaults to `40`. |
| `behavior` | No | The name of a built-in (`wander`, `swim`) or [registered](#register-a-behavior) behavior. Defaults to `wander`. The plugin's `behavior()` overrides it. |
| `skin` | Yes | The sprite strip and its animations. See [Sprite requirements](#sprite-requirements). |
| `title` | No | How the creature is named in the picker, for example `Tabby`. Defaults to the registered name with a capital letter. |
| `label` | No | How the creature is referred to in sentences, such as the *Pet the tabby* menu item and screen-reader announcements. Defaults to `the <name>`. |
| `hitboxes` | No | The clickable area for each action. See [Hitboxes](#hitboxes). |

## Hitboxes

By default, the whole `width × height` box is clickable. Most sprites have transparent space around the creature, so you can describe the visible footprint for each action instead, in display pixels relative to the top-left corner of the creature's box:

```js
Critters.registerCreature('tabby', {
    width: 64,
    height: 64,
    // ...
    hitboxes: {
        idle: { x: 9, y: 12, width: 44, height: 51 },
        walk: { x: 4, y: 15, width: 55, height: 48 },
        sleep: { x: 4, y: 24, width: 56, height: 39 },
    },
})
```

An action without its own hitbox uses the `idle` hitbox, and without one the whole box. Describe the artwork as drawn facing the `facing` direction; Critters mirrors the hitbox when the creature turns around.

## Use it in a panel

Load the file as a normal Filament asset, and select the creature by name:

```php
use Awcodes\Critters\CrittersPlugin;
use Filament\Support\Assets\Js;

$panel->assets([Js::make('my-critters', resource_path('js/my-critters.js'))]);

CrittersPlugin::make()->creature('tabby');
```

If the panel's creature or behavior isn't registered yet when Critters starts, the creature waits and appears as soon as the missing piece is registered.

Custom creatures can also be offered in the picker with `->choices([...])`. See [Configuration](configuration.md#choosing-a-critter).

## Animation fallbacks

Only `idle` is required. Missing optional animations fall back:

- `pet`, `carried` and `sleep` fall back to `idle`;
- `walk` and `swim` fall back to each other.

## Sprite requirements

- One horizontal strip of equal-size frames (`frameWidth × frameHeight`, `frameCount` frames, indexed from 0, left to right), on a transparent background.
- The creature is bottom-centred in each frame: the frame's bottom edge is where it stands.
- `facing` declares which way the artwork faces; the other direction is mirrored.
- Animations list frame indices and a frame rate from 1 to 12 fps.
- Save PNGs with a palette (indexed colour) where possible; they're a fraction of the size of RGBA.

## Register a behavior

Register a behavior with `Critters.registerBehavior(name, Class)`, in the same callback as your creatures:

```js
(window.CrittersRegistrations ||= []).push((Critters) => {
    Critters.registerBehavior('zoomies', ZoomiesBehavior)
    Critters.registerCreature('tabby', tabbyDefinition)
})
```

Select it with `->behavior('zoomies')` on the plugin, or with the creature definition's `behavior` key.

A behavior is a class constructed with `{ random }`, a seedable random source with `next()`, `between(a, b)` and `pick(weights)`. It must provide:

- `start()`, returning an intent;
- `update(delta)`, returning `{ action, direction, vertical? }`;
- `transition(action, { duration? })`;
- `blocked(side)`;
- an `intent` getter and a writable `direction`;
- `movingAction`, either `walk` or `swim`.

It may also provide `chooseHop(options, { delta, blocked })`, returning an option index or `null`. A behavior only decides what the creature does next: it must never touch the DOM.

---
title: Usage
description: How people interact with Critters creatures, and how to control the surfaces and regions they use.
---

# Usage

## Interacting with a creature

- **Click** a creature to pet it.
- **Drag** a creature to move it. When you let go, it drops onto the nearest surface below and stays there for a while.
- The **user menu** has *Pet the cat* and *Hide or show critters*, so both work from the keyboard. Hiding is remembered per panel in that browser.
- With reduced motion enabled, creatures stay still, but they can still be petted and moved.

![The Filament user menu with the Pet the cat, Change critter and Hide or show critters items](assets/user-menu-light.png#gh-light-mode-only)
![The Filament user menu with the Pet the cat, Change critter and Hide or show critters items](assets/user-menu-dark.png#gh-dark-mode-only)

## Staying out of the way

Creatures never block the interface:

- they can't be clicked while passing over a control;
- they move away when a control they cover gets keyboard focus;
- they hide while dropdowns and modals are open.

## Surfaces

In a panel, creatures walk along the bottom of the viewport and hop onto contained Filament sections.

![A Filament dashboard with the cat sitting on top of the Orders card](assets/panel-light.png#gh-light-mode-only)
![A Filament dashboard with the cat sitting on top of the Orders card](assets/panel-dark.png#gh-dark-mode-only)

You can opt other elements in or out with data attributes:

```html
<div data-critters-surface="sidebar-card">…</div>    <!-- a ledge with a stable logical id -->
<div data-critters-ignore>…</div>                     <!-- nothing inside is ever a ledge -->
```

- `data-critters-surface` marks an element as a ledge. Its value is a stable logical id for that ledge.
- `data-critters-ignore` excludes an element and everything inside it.

Interactive elements are never used as ledges, even when marked: buttons, links, form controls, focusable elements, dialogs and menus. Creatures walk aside rather than resting in front of them.

## Ambient mode

An ambient creature moves freely inside one region instead of walking along surfaces, for example a fish in an aquarium widget. Configure the panel with the `ambient` environment:

```php
use Awcodes\Critters\CrittersPlugin;

CrittersPlugin::make()
    ->creature('fish')
    ->environment('ambient')
    ->behavior('swim')
    ->region('[data-critters-region="tank"]');   // optional
```

Then give the creature a region to live in:

```html
<div data-critters-region="tank" style="height: 320px"></div>
```

![A fish swimming inside an aquarium region on a Filament page](assets/ambient-light.png#gh-light-mode-only)
![A fish swimming inside an aquarium region on a Filament page](assets/ambient-dark.png#gh-dark-mode-only)

`region()` takes a CSS selector. Without it, the creature uses the first `[data-critters-region]` element on the page, or the viewport if there isn't one.

Ambient panels don't offer the critter picker.

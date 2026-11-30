---
title: Critters
description: Critters adds small animated companions to Filament panels.
---

# Critters

Critters adds a small animated companion to your Filament panels. The creature wanders along safe parts of the interface, naps, reacts when you pet it, and can be picked up and moved out of the way. It never gets between people and the controls they're using.

![A Filament dashboard with the cat sitting on top of the Orders card](assets/panel-light.png#gh-light-mode-only)
![A Filament dashboard with the cat sitting on top of the Orders card](assets/panel-dark.png#gh-dark-mode-only)

## Built-in creatures

Eight creatures are built in:

- `cat`, `dog` and `lizard`;
- `fish`, for ambient mode;
- Filament's mascots `sparky`, `atlas` and `barney`. `sparky` is a scruffy take on the mascot, and `sparky-clean` is the tidier original.

![The "Choose your critter" picker showing the cat, dog, lizard, Sparky, Clean Sparky, Atlas and Barney](assets/picker-light.png#gh-light-mode-only)
![The "Choose your critter" picker showing the cat, dog, lizard, Sparky, Clean Sparky, Atlas and Barney](assets/picker-dark.png#gh-dark-mode-only)

Each one has walk (or swim), idle, sleep, pet and carried animations. A page downloads only the sprite of the creature it shows.

## Two environments

- **Panel** (the default): the creature walks along the bottom of the viewport and hops onto contained Filament sections and elements you mark as surfaces.
- **Ambient:** the creature moves freely inside one region, such as a fish in an aquarium widget.

## Known limitations

- Touch-only devices are opted out by default until mobile behavior is verified.
- Surface and overlay detection relies on Filament markup that isn't a documented API:
  - `.fi-section:not(.fi-section-not-contained)` and its header heading;
  - `.fi-topbar`;
  - `.fi-modal.fi-modal-open`;
  - `.fi-dropdown-panel[style*="display: block"]`;
  - the `x-modal-opened` and `modal-closed` events.

  A Filament update that changes these may affect where creatures walk or when they hide.

## Next steps

- [Installation](installation.md): install the package and register the plugin.
- [Configuration](configuration.md): choose the creature, environment and behavior, and what people may switch to.
- [Usage](usage.md): how people interact with creatures, surfaces and ambient regions.
- [Custom creatures](custom-creatures.md): register your own creatures and behaviors from JavaScript.
- [JavaScript API](javascript-api.md): pet, hide, switch or pick a critter from your own scripts.

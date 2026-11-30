---
title: Installation
description: Install Critters and register its plugin on a Filament panel.
---

# Installation

## Compatibility

| Filament version | Package version |
| --- | --- |
| 4.x, 5.x | 1.x |

Critters requires PHP 8.3 or later and `filament/filament`.

## Browser support

Critters runs in the browser alongside your panel, and its automated tests run in Chromium. It uses standard browser APIs, and the suite also passed in Firefox and WebKit (Safari's engine) during development, but those browsers are no longer tested automatically.

Touch-only devices, such as phones and tablets without a mouse, are opted out by default until mobile behavior is verified. Use `->touchDevices()` to opt them in; see [Configuration](configuration.md#plugin-options).

## Install the package

Install Critters with Composer, then publish Filament's assets so the Critters scripts, styles and sprites are available to your panels:

```bash
composer require awcodes/critters
php artisan filament:assets
```

## Register the plugin

Add the plugin to each panel that should show a creature, in its panel provider:

```php
use Awcodes\Critters\CrittersPlugin;

$panel->plugins([
    CrittersPlugin::make(),
]);
```

With no further configuration, the panel shows the cat, and people can switch to any other built-in land creature from the user menu.

Critters only renders for signed-in users, and only on panels that register the plugin. Other panels are unaffected.

## Next steps

See [Configuration](configuration.md) to choose the creature, environment and behavior.
